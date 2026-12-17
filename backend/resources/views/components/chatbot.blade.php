{{-- Asisten Plantech: widget chat (Alpine.js). Endpoint dari data-attribute, CSRF dari <meta>. --}}
<div x-data="plantechChat" data-endpoint="{{ url('/chatbot') }}"
     class="fixed bottom-4 right-4 z-[60] flex flex-col items-end gap-3 sm:bottom-6 sm:right-6">

    <section x-show="open" style="display: none;" aria-label="Asisten Plantech"
             class="flex max-h-[calc(100vh-8rem)] w-[calc(100vw-2rem)] flex-col overflow-hidden rounded-[20px] border border-moss bg-pure-white sm:w-[380px]">

        <header class="flex items-center justify-between bg-forest-ink px-5 py-4 text-pure-white">
            <span class="font-medium">Asisten Plantech</span>
            <button type="button" @click="reset()" class="text-xs text-pure-white/80 hover:underline">Hapus percakapan</button>
        </header>

        <div x-ref="list" class="min-h-0 flex-1 space-y-3 overflow-y-auto bg-bone p-4">
            <p x-show="messages.length === 0" class="max-w-[85%] rounded-[16px] rounded-tl-[6px] border border-[#e0d3ac] bg-pure-white px-4 py-3 text-sm text-charcoal">
                Halo! Tanyakan apa saja tentang Plantech atau perawatan tanaman.
            </p>

            <template x-for="m in messages" :key="m.id">
                <div class="flex" :class="m.type === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[85%] whitespace-pre-line break-words rounded-[16px] px-4 py-3 text-sm"
                         :class="{
                             'bg-forest-ink text-pure-white': m.type === 'user',
                             'rounded-tl-[6px] border border-[#e0d3ac] bg-pure-white text-charcoal': m.type === 'assistant',
                             'rounded-tl-[6px] bg-peach-card text-charcoal': m.type === 'error'
                         }"
                         x-text="m.content"></div>
                </div>
            </template>

            <div x-show="loading" class="text-caption text-pewter">Asisten sedang mengetik…</div>
        </div>

        <div x-show="messages.length === 0" class="flex flex-wrap gap-2 bg-bone px-4 pb-3">
            @foreach (['Bagaimana kondisi tanamanku?', 'Cara mengubah ambang kelembaban', 'Kenapa pompa belum menyala?'] as $saran)
                <button type="button" @click="kirimSaran($el.textContent.trim())"
                        class="rounded-full border border-forest-ink bg-transparent px-3 py-1.5 text-sm text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink">{{ $saran }}</button>
            @endforeach
        </div>

        <form @submit.prevent="kirim()" class="flex items-center gap-2 border-t border-moss bg-pure-white p-3">
            <input type="text" x-model="input" maxlength="500" autocomplete="off"
                   placeholder="Ketik pesan…" aria-label="Pesan untuk asisten"
                   class="h-10 min-w-0 flex-1 rounded-full border border-moss bg-pure-white px-4 text-body-sm text-charcoal placeholder:text-pewter focus:outline-none focus:ring-2 focus:ring-forest-ink">
            <button type="submit" :disabled="loading || !input.trim()"
                    class="btn-primary h-10 rounded-full px-5 text-sm font-medium hover:bg-[#0b6750] disabled:cursor-not-allowed disabled:opacity-50">Kirim</button>
        </form>
    </section>

    <button type="button" @click="open = !open" :aria-expanded="open"
            class="flex items-center gap-2 btn text-forest-ink border border-moss bg-pure-white">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8 8 0 0 1-11.5 7.2L4 20l1-4.5A8 8 0 1 1 21 12Z"/>
        </svg>
        <span x-text="open ? 'Tutup' : 'Asisten Plantech'"></span>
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