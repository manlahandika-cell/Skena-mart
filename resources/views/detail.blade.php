@extends('layout.app')

@section('title', 'Detail Barang')

@section('content')
    {{-- Hero Section: Gallery & Info --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-8 px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
        {{-- Gallery --}}
        <div class="lg:col-span-7 flex flex-col gap-4">
            <div class="relative group">
                <div class="aspect-square w-full rounded-xl overflow-hidden retro-border sticker-shadow bg-surface-container">
                    <img class="w-full h-full object-cover" src="{{ $product->gambar }}" alt="{{ $product->nama }}">
                </div>
                <div class="absolute top-4 left-4 bg-primary-container text-on-primary px-4 py-1 -rotate-2 font-label-sm text-label-sm border-2 border-black sticker-shadow uppercase">
                    Koleksi Langka
                </div>
            </div>
            {{-- Thumbnails (kalau ada multi gambar) --}}
        </div>

        {{-- Product Info --}}
        <div class="lg:col-span-5 flex flex-col gap-6">
            <div>
                <h2 class="font-headline-xl text-headline-xl text-on-surface leading-none mb-4">{{ $product->nama }}</h2>
                <div class="bg-primary-container p-4 inline-block -rotate-1 sticker-shadow border-2 border-black">
                    <p class="font-headline-lg text-headline-lg text-on-primary italic font-black">IDR {{ number_format($product->harga, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Seller Card --}}
            <div class="glass-card p-4 rounded-xl flex items-center justify-between border-2 border-outline-variant">
                <div class="flex items-center gap-4">
                    <div>
                        <p class="font-headline-lg-mobile text-[16px] text-on-surface">{{ $product->seller_username ?? '@penjual' }}</p>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="flex flex-col gap-4">
                <h3 class="font-label-sm text-label-sm text-primary-fixed-dim border-b border-outline-variant pb-2 uppercase tracking-widest">Informasi Barang</h3>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    {{ $product->deskripsi }}
                </p>
            </div>

            {{-- Lokasi --}}
            <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                <span class="material-symbols-outlined text-secondary-container">location_on</span>
                <div>
                    <p class="font-label-sm text-label-sm text-on-surface">Lokasi Pengiriman</p>
                    <p class="font-body-md text-[14px] text-on-surface-variant">{{ $product->lokasi }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Action Bar --}}
    <div class="fixed bottom-0 left-0 w-full z-[100] p-4 md:px-margin-desktop">
        <div class="max-w-7xl mx-auto flex gap-4">
            <button class="flex-1 bg-surface-container text-primary-fixed-dim font-headline-lg-mobile text-[18px] py-4 rounded-xl border-2 border-primary-fixed-dim sticker-shadow uppercase tracking-tighter">
                Nego Tipis
            </button>
            <button class="flex-1 bg-primary-container text-on-primary font-headline-lg-mobile text-[18px] py-4 rounded-xl border-2 border-black sticker-shadow uppercase tracking-tighter">
                Chat Penjual
            </button>
        </div>
    </div>
@endsection