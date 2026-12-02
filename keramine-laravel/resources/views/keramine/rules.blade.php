@extends('layouts.app')
@section('title', ($isTechnicalMode ?? false) ? __('keramine.nav.rules') : __('keramine.nav.rules_biz'))

@section('content')
@php
    $isTech = (bool) ($isTechnicalMode ?? false);
@endphp
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">
                    {{ $isTech ? 'Eksplorasi Katalog Aturan Asosiasi SOTA' : 'Daftar Pola Pembelian Keramik' }}
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] {{ $isTech ? 'font-mono uppercase' : '' }} font-bold {{ $rulesSource === 'supabase_rest' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300' }}">
                    @if($isTech)
                        {{ $rulesSource === 'supabase_rest' ? __('keramine.common.source_live_supa') : __('keramine.common.source_fallback') }}
                    @else
                        {{ $rulesSource === 'supabase_rest' ? __('keramine.common.source_live_biz') : __('keramine.common.source_fallback_biz') }}
                    @endif
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                @if($isTech)
                    Audit kejujuran ilmiah: level SERI menghasilkan aturan paling diskriminatif dibanding level MERK/UKURAN yang homogen.
                @else
                    Telusuri pasangan produk keramik yang paling sering dibeli bersama oleh toko bangunan. Klik pasangan mana pun untuk langsung membuat rencana paket.
                @endif
            </p>
        </div>

        <div class="text-xs font-mono-num text-right">
            <div class="font-bold text-slate-900 dark:text-white">
                {{ $totalMatched }} {{ $isTech ? 'aturan cocok' : 'pola ditemukan' }} · {{ $significantCount }} {{ $isTech ? 'signifikan' : 'pola sangat kuat' }}
            </div>
            <div class="text-[11px] text-slate-500">
                {{ $isTech ? 'Uji statistik Fisher + Benjamini-Hochberg' : 'Terverifikasi dari histori transaksi toko' }}
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('rules') }}" class="km-card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-3">
            <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">
                {{ $isTech ? 'Granularitas Keranjang' : 'Periode Pembelian' }}
            </label>
            <select name="basket_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-[#2A2F3E] bg-white dark:bg-[#0F1117] text-xs">
                <option value="store_month" {{ $basketType === 'store_month' ? 'selected' : '' }}>{{ $isTech ? 'Toko + Bulan (store_month)' : 'Pola Bulanan (Utama)' }}</option>
                <option value="store_week" {{ $basketType === 'store_week' ? 'selected' : '' }}>{{ $isTech ? 'Toko + Minggu (store_week)' : 'Pola Mingguan' }}</option>
                <option value="ALL" {{ $basketType === 'ALL' ? 'selected' : '' }}>Semua Periode</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">
                {{ $isTech ? 'Level Item' : 'Kategori Produk' }}
            </label>
            <select name="item_level" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-[#2A2F3E] bg-white dark:bg-[#0F1117] text-xs">
                <option value="SERI" {{ $itemLevel === 'SERI' ? 'selected' : '' }}>{{ $isTech ? 'SERI' : 'Seri Motif' }}</option>
                <option value="MERK_UKURAN" {{ $itemLevel === 'MERK_UKURAN' ? 'selected' : '' }}>{{ $isTech ? 'MERK_UKURAN' : 'Merek & Ukuran' }}</option>
                <option value="NAMABARA" {{ $itemLevel === 'NAMABARA' ? 'selected' : '' }}>{{ $isTech ? 'NAMABARA' : 'Produk (SKU)' }}</option>
                <option value="MERK" {{ $itemLevel === 'MERK' ? 'selected' : '' }}>{{ $isTech ? 'MERK' : 'Merek' }}</option>
                <option value="UKURAN" {{ $itemLevel === 'UKURAN' ? 'selected' : '' }}>{{ $isTech ? 'UKURAN' : 'Ukuran' }}</option>
                <option value="ALL" {{ $itemLevel === 'ALL' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">Cari Produk</label>
            <input type="text" name="q" value="{{ $q }}" placeholder="DIEGO, CUBIC..." class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-[#2A2F3E] bg-white dark:bg-[#0F1117] text-xs">
        </div>
        <div class="lg:col-span-1">
            <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">{{ $isTech ? 'Min Lift' : 'Min Pola' }}</label>
            <input type="number" step="0.1" name="min_lift" value="{{ $minLift }}" class="w-full px-2.5 py-2 rounded-xl border border-slate-200 dark:border-[#2A2F3E] bg-white dark:bg-[#0F1117] text-xs font-mono">
        </div>
        <div class="lg:col-span-2">
            <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">Urutkan</label>
            <select name="sort" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-[#2A2F3E] bg-white dark:bg-[#0F1117] text-xs">
                <option value="utility" {{ $sort === 'utility' ? 'selected' : '' }}>{{ $isTech ? 'Utility Score (QTY-weighted)' : 'Prioritas Bisnis (Volume)' }}</option>
                <option value="lift" {{ $sort === 'lift' ? 'selected' : '' }}>{{ $isTech ? 'Lift Tertinggi' : 'Pasangan Terkuat' }}</option>
                <option value="zhang" {{ $sort === 'zhang' ? 'selected' : '' }}>{{ $isTech ? 'Zhang’s Metric' : 'Konsistensi Tertinggi' }}</option>
                <option value="confidence" {{ $sort === 'confidence' ? 'selected' : '' }}>{{ $isTech ? 'Confidence' : 'Peluang Tertinggi' }}</option>
                <option value="support" {{ $sort === 'support' ? 'selected' : '' }}>{{ $isTech ? 'Support' : 'Paling Sering Terjadi' }}</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex items-center gap-2">
            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300 shrink-0">
                <input type="checkbox" name="fdr_only" value="1" {{ $fdrOnly ? 'checked' : '' }} class="rounded text-indigo-600">
                {{ $isTech ? 'Sig. Saja' : 'Pola Kuat' }}
            </label>
            <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                Filter
            </button>
        </div>
    </form>

    <div class="km-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-[#131620] text-slate-500 dark:text-slate-400 uppercase {{ $isTech ? 'font-mono text-[10px]' : 'text-[11px]' }}">
                    @if($isTech)
                        <tr>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">Antecedent → Consequent</th>
                            <th class="px-4 py-3 text-right">n(A,B)</th>
                            <th class="px-4 py-3 text-right">Supp</th>
                            <th class="px-4 py-3 text-right">Conf</th>
                            <th class="px-4 py-3 text-right">Lift</th>
                            <th class="px-4 py-3 text-right">Zhang</th>
                            <th class="px-4 py-3 text-right">Utility</th>
                            <th class="px-4 py-3 text-right">p-Fisher / q-BH</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    @else
                        <tr>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Jika Toko Pesan → Tawarkan</th>
                            <th class="px-4 py-3 text-right">Frekuensi Bersama</th>
                            <th class="px-4 py-3 text-right">Peluang</th>
                            <th class="px-4 py-3 text-right">Kekuatan Pola</th>
                            <th class="px-4 py-3 text-right">Rata-rata Volume</th>
                            <th class="px-4 py-3 text-center">Keyakinan</th>
                        </tr>
                    @endif
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-[#242938]">
                    @forelse($rules as $r)
                        @php
                            $sig = $r['is_significant'] || $r['is_fdr_significant'];
                        @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-[#1F2433]/50">
                            <td class="px-4 py-2.5 font-mono text-[10px] text-slate-500">{{ $r['item_level'] }}</td>
                            <td class="px-4 py-2.5 font-bold text-slate-900 dark:text-white">
                                <a href="{{ route('recommender', ['trigger_items' => $r['antecedents_str'], 'item_level' => $r['item_level'], 'basket_type' => $r['basket_type'], 'run' => 1]) }}" class="hover:text-indigo-600 dark:hover:text-cyan-300">
                                    {{ $r['antecedents_str'] }} → {{ $r['consequents_str'] }}
                                </a>
                            </td>
                            @if($isTech)
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ $r['n_ab'] }}/{{ $r['total_baskets'] }}</td>
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($r['support'], 4) }}</td>
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($r['confidence'] * 100, 1) }}%</td>
                                <td class="px-4 py-2.5 text-right font-mono-num font-bold {{ $r['lift'] >= 1.5 ? 'text-indigo-600 dark:text-cyan-300' : '' }}">{{ number_format($r['lift'], 2) }}x</td>
                                <td class="px-4 py-2.5 text-right font-mono-num {{ $r['zhang_metric'] > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500' }}">{{ number_format($r['zhang_metric'], 3) }}</td>
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($r['utility_score'], 4) }}</td>
                                <td class="px-4 py-2.5 text-right font-mono-num text-[11px]">{{ number_format($r['p_value_fisher'], 4) }} / {{ number_format($r['q_value_bh'], 4) }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $sig ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-[#222634] dark:text-slate-400' }}">
                                        {{ $sig ? 'SIGNIFIKAN' : 'EKSPLORATIF' }}
                                    </span>
                                </td>
                            @else
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ $r['n_ab'] }} kali</td>
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($r['confidence'] * 100, 1) }}%</td>
                                <td class="px-4 py-2.5 text-right font-semibold text-indigo-600 dark:text-cyan-300">{{ number_format($r['lift'], 2) }}× lebih kuat</td>
                                <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($r['avg_qty_dus'] ?? 0, 1) }} DUS</td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $sig ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-[#222634] dark:text-slate-400' }}">
                                        {{ $sig ? 'SANGAT KUAT' : 'PENDUKUNG' }}
                                    </span>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isTech ? 10 : 7 }}" class="px-4 py-8 text-center text-slate-500">{{ __('keramine.common.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
