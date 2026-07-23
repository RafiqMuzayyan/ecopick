<nav class="py-4 md:py-6 px-4 md:px-0 flex justify-between items-center relative">
    <div class="flex gap-8 md:gap-32 items-center">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-black">
                <span class="text-primary">Eco</span>Pick
            </h1>
        </div>

        {{-- Menu desktop --}}
        <div class="hidden md:flex gap-8 font-semibold text-[17px] text-black">
            <a href="#Home">Home</a>
            <a href="#Adukan">Adukan</a>
            <a href="#Contact">Contact</a>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('dashboard') }}"
           class="hidden md:inline-block font-semibold bg-primary px-4 py-1 text-white rounded">
            Admin
        </a>

        {{-- Tombol hamburger --}}
        <button id="navToggle" class="md:hidden text-black focus:outline-none cursor-pointer">
            <svg id="iconOpen" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="iconClose" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 hidden" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Menu mobile (dropdown) --}}
    <div id="mobileMenu"
         class="hidden absolute top-full left-0 w-full bg-white shadow-md flex-col gap-4 p-6 font-semibold text-black md:hidden z-50">
        <a href="#Home">Home</a>
        <a href="#Adukan">Adukan</a>
        <a href="#Contact">Contact</a>
        <a href="{{ route('dashboard') }}"
           class="bg-primary px-4 py-2 text-white rounded text-center">
            Admin
        </a>
    </div>
</nav>

<script>
    const navToggle = document.getElementById('navToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const iconOpen = document.getElementById('iconOpen');
    const iconClose = document.getElementById('iconClose');

    navToggle.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.contains('hidden');

        if (isHidden) {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('flex');
            iconOpen.classList.add('hidden');
            iconClose.classList.remove('hidden');
        } else {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('flex');
            iconOpen.classList.remove('hidden');
            iconClose.classList.add('hidden');
        }
    });

    // Tutup menu kalau klik di luar
    document.addEventListener('click', (e) => {
        if (!navToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('flex');
            iconOpen.classList.remove('hidden');
            iconClose.classList.add('hidden');
        }
    });
</script>