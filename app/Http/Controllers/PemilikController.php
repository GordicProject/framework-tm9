<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemilik;
use App\Models\User;

class PemilikController extends Controller
{
    // Menampilkan semua data pemilik
    public function index()
    {
        // Mengambil semua data pemilik
        $pemilik = Pemilik::select('idpemilik', 'nama', 'alamat', 'no_wa')->get();
        
        // Metode alternatif dengan eager loading:
        // $pemilik = Pemilik::with('user')->get();
        
        return view('admin.pemilik.pemilik', compact('pemilik'));
    }
    
    // Menampilkan form tambah pemilik
    public function create()
    {
        // Mengambil semua user untuk dropdown
        $users = User::all();
        
        // Alternatif: Select hanya kolom yang dibutuhkan
        // $users = User::select('id', 'name', 'email')->get();
        
        return view('pemilik.create', compact('users'));
    }
    
    // Menyimpan data pemilik baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|unique:pemilik,email',
            'user_id' => 'nullable|exists:users,id'
        ]);
        
        // Metode create menggunakan mass assignment
        Pemilik::create($request->all());
        
        // Alternatif: Menggunakan metode manual
        // $pemilik = new Pemilik();
        // $pemilik->nama = $request->nama;
        // $pemilik->alamat = $request->alamat;
        // $pemilik->telepon = $request->telepon;
        // $pemilik->email = $request->email;
        // $pemilik->user_id = $request->user_id;
        // $pemilik->save();
        
        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik berhasil ditambahkan');
    }
    
    // Menampilkan detail pemilik
    public function show($id)
    {
        // Mengambil data dengan relasi user
        $pemilik = Pemilik::with('user')->findOrFail($id);
        
        // Alternatif: Menggunakan where dengan relasi
        // $pemilik = Pemilik::where('id', $id)->with('user')->firstOrFail();
        
        return view('pemilik.show', compact('pemilik'));
    }
    
    // Menampilkan form edit pemilik
    public function edit($id)
    {
        $pemilik = Pemilik::findOrFail($id);
        
        // Mengambil semua user untuk dropdown
        $users = User::all();
        
        return view('pemilik.edit', compact('pemilik', 'users'));
    }
    
    // Update data pemilik
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|unique:pemilik,email,' . $id,
            'user_id' => 'nullable|exists:users,id'
        ]);
        
        $pemilik = Pemilik::findOrFail($id);
        
        // Metode update menggunakan mass assignment
        $pemilik->update($request->all());
        
        // Alternatif: Update manual field by field
        // $pemilik->nama = $request->nama;
        // $pemilik->alamat = $request->alamat;
        // $pemilik->telepon = $request->telepon;
        // $pemilik->email = $request->email;
        // $pemilik->user_id = $request->user_id;
        // $pemilik->save();
        
        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik berhasil diupdate');
    }
    
    // Hapus data pemilik
    public function destroy($id)
    {
        $pemilik = Pemilik::findOrFail($id);
        $pemilik->delete();
        
        // Alternatif metode delete:
        // Pemilik::where('id', $id)->delete();
        // Pemilik::destroy($id);
        
        return redirect()->route('pemilik.index')
            ->with('success', 'Pemilik berhasil dihapus');
    }
}
