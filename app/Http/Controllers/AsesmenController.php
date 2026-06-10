<?php

namespace App\Http\Controllers;

use App\Models\RawDataset;
use Illuminate\Http\Request;

class AsesmenController extends Controller
{
    public function index()
    {
        // Mengambil 10 data pertama dari tabel raw_dataset agar tidak terlalu berat
        $datasets = RawDataset::take(10)->get();

        // Mengirim data ke halaman view bernama 'asesmen.index'
        return view('asesmen.index', compact('datasets'));
    }
}