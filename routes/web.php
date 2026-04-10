<?php

use App\Livewire\DeviceIndex;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/devices');

Route::get('/devices', DeviceIndex::class);