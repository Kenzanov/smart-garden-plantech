@extends('layouts.app')

@section('title', 'Kelola — Plantech Admin')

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
            <header class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="font-serif text-heading leading-[1.15] tracking-[-0.012em] mb-2">Kelola</h1>
                    <p class="text-body text-pewter">Panel administrasi sistem</p>
                </div>
                <span class="inline-flex items-center gap-1 self-start px-3 py-1 bg-forest-ink/10 text-forest-ink text-body-sm rounded-[var(--radius-pill)] font-medium sm:mt-3">
                    <span class="w-2 h-2 rounded-full bg-forest-ink"></span>
                    Admin
                </span>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-3">
                <x-card variant="sky" class="rp-xcard card flex h-full flex-col">
                    <h3 class="font-serif text-2xl tracking-[-0.012em]">Pengguna</h3>
                    <p class="mt-2 mb-5 text-sm leading-relaxed text-charcoal/80">Kelola akun pengguna sistem</p>
                    <a href="{{ route('admin.users') }}" class="btn-primary group mt-auto inline-flex items-center gap-2 self-start rounded-full px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2">Buka Manajemen
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </x-card>

                <x-card variant="peach" class="rp-xcard card flex h-full flex-col">
                    <h3 class="font-serif text-2xl tracking-[-0.012em]">Perangkat</h3>
                    <p class="mt-2 mb-5 text-sm leading-relaxed text-charcoal/80">Kelola perangkat IoT terdaftar</p>
                    <a href="{{ route('admin.devices') }}" class="btn-primary group mt-auto inline-flex items-center gap-2 self-start rounded-full px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2">Buka Manajemen
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </x-card>

                <x-card variant="sage" class="rp-xcard card flex h-full flex-col">
                    <h3 class="font-serif text-2xl tracking-[-0.012em]">Log Aktivitas</h3>
                    <p class="mt-2 mb-5 text-sm leading-relaxed text-charcoal/80">Lihat riwayat aktivitas sistem</p>
                    <a href="{{ route('admin.activity-logs') }}" class="btn-primary group mt-auto inline-flex items-center gap-2 self-start rounded-full px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2">Buka Log
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </x-card>
            </div>

            <div class="mt-8">
                <x-card variant="default" class="rp-xcard">
                    <h3 class="font-serif text-subheading tracking-[-0.012em] mb-5">Ringkasan Sistem</h3>
                    <div class="grid grid-cols-2 gap-4 text-center lg:grid-cols-4">
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['users'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Total Pengguna</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['devices'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Total Perangkat</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['online_devices'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Perangkat Online</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['readings_today'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Pembacaan Hari Ini</p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>
    </section>
@endsection