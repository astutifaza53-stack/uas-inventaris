<?php
$colors = [
    'tersedia' => 'bg-teal-100 text-teal-900',
    'dipinjam' => 'bg-amber-100 text-amber-900',
    'perbaikan' => 'bg-red-100 text-red-900',
];
?>
<span class="inline-block rounded-md px-2 py-0.5 text-xs font-medium <?= $colors[$status] ?>"><?= e(\App\Models\Barang::STATUS[$status]) ?></span>
