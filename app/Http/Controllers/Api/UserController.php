<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::with('role')->get())
            ->additional(['meta' => 'Usuaris mostrats correctament']);
    }

    public function show(User $user)
    {
        return (new UserResource($user->load('role', 'categories')))
            ->additional(['meta' => 'Usuari mostrat correctament']);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        if (isset($data['role'])) {
            $data['role_id'] = Role::where('name', $data['role'])->value('id');
            unset($data['role']);
        }
        $user->update($data);

        return (new UserResource($user->load('role')))
            ->additional(['meta' => 'Usuari actualitzat correctament']);
    }

    public function destroy(User $user)
    {
        $user->status = 'n';
        $user->save();
        $user->tokens()->delete();

        return response()->json(['meta' => 'Usuari donat de baixa correctament']);
    }
}
