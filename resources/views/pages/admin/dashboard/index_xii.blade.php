@extends('layouts.app') <!-- Sesuaikan dengan nama layout siswa Anda -->

@section('title', 'Beranda Siswa')
@section('page_title', 'Beranda')
@section('page_subtitle', 'Portal Siswa MySch')

@section('content')

@php
// ==========================================
// DUMMY DATA UNTUK PREVIEW DASHBOARD
// ==========================================
$tingkat = 12; // Ubah ke 10 atau 11 untuk melihat perubahannya
$siswa = (object)[
'nama' => 'Budi Santoso',
'nisn' => '0051234567',
'kelas' => 'XII Rekayasa Perangkat Lunak 1',
'kehadiran' => 96, // Persentase
'rata_nilai' => 88.5,
'poin_pelanggaran' => 0
];

$pengumuman = [
(object)['kategori' => 'Akademik', 'judul' => 'Jadwal Ujian Akhir Semester Genap', 'tanggal' => '23 Jun 2026', 'icon' => 'book-open', 'color' => 'text-blue-500 bg-blue-50'],
(object)['kategori' => 'Kesiswaan', 'judul' => 'Pendaftaran Ekstrakurikuler Wajib', 'tanggal' => '20 Jun 2026', 'icon' => 'trophy', 'color' => 'text-amber-500 bg-amber-50'],
(object)['kategori' => 'Umum', 'judul' => 'Libur Nasional & Cuti Bersama', 'tanggal' => '15 Jun 2026', 'icon' => 'calendar', 'color' => 'text-red-500 bg-red-50'],
];

$jadwalHariIni = [
(object)['jam' => '07:15 - 08:45', 'mapel' => 'Pemrograman Web & Perangkat Bergerak', 'guru' => 'Pak Ahmad, S.Kom'],
(object)['jam' => '08:45 - 10:15', 'mapel' => 'Basis Data', 'guru' => 'Bu Siska, M.Ti'],
(object)['jam' => '10:30 - 12:00', 'mapel' => 'Pendidikan Agama Islam', 'guru' => 'Ust. Firman, S.Ag'],
];
@endphp

<div class="flex-1 overflow-y-auto p-5 md:p-8 bg-slate-50/50" x-data="studentDashboard()">

    <!-- ── Header ── -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Beranda</h1>
            <p class="text-secondary text-sm">Selamat datang kembali, <span class="font-semibold text-foreground">{{ $siswa->nama }}</span> — Tahun Ajaran Aktif</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="flex items-center gap-2 px-4 py-3 ring-1 ring-border hover:ring-primary rounded-full text-foreground font-semibold text-sm transition-all duration-300 cursor-pointer bg-white">
                <i data-lucide="download-cloud" class="w-4 h-4"></i>
                <span>Unduh Rapor</span>
            </button>
            <button class="flex items-center gap-2 px-4 py-3 bg-primary text-white rounded-full font-bold text-sm hover:bg-primary-hover transition-all duration-300 cursor-pointer">
                <i data-lucide="qr-code" class="w-4 h-4"></i>
                <span>Kartu Pelajar</span>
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
                <p class="text-sm text-blue-700 mt-0.5">Silakan lengkapi formulir pendaftaran ulang peserta didik baru.</p>
            </div>
        </div>
        <button class="relative z-10 px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-sm hover:bg-blue-700 transition-colors w-full sm:w-auto text-center cursor-pointer">
            Lengkapi Sekarang
        </button>
    </div>
    @elseif($tingkat == 11)
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 relative overflow-hidden">
        <div class="relative z-10 flex items-center gap-4">
            <div class="size-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="briefcase" class="size-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-emerald-900 text-lg">Praktik Kerja Lapangan (PKL)</h3>
                <p class="text-sm text-emerald-700 mt-0.5">Periode pendaftaran penempatan industri telah dibuka.</p>
            </div>
        </div>
        <button class="relative z-10 px-5 py-2.5 bg-emerald-600 text-white font-bold rounded-xl text-sm hover:bg-emerald-700 transition-colors w-full sm:w-auto text-center cursor-pointer">
            Pilih Industri
        </button>
    </div>
    @elseif($tingkat == 12)
    <div class="mb-6 rounded-2xl border border-purple-200 bg-purple-50 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 relative overflow-hidden">
        <div class="relative z-10 flex items-center gap-4">
            <div class="size-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="radar" class="size-6"></i>
            </div>
            <div>
                <h3 class="font-bold text-purple-900 text-lg">Formulir Tracer Study</h3>
                <p class="text-sm text-purple-700 mt-0.5">Wajib diisi sebagai syarat kelulusan dan pengambilan ijazah.</p>
            </div>
        </div>
        <button class="relative z-10 px-5 py-2.5 bg-purple-600 text-white font-bold rounded-xl text-sm hover:bg-purple-700 transition-colors w-full sm:w-auto text-center cursor-pointer">
            Isi Tracer Study
        </button>
    </div>
    @endif

    <!-- ── Stat Cards (Mirip Admin Dashboard) ── -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Kehadiran --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-success/10 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="user-check" class="size-5 text-success"></i>
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full bg-success/10 text-success-dark">
                    Semester Genap
                </span>
            </div>
            <div>
                <p class="font-bold text-3xl text-foreground">{{ $siswa->kehadiran }}%</p>
                <p class="text-sm text-secondary mt-0.5">Tingkat Kehadiran</p>
                <p class="text-xs text-secondary mt-1.5 flex items-center gap-1">
                    <i data-lucide="check-circle" class="size-3 text-success"></i>Sangat Baik
                </p>
            </div>
        </div>

        {{-- Rata-rata Nilai --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-info/10 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="book-open" class="size-5 text-info"></i>
                </div>
            </div>
            <div>
                <p class="font-bold text-3xl text-foreground">{{ $siswa->rata_nilai }}</p>
                <p class="text-sm text-secondary mt-0.5">Rata-rata Nilai</p>
                <p class="text-xs text-secondary mt-1.5 flex items-center gap-1">
                    <i data-lucide="trending-up" class="size-3 text-info"></i>Berdasarkan evaluasi terakhir
                </p>
            </div>
        </div>

        {{-- Tata Tertib --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 {{ $siswa->poin_pelanggaran > 0 ? 'bg-warning/10' : 'bg-primary/10' }} rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="shield-alert" class="size-5 {{ $siswa->poin_pelanggaran > 0 ? 'text-warning' : 'text-primary' }}"></i>
                </div>
                @if($siswa->poin_pelanggaran == 0)
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full bg-success/10 text-success-dark">
                    Aman
                </span>
                @endif
            </div>
            <div>
                <p class="font-bold text-3xl text-foreground">{{ $siswa->poin_pelanggaran }}</p>
                <p class="text-sm text-secondary mt-0.5">Poin Tata Tertib</p>
                <p class="text-xs {{ $siswa->poin_pelanggaran > 0 ? 'text-warning font-semibold' : 'text-success font-semibold' }} mt-1.5 flex items-center gap-1">
                    <i data-lucide="{{ $siswa->poin_pelanggaran > 0 ? 'alert-triangle' : 'shield-check' }}" class="size-3"></i>
                    {{ $siswa->poin_pelanggaran > 0 ? 'Perhatikan perilaku Anda' : 'Tidak ada pelanggaran' }}
                </p>
            </div>
        </div>

        {{-- Status Siswa --}}
        <div class="flex flex-col rounded-2xl border border-border p-5 gap-3 bg-white hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="size-11 bg-slate-100 rounded-xl flex items-center justify-center shrink-0">
                    <i data-lucide="graduation-cap" class="size-5 text-slate-700"></i>
                </div>
                <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded-full bg-primary/10 text-primary">
                    Aktif
                </span>
            </div>
            <div>
                <p class="font-bold text-xl text-foreground truncate mt-1">{{ $siswa->kelas }}</p>
                <p class="text-sm text-secondary mt-0.5">Rombongan Belajar</p>
                <p class="text-xs text-secondary mt-1.5 flex items-center gap-1 font-mono">
                    NISN: {{ $siswa->nisn }}
                </p>
            </div>
        </div>
    </div>

    <!-- ── 2 Columns: Pengumuman & Jadwal ── -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-4">

        <!-- Kolom Pengumuman (Lebih lebar) -->
        <div class="lg:col-span-2 flex flex-col rounded-2xl border border-border bg-white p-6 gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-lg text-foreground">Pengumuman Sekolah</h3>
                    <p class="text-sm text-secondary">Informasi terbaru dari tata usaha dan kurikulum</p>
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
                                <i data-lucide="clock" class="size-3"></i>{{ $info->tanggal }}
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

        <!-- Kolom Jadwal Hari Ini -->
        <div class="lg:col-span-1 flex flex-col rounded-2xl border border-border bg-white p-6 gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-lg text-foreground">Jadwal Hari Ini</h3>
                    <p class="text-sm text-secondary">{{ date('l, d F Y') }}</p>
                </div>
            </div>

            <div class="flex flex-col relative before:absolute before:inset-y-0 before:left-[11px] before:w-0.5 before:bg-border mt-2">
                @foreach($jadwalHariIni as $jadwal)
                <div class="relative pl-8 py-3 first:pt-0 last:pb-0">
                    <!-- Timeline dot -->
                    <div class="absolute left-0 top-[18px] w-[24px] h-[24px] rounded-full bg-white border-4 border-primary shadow-sm flex items-center justify-center z-10 {{ $loop->first ? 'border-primary' : 'border-slate-300' }}"></div>

                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 hover:border-primary/30 transition-colors">
                        <span class="text-xs font-bold text-primary mb-1 block">{{ $jadwal->jam }}</span>
                        <h4 class="text-sm font-bold text-foreground leading-tight">{{ $jadwal->mapel }}</h4>
                        <p class="text-xs text-secondary mt-1 flex items-center gap-1.5">
                            <i data-lucide="user" class="size-3"></i> {{ $jadwal->guru }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            <a href="#" class="mt-2 w-full py-2.5 rounded-xl border border-border text-center text-sm font-semibold text-secondary hover:bg-muted transition-colors">
                Lihat Jadwal Lengkap
            </a>
        </div>

    </div>

</div>

@push('scripts')
<script>
    function studentDashboard() {
        return {
            // Logika interaksi ringan di sisi klien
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