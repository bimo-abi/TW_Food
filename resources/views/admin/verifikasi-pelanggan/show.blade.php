@extends('admin.layouts.app')

@section('title', 'Detail Verifikasi Pelanggan - TWFood')


@push('styles')
<style>
    .verification-decision-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .verification-decision-panel {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;
        min-width: 0;
        padding: 20px;
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        background: var(--admin-surface);
    }

    .verification-decision-panel h4 {
        margin: 0 0 8px;
        font-size: 1rem;
        font-weight: 700;
    }

    .verification-decision-panel p {
        margin: 0;
        color: var(--admin-muted);
        font-size: .875rem;
        line-height: 1.6;
    }

    .verification-reject-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .verification-reject-form textarea {
        width: 100%;
        min-width: 0;
        resize: vertical;
    }

    @media (max-width: 768px) {
        .verification-decision-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush


@section('page-title', 'Detail Verifikasi Pelanggan')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div class="text-secondary">
            Periksa data akun dan profil bisnis sebelum melakukan verifikasi.
        </div>

        <a href="{{ route('admin.verifikasi-pelanggan.index') }}" class="btn btn-outline-secondary">
            <i class="ti ti-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="row row-cards">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Data Akun Pelanggan</h3>
                    </div>

                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5 mb-3 text-secondary fw-normal">Nama</dt>
                            <dd class="col-sm-7 mb-3 fw-semibold">
                                {{ $pelanggan->nama ?? '-' }}
                            </dd>

                            <dt class="col-sm-5 mb-3 text-secondary fw-normal">Email</dt>
                            <dd class="col-sm-7 mb-3 fw-semibold">
                                {{ $pelanggan->email ?? '-' }}
                            </dd>

                            <dt class="col-sm-5 mb-3 text-secondary fw-normal">Jenis Pelanggan</dt>
                            <dd class="col-sm-7 mb-3 fw-semibold">
                                {{ strtoupper($pelanggan->jenis_pelanggan) }}
                            </dd>

                            <dt class="col-sm-5 mb-3 text-secondary fw-normal">Status Akun</dt>
                            <dd class="col-sm-7 mb-3 fw-semibold">
                                {{ $pelanggan->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                            </dd>

                            <dt class="col-sm-5 mb-3 text-secondary fw-normal">Status Verifikasi</dt>
                            <dd class="col-sm-7 mb-3 fw-semibold">
                                @switch($pelanggan->status_verifikasi)
                                    @case('menunggu_verifikasi')
                                        <span class="badge bg-yellow-lt">
                                            Menunggu Verifikasi
                                        </span>
                                        @break

                                    @case('disetujui')
                                        <span class="badge bg-green-lt">
                                            Disetujui
                                        </span>
                                        @break

                                    @case('ditolak')
                                        <span class="badge bg-red-lt">
                                            Ditolak
                                        </span>
                                        @break

                                    @default
                                        <span class="badge bg-secondary-lt">
                                            Belum Tersedia
                                        </span>
                                @endswitch
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Profil Bisnis</h3>
                    </div>

                    <div class="card-body">
                        @if ($pelanggan->profilBisnis)
                            <dl class="row mb-0">
                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Nama Bisnis</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->nama_bisnis ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Jenis Bisnis</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->jenis_bisnis ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Nama PIC</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->nama_pic ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Telepon Bisnis</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->nomor_telepon_bisnis ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Alamat Bisnis</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->alamat_bisnis ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Kota</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->kota ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Provinsi</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->provinsi ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">Kode Pos</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->kode_pos ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">NIB</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->nib ?? '-' }}
                                </dd>

                                <dt class="col-sm-5 mb-3 text-secondary fw-normal">NPWP</dt>
                                <dd class="col-sm-7 mb-3 fw-semibold">
                                    {{ $pelanggan->profilBisnis->npwp ?? '-' }}
                                </dd>
                            </dl>
                        @else
                            <div class="alert alert-warning mb-0">
                                Profil bisnis belum tersedia untuk pelanggan ini.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Dokumen Verifikasi</h3>
            </div>
            <div class="card-body">
                @php
                    $labelDokumen = [
                        'ktp' => 'KTP',
                        'dokumen_pendukung' => 'Dokumen Pendukung Usaha',
                        'nib' => 'NIB',
                        'npwp' => 'NPWP',
                    ];
                @endphp
                @forelse ($pelanggan->dokumenMitra as $dokumen)
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom py-3">
                        <div>
                            <div class="fw-bold">{{ $labelDokumen[$dokumen->jenis_dokumen] ?? strtoupper($dokumen->jenis_dokumen) }}</div>
                            <div class="small text-secondary">
                                {{ $dokumen->nomor_dokumen ?: 'Tidak ada nomor dokumen' }}
                                · Status: {{ ucfirst($dokumen->status_verifikasi) }}
                            </div>
                            @if ($dokumen->catatan)
                                <div class="small text-danger">Catatan: {{ $dokumen->catatan }}</div>
                            @endif
                        </div>
                        <a class="btn btn-outline-primary btn-sm"
                           href="{{ route('admin.verifikasi-pelanggan.dokumen', [$pelanggan->id_pengguna, $dokumen->id_dokumen_mitra]) }}"
                           target="_blank" rel="noopener">
                            <i class="ti ti-file-search me-1"></i> Lihat Dokumen
                        </a>
                    </div>
                @empty
                    <div class="alert alert-warning mb-0">Belum ada dokumen yang diunggah.</div>
                @endforelse
            </div>
        </div>

        @if ($pelanggan->status_verifikasi === 'menunggu_verifikasi')
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">Keputusan Verifikasi</h3>
                </div>

                <div class="card-body">
                    <p class="text-secondary">
                        Pastikan data akun dan profil bisnis sudah diperiksa sebelum
                        menentukan keputusan.
                    </p>


<div class="verification-decision-grid">

    {{-- Panel persetujuan --}}
    <div class="verification-decision-panel">
        <div>
            <h4>Persetujuan Pelanggan</h4>
            <p>
                Pastikan data dan dokumen pelanggan sudah sesuai
                sebelum memberikan persetujuan.
            </p>
        </div>

        <form
            action="{{ route('admin.verifikasi-pelanggan.setujui', $pelanggan->id_pengguna) }}"
            method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pelanggan ini?')"
        >
            @csrf
            @method('PUT')

            <button type="submit" class="btn btn-success">
                <i class="ti ti-check me-1"></i>
                Setujui Pelanggan
            </button>
        </form>
    </div>

    {{-- Panel penolakan --}}
    <div class="verification-decision-panel">
        <div>
            <h4>Penolakan Pelanggan</h4>
            <p>
                Berikan alasan yang jelas apabila dokumen
                atau data pelanggan tidak memenuhi persyaratan.
            </p>
        </div>

        <form
            action="{{ route('admin.verifikasi-pelanggan.tolak', $pelanggan->id_pengguna) }}"
            method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin menolak pelanggan ini?')"
            class="verification-reject-form"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="alasan_penolakan" class="form-label">
                    Alasan Penolakan <span class="text-danger">*</span>
                </label>

                <textarea
                    id="alasan_penolakan"
                    name="alasan_penolakan"
                    class="form-control"
                    rows="3"
                    minlength="5"
                    maxlength="1000"
                    required
                    placeholder="Jelaskan alasan dokumen atau data tidak valid."
                >{{ old('alasan_penolakan') }}</textarea>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-danger">
                    <i class="ti ti-x me-1"></i>
                    Tolak Pelanggan
                </button>
            </div>
        </form>
    </div>

</div>

                </div>
            </div>
        @endif
    </div>
@endsection
