<div class="mb-3">
    <label>Nome</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>

    @error('name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>E-mail</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>

    @error('email')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Perfil</label>
    <select name="role" class="form-control">
        <option value="user" {{ old('role', $user->role ?? 'user') == 'user' ? 'selected' : '' }}>
            Usuário
        </option>
        <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>
            Administrador
        </option>
    </select>
</div>

<div class="mb-3">
    <label>Senha</label>
    <input type="password" name="password" class="form-control">

    @isset($user)
        <small class="text-muted">
            Deixe em branco para manter a senha atual.
        </small>
    @endisset

    @error('password')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Confirmar senha</label>
    <input type="password" name="password_confirmation" class="form-control">
</div>
