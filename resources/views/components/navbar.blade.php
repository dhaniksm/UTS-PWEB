<nav class="bg-gray-900 text-white">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <a href="/dashboard" class="text-lg font-semibold">LEXVIL</a>
        <button id="menuBtn" class="block md:hidden text-gray-300 focus:outline-none">
            ☰
        </button>
        <ul id="menu" class="hidden md:flex space-x-6 text-sm font-medium">
            <li><a href="/dashboard" class="hover:text-blue-400">Dashboard</a></li>
            <li><a href="/pengelolaan" class="hover:text-blue-400">Pengelolaan</a></li>
            <li><a href="/profile" class="hover:text-blue-400">Profile</a></li>
        </ul>
    </div>

    <ul id="menuMobile" class="hidden flex-col bg-gray-800 md:hidden">
        <li><a href="/dashboard" class="block py-2 px-4 hover:bg-gray-700">Dashboard</a></li>
        <li><a href="/pengelolaan" class="block py-2 px-4 hover:bg-gray-700">Pengelolaan</a></li>
        <li><a href="/profile" class="block py-2 px-4 hover:bg-gray-700">Profile</a></li>
    </ul>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const menuMobile = document.getElementById('menuMobile');
        menuBtn.addEventListener('click', () => {
            menuMobile.classList.toggle('hidden');
        });
    </script>
</nav>
