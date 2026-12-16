<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4 min-w-0">
            <x-back-button />
            <div class="min-w-0">
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Form Mutasi Lokasi / Rak Baru') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="w-full">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200/80 p-6">
                <div class="mb-4 p-3 bg-blue-50 text-blue-800 rounded-xl text-xs">
                    <strong>Aturan BR-005:</strong> Mutasi lokasi memindahkan stok dari satu rak ke rak lain. <strong>Total stok barang di gudang tidak berubah.</strong>
                </div>

                <form action="{{ route('stock-mutations.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Tanggal Mutasi <span class="text-rose-500 font-bold">*</span></label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Catatan Dokumen</label>
                        <input type="text" name="catatan" class="w-full rounded-xl border-slate-300 text-sm" placeholder="Contoh: Re-organisasi rak cold storage 01">
                    </div>

                    <hr class="border-slate-200" />

                    <div class="space-y-4">
                        <h3 class="font-bold text-slate-800 text-base">Detail Transfer Antar Rak</h3>

                        <div class="item-row p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                            <div class="relative">
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Barang <span class="text-rose-500 font-bold">*</span></label>
                                <input type="text" id="barangSearchInput" autocomplete="off" required class="w-full rounded-lg border-slate-300 text-xs font-semibold" placeholder="Ketik kode / nama barang...">
                                <input type="hidden" id="barangSelect" name="items[0][barang_id]" required>
                                <div id="barangDropdown" class="hidden absolute z-30 left-0 right-0 mt-1 max-h-56 overflow-y-auto bg-white border border-slate-200 rounded-lg shadow-lg divide-y divide-slate-100 text-xs"></div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Batch / Lot (Opsional)</label>
                                <input type="text" name="items[0][batch_id]" class="w-full rounded-lg border-slate-300 text-xs" placeholder="ID Batch / Kosongkan">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Rak Asal <span class="text-rose-500 font-bold">*</span></label>
                                <select id="asalSelect" name="items[0][lokasi_asal_id]" required class="w-full rounded-lg border-slate-300 text-xs">
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}" data-base="{{ $loc->code }} - {{ $loc->name }} ({{ $loc->warehouse->name ?? '' }})">{{ $loc->code }} - {{ $loc->name }} ({{ $loc->warehouse->name ?? '' }})</option>
                                    @endforeach
                                </select>
                                <div id="asalInfo" class="mt-2 px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700"></div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Rak Tujuan <span class="text-rose-500 font-bold">*</span></label>
                                <select id="tujuanSelect" name="items[0][lokasi_tujuan_id]" required class="w-full rounded-lg border-slate-300 text-xs">
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}">{{ $loc->code }} - {{ $loc->name }} ({{ $loc->warehouse->name ?? '' }})</option>
                                    @endforeach
                                </select>
                                <div id="tujuanInfo" class="mt-2 px-3 py-2 rounded-lg text-xs font-semibold"></div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Jumlah Pindah <span class="text-rose-500 font-bold">*</span></label>
                                <input id="jumlahInput" type="number" step="0.01" min="0.01" name="items[0][jumlah]" required class="w-full rounded-lg border-slate-300 text-xs font-bold" placeholder="Contoh: 100.00">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Alasan Pindah Rak</label>
                                <input type="text" name="items[0][alasan]" class="w-full rounded-lg border-slate-300 text-xs" placeholder="Contoh: Rak asal penuh / penyusunan ulang">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('stock-mutations.index') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900">Batal</a>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition shadow-md shadow-indigo-600/20">
                            Post & Pindahkan Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $barangStockByLoc = $barangs->mapWithKeys(function ($b) {
            $byLoc = $b->batches->where('status', 'active')->where('stok_sekarang', '>', 0)
                ->groupBy('location_id')
                ->map(fn ($group) => (float) $group->sum('stok_sekarang'));
            return [$b->id => ['satuan' => $b->satuan, 'locs' => $byLoc]];
        });

        $locationInfo = $locations->mapWithKeys(function ($loc) {
            return [$loc->id => [
                'code' => $loc->code,
                'name' => $loc->name,
                'warehouse' => $loc->warehouse->name ?? '',
                'sisa' => $loc->sisa_kapasitas,
                'satuan' => $loc->satuan_label,
            ]];
        });
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const barangStockByLoc = @json($barangStockByLoc);
            const locationInfo = @json($locationInfo);

            const barangList = @json($barangs->map(function ($b) {
                return [
                    'id' => $b->id,
                    'label' => $b->kode_barang . ' - ' . $b->nama_barang . ' (Stok: ' . $b->stok . ' ' . $b->satuan . ')',
                ];
            })->values());

            const barangSearchInput = document.getElementById('barangSearchInput');
            const barangSelect = document.getElementById('barangSelect');
            const barangDropdown = document.getElementById('barangDropdown');
            const asalSelect = document.getElementById('asalSelect');
            const tujuanSelect = document.getElementById('tujuanSelect');
            const jumlahInput = document.getElementById('jumlahInput');
            const asalInfo = document.getElementById('asalInfo');
            const tujuanInfo = document.getElementById('tujuanInfo');

            function updateAsalInfo() {
                const barangData = barangStockByLoc[barangSelect.value] || { satuan: '', locs: {} };
                const locs = barangData.locs || {};
                const activeLocations = [];
                let firstStockLocId = null;

                Array.from(asalSelect.options).forEach(opt => {
                    const base = opt.dataset.base || opt.textContent;
                    const stok = parseFloat(locs[opt.value] || 0);
                    opt.textContent = base;
                    if (stok > 0) {
                        opt.hidden = false;
                        opt.disabled = false;
                        const locMeta = locationInfo[opt.value];
                        activeLocations.push(`${locMeta?.code || ''} - ${locMeta?.name || ''}: ${stok.toLocaleString('id-ID')} ${barangData.satuan}`);
                        if (!firstStockLocId) firstStockLocId = opt.value;
                    } else {
                        opt.hidden = true;
                        opt.disabled = true;
                    }
                });

                if (firstStockLocId) {
                    asalSelect.value = firstStockLocId;
                } else {
                    asalSelect.value = '';
                }

                if (activeLocations.length > 0) {
                    asalInfo.innerHTML = '<div class="font-semibold text-slate-800 mb-1">Stok tersedia di:</div>' +
                        '<ul class="space-y-0.5 list-disc list-inside">' +
                        activeLocations.map(item => `<li>${item}</li>`).join('') +
                        '</ul>';
                } else {
                    asalInfo.textContent = 'Belum ada stok batch aktif untuk barang ini di rak manapun.';
                }
            }

            function updateTujuanInfo() {
                const qty = parseFloat(jumlahInput.value || 0);
                const tujuanId = tujuanSelect.value;
                const asalId = asalSelect.value;
                const info = locationInfo[tujuanId];

                if (!info || !qty || qty <= 0) {
                    tujuanInfo.textContent = info
                        ? (info.sisa !== null ? `Sisa kapasitas ${info.code}: ${Number(info.sisa).toLocaleString('id-ID')} ${info.satuan}` : `Kapasitas ${info.code}: Tanpa Batas`)
                        : '';
                    tujuanInfo.className = 'mt-2 px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700';
                    return;
                }

                if (info.sisa !== null && qty > info.sisa) {
                    const recs = Object.entries(locationInfo)
                        .filter(([id, l]) => id !== tujuanId && id !== asalId && (l.sisa === null || l.sisa >= qty))
                        .slice(0, 3)
                        .map(([, l]) => `${l.code} - ${l.name} (${l.sisa !== null ? 'Sisa: ' + Number(l.sisa).toLocaleString('id-ID') + ' ' + l.satuan : 'Tanpa Batas'})`);

                    tujuanInfo.textContent = `Tidak muat! Sisa kapasitas ${info.code}: ${Number(info.sisa).toLocaleString('id-ID')} ${info.satuan}. ` +
                        (recs.length > 0 ? `Rekomendasi yang muat: ${recs.join(', ')}` : 'Tidak ada rak lain yang cukup.');
                    tujuanInfo.className = 'mt-2 px-3 py-2 rounded-lg bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700';
                } else {
                    tujuanInfo.textContent = info.sisa !== null
                        ? `Muat. Sisa kapasitas ${info.code}: ${Number(info.sisa).toLocaleString('id-ID')} ${info.satuan}.`
                        : `Muat. Kapasitas ${info.code}: Tanpa Batas.`;
                    tujuanInfo.className = 'mt-2 px-3 py-2 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700';
                }
            }

            let activeIndex = -1;

            function highlightItem(index) {
                const items = barangDropdown.querySelectorAll('button[data-id]');
                if (items.length === 0) return;
                activeIndex = Math.max(0, Math.min(index, items.length - 1));
                items.forEach((btn, i) => {
                    btn.classList.toggle('bg-indigo-50', i === activeIndex);
                    btn.classList.toggle('text-indigo-700', i === activeIndex);
                    if (i === activeIndex) btn.scrollIntoView({ block: 'nearest' });
                });
            }

            function renderBarangDropdown(query) {
                activeIndex = -1;
                const q = query.trim().toLowerCase();
                const matches = q === ''
                    ? barangList.slice(0, 30)
                    : barangList.filter(item => item.label.toLowerCase().includes(q)).slice(0, 30);

                if (matches.length === 0) {
                    barangDropdown.innerHTML = '<div class="px-3 py-2 text-slate-400">Barang tidak ditemukan</div>';
                } else {
                    barangDropdown.innerHTML = matches.map(item =>
                        `<button type="button" data-id="${item.id}" data-label="${item.label.replace(/"/g, '&quot;')}" class="w-full text-left px-3 py-2 hover:bg-indigo-50 hover:text-indigo-700 transition font-medium text-slate-700 block">${item.label}</button>`
                    ).join('');
                }
                barangDropdown.classList.remove('hidden');
            }

            barangSearchInput.addEventListener('focus', () => renderBarangDropdown(barangSearchInput.value));
            barangSearchInput.addEventListener('input', () => {
                barangSelect.value = '';
                renderBarangDropdown(barangSearchInput.value);
                updateAsalInfo();
                updateTujuanInfo();
            });

            barangDropdown.addEventListener('mousedown', (e) => {
                const btn = e.target.closest('button[data-id]');
                if (!btn) return;
                e.preventDefault();
                barangSelect.value = btn.dataset.id;
                barangSearchInput.value = btn.dataset.label;
                barangDropdown.classList.add('hidden');
                updateAsalInfo();
                updateTujuanInfo();
            });

            barangSearchInput.addEventListener('keydown', (e) => {
                const items = barangDropdown.querySelectorAll('button[data-id]');
                if (barangDropdown.classList.contains('hidden') || items.length === 0) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    highlightItem(activeIndex + 1);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    highlightItem(activeIndex <= 0 ? 0 : activeIndex - 1);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const targetBtn = activeIndex >= 0 ? items[activeIndex] : items[0];
                    if (targetBtn) {
                        barangSelect.value = targetBtn.dataset.id;
                        barangSearchInput.value = targetBtn.dataset.label;
                        barangDropdown.classList.add('hidden');
                        updateAsalInfo();
                        updateTujuanInfo();
                    }
                }
            });

            document.addEventListener('click', (e) => {
                if (!barangSearchInput.contains(e.target) && !barangDropdown.contains(e.target)) {
                    barangDropdown.classList.add('hidden');
                }
            });
            asalSelect.addEventListener('change', updateTujuanInfo);
            tujuanSelect.addEventListener('change', updateTujuanInfo);
            jumlahInput.addEventListener('input', updateTujuanInfo);

            updateAsalInfo();
            updateTujuanInfo();
        });
    </script>
</x-app-layout>
