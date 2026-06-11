<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()

            ->when(
                $request->name,
                fn($q) =>
                $q->where('name', 'like', "%{$request->name}%")
            )

            ->when(
                $request->email,
                fn($q) =>
                $q->where('email', 'like', "%{$request->email}%")
            )

            ->when(
                $request->role,
                fn($q) =>
                $q->where('role', $request->role)
            )

            ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:user,admin',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create($dados);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuário cadastrado com sucesso.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $dados = $request->validate([
            'name' => 'required|min:3|max:255',

            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],

            'role' => 'required|in:user,admin',

            'password' => 'nullable|min:6|confirmed',
        ]);

        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        $user->update($dados);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuário excluído com sucesso.');
    }
}
