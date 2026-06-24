@php
// Jika $tingkat dikirim dari controller, gunakan nilainya.
// Jika tidak ada (belum diset/error), gunakan dummy data 12.
$tingkat = 10 ?? null;
@endphp

<!-- ══ SIDEBAR ══ -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="flex flex-col w-[280px] shrink-0 h-screen fixed inset-y-0 left-0 z-50 bg-white border-r border-border transform lg:translate-x-0 transition-transform duration-300 overflow-hidden">

    <!-- Logo -->
    <div class="flex items-center justify-between border-b border-border h-[90px] px-5 gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center bg-gradient-to-br from-red-500 to-purple-700 shadow-sm">
                <i data-lucide="graduation-cap" class="size-5 text-white"></i>
            </div>
            <div>
                <h1 class="font-bold text-base text-foreground leading-tight">MySch</h1>
                <p class="text-xs text-secondary">SMK Negeri 1 Rejang Lebong</p>
            </div>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden size-11 flex shrink-0 bg-white rounded-xl p-[10px] items-center justify-center ring-1 ring-border hover:ring-primary transition-all duration-300 cursor-pointer">
            <i data-lucide="x" class="size-6 text-secondary"></i>
        </button>
    </div>

    <!-- Nav -->
    <div class="flex flex-col p-5 pb-28 gap-6 overflow-y-auto flex-1 scrollbar-hide">

        <!-- 1. DASHBOARD / BERANDA -->
        <div class="flex flex-col gap-4">
            <h3 class="font-medium text-sm text-secondary">Dashboard</h3>
            <div class="flex flex-col gap-1">
                <a href="#" class="group cursor-pointer {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="square-dashed-mouse-pointer" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Beranda</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 2. MENU KELAS (KONDISIONAL) -->

        <!-- KONDISIONAL KELAS X: REGISTRASI -->
        @if($tingkat == 10)
        <div class="flex flex-col gap-4">
            <h3 class="font-medium text-sm text-secondary">Registrasi</h3>
            <div class="flex flex-col gap-1">
                <a href="#" class="group cursor-pointer {{ request()->routeIs('daftar-ulang.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="clipboard-signature" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Daftar Ulang</span>
                    </div>
                </a>
                <a href="#" class="group cursor-pointer {{ request()->routeIs('unduhan.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="download-cloud" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Unduhan</span>
                    </div>
                </a>
            </div>
        </div>
        @endif

        <!-- KONDISIONAL KELAS XI: HUBUNGAN INDUSTRI -->
        @if($tingkat == 11)
        <div class="flex flex-col gap-4">
            <h3 class="font-medium text-sm text-secondary">Mitra & Industri</h3>
            <div class="flex flex-col gap-1">
                <a href="#" class="group cursor-pointer {{ request()->routeIs('pkl.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="briefcase" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Praktik Kerja Lapangan</span>
                    </div>
                </a>
            </div>
        </div>
        @endif

        <!-- KONDISIONAL KELAS XII: AKADEMIK -->
        @if($tingkat == 12)
        <div class="flex flex-col gap-4">
            <h3 class="font-medium text-sm text-secondary">Akademik</h3>
            <div class="flex flex-col gap-1">
                <a href="#" class="group cursor-pointer {{ request()->routeIs('ujikom.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="award" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Uji Kompetensi</span>
                    </div>
                </a>
                <a href="#" class="group cursor-pointer {{ request()->routeIs('kelulusan.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="graduation-cap" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Kelulusan</span>
                    </div>
                </a>
                <a href="#" class="group cursor-pointer {{ request()->routeIs('tracer-study.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="radar" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Tracer Study</span>
                    </div>
                </a>
            </div>
        </div>
        @endif

        <!-- 3. KESISWAAN -->
        <div class="flex flex-col gap-4">
            <h3 class="font-medium text-sm text-secondary">Kesiswaan</h3>
            <div class="flex flex-col gap-1">
                <a href="#" class="group cursor-pointer {{ request()->routeIs('ekskul.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="trophy" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Ekstrakurikuler</span>
                    </div>
                </a>
                <a href="#" class="group cursor-pointer {{ request()->routeIs('tatatertib.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="book-open-check" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Tata Tertib</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- 4. APLIKASI & AKUN -->
        <div class="flex flex-col gap-4">
            <h3 class="font-medium text-sm text-secondary">Aplikasi & Akun</h3>
            <div class="flex flex-col gap-1">
                <a href="#" class="group cursor-pointer {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="user" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Profil</span>
                    </div>
                </a>
                <a href="#" class="group cursor-pointer {{ request()->routeIs('keamanan.*') ? 'active' : '' }}">
                    <div class="flex items-center rounded-xl p-3 gap-3 bg-white group-[.active]:bg-muted group-hover:bg-muted transition-all duration-300">
                        <i data-lucide="shield-check" class="size-5 text-secondary group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300"></i>
                        <span class="font-medium text-sm text-secondary group-[.active]:font-semibold group-[.active]:text-foreground group-hover:text-foreground transition-all duration-300">Keamanan</span>
                    </div>
                </a>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="absolute bottom-0 left-0 w-[280px]">
        <div class="flex items-center justify-between border-t bg-white border-border p-5 gap-3">
            <div class="min-w-0">
                <p class="font-semibold text-foreground text-sm">Portal Siswa</p>
                <p class="text-xs text-secondary mt-0.5">Tahun Ajaran Aktif</p>
            </div>
            <div class="size-11 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                <i data-lucide="user-check" class="size-6 text-primary"></i>
            </div>
        </div>
    </div>
</aside>