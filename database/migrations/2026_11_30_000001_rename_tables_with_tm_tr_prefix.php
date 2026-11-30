<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Prefix every application table: tm_ = Master Table, tr_ = Transactional Table.
 * Laravel framework tables (cache, jobs, sessions, personal_access_tokens, ...) are left unchanged.
 * MySQL/InnoDB updates foreign keys automatically on RENAME TABLE.
 */
return new class extends Migration
{
    /** @var array<string, string> old name => new name */
    private array $tables = [
        // Master (tm_)
        'pengguna' => 'tm_pengguna',
        'alamat' => 'tm_alamat',
        'profil_bisnis' => 'tm_profil_bisnis',
        'produk' => 'tm_produk',
        'varian_produk' => 'tm_varian_produk',
        'daftar_harga' => 'tm_daftar_harga',
        'outlet' => 'tm_outlet',
        'jam_operasional_outlet' => 'tm_jam_operasional_outlet',
        'promosi' => 'tm_promosi',
        'promosi_varian' => 'tm_promosi_varian',
        'resep' => 'tm_resep',
        'resep_produk' => 'tm_resep_produk',
        'konten_beranda' => 'tm_konten_beranda',
        'kategori_konten' => 'tm_kategori_konten',
        'pengaturan_mitra' => 'tm_pengaturan_mitra',
        'dokumen_mitra' => 'tm_dokumen_mitra',

        // Transactional (tr_)
        'keranjang' => 'tr_keranjang',
        'detail_keranjang' => 'tr_detail_keranjang',
        'pesanan' => 'tr_pesanan',
        'detail_pesanan' => 'tr_detail_pesanan',
        'pembayaran' => 'tr_pembayaran',
        'retur' => 'tr_retur',
        'detail_retur' => 'tr_detail_retur',
        'bukti_retur' => 'tr_bukti_retur',
        'refund' => 'tr_refund',
        'percobaan_refund' => 'tr_percobaan_refund',
        'transaksi_keuangan' => 'tr_transaksi_keuangan',
        'riwayat_aktivitas_transaksi' => 'tr_riwayat_aktivitas_transaksi',
        'produksi_pre_order' => 'tr_produksi_pre_order',
        'reservasi_stok' => 'tr_reservasi_stok',
        'notifikasi' => 'tr_notifikasi',
    ];

    public function up(): void
    {
        foreach ($this->tables as $old => $new) {
            if (Schema::hasTable($old) && ! Schema::hasTable($new)) {
                Schema::rename($old, $new);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $old => $new) {
            if (Schema::hasTable($new) && ! Schema::hasTable($old)) {
                Schema::rename($new, $old);
            }
        }
    }
};
