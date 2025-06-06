{{-- Navbar --}}
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    {{-- Left navbar links --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    {{-- Center navbar brand --}}
    <div class=" d-flex align-items-left">
        <div class="d-flex align-items-left">
            <div class="mx-3">
                <img src="{{ asset('imagenes/Escudo FIE + EJERCITO.png') }}" alt="Escudo FIE" style="height: 50px; width: auto;">
            </div>
            <div class="text-start d-none d-md-block">
                <h5 class="mb-0" style="color: #081E4B; font-weight: 600;">FACULTAD DE INGENIERIA DEL EJERCITO</h5>
                <p class="mb-0" style="color: #3E3A42; font-size: 0.9rem;">Universidad de la Defensa Nacional</p>
            </div>
        </div>
    </div>

    {{-- Right navbar links --}}
    <ul class="navbar-nav ml-auto">
        @auth
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <span>{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    {{-- User image --}}
                    <li class="user-header bg-primary">
                        <p>{{ Auth::user()->name }}</p>
                    </li>
                    {{-- Menu Footer --}}
                    <li class="user-footer">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-default btn-flat float-right">
                                <i class="fa fa-fw fa-power-off"></i>
                                Cerrar sesión
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        @endauth
    </ul>
</nav>
