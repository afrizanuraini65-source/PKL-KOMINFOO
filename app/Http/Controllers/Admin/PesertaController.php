<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\User;
use App\Role;
use App\StatusPresensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PesertaController extends Controller
{
    public function index(): View
    {
        $awalBulan = now()->startOfMonth()->toDateString();

        $peserta = User::peserta()
            ->with('bidang')
            ->withCount([
                'logbooks',
                'presences as hadir_bulan_ini_count' => fn ($q) => $q
                    ->where('tanggal', '>=', $awalBulan)
                    ->whereIn('status', StatusPresensi::hadir()),
            ])
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('admin.peserta.index', ['peserta' => $peserta]);
    }

    public function create(): View
    {
        return view('admin.peserta.create', [
            'user' => new User(['is_active' => true]),
            'bidang' => Bidang::default(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = new User($data);
        $user->role = Role::Peserta;
        $user->bidang_id = Bidang::default()->id;
        $user->save();

        return redirect()->route('admin.peserta.index')
            ->with('success', "Akun peserta {$user->name} berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        $this->pastikanPeserta($user);

        return view('admin.peserta.edit', [
            'user' => $user,
            'bidang' => $user->bidangPenempatan(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->pastikanPeserta($user);

        $data = $this->validated($request, $user);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.peserta.index')
            ->with('success', "Data peserta {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->pastikanPeserta($user);

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.peserta.index')
            ->with('success', "Akun peserta {$nama} beserta data presensinya berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'asal_instansi' => ['nullable', 'string', 'max:255'],
            'nomor_induk' => ['nullable', 'string', 'max:50'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
            'is_active' => ['boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    /**
     * Admin hanya mengelola akun peserta melalui menu ini, bukan akun admin lain.
     */
    private function pastikanPeserta(User $user): void
    {
        abort_unless($user->isPeserta(), 404);
    }
}
