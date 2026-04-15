<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

    Route::get('/', function () {
        $user = User::first(); // ambil user pertama
        return view('welcome', compact('user'));

        $user = \App\Models\User::with([
            'about',
            'skills',
            'experiences' => fn ($q) => $q->latest(),
            'projects' => fn ($q) => $q->latest(),
            'contacts' => fn ($q) => $q->where('is_public', true),
        ])->first();

    return view('welcome', compact('user'));
});
