<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Library;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminLibraryController extends Controller
{
    /**
     * Menampilkan daftar perpustakaan.
     */
    public function index(Request $request): View
    {
        $query = Library::query();

        // Pencarian nama, alamat, dan lokasi.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('village', 'like', "%{$search}%");
            });
        }

        $libraries = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.libraries.index', compact('libraries'));
    }

    /**
     * Menampilkan form tambah perpustakaan.
     */
    public function create(): View
    {
        return view('admin.libraries.create');
    }

    /**
     * Menyimpan perpustakaan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],

            // Informasi lokasi.
            'city' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],

            // Informasi koordinat.
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],

            // Informasi kontak dan operasional.
            'google_maps_url' => ['nullable', 'url', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:255'],

            // Foto dan deskripsi.
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'description' => ['nullable', 'string'],
        ]);

        // Upload foto jika tersedia.
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('libraries', 'public');
        }

        $library = Library::create($validated);

        // Catat aktivitas perpustakaan.
        ActivityLogger::log(
            'library_created',
            "Admin menambahkan perpustakaan {$library->name}.",
            $library,
            [
                'library_id' => $library->id,
                'library_name' => $library->name,
            ]
        );

        return redirect()
            ->route('admin.libraries.index')
            ->with('success', 'Data perpustakaan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail perpustakaan.
     */
    public function show(Library $library): View
    {
        return view('admin.libraries.show', compact('library'));
    }

    /**
     * Menampilkan form edit perpustakaan.
     */
    public function edit(Library $library): View
    {
        return view('admin.libraries.edit', compact('library'));
    }

    /**
     * Memperbarui data perpustakaan.
     */
    public function update(
        Request $request,
        Library $library
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],

            // Informasi lokasi.
            'city' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],

            // Informasi koordinat.
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],

            // Informasi kontak dan operasional.
            'google_maps_url' => ['nullable', 'url', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:255'],

            // Foto dan deskripsi.
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'description' => ['nullable', 'string'],
        ]);

        $oldPhoto = $library->photo;
        $newPhoto = null;

        // Upload foto baru jika admin memilih foto.
        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('libraries', 'public');

            $validated['photo'] = $newPhoto;
        }

        try {
            // Update data perpustakaan.
            $library->update($validated);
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

        // Catat aktivitas perubahan perpustakaan.
        ActivityLogger::log(
            'library_updated',
            "Admin memperbarui data perpustakaan {$library->name}.",
            $library,
            [
                'library_id' => $library->id,
                'library_name' => $library->name,
                'updated_fields' => array_keys($validated),
            ]
        );

        return redirect()
            ->route('admin.libraries.index')
            ->with('success', 'Data perpustakaan berhasil diperbarui.');
    }

    /**
     * Menghapus perpustakaan.
     */
    public function destroy(Library $library): RedirectResponse
    {
        $libraryId = $library->id;
        $libraryName = $library->name;
        $photo = $library->photo;

        // Hapus data perpustakaan.
        $library->delete();

        // Catat aktivitas setelah penghapusan berhasil.
        ActivityLogger::log(
            'library_deleted',
            "Admin menghapus perpustakaan {$libraryName}.",
            $library,
            [
                'library_id' => $libraryId,
                'library_name' => $libraryName,
            ]
        );

        // Hapus foto setelah data berhasil dihapus.
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('admin.libraries.index')
            ->with('success', 'Data perpustakaan berhasil dihapus.');
    }
}
