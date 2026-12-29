<footer class="landing-footer rp-theme border-t border-white/20 bg-white/5">
    <div class="container-main py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            {{-- Brand --}}
            <div class="md:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4" aria-label="Plantech Beranda">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 8v8M8 12h8"/>
                    </svg>
                    <span class="font-bold text-xs tracking-widest uppercase">plantech</span>
                </a>
                <p class="text-xs/7 text-white/70 max-w-xs">
                    Platform Smart Garden untuk penyiraman tanaman otomatis berbasis kelembaban tanah.<br>
                    Tanaman sehat, tanpa lupa menyiram.
                </p>
            </div>

            {{-- Tautan --}}
            <div>
                <h4 class="rp-label text-xs/7 leading-none mb-3">Tautan</h4>
                <ul class="space-y-2 text-xs/7 text-white/70">
                    <li><a href="{{ route('home') }}#game" class="hover:text-white transition-colors">Game</a></li>
                    <li><a href="{{ route('home') }}#fitur" class="hover:text-white transition-colors">Fitur</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-white transition-colors">Cara Kerja</a></li>
                    <li><a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}"
                           class="hover:text-white transition-colors">Dashboard</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-white transition-colors">Tentang</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 class="rp-label text-xs/7 leading-none mb-3">Kontak</h4>
                <address class="text-xs/7 text-white/70 not-italic space-y-2">
                    <p>Jl. Contoh No. 123, Jakarta</p>
                    <p><a href="mailto:hello@plantech.test" class="hover:text-white transition-colors">hello@plantech.test</a></p>
                    <p><a href="tel:+62211234567" class="hover:text-white transition-colors">+62 21 1234 567</a></p>
                </address>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="border-t border-white/10 mt-8 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-xs/7 text-white/50">&copy; 2026 Plantech. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-4 text-white/40">
                <span class="text-caption">Landing Retro Pixel</span>
            </div>
        </div>
    </div>
</footer>
