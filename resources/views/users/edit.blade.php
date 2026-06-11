@extends('layouts.app')

@section('content')

    <h2>Editando usuário</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')
        @include('users._form')

        <button type="submit" class="btn btn-primary">
            Atualizar
        </button>

    </form>

@endsection

