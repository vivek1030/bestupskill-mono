@extends('admin.master')

@section('title', 'Master Programming Languages')

@section('admin_page_content')
<div x-data="{ 
    openModal: false, 
    editModal: false,
    selectedLang: { id: null, name: '', language: '', version: '', sample_code: '' }
}">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Programming Languages</h1>
            <p class="text-slate-500 mt-1">Manage the master list of supported coding languages</p>
        </div>
        <button @click="openModal = true"
                class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white rounded-2xl font-bold shadow-lg shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New Language
        </button>
    </div>

    <!-- Languages Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-xs font-black text-slate-500 uppercase tracking-widest">Language Details</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Slug (ID)</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Version</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest">Sample Code</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($languages as $lang)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-teal-50 text-teal-600 font-black rounded-2xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-all">
                                    {{ mb_substr($lang->name, 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 truncate">{{ $lang->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold">{{ $lang->language }}</span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">{{ $lang->version ?? 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-6 max-w-xs">
                            <p class="text-xs font-mono text-slate-400 truncate">{{ $lang->sample_code ? Str::limit($lang->sample_code, 50) : 'No sample code' }}</p>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="selectedLang = { id: {{ $lang->id }}, name: '{{ addslashes($lang->name) }}', language: '{{ addslashes($lang->language) }}', version: '{{ addslashes($lang->version) }}', sample_code: `{{ addslashes($lang->sample_code) }}` }; editModal = true" 
                                        class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-xl transition-all" title="Edit Language">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <form x-data @submit.prevent="if (confirm('Delete this language permanently?')) $el.submit()" action="{{ route('admin.languages.delete', $lang->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Delete Language">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Language Modal -->
    <div x-show="openModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" @click="openModal = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div @click.away="openModal = false" class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-slate-100">
                <div class="p-8 border-b border-slate-50 bg-slate-50/50">
                    <div class="flex justify-between items-center">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Add New Language</h3>
                        <button @click="openModal = false" class="p-2.5 hover:bg-white rounded-2xl text-slate-400 hover:text-slate-600 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.languages.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Name *</label>
                                <input type="text" name="name" required placeholder="e.g., JavaScript"
                                       class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Slug/ID *</label>
                                <input type="text" name="language" required placeholder="e.g., javascript"
                                       class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Version</label>
                            <input type="text" name="version" placeholder="e.g., ES2024"
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Sample Code</label>
                            <textarea name="sample_code" rows="6" placeholder="Paste a sample code snippet..."
                                      class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-sm"></textarea>
                        </div>

                        <div class="flex gap-4 pt-6">
                            <button type="button" @click="openModal = false"
                                    class="flex-1 px-6 py-4 border border-slate-200 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 transition-all">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="flex-1 px-6 py-4 bg-teal-600 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all">
                                Add Language
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Language Modal -->
    <div x-show="editModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" @click="editModal = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div @click.away="editModal = false" class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-slate-100">
                <div class="p-8 border-b border-slate-50 bg-slate-50/50">
                    <div class="flex justify-between items-center">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Edit Language</h3>
                        <button @click="editModal = false" class="p-2.5 hover:bg-white rounded-2xl text-slate-400 hover:text-slate-600 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="p-8">
                    <form :action="`{{ route('admin.languages.update', ':id') }}`.replace(':id', selectedLang.id)" method="POST" class="space-y-6">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Name *</label>
                                <input type="text" name="name" x-model="selectedLang.name" required
                                       class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Slug/ID *</label>
                                <input type="text" name="language" x-model="selectedLang.language" required
                                       class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Version</label>
                            <input type="text" name="version" x-model="selectedLang.version"
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Sample Code</label>
                            <textarea name="sample_code" x-model="selectedLang.sample_code" rows="6"
                                      class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-sm"></textarea>
                        </div>

                        <div class="flex gap-4 pt-6">
                            <button type="button" @click="editModal = false"
                                    class="flex-1 px-6 py-4 border border-slate-200 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 transition-all">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="flex-1 px-6 py-4 bg-teal-600 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all">
                                Update Language
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
