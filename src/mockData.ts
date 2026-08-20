import { User, Category, Supplier, Product, Transaction, StockMovement, ActivityLog, Purchase } from './types';

export const INITIAL_USERS: User[] = [
  {
    id: 1,
    username: 'admin',
    full_name: 'Administrator Toko',
    role: 'ADMIN',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 2,
    username: 'cashier',
    full_name: 'Kasir Utama',
    role: 'CASHIER',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:30:00'
  },
  {
    id: 3,
    username: 'warehouse',
    full_name: 'Staff Gudang',
    role: 'WAREHOUSE',
    status: 'ACTIVE',
    created_at: '2026-08-01 09:00:00'
  }
];

export const INITIAL_CATEGORIES: Category[] = [
  { id: 1, name: 'Sepatu', status: 'ACTIVE', created_at: '2026-08-01 08:00:00' },
  { id: 2, name: 'Pakaian', status: 'ACTIVE', created_at: '2026-08-01 08:00:00' },
  { id: 3, name: 'Aksesoris', status: 'ACTIVE', created_at: '2026-08-01 08:00:00' },
  { id: 4, name: 'Elektronik', status: 'ACTIVE', created_at: '2026-08-01 08:00:00' },
  { id: 5, name: 'Lainnya', status: 'ACTIVE', created_at: '2026-08-01 08:00:00' },
];

export const INITIAL_SUPPLIERS: Supplier[] = [
  {
    id: 1,
    name: 'PT Mitra Garment Nusantara',
    phone: '081234567890',
    email: 'kontak@mitragarment.co.id',
    address: 'Jl. Industri No. 45, Bandung',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 2,
    name: 'CV Footwear Sukses Mandiri',
    phone: '081298765432',
    email: 'sales@footwearmandiri.com',
    address: 'Jl. Cibaduyut Raya No. 12, Bandung',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 3,
    name: 'PT Gadget & Aksesoris Asia',
    phone: '081377889900',
    email: 'support@gadgetasia.id',
    address: 'Mangga Dua Square Lt. 2, Jakarta',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  }
];

export const INITIAL_PRODUCTS: Product[] = [
  {
    id: 1,
    sku: 'SKU-001',
    barcode: '899123456701',
    name: 'Sepatu Sneakers Minimalist Black 42',
    category_id: 1,
    supplier_id: 2,
    cost_price: 180000,
    selling_price: 275000,
    stock: 25,
    minimum_stock: 5,
    unit: 'pasang',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 2,
    sku: 'SKU-002',
    barcode: '899123456702',
    name: 'Sepatu Running Ultra Light White 41',
    category_id: 1,
    supplier_id: 2,
    cost_price: 220000,
    selling_price: 349000,
    stock: 18,
    minimum_stock: 5,
    unit: 'pasang',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 3,
    sku: 'SKU-003',
    barcode: '899123456703',
    name: 'Kaos Polos Heavy Cotton Hitam L',
    category_id: 2,
    supplier_id: 1,
    cost_price: 45000,
    selling_price: 85000,
    stock: 50,
    minimum_stock: 10,
    unit: 'pcs',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 4,
    sku: 'SKU-004',
    barcode: '899123456704',
    name: 'Kemeja Linen Oversized Putih M',
    category_id: 2,
    supplier_id: 1,
    cost_price: 85000,
    selling_price: 159000,
    stock: 12,
    minimum_stock: 5,
    unit: 'pcs',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 5,
    sku: 'SKU-005',
    barcode: '899123456705',
    name: 'Dompet Kulit Premium Bifold',
    category_id: 3,
    supplier_id: 3,
    cost_price: 60000,
    selling_price: 120000,
    stock: 4,
    minimum_stock: 5,
    unit: 'pcs',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 6,
    sku: 'SKU-006',
    barcode: '899123456706',
    name: 'Topi Baseball Monokrom Cap',
    category_id: 3,
    supplier_id: 3,
    cost_price: 30000,
    selling_price: 65000,
    stock: 30,
    minimum_stock: 8,
    unit: 'pcs',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  },
  {
    id: 7,
    sku: 'SKU-007',
    barcode: '899123456707',
    name: 'Kabel Fast Charging Type-C 65W',
    category_id: 4,
    supplier_id: 3,
    cost_price: 25000,
    selling_price: 55000,
    stock: 40,
    minimum_stock: 10,
    unit: 'pcs',
    status: 'ACTIVE',
    created_at: '2026-08-01 08:00:00'
  }
];

export const INITIAL_TRANSACTIONS: Transaction[] = [
  {
    id: 1,
    invoice_number: 'INV-20260819-0001',
    cashier_id: 2,
    cashier_name: 'Kasir Utama',
    subtotal: 550000,
    discount: 25000,
    total: 525000,
    payment: 600000,
    change_amount: 75000,
    status: 'PAID',
    created_at: '2026-08-19 14:15:00',
    items: [
      {
        id: 1,
        transaction_id: 1,
        product_id: 1,
        product_name: 'Sepatu Sneakers Minimalist Black 42',
        sku: 'SKU-001',
        quantity: 2,
        price: 275000,
        subtotal: 550000
      }
    ]
  },
  {
    id: 2,
    invoice_number: 'INV-20260819-0002',
    cashier_id: 2,
    cashier_name: 'Kasir Utama',
    subtotal: 150000,
    discount: 0,
    total: 150000,
    payment: 150000,
    change_amount: 0,
    status: 'PAID',
    created_at: '2026-08-19 16:40:00',
    items: [
      {
        id: 2,
        transaction_id: 2,
        product_id: 3,
        product_name: 'Kaos Polos Heavy Cotton Hitam L',
        sku: 'SKU-003',
        quantity: 1,
        price: 85000,
        subtotal: 85000
      },
      {
        id: 3,
        transaction_id: 2,
        product_id: 6,
        product_name: 'Topi Baseball Monokrom Cap',
        sku: 'SKU-006',
        quantity: 1,
        price: 65000,
        subtotal: 65000
      }
    ]
  }
];

export const INITIAL_PURCHASES: Purchase[] = [
  {
    id: 1,
    purchase_number: 'PUR-20260818-0001',
    supplier_id: 2,
    supplier_name: 'CV Footwear Sukses Mandiri',
    warehouse_id: 3,
    warehouse_name: 'Staff Gudang',
    product_name: 'Sepatu Sneakers Minimalist Black 42',
    quantity: 20,
    cost_price: 180000,
    total: 3600000,
    status: 'RECEIVED',
    created_at: '2026-08-18 10:00:00'
  }
];

export const INITIAL_STOCK_MOVEMENTS: StockMovement[] = [
  {
    id: 1,
    product_id: 1,
    product_name: 'Sepatu Sneakers Minimalist Black 42',
    sku: 'SKU-001',
    user_id: 3,
    user_name: 'Staff Gudang',
    type: 'PURCHASE',
    quantity: 20,
    stock_before: 7,
    stock_after: 27,
    reference_id: 'PUR-20260818-0001',
    note: 'Restock barang masuk dari CV Footwear Sukses Mandiri',
    created_at: '2026-08-18 10:00:00'
  },
  {
    id: 2,
    product_id: 1,
    product_name: 'Sepatu Sneakers Minimalist Black 42',
    sku: 'SKU-001',
    user_id: 2,
    user_name: 'Kasir Utama',
    type: 'SALE',
    quantity: -2,
    stock_before: 27,
    stock_after: 25,
    reference_id: 'INV-20260819-0001',
    note: 'Stok produk SKU-001 berkurang dari 27 menjadi 25 karena transaksi INV-20260819-0001.',
    created_at: '2026-08-19 14:15:00'
  }
];

export const INITIAL_LOGS: ActivityLog[] = [
  {
    id: 1,
    user_id: 1,
    username: 'admin',
    role: 'ADMIN',
    action: 'SYSTEM_INITIALIZATION',
    module: 'SYSTEM',
    description: 'Sistem berhasil diinisialisasi dengan master data awal.',
    ip_address: '127.0.0.1',
    created_at: '2026-08-19 08:00:00'
  },
  {
    id: 2,
    user_id: 3,
    username: 'warehouse',
    role: 'WAREHOUSE',
    action: 'PURCHASE',
    module: 'WAREHOUSE',
    description: 'Gudang mencatat pembelian PUR-20260818-0001 untuk Sepatu Sneakers (20 unit)',
    ip_address: '127.0.0.1',
    created_at: '2026-08-18 10:00:00'
  },
  {
    id: 3,
    user_id: 2,
    username: 'cashier',
    role: 'CASHIER',
    action: 'TRANSACTION',
    module: 'POS',
    description: 'Kasir menyelesaikan transaksi INV-20260819-0001 senilai Rp 525.000',
    ip_address: '127.0.0.1',
    created_at: '2026-08-19 14:15:00'
  }
];
