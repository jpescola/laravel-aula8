@extends('layouts.app')

@section('content')

    <h2>Cadastrando usuário</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('users._form')

        <button type="submit" class="btn btn-primary">
            Cadastrar
        </button>

    </form>

@endsection

