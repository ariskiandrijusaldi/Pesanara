<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Jumlah meja
    |--------------------------------------------------------------------------
    |
    | Jumlah meja fisik yang memiliki QR Code self-order. Nilai ini dipakai
    | untuk memvalidasi parameter ?meja= di sisi server maupun klien.
    |
    */
    'table_count' => (int) env('CAFE_TABLE_COUNT', 19),
];
