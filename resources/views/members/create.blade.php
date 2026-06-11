@extends('layouts.app')

@section('content')
    <h2>Novo membro</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data" onsubmit="return validaForm(this)"
        novalidate>
        @csrf
        <div class="mb-3">
            <label>Plano</label>
            <select name="plan_id" class="form-control">
                <option value="">Selecione</option>

                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}">
                        {{ $plan->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Firstname</label>
            <input type="text" name="firstname" placeholder="First Name" value="{{ old('firstname') }}"
                class="form-control" required>
            <div class="invalid-feedback">
                Informe um nome válido
            </div>
            @error('firstname')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label>Lastname</label>
            <input type="text" name="lastname" placeholder="Last Name" value="{{ old('lastname') }}" class="form-control"
                required>
            <div class="invalid-feedback">
                Informe um sobrenome válido
            </div>
            @error('lastname')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" id="photo" name="photo" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Salvar</button>
    </form>
@endsection
