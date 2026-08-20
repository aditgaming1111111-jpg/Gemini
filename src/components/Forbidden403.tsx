import React from 'react';
import { ShieldAlert, ArrowLeft } from 'lucide-react';

interface Forbidden403Props {
  onBack: () => void;
  requiredRole?: string;
  currentRole?: string;
}

export const Forbidden403: React.FC<Forbidden403Props> = ({ onBack, requiredRole, currentRole }) => {
  return (
    <div className="min-h-[60vh] flex flex-col items-center justify-center text-center p-6 bg-white border border-neutral-200 rounded-2xl shadow-xs">
      <div className="w-14 h-14 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mb-4 border border-red-200">
        <ShieldAlert className="w-8 h-8" />
      </div>

      <span className="font-mono text-xs font-bold text-red-600 tracking-wider uppercase mb-1">
        HTTP 403 Forbidden
      </span>
      <h1 className="text-xl font-bold text-neutral-900 mb-2">Akses Ditolak (Unauthorized Access)</h1>
      <p className="text-xs text-neutral-500 max-w-md mb-6 leading-relaxed">
        Akun Anda dengan hak akses <strong>{currentRole || 'User'}</strong> tidak diizinkan membuka modul ini{' '}
        {requiredRole && <span>(Membutuhkan Role: <strong>{requiredRole}</strong>)</span>}.
      </p>

      <button
        onClick={onBack}
        className="inline-flex items-center gap-1.5 px-4 py-2 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-xl shadow-xs transition-colors"
      >
        <ArrowLeft className="w-4 h-4" />
        <span>Kembali ke Halaman Utama</span>
      </button>
    </div>
  );
};
