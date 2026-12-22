<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('buat:admin', function () {
    $data = [
        'name' => $this->ask('Nama'),
        'email' => strtolower((string) $this->ask('Email')),
        'password' => $this->secret('Password (minimal 8 karakter)'),
    ];
    $validator = Validator::make($data, [
        'name' => ['required', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'min:8'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $pesan) {
            $this->error($pesan);
        }

        return 1;
    }

    User::create($data + ['level' => User::ADMIN]);
    $this->info('Akun admin berhasil dibuat.');
})->purpose('Membuat akun admin baru');
