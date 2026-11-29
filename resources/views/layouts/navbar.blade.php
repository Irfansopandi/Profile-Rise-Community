<nav class="justify-items-center">
    <div class="navbar flex justify-between w-5/6 py-2 px-3 items-center backdrop-blur-md">
        <div class="nav-head">
            <h1>
                <a href="" class="text-xl"><b class="text-2xl text-yellow-500">RiSE</b> Community</a>
            </h1>
        </div>

        <div class="nav-list">
            <ol>
                <li class="gap-3 flex">
                    <a href="{{ route('home') }}" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-500 hover:-translate-y-1 rounded-lg">Beranda</a>
                    <a href="{{ route('about') }}" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-500 hover:-translate-y-1 rounded-lg">Tentang Kami</a>
<a href="{{ route('about') }}#visi-misi" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-500 hover:-translate-y-1 rounded-lg">Visi & Misi</a>
                </li>
            </ol>
        </div>
            
        <div class="nav-daftar">
            <h2 class="px-4 py-2 transition duration-300 ease-in-out hover:bg-green-500 hover:-translate-y-1 rounded-lg">
                <a href="{{ route('auth.join') }}" class="">Daftar Sekarang!</a>
            </h2>
        </div>
    </div>
</nav>