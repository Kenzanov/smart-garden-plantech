@extends('layouts.app')

@section('title', 'Kelola Pengguna — Plantech Admin')

@section('content')
<style>
.rp-admin-wrap{padding:10.5rem 16px 5rem;font-family:'Space Mono',monospace;color:#141310;background:transparent!important}
.rp-admin-console{max-width:1080px;margin:0 auto;background:linear-gradient(168deg,#f6cd63,#ecb83e 46%,#d99f27 118%);border:3px solid #141310;border-radius:30px;box-shadow:12px 14px 0 rgba(0,0,0,.85);padding:clamp(18px,4vw,34px)}
.rp-admin-console header{position:static!important;background:transparent!important;box-shadow:none!important;border:none!important}
.rp-admin-console h1{font-family:'Press Start 2P',monospace!important;font-size:clamp(16px,3.4vw,24px)!important;line-height:1.6!important}
.rp-admin-console h2,.rp-admin-console h3{font-family:'Press Start 2P',monospace!important;line-height:1.7!important}
.rp-admin-console h3{font-size:13px!important}
.rp-admin-console .text-pewter,.rp-admin-console .text-charcoal{color:rgba(20,19,16,.68)!important}
.rp-admin-console .text-forest-ink{color:#146c3c!important}
.rp-admin-console .nav-pill{display:grid!important;grid-template-columns:repeat(4,1fr);gap:10px;background:transparent!important;border:none!important;padding:0!important}
.rp-admin-console .nav-pill-item{min-height:52px;display:flex!important;align-items:center;justify-content:center;background:#fff4d8;color:#141310;border:2px solid #141310;border-radius:13px;box-shadow:4px 4px 0 #141310;font-family:'Press Start 2P',monospace;font-size:10px;text-align:center;padding:8px}
.rp-admin-console .nav-pill-item.active{background:#141310;color:#7df0b2}
.rp-admin-console .rp-xcard,.rp-admin-console .bg-pure-white{background:#fff4d8!important;border:2px solid #141310!important;border-radius:16px!important;box-shadow:5px 5px 0 #141310!important;color:#141310}
.rp-admin-console .bg-ash-gray{background:#141310!important;color:#fff4d8;border-radius:14px}
.rp-admin-console .bg-ash-gray .text-forest-ink{color:#7df0b2!important;font-family:'Press Start 2P',monospace;font-size:22px!important}
.rp-admin-console .bg-ash-gray .text-pewter{color:#b9c9bd!important}
.rp-admin-console table{width:100%;border-collapse:collapse}
.rp-admin-console thead th{font-family:'Press Start 2P',monospace;font-size:9px;line-height:1.7;text-align:left;padding:12px 10px;border-bottom:3px solid #141310}
.rp-admin-console tbody td{padding:12px 10px;border-bottom:2px dashed rgba(20,19,16,.22);font-size:13px;vertical-align:middle}
.rp-admin-console tbody tr:hover{background:#f7e7bd!important}
.rp-admin-console .input,.rp-admin-console select,.rp-admin-console textarea{background:#fff!important;border:2px solid #141310!important;border-radius:11px!important;box-shadow:3px 3px 0 #141310;min-height:48px;padding:10px 12px;font-family:'Space Mono',monospace;position:static!important}
.rp-admin-console .btn-primary,.rp-admin-console button.bg-forest-ink,.rp-admin-console a.bg-forest-ink{background:#141310!important;color:#7df0b2!important;border:2px solid #141310!important;border-radius:12px!important;box-shadow:4px 4px 0 rgba(20,19,16,.45);font-family:'Press Start 2P',monospace;font-size:10px;min-height:48px}
.rp-admin-console button{cursor:pointer}.rp-admin-console td:last-child{white-space:nowrap}
.rp-admin-console .border-moss{border-color:rgba(20,19,16,.3)!important}
@media(max-width:760px){.rp-admin-wrap{padding-top:9rem}.rp-admin-console .nav-pill{grid-template-columns:1fr 1fr}}
</style>
<section class="rp-admin-wrap">
    <div class="rp-admin-console">
        <div
            x-data="userCrud"
            x-init="init()"
            data-store-url="{{ route('admin.users.store') }}"
            data-has-errors="{{ $errors->any() ? 'true' : 'false' }}"
            data-editing="{{ old('id_user') ? 'true' : 'false' }}"
            data-old-id="{{ old('id_user') ?? '' }}"
            data-old-nama="{{ e(old('nama') ?? '') }}"
            data-old-email="{{ e(old('email') ?? '') }}"
            data-old-role="{{ e(old('role') ?? 'user') }}"
        >
            {{-- Header with navigation tabs --}}
            <header class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Kelola Pengguna</h1>
                        <p class="text-body text-pewter">Tambah, ubah, dan hapus akun pengguna</p>
                    </div>
                    <button
                        @click="bukaTambah()"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full bg-forest-ink px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tambah Pengguna
                    </button>
                </div>

                {{-- Tab Navigation --}}
                <nav class="nav-pill mb-6 max-w-full overflow-x-auto [&>*]:shrink-0" aria-label="Navigasi tab kelola" role="tablist">
                    <a href="{{ route('admin.kelola') }}" class="nav-pill-item" role="tab" aria-selected="false">
                        <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                        </svg>
                        Ringkasan
                    </a>
                    <a href="{{ route('admin.users') }}" class="nav-pill-item active" role="tab" aria-selected="true" aria-current="page">
                        <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                        </svg>
                        Pengguna
                    </a>
                    <a href="{{ route('admin.devices') }}" class="nav-pill-item" role="tab" aria-selected="false">
                        <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        Perangkat
                    </a>
                    <a href="{{ route('admin.activity-logs') }}" class="nav-pill-item" role="tab" aria-selected="false">
                        <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 3v18h18"></path>
                            <path d="m19 9-5 5-4-4-3 3"></path>
                        </svg>
                        Log Aktivitas
                    </a>
                </nav>
            </header>

            @if (session('success'))
                <div class="mb-6 p-4 bg-sage-card border border-moss rounded-[var(--radius-card)] text-forest-ink" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('api_key'))
                <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-[var(--radius-card)] text-yellow-800" role="alert">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 mt-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 16v-4M12 8h.01"></path>
                        </svg>
                        <div>
                            <p class="font-medium mb-2">API Key Baru (Ditampilkan Sekali Saja!)</p>
                            <code class="text-body font-mono bg-yellow-100 px-2 py-1 rounded">{{ session('api_key') }}</code>
                            <p class="text-body-sm mt-2">Simpan key ini sekarang. Tidak bisa ditampilkan kembali.</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Users Table + Modal wrapped in single x-data --}}
            {{-- Users Table --}}
            <x-card variant="default" class="rp-xcard">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-full" role="table">
                        <thead>
                            <tr class="border-b border-moss text-left text-xs font-medium uppercase tracking-wide text-[#374151]">
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Peran</th>
                                <th class="whitespace-nowrap px-4 py-3">Terdaftar</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-moss">
                            @forelse ($users as $user)
                                <tr class="hover:bg-bone/50 transition-colors">
                                    <td class="px-4 py-4 align-middle text-body">{{ $user->nama }}</td>
                                    <td class="px-4 py-4 align-middle text-body">{{ $user->email }}</td>
                                    <td class="px-4 py-4 align-middle">
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium {{ $user->role === 'admin' ? 'bg-[#DCFCE7] text-[#166534]' : 'bg-[#E5E7EB] text-[#374151]' }}">
                                            @if($user->role === 'admin')
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                </svg>
                                                Admin
                                            @else
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="9" cy="7" r="4"></circle>
                                                </svg>
                                                User
                                            @endif
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 align-middle text-body-sm text-pewter">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 align-middle text-right">
                                        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                            <button
                                                @click="bukaUbah({{ Js::from(['id' => $user->id_user, 'nama' => $user->nama, 'email' => $user->email, 'role' => $user->role, 'url' => route('admin.users.update', ['idUser' => $user->id_user])]) }})"
                                                class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-3 py-1.5 text-xs font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink"
                                                aria-label="Ubah {{ $user->nama }}"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                                Ubah
                                            </button>
                                            @if ($user->id_user !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna \"{{ addslashes($user->nama) }}\"? Tindakan ini tidak bisa dibatalkan.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full border border-[#B91C1C] bg-transparent px-3 py-1.5 text-xs font-medium text-[#B91C1C] transition-colors hover:bg-[#B91C1C] hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B91C1C]" aria-label="Hapus {{ $user->nama }}">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-pewter">Belum ada pengguna</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                {{ $users->links() }}
            </x-card>

            {{-- User Modal --}}
            <div
                class="fixed inset-0 z-[80]"
                x-show="showModal"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                role="dialog"
                aria-modal="true"
                aria-labelledby="modal-title"
            >
                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-black/50" @click="tutup()" aria-hidden="true"></div>

                {{-- Modal Content --}}
                <div class="fixed inset-0 flex items-center justify-center p-4">
                    <div class="bg-pure-white rounded-[var(--radius-card)] w-full max-w-md max-h-[90vh] overflow-y-auto shadow-xl">
                        <div class="p-6 border-b border-moss flex items-center justify-between">
                            <h2 id="modal-title" class="font-serif text-heading-sm tracking-[-0.012em]" x-text="editing ? 'Ubah Pengguna' : 'Tambah Pengguna'"></h2>
                            <button
                                @click="tutup()"
                                class="p-2 hover:bg-ash-gray rounded-lg text-pewter transition-colors"
                                aria-label="Tutup modal"
                            >
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>

                        <form
                            x-ref="userForm"
                            method="POST"
                            action="{{ route('admin.users.store') }}"
                            :action="editing ? form.url : storeUrl"
                            @submit="submitting = true"
                            class="p-6 space-y-4"
                            novalidate
                        >
                            @csrf
                            <template x-if="editing">
                                <input type="hidden" name="_method" value="PUT">
                            </template>

                            {{-- Nama --}}
                            <div>
                                <label for="nama" class="block text-body-sm font-medium text-charcoal mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    x-model="form.nama"
                                    x-ref="nama"
                                    class="input @error('nama') border-red-500 @enderror"
                                    required
                                    autocomplete="name"
                                >
                                @error('nama')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="block text-body-sm font-medium text-charcoal mb-2">Email <span class="text-red-500">*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    x-model="form.email"
                                    class="input @error('email') border-red-500 @enderror"
                                    required
                                    autocomplete="email"
                                >
                                @error('email')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div>
                                <label for="password" class="block text-body-sm font-medium text-charcoal mb-2">
                                    Kata Sandi <span x-show="!editing" class="text-red-500">*</span>
                                    <span x-show="editing" class="text-pewter text-body-sm font-normal">(kosongkan jika tidak diubah)</span>
                                </label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    x-model="form.password"
                                    class="input @error('password') border-red-500 @enderror"
                                    :required="!editing"
                                    autocomplete="new-password"
                                >
                                @error('password')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password Confirmation --}}
                            <div x-show="form.password">
                                <label for="password_confirmation" class="block text-body-sm font-medium text-charcoal mb-2">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    x-model="form.password_confirmation"
                                    class="input @error('password_confirmation') border-red-500 @enderror"
                                    autocomplete="new-password"
                                >
                                @error('password_confirmation')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Role --}}
                            <div>
                                <label for="role" class="block text-body-sm font-medium text-charcoal mb-2">Peran <span class="text-red-500">*</span></label>
                                <select
                                    id="role"
                                    name="role"
                                    x-model="form.role"
                                    class="input @error('role') border-red-500 @enderror"
                                    required
                                >
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                                @error('role')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Submit Buttons --}}
                            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-moss">
                                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-full bg-forest-ink px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink" x-text="submitting ? 'Menyimpan…' : (editing ? 'Simpan Perubahan' : 'Tambah Pengguna')"></button>
                                <button type="button" @click="tutup()" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-5 py-2.5 text-sm font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('userCrud', () => ({
        showModal: false,
        editing: false,
        submitting: false,
        storeUrl: '',
        form: { id: '', nama: '', email: '', password: '', role: 'user', url: '', password_confirmation: '' },

        init() {
            this.storeUrl = this.$el.dataset.storeUrl;

            this.$watch('showModal', (val) => {
                if (val) {
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$refs.nama?.focus());
                } else {
                    document.body.style.overflow = '';
                    this.resetForm();
                }
            });

            if (this.$el.dataset.hasErrors === 'true') {
                this.editing = this.$el.dataset.editing === 'true';
                this.form.id = this.$el.dataset.oldId || '';
                this.form.nama = this.$el.dataset.oldNama || '';
                this.form.email = this.$el.dataset.oldEmail || '';
                this.form.role = this.$el.dataset.oldRole || 'user';
                this.form.password = '';
                this.form.password_confirmation = '';
                this.form.url = '';
                this.showModal = true;
            }
        },

        resetForm() {
            this.form = { id: '', nama: '', email: '', password: '', role: 'user', url: '', password_confirmation: '' };
            this.editing = false;
            this.submitting = false;
        },

        bukaTambah() {
            this.resetForm();
            this.showModal = true;
        },

        bukaUbah(u) {
            this.resetForm();
            this.editing = true;
            this.form.id = u.id;
            this.form.nama = u.nama;
            this.form.email = u.email;
            this.form.role = u.role;
            this.form.url = u.url;
            this.showModal = true;
        },

        tutup() {
            this.showModal = false;
        },
    }));
});
</script>
@endsection