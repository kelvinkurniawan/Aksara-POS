<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search functionality
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        // Category filter
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Status filter
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $products = $query->latest()->paginate(15)->appends($request->query());

        $categories = Category::where('is_active', true)->get();

        return Inertia::render('Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category_id', 'is_active'])
        ]);
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();

        return Inertia::render('Products/Create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|unique:products,sku',
            'barcode' => 'nullable|string|unique:products,barcode',
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'unit' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            $productData = $request->except(['image']);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $productData['image_path'] = $imagePath;
            }

            // Generate SKU if not provided
            if (empty($productData['sku'])) {
                $productData['sku'] = $this->generateSKU($request->category_id);
            }

            $product = Product::create($productData);

            // Create initial inventory transaction if there's initial stock
            if ($request->current_stock > 0) {
                InventoryTransaction::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $request->current_stock,
                    'stock_before' => 0,
                    'stock_after' => $request->current_stock,
                    'reference_type' => 'initial_stock',
                    'reference_id' => $product->id,
                    'notes' => 'Stok awal produk',
                    'user_id' => auth()->id()
                ]);
            }

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menambahkan produk: ' . $e->getMessage()]);
        }
    }

    public function show(Product $product)
    {
        $product->load(['category', 'inventoryTransactions.user']);

        return Inertia::render('Products/Show', [
            'product' => $product
        ]);
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();

        return Inertia::render('Products/Edit', [
            'product' => $product,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|unique:products,barcode,' . $product->id,
            'description' => 'nullable|string',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            $productData = $request->except(['image', 'current_stock']);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($product->image_path) {
                    Storage::disk('public')->delete($product->image_path);
                }
                $imagePath = $request->file('image')->store('products', 'public');
                $productData['image_path'] = $imagePath;
            }

            $product->update($productData);

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal memperbarui produk: ' . $e->getMessage()]);
        }
    }

    public function destroy(Product $product)
    {
        DB::beginTransaction();
        try {
            // Check if product has sales
            if ($product->saleItems()->exists()) {
                return back()->withErrors(['error' => 'Produk tidak dapat dihapus karena sudah memiliki riwayat penjualan.']);
            }

            // Delete image if exists
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            // Delete inventory transactions
            $product->inventoryTransactions()->delete();
            
            // Delete product
            $product->delete();

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menghapus produk: ' . $e->getMessage()]);
        }
    }

    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255'
        ]);

        DB::beginTransaction();
        try {
            $currentStock = $product->current_stock;
            $newStock = $currentStock;

            switch ($request->adjustment_type) {
                case 'add':
                    $newStock = $currentStock + $request->quantity;
                    $transactionType = 'in';
                    $transactionQuantity = $request->quantity;
                    break;
                case 'subtract':
                    $newStock = max(0, $currentStock - $request->quantity);
                    $transactionType = 'out';
                    $transactionQuantity = min($request->quantity, $currentStock);
                    break;
                case 'set':
                    $newStock = $request->quantity;
                    $transactionType = $newStock > $currentStock ? 'in' : 'out';
                    $transactionQuantity = abs($newStock - $currentStock);
                    break;
            }

            // Update product stock
            $product->update(['current_stock' => $newStock]);

            // Create inventory transaction
            if ($transactionQuantity > 0) {
                InventoryTransaction::create([
                    'product_id' => $product->id,
                    'type' => $transactionType,
                    'quantity' => $transactionQuantity,
                    'reference_type' => 'stock_adjustment',
                    'reference_id' => $product->id,
                    'notes' => $request->notes ?: 'Penyesuaian stok manual',
                    'user_id' => auth()->id()
                ]);
            }

            DB::commit();

            return back()->with('success', 'Stok berhasil disesuaikan.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Gagal menyesuaikan stok: ' . $e->getMessage()]);
        }
    }

    private function generateSKU($categoryId)
    {
        $category = Category::find($categoryId);
        $prefix = strtoupper(substr($category->name, 0, 3));
        $number = Product::where('category_id', $categoryId)->count() + 1;
        
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
