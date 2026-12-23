<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        return view('supplier.index', [
            'supplier' => Supplier::where('nama', 'like', '%'.$request->string('cari').'%')
                ->orderBy('nama')->paginate(15)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validasi($request));

        return back()->with('sukses', 'Supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validasi($request));

        return back()->with('sukses', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        return $this->hapus($supplier, 'Supplier');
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
