<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        return view('member.index', [
            'member' => Member::where('nama', 'like', '%'.$request->string('cari').'%')
                ->orderBy('nama')->paginate(15)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $member = Member::create($this->validasi($request) + ['kode_member' => Str::uuid()]);
            $member->update(['kode_member' => 'M'.str_pad($member->id_member, 5, '0', STR_PAD_LEFT)]);
        });

        return back()->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validasi($request));

        return back()->with('sukses', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        return $this->hapus($member, 'Member');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
