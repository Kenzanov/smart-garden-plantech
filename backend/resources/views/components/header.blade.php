<header x-data="{ mobileMenuOpen: false, scrolled: {{ request()->is('/') ? 'false' : 'true' }}, check() { this.scrolled = window.scrollY > window.innerHeight * 0.8 } }" x-init="{{ request()->is('/') ? 'check()' : '' }}" @window.scroll.window.passive="check()" :data-scrolled="scrolled" class="site-header text-pure-white">
    <div class="container-main">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="Plantech Home">
                <svg class="w-8 h-8" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <path d="M16 2C10.5 2 6 6.5 6 12c0 3.5 2 6.5 5 9.5 1.5 1.5 3.5 2.5 5.5 2.5s4-1 5.5-2.5C26 18.5 28 15.5 28 12c0-5.5-4.5-10-10-10z" stroke="currentColor" stroke-width="2"/>
                    <path d="M16 6c3 0 5.5 2 6.5 4.5C21 13.5 18.5 16 16 18.5S9 13.5 9.5 10.5C10.5 8 13 6 16 6z" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <span class="font-serif text-heading-sm tracking-[-0.012em] lowercase">plantech</span>
            </a>

            {{-- Navigation Desktop --}}
            <nav class="hidden md:flex items-center gap-6" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#fitur" class="text-body-sm hover:text-vivid-lime transition-colors">Fitur</a>
                <a href="{{ route('home') }}#cara-kerja" class="text-body-sm hover:text-vivid-lime transition-colors">Cara Kerja</a>
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}" class="text-body-sm hover:text-vivid-lime transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-body-sm hover:text-vivid-lime transition-colors">Dashboard</a>
                @endauth
                <a href="{{ route('home') }}#tentang" class="text-body-sm hover:text-vivid-lime transition-colors">Tentang</a>
            </nav>

            {{-- Right side: Login button + Mobile menu toggle --}}
            <div class="flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="btn-nav hidden sm:inline-flex">Masuk</a>
                @else
                    <div class="flex items-center gap-3">
                        <span class="text-body-sm text-pure-white/80">{{ Auth::user()->nama }}</span>
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}" class="btn btn-nav text-forest-ink rounded-full">Ke Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-secondary text-sm border-white text-white rounded-full">Keluar</button>
                        </form>
                    </div>
                @endguest

                {{-- Mobile menu button --}}
                <button
                    class="md:hidden p-2 rounded-lg hover:bg-pure-white/10 transition-colors"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    aria-label="Toggle navigation menu"
                >
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 12h18M3 6h18M3 18h18"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Menu --}}
        <div
            id="mobile-menu"
            x-cloak
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="md:hidden py-4 border-t border-pure-white/10"
        >
            <nav class="flex flex-col gap-2" aria-label="Navigasi mobile">
                <a href="{{ route('home') }}#fitur" @click="mobileMenuOpen = false" class="text-body-sm hover:text-vivid-lime transition-colors py-2">Fitur</a>
                <a href="{{ route('home') }}#cara-kerja" @click="mobileMenuOpen = false" class="text-body-sm hover:text-vivid-lime transition-colors py-2">Cara Kerja</a>
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}" @click="mobileMenuOpen = false" class="text-body-sm hover:text-vivid-lime transition-colors py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="text-body-sm hover:text-vivid-lime transition-colors py-2">Dashboard</a>
                @endauth
                <a href="{{ route('home') }}#tentang" @click="mobileMenuOpen = false" class="text-body-sm hover:text-vivid-lime transition-colors py-2">Tentang</a>
                @guest
                    <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="btn-nav w-full text-center mt-2">Masuk</a>
                @else
                    <div class="flex flex-col gap-2 mt-2">
                        <span class="text-body-sm text-pure-white/80 px-2">{{ Auth::user()->nama }}</span>
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}" @click="mobileMenuOpen = false" class="btn btn-nav text-forest-ink rounded-full w-full text-center">Ke Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-secondary text-sm border-white text-white rounded-full w-full text-center">Keluar</button>
                        </form>
                    </div>
                @endguest
            </nav>
        </div>
    </div>
</header>