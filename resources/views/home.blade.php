@extends('layout.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Banner --}}
    <section class="relative px-margin-mobile pt-6">
        <div class="relative w-full h-56 rounded-xl overflow-hidden grainy-bg border-2 border-outline shadow-[6px_6px_0px_0px_rgba(0,229,91,0.3)] bg-gradient-to-br from-primary-container/20 via-background to-secondary-container/20 flex flex-col justify-end p-6">
            <div class="relative z-10">
                <span class="inline-block px-2 py-1 bg-secondary-container text-on-secondary-container font-label-sm text-label-sm sticker-rotate-1 mb-2">HOT DROP 001</span>
                <h2 class="font-headline-xl text-headline-xl text-primary-fixed-dim leading-none mb-2">RE-SKENA<br>SEASON</h2>
                <p class="font-body-md text-body-md max-w-[200px] leading-tight text-on-surface-variant">Thrift kurasi terbaik dari kolektor lokal.</p>
            </div>
            <div class="absolute -right-4 -bottom-4 w-40 h-40 opacity-40 blur-3xl bg-primary-container rounded-full animate-pulse"></div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="mt-10 px-margin-mobile overflow-x-auto no-scrollbar">
        <div class="flex gap-4 pb-4">
            <a href="{{ route('kategori.show', 1) }}" class="flex-shrink-0 flex flex-col items-center gap-2 group">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center border-2 border-outline group-hover:border-primary-container group-hover:shadow-[0_0_15px_rgba(0,229,91,0.5)] transition-all">
                    <span class="material-symbols-outlined text-2xl text-on-surface group-hover:text-primary-container">headset_mic</span>
                </div>
                <span class="font-label-sm text-label-sm uppercase">Elektronik</span>
            </a>
            <a href="{{ route('kategori.show', 2) }}" class="flex-shrink-0 flex flex-col items-center gap-2 group">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center border-2 border-outline group-hover:border-primary-container group-hover:shadow-[0_0_15px_rgba(0,229,91,0.5)] transition-all">
                    <span class="material-symbols-outlined text-2xl text-on-surface group-hover:text-primary-container">checkroom</span>
                </div>
                <span class="font-label-sm text-label-sm uppercase">Fashion</span>
            </a>
            <a href="{{ route('kategori.show', 3) }}" class="flex-shrink-0 flex flex-col items-center gap-2 group">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center border-2 border-outline group-hover:border-primary-container group-hover:shadow-[0_0_15px_rgba(0,229,91,0.5)] transition-all">
                    <span class="material-symbols-outlined text-2xl text-on-surface group-hover:text-primary-container">videogame_asset</span>
                </div>
                <span class="font-label-sm text-label-sm uppercase">Hobi</span>
            </a>
            <a href="{{ route('kategori.show', 4) }}" class="flex-shrink-0 flex flex-col items-center gap-2 group">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center border-2 border-outline group-hover:border-primary-container group-hover:shadow-[0_0_15px_rgba(0,229,91,0.5)] transition-all">
                    <span class="material-symbols-outlined text-2xl text-on-surface group-hover:text-primary-container">auto_awesome</span>
                </div>
                <span class="font-label-sm text-label-sm uppercase">Koleksi</span>
            </a>
            <a href="{{ route('home') }}" class="flex-shrink-0 flex flex-col items-center gap-2 group">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center border-2 border-outline group-hover:border-primary-container group-hover:shadow-[0_0_15px_rgba(0,229,91,0.5)] transition-all">
                    <span class="material-symbols-outlined text-2xl text-on-surface group-hover:text-primary-container">menu</span>
                </div>
                <span class="font-label-sm text-label-sm uppercase">Semua</span>
            </a>
        </div>
    </section>

    {{-- Grid Produk "Terbaru" --}}
    <section class="mt-8 px-margin-mobile">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h3 class="font-headline-lg-mobile text-headline-lg-mobile text-primary-fixed-dim">TERBARU</h3>
                <p class="font-label-sm text-label-sm text-on-surface-variant">BARU SAJA MENDARAT DI FEED</p>
            </div>
            <a href="{{ route('home') }}" class="font-label-sm text-label-sm border-b-2 border-primary-container pb-1 text-primary-container">LIHAT SEMUA</a>
        </div>
        <div class="grid grid-cols-2 gap-4">
            @forelse($products as $product)
                <div
                    class="group relative bg-surface-container/40 p-2 border-2 border-outline transition-transform active:scale-95 cursor-pointer"
                    onclick="openDetailModal({{ json_encode($product) }})"
                >
                    <div class="aspect-square relative overflow-hidden bg-surface-container-high mb-3">
                        <img class="w-full h-full object-cover" src="{{ $product->gambar }}" alt="{{ $product->nama }}">
                        <span class="absolute top-2 left-2 px-2 py-1 bg-primary-container text-on-primary-container font-label-sm text-label-sm sticker-rotate-2 shadow-sm">{{ $product->kondisi ?? 'LIKE NEW' }}</span>
                        <button onclick="event.stopPropagation()" class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-background/80 backdrop-blur-md flex items-center justify-center border border-outline">
                            <span class="material-symbols-outlined text-sm">favorite</span>
                        </button>
                    </div>
                    <div class="px-1">
                        <h4 class="font-body-md text-sm font-semibold truncate uppercase">{{ $product->nama }}</h4>
                        <p class="font-label-sm text-primary-fixed-dim mt-1">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        <div class="mt-2 flex items-center gap-1 text-[10px] text-on-surface-variant font-label-sm">
                            <span class="material-symbols-outlined text-[12px]">location_on</span>
                            {{ strtoupper($product->lokasi) }}
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-2 text-center text-on-surface-variant">Belum ada produk.</p>
            @endforelse
        </div>
    </section>

    {{-- CTA --}}
    <section class="mt-12 px-margin-mobile">
        <div class="bg-primary-container p-6 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="font-headline-lg-mobile text-on-primary mb-2">PUNYA BARANG KEREN?</h3>
                <p class="font-body-md text-on-primary/80 mb-6 font-semibold">Jual koleksimu dan mulai kumpulkan cuan dari skena-mu sendiri.</p>
                <a href="{{ route('tambah_iklan') }}" class="block w-full text-center py-4 bg-black text-primary-container font-label-sm text-label-sm uppercase tracking-widest hover:translate-y-1 transition-transform active:shadow-none shadow-[4px_4px_0px_0px_rgba(255,255,255,0.2)]">
                    MULAI JUALAN
                </a>
            </div>
            <div class="absolute top-0 right-0 opacity-10">
                <span class="material-symbols-outlined text-[120px] -rotate-12 translate-x-10 -translate-y-10">sell</span>
            </div>
        </div>
    </section>

    {{-- Modal Detail Barang --}}
    <div id="detailModal" class="hidden fixed inset-0 z-[200] bg-black/70 backdrop-blur-sm overflow-y-auto">
        <div class="min-h-screen flex items-start justify-center p-4 pt-10">
            <div class="glass-card border-2 border-outline-variant rounded-xl max-w-2xl w-full relative">
                <button onclick="closeDetailModal()" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-surface-container border-2 border-outline flex items-center justify-center">
                    <span class="material-symbols-outlined">close</span>
                </button>
                <div class="p-6">
                    <div class="aspect-square w-full rounded-xl overflow-hidden retro-border sticker-shadow bg-surface-container mb-4">
                        <img id="modalGambar" class="w-full h-full object-cover" src="" alt="">
                    </div>
                    <div class="flex gap-2 mb-2">
                        <span id="modalKondisi" class="font-label-sm text-label-sm bg-secondary-container/20 text-secondary-fixed-dim px-2 py-0.5 rounded border border-secondary-container uppercase"></span>
                    </div>
                    <h2 id="modalNama" class="font-headline-xl text-headline-xl text-on-surface leading-none mb-4"></h2>
                    <div class="bg-primary-container p-4 inline-block -rotate-1 sticker-shadow border-2 border-black mb-6">
                        <p id="modalHarga" class="font-headline-lg text-headline-lg text-on-primary italic font-black"></p>
                    </div>
                    <div class="flex flex-col gap-2 mb-6">
                        <h3 class="font-label-sm text-label-sm text-primary-fixed-dim border-b border-outline-variant pb-2 uppercase tracking-widest">Informasi Barang</h3>
                        <p id="modalDeskripsi" class="font-body-md text-body-md text-on-surface-variant leading-relaxed"></p>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg border border-outline-variant mb-6">
                        <span class="material-symbols-outlined text-secondary-container">location_on</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface">Lokasi Pengiriman</p>
                            <p id="modalLokasi" class="font-body-md text-[14px] text-on-surface-variant"></p>
                        </div>
                    </div>
                    {{-- Action Buttons --}}
                    <div class="flex gap-4">
                        <button id="btnNego"
                            class="flex-1 bg-surface-container text-primary-fixed-dim font-headline-lg-mobile text-[16px] py-3 rounded-xl border-2 border-primary-fixed-dim sticker-shadow uppercase">
                            Nego Tipis
                        </button>
                        <button id="btnChat"
                            class="flex-1 bg-primary-container text-on-primary font-headline-lg-mobile text-[16px] py-3 rounded-xl border-2 border-black sticker-shadow uppercase">
                            Chat Penjual
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDetailModal(product) {
            document.getElementById('modalGambar').src = product.gambar;
            document.getElementById('modalGambar').alt = product.nama;
            document.getElementById('modalNama').textContent = product.nama;
            document.getElementById('modalHarga').textContent = 'Rp ' + Number(product.harga).toLocaleString('id-ID');
            document.getElementById('modalDeskripsi').textContent = product.deskripsi ?? 'Tidak ada deskripsi.';
            document.getElementById('modalLokasi').textContent = product.lokasi;
            document.getElementById('modalKondisi').textContent = product.kondisi ?? 'LIKE NEW';

            // Setup tombol WhatsApp
            const noHp = product.no_hp
                ? product.no_hp.toString().replace(/[^0-9]/g, '').replace(/^0/, '62')
                : null;

            const btnChat = document.getElementById('btnChat');
            const btnNego = document.getElementById('btnNego');

            if (noHp) {
                const nama = product.nama;
                const harga = Number(product.harga).toLocaleString('id-ID');
                const pesanChat = encodeURIComponent(`Halo, saya tertarik dengan barang "${nama}" seharga Rp ${harga}. Apakah masih tersedia?`);
                const pesanNego = encodeURIComponent(`Halo, saya tertarik dengan barang "${nama}" seharga Rp ${harga}. Boleh nego harganya?`);

                btnChat.onclick = () => window.open(`https://wa.me/${noHp}?text=${pesanChat}`, '_blank');
                btnNego.onclick = () => window.open(`https://wa.me/${noHp}?text=${pesanNego}`, '_blank');
                btnChat.disabled = false;
                btnNego.disabled = false;
                btnChat.classList.remove('opacity-50', 'cursor-not-allowed');
                btnNego.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                btnChat.onclick = null;
                btnNego.onclick = null;
                btnChat.disabled = true;
                btnNego.disabled = true;
                btnChat.classList.add('opacity-50', 'cursor-not-allowed');
                btnNego.classList.add('opacity-50', 'cursor-not-allowed');
            }

            document.getElementById('detailModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.getElementById('detailModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeDetailModal();
            }
        });
    </script>
@endsection