@extends('layouts.app')

@section('title', 'Log Aktivitas — Plantech Admin')

@section('content')
<section class="section-bone">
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
            <nav class="nav-pill mb-6" aria-label="Navigasi tab kelola" role="tablist">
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
            <form method="GET" action="{{ route('admin.activity-logs') }}" class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                <div class="flex items-center gap-2">
                    <label for="from_date" class="text-body-sm text-charcoal font-medium whitespace-nowrap">Dari:</label>
                    <input 
                        type="date" 
                        id="from_date" 
                        name="from_date" 
                        value="{{ request('from_date') }}" 
                        class="input w-auto"
                    >
                </div>
                <div class="flex items-center gap-2">
                    <label for="to_date" class="text-body-sm text-charcoal font-medium whitespace-nowrap">Sampai:</label>
                    <input 
                        type="date" 
                        id="to_date" 
                        name="to_date" 
                        value="{{ request('to_date') }}" 
                        class="input w-auto"
                    >
                </div>
                <div class="flex items-center gap-2">
                    <label for="aksi_filter" class="text-body-sm text-charcoal font-medium whitespace-nowrap">Aksi:</label>
                    <select id="aksi_filter" name="aksi" class="input w-auto">
                        <option value="">Semua Aksi</option>
                        <option value="LOGIN" {{ request('aksi') === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                        <option value="LOGIN_GAGAL" {{ request('aksi') === 'LOGIN_GAGAL' ? 'selected' : '' }}>LOGIN_GAGAL</option>
                        <option value="UBAH_AMBANG" {{ request('aksi') === 'UBAH_AMBANG' ? 'selected' : '' }}>UBAH_AMBANG</option>
                        <option value="COMMAND_WATER" {{ request('aksi') === 'COMMAND_WATER' ? 'selected' : '' }}>COMMAND_WATER</option>
                        <option value="COMMAND_STOP" {{ request('aksi') === 'COMMAND_STOP' ? 'selected' : '' }}>COMMAND_STOP</option>
                        <option value="KELOLA_DATA" {{ request('aksi') === 'KELOLA_DATA' ? 'selected' : '' }}>KELOLA_DATA</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary whitespace-nowrap">Terapkan</button>
                <a href="{{ route('admin.activity-logs') }}" class="btn-secondary whitespace-nowrap">Reset</a>
            </form>
        </x-card>

        {{-- Logs Table --}}
        <x-card variant="default">
            <div class="overflow-x-auto">
                <table class="w-full min-w-full" role="table">
                    <thead>
                        <tr class="text-left text-body-sm text-pewter border-b border-moss">
                            <th class="pb-3 font-medium">Waktu</th>
                            <th class="pb-3 font-medium">Pengguna</th>
                            <th class="pb-3 font-medium">Aksi</th>
                            <th class="pb-3 font-medium">Detail</th>
                            <th class="pb-3 font-medium">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-moss">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-bone/50 transition-colors">
                                <td class="py-4 text-body-sm whitespace-nowrap">{{ $log->waktu->format('d M Y H:i:s') }}</td>
                                <td class="py-4">
                                    @if($log->user)
                                        <p class="text-body">{{ $log->user->nama }}</p>
                                        <p class="text-caption text-pewter">{{ $log->user->email }}</p>
                                    @else
                                        <span class="text-body-sm text-pewter italic">Sistem</span>
                                    @endif
                                </td>
                                <td class="py-4">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-[var(--radius-pill)] text-caption font-medium"
                                        @switch($log->aksi)
                                            @case('LOGIN')
                                                class="bg-sage-card text-forest-ink"
                                                @break
                                            @case('LOGIN_GAGAL')
                                                class="bg-red-100 text-red-700"
                                                @break
                                            @case('UBAH_AMBANG')
                                                class="bg-sky-card text-forest-ink"
                                                @break
                                            @case('COMMAND_WATER')
                                            @case('COMMAND_STOP')
                                                class="bg-peach-card text-charcoal"
                                                @break
                                            @case('KELOLA_DATA')
                                                class="bg-vivid-lime text-charcoal"
                                                @break
                                            @default
                                                class="bg-ash-gray text-pewter"
                                        @endswitch
                                    >
                                        {{ $log->aksi }}
                                    </span>
                                </td>
                                <td class="py-4 text-body-sm max-w-xs truncate" title="{{ $log->detail }}">
                                    @if($log->detail)
                                        <code class="font-mono">{{ $log->detail }}</code>
                                    @else
                                        <span class="text-pewter italic">—</span>
                                    @endif
                                </td>
                                <td class="py-4 text-body-sm text-pewter font-mono">{{ $log->ip_address ?? '—' }}</td>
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