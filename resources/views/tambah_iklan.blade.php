@extends('layout.app')

@section('title', 'Tambah Iklan')

@section('content')
<div class="px-margin-mobile py-8 max-w-2xl mx-auto">
    <h1 class="font-headline-xl text-headline-xl text-primary-fixed-dim mb-6">JUAL BARANGMU</h1>

    @if(session('success'))
        <div class="bg-primary-container text-on-primary p-4 rounded-xl mb-6 border-2 border-black font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-error-container text-on-error-container p-4 rounded-xl mb-6 border-2 border-error">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('iklan.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf

        {{-- Judul --}}
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Judul Barang</label>
            <input type="text" name="judul" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface placeholder-on-surface-variant/50 focus:border-primary-container outline-none"
                placeholder="Contoh: Vintage T-Shirt 90s">
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface placeholder-on-surface-variant/50 focus:border-primary-container outline-none"
                placeholder="Ceritakan kondisi barangmu..."></textarea>
        </div>

        {{-- Harga --}}
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Harga (Rp)</label>
            <input type="number" name="harga" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface placeholder-on-surface-variant/50 focus:border-primary-container outline-none"
                placeholder="150000">
        </div>

        {{-- Kondisi --}}
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Kondisi</label>
            <select name="kondisi" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface focus:border-primary-container outline-none">
                <option value="">-- Pilih Kondisi --</option>
                <option value="LIKE NEW">Like New</option>
                <option value="RARE">Rare</option>
                <option value="VINTAGE">Vintage</option>
                <option value="CUSTOM">Custom</option>
                <option value="BEKAS">Bekas</option>
            </select>
        </div>

        {{-- Kategori --}}
<div>
    <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Kategori</label>
    <select name="kategori_id" required
        class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface focus:border-primary-container outline-none">
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
        @endforeach
    </select>
</div>

        {{-- Lokasi --}}
<div>
    <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Lokasi</label>
    <select name="lokasi_id" required
        class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface focus:border-primary-container outline-none">
        <option value="">-- Pilih Lokasi --</option>
        @foreach($lokasi as $l)
            <option value="{{ $l->id }}">{{ $l->nama_kota }}, {{ $l->provinsi }}</option>
        @endforeach
    </select>
</div>

        {{-- Upload Foto --}}
        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Foto Barang (bisa lebih dari 1)</label>
            <input type="file" name="foto[]" multiple accept="image/*"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface focus:border-primary-container outline-none">
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full py-4 bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-widest border-2 border-black sticker-shadow hover:translate-y-1 active:shadow-none transition-all">
            PASANG IKLAN
        </button>
    </form>
</div>
@endsection