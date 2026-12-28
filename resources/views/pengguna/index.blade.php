@extends('layouts.app')
@section('title', 'Manajemen Akun')
@section('header', 'Manajemen Akun Pengguna')
@section('subheader', 'Khusus Admin: tambah, edit, reset password, dan aktifkan/nonaktifkan akun')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">+ Tambah Akun Baru</h2>
        <form method="POST" action="{{ route('pengguna.store') }}" class="space-y-3">
            @csrf
            <div><label class="label-field">Username *</label><input type="text" name="username" required class="input-field" placeholder="Tanpa spasi"></div>
            <div><label class="label-field">Nama Lengkap *</label><input type="text" name="nama_lengkap" required class="input-field"></div>
            <div><label class="label-field">Password Awal (min. 8 karakter) *</label><input type="password" name="password" required minlength="8" class="input-field"></div>
            <div>
                <label class="label-field">Peran *</label>
                <select name="peran" class="input-field"><option value="kader">Kader Posyandu</option><option value="admin">Admin</option></select>
            </div>
            <div><label class="label-field">Jabatan (untuk kader)</label><input type="text" name="jabatan" class="input-field" placeholder="Contoh: Kader Langkah 1"></div>
            <div><label class="label-field">No. HP (untuk kader)</label><input type="text" name="no_hp" class="input-field"></div>
            <button type="submit" class="btn-primary w-full">Buat Akun</button>
        </form>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600 text-left">
                    <tr><th class="px-4 py-3">Username</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Peran</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($penggunaList as $u)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $u->username }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-xs">{{ $u->nama_lengkap }}</div>
                                @if($u->kader)<div class="text-[11px] text-slate-500">{{ $u->kader->kode_kader }} · {{ $u->kader->jabatan }}</div>@endif
                            </td>
                            <td class="px-4 py-3"><span class="badge {{ $u->peran === 'admin' ? 'bg-amberwarm-50 text-amberwarm-600' : 'bg-melati-50 text-melati-700' }}">{{ ucfirst($u->peran) }}</span></td>
                            <td class="px-4 py-3"><span class="badge {{ $u->status_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                @php
                                    $editPayload = [
                                        'id' => $u->id_pengguna,
                                        'username' => $u->username,
                                        'nama_lengkap' => $u->nama_lengkap,
                                        'peran' => $u->peran,
                                        'jabatan' => $u->kader?->jabatan ?? '',
                                        'no_hp' => $u->kader?->no_hp ?? '',
                                        'is_self' => $u->id_pengguna === auth()->id(),
                                    ];
                                @endphp
                                <button type="button"
                                        data-user="{{ json_encode($editPayload) }}"
                                        onclick="bukaEdit(JSON.parse(this.dataset.user))"
                                        class="text-xs font-semibold text-melati-700 hover:underline">
                                    Edit / Reset
                                </button>
                                @if($u->id_pengguna !== auth()->id())
                                    <form method="POST" action="{{ route('pengguna.toggle', $u->id_pengguna) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold {{ $u->status_aktif ? 'text-rose-600' : 'text-emerald-700' }} hover:underline">
                                            {{ $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400">Anda</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Edit & Reset Password --}}
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="card w-full max-w-md p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Edit Akun &amp; Reset Password</h3>
                <p class="text-xs text-slate-500">Username: <code id="editUsername" class="font-mono"></code></p>
            </div>
            <button type="button" onclick="tutupEdit()" class="text-slate-400 hover:text-slate-700 text-xl leading-none">&times;</button>
        </div>

        <form id="editForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div>
                <label class="label-field">Nama Lengkap *</label>
                <input type="text" name="nama_lengkap" id="editNama" required class="input-field">
            </div>
            <div>
                <label class="label-field">Peran *</label>
                <select name="peran" id="editPeran" class="input-field">
                    <option value="kader">Kader Posyandu</option>
                    <option value="admin">Admin</option>
                </select>
                <p id="selfRoleHint" class="text-[11px] text-amberwarm-600 mt-1 hidden">Peran akun sendiri tidak dapat diturunkan.</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="label-field">Jabatan (Kader)</label>
                    <input type="text" name="jabatan" id="editJabatan" class="input-field">
                </div>
                <div>
                    <label class="label-field">No. HP (Kader)</label>
                    <input type="text" name="no_hp" id="editNoHp" class="input-field">
                </div>
            </div>
            <div class="pt-2 border-t border-slate-100">
                <label class="label-field">Reset Password Baru (opsional, min. 8 karakter)</label>
                <input type="password" name="password_baru" id="editPassword" minlength="8" class="input-field" placeholder="Kosongkan jika tidak direset">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="tutupEdit()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const baseUpdateUrl = "{{ url('/pengguna') }}";
function bukaEdit(u) {
    document.getElementById('editForm').action = baseUpdateUrl + '/' + u.id;
    document.getElementById('editUsername').textContent = u.username;
    document.getElementById('editNama').value = u.nama_lengkap;
    document.getElementById('editPeran').value = u.peran;
    document.getElementById('editJabatan').value = u.jabatan || '';
    document.getElementById('editNoHp').value = u.no_hp || '';
    document.getElementById('editPassword').value = '';
    document.getElementById('selfRoleHint').classList.toggle('hidden', !u.is_self);

    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function tutupEdit() {
    const modal = document.getElementById('editModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.getElementById('editModal').addEventListener('click', (e) => {
    if (e.target.id === 'editModal') tutupEdit();
});
</script>
@endpush
