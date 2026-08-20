import React, { useState } from 'react';
import { Transaction, Purchase, User } from '../types';
import { Download, Printer, Filter, Calendar, FileSpreadsheet, FileText } from 'lucide-react';

interface AdminReportsProps {
  transactions: Transaction[];
  purchases: Purchase[];
  cashiers: User[];
  onViewInvoice: (t: Transaction) => void;
}

export const AdminReports: React.FC<AdminReportsProps> = ({
  transactions,
  purchases,
  cashiers,
  onViewInvoice
}) => {
  const [period, setPeriod] = useState<'today' | '7days' | 'month' | 'all'>('month');
  const [selectedCashier, setSelectedCashier] = useState<string>('all');

  const filteredTransactions = transactions.filter(t => {
    if (t.status !== 'PAID') return false;
    if (selectedCashier !== 'all' && t.cashier_id !== Number(selectedCashier)) return false;

    if (period === 'today') {
      return t.created_at.startsWith('2026-08-19');
    }
    return true;
  });

  const totalSalesRevenue = filteredTransactions.reduce((acc, t) => acc + t.total, 0);
  const totalDiscountGiven = filteredTransactions.reduce((acc, t) => acc + t.discount, 0);
  const totalPurchasesCost = purchases.reduce((acc, p) => acc + p.total, 0);
  const grossProfitEstimate = totalSalesRevenue - totalPurchasesCost;

  const formatRupiah = (n: number) => 'Rp ' + n.toLocaleString('id-ID');

  const exportCSV = () => {
    const headers = ['No Invoice', 'Waktu', 'Kasir', 'Subtotal', 'Diskon', 'Total', 'Metode Bayar', 'Status'];
    const rows = filteredTransactions.map(t => [
      t.invoice_number,
      t.created_at,
      t.cashier_name,
      t.subtotal,
      t.discount,
      t.total,
      'CASH',
      t.status
    ]);

    const csvContent = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(e => e.join(','))].join('\n');
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', `laporan-penjualan-${period}-${new Date().toISOString().slice(0, 10)}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  const handlePrint = () => {
    window.print();
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-base font-bold text-neutral-900">Laporan Penjualan & Keuangan</h2>
          <p className="text-xs text-neutral-500">Laporan terpusat ringkasan omzet, laba kotor, dan rincian transaksi per periode.</p>
        </div>
        <div className="flex items-center gap-2">
          <button
            onClick={exportCSV}
            className="inline-flex items-center gap-1.5 px-3 py-2 border border-neutral-300 hover:bg-neutral-50 text-neutral-800 text-xs font-semibold rounded-lg shadow-xs"
          >
            <FileSpreadsheet className="w-4 h-4 text-emerald-600" />
            <span>Export CSV / Excel</span>
          </button>
          <button
            onClick={handlePrint}
            className="inline-flex items-center gap-1.5 px-3 py-2 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-lg shadow-xs"
          >
            <Printer className="w-4 h-4" />
            <span>Print Laporan</span>
          </button>
        </div>
      </div>

      {/* Filter Bar */}
      <div className="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-xs">
        <div className="flex flex-wrap items-center gap-4 text-xs">
          <div className="flex items-center gap-2">
            <Calendar className="w-4 h-4 text-neutral-400" />
            <span className="font-semibold text-neutral-700">Periode:</span>
            <select
              value={period}
              onChange={e => setPeriod(e.target.value as any)}
              className="px-3 py-1.5 border border-neutral-300 rounded-lg bg-white"
            >
              <option value="today">Hari Ini (19 Ags 2026)</option>
              <option value="7days">7 Hari Terakhir</option>
              <option value="month">Bulan Ini (Agustus 2026)</option>
              <option value="all">Semua Waktu</option>
            </select>
          </div>

          <div className="flex items-center gap-2">
            <Filter className="w-4 h-4 text-neutral-400" />
            <span className="font-semibold text-neutral-700">Kasir:</span>
            <select
              value={selectedCashier}
              onChange={e => setSelectedCashier(e.target.value)}
              className="px-3 py-1.5 border border-neutral-300 rounded-lg bg-white"
            >
              <option value="all">Semua Kasir</option>
              {cashiers.map(c => (
                <option key={c.id} value={c.id}>{c.full_name} (@{c.username})</option>
              ))}
            </select>
          </div>
        </div>
      </div>

      {/* Financial Summary */}
      <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div className="bg-white border border-neutral-200 rounded-xl p-4 shadow-xs">
          <span className="text-[11px] font-semibold text-neutral-500 uppercase tracking-wider">Total Omzet Penjualan</span>
          <div className="text-xl font-bold text-neutral-900 mt-1">{formatRupiah(totalSalesRevenue)}</div>
          <p className="text-[10px] text-neutral-400 mt-0.5">{filteredTransactions.length} transaksi</p>
        </div>

        <div className="bg-white border border-neutral-200 rounded-xl p-4 shadow-xs">
          <span className="text-[11px] font-semibold text-neutral-500 uppercase tracking-wider">Total Diskon Diberikan</span>
          <div className="text-xl font-bold text-red-600 mt-1">{formatRupiah(totalDiscountGiven)}</div>
          <p className="text-[10px] text-neutral-400 mt-0.5">Potongan harga promosi</p>
        </div>

        <div className="bg-white border border-neutral-200 rounded-xl p-4 shadow-xs">
          <span className="text-[11px] font-semibold text-neutral-500 uppercase tracking-wider">Total Pembelian (Restock)</span>
          <div className="text-xl font-bold text-neutral-900 mt-1">{formatRupiah(totalPurchasesCost)}</div>
          <p className="text-[10px] text-neutral-400 mt-0.5">Faktur pengadaan gudang</p>
        </div>

        <div className="bg-white border border-neutral-200 rounded-xl p-4 shadow-xs">
          <span className="text-[11px] font-semibold text-neutral-500 uppercase tracking-wider">Estimasi Arus Kas Bersih</span>
          <div className={`text-xl font-bold mt-1 ${grossProfitEstimate >= 0 ? 'text-emerald-700' : 'text-amber-700'}`}>
            {formatRupiah(grossProfitEstimate)}
          </div>
          <p className="text-[10px] text-neutral-400 mt-0.5">Penjualan dikurangi restock</p>
        </div>
      </div>

      {/* Transaction Table */}
      <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
        <div className="px-4 py-3 border-b border-neutral-200 flex items-center justify-between">
          <h3 className="text-xs font-bold text-neutral-900 uppercase tracking-wider">Rincian Transaksi Faktur</h3>
          <span className="text-[11px] text-neutral-500 font-mono">{filteredTransactions.length} Rekod</span>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left">
            <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
              <tr>
                <th className="px-4 py-3">No Invoice</th>
                <th className="px-4 py-3">Waktu Transaksi</th>
                <th className="px-4 py-3">Kasir</th>
                <th className="px-4 py-3 text-right">Subtotal</th>
                <th className="px-4 py-3 text-right">Diskon</th>
                <th className="px-4 py-3 text-right">Total Akhir</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {filteredTransactions.length === 0 ? (
                <tr>
                  <td colSpan={7} className="text-center py-8 text-neutral-400">Tidak ada transaksi pada filter periode ini.</td>
                </tr>
              ) : (
                filteredTransactions.map(t => (
                  <tr key={t.id} className="hover:bg-neutral-50/50">
                    <td className="px-4 py-3 font-mono font-bold text-neutral-900">{t.invoice_number}</td>
                    <td className="px-4 py-3 text-neutral-500 text-[11px]">
                      {new Date(t.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })}
                    </td>
                    <td className="px-4 py-3 font-medium text-neutral-800">{t.cashier_name}</td>
                    <td className="px-4 py-3 text-right text-neutral-600">{formatRupiah(t.subtotal)}</td>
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
      </div>
    </div>
  );
};
