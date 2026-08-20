import React, { useState } from 'react';
import { Purchase, Product, Supplier, User } from '../types';
import { Plus, Truck, CheckCircle2, ArrowDownLeft } from 'lucide-react';

interface WarehousePurchasesProps {
  purchases: Purchase[];
  products: Product[];
  suppliers: Supplier[];
  currentUser: User;
  onRecordPurchase: (
    supplierId: number,
    productId: number,
    quantity: number,
    costPrice: number
  ) => void;
}

export const WarehousePurchases: React.FC<WarehousePurchasesProps> = ({
  purchases,
  products,
  suppliers,
  currentUser,
  onRecordPurchase
}) => {
  const [showModal, setShowModal] = useState(false);
  const [supplierId, setSupplierId] = useState<number>(suppliers[0]?.id || 1);
  const [productId, setProductId] = useState<number>(products[0]?.id || 1);
  const [quantity, setQuantity] = useState<number>(10);
  const [costPrice, setCostPrice] = useState<number>(0);
  const [error, setError] = useState('');

  const activeProducts = products.filter(p => p.status === 'ACTIVE');

  const openModal = () => {
    const firstProd = activeProducts[0];
    setSupplierId(suppliers[0]?.id || 1);
    setProductId(firstProd?.id || 1);
    setCostPrice(firstProd?.cost_price || 0);
    setQuantity(10);
    setError('');
    setShowModal(true);
  };

  const handleProductSelect = (id: number) => {
    setProductId(id);
    const prod = products.find(p => p.id === id);
    if (prod) {
      setCostPrice(prod.cost_price);
      if (prod.supplier_id) {
        setSupplierId(prod.supplier_id);
      }
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (quantity <= 0 || costPrice < 0) {
      setError('Kuantitas dan Harga Beli harus valid.');
      return;
    }

    onRecordPurchase(supplierId, productId, quantity, costPrice);
    setShowModal(false);
  };

  const formatRupiah = (num: number) => 'Rp ' + num.toLocaleString('id-ID');

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-base font-bold text-neutral-900">Pengadaan Barang Masuk (Purchases)</h2>
          <p className="text-xs text-neutral-500">
            Faktur pembelian barang dari supplier. Setiap pembelian otomatis menambah stok fisik di gudang.
          </p>
        </div>
        <button
          onClick={openModal}
          className="inline-flex items-center gap-1.5 px-3.5 py-2 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-lg shadow-xs transition-colors"
        >
          <Plus className="w-4 h-4" />
          <span>Input Faktur Pembelian</span>
        </button>
      </div>

      <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left">
            <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
              <tr>
                <th className="px-4 py-3">No. Pembelian</th>
                <th className="px-4 py-3">Waktu Masuk</th>
                <th className="px-4 py-3">Supplier</th>
                <th className="px-4 py-3">Nama Barang</th>
                <th className="px-4 py-3 text-right">Qty</th>
                <th className="px-4 py-3 text-right">Harga Beli</th>
                <th className="px-4 py-3 text-right">Total Biaya</th>
                <th className="px-4 py-3">Staff</th>
                <th className="px-4 py-3">Status</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {purchases.map(p => (
                <tr key={p.id} className="hover:bg-neutral-50/50">
                  <td className="px-4 py-3 font-mono font-bold text-neutral-900">{p.purchase_number}</td>
                  <td className="px-4 py-3 text-neutral-500 text-[11px]">
                    {new Date(p.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })}
                  </td>
                  <td className="px-4 py-3 font-medium text-neutral-900">{p.supplier_name}</td>
                  <td className="px-4 py-3 text-neutral-800">{p.product_name}</td>
                  <td className="px-4 py-3 text-right font-mono font-bold text-emerald-700">+{p.quantity}</td>
                  <td className="px-4 py-3 text-right text-neutral-500">{formatRupiah(p.cost_price)}</td>
                  <td className="px-4 py-3 text-right font-bold text-neutral-900">{formatRupiah(p.total)}</td>
                  <td className="px-4 py-3 text-neutral-600 text-[11px]">{p.warehouse_name}</td>
                  <td className="px-4 py-3">
                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                      <CheckCircle2 className="w-3 h-3" />
                      {p.status}
                    </span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Modal Purchase */}
      {showModal && (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50 animate-in fade-in duration-150">
          <div className="bg-white rounded-xl border border-neutral-200 p-6 max-w-md w-full shadow-lg">
            <h3 className="text-sm font-bold text-neutral-900 mb-1">Input Faktur Restock Barang Masuk</h3>
            <p className="text-xs text-neutral-500 mb-4">
              Nomor faktur <code>PUR-YYYYMMDD-XXXX</code> dan riwayat mutasi stok <code>PURCHASE</code> akan di-generate otomatis.
            </p>

            {error && (
              <div className="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg">
                {error}
              </div>
            )}

            <form onSubmit={handleSubmit} className="space-y-3.5">
              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Pemasok / Supplier *
                </label>
                <select
                  value={supplierId}
                  onChange={e => setSupplierId(Number(e.target.value))}
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                >
                  {suppliers.map(s => (
                    <option key={s.id} value={s.id}>{s.name}</option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Pilih Produk yang Masuk *
                </label>
                <select
                  value={productId}
                  onChange={e => handleProductSelect(Number(e.target.value))}
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                >
                  {activeProducts.map(p => (
                    <option key={p.id} value={p.id}>
                      {p.sku} — {p.name} (Stok: {p.stock})
                    </option>
                  ))}
                </select>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Jumlah Masuk (Qty) *
                  </label>
                  <input
                    type="number"
                    min="1"
                    value={quantity}
                    onChange={e => setQuantity(Number(e.target.value) || 0)}
                    required
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-bold"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Harga Beli Satuan (Rp) *
                  </label>
                  <input
                    type="number"
                    min="0"
                    value={costPrice}
                    onChange={e => setCostPrice(Number(e.target.value) || 0)}
                    required
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-mono"
                  />
                </div>
              </div>

              <div className="p-3 bg-neutral-50 rounded-lg text-xs space-y-1">
                <div className="flex justify-between text-neutral-600">
                  <span>Total Biaya Restock:</span>
                  <span className="font-bold text-neutral-900">{formatRupiah(quantity * costPrice)}</span>
                </div>
              </div>

              <div className="pt-3 flex justify-end gap-2 border-t border-neutral-100">
                <button
                  type="button"
                  onClick={() => setShowModal(false)}
                  className="px-3 py-2 text-xs border border-neutral-200 rounded-lg hover:bg-neutral-50"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 text-xs bg-neutral-900 hover:bg-black text-white font-semibold rounded-lg shadow-xs"
                >
                  Simpan & Tambah Stok
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};
