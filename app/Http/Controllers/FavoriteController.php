<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\School;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * DAFTAR FAVORIT USER
     */
    public function index()
    {
        $favorites = Auth::user()
            ->favorites()
            ->with([
                'school.city',
                'school.district',
                'school.village',
            ])
            ->latest()
            ->get();

        return view(
            'favorites.index',
            compact('favorites')
        );
    }

    /**
     * TAMBAH SEKOLAH KE FAVORIT
     */
    public function store(
        Request $request,
        School $school
    ) {
        $user = Auth::user();

        $favorite = Favorite::where('user_id', $user->id)
            ->where('school_id', $school->id)
            ->first();

        if (!$favorite) {
            $favorite = Favorite::create([
                'user_id' => $user->id,
                'school_id' => $school->id,
            ]);

            ActivityLogger::log(
                'favorite_added',
                "{$user->name} menambahkan sekolah {$school->name} ke favorit.",
                $school,
                [
                    'school_id' => $school->id,
                    'school_name' => $school->name,
                ]
            );
        }

        return back();
    }

    /**
     * HAPUS SEKOLAH DARI FAVORIT
     */
    public function destroy(
        Request $request,
        School $school
    ) {
        $user = Auth::user();

        $favorite = Favorite::where('user_id', $user->id)
            ->where('school_id', $school->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            ActivityLogger::log(
                'favorite_removed',
                "{$user->name} menghapus sekolah {$school->name} dari favorit.",
                $school,
                [
                    'school_id' => $school->id,
                    'school_name' => $school->name,
                ]
            );
        }

        return back();
    }
}
