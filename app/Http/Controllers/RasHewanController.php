<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RasHewan;

class RasHewanController extends Controller
{
    // Menampilkan semua data ras hewan
    public function index()
    {
        // Mengambil semua data ras hewan dengan relasi jenis hewan
        $rasHewan = RasHewan::with('jenisHewan')->get();
        
        return view('admin.ras-hewan.rashewan', compact('rasHewan'));
    }
}
