<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request): View
    {
        // Statistik seluruh pengguna
        $totalUsers = User::count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalRegularUsers = User::where('role', 'user')->count();

        // Daftar pengguna dengan pencarian dan filter
        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalAdmins',
            'totalRegularUsers'
        ));
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(User $user): View
    {
        $user->load([
            'favorites.school.city',
            'favorites.school.district',
            'favorites.school.village',
        ]);

        $totalFavorites = $user->favorites->count();

        return view('admin.users.show', compact(
            'user',
            'totalFavorites'
        ));
    }

    /**
     * Menampilkan halaman edit pengguna.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        ActivityLogger::log(
            'user_updated',
            "Admin memperbarui data pengguna {$user->name} ({$user->email}).",
            $user,
            [
                'updated_fields' => array_keys($validated),
            ]
        );

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Mengubah role pengguna.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        // Tidak boleh mengubah role akun sendiri.
        if ($user->id === $request->user()->id) {
            return back()->with(
                'error',
                'Kamu tidak dapat mengubah role akun sendiri.'
            );
        }

        // Mencegah admin terakhir diturunkan rolenya.
        if (
            $user->role === 'admin' &&
            $validated['role'] === 'user'
        ) {
            $adminCount = User::where('role', 'admin')->count();

            if ($adminCount <= 1) {
                return back()->with(
                    'error',
                    'Admin terakhir tidak dapat diturunkan rolenya.'
                );
            }
        }

        $user->role = $validated['role'];
        $user->save();

        ActivityLogger::log(
            'user_role_updated',
            "Admin mengubah role {$user->name} menjadi {$user->role}.",
            $user,
            [
                'new_role' => $user->role,
            ]
        );

        return back()->with(
            'success',
            'Role pengguna berhasil diperbarui.'
        );
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Tidak boleh menghapus akun sendiri.
        if ($user->id === $request->user()->id) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghapus akun sendiri.'
            );
        }

        // Mencegah admin terakhir dihapus.
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();

            if ($adminCount <= 1) {
                return back()->with(
                    'error',
                    'Admin terakhir tidak dapat dihapus.'
                );
            }
        }

        // Catat aktivitas sebelum pengguna dihapus.
        ActivityLogger::log(
            'user_deleted',
            "Admin menghapus pengguna {$user->name} ({$user->email}).",
            $user,
            [
                'deleted_user_id' => $user->id,
                'deleted_user_name' => $user->name,
                'deleted_user_email' => $user->email,
            ]
        );

        // Hapus pengguna satu kali.
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
