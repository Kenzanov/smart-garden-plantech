@props([
    'id' => 'confirm-dialog',
    'title' => 'Konfirmasi',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmLabel' => 'Ya, Lanjutkan',
    'cancelLabel' => 'Batal',
    'confirmVariant' => 'primary',
])

<div x-data="confirmDialog"
     x-init="init()"
     x-cloak
     x-show="isOpen"
     x-transition:enter="transition ease-out duration-150"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.escape.window="tutup()"
     id="{{ $id }}"
     data-title="{{ $title }}"
     data-message="{{ $message }}"
     data-confirm-label="{{ $confirmLabel }}"
     data-cancel-label="{{ $cancelLabel }}"
     data-confirm-variant="{{ $confirmVariant }}"
     class="fixed inset-0 z-[100] flex items-center justify-center p-4"
     aria-hidden="true"
     role="dialog"
     aria-modal="true"
     aria-labelledby="confirm-title"
>
    <div class="fixed inset-0 bg-black/50" @click.self="tutup()" aria-hidden="true"></div>

    <div x-ref="panel"
         class="bg-pure-white rounded-[var(--radius-card)] w-full max-w-md p-6 md:p-7 shadow-none z-[101]"
         @keydown.escape="tutup()"
         @click.outside="tutup()"
         :class="{ 'overflow-hidden': isOpen }"
         x-init="
             if (isOpen) {
                 document.body.style.overflow = 'hidden';
                 $watch('isOpen', v => { document.body.style.overflow = v ? 'hidden' : ''; });
                 $nextTick(() => { $refs.cancelBtn?.focus(); });
             }
         "
         x-cleanup="document.body.style.overflow = '';"
    >
        <h3 id="confirm-title" class="font-serif text-2xl tracking-[-0.012em] mb-3 text-charcoal" x-text="title"></h3>
        <p class="text-sm leading-relaxed text-charcoal mb-6" x-text="message"></p>
        <div class="flex flex-col sm:flex-row gap-3 justify-end mt-6">
            <button x-ref="cancelBtn"
                    @click="cancel()"
                    class="btn-secondary h-11 rounded-full px-5 text-sm font-medium whitespace-nowrap flex-1 sm:flex-none"
                    type="button">
                {{ $cancelLabel }}
            </button>
            <button @click="confirm()"
                    :class="confirmVariant === 'danger' ? 'btn-danger' : 'btn-primary'"
                    class="h-11 rounded-full px-5 text-sm font-medium whitespace-nowrap flex-1 sm:flex-none"
                    type="button"
                    x-text="confirmLabel">
            </button>
        </div>
    </div>
</div>