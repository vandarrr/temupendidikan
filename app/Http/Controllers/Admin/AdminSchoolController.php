<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\City;
use App\Models\District;
use App\Models\Village;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminSchoolController extends Controller
{
    /**
     * Menampilkan daftar sekolah dan filter.
     */
    public function index(Request $request): View
    {
        $query = School::with([
            'city',
            'district',
            'village',
        ]);

        // Pencarian nama dan alamat sekolah.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter jenjang.
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Filter status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kota.
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        // Filter kecamatan.
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        // Filter kelurahan.
        if ($request->filled('village_id')) {
            $query->where('village_id', $request->village_id);
        }

        $schools = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik keseluruhan.
        $totalSchools = School::count();
        $totalPublicSchools = School::where('status', 'NEGERI')->count();
        $totalPrivateSchools = School::where('status', 'SWASTA')->count();

        // Data pilihan filter.
        $cities = City::orderBy('name')->get();
        $districts = District::orderBy('name')->get();
        $villages = Village::orderBy('name')->get();

        return view('admin.schools.index', compact(
            'schools',
            'cities',
            'districts',
            'villages',
            'totalSchools',
            'totalPublicSchools',
            'totalPrivateSchools'
        ));
    }

    /**
     * Menampilkan form tambah sekolah.
     */
    public function create(): View
    {
        $cities = City::orderBy('name')->get();

        return view('admin.schools.create', compact('cities'));
    }

    /**
     * Menyimpan sekolah baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:TK,SD,SMP,SMA,SMK,UNIVERSITAS'],
            'status' => ['required', 'in:NEGERI,SWASTA'],
            'city_id' => ['required', 'exists:cities,id'],

            'district_id' => [
                'required',
                Rule::exists('districts', 'id')
                    ->where(fn ($query) => $query->where('city_id', $request->city_id)),
            ],

            'village_id' => [
                'required',
                Rule::exists('villages', 'id')
                    ->where(fn ($query) => $query->where('district_id', $request->district_id)),
            ],

            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'address' => ['nullable', 'string'],
            'google_maps' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'accreditation' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        // Upload foto.
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('schools', 'public');
        }

        // Simpan sekolah.
        $school = School::create($validated);

        // Catat aktivitas.
        ActivityLogger::log(
            'school_created',
            "Admin menambahkan sekolah {$school->name}.",
            $school,
            [
                'school_id' => $school->id,
                'school_name' => $school->name,
            ]
        );

        return redirect()
            ->route('admin.schools.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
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

        return view('admin.schools.show', compact('school'));
    }

    /**
     * Menampilkan form edit sekolah.
     */
    public function edit(School $school): View
    {
        $school->load([
            'city',
            'district',
            'village',
        ]);

        $cities = City::orderBy('name')->get();

        $districts = District::where('city_id', $school->city_id)
            ->orderBy('name')
            ->get();

        $villages = Village::where('district_id', $school->district_id)
            ->orderBy('name')
            ->get();

        return view('admin.schools.edit', compact(
            'school',
            'cities',
            'districts',
            'villages'
        ));
    }

    /**
     * Memperbarui data sekolah.
     */
    public function update(Request $request, School $school): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:TK,SD,SMP,SMA,SMK,UNIVERSITAS'],
            'status' => ['required', 'in:NEGERI,SWASTA'],
            'city_id' => ['required', 'exists:cities,id'],

            'district_id' => [
                'required',
                Rule::exists('districts', 'id')
                    ->where(fn ($query) => $query->where('city_id', $request->city_id)),
            ],

            'village_id' => [
                'required',
                Rule::exists('villages', 'id')
                    ->where(fn ($query) => $query->where('district_id', $request->district_id)),
            ],

            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'address' => ['nullable', 'string'],
            'google_maps' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'accreditation' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $oldPhoto = $school->photo;
        $newPhoto = null;

        // Upload foto baru jika tersedia.
        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('schools', 'public');

            $validated['photo'] = $newPhoto;
        }

        try {
            // Update database satu kali.
            $school->update($validated);
        } catch (\Throwable $e) {
            // Hapus foto baru jika update gagal.
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        // Hapus foto lama setelah update berhasil.
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        // Catat aktivitas.
        ActivityLogger::log(
            'school_updated',
            "Admin memperbarui data sekolah {$school->name}.",
            $school,
            [
                'school_id' => $school->id,
                'school_name' => $school->name,
                'updated_fields' => array_keys($validated),
            ]
        );

        return redirect()
            ->route('admin.schools.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    /**
     * Menghapus sekolah.
     */
    public function destroy(School $school): RedirectResponse
    {
        $schoolId = $school->id;
        $schoolName = $school->name;
        $photo = $school->photo;

        // Hapus data sekolah.
        $school->delete();

        // Catat aktivitas setelah penghapusan berhasil.
        ActivityLogger::log(
            'school_deleted',
            "Admin menghapus sekolah {$schoolName}.",
            $school,
            [
                'school_id' => $schoolId,
                'school_name' => $schoolName,
            ]
        );

        // Hapus foto setelah data berhasil dihapus.
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.schools.index')
            ->with('success', 'Data sekolah berhasil dihapus.');
    }
}
