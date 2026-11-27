@props([
    'type' => 'info',
    'message' => '',
    'duration' => 5000,
    'id' => null,
])

@php
    $id = $id ?? 'toast-' . uniqid();
    $icons = [
        'success' => '<path d="M20 6L9 17l-5-5" stroke-width="2"/>',
        'error' => '<path d="M18 6L6 18M6 6l12 12" stroke-width="2"/>',
        'warning' => '<path d="M12 9v3.01M9 21h6a1 1 0 001-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 001 1z" stroke-width="2"/>',
        'info' => '<path d="M13 16h-1v-4h-1M12 20a8 8 0 100-16 8 8 0 000 16z" stroke-width="2"/>',
    ];
    $colors = [
        'success' => 'text-green-600 border-green-200 bg-green-50',
        'error' => 'text-red-600 border-red-200 bg-red-50',
        'warning' => 'text-amber-600 border-amber-200 bg-amber-50',
        'info' => 'text-forest-ink border-moss bg-sage-card',
    ];
    $iconColor = $colors[$type] ?? $colors['info'];
    $bgColor = $colors[$type] ?? $colors['info'];
@endphp

<div id="{{ $id }}"
     x-data="{ show: true, timer: null }"
     x-init="startTimer()"
     x-show="show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-4"
     class="fixed top-6 right-6 z-[100] w-full max-w-md p-4 animate-in slide-in-from-top-4"
     @attributes(['class' => $bgColor . ' border rounded-[var(--radius-card)] p-4 shadow-none flex items-start gap-3 role="alert" aria-live="polite"])
>
    <div class="flex-shrink-0 w-6 h-6 flex items-center justify-center {{ str_replace($bgColor, '', '') }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            {!! $icons[$type] ?? $icons['info'] !!}
        </svg>
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-body-sm font-medium text-charcoal leading-snug">{{ $message }}</p>
    </div>
    <button @click="show = false"
            class="flex-shrink-0 w-8 h-8 rounded-lg hover:bg-ash-gray text-pewter transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink"
            aria-label="Tutup notifikasi">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('toastStore', () => ({
        toasts: [],
        add(type, message, duration = 5000) {
            const id = 'toast-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7);
            this.toasts.push({ id, type, message, duration });
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, duration + 600);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }));
});
</script>
