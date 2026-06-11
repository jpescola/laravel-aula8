<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <img src="{{ asset('img/ifsp.jpg') }}" alt="Logo" width="100">

        <div>
            <a class="btn btn-outline-light me-2" href="/">Home</a>
            <a class="btn btn-outline-light me-2" href="{{ route('members.index') }}">Membros</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a class="btn btn-outline-light me-2" href="{{ route('users.index') }}">Usuários</a>
                @endif
            @endauth
        </div>

        @auth
            <div class="d-flex align-items-center gap-2">
                <span class="text-white">
                    <i class="bi bi-person-circle"></i>
                    <strong>
                        <a href="/password" class="text-white">{{ auth()->user()->name }}</a>
                    </strong>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        Sair
                    </button>
                </form>

            </div>
        @endauth

    </div>
</nav>


