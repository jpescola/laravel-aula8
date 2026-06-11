@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Lista de membros</h2>

    <a href="{{ route('members.create') }}">Novo</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Plano</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $member)
                <tr>
                    <td>
                        @if ($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" class="img-thumbnail member-photo-index">
                        @else
                            <img src="{{ asset('img/default-avatar.jpg') }}" class="img-thumbnail member-photo-index">
                        @endif
                        <a href="{{ route('members.edit', $member->id) }}">
                            {{ $member->firstname }} {{ $member->lastname }}
                        </a>
                    </td>
                    <td>{{ $member->plan->name ?? '-' }}</td>
                    <td>
                        <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#deleteModal" data-id="{{ $member->id }}"
                            data-name="{{ $member->firstname }} {{ $member->lastname }}" title="Excluir este registro">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="paginacao">
        {{ $members->links('pagination::bootstrap-5') }}
    </div>

    <button class="btn btn-outline-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#filtros">
        <i class="bi bi-funnel"></i> Filtros
    </button>

    <div class="collapse mb-3 {{ request()->hasAny(['firstname', 'lastname', 'plan_id']) ? 'show' : '' }}" id="filtros">

        <div class="card card-body">

            <form method="GET" action="{{ route('members.index') }}">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="firstname" class="form-control" placeholder="Nome"
                            value="{{ request('firstname') }}" />
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="lastname" class="form-control" placeholder="Sobrenome"
                            value="{{ request('lastname') }}" />
                    </div>
                    <div class="col-md-4">
                        <select name="plan_id" class="form-select">
                            <option value="">Todos os planos</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}"
                                    {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('members.index') }}" class="btn btn-secondary">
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
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p>Tem certeza que deseja excluir o membro <strong id="memberName"></strong>?</p>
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

                const memberId = button.getAttribute('data-id');
                const memberName = button.getAttribute('data-name');

                const form = document.getElementById('deleteForm');
                form.action = '/members/' + memberId;

                document.getElementById('memberName').textContent = memberName;
            });
        });
    </script>
@endsection
