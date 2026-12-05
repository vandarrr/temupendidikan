<?php

namespace App\Http\Controllers;

use App\Models\Library;
use App\Models\LibraryFavorite;
use Illuminate\Http\RedirectResponse;

class LibraryFavoriteController extends Controller
{

        /**
     * Menampilkan daftar perpustakaan favorit pengguna.
     */
    public function index()
    {
        $libraries = auth()->user()
            ->libraryFavorites()
            ->with('library')
            ->latest()
            ->paginate(12);

        return view('libraries.favorites', compact('libraries'));
    }

    /**
     * Menambahkan perpustakaan ke favorit.
     */
    public function store(Library $library): RedirectResponse
    {
        LibraryFavorite::firstOrCreate([
            'user_id' => auth()->id(),
            'library_id' => $library->id,
        ]);

        return back()->with(
            'success',
            'Perpustakaan berhasil ditambahkan ke favorit.'
        );
    }

    /**
     * Menghapus perpustakaan dari favorit.
     */
    public function destroy(Library $library): RedirectResponse
    {
        LibraryFavorite::where('user_id', auth()->id())
            ->where('library_id', $library->id)
            ->delete();

        return back()->with(
            'success',
            'Perpustakaan berhasil dihapus dari favorit.'
        );
    }
}
