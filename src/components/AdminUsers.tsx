import React, { useState } from 'react';
import { User, Role } from '../types';
import { Plus, Edit2, Shield, UserCheck, UserX, KeyRound } from 'lucide-react';

interface AdminUsersProps {
  users: User[];
  onAddUser: (user: Omit<User, 'id' | 'created_at'>, pass: string) => void;
  onUpdateUser: (id: number, data: Partial<User>, pass?: string) => void;
  onToggleStatus: (id: number) => void;
}

export const AdminUsers: React.FC<AdminUsersProps> = ({
  users,
  onAddUser,
  onUpdateUser,
  onToggleStatus
}) => {
  const [showModal, setShowModal] = useState(false);
  const [editingUser, setEditingUser] = useState<User | null>(null);

  const [username, setUsername] = useState('');
  const [fullName, setFullName] = useState('');
  const [role, setRole] = useState<Role>('CASHIER');
  const [password, setPassword] = useState('');
  const [status, setStatus] = useState<'ACTIVE' | 'INACTIVE'>('ACTIVE');
  const [error, setError] = useState('');

  const openCreateModal = () => {
    setEditingUser(null);
    setUsername('');
    setFullName('');
    setRole('CASHIER');
    setPassword('');
    setStatus('ACTIVE');
    setError('');
    setShowModal(true);
  };

  const openEditModal = (u: User) => {
    setEditingUser(u);
    setUsername(u.username);
    setFullName(u.full_name);
    setRole(u.role);
    setPassword('');
    setStatus(u.status);
    setError('');
    setShowModal(true);
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!username.trim() || !fullName.trim()) {
      setError('Username dan Nama Lengkap wajib diisi.');
      return;
    }

    if (editingUser) {
      onUpdateUser(editingUser.id, { full_name: fullName, role, status }, password || undefined);
    } else {
      if (!password || password.length < 6) {
        setError('Password baru minimal 6 karakter.');
        return;
      }
      onAddUser({ username, full_name: fullName, role, status }, password);
    }
    setShowModal(false);
  };

  return (
    <div className="space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-base font-bold text-neutral-900">Manajemen Pengguna (User Management)</h2>
          <p className="text-xs text-neutral-500">Kelola akun dan hak akses pengguna untuk Admin, Kasir, dan Gudang.</p>
        </div>
        <button
          onClick={openCreateModal}
          className="inline-flex items-center gap-1.5 px-3.5 py-2 bg-neutral-900 hover:bg-black text-white text-xs font-semibold rounded-lg shadow-xs transition-colors"
        >
          <Plus className="w-4 h-4" />
          <span>Tambah Pengguna Baru</span>
        </button>
      </div>

      <div className="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-xs">
        <div className="overflow-x-auto">
          <table className="w-full text-xs text-left">
            <thead className="bg-neutral-50 border-b border-neutral-200 text-neutral-600 text-[10px] uppercase font-semibold">
              <tr>
                <th className="px-4 py-3">ID</th>
                <th className="px-4 py-3">Pengguna</th>
                <th className="px-4 py-3">Role Hak Akses</th>
                <th className="px-4 py-3">Status</th>
                <th className="px-4 py-3">Waktu Terdaftar</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-100">
              {users.map(u => {
                const isSystemAdmin = u.id === 1;
                return (
                  <tr key={u.id} className="hover:bg-neutral-50/50">
                    <td className="px-4 py-3 font-mono text-neutral-400">#{u.id}</td>
                    <td className="px-4 py-3">
                      <div className="font-semibold text-neutral-900">{u.full_name}</div>
                      <div className="font-mono text-[11px] text-neutral-500">@{u.username}</div>
                    </td>
                    <td className="px-4 py-3">
                      <span className={`inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border ${
                        u.role === 'ADMIN'
                          ? 'bg-purple-50 text-purple-700 border-purple-200'
                          : u.role === 'CASHIER'
                          ? 'bg-blue-50 text-blue-700 border-blue-200'
                          : 'bg-amber-50 text-amber-700 border-amber-200'
                      }`}>
                        <Shield className="w-3 h-3" />
                        {u.role}
                      </span>
                    </td>
                    <td className="px-4 py-3">
                      <span className={`inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium ${
                        u.status === 'ACTIVE'
                          ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                          : 'bg-red-50 text-red-700 border border-red-200'
                      }`}>
                        {u.status === 'ACTIVE' ? <UserCheck className="w-3 h-3" /> : <UserX className="w-3 h-3" />}
                        {u.status}
                      </span>
                    </td>
                    <td className="px-4 py-3 text-neutral-500 text-[11px]">
                      {new Date(u.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })}
                    </td>
                    <td className="px-4 py-3 text-right">
                      <div className="flex items-center justify-end gap-2">
                        <button
                          onClick={() => openEditModal(u)}
                          className="px-2 py-1 border border-neutral-200 rounded text-neutral-700 hover:bg-neutral-100 flex items-center gap-1"
                        >
                          <Edit2 className="w-3 h-3" />
                          <span>Edit</span>
                        </button>
                        {isSystemAdmin ? (
                          <span className="text-[10px] text-neutral-400 italic px-2 py-1 bg-neutral-50 rounded">System Protected</span>
                        ) : (
                          <button
                            onClick={() => onToggleStatus(u.id)}
                            className={`px-2 py-1 border rounded text-[11px] font-medium transition-colors ${
                              u.status === 'ACTIVE'
                                ? 'border-neutral-200 text-neutral-700 hover:text-red-600 hover:border-red-200'
                                : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50'
                            }`}
                          >
                            {u.status === 'ACTIVE' ? 'Nonaktifkan' : 'Aktifkan'}
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      </div>

      {/* Modal User Form */}
      {showModal && (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50 animate-in fade-in duration-150">
          <div className="bg-white rounded-xl border border-neutral-200 p-6 max-w-md w-full shadow-lg">
            <h3 className="text-sm font-bold text-neutral-900 mb-1">
              {editingUser ? `Edit Pengguna: ${editingUser.username}` : 'Tambah Pengguna Baru'}
            </h3>
            <p className="text-xs text-neutral-500 mb-4">
              Password akan otomatis dienkripsi dengan standar <code>bcrypt (password_hash)</code>.
            </p>

            {error && (
              <div className="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg">
                {error}
              </div>
            )}

            <form onSubmit={handleSubmit} className="space-y-3.5">
              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Username *
                </label>
                <input
                  type="text"
                  value={username}
                  onChange={e => setUsername(e.target.value)}
                  disabled={!!editingUser}
                  required
                  placeholder="e.g. kasir_pagi"
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 disabled:bg-neutral-50 disabled:text-neutral-400 font-mono"
                />
              </div>

              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  Nama Lengkap *
                </label>
                <input
                  type="text"
                  value={fullName}
                  onChange={e => setFullName(e.target.value)}
                  required
                  placeholder="e.g. Budi Santoso"
                  className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900"
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Role Hak Akses *
                  </label>
                  <select
                    value={role}
                    onChange={e => setRole(e.target.value as Role)}
                    disabled={editingUser?.id === 1}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                  >
                    <option value="ADMIN">ADMIN</option>
                    <option value="CASHIER">CASHIER (Kasir)</option>
                    <option value="WAREHOUSE">WAREHOUSE (Gudang)</option>
                  </select>
                </div>

                <div>
                  <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                    Status Akun
                  </label>
                  <select
                    value={status}
                    onChange={e => setStatus(e.target.value as 'ACTIVE' | 'INACTIVE')}
                    disabled={editingUser?.id === 1}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg bg-white"
                  >
                    <option value="ACTIVE">ACTIVE</option>
                    <option value="INACTIVE">INACTIVE</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-[11px] font-semibold text-neutral-700 uppercase tracking-wider mb-1">
                  {editingUser ? 'Password Baru (Kosongkan jika tidak diubah)' : 'Password Awal *'}
                </label>
                <div className="relative">
                  <input
                    type="password"
                    value={password}
                    onChange={e => setPassword(e.target.value)}
                    placeholder={editingUser ? '••••••••' : 'Minimal 6 karakter'}
                    className="w-full px-3 py-2 text-xs border border-neutral-300 rounded-lg focus:outline-none focus:border-neutral-900 pl-8"
                  />
                  <KeyRound className="w-3.5 h-3.5 text-neutral-400 absolute left-2.5 top-2.5" />
                </div>
              </div>

              <div className="pt-3 flex justify-end gap-2">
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
                  {editingUser ? 'Simpan Perubahan' : 'Buat Pengguna'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};
