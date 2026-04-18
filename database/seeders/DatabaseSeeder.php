<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Category;
use App\Models\IncomingGood;
use App\Models\OutgoingGood;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Starting database seeding...');

        // Create admin user
        $this->command->info('👤 Creating admin user...');
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active', // NEW
            'company_name' => 'Inventory System', // NEW
            'phone' => '081234567890', // NEW
            'approved_at' => now(), // NEW
            'email_verified_at' => now(),
        ]);

        // Create regular user (read-only)
        User::factory()->create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active', // NEW
            'approved_at' => now(), // NEW
            'approved_by' => $admin->id, // NEW
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $this->command->info('🏷️  Creating categories...');
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Produk elektronik dan gadget'],
            ['name' => 'Rumah Tangga', 'description' => 'Peralatan rumah tangga'],
            ['name' => 'Makanan', 'description' => 'Produk makanan'],
            ['name' => 'Minuman', 'description' => 'Produk minuman'],
            ['name' => 'Alat Tulis', 'description' => 'Perlengkapan alat tulis'],
            ['name' => 'Pakaian', 'description' => 'Produk pakaian dan fashion'],
            ['name' => 'Lainnya', 'description' => 'Kategori lainnya'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Suppliers with User Accounts
        $this->command->info('🏢 Creating suppliers...');
        $suppliersData = [
            [
                'code' => 'SUP001',
                'name' => 'PT. Supplier Jaya',
                'address' => 'Jl. Sudirman No. 123, Jakarta',
                'phone' => '081234567890',
                'email' => 'supplier1@example.com',
            ],
            [
                'code' => 'SUP002',
                'name' => 'CV. Mitra Sejahtera',
                'address' => 'Jl. Gatot Subroto No. 45, Bandung',
                'phone' => '081234567891',
                'email' => 'supplier2@example.com',
            ],
            [
                'code' => 'SUP003',
                'name' => 'UD. Berkah Abadi',
                'address' => 'Jl. Ahmad Yani No. 67, Surabaya',
                'phone' => '081234567892',
                'email' => 'supplier3@example.com',
            ],
        ];

        foreach ($suppliersData as $supplierData) {
            // Create user account untuk supplier
            $user = User::create([
                'name' => $supplierData['name'],
                'email' => $supplierData['email'],
                'password' => Hash::make('password'),
                'role' => 'supplier',
                'status' => 'active',
                'company_name' => $supplierData['name'],
                'phone' => $supplierData['phone'],
                'address' => $supplierData['address'],
                'approved_at' => now(),
                'approved_by' => $admin->id,
                'email_verified_at' => now(),
            ]);

            // Create supplier dan link dengan user
            Supplier::create([
                'code' => $supplierData['code'],
                'name' => $supplierData['name'],
                'address' => $supplierData['address'],
                'phone' => $supplierData['phone'],
                'email' => $supplierData['email'],
                'user_id' => $user->id, // NEW - link ke user
                'status' => 'active', // NEW
            ]);
        }

        // Create Customers with User Accounts
        $this->command->info('👥 Creating customers...');
        $customersData = [
            [
                'code' => 'CUS001',
                'name' => 'Toko Maju Jaya',
                'address' => 'Jl. Merdeka No. 10, Jakarta',
                'phone' => '081234567893',
                'email' => 'customer1@example.com',
            ],
            [
                'code' => 'CUS002',
                'name' => 'Toko Sumber Rezeki',
                'address' => 'Jl. Pahlawan No. 22, Bandung',
                'phone' => '081234567894',
                'email' => 'customer2@example.com',
            ],
            [
                'code' => 'CUS003',
                'name' => 'Toko Berkah Makmur',
                'address' => 'Jl. Diponegoro No. 33, Surabaya',
                'phone' => '081234567895',
                'email' => 'customer3@example.com',
            ],
            [
                'code' => 'CUS004',
                'name' => 'Toko Sejahtera Abadi',
                'address' => 'Jl. Kartini No. 44, Semarang',
                'phone' => '081234567896',
                'email' => 'customer4@example.com',
            ],
        ];

        foreach ($customersData as $customerData) {
            // Create user account untuk customer
            $user = User::create([
                'name' => $customerData['name'],
                'email' => $customerData['email'],
                'password' => Hash::make('password'),
                'role' => 'customer',
                'status' => 'active',
                'company_name' => $customerData['name'],
                'phone' => $customerData['phone'],
                'address' => $customerData['address'],
                'approved_at' => now(),
                'approved_by' => $admin->id,
                'email_verified_at' => now(),
            ]);

            // Create customer dan link dengan user
            Customer::create([
                'code' => $customerData['code'],
                'name' => $customerData['name'],
                'address' => $customerData['address'],
                'phone' => $customerData['phone'],
                'email' => $customerData['email'],
                'user_id' => $user->id, // NEW - link ke user
                'status' => 'active', // NEW
            ]);
        }

        // Create Pending Supplier (contoh yang menunggu approval)
        $this->command->info('⏳ Creating pending supplier...');
        $pendingSupplierUser = User::create([
            'name' => 'PT. Supplier Pending',
            'email' => 'supplier.pending@example.com',
            'password' => Hash::make('password'),
            'role' => 'supplier',
            'status' => 'pending', // Menunggu approval
            'company_name' => 'PT. Supplier Pending',
            'phone' => '081298765432',
            'address' => 'Jl. Pending No. 999, Jakarta',
            'email_verified_at' => now(),
        ]);

        Supplier::create([
            'code' => 'SUP004',
            'name' => 'PT. Supplier Pending',
            'address' => 'Jl. Pending No. 999, Jakarta',
            'phone' => '081298765432',
            'email' => 'supplier.pending@example.com',
            'user_id' => $pendingSupplierUser->id,
            'status' => 'pending',
        ]);

        // Create Products (dengan category_id)
        $this->command->info('📦 Creating products...');
        $products = [
            [
                'code' => 'PRD001',
                'name' => 'Laptop ASUS ROG',
                'description' => 'Laptop gaming dengan spesifikasi tinggi',
                'category_id' => 1,
                'stock' => 0,
                'price' => 15000000,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD002',
                'name' => 'Mouse Logitech',
                'description' => 'Mouse gaming wireless',
                'category_id' => 1,
                'stock' => 0,
                'price' => 500000,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD003',
                'name' => 'Keyboard Mechanical',
                'description' => 'Keyboard mechanical RGB',
                'category_id' => 1,
                'stock' => 0,
                'price' => 750000,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD004',
                'name' => 'Monitor LED 24 inch',
                'description' => 'Monitor LED full HD',
                'category_id' => 1,
                'stock' => 0,
                'price' => 2000000,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD005',
                'name' => 'SSD 1TB',
                'description' => 'SSD NVMe M.2',
                'category_id' => 1,
                'stock' => 0,
                'price' => 1500000,
                'unit' => 'pcs',
            ],
            [
                'code' => 'PRD006',
                'name' => 'RAM 16GB DDR4',
                'description' => 'RAM gaming 3200MHz',
                'category_id' => 1,
                'stock' => 0,
                'price' => 1000000,
                'unit' => 'pcs',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Incoming Goods Transactions
        $this->command->info('⬇️  Creating incoming goods transactions...');
        $incomingGoods = [
            [
                'transaction_code' => 'IN-20241101-001',
                'product_id' => 1,
                'supplier_id' => 1,
                'quantity' => 50,
                'price' => 15000000,
                'date' => '2024-11-01',
                'notes' => 'Pembelian awal laptop ASUS ROG',
            ],
            [
                'transaction_code' => 'IN-20241102-002',
                'product_id' => 2,
                'supplier_id' => 1,
                'quantity' => 100,
                'price' => 500000,
                'date' => '2024-11-02',
                'notes' => 'Stok mouse logitech',
            ],
            [
                'transaction_code' => 'IN-20241103-003',
                'product_id' => 3,
                'supplier_id' => 2,
                'quantity' => 75,
                'price' => 750000,
                'date' => '2024-11-03',
                'notes' => 'Pembelian keyboard mechanical',
            ],
            [
                'transaction_code' => 'IN-20241104-004',
                'product_id' => 4,
                'supplier_id' => 2,
                'quantity' => 40,
                'price' => 2000000,
                'date' => '2024-11-04',
                'notes' => 'Stok monitor LED',
            ],
            [
                'transaction_code' => 'IN-20241105-005',
                'product_id' => 5,
                'supplier_id' => 3,
                'quantity' => 60,
                'price' => 1500000,
                'date' => '2024-11-05',
                'notes' => 'Pembelian SSD 1TB',
            ],
            [
                'transaction_code' => 'IN-20241106-006',
                'product_id' => 6,
                'supplier_id' => 3,
                'quantity' => 80,
                'price' => 1000000,
                'date' => '2024-11-06',
                'notes' => 'Stok RAM DDR4',
            ],
            [
                'transaction_code' => 'IN-20241110-007',
                'product_id' => 1,
                'supplier_id' => 1,
                'quantity' => 30,
                'price' => 14500000,
                'date' => '2024-11-10',
                'notes' => 'Restok laptop ASUS ROG',
            ],
            [
                'transaction_code' => 'IN-20241115-008',
                'product_id' => 2,
                'supplier_id' => 2,
                'quantity' => 50,
                'price' => 480000,
                'date' => '2024-11-15',
                'notes' => 'Restok mouse logitech',
            ],
        ];

        foreach ($incomingGoods as $incoming) {
            // Get supplier user_id
            $supplier = Supplier::find($incoming['supplier_id']);
            
            IncomingGood::create(array_merge($incoming, [
                'status' => 'approved', // NEW - set as approved
                'created_by' => $supplier->user_id, // NEW - supplier yang input
                'approved_by' => $admin->id, // NEW - approved by admin
                'approved_at' => now(), // NEW
            ]));
            
            $product = Product::find($incoming['product_id']);
            $product->increment('stock', $incoming['quantity']);
        }

        // Create Outgoing Goods Transactions
        $this->command->info('⬆️  Creating outgoing goods transactions...');
        $outgoingGoods = [
            [
                'transaction_code' => 'OUT-20241107-001',
                'product_id' => 1,
                'customer_id' => 1,
                'quantity' => 15,
                'price' => 16000000,
                'date' => '2024-11-07',
                'notes' => 'Penjualan ke Toko Maju Jaya',
            ],
            [
                'transaction_code' => 'OUT-20241108-002',
                'product_id' => 2,
                'customer_id' => 1,
                'quantity' => 30,
                'price' => 550000,
                'date' => '2024-11-08',
                'notes' => 'Penjualan mouse ke Toko Maju Jaya',
            ],
            [
                'transaction_code' => 'OUT-20241109-003',
                'product_id' => 3,
                'customer_id' => 2,
                'quantity' => 20,
                'price' => 800000,
                'date' => '2024-11-09',
                'notes' => 'Penjualan keyboard ke Toko Sumber Rezeki',
            ],
            [
                'transaction_code' => 'OUT-20241111-004',
                'product_id' => 4,
                'customer_id' => 2,
                'quantity' => 10,
                'price' => 2200000,
                'date' => '2024-11-11',
                'notes' => 'Penjualan monitor',
            ],
            [
                'transaction_code' => 'OUT-20241112-005',
                'product_id' => 5,
                'customer_id' => 3,
                'quantity' => 25,
                'price' => 1600000,
                'date' => '2024-11-12',
                'notes' => 'Penjualan SSD',
            ],
            [
                'transaction_code' => 'OUT-20241113-006',
                'product_id' => 6,
                'customer_id' => 3,
                'quantity' => 35,
                'price' => 1100000,
                'date' => '2024-11-13',
                'notes' => 'Penjualan RAM DDR4',
            ],
            [
                'transaction_code' => 'OUT-20241116-007',
                'product_id' => 1,
                'customer_id' => 4,
                'quantity' => 20,
                'price' => 16500000,
                'date' => '2024-11-16',
                'notes' => 'Penjualan laptop ke Toko Sejahtera Abadi',
            ],
            [
                'transaction_code' => 'OUT-20241118-008',
                'product_id' => 2,
                'customer_id' => 4,
                'quantity' => 40,
                'price' => 550000,
                'date' => '2024-11-18',
                'notes' => 'Penjualan mouse',
            ],
            [
                'transaction_code' => 'OUT-20241120-009',
                'product_id' => 3,
                'customer_id' => 1,
                'quantity' => 15,
                'price' => 820000,
                'date' => '2024-11-20',
                'notes' => 'Penjualan keyboard',
            ],
            [
                'transaction_code' => 'OUT-20241122-010',
                'product_id' => 4,
                'customer_id' => 2,
                'quantity' => 8,
                'price' => 2300000,
                'date' => '2024-11-22',
                'notes' => 'Penjualan monitor LED',
            ],
        ];

        foreach ($outgoingGoods as $outgoing) {
            // Get customer user_id
            $customer = Customer::find($outgoing['customer_id']);
            
            OutgoingGood::create(array_merge($outgoing, [
                'status' => 'approved', // NEW - set as approved
                'created_by' => $customer->user_id, // NEW - customer yang input
                'approved_by' => $admin->id, // NEW - approved by admin
                'approved_at' => now(), // NEW
            ]));
            
            $product = Product::find($outgoing['product_id']);
            $product->decrement('stock', $outgoing['quantity']);
        }

        // Display Summary
        $this->command->newLine();
        $this->command->info('✅ Database seeded successfully!');
        $this->command->newLine();
        $this->command->info('📊 Summary:');
        $this->command->info('   - Users: ' . User::count() . ' (Admin: 1, Suppliers: 4, Customers: 4, Regular: 1)');
        $this->command->info('   - Categories: ' . Category::count());
        $this->command->info('   - Suppliers: ' . Supplier::count() . ' (Active: ' . Supplier::where('status', 'active')->count() . ', Pending: ' . Supplier::where('status', 'pending')->count() . ')');
        $this->command->info('   - Customers: ' . Customer::count());
        $this->command->info('   - Products: ' . Product::count());
        $this->command->info('   - Incoming Goods: ' . IncomingGood::count() . ' transactions');
        $this->command->info('   - Outgoing Goods: ' . OutgoingGood::count() . ' transactions');
        $this->command->newLine();
        $this->command->info('🔐 Login credentials:');
        $this->command->info('   Admin: admin@example.com / password');
        $this->command->info('   Supplier 1: supplier1@example.com / password');
        $this->command->info('   Supplier 2: supplier2@example.com / password');
        $this->command->info('   Supplier 3: supplier3@example.com / password');
        $this->command->info('   Supplier Pending: supplier.pending@example.com / password');
        $this->command->info('   Customer 1: customer1@example.com / password');
        $this->command->info('   Customer 2: customer2@example.com / password');
        $this->command->info('   Customer 3: customer3@example.com / password');
        $this->command->info('   Customer 4: customer4@example.com / password');
        $this->command->newLine();
        
        // Display Product Stock Summary
        $this->command->info('📦 Product Stock Summary:');
        $products = Product::with('category')->get();
        foreach ($products as $product) {
            $inTotal = $product->incomingGoods->sum('quantity');
            $outTotal = $product->outgoingGoods->sum('quantity');
            $categoryName = $product->category ? $product->category->name : 'No Category';
            $this->command->info("   - {$product->name} [{$categoryName}]: Stock = {$product->stock} (In: {$inTotal}, Out: {$outTotal})");
        }
    }
}