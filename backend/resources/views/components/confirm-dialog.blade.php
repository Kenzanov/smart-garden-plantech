@props([
    'id' => 'confirm-dialog',
    'title' => 'Konfirmasi',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmLabel' => 'Ya, Lanjutkan',
    'cancelLabel' => 'Batal',
    'confirmVariant' => 'danger',
    'open' => false,
])

<div x-show="open"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-[90] flex items-center justify-center p-4"
     aria-hidden="true"
     role="dialog"
     aria-modal="true"
     aria-labelledby="confirm-title"
>
    <div class="fixed inset-0 bg-black/50" @click="$dispatch('close')" aria-hidden="true"></div>

    <div class="bg-pure-white rounded-[var(--radius-card)] border border-moss w-full max-w-md p-6 shadow-none">
        <h3 id="confirm-title" class="font-serif text-heading-sm tracking-[-0.012em] mb-3 text-charcoal">{{ $title }}</h3>
        <p class="text-body text-charcoal/80 mb-6">{{ $message }}</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-end">
            <button @click="$dispatch('close')"
                    class="btn-secondary flex-1">
                {{ $cancelLabel }}
            </button>
            <button @click="$dispatch('confirm')"
                    class="btn-{{ $confirmVariant }} flex-1">
                {{ $confirmLabel }}
            </button>
        </div>
    </div>
</div>
