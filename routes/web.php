<?php

use Illuminate\Support\Facades\Route;
use KevinBatdorf\RetroEmulator\Emulator;

Route::get('/', function () {
    return view('welcome');
});

// Route emulator: memilih ROM lalu menampilkan halaman permainan
Route::get('/play', function () {
    // Membuka pemilih file ROM sistem
    $romPath = Emulator::pickRom();
    
    if (!$romPath) {
        return redirect('/')->with('error', 'Tidak ada ROM yang dipilih');
    }
    
    return view('emulator', ['romPath' => $romPath]);
})->name('emulator.play');
