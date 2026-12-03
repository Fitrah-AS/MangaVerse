@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Pengguna</h1>
            <p class="text-sm text-mv-muted mt-1">Kelola peran (Member/Admin) dan status aktif akun pengguna.</p>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..."
                   class="h-9 px-3.5 rounded-xl bg-mv-card border border-mv-border text-xs text-white placeholder:text-mv-muted">
            <select name="role" class="h-9 px-3 rounded-xl bg-mv-card border border-mv-border text-xs text-white">
                <option value="">Semua Peran</option>
                <option value="member" @selected($activeRole === 'member')>Member</option>
                <option value="admin" @selected($activeRole === 'admin')>Admin</option>
            </select>
            <button type="submit" class="h-9 px-4 rounded-xl bg-mv-primary hover:bg-mv-primary-hover text-xs font-bold text-[#0B0C0F] transition-colors">Cari</button>
        </form>
    </div>

    <div class="bg-mv-card border border-mv-border rounded-2xl p-5 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="text-mv-muted border-b border-mv-border">
                <tr>
                    <th class="py-2.5 pr-4">Nama</th>
                    <th class="py-2.5 pr-4">Email</th>
                    <th class="py-2.5 pr-4">Peran</th>
                    <th class="py-2.5 pr-4">Status</th>
                    <th class="py-2.5">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-mv-border/60">
                @foreach($users as $user)
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-white">{{ $user->name }}</td>
                        <td class="py-3 pr-4 text-mv-muted">{{ $user->email }}</td>
                        <td class="py-3 pr-4">
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.update-role', $user) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" class="h-8 px-2 rounded-lg bg-mv-bg border border-mv-border text-xs text-white">
                                        <option value="member" @selected($user->role === 'member')>Member</option>
                                        <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                    </select>
                                </form>
                            @else
                                <span class="px-2 py-1 rounded bg-mv-primary/20 text-mv-primary font-semibold uppercase">{{ $user->role }} (Anda)</span>
                            @endif
                        </td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded font-semibold {{ $user->is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3">
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-mv-bg border border-mv-border hover:border-mv-primary text-xs text-white">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-mv-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-5">{{ $users->links() }}</div>
    </div>
@endsection
