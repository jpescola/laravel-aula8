@extends('layouts.app')

@section('content')
    <div class="container d-flex justify-content-center align-items-center vh-80">

        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">

            <h4 class="text-center mb-4">Alterar Senha</h4>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Senha atual</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nova senha</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmar nova senha</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success py-2">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Alterar Senha
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection
