<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class StoryController extends Controller
{

    public function index(Request $request)
    {
        if (!session()->has('token')) {
            return redirect('/')->withErrors(['message' => 'Silakan login terlebih dahulu.']);
        }

        $page = $request->query('page', 1);
        $size = $request->query('size', 5);
        $location = $request->query('location', 0);

        $response = Http::withToken(session('token'))
            ->withHeaders([
                'Accept' => 'application/json',
                'User-Agent' => 'PostmanRuntime/7.32.0',
            ])
            ->get('https://story-api.dicoding.dev/v1/stories', [
                'page' => $page,
                'size' => $size,
                'location' => $location
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $stories = $data['listStory'] ?? [];

            return view('stories.index', compact('stories'));
        }

        return redirect('/')->withErrors([
            'message' => 'Gagal mengambil data stories: ' . $response->json('message'),
        ]);
    }

    // 📌 Form untuk tambah story
    public function create()
    {
        return view('stories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'photo' => 'required|image',
            'lat' => 'nullable|numeric',
            'lon' => 'nullable|numeric',
        ]);

        $photo = $request->file('photo');

        $http = Http::withToken(session('token'))
            ->attach('description', $request->description)
            ->attach('photo', fopen($photo->getRealPath(), 'r'), $photo->getClientOriginalName());

        if ($request->filled('lat')) {
            $http = $http->attach('lat', $request->lat);
        }

        if ($request->filled('lon')) {
            $http = $http->attach('lon', $request->lon);
        }

        $response = $http
            ->withHeaders([
                'Accept' => 'application/json',
                'User-Agent' => 'LaravelClient/1.0',
            ])
            ->post('https://story-api.dicoding.dev/v1/stories');

        if ($response->successful()) {
            return redirect('/stories')->with('success', 'Story berhasil ditambahkan');
        }

        return back()->withErrors([
            'message' => 'Gagal mengunggah story: ' . $response->json('message'),
        ]);
    }
}
