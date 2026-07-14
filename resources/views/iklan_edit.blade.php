@extends('layout.app')

@section('title', 'Edit Iklan')

@section('content')
<div class="px-margin-mobile py-8 max-w-2xl mx-auto">
    <h1 class="font-headline-xl text-headline-xl text-primary-fixed-dim mb-6">EDIT IKLAN</h1>

    @if($errors->any())
        <div class="bg-error-container text-on-error-container p-4 rounded-xl mb-6 border-2 border-error">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('iklan.update', $iklan->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
        @csrf
        @method('PUT')

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Judul Barang</label>
            <input type="text" name="judul" required value="{{ old('judul', $iklan->judul) }}"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">
        </div>

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">{{ old('deskripsi', $iklan->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Harga (Rp)</label>
            <input type="number" name="harga" required value="{{ old('harga', $iklan->harga) }}"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">
        </div>

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Kondisi</label>
            <select name="kondisi" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">
                @foreach(['LIKE NEW', 'RARE', 'VINTAGE', 'CUSTOM', 'BEKAS'] as $opt)
                    <option value="{{ $opt }}" {{ $iklan->kondisi == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Kategori</label>
            <select name="kategori_id" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}" {{ $iklan->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Lokasi</label>
            <select name="lokasi_id" required
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">
                @foreach($lokasi as $l)
                    <option value="{{ $l->id }}" {{ $iklan->lokasi_id == $l->id ? 'selected' : '' }}>{{ $l->nama_kota }}, {{ $l->provinsi }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-2 block">Tambah Foto Baru (opsional)</label>
            <input type="file" name="foto[]" multiple accept="image/*"
                class="w-full bg-surface-container-low border-2 border-outline-variant py-3 px-4 font-body-md text-on-surface outline-none">
        </div>

        <button type="submit"
            class="w-full py-4 bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-widest border-2 border-black sticker-shadow">
            SIMPAN PERUBAHAN
        </button>
    </form>
</div>
@endsection