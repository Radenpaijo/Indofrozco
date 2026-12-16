<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <x-back-button :href="route('dashboard')" />
                <div class="min-w-0">
                    <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight truncate">
                        {{ __('Kategori Barang') }}
                    </h2>
                </div>
            </div>
            @if(auth()->user()->hasPermission('categories_manage'))
                <a href="{{ route('categories.create') }}" class="w-full sm:w-auto shrink-0 self-start sm:self-center">
                    <x-button variant="indigo" class="w-full sm:w-auto justify-center shadow-sm">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kategori
                    </x-button>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="space-y-4 sm:space-y-6">
        <!-- Desktop Table View -->
        <div class="hidden sm:block">
            <x-table>
                <x-table.header>
                    <x-table.row>
                        <x-table.head class="whitespace-nowrap">Kode</x-table.head>
                        <x-table.head>Nama Kategori</x-table.head>
                        <x-table.head class="text-center">Total Barang</x-table.head>
                        <x-table.head class="text-center">Status</x-table.head>
                        <x-table.head class="hidden md:table-cell">Keterangan</x-table.head>
                        <x-table.head class="text-right">Aksi</x-table.head>
                    </x-table.row>
                </x-table.header>
                <x-table.body>
                    @forelse($categories as $category)
                        <x-table.row>
                            <x-table.cell class="font-mono font-semibold text-slate-600 text-xs whitespace-nowrap">{{ $category->code }}</x-table.cell>
                            <x-table.cell>
                                <div class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $category->name }}</div>
                            </x-table.cell>
                            <x-table.cell class="text-center text-xs font-medium text-slate-700">
                                {{ $category->barangs_count }} Barang
                            </x-table.cell>
                            <x-table.cell class="text-center">
                                @if($category->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">Nonaktif</span>
                                @endif
                            </x-table.cell>
                            <x-table.cell class="text-slate-500 text-xs hidden md:table-cell">{{ $category->description ?? '-' }}</x-table.cell>
                            <x-table.cell class="text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if(auth()->user()->hasPermission('categories_manage'))
                                        <a href="{{ route('categories.edit', $category) }}" class="h-8 w-8 inline-flex items-center justify-center text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors" title="Edit">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <x-modal-hapus name="{{ $category->name }}" action="{{ route('categories.destroy', $category) }}" />
                                    @endif
                                </div>
                            </x-table.cell>
                        </x-table.row>
                    @empty
                        <x-table.row>
                            <x-table.cell colspan="6" class="py-8 text-center text-slate-400">Belum ada data kategori barang.</x-table.cell>
                        </x-table.row>
                    @endforelse
                </x-table.body>
            </x-table>
        </div>

        <!-- Mobile Card View -->
        <div class="block sm:hidden space-y-3">
            @forelse($categories as $category)
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-mono text-[11px] font-semibold text-slate-500">
                                {{ $category->code }}
                            </span>
                            <h3 class="font-bold text-slate-900 text-sm mt-0.5 truncate">
                                {{ $category->name }}
                            </h3>
                        </div>
                        <div>
                            @if($category->status === 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-600 pt-2 border-t border-slate-100">
                        <span class="text-slate-400">Total Barang:</span>
                        <span class="font-semibold text-slate-800">{{ $category->barangs_count }} Item</span>
                    </div>

                    @if($category->description)
                        <p class="text-xs text-slate-500 bg-slate-50 p-2 rounded-lg">
                            {{ $category->description }}
                        </p>
                    @endif

                    @if(auth()->user()->hasPermission('categories_manage'))
                        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                            <a href="{{ route('categories.edit', $category) }}" class="h-8 inline-flex items-center gap-1.5 px-3 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Edit</span>
                            </a>
                            <x-modal-hapus name="{{ $category->name }}" action="{{ route('categories.destroy', $category) }}" />
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-400 text-xs">
                    Belum ada data kategori barang.
                </div>
            @endforelse
        </div>

        @if($categories->hasPages())
            <div class="px-4 sm:px-6 py-3 sm:py-4 bg-white rounded-xl border border-slate-300">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
