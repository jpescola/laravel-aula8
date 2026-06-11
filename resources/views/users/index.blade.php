@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Lista de usuários</h2>

    <a href="{{ route('users.create') }}">Novo</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Perfil</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>
                        <a href="{{ route('users.edit', $user->id) }}">
                            {{ $user->name }}
                        </a>
                    </td>

                    <td>{{ $user->email }}</td>

                    <td>
                        @if ($user->role == 'admin')
                            <span class="badge bg-danger">Administrador</span>
                        @else
                            <span class="badge bg-secondary">Usuário</span>
                        @endif
                    </td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#deleteModal" data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                            title="Excluir este usuário">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="paginacao">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>

    <button class="btn btn-outline-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#filtros">
        <i class="bi bi-funnel"></i> Filtros
    </button>

    <div class="collapse mb-3 {{ request()->hasAny(['name', 'email', 'role']) ? 'show' : '' }}" id="filtros">

        <div class="card card-body">

            <form method="GET" action="{{ route('users.index') }}">

                <div class="row g-2">

                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Nome"
                            value="{{ request('name') }}">
                    </div>

                    <div class="col-md-4">
                        <input type="text" name="email" class="form-control" placeholder="E-mail"
                            value="{{ request('email') }}">
                    </div>

                    <div class="col-md-4">
                        <select name="role" class="form-select">
                            <option value="">Todos os perfis</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>
                                Administrador
                            </option>
                            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>
                                Usuário
                            </option>
                        </select>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filtrar
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Confirmar Exclusão
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">
                    <p>
                        Tem certeza que deseja excluir o usuário
                        <strong id="userName"></strong>?
                    </p>
                </div>
                <div class="modal-footer">
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-danger">
                            Sim, excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('deleteModal');
            modal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const userId = button.getAttribute('data-id');
                const userName = button.getAttribute('data-name');
                document.getElementById('userName').textContent = userName;
                document.getElementById('deleteForm').action =
                    '/users/' + userId;
            });
        });
    </script>
@endsection
