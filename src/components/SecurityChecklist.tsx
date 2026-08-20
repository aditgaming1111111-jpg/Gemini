import React from 'react';
import { ShieldCheck, Lock, Key, AlertOctagon, FileCheck, CheckCircle2, ShieldAlert } from 'lucide-react';

export const SecurityChecklist: React.FC = () => {
  const securityFeatures = [
    {
      title: 'PDO Prepared Statements',
      desc: 'Semua query parameterized dengan :placeholder untuk pencegahan mutlak SQL Injection.',
      status: 'Enforced',
      tag: 'Section 48 PRD'
    },
    {
      title: 'Bcrypt Password Hashing',
      desc: 'Otentikasi menggunakan password_hash() & password_verify() tanpa penyimpanan plaintext.',
      status: 'Enforced',
      tag: 'Section 49 PRD'
    },
    {
      title: 'Anti-Brute Force Protection',
      desc: 'Membatasi percobaan login gagal maksimal 5 kali per IP/Akun lalu lockout otomatis 15 menit.',
      status: 'Enforced',
      tag: 'Section 56 PRD'
    },
    {
      title: 'CSRF Token Protection',
      desc: 'Setiap formulir POST divalidasi dengan token cryptographically secure hash_equals().',
      status: 'Enforced',
      tag: 'Section 5 PRD'
    },
    {
      title: 'Strict RBAC & 403 Forbidden Gate',
      desc: 'Validasi hak akses per role (ADMIN, CASHIER, WAREHOUSE) di setiap controller file.',
      status: 'Enforced',
      tag: 'Section 5 PRD'
    },
    {
      title: 'IDOR & Session Hijacking Guards',
      desc: 'Validasi kepemilikan transaksi saat kasir mengakses invoice, session_regenerate_id() saat login.',
      status: 'Enforced',
      tag: 'Section 50 PRD'
    },
    {
      title: 'Concurrency Locking (Race Condition)',
      desc: 'Eksekusi transaksi kasir & pembelian gudang menggunakan SELECT ... FOR UPDATE dan DB Transaction.',
      status: 'Enforced',
      tag: 'Section 51 PRD'
    },
    {
      title: 'Complete Audit Trail System',
      desc: 'Mencatat seluruh aksi login, create/update barang, restock, opname, dan checkout ke activity_logs.',
      status: 'Enforced',
      tag: 'Section 21 PRD'
    }
  ];

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-base font-bold text-neutral-900">Arsitektur Keamanan & Standar PRD</h2>
        <p className="text-xs text-neutral-500">
          Ringkasan implementasi keamanan tingkat industri yang sudah tertanam di seluruh modul PHP Native.
        </p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        {securityFeatures.map((sec, idx) => (
          <div key={idx} className="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-xs flex flex-col justify-between">
            <div>
              <div className="flex items-center justify-between mb-2">
                <div className="flex items-center gap-2">
                  <ShieldCheck className="w-4 h-4 text-emerald-600" />
                  <h3 className="text-xs font-bold text-neutral-900">{sec.title}</h3>
                </div>
                <span className="text-[10px] font-mono px-2 py-0.5 bg-neutral-100 rounded text-neutral-600">
                  {sec.tag}
                </span>
              </div>
              <p className="text-xs text-neutral-600 leading-relaxed">{sec.desc}</p>
            </div>

            <div className="mt-4 pt-2 border-t border-neutral-100 flex items-center justify-between text-[11px]">
              <span className="text-neutral-400 font-mono">Status Guard:</span>
              <span className="inline-flex items-center gap-1 font-semibold text-emerald-700">
                <CheckCircle2 className="w-3 h-3" />
                {sec.status}
              </span>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};
