{{-- Sidebar Overlay Mobile --}}
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

{{-- Sidebar --}}
<aside id="sidebar" class="fixed top-0 left-0 z-50 h-screen w-64 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col"
    style="background: linear-gradient(180deg, #3E2723 0%, #4E342E 50%, #5D4037 100%);">

    {{-- Logo Section --}}
    <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
        <div class="w-10 h-10 rounded-lg bg-amber-500/20 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-hotel text-amber-400 text-lg"></i>
        </div>
        <div class="min-w-0">
            <h1 class="text-white font-bold text-sm leading-tight truncate">Louis Kienne</h1>
            <p class="text-amber-400/70 text-[10px] font-medium tracking-wider uppercase">Pandanaran</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 scrollbar-thin">
        <p class="text-[10px] font-semibold text-white/40 uppercase tracking-widest px-3 mb-2">Menu Utama</p>

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('dashboard') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-chart-pie w-5 text-center text-[15px]"></i>
            <span>Dashboard</span>
        </a>

        <p class="text-[10px] font-semibold text-white/40 uppercase tracking-widest px-3 mt-5 mb-2">Operasional</p>

        <a href="{{ route('reservation') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('reservation') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-calendar-check w-5 text-center text-[15px]"></i>
            <span>Reservasi</span>
        </a>

        <a href="{{ route('room') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('room') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-door-open w-5 text-center text-[15px]"></i>
            <span>Kamar</span>
        </a>

        <a href="{{ route('transaction') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('transaction') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-credit-card w-5 text-center text-[15px]"></i>
            <span>Transaksi</span>
        </a>

        <p class="text-[10px] font-semibold text-white/40 uppercase tracking-widest px-3 mt-5 mb-2">Laporan</p>

        <a href="{{ route('report') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('report') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-file-alt w-5 text-center text-[15px]"></i>
            <span>Laporan</span>
        </a>

        <a href="{{ route('activityLog') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('activityLog') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-history w-5 text-center text-[15px]"></i>
            <span>Log Aktivitas</span>
        </a>

        @if(Auth::user()->hasRole(['owner','manager','admin']))
        <p class="text-[10px] font-semibold text-white/40 uppercase tracking-widest px-3 mt-5 mb-2">Manajemen</p>

        <a href="{{ route('user') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200
            {{ request()->routeIs('user') ? 'bg-amber-500/20 text-amber-400' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <i class="fas fa-users-cog w-5 text-center text-[15px]"></i>
            <span>Kelola Staf</span>
        </a>
        @endif
    </nav>

    {{-- User Info Bottom --}}
    <div class="border-t border-white/10 px-4 py-3">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-amber-500/20 flex items-center justify-center flex-shrink-0">
                <span class="text-amber-400 text-xs font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-white text-xs font-semibold truncate">{{ Auth::user()->name }}</p>
                <p class="text-white/40 text-[10px] capitalize">{{ Auth::user()->role }}</p>
            </div>
        </div>
    </div>
</aside>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
</script>
