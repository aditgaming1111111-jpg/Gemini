export type Role = 'ADMIN' | 'CASHIER' | 'WAREHOUSE';

export interface User {
  id: number;
  username: string;
  full_name: string;
  role: Role;
  status: 'ACTIVE' | 'INACTIVE';
  created_at: string;
}

export interface Category {
  id: number;
  name: string;
  status: 'ACTIVE' | 'INACTIVE';
  created_at: string;
}

export interface Supplier {
  id: number;
  name: string;
  phone: string;
  email: string;
  address: string;
  status: 'ACTIVE' | 'INACTIVE';
  created_at: string;
}

export interface Product {
  id: number;
  sku: string;
  barcode?: string;
  name: string;
  category_id: number;
  supplier_id?: number;
  cost_price: number;
  selling_price: number;
  stock: number;
  minimum_stock: number;
  unit: string;
  status: 'ACTIVE' | 'INACTIVE';
  created_at: string;
}

export interface CartItem {
  product: Product;
  quantity: number;
  price: number;
  subtotal: number;
}

export interface TransactionDetail {
  id: number;
  transaction_id: number;
  product_id: number;
  product_name: string;
  sku: string;
  quantity: number;
  price: number;
  subtotal: number;
}

export interface Transaction {
  id: number;
  invoice_number: string;
  cashier_id: number;
  cashier_name: string;
  subtotal: number;
  discount: number;
  total: number;
  payment: number;
  change_amount: number;
  status: 'PAID' | 'VOID' | 'REFUND';
  created_at: string;
  items: TransactionDetail[];
}

export interface Purchase {
  id: number;
  purchase_number: string;
  supplier_id: number;
  supplier_name: string;
  warehouse_id: number;
  warehouse_name: string;
  product_name: string;
  quantity: number;
  cost_price: number;
  total: number;
  status: 'RECEIVED' | 'CANCELLED';
  created_at: string;
}

export type StockMovementType = 'SALE' | 'PURCHASE' | 'ADJUSTMENT' | 'RETURN' | 'VOID';

export interface StockMovement {
  id: number;
  product_id: number;
  product_name: string;
  sku: string;
  user_id: number;
  user_name: string;
  type: StockMovementType;
  quantity: number;
  stock_before: number;
  stock_after: number;
  reference_id: string;
  note: string;
  created_at: string;
}

export interface ActivityLog {
  id: number;
  user_id?: number;
  username?: string;
  role: string;
  action: string;
  module: string;
  description: string;
  ip_address: string;
  created_at: string;
}
