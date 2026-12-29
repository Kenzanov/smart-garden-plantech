{{-- Asisten Plantech: widget chat (Alpine.js). Endpoint dari data-attribute, CSRF dari <meta>. --}}
<div x-data="plantechChat" data-endpoint="{{ url('/chatbot') }}"
     class="fixed bottom-4 right-4 z-[9999] flex flex-col items-end gap-3 sm:bottom-6 sm:right-6" style="z-index:9999">

    <section id="panel-asisten" x-show="open" x-cloak aria-label="Asisten Plantech"
             class="flex max-h-[calc(100vh-8rem)] flex-col overflow-hidden" style="position:fixed !important;right:16px !important;bottom:165px !important;width:340px !important;max-width:340px !important;box-sizing:border-box !important;z-index:9999 !important;background:#fff4d8;border:3px solid #ecb83e;border-radius:18px;box-shadow:8px 8px 0 rgba(0,0,0,.65);font-family:'Space Mono',monospace">

        <header class="flex items-center justify-between gap-3 px-4 py-4" style="background:#141310;color:#7df0b2;border-bottom:3px solid #141310;position:static;box-shadow:none">
            <span style="font-family:'Press Start 2P',monospace;font-size:10px;letter-spacing:1px;white-space:nowrap">ASISTEN PLANTECH</span>
            <button type="button" @click="reset()" class="text-xs hover:underline" style="color:#fff4d8;white-space:nowrap">Hapus</button>
        </header>

        <div x-ref="list" class="min-h-0 flex-1 space-y-3 overflow-y-auto p-4" style="background:#141511;background-image:radial-gradient(circle,rgba(255,244,216,.08) 1.2px,transparent 1.3px);background-size:20px 20px">
            <p x-show="messages.length === 0" class="max-w-[85%] px-4 py-3 text-sm" style="background:#fff4d8;color:#141310;border:3px solid #141310;border-radius:14px;border-top-left-radius:4px;box-shadow:4px 4px 0 rgba(0,0,0,.6)">
                Halo! Tanyakan apa saja tentang Plantech atau perawatan tanaman.
            </p>

            <template x-for="m in messages" :key="m.id">
                <div class="flex" :class="m.type === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[85%] whitespace-pre-line break-words px-4 py-3 text-sm" :style="m.type === 'user' ? 'background:#7df0b2;color:#141310 !important;border:3px solid #141310;border-radius:14px;border-top-right-radius:4px;box-shadow:4px 4px 0 rgba(0,0,0,.6)' : (m.type === 'error' ? 'background:#ffb3ab;color:#141310 !important;border:3px solid #141310;border-radius:14px;border-top-left-radius:4px;box-shadow:4px 4px 0 rgba(0,0,0,.6)' : 'background:#fff4d8;color:#141310 !important;border:3px solid #141310;border-radius:14px;border-top-left-radius:4px;box-shadow:4px 4px 0 rgba(0,0,0,.6)')"
                         :class="{
                             'text-[#141310]': m.type === 'user',
                             'text-[#141310]': m.type === 'assistant',
                             'text-[#141310]': m.type === 'error'
                         }"
                         x-text="m.content" style="color:#141310"></div>
                </div>
            </template>

            <div x-show="loading" class="text-xs" style="color:#7df0b2">Asisten sedang mengetik…</div>
        </div>

        <div x-show="messages.length === 0" class="flex flex-wrap gap-2 px-4 pb-3 pt-1" style="background:#141511">
            @foreach (['Bagaimana kondisi tanamanku?', 'Cara mengubah ambang kelembaban', 'Kenapa pompa belum menyala?'] as $saran)
                <button type="button" @click="kirimSaran($el.textContent.trim())"
                        class="px-3 py-1.5 text-sm" style="background:#ecb83e;color:#141310;border:3px solid #141310;border-radius:999px;box-shadow:3px 3px 0 rgba(0,0,0,.65);font-weight:700">{{ $saran }}</button>
            @endforeach
        </div>

        <form @submit.prevent="kirim()" class="flex items-center gap-2 p-3" style="background:#141511;border-top:3px solid #141310">
            <input type="text" x-model="input" maxlength="500" autocomplete="off"
                   placeholder="Ketik pesan…" aria-label="Pesan untuk asisten"
                   class="h-11 min-w-0 flex-1 px-4 text-sm" style="background:#fff4d8;color:#141310;border:3px solid #141310;border-radius:12px;box-shadow:3px 3px 0 rgba(0,0,0,.35);position:static">
            <button type="submit" :disabled="loading || !input.trim()"
                    class="h-11 px-5 text-sm disabled:cursor-not-allowed disabled:opacity-50" style="background:#141310;color:#7df0b2;border:3px solid #141310;border-radius:12px;box-shadow:3px 3px 0 rgba(0,0,0,.65);font-family:'Press Start 2P',monospace;font-size:10px">Kirim</button>
        </form>
    </section>

    <style>
        .ayam-asisten { animation: ayam-jalan 16s ease-in-out infinite; will-change: transform; }
        .ayam-asisten img { image-rendering: pixelated; filter: drop-shadow(3px 4px 0 rgba(0,0,0,.45)); animation: ayam-balik 16s ease-in-out infinite; }
        @keyframes ayam-balik {
            0%, 42% { transform: scaleX(-1); }
            50%, 92% { transform: scaleX(1); }
            100% { transform: scaleX(-1); }
        }
        @keyframes ayam-jalan {
            0% { transform: translateX(0); }
            42% { transform: translateX(-72vw); }
            50% { transform: translateX(-72vw); }
            92% { transform: translateX(0); }
            100% { transform: translateX(0); }
        }
        @media (prefers-reduced-motion: reduce) { .ayam-asisten, .ayam-asisten img { animation: none; } }
    </style>
    <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Asisten Plantech"
            class="ayam-asisten cursor-pointer border-0 bg-transparent p-0" style="display:flex;flex-direction:column;align-items:center;gap:2px;width:150px;background:transparent">
        <img src="{{ asset('images/ayam-zombie.gif') }}" alt="" width="104" height="113" draggable="false" style="display:block;width:104px;height:113px;max-width:none">
        <span x-text="open ? 'TUTUP' : 'ASISTEN PLANTECH'" style="order:-1;background:#ecb83e;color:#141310;border:3px solid #141310;border-radius:999px;padding:5px 10px;font-family:'Press Start 2P',monospace;font-size:8px;letter-spacing:.5px;box-shadow:3px 3px 0 rgba(0,0,0,.65);white-space:nowrap"></span>
    </button>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('plantechChat', () => ({
            open: false,
            input: '',
            loading: false,
            messages: [],
            nextId: 1,

            tambah(type, content) {
                this.messages.push({ id: this.nextId++, type, content });
                this.scrollBawah();
            },
            scrollBawah() {
                this.$nextTick(() => {
                    const el = this.$refs.list;
                    if (el) el.scrollTop = el.scrollHeight;
                });
            },
            reset() {
                this.messages = [];
                this.input = '';
            },
            kirimSaran(teks) {
                this.input = teks;
                this.kirim();
            },
            async kirim() {
                const teks = this.input.trim();
                if (!teks || this.loading) return;

                // Riwayat: hanya user/assistant, maksimal 10 terakhir (tanpa pesan error)
                const history = this.messages
                    .filter(m => m.type === 'user' || m.type === 'assistant')
                    .slice(-10)
                    .map(m => ({ role: m.type, content: m.content }));

                this.tambah('user', teks);
                this.input = '';
                this.loading = true;

                const ctrl = new AbortController();
                const timer = setTimeout(() => ctrl.abort(), 40000);
                try {
                    const res = await fetch(this.$root.dataset.endpoint, {
                        method: 'POST',
                        signal: ctrl.signal,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        },
                        body: JSON.stringify({ message: teks, history }),
                    });
                    if (res.status === 419) throw new Error('Sesi berakhir. Muat ulang halaman lalu coba lagi.');
                    if (res.status === 429) throw new Error('Terlalu banyak pesan. Tunggu sebentar lalu coba lagi.');
                    if (res.status === 422) throw new Error('Pesan tidak valid (maksimal 500 karakter).');
                    if (!res.ok) throw new Error('Layanan sedang bermasalah. Coba lagi nanti.');
                    const data = await res.json();
                    if (!data || !data.response) throw new Error('Asisten tidak memberi jawaban. Coba lagi.');
                    this.tambah('assistant', data.response.replace(/\*\*/g, ''));
                } catch (e) {
                    console.error('Chatbot:', e);
                    this.tambah('error', e.name === 'AbortError'
                        ? 'Asisten terlalu lama menjawab. Coba lagi.'
                        : (e.message || 'Terjadi kesalahan. Coba lagi nanti.'));
                } finally {
                    clearTimeout(timer);
                    this.loading = false;
                }
            },
        }));
    });
</script>