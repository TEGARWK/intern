@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                USER_MANAGEMENT
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Authorized Accounts & RBAC Protocols</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-primary text-xs font-heading font-bold text-white rounded uppercase tracking-widest hover:shadow-[0_0_15px_#e61e25] transition-all">
                + New Account
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white focus:border-system-blue outline-none transition-all">
            </div>
            <div class="w-full md:w-48">
                <select name="role" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-blue transition-all">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="intern" {{ request('role') == 'intern' ? 'selected' : '' }}>Intern</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-white uppercase hover:bg-white/10 transition-all">
                Filter_Results
            </button>
        </form>
    </div>

    <!-- User Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10 text-glow-blue">
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Identity</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Role</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest text-center">Status</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest">Last_Login</th>
                        <th class="p-4 text-xs uppercase font-bold text-text-dim tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($users as $user)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ $user->name }}</span>
                                    <span class="text-xs text-text-dim font-mono tracking-tighter">{{ $user->email }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border 
                                    {{ $user->role === 'admin' ? 'bg-system-danger/10 text-system-danger border-system-danger/30' : 
                                       ($user->role === 'petugas' ? 'bg-system-blue/10 text-system-blue border-system-blue/30' : 
                                       'bg-white/10 text-white/50 border-white/20') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase transition-all
                                        {{ $user->is_active ? 'bg-green-500/10 text-green-500 border border-green-500/30' : 'bg-red-500/10 text-red-500 border border-red-500/30' }}">
                                        {{ $user->is_active ? 'ENABLED' : 'DISABLED' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 text-xs text-text-dim font-mono">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'NEVER_SYNCED' }}
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded border border-white/10 text-white/50 hover:text-white transition-all" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.users.logout', $user->id) }}" method="POST" onsubmit="return confirm('Force logout this user?')">
                                        @csrf
                                        <button type="submit" class="p-2 bg-white/5 hover:bg-system-blue/20 rounded border border-white/10 text-white/50 hover:text-system-blue transition-all" title="Force Logout">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        </button>
                                    </form>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('HAPUS PERMANEN user {{ $user->name }}? Data tidak bisa dikembalikan!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-white/5 hover:bg-system-danger/20 rounded border border-white/10 text-white/50 hover:text-system-danger transition-all" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-sm text-text-dim italic">NO_ACCOUNTS_FOUND_IN_SYSTEM</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="p-4 bg-white/5 border-t border-white/10">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
