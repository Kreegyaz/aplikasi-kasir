<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index', ['user' => User::orderBy('name')->paginate(15)]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request));

        return back()->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = array_filter($this->validasi($request), fn ($nilai) => $nilai !== null);

        // Mencegah admin terakhir mengunci dirinya sendiri.
        if ($user->is($request->user())) {
            unset($data['level']);
        }

        $user->update($data);

        return back()->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun sendiri.');
        }

        return $this->hapus($user, 'Pengguna');
    }

    private function validasi(Request $request): array
    {
        $user = $request->route('user');

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'level' => ['required', Rule::in([User::KASIR, User::ADMIN])],
            'password' => [$user ? 'nullable' : 'required', 'string', Password::defaults()],
        ]);
    }
}
