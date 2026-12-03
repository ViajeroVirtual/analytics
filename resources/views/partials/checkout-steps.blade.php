@php
    $steps = [1 => ['Carrito', 'fa-cart-shopping'], 2 => ['Envío y pago', 'fa-credit-card'], 3 => ['Confirmación', 'fa-circle-check']];
@endphp

<div class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
    <ol class="mb-10 flex items-center gap-2 sm:gap-4">
        @foreach ($steps as $number => [$label, $icon])
            <li class="flex items-center gap-2 sm:gap-4 {{ $loop->last ? '' : 'flex-1' }}">
                <span @class([
                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-sm border text-sm',
                    'border-tactical-accent bg-tactical-accent text-white' => $number === $currentStep,
                    'border-tactical-accent/60 text-tactical-accent' => $number < $currentStep,
                    'border-zinc-700 text-zinc-600' => $number > $currentStep,
                ])>
                    <i class="fa-solid {{ $number < $currentStep ? 'fa-check' : $icon }}"></i>
                </span>
                <span @class(['hidden text-xs font-bold uppercase tracking-widest sm:inline', 'text-white' => $number <= $currentStep, 'text-zinc-600' => $number > $currentStep])>{{ $label }}</span>
                @unless ($loop->last)
                    <span @class(['h-px flex-1', 'bg-tactical-accent/60' => $number < $currentStep, 'bg-zinc-800' => $number >= $currentStep])></span>
                @endunless
            </li>
        @endforeach
    </ol>
</div>
