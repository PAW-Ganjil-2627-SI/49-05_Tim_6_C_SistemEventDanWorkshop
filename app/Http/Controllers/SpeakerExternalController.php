<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class SpeakerExternalController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.github.com/users/octocat');
        $json = $response->json();

        $speaker = [
            'nama'       => $json['name'] ?? $json['login'],
            'keahlian'   => $json['bio'] ?? 'Belum mencantumkan bio/keahlian',
            'institusi'  => $json['company'] ?? 'Independen / Tidak dicantumkan',
            'portofolio' => $json['blog'] ?: ($json['html_url'] ?? '-'),
            'avatar'     => $json['avatar_url'] ?? null,
        ];

        return view('external', compact('speaker'));
    }
}