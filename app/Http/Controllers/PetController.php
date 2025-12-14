<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    // Menampilkan semua data pet
    public function index()
    {
        // Mengambil semua data pet dengan relasi pemilik dan ras hewan
        $pets = Pet::with(['pemilik', 'rasHewan.jenisHewan'])->get();
        
        return view('admin.pet.pet', compact('pets'));
    }
}
