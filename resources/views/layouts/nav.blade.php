<nav class="bg-blue-900 text-white shadow-lg">
    <div class="container mx-auto px-6 py-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center
            ">
                <a href="{{ route('home') }}" class="text-2xl font-bold">Prophetic Lifestyle</a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="hover:text-blue-300 transition">Home</a>
                <a href="#about" class="hover:text-blue-300 transition">About</a>
                <a href="#contact" class="hover:text-blue-300 transition">Contact</a>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
        <!-- Mobile menu, show/hide based on menu state. -->
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-800">Home</a>
                <a href="#about" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-800">About</a>
                <a href="#contact" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-800">Contact</a>
            </div>
        </div>
    </div>
</nav>

<script>
    // Toggle mobile menu
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
