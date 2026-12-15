@props(['status'])

@php
    $statuses = [
        'available' => [
            'label' => 'Disponível',
            'style' => 'bg-green-100 text-green-700',
        ],

        'rented' => [
            'label' => 'Alugado',
            'style' => 'bg-orange-100 text-orange-700',
        ],

        'maintenance' => [
            'label' => 'Manutenção',
            'style' => 'bg-red-100 text-red-700',
        ],

        'active' => [
            'label' => 'Em andamento',
            'style' => 'bg-blue-100 text-blue-700',
        ],

        'completed' => [
            'label' => 'Finalizado',
            'style' => 'bg-green-100 text-green-700',
        ],

        'cancelled' => [
            'label' => 'Cancelado',
            'style' => 'bg-red-100 text-red-700',
        ],
    ];

    $item = $statuses[$status] ?? [
        'label' => $status,
        'style' => 'bg-gray-100 text-gray-700',
    ];
@endphp

<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $item['style'] }}">
    {{ $item['label'] }}
</span>
