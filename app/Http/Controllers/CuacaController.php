<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
            'Accept' => 'application/json',
        ])->withOptions([
            'curl' => [
                // Ganti IP di bawah jika nslookup api.bmkg.go.id menghasilkan IPv4 berbeda
                CURLOPT_RESOLVE => ['api.bmkg.go.id:443:172.66.159.70'],
            ],
        ])->withoutVerifying()->timeout(30)->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
            'adm4' => '32.04.12.2005',
        ]);

        $json = $response->json();

        if (!$json) {
            dd([
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        // Data tunggal (lokasi)
        $lokasi = $json['lokasi']['desa'] . ', ' . $json['lokasi']['kecamatan'] . ', ' . $json['lokasi']['kotkab'];

        // Data berupa daftar (prakiraan cuaca per 3 jam untuk hari ini)
        $daftar = $json['data'][0]['cuaca'][0];

        return view('cuaca', compact('lokasi', 'daftar'));
    }
}