@props(['status'])

<span {{ $attributes->class([
    'px-2 py-0.5 text-xs font-semibold',
    'bg-stone-200 text-stone-800' => $status === 'pendiente',
    'bg-amber-100 text-amber-800' => $status === 'pagada',
    'bg-sky-100 text-sky-800' => $status === 'enviada',
    'bg-green-100 text-green-800' => $status === 'entregada',
    'bg-red-100 text-red-800' => $status === 'rechazada',
]) }}>
    {{ ucfirst($status) }}
</span>
