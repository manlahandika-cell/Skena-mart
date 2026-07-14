<header class="bg-surface sticky top-0 z-50 border-b border-outline-variant shadow-sm w-full">
    {{-- Status Login Debug --}}
    @if(auth()->check())
        <div style="background:green;color:white;padding:5px;text-align:center;font-size:12px;">
            LOGIN SEBAGAI: {{ auth()->user()->email }} ({{ auth()->user()->role }})
        </div>
    @else
        <div style="background:gray;color:white;padding:5px;text-align:center;font-size:12px;">
            BELUM LOGIN
        </div>
    @endif

    <div class="flex items-center justify-between px-gutter py-md max-w-container-max mx-auto w-full">
        <div class="flex items-center gap-xl">
            <h1 class="font-headline-lg text-headline-lg font-bold text-primary">MarketplaceID</h1>
            <div class="hidden md:flex gap-lg">
                <a class="text-on-surface-variant font-medium px-3 py-1 rounded" href="{{ route('home') }}">Beranda</a>
            </div>
        </div>

        <div class="flex items-center gap-md">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-on-surface-variant font-medium px-3 py-1 rounded hover:text-primary">Dashboard Admin</a>
                @else
                    <a href="{{ route('tambah_iklan') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold">Pasang Iklan</a>
                @endif

                <div class="relative inline-block">
                    <button type="button" onclick="document.getElementById('profileMenu').classList.toggle('hidden')"
                        class="flex items-center gap-2 text-on-surface-variant font-medium px-3 py-1 rounded">
                        <span class="material-symbols-outlined">account_circle</span>
                        {{ auth()->user()->nama_lengkap }}
                    </button>
                    <div id="profileMenu" class="hidden absolute right-0 mt-2 w-48 bg-surface-container border-2 border-outline-variant rounded-xl shadow-lg z-50">
                        {{-- Arahkan ke /profil --}}
                       <a href="{{ route('profil') }}" class="block px-4 py-3 text-on-surface hover:bg-surface-container-high">Profil Saya</a>
                        @if(!auth()->user()->isAdmin())
                            <a href="{{ route('tambah_iklan') }}" class="block px-4 py-3 text-on-surface hover:bg-surface-container-high">Pasang Iklan</a>
                        @endif
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-error hover:bg-surface-container-high">Logout</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-on-surface-variant font-medium px-3 py-1 rounded">Login</a>
                <a href="{{ route('register') }}" class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-bold">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('click', function (e) {
        const menu = document.getElementById('profileMenu');
        if (!menu) return;
        
        // Memastikan klik di luar menu akan menutup menu
        const isClickOnButton = e.target.closest('button');
        if (!menu.contains(e.target) && !isClickOnButton) {
            menu.classList.add('hidden');
        }
    });
</script>