<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\CashRegister;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class POSController extends Controller
{
    public function index()
    {
        // Check if there's an open cash register
        $openCashRegister = CashRegister::where('status', 'open')
            ->where('opened_by', auth()->id())
            ->first();

        if (!$openCashRegister) {
            return redirect()->route('cash-register.open')
                ->with('error', 'Please open a cash register before starting sales.');
        }

        $categories = Category::where('is_active', true)
            ->with(['activeProducts' => function ($query) {
                $query->select(['id', 'name', 'sku', 'selling_price', 'discount_price', 'current_stock', 'category_id', 'image'])
                      ->where('current_stock', '>', 0);
            }])
            ->get();

        $recentProducts = Product::where('is_active', true)
            ->where('current_stock', '>', 0)
            ->latest('updated_at')
            ->limit(20)
            ->get(['id', 'name', 'sku', 'selling_price', 'discount_price', 'current_stock', 'category_id', 'image']);

        return Inertia::render('POS/Index', [
            'categories' => $categories,
            'recentProducts' => $recentProducts,
            'cashRegister' => $openCashRegister,
        ]);
    }

    public function searchProduct(Request $request)
    {
        $query = $request->get('q');

        $products = Product::where('is_active', true)
            ->where('current_stock', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%")
                  ->orWhere('barcode', 'like', "%{$query}%");
            })
            ->with('category')
            ->limit(50)
            ->get(['id', 'name', 'sku', 'barcode', 'selling_price', 'discount_price', 'current_stock', 'category_id', 'image']);

        return response()->json($products);
    }

    public function processSale(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer,qris',
            'paid_amount' => 'required|numeric|min:0',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = 0;
            $items = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Check stock availability
                if ($product->current_stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->current_stock}");
                }

                $itemTotal = $item['quantity'] * $item['unit_price'];
                $subtotal += $itemTotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $itemTotal,
                ];
            }

            $taxAmount = $subtotal * 0.11; // 11% tax
            $totalAmount = $subtotal + $taxAmount;
            $changeAmount = $request->paid_amount - $totalAmount;

            if ($changeAmount < 0) {
                throw new \Exception('Insufficient payment amount.');
            }

            // Get open cash register
            $cashRegister = CashRegister::where('status', 'open')
                ->where('opened_by', auth()->id())
                ->firstOrFail();

            // Create sale
            $sale = Sale::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => auth()->id(),
                'cash_register_id' => $cashRegister->id,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => 0,
                'total_amount' => $totalAmount,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $changeAmount,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'notes' => $request->notes,
                'completed_at' => now(),
            ]);

            // Create sale items and update stock
            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'product_sku' => $item['product']->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                ]);

                // Update stock with inventory transaction
                $item['product']->updateStock(
                    $item['quantity'],
                    'out',
                    auth()->user(),
                    [
                        'reference_type' => 'sale',
                        'reference_id' => $sale->id,
                        'invoice_number' => $sale->invoice_number,
                    ]
                );
            }

            // Update cash register
            $cashRegister->increment('total_sales', $totalAmount);
            $cashRegister->increment('transaction_count');

            DB::commit();

            return response()->json([
                'success' => true,
                'sale' => $sale->load('saleItems'),
                'message' => 'Sale completed successfully!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    private function generateInvoiceNumber(): string
    {
        $date = Carbon::now()->format('Ymd');
        $count = Sale::whereDate('created_at', Carbon::today())->count() + 1;
        return "INV-{$date}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function printReceipt(Sale $sale)
    {
        $sale->load('saleItems.product', 'user', 'cashRegister');
        
        return Inertia::render('POS/Receipt', [
            'sale' => $sale,
        ]);
    }
}
