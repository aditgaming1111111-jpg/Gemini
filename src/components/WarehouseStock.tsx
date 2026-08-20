import React, { useState } from 'react';
import { Product, StockMovement, Category, StockMovementType } from '../types';
import { RefreshCw, ArrowUpDown, Filter, History, AlertTriangle } from 'lucide-react';

interface WarehouseStockProps {
  products: Product[];
  categories: Category[];
  movements: StockMovement[];
  onAdjustStock: (
    productId: number,
    diff: number,
    type: StockMovementType,
    note: string
  ) => boolean;
}

export const WarehouseStock: React.FC<WarehouseStockProps> = ({
  products,
  categories,
  movements,
  onAdjustStock
}) => {
  const [activeTab, setActiveTab] = useState<'monitoring' | 'movements'>('monitoring');
  const [movementFilter, setMovementFilter] = useState<string>('ALL');

  // Adjustment Modal State
  const [showModal, setShowModal] = useState(false);
  const [selectedProduct, setSelectedProduct] = useState<Product | null>(null);
  const [adjType, setAdjType] = useState<StockMovementType>('ADJUSTMENT');
  const [qtyDiff, setQtyDiff] = useState<number>(0);
  const [note, setNote] = useState('');
  const [error, setError] = useState('');

  const openAdjustModal = (p: Product) => {
    setSelectedProduct(p);
    setAdjType('ADJUSTMENT');
    setQtyDiff(0);
    setNote('Penyesuaian stok opname fisik bulanan');
    setError('');
    setShowModal(true);
  };

  const handleAdjustSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedProduct) return;

    if (qtyDiff === 0) {
      setError('Perubahan jumlah tidak boleh 0.');
      return;
    }

    if (selectedProduct.stock + qtyDiff < 0) {
      setError(`Stok akhir tidak boleh negatif (Stok saat ini: ${selectedProduct.stock}).`);
      return;
    }

    const success = onAdjustStock(selectedProduct.id, qtyDiff, adjType, note);
    if (success) {
      setShowModal(false);
    }
  };

  const filteredMovements = movements.filter(m => {
    if (movementFilter === 'ALL') return true;
    return m.type === movementFilter;
  });

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-base font-bold text-neutral-900">Monitoring Stok & Audit Mutasi</h2>
          <p className="text-xs text-neutral-500">
            Pantau stok fisik real-time, lakukan stock opname, dan telusuri log mutasi stok (Section 16 PRD).
          </p>
        </div>

        <div className="flex items-center gap-2">
          <button
            onClick={() => setActiveTab('monitoring')}
            className={`px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors ${
              activeTab === 'monitoring' ? 'bg-neutral-900 text-white' : 'border border-neutral-200 text-neutral-700 hover:bg-neutral-50'
            }`}
          >
            <RefreshCw className="w-3.5 h-3.5" />
            <span>Monitoring Fisik</span>
          </button>
          <button
            onClick={() => setActiveTab('movements')}
            className={`px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors ${
              activeTab === 'movements' ? 'bg-neutral-900 text-white' : 'border border-neutral-200 text-neutral-700 hover:bg-neutral-50'
            }`}
          >
            <History className="w-3.5 h-3.5" />
            <span>Riwayat Mutasi ({movements.length})</span>
          </button>
        </div>
      </div>

      {activeTab === 'monitoring' ? (
        <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
          <div className="overflow-x-auto">
            <table className="w-full text-xs text-left">
              <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
                <tr>
                  <th className="px-4 py-3">SKU</th>
                  <th className="px-4 py-3">Nama Produk</th>
                  <th className="px-4 py-3">Kategori</th>
                  <th className="px-4 py-3 text-right">Stok Fisik</th>
                  <th className="px-4 py-3 text-right">Min. Batas</th>
                  <th className="px-4 py-3">Status Indikator</th>
                  <th className="px-4 py-3 text-right">Aksi Opname</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-neutral-100">
                {products.map(p => {
                  const cat = categories.find(c => c.id === p.category_id)?.name || '-';
                  const isZero = p.stock <= 0;
                  const isLow = p.stock <= p.minimum_stock;
                  return (
                    <tr key={p.id} className="hover:bg-neutral-50/50">
                      <td className="px-4 py-3 font-mono font-bold text-neutral-900">{p.sku}</td>
                      <td className="px-4 py-3 font-medium text-neutral-900">{p.name}</td>
                      <td className="px-4 py-3 text-neutral-600">{cat}</td>
                      <td className="px-4 py-3 text-right font-mono font-bold text-sm text-neutral-900">
                        {p.stock} {p.unit}
                      </td>
                      <td className="px-4 py-3 text-right text-neutral-400 font-mono">{p.minimum_stock}</td>
                      <td className="px-4 py-3">
                        {isZero ? (
                          <span className="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-700 border border-red-200">
                            HABIS (0)
                          </span>
                        ) : isLow ? (
                          <span className="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            MENIPIS (&le; {p.minimum_stock})
                          </span>
                        ) : (
                          <span className="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            AMAN
                          </span>
                        )}
                      </td>
                      <td className="px-4 py-3 text-right">
                        <button
                          onClick={() => openAdjustModal(p)}
                          className="px-2.5 py-1 border border-neutral-300 hover:bg-neutral-100 rounded text-[11px] font-semibold text-neutral-800"
                        >
                          Sesuaikan Stok
                        </button>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>
      ) : (
        <div className="space-y-4">
          {/* Filter Type */}
          <div className="bg-white border border-neutral-200/80 rounded-xl p-3.5 shadow-xs flex items-center gap-3 text-xs">
            <Filter className="w-4 h-4 text-neutral-400" />
            <span className="font-semibold text-neutral-700">Filter Tipe Mutasi:</span>
            <select
              value={movementFilter}
              onChange={e => setMovementFilter(e.target.value)}
              className="px-3 py-1.5 border border-neutral-300 rounded-lg bg-white"
            >
              <option value="ALL">Semua Pergerakan (ALL)</option>
              <option value="SALE">SALE (Penjualan Kasir)</option>
              <option value="PURCHASE">PURCHASE (Faktur Masuk)</option>
              <option value="ADJUSTMENT">ADJUSTMENT (Stock Opname)</option>
              <option value="RETURN">RETURN (Retur Masuk)</option>
              <option value="VOID">VOID (Koreksi Barang Rusak)</option>
            </select>
          </div>

          <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
            <div className="overflow-x-auto">
              <table className="w-full text-xs text-left">
                <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
                  <tr>
                    <th className="px-4 py-3">Waktu</th>
                    <th className="px-4 py-3">Produk</th>
                    <th className="px-4 py-3">Tipe Mutasi</th>
                    <th className="px-4 py-3 text-right">Perubahan Qty</th>
                    <th className="px-4 py-3 text-right">Sebelum</th>
                    <th className="px-4 py-3 text-right">Sesudah</th>
                    <th className="px-4 py-3">No. Referensi</th>
                    <th className="px-4 py-3">User</th>
                    <th className="px-4 py-3">Catatan</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-neutral-100">
                  {filteredMovements.map(m => (
                    <tr key={m.id} className="hover:bg-neutral-50/50">
                      <td className="px-4 py-3 text-neutral-500 text-[11px] font-mono">
                        {new Date(m.created_at).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' })}
                      </td>
                      <td className="px-4 py-3">
                        <div className="font-semibold text-neutral-900">{m.product_name}</div>
                        <div className="font-mono text-[10px] text-neutral-400">{m.sku}</div>
                      </td>
                      <td className="px-4 py-3">
                        <span className={`inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border ${
                          m.type === 'SALE'
                            ? 'bg-blue-50 text-blue-700 border-blue-200'
                            : m.type === 'PURCHASE'
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : 'bg-neutral-100 text-neutral-700 border-neutral-200'
                        }`}>
                          {m.type}
                        </span>
                      </td>
                      <td className={`px-4 py-3 text-right font-mono font-bold ${
                        m.quantity > 0 ? 'text-emerald-700' : 'text-red-600'
                      }`}>
                        {m.quantity > 0 ? `+${m.quantity}` : m.quantity}
                      </td>
                      <td className="px-4 py-3 text-right text-neutral-500 font-mono">{m.stock_before}</td>
                      <td className="px-4 py-3 text-right font-bold text-neutral-900 font-mono">{m.stock_after}</td>
                      <td className="px-4 py-3 font-mono text-[11px] text-neutral-600">{m.reference_id}</td>
                      <td className="px-4 py-3 text-neutral-700 text-[11px]">{m.user_name}</td>
                      <td className="px-4 py-3 text-neutral-500 text-[11px] max-w-xs truncate">{m.note}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}

      {/* Stock Opname Modal */}
      {showModal && selectedProduct && (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50 animate-in fade-in duration-150">
          <div className="bg-white rounded-xl border border-neutral-200 p-6 max-w-md w-full shadow-lg">
            <h3 className="text-sm font-bold text-neutral-900 mb-1">
              Sesuaikan Stok: {selectedProduct.name}
            </h3>
            <p className="text-xs text-neutral-500 mb-4">
              Stok fisik tercatat saat ini: <strong className="text-neutral-900">{selectedProduct.stock} {selectedProduct.unit}</strong>.
            </p>

            {error && (
              <div className="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg">
                {error}
              </div>
            )}

            <form onSubmit={handleAdjustSubmit} className="space-y-3.5">
              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Tipe Penyesuaian
                </label>
                <select
                  value={adjType}
                  onChange={e => setAdjType(e.target.value as StockMovementType)}
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                >
                  <option value="ADJUSTMENT">ADJUSTMENT (Hasil Stock Opname Bulanan)</option>
                  <option value="RETURN">RETURN (Retur Pelanggan)</option>
                  <option value="VOID">VOID (Barang Rusak / Kadaluwarsa)</option>
                </select>
              </div>

              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Perubahan Qty (+ atau -)
                </label>
                <input
                  type="number"
                  value={qtyDiff || ''}
                  onChange={e => setQtyDiff(Number(e.target.value) || 0)}
                  placeholder="e.g. +5 atau -3"
                  required
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-mono font-bold focus:outline-none focus:border-neutral-900"
                />
              </div>

              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Catatan Alasan Opname *
                </label>
                <input
                  type="text"
                  value={note}
                  onChange={e => setNote(e.target.value)}
                  required
                  placeholder="e.g. Ditemukan 2 pcs barang rusak saat opname rak A"
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900"
                />
              </div>

              <div className="p-3 bg-neutral-50 rounded-lg text-xs space-y-1">
                <div className="flex justify-between">
                  <span>Hasil Stok Setelah Koreksi:</span>
                  <span className="font-bold text-neutral-900">{selectedProduct.stock + qtyDiff} {selectedProduct.unit}</span>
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
                  Terapkan Koreksi
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};
