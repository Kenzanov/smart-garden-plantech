<header class="bg-forest-ink text-pure-white">
    <div class="container-main">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2" aria-label="Plantech Home">
                <svg class="w-8 h-8" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M16 2C10.5 2 6 6.5 6 12c0 3.5 2 6.5 5 9.5 1.5 1.5 3.5 2.5 5.5 2.5s4-1 5.5-2.5C26 18.5 28 15.5 28 12c0-5.5-4.5-10-10-10z" stroke="currentColor" stroke-width="2"/>
                    <path d="M16 6c3 0 5.5 2 6.5 4.5C21 13.5 18.5 16 16 18.5S9 13.5 9.5 10.5C10.5 8 13 6 16 6z" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <span class="font-serif text-heading-sm tracking-[-0.012em] lowercase">plantech</span>
            </a>

            {{-- Navigation --}}
            <nav class="hidden md:flex items-center gap-6" aria-label="Navigasi utama">
                <a href="#fitur" class="text-body-sm hover:text-vivid-lime transition-colors">Fitur</a>
                <a href="#cara-kerja" class="text-body-sm hover:text-vivid-lime transition-colors">Cara Kerja</a>
                <a href="#dashboard" class="text-body-sm hover:text-vivid-lime transition-colors">Dashboard</a>
                <a href="#tentang" class="text-body-sm hover:text-vivid-lime transition-colors">Tentang</a>
            </nav>

            {{-- Right side: Login button --}}
            <div class="flex items-center gap-3">
                @guest
                    <a href="#login" class="btn-nav hidden sm:inline-flex">Masuk</a>
                @else
                    <div class="flex items-center gap-3">
                        <span class="text-body-sm text-pure-white/80">{{ Auth::user()->nama }}</span>
                        <form action="#logout" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn-secondary text-sm">Keluar</button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</header>