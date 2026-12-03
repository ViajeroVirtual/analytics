@php
    $flashMessages = collect([
        'success' => ['icon' => 'fa-circle-check', 'classes' => 'border-emerald-700/60 text-emerald-300'],
        'error' => ['icon' => 'fa-triangle-exclamation', 'classes' => 'border-red-700/60 text-red-300'],
    ])->filter(fn ($style, $type) => session()->has($type));
@endphp

@if ($flashMessages->isNotEmpty())
    <div class="pointer-events-none fixed inset-x-0 top-24 z-[60] flex flex-col items-center gap-3 px-4">
        @foreach ($flashMessages as $type => $style)
            <div role="status" class="toast-out fade-in pointer-events-auto flex w-full max-w-md items-center gap-3 rounded-sm border bg-zinc-950/95 px-5 py-4 text-sm font-semibold shadow-2xl shadow-black/60 backdrop-blur {{ $style['classes'] }}">
                <i class="fa-solid {{ $style['icon'] }} text-lg"></i>
                <span class="text-zinc-100">{{ session($type) }}</span>
            </div>
        @endforeach
    </div>
@endif
