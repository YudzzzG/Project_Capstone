@props(['status'])

@php
    $config = [
        'menunggu' => ['label' => 'Menunggu', 'class' => 'pending'],
        'diterima' => ['label' => 'Diterima', 'class' => 'accepted'],
        'diproses' => ['label' => 'Diproses', 'class' => 'inProgress'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'return'],
        'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'canceled'],
        'selesai' => ['label' => 'Selesai', 'class' => 'finished'],
    ][$status] ?? ['label' => ucwords(str_replace('_', ' ', $status)), 'class' => 'pending'];
@endphp

<span class="status {{ $config['class'] }}">{{ $config['label'] }}</span>
