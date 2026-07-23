<!-- Tombol Hamburger (mobile only) -->
<button id="sidebarToggle"
    class="lg:hidden fixed top-4 right-4 z-9999 w-10 h-10 bg-egg rounded-xl my-shadow flex items-center justify-center cursor-pointer">
    <span id="iconBars"><i class="fa-solid fa-bars text-primary"></i></span>
    <span id="iconXmark" class="hidden"><i class="fa-solid fa-xmark text-primary"></i></span>
</button>

<!-- Overlay (mobile only) -->
<div id="sidebarOverlay"
    class="fixed inset-0 bg-black/40 z-9998 hidden lg:hidden"></div>

<aside id="sidebar"
    class="fixed top-0 left-0 w-64 h-screen p-3 z-9999 transition-transform duration-300 -translate-x-full lg:translate-x-0">

    <div class="flex flex-col justify-between h-full bg-egg rounded-2xl my-shadow px-5 py-6">

        <div>

            <!-- Logo -->
            <a href="#" class="flex items-center gap-3">

                <div>
                    <h1 class="font-bold text-3xl leading-none">
                        <span class="text-primary">Eco</span>Pick
                    </h1>

                    <p class="text-xs text-gray-500 mt-1">
                        Admin Panel
                    </p>
                </div>

            </a>

            <!-- Divider -->
            <div class="w-full h-px bg-gray-200 my-7"></div>

            <!-- Menu -->
            <div class="flex flex-col gap-2">

                <!-- Active -->
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('dashboard') ? 'bg-primary text-white shadow-md' : 'text-gray-700 hover:bg-primary/10 hover:text-primary' }}">

                    <i class="fa-solid fa-chart-pie w-5 text-center
                    {{ request()->routeIs('dashboard') ? 'text-white' : 'text-primary' }}"></i>

                    <span class="font-medium">
                        Dashboard
                    </span>

                </a>

                <a href="{{ route('laporan') }}"
                    class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('laporan') ? 'bg-primary text-white shadow-md' : 'text-gray-700 hover:bg-primary/10 hover:text-primary' }}">

                    <i class="fa-solid fa-file-lines w-5 text-center
                    {{ request()->routeIs('laporan') ? 'text-white' : 'text-primary' }}"></i>

                    <span class="font-medium">
                        Laporan
                    </span>

                </a>
            </div>

        </div>

        <!-- Bottom -->
        <div>

            <div class="w-full h-px bg-gray-200 mb-5"></div>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button
                    class="flex items-center gap-3 text-primary font-semibold hover:opacity-80 transition cursor-pointer"
                    type="submit"
                >
                    
                    <i class="fa-solid fa-right-from-bracket"></i>

                    Log Out

                </button>
            </form>
           
        </div>

    </div>

</aside>

<div class="hidden lg:block w-64 shrink-0"></div>

<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const iconBars = document.getElementById('iconBars');
    const iconXmark = document.getElementById('iconXmark');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        sidebarOverlay.classList.remove('hidden');
        iconBars.classList.add('hidden');
        iconXmark.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.add('hidden');
        iconBars.classList.remove('hidden');
        iconXmark.classList.add('hidden');
    }

    sidebarToggle.addEventListener('click', () => {
        const isOpen = !sidebar.classList.contains('-translate-x-full');
        isOpen ? closeSidebar() : openSidebar();
    });

    sidebarOverlay.addEventListener('click', closeSidebar);

    // Tutup sidebar otomatis kalau resize ke desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            closeSidebar();
        }
    });
</script>   