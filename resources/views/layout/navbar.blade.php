<nav class="sticky top-0 z-30 bg-white/80 backdrop-blur-lg border-b border-gray-100">
    <div class="flex items-center justify-between px-4 sm:px-6 py-3">
        {{-- Left: Hamburger + Title --}}
        <div class="flex items-center gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">
                <i class="fas fa-bars text-gray-600"></i>
            </button>
            <div>
                <h2 class="text-base font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                <p class="text-[11px] text-gray-400 hidden sm:block">@yield('page-subtitle', 'Hotel Louis Kienne Pandanaran')</p>
            </div>
        </div>

        {{-- Right: Notification + User --}}
        <div class="flex items-center gap-2">
            {{-- Date Badge --}}
            <div class="hidden sm:flex items-center gap-2 bg-gray-50 rounded-lg px-3 py-1.5 mr-2">
                <i class="fas fa-calendar-day text-amber-600 text-xs"></i>
                <span class="text-xs text-gray-600 font-medium">{{ now()->translatedFormat('l, d M Y') }}</span>
            </div>

            {{-- User Dropdown --}}
            <div class="relative" x-data="{ open: false }">
                <button onclick="this.parentElement.querySelector('.dropdown-menu').classList.toggle('hidden')"
                    class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-gray-100 transition">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold"
                        style="background-color: #5D4037;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-xs font-semibold text-gray-700 leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-400 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                    <i class="fas fa-chevron-down text-[10px] text-gray-400 hidden sm:block"></i>
                </button>

                {{-- Dropdown Menu --}}
                <div class="dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                    <div class="px-4 py-2 border-b border-gray-50">
                        <p class="text-xs font-semibold text-gray-700">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-400">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('logout') }}"
                        class="flex items-center gap-2 px-4 py-2 text-xs text-red-600 hover:bg-red-50 transition"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- Close dropdown on outside click --}}
<script>
document.addEventListener('click', function(e) {
    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
        if (!menu.parentElement.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
});
</script>
