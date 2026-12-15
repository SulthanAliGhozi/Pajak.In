<?php

declare(strict_types=1);

namespace App\Http\Controllers\WajibPajak;

use App\Contracts\RegionProviderInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function __construct(
        private readonly RegionProviderInterface $regions,
    ) {
    }

    public function edit(Request $request): View
    {
        $user = $request->user()->load('profile');
        $profile = $user->profile;

        try {
            $provinces = $this->regions->getProvinces();
        } catch (Throwable) {
            $provinces = [];
        }

        return view('wajib-pajak.profil', compact('user', 'profile', 'provinces'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        try {
            DB::transaction(function () use ($user, $validated): void {
                $user->update(['name' => $validated['name']]);
                $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nik_npwp' => $validated['nik_npwp'],
                        'jenis_entitas' => $validated['jenis_entitas'],
                        'provinsi' => strtoupper(trim($validated['provinsi'])),
                        'kota' => strtoupper(trim($validated['kota'])),
                        'alamat' => $validated['alamat'],
                        'no_telepon' => $validated['no_telepon'],
                    ],
                );
            });

            return redirect()
                ->route('wp.profil.edit')
                ->with('success', 'Profil wajib pajak berhasil diperbarui.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal memperbarui profil: '.$e->getMessage()]);
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun.',
            'password.current_password' => 'Kata sandi yang Anda masukkan tidak sesuai.',
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Akun Anda beserta seluruh data terkait telah berhasil dihapus.');
    }

    public function checkPassword(Request $request): JsonResponse
    {
        $password = (string) $request->input('password', '');

        if ($password === '') {
            return response()->json([
                'valid' => false,
                'message' => 'Masukkan kata sandi Anda terlebih dahulu.',
            ], 422);
        }

        if (!Hash::check($password, (string) $request->user()->password)) {
            return response()->json([
                'valid' => false,
                'message' => 'Kata sandi yang Anda masukkan tidak sesuai.',
            ], 422);
        }

        return response()->json(['valid' => true]);
    }
}
