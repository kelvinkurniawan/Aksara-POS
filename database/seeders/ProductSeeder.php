<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\InventoryTransaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
                $products = [
            // Makanan
            [
                'name' => 'Nasi Goreng',
                'category_name' => 'Makanan',
                'sku' => 'MAK0001',
                'barcode' => '1234567890123',
                'description' => 'Nasi goreng spesial dengan ayam',
                'purchase_price' => 15000,
                'selling_price' => 25000,
                'current_stock' => 50,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Mie Ayam',
                'category_name' => 'Makanan',
                'sku' => 'MAK0002',
                'barcode' => '1234567890124',
                'description' => 'Mie ayam dengan bakso',
                'purchase_price' => 12000,
                'selling_price' => 20000,
                'current_stock' => 30,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Gado-gado',
                'category_name' => 'Makanan',
                'sku' => 'MAK0003',
                'description' => 'Gado-gado dengan bumbu kacang',
                'purchase_price' => 10000,
                'selling_price' => 18000,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            
            // Minuman
            [
                'name' => 'Es Teh Manis',
                'category_name' => 'Minuman',
                'sku' => 'MIN0001',
                'barcode' => '2234567890123',
                'description' => 'Es teh manis segar',
                'purchase_price' => 2000,
                'selling_price' => 5000,
                'current_stock' => 100,
                'minimum_stock' => 20,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Kopi Hitam',
                'category_name' => 'Minuman',
                'sku' => 'MIN0002',
                'description' => 'Kopi hitam panas',
                'purchase_price' => 3000,
                'selling_price' => 8000,
                'current_stock' => 75,
                'minimum_stock' => 15,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Jus Jeruk',
                'category_name' => 'Minuman',
                'sku' => 'MIN0003',
                'description' => 'Jus jeruk segar',
                'purchase_price' => 5000,
                'selling_price' => 12000,
                'current_stock' => 40,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            
            // Elektronik
            [
                'name' => 'Power Bank 10000mAh',
                'category_name' => 'Elektronik',
                'sku' => 'ELE0001',
                'barcode' => '3234567890123',
                'description' => 'Power bank portable 10000mAh',
                'purchase_price' => 75000,
                'selling_price' => 125000,
                'current_stock' => 15,
                'minimum_stock' => 3,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Kabel USB Type-C',
                'category_name' => 'Elektronik',
                'sku' => 'ELE0002',
                'description' => 'Kabel USB Type-C 1 meter',
                'purchase_price' => 15000,
                'selling_price' => 25000,
                'current_stock' => 25,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            
            // Pakaian
            [
                'name' => 'Kaos Polos',
                'category_name' => 'Pakaian',
                'sku' => 'PAK0001',
                'description' => 'Kaos polos berbagai warna',
                'purchase_price' => 25000,
                'selling_price' => 45000,
                'current_stock' => 20,
                'minimum_stock' => 5,
                'unit' => 'pcs',
                'is_active' => true,
            ],
            
            // Kebutuhan Rumah
            [
                'name' => 'Tissue',
                'category_name' => 'Kebutuhan Rumah',
                'sku' => 'RUM0001',
                'barcode' => '4234567890123',
                'description' => 'Tissue kemasan kecil',
                'purchase_price' => 3000,
                'selling_price' => 6000,
                'current_stock' => 50,
                'minimum_stock' => 10,
                'unit' => 'pcs',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $category = $categories->where('name', $productData['category_name'])->first();
            
            if ($category) {
                $productData['category_id'] = $category->id;
                unset($productData['category_name']);
                
                $product = Product::create($productData);
                
                // Create initial inventory transaction
                if ($product->current_stock > 0) {
                    InventoryTransaction::create([
                        'product_id' => $product->id,
                        'type' => 'in',
                        'quantity' => $product->current_stock,
                        'stock_before' => 0,
                        'stock_after' => $product->current_stock,
                        'reference_type' => 'initial_stock',
                        'reference_id' => $product->id,
                        'notes' => 'Stok awal produk dari seeder',
                        'user_id' => 1, // Assuming user with ID 1 exists
                    ]);
                }
            }
        }
    }
}
