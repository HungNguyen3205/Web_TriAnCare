@props(['name', 'title', 'maxWidth' => 'max-w-lg'])
{{-- Mở bằng: $dispatch('open-modal', '<name>')  ·  Đóng: $dispatch('close-modal') --}}
<div x-data="{ show: false }" x-cloak x-show="show"
     x-on:open-modal.window="if ($event.detail === '{{ $name }}') { show = true; $nextTick(() => $refs.panel.focus()) }"
     x-on:close-modal.window="show = false" x-on:keydown.escape.window="show = false"
     class="fixed inset-0 z-[70] flex items-end justify-center p-0 sm:items-center sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}-title">
    <div class="absolute inset-0 bg-charcoal/50" @click="show = false" x-show="show" x-transition.opacity></div>
    <div x-ref="panel" tabindex="-1" x-show="show" x-transition
         class="safe-bottom relative max-h-[92dvh] w-full {{ $maxWidth }} overflow-y-auto rounded-t-3xl bg-surface p-6 shadow-2xl outline-none sm:rounded-3xl">
        <div class="mb-4 flex items-start justify-between gap-4">
            <h2 id="modal-{{ $name }}-title" class="text-xl font-semibold">{{ $title }}</h2>
            <button type="button" class="btn btn-ghost btn-icon -mt-2 -mr-2" @click="show = false" aria-label="Đóng"><x-icon name="x" /></button>
        </div>
        {{ $slot }}
    </div>
</div>
