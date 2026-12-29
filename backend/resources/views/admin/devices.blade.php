@extends('layouts.app')

@section('title', 'Kelola Perangkat — Plantech Admin')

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
            x-data="deviceCrud"
            x-init="init()"
            data-store-url="{{ route('admin.devices.store') }}"
            data-regenerate-url="{{ route('admin.devices.regenerate-api-key', ['idDevice' => '__ID__']) }}"
            data-has-errors="{{ $errors->any() ? 'true' : 'false' }}"
            data-editing="{{ old('id_device') ? 'true' : 'false' }}"
            data-old-id="{{ old('id_device') ?? '' }}"
            data-old-nama-perangkat="{{ e(old('nama_perangkat') ?? '') }}"
            data-old-lokasi="{{ e(old('lokasi') ?? '') }}"
            data-old-id-user="{{ old('id_user') ?? '' }}"
        >
            {{-- Header with navigation tabs --}}
            <header class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Kelola Perangkat</h1>
                        <p class="text-body text-pewter">Tambah, ubah, dan hapus perangkat IoT</p>
                    </div>
                    <button
                        @click="bukaTambah()"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-full bg-forest-ink px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Tambah Perangkat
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
                    <a href="{{ route('admin.users') }}" class="nav-pill-item" role="tab" aria-selected="false">
                        <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                        </svg>
                        Pengguna
                    </a>
                    <a href="{{ route('admin.devices') }}" class="nav-pill-item active" role="tab" aria-selected="true" aria-current="page">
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
                            <div class="flex items-center gap-2">
                                <code class="text-body font-mono bg-yellow-100 px-3 py-2 rounded flex-1 break-all" id="api-key-display">{{ session('api_key') }}</code>
                                <button
                                    type="button"
                                    onclick="navigator.clipboard.writeText('{{ session('api_key') }}').then(() => { this.textContent = 'Tersalin!'; setTimeout(() => this.textContent = 'Salin', 2000); })"
                                    class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-3 py-1.5 text-xs font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink"
                                    aria-label="Salin API Key"
                                >
                                    Salin
                                </button>
                            </div>
                            <p class="text-body-sm mt-2">Simpan key ini sekarang. Key lama sudah tidak berlaku. Key ini <strong>tidak bisa ditampilkan kembali</strong>.</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Devices Table --}}
            <x-card variant="default" class="rp-xcard">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-full" role="table">
                        <thead>
                            <tr class="border-b border-moss text-left text-xs font-medium uppercase tracking-wide text-[#374151]">
                                <th class="px-4 py-3">Nama Perangkat</th>
                                <th class="px-4 py-3">Lokasi</th>
                                <th class="px-4 py-3">Pemilik</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="whitespace-nowrap px-4 py-3">Terakhir Aktif</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-moss">
                            @forelse ($devices as $device)
                                <tr class="hover:bg-bone/50 transition-colors">
                                    <td class="px-4 py-4 align-middle">
                                        <div>
                                            <p class="text-body font-medium">{{ $device->nama_perangkat }}</p>
                                            <p class="text-caption text-pewter font-mono">ID: {{ $device->id_device }}</p>
                                        </div>
                                    </td>
                                    <td class="max-w-[180px] px-4 py-4 align-middle text-body">
                                        @empty($device->lokasi)
                                            <span class="text-pewter italic">—</span>
                                        @else
                                            <span class="block truncate" title="{{ $device->lokasi }}">{{ $device->lokasi }}</span>
                                        @endempty
                                    </td>
                                    <td class="px-4 py-4 align-middle">
                                        <div>
                                            <p class="text-body">{{ $device->user->nama ?? '—' }}</p>
                                            <p class="text-caption text-pewter">{{ $device->user->email ?? '—' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 align-middle">
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium {{ $device->status_online ? 'bg-[#DCFCE7] text-[#166534]' : 'bg-[#E5E7EB] text-[#374151]' }}">
                                            <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $device->status_online ? 'bg-[#166534]' : 'bg-[#6B7280]' }}"></span>
                                            {{ $device->status_online ? 'Online' : 'Offline' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 align-middle text-body-sm text-pewter">
                                        @if($device->last_seen)
                                            {{ $device->last_seen->format('d/m/Y H:i:s') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 align-middle text-right">
                                        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                            <button
                                                @click="bukaUbah({{ Js::from(['id' => $device->id_device, 'nama_perangkat' => $device->nama_perangkat, 'lokasi' => $device->lokasi ?? '', 'id_user' => $device->id_user, 'url' => route('admin.devices.update', ['idDevice' => $device->id_device])]) }})"
                                                class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-3 py-1.5 text-xs font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink"
                                                aria-label="Ubah {{ $device->nama_perangkat }}"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                                Ubah
                                            </button>
                                            <form
                                                action="{{ route('admin.devices.regenerate-api-key', $device->id_device) }}"
                                                method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Buat ulang API Key untuk \"{{ addslashes($device->nama_perangkat) }}\"? Key lama akan berhenti berlaku dan tidak bisa dilihat lagi.')"
                                            >
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full border border-[#B45309]/40 bg-[#FEF3C7] px-3 py-1.5 text-xs font-medium text-[#B45309] transition-colors hover:bg-[#FDE68A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B45309]" aria-label="Buat ulang API Key {{ $device->nama_perangkat }}">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path d="M23 4v6"></path>
                                                        <path d="M1 20v-6"></path>
                                                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                                    </svg>
                                                    Buat ulang API Key
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.devices.destroy', $device->id_device) }}" method="POST" class="inline" onsubmit="return confirm('Hapus perangkat \"{{ addslashes($device->nama_perangkat) }}\"? Tindakan ini tidak bisa dibatalkan dan akan menghapus semua data terkait.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-full border border-[#B91C1C] bg-transparent px-3 py-1.5 text-xs font-medium text-[#B91C1C] transition-colors hover:bg-[#B91C1C] hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B91C1C]" aria-label="Hapus {{ $device->nama_perangkat }}">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-pewter">Belum ada perangkat</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                {{ $devices->links() }}
            </x-card>

            {{-- Device Modal --}}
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
                aria-labelledby="device-modal-title"
            >
                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-black/50" @click="tutup()" aria-hidden="true"></div>

                {{-- Modal Content --}}
                <div class="fixed inset-0 flex items-center justify-center p-4">
                    <div class="bg-pure-white rounded-[var(--radius-card)] w-full max-w-md max-h-[90vh] overflow-y-auto shadow-xl">
                        <div class="p-6 border-b border-moss flex items-center justify-between">
                            <h2 id="device-modal-title" class="font-serif text-heading-sm tracking-[-0.012em]" x-text="editing ? 'Ubah Perangkat' : 'Tambah Perangkat'"></h2>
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
                            x-ref="deviceForm"
                            method="POST"
                            action="{{ route('admin.devices.store') }}"
                            :action="editing ? form.url : storeUrl"
                            @submit="submitting = true"
                            class="p-6 space-y-4"
                            novalidate
                        >
                            @csrf
                            <template x-if="editing">
                                <input type="hidden" name="_method" value="PUT">
                            </template>

                            {{-- Nama Perangkat --}}
                            <div>
                                <label for="nama_perangkat" class="block text-body-sm font-medium text-charcoal mb-2">Nama Perangkat <span class="text-red-500">*</span></label>
                                <input
                                    type="text"
                                    id="nama_perangkat"
                                    name="nama_perangkat"
                                    x-model="form.nama_perangkat"
                                    x-ref="nama_perangkat"
                                    class="input @error('nama_perangkat') border-red-500 @enderror"
                                    required
                                    autocomplete="off"
                                >
                                @error('nama_perangkat')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Lokasi --}}
                            <div>
                                <label for="lokasi" class="block text-body-sm font-medium text-charcoal mb-2">Lokasi</label>
                                <input
                                    type="text"
                                    id="lokasi"
                                    name="lokasi"
                                    x-model="form.lokasi"
                                    class="input"
                                    autocomplete="off"
                                    placeholder="Contoh: Taman Depan, Ruang Tamu, Balkon"
                                >
                            </div>

                            {{-- Pemilik --}}
                            <div>
                                <label for="id_user" class="block text-body-sm font-medium text-charcoal mb-2">Pemilik <span class="text-red-500">*</span></label>
                                <select
                                    id="id_user"
                                    name="id_user"
                                    x-model="form.id_user"
                                    class="input"
                                    required
                                >
                                    <option value="">-- Pilih Pemilik --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id_user }}">{{ $user->nama }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                @error('id_user')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- API Key (only for new devices) --}}
                            <div x-show="!editing" class="p-4 bg-bone border border-moss rounded-[var(--radius-card)]">
                                <label class="block text-body-sm font-medium text-charcoal mb-2">API Key</label>
                                <p class="text-body-sm text-pewter mb-2">Biarkan kosong untuk generate otomatis, atau isi manual (min 16 karakter).</p>
                                <input
                                    type="text"
                                    id="api_key"
                                    name="api_key"
                                    x-model="form.api_key"
                                    class="input font-mono"
                                    placeholder="dev_xxxxxxxxxxxxxxxx"
                                    autocomplete="off"
                                >
                                @error('api_key')
                                    <p class="text-caption text-red-600 mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Submit Buttons --}}
                            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-moss">
                                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-full bg-forest-ink px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink" x-text="submitting ? 'Menyimpan…' : (editing ? 'Simpan Perubahan' : 'Tambah Perangkat')"></button>
                                <button type="button" @click="tutup()" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-5 py-2.5 text-sm font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink">Batal</button>
                            </div>
                        </form>

                        <template x-if="editing">
                            <div class="p-4 border-t border-moss">
                                <button
                                    type="button"
                                    @click="bukaRegenerate(form.id)"
                                    class="inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-full border border-[#B45309]/40 bg-[#FEF3C7] px-5 py-2.5 text-sm font-medium text-[#B45309] transition-colors hover:bg-[#FDE68A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B45309]"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M23 4v6"></path>
                                        <path d="M1 20v-6"></path>
                                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                    </svg>
                                    Buat Ulang API Key
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Regenerate API Key Modal --}}
            <div
                class="fixed inset-0 z-[80]"
                x-show="showRegenerateModal"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                role="dialog"
                aria-modal="true"
                aria-labelledby="regenerate-modal-title"
            >
                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-black/50" @click="tutupRegenerate()" aria-hidden="true"></div>

                {{-- Modal Content --}}
                <div class="fixed inset-0 flex items-center justify-center p-4">
                    <div class="bg-pure-white rounded-[var(--radius-card)] w-full max-w-md max-h-[90vh] overflow-y-auto shadow-xl">
                        <div class="p-6 border-b border-moss flex items-center justify-between">
                            <h2 id="regenerate-modal-title" class="font-serif text-heading-sm tracking-[-0.012em]">Buat Ulang API Key</h2>
                            <button
                                @click="tutupRegenerate()"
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
                            x-ref="regenerateForm"
                            method="POST"
                            :action="regenerateUrl"
                            @submit="regenerating = true"
                            class="p-6 space-y-4"
                        >
                            @csrf

                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-[var(--radius-card)]">
                                <div class="flex items-start gap-3">
                                    <svg class="w-6 h-6 mt-0.5 flex-shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M12 16v-4M12 8h.01"></path>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-amber-800">Peringatan: Key Lama Akan Berhenti Berlaku</p>
                                        <p class="text-body-sm text-amber-700 mt-1">Membuat ulang API Key akan menonaktifkan key yang sedang digunakan. Perangkat yang menggunakan key lama tidak akan bisa mengirim data hingga dikonfigurasi ulang dengan key baru.</p>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="device_id" x-model="regenerateDeviceId">

                            {{-- Submit Buttons --}}
                            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-moss">
                                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-full border border-[#B45309]/40 bg-[#FEF3C7] px-5 py-2.5 text-sm font-medium text-[#B45309] transition-colors hover:bg-[#FDE68A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B45309]" x-text="regenerating ? 'Membuat Ulang…' : 'Buat Ulang API Key'"></button>
                                <button type="button" @click="tutupRegenerate()" class="inline-flex flex-1 items-center justify-center gap-2 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-5 py-2.5 text-sm font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink">Batal</button>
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
    Alpine.data('deviceCrud', () => ({
        showModal: false,
        editing: false,
        submitting: false,
        showRegenerateModal: false,
        regenerating: false,
        storeUrl: '',
        regenerateUrl: '',
        form: { id: '', nama_perangkat: '', lokasi: '', id_user: '', api_key: '', url: '' },
        regenerateDeviceId: '',

        init() {
            this.storeUrl = this.$el.dataset.storeUrl;
            this.regenerateUrl = this.$el.dataset.regenerateUrl || '';

            this.$watch('showModal', (val) => {
                if (val) {
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$refs.nama_perangkat?.focus());
                } else {
                    document.body.style.overflow = '';
                    this.resetForm();
                }
            });

            this.$watch('showRegenerateModal', (val) => {
                if (val) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                    this.resetRegenerateForm();
                }
            });

            if (this.$el.dataset.hasErrors === 'true') {
                this.editing = this.$el.dataset.editing === 'true';
                this.form.id = this.$el.dataset.oldId || '';
                this.form.nama_perangkat = this.$el.dataset.oldNamaPerangkat || '';
                this.form.lokasi = this.$el.dataset.oldLokasi || '';
                this.form.id_user = this.$el.dataset.oldIdUser || '';
                this.form.api_key = '';
                this.form.url = '';
                this.showModal = true;
            }
        },

        resetForm() {
            this.form = { id: '', nama_perangkat: '', lokasi: '', id_user: '', api_key: '', url: '' };
            this.editing = false;
            this.submitting = false;
        },

        resetRegenerateForm() {
            this.regenerateDeviceId = '';
            this.regenerating = false;
        },

        bukaTambah() {
            this.resetForm();
            this.showModal = true;
        },

        bukaUbah(u) {
            this.resetForm();
            this.editing = true;
            this.form.id = u.id;
            this.form.nama_perangkat = u.nama_perangkat;
            this.form.lokasi = u.lokasi;
            this.form.id_user = String(u.id_user);
            this.form.api_key = '';
            this.form.url = u.url;
            this.showModal = true;
        },

        bukaRegenerate(deviceId) {
            this.tutup();
            this.regenerateDeviceId = deviceId;
            this.showRegenerateModal = true;
        },

        tutup() {
            this.showModal = false;
        },

        tutupRegenerate() {
            this.showRegenerateModal = false;
        },
    }));
});
</script>
@endsection