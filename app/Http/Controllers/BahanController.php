<?php

namespace App\Http\Controllers;

class BahanController extends Controller
{

    public function index()
    {
        $daftarBahan = [
            [
                'nama'      => 'Kaldu Jamur Tiram dan Shitake',
                'kategori'  => 'Bumbu',
                'foto'      => 'products/kaldu-jamur-tiram-shitake.png',
                'bahan'     => ['Ekstrak jamur tiram', 'Ekstrak jamur Shitake', 'Seledri', 'Soya', 'Bawang bombay', 'Bawang merah', 'Bawang Putih', 'Merica', 'Garam'],
                'ket_bahan' => null,
                'simpan'    => '±14 bulan',
                'catatan'   => 'Tanpa penambahan MSG dan pengawet.',
            ],
            [
                'nama'      => 'Kaldu Jamur Tiram MPASI',
                'kategori'  => 'Bumbu',
                'foto'      => 'products/j1Mt36hScuHg96SIamD9eIN12RFTtLO6PI2b6Eaz.png',
                'bahan'     => ['Ekstrak jamur tiram', 'Udang'],
                'ket_bahan' => null,
                'simpan'    => 'Lihat label kemasan',
                'catatan'   => 'Protein lebih tinggi, cocok untuk MPASI. Bahan lainnya lihat label kemasan.',
            ],
            [
                'nama'      => 'Kecap Jamur Tiram',
                'kategori'  => 'Bumbu',
                'foto'      => 'products/kecap-jamur-tiram.png',
                'bahan'     => ['Fermentasi jamur tiram', 'Rempah asli Indonesia', 'Gula merah', 'Wijen'],
                'ket_bahan' => null,
                'simpan'    => '±14 bulan',
                'catatan'   => 'Tanpa pewarna dan pengawet kimia. Varian manis dan pedas.',
            ],
            [
                'nama'      => 'Jamur Tiram Krispi',
                'kategori'  => 'Camilan',
                'foto'      => 'products/jamur-tiram-krispi.png',
                'bahan'     => [],
                'ket_bahan' => 'Daftar bahan belum tercantum di katalog. Lihat label kemasan.',
                'simpan'    => '±14 bulan',
                'catatan'   => 'Digoreng dengan sedikit minyak. Varian rasa: Original, Keju, Barbeque, Spicy.',
            ],
            [
                'nama'      => 'Stik Jantung Pisang',
                'kategori'  => 'Camilan',
                'foto'      => 'products/stik-jantung-pisang.png',
                'bahan'     => ['Jantung pisang', 'Tepung beras', 'Rempah', 'Kaldu jamur'],
                'ket_bahan' => null,
                'simpan'    => '±14 bulan',
                'catatan'   => 'Varian rasa: keju, pedas, bawang putih.',
            ],
            [
                'nama'      => 'Abon Jamur Tiram',
                'kategori'  => 'Camilan',
                'foto'      => 'products/abon-jamur-tiram.png',
                'bahan'     => ['Jamur tiram', 'Jamur Shitake'],
                'ket_bahan' => null,
                'simpan'    => '±14 bulan',
                'catatan'   => 'Vegan-friendly. Bahan lainnya lihat label kemasan.',
            ],
            [
                'nama'      => 'Kerupuk Jamur Tiram',
                'kategori'  => 'Camilan',
                'foto'      => 'products/kerupuk-jamur-tiram.png',
                'bahan'     => ['Jamur tiram', 'Tepung tapioka', 'Rempah'],
                'ket_bahan' => null,
                'simpan'    => '±14 bulan',
                'catatan'   => 'Varian: Jamur Original, Jamur & Wortel, Jamur & Daun Kelor.',
            ],
            [
                'nama'      => 'Mie Instan Jamur Tiram',
                'kategori'  => 'Mie Instan',
                'foto'      => 'products/mie-instan-jamur-tiram.png',
                'bahan'     => ['Tepung tapioka', 'Tepung jamur', 'Bumbu daun kelor segar', 'Telur', 'Bumbu pelengkap'],
                'ket_bahan' => null,
                'simpan'    => '±18 bulan',
                'catatan'   => 'Diperkaya telur sebagai tambahan protein hewani.',
            ],
        ];

        return view('bahan.index', compact('daftarBahan'));
    }
}
