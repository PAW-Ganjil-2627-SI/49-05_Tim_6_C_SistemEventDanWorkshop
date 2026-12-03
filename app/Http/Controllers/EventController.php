<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderByDesc('id')->get();

        return view('event.index', compact('events'));
    }

    public function create()
    {
        return view('event.tambah');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_event' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'silabus' => 'required|string',
            'durasi_sesi' => 'required|integer|min:1',
        ]);

        Event::create($validated);

        return redirect()
            ->route('event.index')
            ->with('success', 'Data event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        return view('event.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'judul_event' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'silabus' => 'required|string',
            'durasi_sesi' => 'required|integer|min:1',
        ]);

        $event->update($validated);

        return redirect()
            ->route('event.index')
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('event.index')
            ->with('success', 'Data event berhasil dihapus.');
    }
}
