@extends('layout.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="px-margin-mobile py-8 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-headline-xl text-headline-xl text-primary-fixed-dim leading-none">DASHBOARD</h1>
            <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">ADMIN PANEL — SKENA-MART</p>
        </div>
        <div class="flex items-center gap-2 glass-card px-4 py-2 rounded-xl border border-outline-variant">
            <span class="material-symbols-outlined text-primary-fixed-dim text-[18px]">admin_panel_settings</span>
            <span class="font-label-sm text-label-sm text-on-surface">{{ auth()->user()->nama_lengkap }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-primary-container text-on-primary p-4 rounded-xl mb-6 border-2 border-black font-bold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistik Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        {{-- Total Iklan --}}
        <div class="glass-card border-2 border-outline-variant rounded-xl p-5 flex flex-col gap-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 opacity-5">
                <span class="material-symbols-outlined text-[80px]">sell</span>
            </div>
            <span class="material-symbols-outlined text-primary-fixed-dim">sell</span>
            <div>
                <p class="font-label-sm text-[10px] text-on-surface-variant uppercase">Total Iklan</p>
                <p class="font-headline-lg text-headline-lg text-primary-fixed-dim">{{ $totalIklan }}</p>
            </div>
        </div>

        {{-- Total User --}}
        <div class="glass-card border-2 border-outline-variant rounded-xl p-5 flex flex-col gap-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 opacity-5">
                <span class="material-symbols-outlined text-[80px]">group</span>
            </div>
            <span class="material-symbols-outlined text-secondary-fixed-dim">group</span>
            <div>
                <p class="font-label-sm text-[10px] text-on-surface-variant uppercase">Total User</p>
                <p class="font-headline-lg text-headline-lg text-secondary-fixed-dim">{{ $totalUser }}</p>
            </div>
        </div>

        {{-- Total Kategori --}}
        <div class="glass-card border-2 border-outline-variant rounded-xl p-5 flex flex-col gap-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 opacity-5">
                <span class="material-symbols-outlined text-[80px]">category</span>
            </div>
            <span class="material-symbols-outlined text-tertiary-fixed-dim">category</span>
            <div>
                <p class="font-label-sm text-[10px] text-on-surface-variant uppercase">Kategori</p>
                <p class="font-headline-lg text-headline-lg text-tertiary-fixed-dim">{{ $totalKategori }}</p>
            </div>
        </div>

        {{-- Total Lokasi --}}
        <div class="glass-card border-2 border-outline-variant rounded-xl p-5 flex flex-col gap-3 relative overflow-hidden">
            <div class="absolute top-0 right-0 opacity-5">
                <span class="material-symbols-outlined text-[80px]">location_on</span>
            </div>
            <span class="material-symbols-outlined text-on-primary-container">location_on</span>
            <div>
                <p class="font-label-sm text-[10px] text-on-surface-variant uppercase">Lokasi</p>
                <p class="font-headline-lg text-headline-lg text-on-primary-container">{{ $totalLokasi }}</p>
            </div>
        </div>
    </div>

    {{-- Tabel Iklan --}}
    <div class="glass-card border-2 border-outline-variant rounded-xl overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-outline-variant">
            <div>
                <h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">SEMUA IKLAN</h2>
                <p class="font-label-sm text-[10px] text-on-surface-variant mt-1">TOTAL {{ $totalIklan }} IKLAN TERDAFTAR</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-surface-container-high">
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">ID</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Foto</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Judul</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Penjual</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Kategori</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Harga</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Kondisi</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Status</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Tanggal</th>
                        <th class="p-4 font-label-sm text-[10px] text-on-surface-variant uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($iklanTerbaru as $iklan)
                        <tr class="border-t border-outline-variant hover:bg-surface-container/50 transition-colors">
                            <td class="p-4 font-label-sm text-[11px] text-on-surface-variant">{{ $iklan->id }}</td>
                            <td class="p-4">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-surface-container-high">
                                    <img src="{{ $iklan->fotoBarang->first()->url_foto ?? 'https://via.placeholder.com/100x100?text=?' }}"
                                        class="w-full h-full object-cover" alt="{{ $iklan->judul }}">
                                </div>
                            </td>
                            <td class="p-4">
                                <p class="font-body-md text-sm font-semibold text-on-surface max-w-[180px] truncate">{{ $iklan->judul }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-body-md text-sm text-on-surface-variant">{{ $iklan->user->nama_lengkap ?? '-' }}</p>
                                <p class="font-label-sm text-[10px] text-on-surface-variant/60">{{ $iklan->user->no_hp ?? '' }}</p>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-1 bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] rounded uppercase">
                                    {{ $iklan->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="p-4">
                                <p class="font-label-sm text-[11px] text-primary-fixed-dim font-bold">Rp {{ number_format($iklan->harga, 0, ',', '.') }}</p>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-1 bg-primary-container/10 text-primary-fixed-dim font-label-sm text-[10px] rounded uppercase border border-primary-container/30">
                                    {{ $iklan->kondisi }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-1 font-label-sm text-[10px] rounded uppercase
                                    {{ $iklan->status_iklan == 'Aktif' ? 'bg-primary-container/20 text-primary-fixed-dim border border-primary-container/30' : 'bg-error-container/20 text-error border border-error/30' }}">
                                    {{ $iklan->status_iklan }}
                                </span>
                            </td>
                            <td class="p-4">
                                <p class="font-label-sm text-[10px] text-on-surface-variant">
                                    {{ $iklan->created_at ? \Carbon\Carbon::parse($iklan->created_at)->format('d M Y') : '-' }}
                                </p>
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.iklan.delete', $iklan->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus iklan {{ addslashes($iklan->judul) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-error-container/20 text-error border border-error/30 font-label-sm text-[10px] rounded uppercase hover:bg-error-container/40 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="p-8 text-center text-on-surface-variant font-body-md">
                                Belum ada iklan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection