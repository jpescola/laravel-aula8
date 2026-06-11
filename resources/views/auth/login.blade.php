@extends('layouts.app')

@section('content')
    <div class="container d-flex justify-content-center align-items-center vh-80">

        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">

            <h4 class="text-center mb-4">Login</h4>

            <form method="POST" action="/login">
                @csrf

                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" placeholder="Digite seu email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="password" class="form-control" placeholder="Digite sua senha" required>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Entrar
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection
