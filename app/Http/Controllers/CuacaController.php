<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
            'adm4' => '32.04.12.2005',
        ]);

        $json = $response->json();

        // Data tunggal (lokasi)
        $lokasi = $json['lokasi']['desa'] . ', ' . $json['lokasi']['kecamatan'] . ', ' . $json['lokasi']['kotkab'];

        // Data berupa daftar (prakiraan cuaca per 3 jam untuk hari ini)
        $daftar = $json['data'][0]['cuaca'][0];

        return view('cuaca', compact('lokasi', 'daftar'));
    }
}