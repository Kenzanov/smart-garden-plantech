@extends('layouts.app')

@section('title', 'Log Aktivitas — Plantech Admin')

@section('content')
<section class="section-bone pt-12">
    <div class="container-main">
        {{-- Header with navigation tabs --}}
        <header class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Log Aktivitas</h1>
                    <p class="text-body text-pewter">Riwayat aktivitas sistem (read-only)</p>
                </div>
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
                <a href="{{ route('admin.devices') }}" class="nav-pill-item" role="tab" aria-selected="false">
                    <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    Perangkat
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="nav-pill-item active" role="tab" aria-selected="true" aria-current="page">
                    <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 3v18h18"></path>
                        <path d="m19 9-5 5-4-4-3 3"></path>
                    </svg>
                    Log Aktivitas
                </a>
            </nav>
        </header>

        {{-- Filter Form --}}
        <x-card variant="default" class="mb-6">
            <form method="GET" action="{{ route('admin.activity-logs') }}" class="flex flex-wrap items-end gap-4">
                <div class="flex w-full items-center gap-2 sm:w-auto">
                    <label for="from_date" class="text-body-sm text-charcoal font-medium whitespace-nowrap">Dari:</label>
                    <input
                        type="date"
                        id="from_date"
                        name="from_date"
                        value="{{ request('from_date') }}"
                        class="input h-10 w-full sm:w-auto"
                    >
                </div>
                <div class="flex w-full items-center gap-2 sm:w-auto">
                    <label for="to_date" class="text-body-sm text-charcoal font-medium whitespace-nowrap">Sampai:</label>
                    <input
                        type="date"
                        id="to_date"
                        name="to_date"
                        value="{{ request('to_date') }}"
                        class="input h-10 w-full sm:w-auto"
                    >
                </div>
                <div class="flex w-full items-center gap-2 sm:w-auto">
                    <label for="aksi_filter" class="text-body-sm text-charcoal font-medium whitespace-nowrap">Aksi:</label>
                    <select id="aksi_filter" name="aksi" class="input h-10 w-full sm:w-auto">
                        <option value="">Semua Aksi</option>
                        <option value="LOGIN" {{ request('aksi') === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                        <option value="LOGIN_GAGAL" {{ request('aksi') === 'LOGIN_GAGAL' ? 'selected' : '' }}>LOGIN_GAGAL</option>
                        <option value="UBAH_AMBANG" {{ request('aksi') === 'UBAH_AMBANG' ? 'selected' : '' }}>UBAH_AMBANG</option>
                        <option value="COMMAND_WATER" {{ request('aksi') === 'COMMAND_WATER' ? 'selected' : '' }}>COMMAND_WATER</option>
                        <option value="COMMAND_STOP" {{ request('aksi') === 'COMMAND_STOP' ? 'selected' : '' }}>COMMAND_STOP</option>
                        <option value="KELOLA_DATA" {{ request('aksi') === 'KELOLA_DATA' ? 'selected' : '' }}>KELOLA_DATA</option>
                    </select>
                </div>
                <button type="submit" class="inline-flex h-10 w-full items-center justify-center gap-2 whitespace-nowrap rounded-full bg-forest-ink px-5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink sm:w-auto">Terapkan</button>
                <a href="{{ route('admin.activity-logs') }}" class="inline-flex h-10 w-full items-center justify-center gap-2 whitespace-nowrap rounded-full border border-forest-ink bg-transparent px-5 text-sm font-medium text-forest-ink transition-colors hover:bg-forest-ink hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink sm:w-auto">Reset</a>
            </form>
        </x-card>

        {{-- Logs Table --}}
        <x-card variant="default">
            <div class="overflow-x-auto">
                <table class="w-full min-w-full" role="table">
                    <thead>
                        <tr class="border-b border-moss text-left text-xs font-medium uppercase tracking-wide text-[#374151]">
                            <th class="whitespace-nowrap px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Aksi</th>
                            <th class="px-4 py-3">Detail</th>
                            <th class="px-4 py-3">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-moss">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-bone/50 transition-colors">
                                <td class="whitespace-nowrap px-4 py-4 align-middle text-body-sm">{{ $log->waktu->format('d M Y H:i:s') }}</td>
                                <td class="px-4 py-4 align-middle">
                                    @if($log->user)
                                        <p class="text-body">{{ $log->user->nama }}</p>
                                        <p class="text-caption text-pewter">{{ $log->user->email }}</p>
                                    @else
                                        <span class="text-body-sm text-pewter italic">Sistem</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 align-middle">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium tracking-wide {{ $log->aksi === 'LOGIN_GAGAL' ? 'bg-red-100 text-red-700' : ($log->aksi === 'UBAH_AMBANG' ? 'bg-[#FEF3C7] text-[#B45309]' : 'bg-[#E5E7EB] text-[#374151]') }}">
                                        {{ $log->aksi }}
                                    </span>
                                </td>
                                <td class="max-w-[280px] px-4 py-4 align-middle">
                                    @if($log->detail)
                                        @php
                                            $formatNilai = function ($v) {
                                                return is_bool($v) ? ($v ? 'true' : 'false') : (is_scalar($v) ? (string) $v : json_encode($v));
                                            };
                                            $detailTampil = $log->detail;
                                            $terurai = json_decode($log->detail, true);
                                            if (is_array($terurai)) {
                                                $bagian = [];
                                                foreach ($terurai as $kunci => $nilai) {
                                                    if (is_array($nilai) && array_key_exists('old', $nilai) && array_key_exists('new', $nilai)) {
                                                        $bagian[] = $kunci . ': ' . $formatNilai($nilai['old']) . ' → ' . $formatNilai($nilai['new']);
                                                    } elseif (is_array($nilai)) {
                                                        $sub = [];
                                                        foreach ($nilai as $subKunci => $subNilai) {
                                                            if (is_array($subNilai) && array_key_exists('old', $subNilai) && array_key_exists('new', $subNilai)) {
                                                                $sub[] = $subKunci . ': ' . $formatNilai($subNilai['old']) . ' → ' . $formatNilai($subNilai['new']);
                                                            } else {
                                                                $sub[] = $subKunci . ': ' . $formatNilai($subNilai);
                                                            }
                                                        }
                                                        $bagian[] = $kunci . ' (' . implode(', ', $sub) . ')';
                                                    } else {
                                                        $bagian[] = $kunci . ': ' . $formatNilai($nilai);
                                                    }
                                                }
                                                $detailTampil = implode(', ', $bagian);
                                            }
                                        @endphp
                                        <code class="block truncate font-mono text-xs" title="{{ $log->detail }}">{{ $detailTampil }}</code>
                                    @else
                                        <span class="text-pewter italic">—</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 align-middle text-left font-mono text-xs text-pewter">{{ $log->ip_address ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-pewter">Tidak ada log aktivitas untuk filter yang dipilih</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            {{ $logs->appends(request()->query())->links() }}
        </x-card>
    </div>
</section>
@endsection