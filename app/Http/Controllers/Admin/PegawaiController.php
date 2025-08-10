<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::with('user')->latest()->paginate(10);
        return view('admin.pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        $users = User::where('role', '!=', 'admin')
                     ->whereDoesntHave('pegawai')
                     ->get();
        return view('admin.pegawai.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:pegawai,user_id',
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('admin.pegawai.index')->with('success', 'Data Pegawai berhasil ditambahkan.');
    }

    public function edit(Pegawai $pegawai)
    {
        $users = User::where('role', '!=', 'admin')
                     ->whereDoesntHave('pegawai')
                     ->orWhere('id', $pegawai->user_id)
                     ->get();
        return view('admin.pegawai.edit', compact('pegawai', 'users'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:pegawai,user_id,' . $pegawai->id,
            'nama_pegawai' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
        ]);

        $pegawai->update($request->all());

        return redirect()->route('admin.pegawai.index')->with('success', 'Data Pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('admin.pegawai.index')->with('success', 'Data Pegawai berhasil dihapus.');
    }
}
