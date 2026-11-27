<footer class="bg-forest-ink text-pure-white">
    <div class="container-main py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            {{-- Brand --}}
            <div class="md:col-span-2">
                <a href="/" class="flex items-center gap-2 mb-6" aria-label="Plantech Home">
                    <svg class="w-10 h-10" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M16 2C10.5 2 6 6.5 6 12c0 3.5 2 6.5 5 9.5 1.5 1.5 3.5 2.5 5.5 2.5s4-1 5.5-2.5C26 18.5 28 15.5 28 12c0-5.5-4.5-10-10-10z" stroke="currentColor" stroke-width="2"/>
                        <path d="M16 6c3 0 5.5 2 6.5 4.5C21 13.5 18.5 16 16 18.5S9 13.5 9.5 10.5C10.5 8 13 6 16 6z" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    <span class="font-serif text-heading tracking-[-0.012em] lowercase">plantech</span>
                </a>
                <p class="text-body text-pure-white/70 max-w-xs">
                    Platform Smart Garden untuk penyiraman tanaman otomatis berbasis kelembaban tanah.
                    Tanaman sehat, tanpa lupa menyiram.
                </p>
            </div>

            {{-- Links --}}
            <div>
                <h4 class="font-serif text-subheading tracking-[-0.012em] mb-4">Tautan</h4>
                <ul class="space-y-2 text-body-sm text-pure-white/70">
                    <li><a href="{{ route('home') }}#fitur" class="hover:text-vivid-lime transition-colors">Fitur</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-vivid-lime transition-colors">Cara Kerja</a></li>
                    <li><a href="{{ auth()->check() && auth()->user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}" class="hover:text-vivid-lime transition-colors">Dashboard</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="hover:text-vivid-lime transition-colors">Tentang Kami</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="font-serif text-subheading tracking-[-0.012em] mb-4">Kontak</h4>
                <address class="text-body-sm text-pure-white/70 not-italic space-y-2">
                    <p>Jl. Contoh No. 123, Jakarta</p>
                    <p><a href="mailto:hello@plantech.test" class="hover:text-vivid-lime transition-colors">hello@plantech.test</a></p>
                    <p><a href="tel:+62211234567" class="hover:text-vivid-lime transition-colors">+62 21 1234 567</a></p>
                </address>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="border-t border-pure-white/10 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-body-sm text-pure-white/60">&copy; 2026 Plantech. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-4 text-pure-white/50">
                <span class="text-caption">Dibuat dengan Laravel + Tailwind v4</span>
            </div>
        </div>
    </div>
</footer>