<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    public function index()
    {
//        return view('admin.index', ['games' => Game::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
//        $this->authorize('create', Review::class);
//        $genres = Genre::all();
        return view('admin.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'genre' => ['required', 'string', 'max:255', 'unique:genres,name'],
        ]);

        $genre = new Genre();
        $genre->name = $validated['genre'];
        $genre->save();

        return redirect()->route('admin.index');
    }

    public function destroy(Genre $genre)
    {
        $genre->delete();
        return redirect()->route('admin.index');
    }

}
