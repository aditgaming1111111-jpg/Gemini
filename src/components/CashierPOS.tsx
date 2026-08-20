import React, { useState, useEffect, useRef } from 'react';
import { Product, CartItem, Transaction, User } from '../types';
import { Search, ShoppingCart, Plus, Minus, Trash2, CheckCircle2, AlertCircle, RefreshCw, Barcode, History, User as UserIcon } from 'lucide-react';

interface CashierPOSProps {
  products: Product[];
  currentUser: User;
  onProcessCheckout: (
    items: CartItem[],
    subtotal: number,
    discount: number,
    total: number,
    payment: number,
    change: number
  ) => Transaction | null;
  onViewInvoice: (t: Transaction) => void;
  myTransactions: Transaction[];
}

export const CashierPOS: React.FC<CashierPOSProps> = ({
  products,
  currentUser,
  onProcessCheckout,
  onViewInvoice,
  myTransactions
}) => {
  const [searchTerm, setSearchTerm] = useState('');
  const [cart, setCart] = useState<CartItem[]>([]);
  const [discount, setDiscount] = useState<number>(0);
  const [payment, setPayment] = useState<number>(0);
  const [errorMsg, setErrorMsg] = useState<string>('');
  const [activeTab, setActiveTab] = useState<'pos' | 'history'>('pos');

  const searchInputRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    searchInputRef.current?.focus();
  }, []);

  const activeProducts = products.filter(p => p.status === 'ACTIVE');
  const filteredProducts = activeProducts.filter(p => {
    const q = searchTerm.toLowerCase();
    return (
      p.name.toLowerCase().includes(q) ||
      p.sku.toLowerCase().includes(q) ||
      (p.barcode && p.barcode.toLowerCase().includes(q))
    );
  });

  const addToCart = (product: Product) => {
    setErrorMsg('');
    if (product.stock <= 0) {
      setErrorMsg(`Produk "${product.name}" habis (Stok: 0).`);
      return;
    }

    setCart(prev => {
      const existing = prev.find(item => item.product.id === product.id);
      if (existing) {
        if (existing.quantity + 1 > product.stock) {
          setErrorMsg(`Jumlah melebihi stok tersedia (${product.stock} ${product.unit}).`);
          return prev;
        }
        return prev.map(item =>
          item.product.id === product.id
            ? { ...item, quantity: item.quantity + 1, subtotal: (item.quantity + 1) * item.price }
            : item
        );
      } else {
        return [
          ...prev,
          {
            product,
            quantity: 1,
            price: product.selling_price,
            subtotal: product.selling_price
          }
        ];
      }
    });
  };

  const updateQuantity = (productId: number, delta: number) => {
    setErrorMsg('');
    setCart(prev => {
      return prev
        .map(item => {
          if (item.product.id === productId) {
            const newQty = item.quantity + delta;
            if (newQty <= 0) return null;
            if (newQty > item.product.stock) {
              setErrorMsg(`Stok tidak mencukupi (Maksimal: ${item.product.stock}).`);
              return item;
            }
            return {
              ...item,
              quantity: newQty,
              subtotal: newQty * item.price
            };
          }
          return item;
        })
        .filter(Boolean) as CartItem[];
    });
  };

  const removeItem = (productId: number) => {
    setCart(prev => prev.filter(item => item.product.id !== productId));
  };

  const clearCart = () => {
    setCart([]);
    setDiscount(0);
    setPayment(0);
    setErrorMsg('');
  };

  const subtotal = cart.reduce((acc, item) => acc + item.subtotal, 0);
  const total = Math.max(0, subtotal - (discount || 0));
  const change = payment > 0 ? Math.max(0, payment - total) : 0;
  const isPaymentValid = payment >= total && total > 0;

  const handleCheckout = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');

    if (cart.length === 0) {
      setErrorMsg('Keranjang belanja masih kosong.');
      return;
    }

    if (payment < total) {
      setErrorMsg(`Uang pembayaran kurang Rp ${(total - payment).toLocaleString('id-ID')}.`);
      return;
    }

    const trx = onProcessCheckout(cart, subtotal, discount, total, payment, change);
    if (trx) {
      clearCart();
      onViewInvoice(trx);
    }
  };

  const formatRupiah = (num: number) => 'Rp ' + num.toLocaleString('id-ID');

  return (
    <div className="space-y-4">
      {/* Top Bar with Mode Toggle */}
      <div className="flex items-center justify-between bg-white border border-neutral-200/80 rounded-xl p-3.5 shadow-xs">
        <div className="flex items-center gap-3">
          <div className="w-8 h-8 rounded-lg bg-neutral-900 text-white flex items-center justify-center font-bold text-xs">
            POS
          </div>
          <div>
            <h2 className="text-xs font-bold text-neutral-900">Kasir: {currentUser.full_name}</h2>
            <p className="text-[10px] text-neutral-400 font-mono">Terminal Active • Shift Pagi/Sore</p>
          </div>
        </div>

        <div className="flex items-center gap-2">
          <button
            onClick={() => setActiveTab('pos')}
            className={`px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors ${
              activeTab === 'pos' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100'
            }`}
          >
            <ShoppingCart className="w-3.5 h-3.5" />
            <span>Kasir POS</span>
          </button>
          <button
            onClick={() => setActiveTab('history')}
            className={`px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors ${
              activeTab === 'history' ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-100'
            }`}
          >
            <History className="w-3.5 h-3.5" />
            <span>Riwayat Saya ({myTransactions.length})</span>
          </button>
        </div>
      </div>

      {activeTab === 'history' ? (
        <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
          <div className="px-4 py-3 border-b border-neutral-200 flex justify-between items-center">
            <h3 className="text-xs font-bold text-neutral-900 uppercase tracking-wider">Histori Transaksi Akun Anda</h3>
            <span className="text-[11px] text-neutral-400">IDOR Protected: Hanya transaksi Anda yang ditampilkan</span>
          </div>
          <table className="w-full text-xs text-left">
            <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
              <tr>
                <th className="px-4 py-3">No Invoice</th>
                <th className="px-4 py-3">Waktu</th>
                <th className="px-4 py-3 text-right">Subtotal</th>
                <th className="px-4 py-3 text-right">Diskon</th>
                <th className="px-4 py-3 text-right">Total</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {myTransactions.length === 0 ? (
                <tr>
                  <td colSpan={6} className="text-center py-8 text-neutral-400">Belum ada transaksi di akun Anda.</td>
                </tr>
              ) : (
                myTransactions.map(t => (
                  <tr key={t.id} className="hover:bg-neutral-50/50">
                    <td className="px-4 py-3 font-mono font-bold">{t.invoice_number}</td>
                    <td className="px-4 py-3 text-neutral-500 text-[11px]">{new Date(t.created_at).toLocaleString('id-ID')}</td>
                    <td className="px-4 py-3 text-right">{formatRupiah(t.subtotal)}</td>
                    <td className="px-4 py-3 text-right text-red-600">{t.discount > 0 ? `- ${formatRupiah(t.discount)}` : '-'}</td>
                    <td className="px-4 py-3 text-right font-bold text-neutral-900">{formatRupiah(t.total)}</td>
                    <td className="px-4 py-3 text-right">
                      <button
                        onClick={() => onViewInvoice(t)}
                        className="px-2.5 py-1 border border-neutral-200 rounded text-[11px] font-medium text-neutral-700 hover:bg-neutral-100"
                      >
                        Lihat Struk
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      ) : (
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5">
          {/* Left Column: Product Search & Grid */}
          <div className="lg:col-span-7 space-y-4">
            {/* Search Input */}
            <div className="relative">
              <input
                ref={searchInputRef}
                type="text"
                value={searchTerm}
                onChange={e => setSearchTerm(e.target.value)}
                placeholder="Cari nama barang, SKU, atau scan barcode (e.g. SKU-001)..."
                className="w-full pl-9 pr-4 py-2.5 bg-white border border-neutral-200 rounded-xl text-xs focus:outline-none focus:border-neutral-900 shadow-xs"
              />
              <Search className="w-4 h-4 text-neutral-400 absolute left-3 top-3" />
            </div>

            {/* Error Message Bar */}
            {errorMsg && (
              <div className="p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl flex items-center gap-2 animate-in fade-in">
                <AlertCircle className="w-4 h-4 shrink-0 text-red-500" />
                <span>{errorMsg}</span>
              </div>
            )}

            {/* Product Cards Grid */}
            <div className="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-[560px] overflow-y-auto pr-1">
              {filteredProducts.map(p => {
                const isOutOfStock = p.stock <= 0;
                return (
                  <button
                    key={p.id}
                    type="button"
                    disabled={isOutOfStock}
                    onClick={() => addToCart(p)}
                    className={`text-left p-3 rounded-xl border transition-all flex flex-col justify-between ${
                      isOutOfStock
                        ? 'bg-neutral-100/60 border-neutral-200 opacity-60 cursor-not-allowed'
                        : 'bg-white border-neutral-200/90 hover:border-neutral-900 hover:shadow-xs cursor-pointer'
                    }`}
                  >
                    <div>
                      <div className="flex items-center justify-between text-[10px] text-neutral-400 font-mono">
                        <span>{p.sku}</span>
                        <span className={`px-1.5 py-0.2 rounded font-sans font-semibold ${
                          p.stock <= p.minimum_stock ? 'bg-amber-100 text-amber-800' : 'bg-neutral-100 text-neutral-600'
                        }`}>
                          Stok: {p.stock}
                        </span>
                      </div>
                      <h4 className="text-xs font-bold text-neutral-900 line-clamp-2 mt-1">{p.name}</h4>
                    </div>

                    <div className="mt-3 pt-2 border-t border-neutral-100 flex items-center justify-between">
                      <span className="text-xs font-bold text-neutral-900">{formatRupiah(p.selling_price)}</span>
                      <span className="w-5 h-5 rounded-full bg-neutral-900 text-white flex items-center justify-center text-[10px] font-bold">
                        +
                      </span>
                    </div>
                  </button>
                );
              })}
            </div>
          </div>

          {/* Right Column: Active Cart & Checkout Box (Section 9 PRD) */}
          <div className="lg:col-span-5">
            <div className="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-xs flex flex-col h-full justify-between">
              <div>
                <div className="flex items-center justify-between pb-3 border-b border-neutral-200">
                  <div className="flex items-center gap-1.5">
                    <ShoppingCart className="w-4 h-4 text-neutral-900" />
                    <h3 className="text-xs font-bold uppercase tracking-wider text-neutral-900">Keranjang Belanja</h3>
                  </div>
                  {cart.length > 0 && (
                    <button
                      onClick={clearCart}
                      className="text-[11px] text-red-600 hover:underline flex items-center gap-0.5"
                    >
                      <Trash2 className="w-3 h-3" />
                      <span>Reset</span>
                    </button>
                  )}
                </div>

                {/* Cart Items List */}
                <div className="py-2 space-y-2 max-h-56 overflow-y-auto">
                  {cart.length === 0 ? (
                    <div className="py-10 text-center text-neutral-400 text-xs">
                      <ShoppingCart className="w-8 h-8 mx-auto mb-2 opacity-30" />
                      <p>Keranjang masih kosong.</p>
                      <p className="text-[10px] text-neutral-400 mt-0.5">Pilih produk di sebelah kiri untuk menambahkan.</p>
                    </div>
                  ) : (
                    cart.map(item => (
                      <div key={item.product.id} className="flex items-center justify-between p-2 rounded-lg bg-neutral-50 text-xs">
                        <div className="flex-1 pr-2">
                          <div className="font-semibold text-neutral-900 truncate">{item.product.name}</div>
                          <div className="text-[10px] text-neutral-500">
                            {formatRupiah(item.price)} / {item.product.unit}
                          </div>
                        </div>

                        {/* Qty Controls */}
                        <div className="flex items-center gap-1.5">
                          <button
                            onClick={() => updateQuantity(item.product.id, -1)}
                            className="w-5 h-5 rounded bg-white border border-neutral-300 text-neutral-700 flex items-center justify-center hover:bg-neutral-100"
                          >
                            <Minus className="w-3 h-3" />
                          </button>
                          <span className="w-6 text-center font-bold font-mono">{item.quantity}</span>
                          <button
                            onClick={() => updateQuantity(item.product.id, 1)}
                            className="w-5 h-5 rounded bg-white border border-neutral-300 text-neutral-700 flex items-center justify-center hover:bg-neutral-100"
                          >
                            <Plus className="w-3 h-3" />
                          </button>
                        </div>

                        <div className="w-20 text-right font-bold text-neutral-900 pl-2">
                          {formatRupiah(item.subtotal)}
                        </div>
                      </div>
                    ))
                  )}
                </div>
              </div>

              {/* Checkout Calculation Form */}
              <form onSubmit={handleCheckout} className="pt-3 border-t border-neutral-200 space-y-3">
                <div className="space-y-1.5 text-xs text-neutral-600">
                  <div className="flex justify-between">
                    <span>Subtotal</span>
                    <span className="font-semibold text-neutral-900">{formatRupiah(subtotal)}</span>
                  </div>

                  <div className="flex items-center justify-between">
                    <span>Diskon (Rp)</span>
                    <input
                      type="number"
                      min="0"
                      value={discount || ''}
                      onChange={e => setDiscount(Number(e.target.value) || 0)}
                      placeholder="0"
                      className="w-24 px-2 py-1 text-right text-xs border border-neutral-300 rounded focus:outline-none focus:border-neutral-900 font-mono text-red-600"
                    />
                  </div>

                  <div className="flex justify-between text-sm font-bold text-neutral-900 pt-1.5 border-t border-neutral-200">
                    <span>Total Bayar</span>
                    <span>{formatRupiah(total)}</span>
                  </div>
                </div>

                <div className="space-y-1.5 pt-2">
                  <label className="block text-[11px] font-semibold uppercase tracking-wider text-neutral-700">
                    Uang Diterima / Cash (Rp) *
                  </label>
                  <div className="flex gap-2">
                    <input
                      type="number"
                      min="0"
                      value={payment || ''}
                      onChange={e => setPayment(Number(e.target.value) || 0)}
                      required
                      placeholder="Nominal uang..."
                      className="flex-1 px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 font-mono font-bold"
                    />
                    <button
                      type="button"
                      onClick={() => setPayment(total)}
                      className="px-2.5 py-1 text-[10px] font-semibold border border-neutral-200 rounded-lg bg-neutral-50 hover:bg-neutral-100"
                    >
                      Uang Pas
                    </button>
                  </div>
                </div>

                {/* Change */}
                <div className="flex justify-between items-center text-xs p-2.5 rounded-lg bg-neutral-100">
                  <span className="font-semibold text-neutral-700">Kembalian:</span>
                  <span className="font-bold text-emerald-700 text-sm">{formatRupiah(change)}</span>
                </div>

                <button
                  type="submit"
                  disabled={!isPaymentValid}
                  className={`w-full py-2.5 rounded-xl text-xs font-bold shadow-xs transition-all ${
                    isPaymentValid
                      ? 'bg-neutral-900 hover:bg-black text-white cursor-pointer'
                      : 'bg-neutral-200 text-neutral-400 cursor-not-allowed'
                  }`}
                >
                  Bayar & Cetak Struk &rarr;
                </button>
              </form>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
