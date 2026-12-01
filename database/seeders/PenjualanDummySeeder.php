<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data dummy penjualan untuk chart dashboard admin.
 *
 * Jalankan : php artisan db:seed --class=PenjualanDummySeeder
 * Aman dijalankan berulang: data lama dengan nomor_pesanan "DUMMY-..." dihapus dulu.
 */
class PenjualanDummySeeder extends Seeder
{
    private const PREFIX = 'DUMMY-';

    // Nilai enum tr_pesanan.status_pesanan untuk pesanan yang sudah selesai.
    private const STATUS_PESANAN_SELESAI = 'diterima';

    // id_outlet yang sudah ada di tabel outlet (data test kamu memakai 1).
    private const ID_OUTLET = 1;

    // Berapa bulan ke belakang data dummy disebar.
    private const BULAN_KE_BELAKANG = 11;

    private const MIN_PESANAN_PER_HARI = 0;
    private const MAX_PESANAN_PER_HARI = 4;
    private const MIN_TOTAL = 25000;
    private const MAX_TOTAL = 350000;

    public function run(): void
    {
        $pelanggan = Pengguna::where('peran', 'pelanggan')->get();
        if ($pelanggan->isEmpty()) {
            $pelanggan = Pengguna::all();
        }
        if ($pelanggan->isEmpty()) {
            $this->command?->error('Belum ada data pengguna. Jalankan seeder pengguna dulu.');
            return;
        }

        DB::transaction(function () use ($pelanggan) {
            $this->hapusDummyLama();

            $urut = 1;
            $jumlahPesanan = 0;

            // 2 bulan terakhir sampai hari ini.
            for ($hari = now()->subMonths(self::BULAN_KE_BELAKANG)->startOfDay(); $hari->lte(now()); $hari = $hari->copy()->addDay()) {
                $banyak = random_int(self::MIN_PESANAN_PER_HARI, self::MAX_PESANAN_PER_HARI);

                for ($i = 0; $i < $banyak; $i++) {
                    $waktu = $hari->copy()->setTime(random_int(8, 21), random_int(0, 59), random_int(0, 59));
                    if ($waktu->gt(now())) {
                        $waktu = now()->subMinutes(random_int(1, 120));
                    }

                    $total = (int) (round(random_int(self::MIN_TOTAL, self::MAX_TOTAL) / 500) * 500);

                    $pesanan = new Pesanan();
                    $pesanan->forceFill([
                        'nomor_pesanan'     => self::PREFIX . $hari->format('Ymd') . '-' . str_pad($urut++, 4, '0', STR_PAD_LEFT),
                        'id_outlet'         => self::ID_OUTLET,
                        'saluran_pesanan'   => 'online',
                        // pickup saja, supaya tidak butuh id_alamat.
                        'jenis_pesanan'     => 'pickup',
                        'subtotal_produk'   => $total,
                        'diskon'            => 0,
                        'total_pesanan'     => $total,
                        'status_pembayaran' => 'lunas',
                        'status_pesanan'    => self::STATUS_PESANAN_SELESAI,
                        'diterima_pada'     => $waktu->copy()->addHours(random_int(1, 3)),
                        'created_at'        => $waktu,
                        'updated_at'        => $waktu,
                    ]);
                    // associate() mengisi foreign key tanpa perlu tahu nama kolomnya.
                    $pesanan->pengguna()->associate($pelanggan->random());
                    $pesanan->save();

                    $pembayaran = new Pembayaran();
                    $pembayaran->forceFill([
                        'status_pembayaran' => 'paid',
                        'jumlah_pembayaran' => $total,
                        'dibayar_pada'      => $waktu->copy()->addMinutes(random_int(1, 30)),
                        'created_at'        => $waktu,
                        'updated_at'        => $waktu,
                    ]);
                    // save() lewat relasi mengisi foreign key ke pesanan otomatis.
                    $pesanan->pembayaran()->save($pembayaran);

                    $jumlahPesanan++;
                }
            }

            $this->command?->info("Selesai: {$jumlahPesanan} pesanan + pembayaran dummy dibuat.");
        });
    }

    private function hapusDummyLama(): void
    {
        Pesanan::where('nomor_pesanan', 'like', self::PREFIX . '%')
            ->get()
            ->each(function (Pesanan $pesanan) {
                $pesanan->pembayaran()->delete();
                $pesanan->delete();
            });
    }
}
