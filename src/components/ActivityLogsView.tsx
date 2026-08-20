import React, { useState } from 'react';
import { ActivityLog } from '../types';
import { Shield, Filter, Search, Clock, FileCode, CheckCircle2 } from 'lucide-react';

interface ActivityLogsViewProps {
  logs: ActivityLog[];
}

export const ActivityLogsView: React.FC<ActivityLogsViewProps> = ({ logs }) => {
  const [roleFilter, setRoleFilter] = useState<string>('ALL');
  const [moduleFilter, setModuleFilter] = useState<string>('ALL');
  const [searchTerm, setSearchTerm] = useState<string>('');

  const filteredLogs = logs.filter(l => {
    if (roleFilter !== 'ALL' && l.role !== roleFilter) return false;
    if (moduleFilter !== 'ALL' && l.module !== moduleFilter) return false;
    if (searchTerm) {
      const q = searchTerm.toLowerCase();
      return (
        l.action.toLowerCase().includes(q) ||
        l.description.toLowerCase().includes(q) ||
        (l.username && l.username.toLowerCase().includes(q)) ||
        l.ip_address.includes(q)
      );
    }
    return true;
  });

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-base font-bold text-neutral-900">Audit Trail & Log Aktivitas Sistem</h2>
          <p className="text-xs text-neutral-500">
            Perekaman jejak audit terperinci untuk otentikasi, transaksi POS, modifikasi katalog, dan mutasi barang.
          </p>
        </div>
        <span className="text-[11px] font-mono font-medium px-3 py-1 bg-neutral-100 rounded-full text-neutral-600">
          Total Rekod: {logs.length}
        </span>
      </div>

      {/* Filter Bar */}
      <div className="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-xs">
        <div className="flex flex-wrap items-center gap-3 text-xs">
          <div className="relative flex-1 min-w-[200px]">
            <input
              type="text"
              value={searchTerm}
              onChange={e => setSearchTerm(e.target.value)}
              placeholder="Cari aksi, deskripsi, user, atau IP..."
              className="w-full pl-8 pr-3 py-1.5 border border-neutral-300 rounded-lg text-xs focus:outline-none focus:border-neutral-900"
            />
            <Search className="w-3.5 h-3.5 text-neutral-400 absolute left-2.5 top-2.5" />
          </div>

          <div className="flex items-center gap-2">
            <span className="font-semibold text-neutral-600">Role:</span>
            <select
              value={roleFilter}
              onChange={e => setRoleFilter(e.target.value)}
              className="px-2.5 py-1.5 border border-neutral-300 rounded-lg bg-white"
            >
              <option value="ALL">Semua Role</option>
              <option value="ADMIN">ADMIN</option>
              <option value="CASHIER">CASHIER</option>
              <option value="WAREHOUSE">WAREHOUSE</option>
            </select>
          </div>

          <div className="flex items-center gap-2">
            <span className="font-semibold text-neutral-600">Modul:</span>
            <select
              value={moduleFilter}
              onChange={e => setModuleFilter(e.target.value)}
              className="px-2.5 py-1.5 border border-neutral-300 rounded-lg bg-white"
            >
              <option value="ALL">Semua Modul</option>
              <option value="AUTH">AUTH / Login</option>
              <option value="POS">POS / Kasir</option>
              <option value="WAREHOUSE">WAREHOUSE / Gudang</option>
              <option value="USERS">USERS / Admin</option>
              <option value="SYSTEM">SYSTEM</option>
            </select>
          </div>
        </div>
      </div>

      {/* Logs Table */}
      <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left">
            <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
              <tr>
                <th className="px-4 py-3">Waktu Terjadi</th>
                <th className="px-4 py-3">Pengguna</th>
                <th className="px-4 py-3">Role</th>
                <th className="px-4 py-3">Aksi</th>
                <th className="px-4 py-3">Modul</th>
                <th className="px-4 py-3">Deskripsi Aktivitas</th>
                <th className="px-4 py-3">IP Address</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {filteredLogs.length === 0 ? (
                <tr>
                  <td colSpan={7} className="text-center py-8 text-neutral-400">Tidak ada log aktivitas sesuai filter.</td>
                </tr>
              ) : (
                filteredLogs.map(l => (
                  <tr key={l.id} className="hover:bg-neutral-50/50">
                    <td className="px-4 py-3 text-neutral-500 font-mono text-[11px] whitespace-nowrap">
                      {new Date(l.created_at).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'medium' })}
                    </td>
                    <td className="px-4 py-3 font-semibold text-neutral-900">
                      {l.username ? `@${l.username}` : (l.user_id ? `User #${l.user_id}` : 'Guest / System')}
                    </td>
                    <td className="px-4 py-3">
                      <span className={`inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border ${
                        l.role === 'ADMIN'
                          ? 'bg-purple-50 text-purple-700 border-purple-200'
                          : l.role === 'CASHIER'
                          ? 'bg-blue-50 text-blue-700 border-blue-200'
                          : 'bg-amber-50 text-amber-700 border-amber-200'
                      }`}>
                        {l.role}
                      </span>
                    </td>
                    <td className="px-4 py-3 font-mono font-bold text-neutral-900">{l.action}</td>
                    <td className="px-4 py-3 font-mono text-[11px] text-neutral-500">{l.module}</td>
                    <td className="px-4 py-3 text-neutral-700 max-w-sm">{l.description}</td>
                    <td className="px-4 py-3 font-mono text-[11px] text-neutral-400">{l.ip_address}</td>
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
