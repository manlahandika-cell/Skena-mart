@extends('layout.app')

@section('title', 'Profil Saya')

@section('content')
<main class="max-w-4xl mx-auto px-margin-mobile py-8 pb-32">

    @if(session('success'))
        <div class="bg-primary-container text-on-primary p-4 rounded-xl mb-6 border-2 border-black font-bold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Hero Profile Section --}}
    <section class="relative mb-12">
        <div class="glass-card rounded-xl p-6 flex flex-col md:flex-row gap-8 items-center md:items-end sticker-shadow border-2 border-outline">
            <div class="relative group">
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-primary-container overflow-hidden sticker-shadow rotate-[-2deg] bg-surface-container-high flex items-center justify-center">
                    @if(auth()->user()->foto_profil)
                        <img class="w-full h-full object-cover" src="{{ auth()->user()->foto_profil }}" alt="{{ auth()->user()->nama_lengkap }}">
                    @else
                        <span class="material-symbols-outlined text-6xl text-on-surface-variant">account_circle</span>
                    @endif
                </div>
                @if(auth()->user()->isAdmin())
                    <div class="absolute -bottom-2 -right-2 bg-secondary-container text-white px-3 py-1 font-label-sm text-label-sm rounded-lg rotate-[5deg] sticker-shadow border-2 border-black">
                        ADMIN
                    </div>
                @endif
            </div>
            <div class="flex-1 text-center md:text-left space-y-2">
                <div class="flex flex-col md:flex-row md:items-center gap-2">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface uppercase tracking-tight">{{ auth()->user()->nama_lengkap }}</h2>
                </div>
                <p class="font-body-md text-on-surface-variant max-w-md">{{ auth()->user()->email }}</p>
                <div class="flex flex-wrap gap-2 pt-4 justify-center md:justify-start">
                    <div class="bg-surface-variant/50 border border-outline px-3 py-1 rounded-full flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">call</span>
                        <span class="font-label-sm text-label-sm">{{ auth()->user()->no_hp ?? '-' }}</span>
                    </div>
                    @if(auth()->user()->created_at)
                        <div class="bg-primary-container/10 border border-primary-container/30 px-3 py-1 rounded-full flex items-center gap-2 text-primary-fixed-dim">
                            <span class="material-symbols-outlined text-[16px]">schedule</span>
                            <span class="font-label-sm text-label-sm">Joined {{ \Carbon\Carbon::parse(auth()->user()->created_at)->format('M Y') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Profile Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
        <div class="glass-card p-4 rounded-xl text-center border-2 border-outline-variant flex flex-col justify-center gap-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Iklan Aktif</span>
            <span class="font-headline-lg text-headline-lg text-primary-fixed-dim">{{ $iklanSaya->where('status_iklan', 'Aktif')->count() }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl text-center border-2 border-outline-variant flex flex-col justify-center gap-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Total Iklan</span>
            <span class="font-headline-lg text-headline-lg text-secondary-fixed-dim">{{ $iklanSaya->count() }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl text-center border-2 border-outline-variant flex flex-col justify-center gap-1 col-span-2 md:col-span-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Role</span>
            <span class="font-headline-lg-mobile text-headline-lg-mobile text-tertiary-fixed-dim uppercase">{{ auth()->user()->role }}</span>
        </div>
    </div>

    {{-- Iklan Saya --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-headline-lg text-headline-lg uppercase border-l-4 border-primary-container pl-4">Iklan Saya</h2>
        <a href="{{ route('tambah_iklan') }}" class="bg-primary-container text-on-primary font-label-sm text-label-sm px-4 py-2 rounded-lg border-2 border-black sticker-shadow uppercase flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span> Pasang Baru
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($iklanSaya as $iklan)
            <div class="glass-card rounded-xl overflow-hidden border-2 border-outline group">
                <div class="relative h-64 overflow-hidden bg-surface-container-high">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        src="{{ $iklan->fotoBarang->first()->url_foto ?? 'https://via.placeholder.com/400x400?text=No+Image' }}"
                        alt="{{ $iklan->judul }}">
                    <div class="absolute top-4 left-4 bg-primary-container text-on-primary font-label-sm text-label-sm px-3 py-1 rounded-lg border-2 border-black rotate-[-3deg] sticker-shadow uppercase">
                        {{ $iklan->kondisi }}
                    </div>
                    <div class="absolute bottom-4 right-4 bg-surface-container-lowest/80 backdrop-blur-md px-3 py-1 border border-outline rounded-lg font-label-sm text-label-sm text-on-surface">
                        Rp {{ number_format($iklan->harga, 0, ',', '.') }}
                    </div>
                </div>
                <div class="p-4 flex flex-col gap-3">
                    <div class="flex justify-between items-start">
                        <h3 class="font-headline-lg-mobile text-headline-lg-mobile uppercase leading-tight">{{ $iklan->judul }}</h3>
                    </div>
                    <div class="flex gap-2">
                        <span class="bg-surface-variant text-on-surface-variant px-2 py-0.5 rounded font-label-sm text-[10px] uppercase">{{ $iklan->kategori->nama_kategori ?? '-' }}</span>
                        <span class="bg-surface-variant text-on-surface-variant px-2 py-0.5 rounded font-label-sm text-[10px] uppercase">{{ $iklan->status_iklan }}</span>
                    </div>
                    <div class="flex gap-2 mt-2">
                        <a href="{{ route('iklan.edit', $iklan->id) }}" class="flex-1 text-center bg-surface-variant hover:bg-surface-bright text-on-surface font-label-sm text-label-sm py-2 rounded-lg transition-colors uppercase border border-outline-variant">Edit</a>
                        <form action="{{ route('iklan.destroy', $iklan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus iklan ini?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-transparent hover:bg-error-container/20 text-error font-label-sm text-label-sm py-2 rounded-lg transition-colors uppercase border border-error/30">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-2 text-center text-on-surface-variant py-12">Kamu belum pasang iklan apapun.</p>
        @endforelse
    </div>

    {{-- Account Settings --}}
    <section class="mt-16 space-y-6">
        <h2 class="font-headline-lg text-headline-lg uppercase border-l-4 border-primary-container pl-4">Pengaturan Akun</h2>
        <div class="grid grid-cols-1 gap-4">
            <div class="glass-card p-4 rounded-xl border border-error/20 hover:bg-error-container/10 transition-colors flex items-center justify-between cursor-pointer group mt-4">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-4 text-error">
                        <div class="w-12 h-12 rounded-lg bg-error-container/20 flex items-center justify-center">
                            <span class="material-symbols-outlined">logout</span>
                        </div>
                        <div class="text-left">
                            <p class="font-label-sm text-label-sm uppercase">Keluar Akun</p>
                            <p class="font-body-md text-on-surface-variant text-sm">Logout dari sesi ini</p>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection