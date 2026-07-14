<section class="px-margin-mobile py-8 bg-surface-container-lowest">
    <div class="max-w-4xl mx-auto">
        <h2 class="font-headline-lg text-headline-lg mb-6 text-on-surface uppercase tracking-tight">Kategori Populer</h2>
        
        <!-- Grid Kategori -->
        <div class="grid grid-cols-3 md:grid-cols-5 gap-4">
            
            <a href="{{ route('kategori.show', 1) }}" class="flex flex-col items-center p-4 bg-surface-container rounded-xl hover:bg-primary-container transition-colors group">
                <span class="material-symbols-outlined text-3xl mb-2 group-hover:text-black">headphones</span>
                <span class="font-label-sm uppercase group-hover:text-black">Elektronik</span>
            </a>

            <a href="{{ route('kategori.show', 2) }}" class="flex flex-col items-center p-4 bg-surface-container rounded-xl hover:bg-primary-container transition-colors group">
                <span class="material-symbols-outlined text-3xl mb-2 group-hover:text-black">checkroom</span>
                <span class="font-label-sm uppercase group-hover:text-black">Fashion</span>
            </a>

            <a href="{{ route('kategori.show', 3) }}" class="flex flex-col items-center p-4 bg-surface-container rounded-xl hover:bg-primary-container transition-colors group">
                <span class="material-symbols-outlined text-3xl mb-2 group-hover:text-black">sports_esports</span>
                <span class="font-label-sm uppercase group-hover:text-black">Hobi</span>
            </a>

            <a href="{{ route('kategori.show', 4) }}" class="flex flex-col items-center p-4 bg-surface-container rounded-xl hover:bg-primary-container transition-colors group">
                <span class="material-symbols-outlined text-3xl mb-2 group-hover:text-black">auto_awesome</span>
                <span class="font-label-sm uppercase group-hover:text-black">Koleksi</span>
            </a>

            <a href="#" class="flex flex-col items-center p-4 bg-surface-container rounded-xl hover:bg-primary-container transition-colors group">
                <span class="material-symbols-outlined text-3xl mb-2 group-hover:text-black">more_horiz</span>
                <span class="font-label-sm uppercase group-hover:text-black">Lainnya</span>
            </a>
            
        </div>
    </div>
</section>  