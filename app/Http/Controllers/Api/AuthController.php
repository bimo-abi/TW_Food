<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\DokumenMitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:tm_pengguna,email',
            'nomor_telepon' => 'required|string|max:20',
            'kata_sandi' => 'required|string|min:8|confirmed',

            'jenis_pelanggan' => 'required|in:umum,toko,horeca',

            'profil_bisnis' => 'required_if:jenis_pelanggan,toko,horeca|array',

            'profil_bisnis.nama_bisnis' =>
            'required_if:jenis_pelanggan,toko,horeca|string|max:150',

            'profil_bisnis.nama_pic' =>
            'required_if:jenis_pelanggan,toko,horeca|string|max:100',

            'profil_bisnis.nomor_telepon_bisnis' =>
            'required_if:jenis_pelanggan,toko,horeca|string|max:20',

            'profil_bisnis.alamat_bisnis' =>
            'required_if:jenis_pelanggan,toko,horeca|string',

            'profil_bisnis.kota' => 'required_if:jenis_pelanggan,toko,horeca|string|max:100',
            'profil_bisnis.provinsi' => 'required_if:jenis_pelanggan,toko,horeca|string|max:100',
            'profil_bisnis.kode_pos' => 'required_if:jenis_pelanggan,toko,horeca|string|max:10',
            'profil_bisnis.kode_provinsi' => 'required_if:jenis_pelanggan,toko,horeca|string|regex:/^\d{2}$/',
            'profil_bisnis.kode_kabupaten_kota' => 'required_if:jenis_pelanggan,toko,horeca|string|regex:/^\d{2}\.\d{2}$/',
            'profil_bisnis.kode_kecamatan' => 'required_if:jenis_pelanggan,toko,horeca|string|regex:/^\d{2}\.\d{2}\.\d{2}$/',
            'profil_bisnis.kode_desa_kelurahan' => 'required_if:jenis_pelanggan,toko,horeca|string|regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/',
            'profil_bisnis.kabupaten_kota' => 'required_if:jenis_pelanggan,toko,horeca|string|max:100',
            'profil_bisnis.kecamatan' => 'required_if:jenis_pelanggan,toko,horeca|string|max:100',
            'profil_bisnis.desa_kelurahan' => 'required_if:jenis_pelanggan,toko,horeca|string|max:100',
            'profil_bisnis.latitude' => 'required_if:jenis_pelanggan,toko,horeca|numeric|between:-90,90',
            'profil_bisnis.longitude' => 'required_if:jenis_pelanggan,toko,horeca|numeric|between:-180,180',

            'profil_bisnis.nib' =>
            'nullable|string|max:100',

            'profil_bisnis.npwp' =>
            'nullable|string|max:100',

            // Dokumen wajib untuk pelanggan Toko/Horeca.
            'dokumen_ktp' => 'required_if:jenis_pelanggan,toko,horeca|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'dokumen_pendukung' => 'required_if:jenis_pelanggan,toko,horeca|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'dokumen_nib' => 'required_with:profil_bisnis.nib|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'dokumen_npwp' => 'required_with:profil_bisnis.npwp|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data registrasi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (in_array($request->jenis_pelanggan, ['toko', 'horeca'], true)) {
            $business = $request->input('profil_bisnis', []);
            $province = (string) ($business['kode_provinsi'] ?? '');
            $regency = (string) ($business['kode_kabupaten_kota'] ?? '');
            $district = (string) ($business['kode_kecamatan'] ?? '');
            $village = (string) ($business['kode_desa_kelurahan'] ?? '');
            if (!str_starts_with($regency, $province . '.') || !str_starts_with($district, $regency . '.') || !str_starts_with($village, $district . '.')) {
                return response()->json([
                    'message' => 'Hierarki kode wilayah alamat usaha tidak valid.',
                    'errors' => ['profil_bisnis.kode_desa_kelurahan' => ['Pilih wilayah administratif secara berurutan sampai desa/kelurahan.']],
                ], 422);
            }
        }

        $storedDocumentPaths = [];

        try {
            $pengguna = DB::transaction(function () use ($request, &$storedDocumentPaths) {

            $pengguna = Pengguna::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'nomor_telepon' => $request->nomor_telepon,
                'kata_sandi' => Hash::make($request->kata_sandi),
                'peran' => 'pelanggan',
                'jenis_pelanggan' => $request->jenis_pelanggan,
                'status_aktif' => true,
                'status_verifikasi' => in_array(
                    $request->jenis_pelanggan,
                    ['toko', 'horeca']
                ) ? 'menunggu_verifikasi' : null,
            ]);


            if (
                in_array(
                    $request->jenis_pelanggan,
                    ['toko', 'horeca']
                )
            ) {
                $profilBisnis = $request->profil_bisnis;

                $pengguna->profilBisnis()->create([
                    'jenis_bisnis' => $request->jenis_pelanggan,
                    'nama_bisnis' => $profilBisnis['nama_bisnis'],
                    'nama_pic' => $profilBisnis['nama_pic'],
                    'nomor_telepon_bisnis' =>
                    $profilBisnis['nomor_telepon_bisnis'],
                    'alamat_bisnis' =>
                    $profilBisnis['alamat_bisnis'],
                    'kota' => $profilBisnis['kabupaten_kota'],
                    'provinsi' => $profilBisnis['provinsi'],
                    'kode_pos' => $profilBisnis['kode_pos'],
                    'kode_provinsi' => $profilBisnis['kode_provinsi'],
                    'kode_kabupaten_kota' => $profilBisnis['kode_kabupaten_kota'],
                    'kode_kecamatan' => $profilBisnis['kode_kecamatan'],
                    'kode_desa_kelurahan' => $profilBisnis['kode_desa_kelurahan'],
                    'kabupaten_kota' => $profilBisnis['kabupaten_kota'],
                    'kecamatan' => $profilBisnis['kecamatan'],
                    'desa_kelurahan' => $profilBisnis['desa_kelurahan'],
                    'latitude' => $profilBisnis['latitude'],
                    'longitude' => $profilBisnis['longitude'],
                    'nib' =>
                    $profilBisnis['nib'] ?? null,
                    'npwp' =>
                    $profilBisnis['npwp'] ?? null,
                ]);

                // Alamat usaha otomatis menjadi alamat pelanggan pertama.
                $pengguna->alamat()->create([
                    'label' => 'Usaha',
                    'nama_penerima' => $profilBisnis['nama_pic'],
                    'nomor_telepon' => $profilBisnis['nomor_telepon_bisnis'],
                    'alamat_lengkap' => $profilBisnis['alamat_bisnis'],
                    'kota' => $profilBisnis['kabupaten_kota'],
                    'provinsi' => $profilBisnis['provinsi'],
                    'kode_pos' => $profilBisnis['kode_pos'],
                    'kode_provinsi' => $profilBisnis['kode_provinsi'],
                    'kode_kabupaten_kota' => $profilBisnis['kode_kabupaten_kota'],
                    'kode_kecamatan' => $profilBisnis['kode_kecamatan'],
                    'kode_desa_kelurahan' => $profilBisnis['kode_desa_kelurahan'],
                    'kabupaten_kota' => $profilBisnis['kabupaten_kota'],
                    'kecamatan' => $profilBisnis['kecamatan'],
                    'desa_kelurahan' => $profilBisnis['desa_kelurahan'],
                    'latitude' => $profilBisnis['latitude'],
                    'longitude' => $profilBisnis['longitude'],
                    'alamat_utama' => true,
                ]);

                $documentInputs = [
                    'ktp' => 'dokumen_ktp',
                    'dokumen_pendukung' => 'dokumen_pendukung',
                    'nib' => 'dokumen_nib',
                    'npwp' => 'dokumen_npwp',
                ];

                foreach ($documentInputs as $jenisDokumen => $field) {
                    if (!$request->hasFile($field)) {
                        continue;
                    }

                    $path = $request->file($field)->store(
                        'dokumen-mitra/' . $pengguna->id_pengguna,
                        'local'
                    );

                    if (!$path) {
                        throw new \RuntimeException('Gagal menyimpan dokumen verifikasi.');
                    }

                    $storedDocumentPaths[] = $path;

                    DokumenMitra::create([
                        'id_pengguna' => $pengguna->id_pengguna,
                        'jenis_dokumen' => $jenisDokumen,
                        'nomor_dokumen' => $jenisDokumen === 'nib'
                            ? ($profilBisnis['nib'] ?? null)
                            : ($jenisDokumen === 'npwp' ? ($profilBisnis['npwp'] ?? null) : null),
                        'file_dokumen' => $path,
                        'status_verifikasi' => 'menunggu',
                    ]);
                }
            }

            return $pengguna;
            });
        } catch (\Throwable $exception) {
            foreach ($storedDocumentPaths as $path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return response()->json([
            'message' => 'Registrasi pelanggan berhasil.',
            'data' => [
                'id_pengguna' => $pengguna->id_pengguna,
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'nomor_telepon' => $pengguna->nomor_telepon,
                'peran' => $pengguna->peran,
                'jenis_pelanggan' => $pengguna->jenis_pelanggan,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'kata_sandi' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data login tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $pengguna = Pengguna::where(
            'email',
            $request->email
        )->first();

        if (!$pengguna || !Hash::check(
            $request->kata_sandi,
            $pengguna->kata_sandi
        )) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if (!$pengguna->status_aktif) {
            return response()->json([
                'message' => 'Akun tidak aktif.',
            ], 403);
        }

        $token = $pengguna->createToken(
            'twfood-mobile'
        )->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'id_pengguna' => $pengguna->id_pengguna,
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'nomor_telepon' => $pengguna->nomor_telepon,
                'peran' => $pengguna->peran,
                'jenis_pelanggan' => $pengguna->jenis_pelanggan,
                'token' => $token,
            ],
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ], 200);
    }

    public function me(Request $request)
    {
        $pengguna = $request->user();

        return response()->json([
            'message' => 'Data pengguna berhasil diambil.',
            'data' => [
                'id_pengguna' => $pengguna->id_pengguna,
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'nomor_telepon' => $pengguna->nomor_telepon,
                'peran' => $pengguna->peran,
                'jenis_pelanggan' => $pengguna->jenis_pelanggan,
                'status_aktif' => $pengguna->status_aktif,
                'status_verifikasi' => $pengguna->status_verifikasi,
                'foto_profil' => $this->profilePhotoUrl($pengguna->foto_profil),
            ],
        ], 200);
    }

    /**
     * Memperbarui data profil dasar pengguna yang sedang login.
     */
    public function updateProfile(Request $request)
    {
        $pengguna = $request->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('tm_pengguna', 'email')->ignore(
                    $pengguna->id_pengguna,
                    'id_pengguna'
                ),
            ],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ]);

        $pengguna->update($validated);

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'data' => [
                'id_pengguna' => $pengguna->id_pengguna,
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'nomor_telepon' => $pengguna->nomor_telepon,
                'peran' => $pengguna->peran,
                'jenis_pelanggan' => $pengguna->jenis_pelanggan,
                'status_aktif' => $pengguna->status_aktif,
                'status_verifikasi' => $pengguna->status_verifikasi,
                'foto_profil' => $this->profilePhotoUrl($pengguna->foto_profil),
            ],
        ], 200);
    }

    /** Unggah foto profil milik pengguna yang sedang login. */
    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'foto_profil.required' => 'Pilih foto profil terlebih dahulu.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $pengguna = $request->user();
        $oldPath = $pengguna->foto_profil;
        $newPath = $request->file('foto_profil')->store('profiles', 'public');

        if (!$newPath) {
            return response()->json(['message' => 'Foto profil gagal disimpan.'], 500);
        }

        $pengguna->foto_profil = $newPath;
        $pengguna->save();

        if ($oldPath && str_starts_with($oldPath, 'profiles/') && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui.',
            'data' => [
                'foto_profil' => $this->profilePhotoUrl($newPath),
            ],
        ], 200);
    }

    private function profilePhotoUrl(?string $path): ?string
    {
        if (!$path || !str_starts_with($path, 'profiles/')) {
            return null;
        }

        return '/storage/profiles/' . basename($path);
    }

}
