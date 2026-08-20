import React, { useState } from 'react';
import { Product, Category, Supplier } from '../types';
import { Plus, Edit2, Package, Tag, Layers, Check, X } from 'lucide-react';

interface WarehouseProductsProps {
  products: Product[];
  categories: Category[];
  suppliers: Supplier[];
  onAddProduct: (p: Omit<Product, 'id' | 'created_at'>) => void;
  onUpdateProduct: (id: number, p: Partial<Product>) => void;
  onToggleStatus: (id: number) => void;
}

export const WarehouseProducts: React.FC<WarehouseProductsProps> = ({
  products,
  categories,
  suppliers,
  onAddProduct,
  onUpdateProduct,
  onToggleStatus
}) => {
  const [showModal, setShowModal] = useState(false);
  const [editingProduct, setEditingProduct] = useState<Product | null>(null);

  const [sku, setSku] = useState('');
  const [barcode, setBarcode] = useState('');
  const [name, setName] = useState('');
  const [categoryId, setCategoryId] = useState<number>(1);
  const [supplierId, setSupplierId] = useState<number | undefined>(undefined);
  const [costPrice, setCostPrice] = useState<number>(0);
  const [sellingPrice, setSellingPrice] = useState<number>(0);
  const [stock, setStock] = useState<number>(0);
  const [minStock, setMinStock] = useState<number>(5);
  const [unit, setUnit] = useState('pcs');
  const [status, setStatus] = useState<'ACTIVE' | 'INACTIVE'>('ACTIVE');
  const [error, setError] = useState('');

  const openCreateModal = () => {
    setEditingProduct(null);
    setSku('SKU-' + String(products.length + 1).padStart(3, '0'));
    setBarcode('');
    setName('');
    setCategoryId(categories[0]?.id || 1);
    setSupplierId(suppliers[0]?.id || undefined);
    setCostPrice(0);
    setSellingPrice(0);
    setStock(0);
    setMinStock(5);
    setUnit('pcs');
    setStatus('ACTIVE');
    setError('');
    setShowModal(true);
  };

  const openEditModal = (p: Product) => {
    setEditingProduct(p);
    setSku(p.sku);
    setBarcode(p.barcode || '');
    setName(p.name);
    setCategoryId(p.category_id);
    setSupplierId(p.supplier_id);
    setCostPrice(p.cost_price);
    setSellingPrice(p.selling_price);
    setStock(p.stock);
    setMinStock(p.minimum_stock);
    setUnit(p.unit);
    setStatus(p.status);
    setError('');
    setShowModal(true);
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!sku.trim() || !name.trim() || sellingPrice <= 0) {
      setError('SKU, Nama Barang, dan Harga Jual wajib diisi dengan benar.');
      return;
    }

    if (editingProduct) {
      onUpdateProduct(editingProduct.id, {
        sku,
        barcode: barcode || undefined,
        name,
        category_id: categoryId,
        supplier_id: supplierId,
        cost_price: costPrice,
        selling_price: sellingPrice,
        minimum_stock: minStock,
        unit,
        status
      });
    } else {
      onAddProduct({
        sku,
        barcode: barcode || undefined,
        name,
        category_id: categoryId,
        supplier_id: supplierId,
        cost_price: costPrice,
        selling_price: sellingPrice,
        stock,
        minimum_stock: minStock,
        unit,
        status
      });
    }
    setShowModal(false);
  };

  const formatRupiah = (num: number) => 'Rp ' + num.toLocaleString('id-ID');

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-base font-bold text-neutral-900">Manajemen Master Barang (Katalog)</h2>
          <p className="text-xs text-neutral-500">Kelola master data produk, harga modal, harga jual, dan spesifikasi satuan.</p>
        </div>
        <button
          onClick={openCreateModal}
          className="inline-flex items-center gap-1.5 px-3.5 py-2 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-lg shadow-xs transition-colors"
        >
          <Plus className="w-4 h-4" />
          <span>Tambah Barang Baru</span>
        </button>
      </div>

      <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left">
            <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
              <tr>
                <th className="px-4 py-3">SKU / Barcode</th>
                <th className="px-4 py-3">Nama Produk</th>
                <th className="px-4 py-3">Kategori</th>
                <th className="px-4 py-3">Supplier</th>
                <th className="px-4 py-3 text-right">Harga Modal</th>
                <th className="px-4 py-3 text-right">Harga Jual</th>
                <th className="px-4 py-3 text-right">Stok Fisik</th>
                <th className="px-4 py-3">Status</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {products.map(p => {
                const cat = categories.find(c => c.id === p.category_id)?.name || '-';
                const sup = suppliers.find(s => s.id === p.supplier_id)?.name || '-';
                const isLow = p.stock <= p.minimum_stock;
                return (
                  <tr key={p.id} className="hover:bg-neutral-50/50">
                    <td className="px-4 py-3">
                      <div className="font-mono font-bold text-neutral-900">{p.sku}</div>
                      <div className="font-mono text-[10px] text-neutral-400">{p.barcode || '-'}</div>
                    </td>
                    <td className="px-4 py-3 font-medium text-neutral-900">{p.name}</td>
                    <td className="px-4 py-3 text-neutral-600">{cat}</td>
                    <td className="px-4 py-3 text-neutral-600 truncate max-w-[140px]">{sup}</td>
                    <td className="px-4 py-3 text-right text-neutral-500">{formatRupiah(p.cost_price)}</td>
                    <td className="px-4 py-3 text-right font-bold text-neutral-900">{formatRupiah(p.selling_price)}</td>
                    <td className="px-4 py-3 text-right">
                      <span className={`font-mono font-bold ${isLow ? 'text-red-600' : 'text-neutral-900'}`}>
                        {p.stock} {p.unit}
                      </span>
                    </td>
                    <td className="px-4 py-3">
                      <span className={`inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border ${
                        p.status === 'ACTIVE'
                          ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                          : 'bg-neutral-100 text-neutral-500 border-neutral-200'
                      }`}>
                        {p.status}
                      </span>
                    </td>
                    <td className="px-4 py-3 text-right">
                      <div className="flex items-center justify-end gap-1.5">
                        <button
                          onClick={() => openEditModal(p)}
                          className="px-2 py-1 border border-neutral-200 rounded text-neutral-700 hover:bg-neutral-100 flex items-center gap-1"
                        >
                          <Edit2 className="w-3 h-3" />
                          <span>Edit</span>
                        </button>
                        <button
                          onClick={() => onToggleStatus(p.id)}
                          className={`px-2 py-1 border rounded text-[11px] font-medium ${
                            p.status === 'ACTIVE'
                              ? 'border-neutral-200 text-neutral-700 hover:text-red-600'
                              : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50'
                          }`}
                        >
                          {p.status === 'ACTIVE' ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>
                      </div>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      </div>

      {/* Product Form Modal */}
      {showModal && (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50 animate-in fade-in duration-150">
          <div className="bg-white rounded-xl border border-neutral-200 p-6 max-w-lg w-full shadow-lg max-h-[90vh] overflow-y-auto">
            <h3 className="text-sm font-bold text-neutral-900 mb-1">
              {editingProduct ? `Edit Master Produk: ${editingProduct.name}` : 'Tambah Master Produk Baru'}
            </h3>
            <p className="text-xs text-neutral-500 mb-4">
              Semua perubahan harga modal & jual akan dicatat otomatis pada audit log.
            </p>

            {error && (
              <div className="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg">
                {error}
              </div>
            )}

            <form onSubmit={handleSubmit} className="space-y-3.5">
              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    SKU *
                  </label>
                  <input
                    type="text"
                    value={sku}
                    onChange={e => setSku(e.target.value)}
                    required
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-mono focus:outline-none focus:border-neutral-900"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Barcode
                  </label>
                  <input
                    type="text"
                    value={barcode}
                    onChange={e => setBarcode(e.target.value)}
                    placeholder="e.g. 899123..."
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-mono focus:outline-none focus:border-neutral-900"
                  />
                </div>
              </div>

              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Nama Barang *
                </label>
                <input
                  type="text"
                  value={name}
                  onChange={e => setName(e.target.value)}
                  required
                  placeholder="e.g. Sepatu Sneakers Oxford Leather 42"
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Kategori *
                  </label>
                  <select
                    value={categoryId}
                    onChange={e => setCategoryId(Number(e.target.value))}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                  >
                    {categories.map(c => (
                      <option key={c.id} value={c.id}>{c.name}</option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Supplier
                  </label>
                  <select
                    value={supplierId || ''}
                    onChange={e => setSupplierId(Number(e.target.value) || undefined)}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                  >
                    <option value="">Pilih Supplier</option>
                    {suppliers.map(s => (
                      <option key={s.id} value={s.id}>{s.name}</option>
                    ))}
                  </select>
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Harga Modal (Rp)
                  </label>
                  <input
                    type="number"
                    value={costPrice}
                    onChange={e => setCostPrice(Number(e.target.value) || 0)}
                    min="0"
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Harga Jual (Rp) *
                  </label>
                  <input
                    type="number"
                    value={sellingPrice}
                    onChange={e => setSellingPrice(Number(e.target.value) || 0)}
                    min="0"
                    required
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-bold"
                  />
                </div>
              </div>

              <div className="grid grid-cols-3 gap-3">
                {!editingProduct && (
                  <div>
                    <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                      Stok Awal
                    </label>
                    <input
                      type="number"
                      value={stock}
                      onChange={e => setStock(Number(e.target.value) || 0)}
                      min="0"
                      className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg font-bold"
                    />
                  </div>
                )}
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Batas Min. Stok
                  </label>
                  <input
                    type="number"
                    value={minStock}
                    onChange={e => setMinStock(Number(e.target.value) || 0)}
                    min="0"
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg"
                  />
                </div>
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Satuan
                  </label>
                  <input
                    type="text"
                    value={unit}
                    onChange={e => setUnit(e.target.value)}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg"
                  />
                </div>
              </div>

              {editingProduct && (
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Status Produk
                  </label>
                  <select
                    value={status}
                    onChange={e => setStatus(e.target.value as 'ACTIVE' | 'INACTIVE')}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                  >
                    <option value="ACTIVE">ACTIVE (Tampil di POS)</option>
                    <option value="INACTIVE">INACTIVE (Disembunyikan / Soft Deleted)</option>
                  </select>
                </div>
              )}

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
                  {editingProduct ? 'Simpan Perubahan' : 'Tambahkan Produk'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};
