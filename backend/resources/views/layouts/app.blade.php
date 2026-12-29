<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#141511">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="env" content="{{ app()->environment() }}">
    <title>{{ $title ?? 'Plantech — Smart Garden' }}</title>
    <meta name="description" content="@yield('metaDescription', 'Plantech — Smart Garden, sistem penyiraman tanaman otomatis berbasis kelembaban tanah dengan ESP32 dan dashboard web.')">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @hasSection('ogImage')
        <meta property="og:title" content="@yield('ogTitle', $title ?? 'Plantech — Smart Garden')">
        <meta property="og:description" content="@yield('ogDescription', 'Penyiraman otomatis, tanaman sehat, air hemat. Sistem berbasis ESP32 dengan dashboard web real-time.')">
        <meta property="og:image" content="@yield('ogImage')">
        <meta property="og:type" content="website">
    @endif
    @vite(['resources/css/app.css', 'resources/css/landing-retro.css', 'resources/js/app.js'])
    @if(!request()->is('/'))
    <style id="rp-dark-main">html,body{background:#f0d0a0!important}main#main-content{background:transparent!important;position:relative;z-index:1}.latar-desa{position:fixed;inset:0;z-index:0;background:url('/images/latar-gurun.png') center/cover no-repeat;overflow:hidden}.latar-desa .awan{position:absolute;left:0;image-rendering:pixelated;animation:awan-jalan linear infinite;filter:drop-shadow(4px 4px 0 rgba(20,80,120,.18))}@keyframes awan-jalan{from{margin-left:-360px}to{margin-left:110vw}}@keyframes awan-naikturun{from{transform:translateY(-7px) scale(1)}to{transform:translateY(9px) scale(1.04)}}@media (prefers-reduced-motion:reduce){.latar-desa .awan{animation:none}}</style>
    @endif
</head>
<body class="overflow-x-clip font-sans landing-canvas">
    @if(!request()->is('/'))<div class="latar-desa" aria-hidden="true"><svg class="awan" style="top:17%;animation:awan-jalan 85s linear infinite, awan-naikturun 3.4s ease-in-out infinite alternate;animation-delay:0s,0s" width="280" viewBox="0 0 60 30" shape-rendering="crispEdges"><rect x="16" y="6" width="26" height="14" fill="#ffe4d0"/><rect x="8" y="12" width="44" height="10" fill="#ffd2b4"/><rect x="14" y="22" width="32" height="4" fill="#f4a87e"/><rect x="18" y="15" width="3" height="3" fill="#5c3a2a"/><rect x="21" y="12" width="3" height="3" fill="#5c3a2a"/><rect x="36" y="12" width="3" height="3" fill="#5c3a2a"/><rect x="39" y="15" width="3" height="3" fill="#5c3a2a"/><rect x="26" y="18" width="8" height="4" fill="#5c3a2a"/><rect x="28" y="20" width="4" height="2" fill="#ff8fab"/><rect x="13" y="18" width="5" height="3" fill="#ff8fab"/><rect x="42" y="18" width="5" height="3" fill="#ff8fab"/></svg><svg class="awan" style="top:28%;animation:awan-jalan 120s linear infinite, awan-naikturun 4.2s ease-in-out infinite alternate;animation-delay:-70s,0s" width="220" viewBox="0 0 60 28" shape-rendering="crispEdges"><rect x="14" y="6" width="14" height="12" fill="#ffe4d0"/><rect x="26" y="2" width="16" height="16" fill="#fff2e4"/><rect x="40" y="8" width="12" height="10" fill="#ffe4d0"/><rect x="8" y="14" width="46" height="8" fill="#ffd2b4"/><rect x="12" y="22" width="38" height="4" fill="#f4a87e"/></svg><svg class="awan" style="top:38%;animation:awan-jalan 100s linear infinite, awan-naikturun 2.8s ease-in-out infinite alternate;animation-delay:-35s,0s" width="180" viewBox="0 0 60 30" shape-rendering="crispEdges"><rect x="16" y="6" width="26" height="14" fill="#ffe4d0"/><rect x="8" y="12" width="44" height="10" fill="#ffd2b4"/><rect x="14" y="22" width="32" height="4" fill="#f4a87e"/><rect x="18" y="14" width="6" height="2" fill="#5c3a2a"/><rect x="36" y="14" width="6" height="2" fill="#5c3a2a"/><rect x="28" y="19" width="4" height="2" fill="#5c3a2a"/><rect x="44" y="4" width="8" height="3" fill="#5c3a2a"/><rect x="48" y="1" width="6" height="3" fill="#5c3a2a"/></svg><svg class="awan" style="top:22%;animation:awan-jalan 145s linear infinite, awan-naikturun 3.9s ease-in-out infinite alternate;animation-delay:-105s,0s" width="150" viewBox="0 0 60 32" shape-rendering="crispEdges"><rect x="14" y="2" width="8" height="8" fill="#ffd2b4"/><rect x="38" y="2" width="8" height="8" fill="#ffd2b4"/><rect x="16" y="8" width="26" height="14" fill="#ffe4d0"/><rect x="8" y="14" width="44" height="10" fill="#ffd2b4"/><rect x="14" y="24" width="32" height="4" fill="#f4a87e"/><rect x="20" y="15" width="4" height="5" fill="#5c3a2a"/><rect x="36" y="15" width="4" height="5" fill="#5c3a2a"/><rect x="27" y="21" width="6" height="2" fill="#5c3a2a"/></svg></div>
    @endif
    {{-- Skip link: terlihat saat difokuskan keyboard --}}
    <a href="#main-content" class="skip-link">Lewati ke konten</a>

    {{-- Fixed wrapper: marquee strip + header always on top --}}
    <div class="fixed inset-x-0 top-0 z-50">
        {{-- Marquee Strip --}}
        <div class="marquee-strip" aria-hidden="true">
            <div class="marquee-content container-main">
                @foreach(range(1, 6) as $i)
                    <span class="marquee-item">
                        <svg class="marquee-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Plantech Smart Garden — Penyiraman otomatis, tanaman sehat, air hemat
                    </span>
                @endforeach
            </div>
        </div>

    {{-- Landing detection: tampilkan header/footer gaya retro pixel pada beranda --}}
    @php $isLanding = request()->is('/'); @endphp

    {{-- Header retro pixel untuk semua halaman --}}
    @include('components.landing-header')
    </div>

    {{-- Main Content --}}
    <main id="main-content" @if(!request()->is('/')) class="pt-[8rem] pb-[6rem]" @else class="pb-[6rem]" @endif>
        @yield('content')
    </main>

    {{-- Footer retro pixel untuk semua halaman --}}
    @include('components.landing-footer')

    {{-- Toast notifications container --}}
    <div x-data="toastStore" class="pointer-events-none fixed top-0 right-0 h-full w-full z-[200]"
     @add-toast.window="add($event.detail.type, $event.detail.message, $event.detail.duration)">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="true"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-4"
                 class="w-full max-w-md p-4 animate-in slide-in-from-top-4"
                 :class="toast.type === 'success' ? 'text-green-600 border-green-200 bg-green-50' : toast.type === 'error' ? 'text-red-600 border-red-200 bg-red-50' : toast.type === 'warning' ? 'text-amber-600 border-amber-200 bg-amber-50' : 'text-forest-ink border-moss bg-sage-card'"
                 role="alert" aria-live="polite">
                <div class="flex-shrink-0 w-6 h-6 flex items-center justify-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <template x-if="toast.type === 'success'">
                            <path d="M20 6L9 17l-5-5" stroke-width="2"></path>
                        </template>
                        <template x-if="toast.type === 'error'">
                            <path d="M18 6L6 18M6 6l12 12" stroke-width="2"></path>
                        </template>
                        <template x-if="toast.type === 'warning'">
                            <path d="M12 9v3.01M9 21h6a1 1 0 001-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 001 1z" stroke-width="2"></path>
                        </template>
                        <template x-if="toast.type === 'info' || toast.type === undefined">
                            <path d="M13 16h-1v-4h-1M12 20a8 8 0 100-16 8 8 0 000 16z" stroke-width="2"></path>
                        </template>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-body-sm font-medium text-charcoal leading-snug" x-text="toast.message"></p>
                </div>
                <button @click="remove(toast.id)"
                        class="flex-shrink-0 w-8 h-8 rounded-lg hover:bg-ash-gray text-pewter transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink"
                        aria-label="Tutup notifikasi">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    {{-- Alpine.js for interactivity --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('toastStore', () => ({
            toasts: [],
            nextId: 0,
            add(type, message, duration = 5000) {
                const id = 'toast-' + ++this.nextId + '-' + Date.now();
                this.toasts.push({ id, type, message, duration });
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, duration + 600);
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        }));

        Alpine.data('confirmDialog', () => ({
            isOpen: false,
            title: 'Konfirmasi',
            message: '',
            confirmLabel: 'Ya, Lanjutkan',
            cancelLabel: 'Batal',
            confirmVariant: 'primary',
            pendingAction: null,

            init() {
                this.title = this.$el.dataset.title ?? 'Konfirmasi';
                this.message = this.$el.dataset.message ?? '';
                this.confirmLabel = this.$el.dataset.confirmLabel ?? 'Ya, Lanjutkan';
                this.cancelLabel = this.$el.dataset.cancelLabel ?? 'Batal';
                this.confirmVariant = this.$el.dataset.confirmVariant ?? 'primary';

                const onBukaKonfirmasi = (e) => {
                    if (e.detail && e.detail.id === this.$el.id) {
                        this.pendingAction = e.detail.aksi;
                        this.updateContentForAction(this.pendingAction);
                        this.isOpen = true;
                    }
                };
                const onKeydown = (e) => {
                    if (e.key === 'Escape') this.tutup();
                };
                window.addEventListener('buka-konfirmasi', onBukaKonfirmasi);
                window.addEventListener('keydown', onKeydown);
            },

            updateContentForAction(aksi) {
                if (aksi === 'pump_on') {
                    this.title = 'Siram Sekarang';
                    this.message = 'Pompa akan menyiram tanaman segera. Pastikan tanaman butuh air sebelum menyiram.';
                    this.confirmLabel = 'Ya, Siram Sekarang';
                    this.confirmVariant = 'primary';
                } else if (aksi === 'pump_off') {
                    this.title = 'Matikan Pompa';
                    this.message = 'Pompa akan dihentikan sekarang. Penyiraman yang sedang berjalan akan berhenti.';
                    this.confirmLabel = 'Ya, Matikan Pompa';
                    this.confirmVariant = 'danger';
                }
            },

            buka(aksi) {
                this.pendingAction = aksi;
                this.updateContentForAction(aksi);
                this.isOpen = true;
            },

            tutup() {
                this.isOpen = false;
                this.pendingAction = null;
            },

            confirm() {
                window.dispatchEvent(new CustomEvent('confirm', { detail: { aksi: this.pendingAction } }));
                this.tutup();
            },

            cancel() {
                this.tutup();
            }
        }));
    });
    </script>

    {{-- Chatbot AI --}}
    @include('components.chatbot')
</body>
</html>