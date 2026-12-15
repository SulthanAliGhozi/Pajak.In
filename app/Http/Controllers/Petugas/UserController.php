<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        $users = User::query()
            ->withCount('kendaraan')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['wajib_pajak', 'petugas'], true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('petugas.kelola-pengguna.index', compact('users', 'search', 'role'));
    }

    public function show(User $user): View
    {
        $user->load(['kendaraan' => fn ($q) => $q->latest()]);

        return view('petugas.kelola-pengguna.show', compact('user'));
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri melalui panel petugas.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()
            ->route('petugas.kelola-pengguna.index')
            ->with('success', "Akun pengguna \"{$nama}\" berhasil dihapus dari sistem.");
    }
}