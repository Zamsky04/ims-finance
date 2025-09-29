<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\CalculatorForm::class)->name('home');
Route::get('/contracts/{kontrak_no}', \App\Livewire\ScheduleTable::class)->name('contracts.show');
Route::get('/reports', \App\Livewire\Reports::class)->name('reports');
