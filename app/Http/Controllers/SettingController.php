<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('setting', ['setting' => Setting::firstOrFail()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'telepon' => ['nullable', 'string', 'max:30'],
        ]);

        // Kolomnya tidak menerima null.
        Setting::firstOrFail()->update(array_map(fn ($nilai) => $nilai ?? '', $data));

        return back()->with('sukses', 'Pengaturan toko berhasil disimpan.');
    }
}
