<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $output = "<h2>Belajar LARAVEL + PHP<h2>";

    $nama = "Bram";
    $output .= "Halo, nama saya $nama" . "\n";

    function hitungUmur($tahun){
        return 2025 - $tahun;
    }

    $output .= "Umur saya adalah " . hitungUmur(2005) . "\n"; 
    return $output;
});
