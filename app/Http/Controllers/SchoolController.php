<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\City;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolController extends Controller
{
    /**
     * Daftar seluruh sekolah dengan filter pencarian dan lokasi.
     */
    public function index(Request $request): View
    {
        return $this->schoolListing($request);
    }

    /**
     * Daftar sekolah berdasarkan jenjang pendidikan.
     */
    public function byLevel(Request $request, string $level): View
    {
        $level = strtoupper(trim($level));

        $allowedLevels = [
            'TK',
            'SD',
            'SMP',
            'SMA',
            'SMK',
            'UNIVERSITAS',
        ];

        abort_unless(in_array($level, $allowedLevels, true), 404);

        $levelNames = [
            'TK' => 'TK / Sederajat',
            'SD' => 'SD / Sederajat',
            'SMP' => 'SMP / Sederajat',
            'SMA' => 'SMA / Sederajat',
            'SMK' => 'SMK',
            'UNIVERSITAS' => 'Universitas',
        ];

        return $this->schoolListing(
            $request,
            $level,
            $levelNames[$level]
        );
    }

    /**
     * Menampilkan detail sekolah.
     */
    public function show(School $school): View
    {
        $school->load([
            'city',
            'district',
            'village',
        ]);

        $isFavorite = false;

        if (auth()->check()) {
            $isFavorite = auth()->user()
                ->favorites()
                ->where('school_id', $school->id)
                ->exists();
        }

        return view(
            'pendidikan.school-detail',
            compact('school', 'isFavorite')
        );
    }

    /**
     * Menampilkan daftar sekolah dengan:
     * - Pencarian nama sekolah dan alamat.
     * - Filter kota.
     * - Filter kecamatan.
     * - Filter kelurahan.
     * - Filter jenjang pendidikan.
     * - Pengurutan terbaru.
     * - Pengurutan berdasarkan jarak GPS pengguna.
     */
    private function schoolListing(
        Request $request,
        ?string $level = null,
        ?string $levelName = null
    ): View {

        $query = School::with([
            'city',
            'district',
            'village',
        ]);

        /*
        |--------------------------------------------------------------------------
        | FILTER JENJANG PENDIDIKAN
        |--------------------------------------------------------------------------
        */

        if ($level !== null) {
            $query->where('level', $level);
        }

        /*
        |--------------------------------------------------------------------------
        | PENCARIAN NAMA SEKOLAH ATAU ALAMAT
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER KOTA
        |--------------------------------------------------------------------------
        */

        if ($request->filled('city_id')) {
            $query->where(
                'city_id',
                $request->input('city_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER KECAMATAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('district_id')) {
            $query->where(
                'district_id',
                $request->input('district_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER KELURAHAN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('village_id')) {
            $query->where(
                'village_id',
                $request->input('village_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PENGATURAN SORTING
        |--------------------------------------------------------------------------
        */

        $sort = $request->input('sort') === 'nearest'
            ? 'nearest'
            : 'latest';

        /*
        |--------------------------------------------------------------------------
        | KOORDINAT GPS PENGGUNA
        |--------------------------------------------------------------------------
        */

        $userLatitude = $request->input('user_latitude');
        $userLongitude = $request->input('user_longitude');

        $hasUserLocation = false;

        if (
            is_numeric($userLatitude) &&
            is_numeric($userLongitude)
        ) {
            $userLatitude = (float) $userLatitude;
            $userLongitude = (float) $userLongitude;

            $hasUserLocation =
                $userLatitude >= -90 &&
                $userLatitude <= 90 &&
                $userLongitude >= -180 &&
                $userLongitude <= 180;
        }

        $locationMissing = false;

        /*
        |--------------------------------------------------------------------------
        | PENGURUTAN BERDASARKAN JARAK
        |--------------------------------------------------------------------------
        */

        if ($sort === 'nearest' && $hasUserLocation) {

            /*
             * Rumus Haversine.
             *
             * Menghitung jarak antara koordinat pengguna
             * dan koordinat sekolah dalam kilometer.
             *
             * Radius bumi menggunakan 6371 kilometer.
             */

            $distanceFormula = '
                (
                    6371 * 2 * ASIN(
                        SQRT(
                            LEAST(
                                1,
                                GREATEST(
                                    0,
                                    POWER(
                                        SIN(
                                            RADIANS(latitude - ?) / 2
                                        ),
                                        2
                                    )
                                    +
                                    COS(RADIANS(?))
                                    *
                                    COS(RADIANS(latitude))
                                    *
                                    POWER(
                                        SIN(
                                            RADIANS(longitude - ?) / 2
                                        ),
                                        2
                                    )
                                )
                            )
                        )
                    )
                ) AS distance_km
            ';

            $query
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')

                // Memastikan koordinat sekolah valid.
                ->whereBetween('latitude', [-90, 90])
                ->whereBetween('longitude', [-180, 180])

                ->select('schools.*')

                ->selectRaw($distanceFormula, [
                    $userLatitude,
                    $userLatitude,
                    $userLongitude,
                ])

                ->orderBy('distance_km', 'asc');

        } else {

            /*
             * Jika tidak memilih Terdekat,
             * tampilkan sekolah terbaru.
             */

            $query->latest();

            /*
             * Jika pengguna memilih Terdekat tetapi GPS
             * tidak tersedia, kembalikan ke pengurutan terbaru.
             */

            if ($sort === 'nearest') {
                $locationMissing = true;
                $sort = 'latest';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA SEKOLAH
        |--------------------------------------------------------------------------
        */

        $schools = $query->paginate(3)->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | DATA KOTA
        |--------------------------------------------------------------------------
        */

        $cities = City::orderBy('name')->get();

        /*
        |--------------------------------------------------------------------------
        | DATA KECAMATAN
        |--------------------------------------------------------------------------
        */

        $districts = $request->filled('city_id')
            ? District::where(
                'city_id',
                $request->input('city_id')
            )
                ->orderBy('name')
                ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | DATA KELURAHAN
        |--------------------------------------------------------------------------
        */

        $villages = $request->filled('district_id')
            ? Village::where(
                'district_id',
                $request->input('district_id')
            )
                ->orderBy('name')
                ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE BLADE
        |--------------------------------------------------------------------------
        */

        return view('pendidikan.schools', compact(
            'schools',
            'level',
            'levelName',
            'cities',
            'districts',
            'villages',
            'sort',
            'userLatitude',
            'userLongitude',
            'hasUserLocation',
            'locationMissing'
        ));
    }
}
