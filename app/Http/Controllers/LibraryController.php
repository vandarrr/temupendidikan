<?php

namespace App\Http\Controllers;

use App\Models\Library;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
{
    /**
     * Daftar perpustakaan untuk pengguna.
     */
    public function index(Request $request): View
    {
        $query = Library::query();

        // Pencarian nama atau alamat.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter kota/kabupaten.
        if ($request->filled('city')) {
            $query->where('city', $request->input('city'));
        }

        // Filter kecamatan.
        if ($request->filled('district')) {
            $query->where('district', $request->input('district'));
        }

        // Filter kelurahan/desa.
        if ($request->filled('village')) {
            $query->where('village', $request->input('village'));
        }

        // Pilihan pengurutan.
        $sort = $request->input('sort') === 'nearest'
            ? 'nearest'
            : 'latest';

        // Koordinat GPS pengguna.
        $userLatitude = $request->input('user_latitude');
        $userLongitude = $request->input('user_longitude');

        $hasUserLocation =
            is_numeric($userLatitude) &&
            is_numeric($userLongitude) &&
            (float) $userLatitude >= -90 &&
            (float) $userLatitude <= 90 &&
            (float) $userLongitude >= -180 &&
            (float) $userLongitude <= 180;

        $locationMissing = false;

        if ($sort === 'nearest' && $hasUserLocation) {
            $userLatitude = (float) $userLatitude;
            $userLongitude = (float) $userLongitude;

            /*
             * Rumus Haversine.
             * Menghitung jarak antara koordinat pengguna
             * dan koordinat setiap perpustakaan dalam kilometer.
             */
            $distanceFormula = '
                (
                    6371 * 2 * ASIN(
                        SQRT(
                            POWER(
                                SIN(RADIANS(libraries.latitude - ?) / 2),
                                2
                            ) +
                            COS(RADIANS(?)) *
                            COS(RADIANS(libraries.latitude)) *
                            POWER(
                                SIN(RADIANS(libraries.longitude - ?) / 2),
                                2
                            )
                        )
                    )
                ) AS distance_km
            ';

            $query->whereNotNull('libraries.latitude')
                ->whereNotNull('libraries.longitude')
                ->select('libraries.*')
                ->selectRaw($distanceFormula, [
                    $userLatitude,
                    $userLatitude,
                    $userLongitude,
                ])
                ->orderBy('distance_km', 'asc');
        } else {
            // Pengurutan standar berdasarkan data terbaru.
            $query->latest();

            // Jika GPS belum tersedia, batalkan mode terdekat.
            if ($sort === 'nearest') {
                $locationMissing = true;
                $sort = 'latest';
            }
        }

        // Data perpustakaan dengan pagination.
        $libraries = $query
            ->paginate(3)
            ->withQueryString();

        // Daftar kota/kabupaten.
        $cities = Library::query()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        // Data lokasi untuk dropdown bertingkat.
        $locations = Library::query()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->get([
                'city',
                'district',
                'village',
            ]);

        return view('libraries.index', compact(
            'libraries',
            'cities',
            'locations',
            'sort',
            'userLatitude',
            'userLongitude',
            'hasUserLocation',
            'locationMissing'
        ));
    }

    /**
     * Detail perpustakaan.
     */
    public function show(Library $library): View
    {
        $isFavorite = auth()->check()
            && auth()->user()
                ->libraryFavorites()
                ->where('library_id', $library->id)
                ->exists();

        return view(
            'libraries.show',
            compact('library', 'isFavorite')
        );
    }
}