
<nav class="justify-items-center mb-6">
    <div class="navbar flex justify-between w-5/6 py-2 px-3 items-center backdrop-blur-md">
        <div class="nav-head">
            <h1>
                <a href="{{ url('/admin/dashboard') }}" class="text-xl"><b class="text-2xl text-yellow-500">RiSE</b> Community</a>
            </h1>
        </div>

        <div class="nav-container flex gap-2 items-center">
            <div class="nav-list">
                <ol>
                    <li class="gap-3 flex">
                        <a href="{{ url('/admin/dashboard') }}" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-rise hover:-translate-y-1 rounded-lg">Beranda</a>
                        <a href="" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-rise hover:-translate-y-1 rounded-lg">Tentang Kami</a>
                        <a href="" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-rise hover:-translate-y-1 rounded-lg">Visi & Misi</a>
                    </li>
                </ol>
            </div>

            <div class="shape">
                <p class="text-opacity-50 text-yellow-rise ">|</p>
            </div>
    
            <div class="nav-admin">
                <ol>
                    <li class="gap-3 flex">
                        <a href="{{ url('admin/join/view') }}" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-rise hover:-translate-y-1 rounded-lg">Pendaftar</a>
                        <a href="{{ url('admin/divisi') }}" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-rise hover:-translate-y-1 rounded-lg">Anggota</a>
                        <a href="{{ url('admin/galleries') }}" class="px-4 py-2 transition duration-300 ease-in-out hover:bg-yellow-rise hover:-translate-y-1 rounded-lg">Galeri</a>
                    </li>
                </ol>
            </div>
                
            <form action="{{ route('auth.logout') }}" method="post">
                <div class="nav-logout">
                    <h2 class="px-4 py-2 transition duration-300 ease-in-out hover:bg-red-500 hover:-translate-y-1 rounded-lg hover:text-white cursor-pointer">
                        <button type="submit" class="cursor-pointer">Logout</button>
                    </h2>
                </div>
            </form>
        </div>

    </div>
</nav>