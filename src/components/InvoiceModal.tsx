import React from 'react';
import { Transaction } from '../types';
import { Printer, CheckCircle2, X } from 'lucide-react';

interface InvoiceModalProps {
  transaction: Transaction | null;
  onClose: () => void;
  onNewTransaction: () => void;
}

export const InvoiceModal: React.FC<InvoiceModalProps> = ({
  transaction,
  onClose,
  onNewTransaction
}) => {
  if (!transaction) return null;

  const formatRupiah = (num: number) => 'Rp ' + num.toLocaleString('id-ID');

  const handlePrint = () => {
    window.print();
  };

  return (
    <div className="fixed inset-0 bg-black/60 flex items-center justify-center p-4 z-50 animate-in fade-in duration-150">
      <div className="bg-white rounded-2xl border border-neutral-200 p-6 max-w-sm w-full shadow-2xl flex flex-col justify-between max-h-[90vh] overflow-y-auto">
        <div>
          {/* Header Action */}
          <div className="flex justify-between items-center pb-3 border-b border-neutral-100 no-print">
            <div className="flex items-center gap-1.5 text-emerald-600">
              <CheckCircle2 className="w-4 h-4" />
              <span className="text-xs font-bold">Transaksi Berhasil</span>
            </div>
            <button
              onClick={onClose}
              className="text-neutral-400 hover:text-neutral-900 rounded-lg p-1"
            >
              <X className="w-4 h-4" />
            </button>
          </div>

          {/* Printable Receipt Paper */}
          <div id="receipt-paper" className="py-4 text-xs font-sans">
            {/* Store Branding */}
            <div className="text-center pb-3 border-b border-dashed border-neutral-300">
              <h1 className="text-sm font-bold tracking-tight text-neutral-900">MINIMALIST STORE ID</h1>
              <p className="text-[10px] text-neutral-500 mt-0.5">Jl. Braga No. 108, Bandung</p>
              <p className="text-[10px] text-neutral-500">Telp: 0812-3456-7890</p>
            </div>

            {/* Meta Information */}
            <div className="py-2.5 border-b border-dashed border-neutral-300 text-[11px] space-y-1 text-neutral-600">
              <div className="flex justify-between">
                <span>No Invoice:</span>
                <span className="font-mono font-bold text-neutral-900">{transaction.invoice_number}</span>
              </div>
              <div className="flex justify-between">
                <span>Waktu:</span>
                <span>{new Date(transaction.created_at).toLocaleString('id-ID')}</span>
              </div>
              <div className="flex justify-between">
                <span>Kasir:</span>
                <span className="font-semibold text-neutral-900">{transaction.cashier_name}</span>
              </div>
            </div>

            {/* Items List */}
            <div className="py-3 border-b border-dashed border-neutral-300 space-y-2 text-xs">
              {transaction.items?.map((item, idx) => (
                <div key={idx} className="flex justify-between items-start">
                  <div>
                    <div className="font-medium text-neutral-900">{item.product_name}</div>
                    <div className="text-[10px] text-neutral-400">
                      {item.quantity} &times; {formatRupiah(item.price)}
                    </div>
                  </div>
                  <div className="font-semibold text-neutral-900 text-right">
                    {formatRupiah(item.subtotal)}
                  </div>
                </div>
              ))}
            </div>

            {/* Financial Summary */}
            <div className="py-2.5 border-b border-dashed border-neutral-300 text-xs space-y-1 text-neutral-600">
              <div className="flex justify-between">
                <span>Subtotal</span>
                <span>{formatRupiah(transaction.subtotal)}</span>
              </div>
              {transaction.discount > 0 && (
                <div className="flex justify-between text-red-600">
                  <span>Diskon</span>
                  <span>- {formatRupiah(transaction.discount)}</span>
                </div>
              )}
              <div className="flex justify-between text-sm font-bold text-neutral-900 pt-1 border-t border-neutral-200">
                <span>Total</span>
                <span>{formatRupiah(transaction.total)}</span>
              </div>
              <div className="flex justify-between pt-1">
                <span>Tunai (Cash)</span>
                <span className="font-semibold text-neutral-900">{formatRupiah(transaction.payment)}</span>
              </div>
              <div className="flex justify-between">
                <span>Kembalian</span>
                <span className="font-bold text-emerald-700">{formatRupiah(transaction.change_amount)}</span>
              </div>
            </div>

            {/* Footer */}
            <div className="text-center pt-3 text-[10px] text-neutral-400">
              <p>Terima kasih telah berbelanja!</p>
              <p>Barang yang sudah dibeli tidak dapat ditukar.</p>
            </div>
          </div>
        </div>

        {/* Action Controls */}
        <div className="mt-4 pt-3 border-t border-neutral-100 flex gap-2 no-print">
          <button
            onClick={handlePrint}
            className="flex-1 py-2 px-3 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-xl flex items-center justify-center gap-1.5 shadow-xs"
          >
            <Printer className="w-3.5 h-3.5" />
            <span>Print Struk</span>
          </button>
          <button
            onClick={() => {
              onClose();
              onNewTransaction();
            }}
            className="flex-1 py-2 px-3 border border-neutral-200 hover:bg-neutral-50 text-neutral-800 text-xs font-semibold rounded-xl text-center"
          >
            Transaksi Baru
          </button>
        </div>
      </div>
    </div>
  );
};
