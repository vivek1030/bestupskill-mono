@extends('admin.master')

@section('title', 'User Management')

@section('admin_page_content')
<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">User Management</h1>
            <p class="text-slate-500 mt-1">Manage platform users and their access levels</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="bg-white rounded-3xl shadow-sm p-6 mb-8 border border-slate-100">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col lg:flex-row items-center gap-4">
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" placeholder="Search by email or username..." value="{{ request('search') }}"
                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm">
            </div>
            <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-slate-900 text-white rounded-2xl font-bold hover:bg-slate-800 transition-all text-sm">
                Search
            </button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-xs font-black text-slate-500 uppercase tracking-widest">User Details</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Role</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Status</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Joined Date</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-teal-50 text-teal-600 font-black rounded-2xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-all shadow-sm">
                                    {{ mb_substr($user->username ?? $user->email, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 truncate">{{ $user->username ?? 'No Username' }}</p>
                                    <p class="text-[11px] font-bold text-slate-400 truncate uppercase tracking-wider">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <div class="relative inline-block group" x-data="{ currentRole: '{{ $user->role->value }}' }">
                                <form action="{{ route('admin.users.role', $user->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="role" x-model="currentRole"
                                            @change="if(confirm('Change user role to ' + $el.options[$el.selectedIndex].text + '?')) { $el.form.submit() } else { currentRole = '{{ $user->role->value }}' }" 
                                            class="pl-3 pr-8 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all bg-slate-50 text-slate-600 hover:bg-teal-50 hover:text-teal-700 border border-slate-200 focus:ring-4 focus:ring-teal-500/10 cursor-pointer appearance-none text-center outline-none">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->value }}">
                                                {{ $role->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none text-slate-400 group-hover:text-teal-600">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </form>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <form x-data @submit.prevent="if(confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this user?')) $el.submit()" 
                                  action="{{ route('admin.users.toggle', $user->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-sm
                                    {{ $user->is_active ? 'bg-teal-50 text-teal-700 hover:bg-teal-600 hover:text-white border border-teal-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white border border-rose-100' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-6 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2 text-sm font-medium text-slate-500">
                                {{ $user->created_at->format('M d, Y') }}
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2 text-slate-400">
                                @if($user->provider)
                                    <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 bg-slate-100 rounded-lg" title="Social Login Provider">
                                        {{ $user->provider }}
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 bg-slate-100 rounded-lg">Email</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="w-20 h-20 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-7.75a3.5 3.5 0 11-7 0 3.5 3.5 0 017 0z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">No users found</h3>
                            <p class="text-slate-500 font-medium">Try adjusting your search query.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $users->appends(request()->query())->links() }}
    </div>
</div>
@endsection
