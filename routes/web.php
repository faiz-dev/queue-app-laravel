<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('take.queue');
});

Route::get('/ambil-antrian', \App\Livewire\TakeQueue::class)->name('take.queue');
Route::get('/status-antrian/{id}', \App\Livewire\MyQueueStatus::class)->name('queue.status');
Route::get('/display', \App\Livewire\PublicDisplay::class)->name('public.display');
