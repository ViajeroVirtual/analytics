@php
    $statusClasses = match ($status) {
        \App\Enums\OrderStatus::Pending => 'border-zinc-600 text-zinc-300',
        \App\Enums\OrderStatus::Processing => 'border-amber-700 bg-amber-950/40 text-amber-300',
        \App\Enums\OrderStatus::Shipped => 'border-sky-700 bg-sky-950/40 text-sky-300',
        \App\Enums\OrderStatus::Delivered => 'border-emerald-700 bg-emerald-950/40 text-emerald-300',
        \App\Enums\OrderStatus::Cancelled => 'border-red-800 bg-red-950/40 text-red-300',
    };
@endphp
<span class="badge border {{ $statusClasses }}"><i class="fa-solid {{ $status->icon() }}"></i> {{ $status->label() }}</span>
