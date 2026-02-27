<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::orderBy('nama', 'asc')->get();
        $rata = Siswa::avg('nilai');

        return view('siswa.index', compact('siswa', 'rata'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:50',
            'umur' => 'required|numeric|min:1',
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        Siswa::create($request->only('nama','umur','nilai'));

        return redirect('/siswa')->with('success','Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = Siswa::findOrFail($id);
        return view('siswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:50',
            'umur' => 'required|numeric|min:1',
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        $data = Siswa::findOrFail($id);
        $data->update($request->only('nama','umur','nilai'));

        return redirect('/siswa')->with('success','Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        Siswa::destroy($id);
        return redirect('/siswa')->with('success','Data berhasil dihapus!');
    }
}