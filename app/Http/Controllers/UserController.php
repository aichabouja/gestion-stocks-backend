<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private array $messages = [
        'required' => 'Veuillez remplir tous les champs.',
        'username.unique' => "Ce nom d'utilisateur est déjà utilisé.",
        'email.unique' => 'Cette adresse email est déjà utilisée.',
        'email.email' => 'Veuillez saisir une adresse email valide.',
        'password.min' => 'Le mot de passe doit contenir au moins 7 caractères.',
    ];

    public function index()
    {
        return UserResource::collection(User::orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:7',
            'role' => ['required', Rule::in(['Administrateur', 'Gestionnaire'])],
            'status' => ['required', Rule::in(['Actif', 'Inactif'])],
        ], $this->messages);

        $data['name'] = $data['name'] ?? $data['username'];

        $user = User::create($data);

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'username' => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:7',
            'role' => ['required', Rule::in(['Administrateur', 'Gestionnaire'])],
            'status' => ['required', Rule::in(['Actif', 'Inactif'])],
        ], $this->messages);

        if ($user->id === $request->user()->id
            && ($data['role'] !== 'Administrateur' || $data['status'] !== 'Actif')) {
            return response()->json([
                'message' => 'Vous ne pouvez pas retirer votre propre rôle administrateur ni désactiver votre compte.',
            ], 422);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['name'] = $data['name'] ?? $user->name;

        $user->update($data);

        return new UserResource($user);
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}
