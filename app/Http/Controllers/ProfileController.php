<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ], [
            'username.unique' => "Ce nom d'utilisateur est déjà utilisé.",
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'required' => 'Veuillez remplir tous les champs.',
        ]);

        $user->update($data);

        return new UserResource($user);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'currentPassword' => 'required|string',
            'password' => 'required|string|min:6',
        ], [
            'required' => 'Veuillez remplir tous les champs.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 6 caractères.',
        ]);

        if (! Hash::check($data['currentPassword'], $user->password)) {
            return response()->json(['message' => 'Le mot de passe actuel est incorrect.'], 422);
        }

        $user->update(['password' => $data['password']]);

        return response()->json(['message' => 'Mot de passe modifié.']);
    }
}
