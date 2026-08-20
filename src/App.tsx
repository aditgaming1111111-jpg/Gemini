import React, { useState } from 'react';
import {
  User,
  Category,
  Supplier,
  Product,
  Transaction,
  Purchase,
  StockMovement,
  ActivityLog,
  CartItem,
  Role,
  StockMovementType
} from './types';
import {
  INITIAL_USERS,
  INITIAL_CATEGORIES,
  INITIAL_SUPPLIERS,
  INITIAL_PRODUCTS,
  INITIAL_TRANSACTIONS,
  INITIAL_PURCHASES,
  INITIAL_STOCK_MOVEMENTS,
  INITIAL_LOGS
} from './mockData';
import { AdminDashboard } from './components/AdminDashboard';
import { AdminUsers } from './components/AdminUsers';
import { AdminReports } from './components/AdminReports';
import { CashierPOS } from './components/CashierPOS';
import { InvoiceModal } from './components/InvoiceModal';
import { WarehouseProducts } from './components/WarehouseProducts';
import { WarehousePurchases } from './components/WarehousePurchases';
import { WarehouseStock } from './components/WarehouseStock';
import { ActivityLogsView } from './components/ActivityLogsView';
import { SecurityChecklist } from './components/SecurityChecklist';
import { CodeExplorerModal } from './components/CodeExplorerModal';
import { Forbidden403 } from './components/Forbidden403';
import {
  LayoutDashboard,
  Users,
  FileSpreadsheet,
  ShoppingCart,
  Package,
  Truck,
  Boxes,
  ShieldCheck,
  FileCode,
  LogOut,
  ChevronDown,
  Clock,
  Download,
  Terminal,
  Store
} from 'lucide-react';

export function App() {
  // Master State
  const [users, setUsers] = useState<User[]>(INITIAL_USERS);
  const [categories, setCategories] = useState<Category[]>(INITIAL_CATEGORIES);
  const [suppliers, setSuppliers] = useState<Supplier[]>(INITIAL_SUPPLIERS);
  const [products, setProducts] = useState<Product[]>(INITIAL_PRODUCTS);
  const [transactions, setTransactions] = useState<Transaction[]>(INITIAL_TRANSACTIONS);
  const [purchases, setPurchases] = useState<Purchase[]>(INITIAL_PURCHASES);
  const [stockMovements, setStockMovements] = useState<StockMovement[]>(INITIAL_STOCK_MOVEMENTS);
  const [activityLogs, setActivityLogs] = useState<ActivityLog[]>(INITIAL_LOGS);

  // Authentication & Session Simulation
  const [currentUser, setCurrentUser] = useState<User>(INITIAL_USERS[0]); // Default Admin
  const [currentView, setCurrentView] = useState<string>('dashboard');

  // Modals
  const [activeInvoice, setActiveInvoice] = useState<Transaction | null>(null);
  const [showCodeExplorer, setShowCodeExplorer] = useState(false);
  const [flashMessage, setFlashMessage] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

  const showFlash = (type: 'success' | 'error', text: string) => {
    setFlashMessage({ type, text });
    setTimeout(() => setFlashMessage(null), 4000);
  };

  const addLog = (action: string, module: string, description: string) => {
    const newLog: ActivityLog = {
      id: Date.now(),
      user_id: currentUser.id,
      username: currentUser.username,
      role: currentUser.role,
      action,
      module,
      description,
      ip_address: '127.0.0.1',
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
    };
    setActivityLogs(prev => [newLog, ...prev]);
  };

  // Switch Role Handler (Quick Switcher)
  const switchRole = (role: Role) => {
    const targetUser = users.find(u => u.role === role && u.status === 'ACTIVE') || users[0];
    setCurrentUser(targetUser);

    if (role === 'ADMIN') {
      setCurrentView('dashboard');
    } else if (role === 'CASHIER') {
      setCurrentView('pos');
    } else if (role === 'WAREHOUSE') {
      setCurrentView('products');
    }

    addLog('SWITCH_ROLE', 'AUTH', `Beralih sesi login sebagai ${targetUser.full_name} (${role})`);
    showFlash('success', `Berhasil login sebagai ${targetUser.full_name} (${role})`);
  };

  // User Management Handlers
  const handleAddUser = (userData: Omit<User, 'id' | 'created_at'>) => {
    const newUser: User = {
      ...userData,
      id: users.length + 1,
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
    };
    setUsers(prev => [...prev, newUser]);
    addLog('CREATE_USER', 'USERS', `Membuat akun pengguna baru: @${newUser.username} (${newUser.role})`);
    showFlash('success', `Pengguna @${newUser.username} berhasil dibuat.`);
  };

  const handleUpdateUser = (id: number, data: Partial<User>) => {
    setUsers(prev => prev.map(u => (u.id === id ? { ...u, ...data } : u)));
    addLog('UPDATE_USER', 'USERS', `Memperbarui data pengguna ID #${id}`);
    showFlash('success', 'Data pengguna berhasil diperbarui.');
  };

  const handleToggleUserStatus = (id: number) => {
    const target = users.find(u => u.id === id);
    if (!target) return;
    if (target.id === 1) {
      showFlash('error', 'Akun System Admin Utama tidak dapat dinonaktifkan (Protected).');
      return;
    }
    const newStatus = target.status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
    setUsers(prev => prev.map(u => (u.id === id ? { ...u, status: newStatus } : u)));
    addLog('TOGGLE_USER_STATUS', 'USERS', `Mengubah status @${target.username} menjadi ${newStatus}`);
    showFlash('success', `Status @${target.username} diubah menjadi ${newStatus}.`);
  };

  // Product Management Handlers
  const handleAddProduct = (prodData: Omit<Product, 'id' | 'created_at'>) => {
    const newProd: Product = {
      ...prodData,
      id: products.length + 1,
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
    };
    setProducts(prev => [newProd, ...prev]);

    if (newProd.stock > 0) {
      const newMovement: StockMovement = {
        id: Date.now(),
        product_id: newProd.id,
        product_name: newProd.name,
        sku: newProd.sku,
        user_id: currentUser.id,
        user_name: currentUser.full_name,
        type: 'PURCHASE',
        quantity: newProd.stock,
        stock_before: 0,
        stock_after: newProd.stock,
        reference_id: 'INIT-STOCK',
        note: 'Stok awal saat pembuatan master barang',
        created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
      };
      setStockMovements(prev => [newMovement, ...prev]);
    }

    addLog('CREATE_PRODUCT', 'WAREHOUSE', `Menambah produk baru: ${newProd.sku} - ${newProd.name}`);
    showFlash('success', `Produk "${newProd.name}" berhasil ditambahkan.`);
  };

  const handleUpdateProduct = (id: number, data: Partial<Product>) => {
    setProducts(prev => prev.map(p => (p.id === id ? { ...p, ...data } : p)));
    addLog('UPDATE_PRODUCT', 'WAREHOUSE', `Memperbarui data produk ID #${id}`);
    showFlash('success', 'Data produk berhasil diperbarui.');
  };

  const handleToggleProductStatus = (id: number) => {
    const target = products.find(p => p.id === id);
    if (!target) return;
    const newStatus = target.status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
    setProducts(prev => prev.map(p => (p.id === id ? { ...p, status: newStatus } : p)));
    addLog('TOGGLE_PRODUCT_STATUS', 'WAREHOUSE', `Mengubah status produk ${target.sku} menjadi ${newStatus}`);
    showFlash('success', `Status produk ${target.name} diubah menjadi ${newStatus}.`);
  };

  // Warehouse Purchase (Inbound Restock)
  const handleRecordPurchase = (
    supplierId: number,
    productId: number,
    quantity: number,
    costPrice: number
  ) => {
    const targetProduct = products.find(p => p.id === productId);
    const targetSupplier = suppliers.find(s => s.id === supplierId);
    if (!targetProduct || !targetSupplier) return;

    const purchaseNumber = `PUR-${new Date().toISOString().slice(0, 10).replace(/-/g, '')}-${String(
      purchases.length + 1
    ).padStart(4, '0')}`;
    const totalCost = quantity * costPrice;

    const newPurchase: Purchase = {
      id: purchases.length + 1,
      purchase_number: purchaseNumber,
      supplier_id: supplierId,
      supplier_name: targetSupplier.name,
      warehouse_id: currentUser.id,
      warehouse_name: currentUser.full_name,
      product_name: targetProduct.name,
      quantity,
      cost_price: costPrice,
      total: totalCost,
      status: 'RECEIVED',
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
    };

    const stockBefore = targetProduct.stock;
    const stockAfter = stockBefore + quantity;

    // 1. Update Product Stock & Cost Price
    setProducts(prev =>
      prev.map(p =>
        p.id === productId ? { ...p, stock: stockAfter, cost_price: costPrice } : p
      )
    );

    // 2. Add Purchase Record
    setPurchases(prev => [newPurchase, ...prev]);

    // 3. Record Stock Movement
    const newMovement: StockMovement = {
      id: Date.now(),
      product_id: productId,
      product_name: targetProduct.name,
      sku: targetProduct.sku,
      user_id: currentUser.id,
      user_name: currentUser.full_name,
      type: 'PURCHASE',
      quantity,
      stock_before: stockBefore,
      stock_after: stockAfter,
      reference_id: purchaseNumber,
      note: `Restock barang masuk via faktur ${purchaseNumber}`,
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
    };
    setStockMovements(prev => [newMovement, ...prev]);

    // 4. Log Activity
    addLog(
      'PURCHASE',
      'WAREHOUSE',
      `Mencatat pembelian faktur ${purchaseNumber} (${quantity} unit ${targetProduct.name})`
    );
    showFlash('success', `Faktur ${purchaseNumber} berhasil diproses. Stok bertambah +${quantity}.`);
  };

  // Stock Opname Adjustment
  const handleAdjustStock = (
    productId: number,
    diff: number,
    type: StockMovementType,
    note: string
  ): boolean => {
    const targetProduct = products.find(p => p.id === productId);
    if (!targetProduct) return false;

    const stockBefore = targetProduct.stock;
    const stockAfter = stockBefore + diff;

    if (stockAfter < 0) {
      showFlash('error', 'Stok tidak boleh bernilai negatif.');
      return false;
    }

    setProducts(prev =>
      prev.map(p => (p.id === productId ? { ...p, stock: stockAfter } : p))
    );

    const newMovement: StockMovement = {
      id: Date.now(),
      product_id: productId,
      product_name: targetProduct.name,
      sku: targetProduct.sku,
      user_id: currentUser.id,
      user_name: currentUser.full_name,
      type,
      quantity: diff,
      stock_before: stockBefore,
      stock_after: stockAfter,
      reference_id: `OPNAME-${new Date().toISOString().slice(0, 10).replace(/-/g, '')}`,
      note,
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
    };
    setStockMovements(prev => [newMovement, ...prev]);

    addLog(
      'STOCK_ADJUSTMENT',
      'WAREHOUSE',
      `Penyesuaian stok ${targetProduct.sku}: ${stockBefore} -> ${stockAfter} (${diff}). Catatan: ${note}`
    );
    showFlash('success', `Stok "${targetProduct.name}" berhasil disesuaikan menjadi ${stockAfter}.`);
    return true;
  };

  // Cashier POS Checkout Process (Section 9, 51 PRD Concurrency Simulation)
  const handleProcessCheckout = (
    items: CartItem[],
    subtotal: number,
    discount: number,
    total: number,
    payment: number,
    change: number
  ): Transaction | null => {
    // 1. Stock Validation Check
    for (const item of items) {
      const current = products.find(p => p.id === item.product.id);
      if (!current || current.stock < item.quantity) {
        showFlash('error', `Gagal: Stok "${item.product.name}" tidak mencukupi saat proses checkout.`);
        return null;
      }
    }

    // 2. Generate Invoice Number (INV-YYYYMMDD-XXXX)
    const invoiceNumber = `INV-${new Date().toISOString().slice(0, 10).replace(/-/g, '')}-${String(
      transactions.length + 1
    ).padStart(4, '0')}`;

    const newTrx: Transaction = {
      id: transactions.length + 1,
      invoice_number: invoiceNumber,
      cashier_id: currentUser.id,
      cashier_name: currentUser.full_name,
      subtotal,
      discount,
      total,
      payment,
      change_amount: change,
      status: 'PAID',
      created_at: new Date().toISOString().replace('T', ' ').slice(0, 19),
      items: items.map((item, idx) => ({
        id: idx + 1,
        transaction_id: transactions.length + 1,
        product_id: item.product.id,
        product_name: item.product.name,
        sku: item.product.sku,
        quantity: item.quantity,
        price: item.price,
        subtotal: item.subtotal
      }))
    };

    // 3. Decrement Product Stock & Create Movements
    const updatedProducts = [...products];
    const newMovements: StockMovement[] = [];

    items.forEach(item => {
      const idx = updatedProducts.findIndex(p => p.id === item.product.id);
      if (idx !== -1) {
        const stockBefore = updatedProducts[idx].stock;
        const stockAfter = stockBefore - item.quantity;
        updatedProducts[idx] = { ...updatedProducts[idx], stock: stockAfter };

        newMovements.push({
          id: Date.now() + Math.random(),
          product_id: item.product.id,
          product_name: item.product.name,
          sku: item.product.sku,
          user_id: currentUser.id,
          user_name: currentUser.full_name,
          type: 'SALE',
          quantity: -item.quantity,
          stock_before: stockBefore,
          stock_after: stockAfter,
          reference_id: invoiceNumber,
          note: `Stok produk ${item.product.sku} berkurang dari ${stockBefore} menjadi ${stockAfter} karena transaksi ${invoiceNumber}.`,
          created_at: new Date().toISOString().replace('T', ' ').slice(0, 19)
        });
      }
    });

    setProducts(updatedProducts);
    setStockMovements(prev => [...newMovements, ...prev]);
    setTransactions(prev => [newTrx, ...prev]);

    // 4. Log Activity
    addLog(
      'TRANSACTION',
      'POS',
      `Kasir ${currentUser.full_name} menyelesaikan transaksi ${invoiceNumber} senilai Rp ${total.toLocaleString(
        'id-ID'
      )}`
    );

    showFlash('success', `Transaksi ${invoiceNumber} berhasil diselesaikan.`);
    return newTrx;
  };

  // RBAC Permission Check for Active View
  const isViewAllowed = (view: string, role: Role): boolean => {
    if (view === 'security' || view === 'code') return true;
    if (role === 'ADMIN') return true;
    if (role === 'CASHIER') {
      return ['pos', 'reports'].includes(view);
    }
    if (role === 'WAREHOUSE') {
      return ['products', 'purchases', 'stock', 'warehouse-activity'].includes(view);
    }
    return false;
  };

  // Navigation Items per Role
  const getNavItems = () => {
    if (currentUser.role === 'ADMIN') {
      return [
        { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
        { id: 'users', label: 'Pengguna', icon: Users },
        { id: 'reports', label: 'Laporan Penjualan', icon: FileSpreadsheet },
        { id: 'activity', label: 'Audit Trail Logs', icon: Clock },
        { id: 'security', label: 'Arsitektur Keamanan', icon: ShieldCheck }
      ];
    } else if (currentUser.role === 'CASHIER') {
      return [
        { id: 'pos', label: 'Mesin Kasir (POS)', icon: ShoppingCart },
        { id: 'security', label: 'Standar Keamanan', icon: ShieldCheck }
      ];
    } else {
      return [
        { id: 'products', label: 'Master Barang', icon: Package },
        { id: 'purchases', label: 'Barang Masuk', icon: Truck },
        { id: 'stock', label: 'Monitoring Stok', icon: Boxes },
        { id: 'activity', label: 'Log Gudang', icon: Clock },
        { id: 'security', label: 'Standar Keamanan', icon: ShieldCheck }
      ];
    }
  };

  const navItems = getNavItems();
  const currentViewAllowed = isViewAllowed(currentView, currentUser.role);

  return (
    <div className="min-h-screen bg-neutral-50 text-neutral-900 font-sans flex flex-col selection:bg-neutral-900 selection:text-white">
      {/* Top Header Bar */}
      <header className="sticky top-0 z-40 bg-white border-b border-neutral-200 shadow-xs">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
          {/* Logo & Store Info */}
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-lg bg-neutral-900 text-white flex items-center justify-center font-bold shadow-xs">
              <Store className="w-4 h-4" />
            </div>
            <div>
              <div className="flex items-center gap-2">
                <span className="font-bold text-xs tracking-tight text-neutral-900">MINIMALIST STORE ID</span>
                <span className="text-[10px] font-mono font-medium px-1.5 py-0.2 bg-neutral-100 rounded text-neutral-600">
                  PHP Native PRD
                </span>
              </div>
              <p className="text-[10px] text-neutral-400">Multi-Role Store Management & POS System</p>
            </div>
          </div>

          {/* Right Header Actions */}
          <div className="flex items-center gap-2 sm:gap-3">
            {/* Quick Role Switcher */}
            <div className="flex items-center bg-neutral-100 p-1 rounded-xl text-xs">
              <span className="text-[10px] text-neutral-500 font-medium px-2 hidden md:inline">Simulasi Role:</span>
              <button
                onClick={() => switchRole('ADMIN')}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-all ${
                  currentUser.role === 'ADMIN'
                    ? 'bg-white text-neutral-900 shadow-xs'
                    : 'text-neutral-600 hover:text-neutral-900'
                }`}
              >
                Admin
              </button>
              <button
                onClick={() => switchRole('CASHIER')}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-all ${
                  currentUser.role === 'CASHIER'
                    ? 'bg-white text-neutral-900 shadow-xs'
                    : 'text-neutral-600 hover:text-neutral-900'
                }`}
              >
                Kasir
              </button>
              <button
                onClick={() => switchRole('WAREHOUSE')}
                className={`px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-all ${
                  currentUser.role === 'WAREHOUSE'
                    ? 'bg-white text-neutral-900 shadow-xs'
                    : 'text-neutral-600 hover:text-neutral-900'
                }`}
              >
                Gudang
              </button>
            </div>

            {/* PHP Code Explorer & ZIP Downloader */}
            <button
              onClick={() => setShowCodeExplorer(true)}
              className="inline-flex items-center gap-1.5 px-3 py-1.5 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-lg shadow-xs transition-colors"
            >
              <FileCode className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">PHP Code & ZIP</span>
            </button>
          </div>
        </div>
      </header>

      {/* Main Sub-Navigation Bar */}
      <nav className="bg-white border-b border-neutral-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between overflow-x-auto">
          <div className="flex items-center gap-1 py-1">
            {navItems.map(item => {
              const Icon = item.icon;
              const isActive = currentView === item.id;
              return (
                <button
                  key={item.id}
                  onClick={() => setCurrentView(item.id)}
                  className={`inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg transition-colors whitespace-nowrap ${
                    isActive
                      ? 'bg-neutral-100 text-neutral-900'
                      : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900'
                  }`}
                >
                  <Icon className={`w-3.5 h-3.5 ${isActive ? 'text-neutral-900' : 'text-neutral-400'}`} />
                  <span>{item.label}</span>
                </button>
              );
            })}
          </div>

          <div className="text-[11px] text-neutral-500 py-2 hidden lg:flex items-center gap-2">
            <span>Login:</span>
            <strong className="text-neutral-900">{currentUser.full_name}</strong>
            <span className="font-mono text-[10px] px-1.5 py-0.5 rounded bg-neutral-100 text-neutral-600">
              {currentUser.role}
            </span>
          </div>
        </div>
      </nav>

      {/* Flash Alert Banner */}
      {flashMessage && (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 w-full pt-4 animate-in fade-in slide-in-from-top-2 duration-150">
          <div
            className={`p-3 rounded-xl text-xs font-medium border flex items-center justify-between ${
              flashMessage.type === 'success'
                ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                : 'bg-red-50 text-red-800 border-red-200'
            }`}
          >
            <span>{flashMessage.text}</span>
            <button onClick={() => setFlashMessage(null)} className="text-[10px] underline ml-2">
              Tutup
            </button>
          </div>
        </div>
      )}

      {/* Main Content View */}
      <main className="max-w-7xl mx-auto px-4 sm:px-6 py-6 w-full flex-1">
        {!currentViewAllowed ? (
          <Forbidden403
            currentRole={currentUser.role}
            requiredRole="ADMIN"
            onBack={() => setCurrentView(currentUser.role === 'CASHIER' ? 'pos' : 'products')}
          />
        ) : (
          <>
            {currentView === 'dashboard' && (
              <AdminDashboard
                users={users}
                products={products}
                transactions={transactions}
                onNavigate={view => setCurrentView(view)}
              />
            )}

            {currentView === 'users' && (
              <AdminUsers
                users={users}
                onAddUser={handleAddUser}
                onUpdateUser={handleUpdateUser}
                onToggleStatus={handleToggleUserStatus}
              />
            )}

            {currentView === 'reports' && (
              <AdminReports
                transactions={transactions}
                purchases={purchases}
                cashiers={users.filter(u => u.role === 'CASHIER')}
                onViewInvoice={t => setActiveInvoice(t)}
              />
            )}

            {currentView === 'pos' && (
              <CashierPOS
                products={products}
                currentUser={currentUser}
                onProcessCheckout={handleProcessCheckout}
                onViewInvoice={t => setActiveInvoice(t)}
                myTransactions={transactions.filter(t => t.cashier_id === currentUser.id)}
              />
            )}

            {currentView === 'products' && (
              <WarehouseProducts
                products={products}
                categories={categories}
                suppliers={suppliers}
                onAddProduct={handleAddProduct}
                onUpdateProduct={handleUpdateProduct}
                onToggleStatus={handleToggleProductStatus}
              />
            )}

            {currentView === 'purchases' && (
              <WarehousePurchases
                purchases={purchases}
                products={products}
                suppliers={suppliers}
                currentUser={currentUser}
                onRecordPurchase={handleRecordPurchase}
              />
            )}

            {currentView === 'stock' && (
              <WarehouseStock
                products={products}
                categories={categories}
                movements={stockMovements}
                onAdjustStock={handleAdjustStock}
              />
            )}

            {currentView === 'activity' && <ActivityLogsView logs={activityLogs} />}

            {currentView === 'security' && <SecurityChecklist />}
          </>
        )}
      </main>

      {/* Invoice / Thermal Receipt Modal */}
      <InvoiceModal
        transaction={activeInvoice}
        onClose={() => setActiveInvoice(null)}
        onNewTransaction={() => {
          setActiveInvoice(null);
          setCurrentView('pos');
        }}
      />

      {/* PHP Source Code & ZIP Downloader Modal */}
      <CodeExplorerModal
        isOpen={showCodeExplorer}
        onClose={() => setShowCodeExplorer(false)}
      />

      {/* Footer */}
      <footer className="bg-white border-t border-neutral-200 py-4 text-center text-xs text-neutral-400">
        <div className="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
          <span>&copy; 2026 {currentUser.role} Panel — Sistem Manajemen Toko PRD Compliance.</span>
          <div className="flex items-center gap-4 text-[11px] text-neutral-500">
            <span>PDO Prepared Statements</span>
            <span>&bull;</span>
            <span>Bcrypt Hashing</span>
            <span>&bull;</span>
            <span>Anti-Brute Force</span>
            <span>&bull;</span>
            <span>CSRF Protected</span>
          </div>
        </div>
      </footer>
    </div>
  );
}

export default App;
