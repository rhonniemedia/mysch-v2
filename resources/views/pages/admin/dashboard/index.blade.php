@extends('layouts.app') <!-- Sesuaikan dengan nama layout siswa Anda -->

@section('title', 'Beranda Siswa - Kelas X')
@section('page_title', 'Beranda')
@section('page_subtitle', 'Portal Siswa MySch')

@section('content')

@php
// ==========================================
// DUMMY DATA UNTUK PREVIEW DASHBOARD KELAS X
// ==========================================
$tingkat = 10; // Mengaktifkan banner khusus Kelas 10
$siswa = (object)[
'nama' => 'Andi Saputra',
'nisn' => '0101234567',
'kelas' => 'X Teknik Komputer Jaringan 1',
'status_penerimaan' => 'Diterima',
'berkas_lengkap' => 4,
'berkas_total' => 5,
'status_daftar_ulang' => 'Diproses'
];

$pengumuman = [
(object)['kategori' => 'Kesiswaan', 'judul' => 'Jadwal Masa Pengenalan Lingkungan Sekolah (MPLS)', 'tanggal' => '10 Jul 2026', 'icon' => 'flag', 'color' => 'text-blue-500 bg-blue-50'],
(object)['kategori' => 'Tata Usaha', 'judul' => 'Jadwal Pengukuran dan Pengambilan Seragam', 'tanggal' => '12 Jul 2026', 'icon' => 'shirt', 'color' => 'text-amber-500 bg-amber-50'],
(object)['kategori' => 'Umum', 'judul' => 'Tata Tertib Atribut Rambut & Pakaian Siswa Baru', 'tanggal' => '14 Jul 2026', 'icon' => 'scissors', 'color' => 'text-red-500 bg-red-50'],
];

$jadwalHariIni = [
(object)['jam' => '07:00 - 08:30', 'kegiatan' => 'Upacara Pembukaan MPLS', 'pemateri' => 'Kepala Sekolah'],
(object)['jam' => '08:30 - 10:00', 'kegiatan' => 'Wawasan Wiyata Mandala', 'pemateri' => 'Waka Kesiswaan'],
(object)['jam' => '10:15 - 11:45', 'kegiatan' => 'Pengenalan Kurikulum Merdeka', 'pemateri' => 'Waka Kurikulum'],
];
@endphp

<div class="flex-1 overflow-y-auto p-5 md:p-8 bg-slate-50/50" x-data="studentDashboard()">

    <!-- ── Header ── -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Beranda</h1>
            <p class="text-secondary text-sm">Selamat bergabung, <span class="font-semibold text-foreground">{{ $siswa->nama }}</span> — Tahun Ajaran Baru</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="flex items-center gap-2 px-4 py-3 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold text-sm transition-all duration-300 cursor-pointer bg-white">
                <i data-lucide="help-circle" class="w-4 h-4"></i>
                <span>Pusat Bantuan</span>
            </button>
            <button class="flex items-center gap-2 px-4 py-3 bg-primary text-white rounded-full font-bold text-sm hover:bg-primary-hover transition-all duration-300 cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Bukti Diterima</span>
            </button>
        </div>
    </div>

    <!-- ── Dynamic Banner Sesuai Tingkat ── -->
    @if($tingkat == 10)
    <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 relative overflow-hidden">
        <div class="relative z-10 flex items-center gap-4">
            <div class="size-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="clipboard-signature" class="size-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-blue-900 text-lg">Daftar Ulang & Berkas</h3>
                <p class="text-sm text-blue-700 mt-0.5">Harap lengkapi formulir pendaftaran ulang dan unggah sisa dokumen Anda.</p>
            </div>
        </div>
        <button class="relative z-10 px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-sm hover:bg-blue-700 transition-colors w-full sm:w-auto text-center cursor-pointer">
            Lengkapi Sekarang
        </button>
    </div>
    @elseif($tingkat == 11)
    <!-- ... Banner Kelas 11 ... -->
    @elseif($tingkat == 12)
    <!-- ... Banner Kelas 12 ... -->
    @endif

    <!-- ── Stat Cards Khusus Penyesuaian Kelas X ── -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Status Penerimaan --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-success/10 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="award" class="size-5 text-success"></i>
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full bg-success/10 text-success-dark">
                    Final
                </span>
            </div>
            <div>
                <p class="font-bold text-2xl text-foreground mt-1">{{ $siswa->status_penerimaan }}</p>
                <p class="text-sm text-secondary mt-0.5">Status Seleksi</p>
                <p class="text-xs text-success font-semibold mt-1.5 flex items-center gap-1">
                    <i data-lucide="check-circle" class="size-3"></i>Selamat bergabung!
                </p>
            </div>
        </div>

        {{-- Kelengkapan Berkas --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-warning/10 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="folder-open" class="size-5 text-warning"></i>
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full bg-warning/10 text-warning-dark">
                    {{ round(($siswa->berkas_lengkap / $siswa->berkas_total) * 100) }}%
                </span>
            </div>
            <div>
                <p class="font-bold text-3xl text-foreground">{{ $siswa->berkas_lengkap }}<span class="text-lg text-secondary">/{{ $siswa->berkas_total }}</span></p>
                <p class="text-sm text-secondary mt-0.5">Dokumen Valid</p>
                <p class="text-xs text-warning font-semibold mt-1.5 flex items-center gap-1">
                    <i data-lucide="alert-circle" class="size-3"></i>1 dokumen belum diunggah
                </p>
            </div>
        </div>

        {{-- Status Daftar Ulang --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-info/10 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="refresh-cw" class="size-5 text-info"></i>
                </div>
            </div>
            <div>
                <p class="font-bold text-2xl text-foreground mt-1">{{ $siswa->status_daftar_ulang }}</p>
                <p class="text-sm text-secondary mt-0.5">Daftar Ulang</p>
                <p class="text-xs text-secondary mt-1.5 flex items-center gap-1">
                    <i data-lucide="clock" class="size-3"></i>Menunggu verifikasi admin
                </p>
            </div>
        </div>

        {{-- Status Rombel / Kelas --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-primary/10 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="size-5 text-primary"></i>
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full bg-primary/10 text-primary">
                    Aktif
                </span>
            </div>
            <div>
                <p class="font-bold text-lg text-foreground truncate mt-1" title="{{ $siswa->kelas }}">{{ $siswa->kelas }}</p>
                <p class="text-sm text-secondary mt-0.5">Penempatan Rombel</p>
                <p class="text-xs text-secondary mt-1.5 flex items-center gap-1 font-mono">
                    NISN: {{ $siswa->nisn }}
                </p>
            </div>
        </div>
    </div>

    <!-- ── 2 Columns: Pengumuman & Jadwal MPLS ── -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-4">

        <!-- Kolom Pengumuman (Lebih lebar) -->
        <div class="lg:col-span-2 flex flex-col rounded-2xl border border-border bg-white p-6 gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-lg text-foreground">Informasi Siswa Baru</h3>
                    <p class="text-sm text-secondary">Pengumuman penting terkait persiapan tahun ajaran</p>
                </div>
                <a href="#" class="text-sm font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>

            <div class="flex flex-col divide-y divide-border mt-2">
                @foreach($pengumuman as $info)
                <div class="py-4 first:pt-0 last:pb-0 flex items-start gap-4 group cursor-pointer">
                    <div class="size-12 rounded-xl {{ $info->color }} flex items-center justify-center shrink-0 transition-transform group-hover:scale-105">
                        <i data-lucide="{{ $info->icon }}" class="size-5"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-secondary">{{ $info->kategori }}</span>
                            <span class="text-[11px] text-secondary/70 flex items-center gap-1">
                                <i data-lucide="calendar" class="size-3"></i>{{ $info->tanggal }}
                            </span>
                        </div>
                        <h4 class="text-foreground font-semibold text-base group-hover:text-primary transition-colors line-clamp-2">
                            {{ $info->judul }}
                        </h4>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Kolom Jadwal Hari Ini (Fokus MPLS) -->
        <div class="lg:col-span-1 flex flex-col rounded-2xl border border-border bg-white p-6 gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-lg text-foreground">Jadwal Orientasi</h3>
                    <p class="text-sm text-secondary">Hari Pertama MPLS</p>
                </div>
            </div>

            <div class="flex flex-col relative before:absolute before:inset-y-0 before:left-[11px] before:w-0.5 before:bg-border mt-2">
                @foreach($jadwalHariIni as $jadwal)
                <div class="relative pl-8 py-3 first:pt-0 last:pb-0">
                    <!-- Timeline dot -->
                    <div class="absolute left-0 top-[18px] w-[24px] h-[24px] rounded-full bg-white border-4 border-primary shadow-sm flex items-center justify-center z-10 {{ $loop->first ? 'border-primary' : 'border-slate-300' }}"></div>

                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 hover:border-primary/30 transition-colors">
                        <span class="text-xs font-bold text-primary mb-1 block">{{ $jadwal->jam }}</span>
                        <h4 class="text-sm font-bold text-foreground leading-tight">{{ $jadwal->kegiatan }}</h4>
                        <p class="text-xs text-secondary mt-1 flex items-center gap-1.5">
                            <i data-lucide="mic" class="size-3"></i> {{ $jadwal->pemateri }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            <a href="#" class="mt-2 w-full py-2.5 rounded-xl border border-border text-center text-sm font-semibold text-secondary hover:bg-muted transition-colors">
                Unduh Buku Panduan MPLS
            </a>
        </div>

    </div>

</div>

@push('scripts')
<script>
    function studentDashboard() {
        return {
            // Interaksi spesifik halaman jika diperlukan
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush

@endsection