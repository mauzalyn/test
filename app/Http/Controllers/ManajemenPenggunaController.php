<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;

class ManajemenPenggunaController extends CrudController
{
    protected string $model = User::class;
    protected string $route = 'pengguna';
    protected string $title = 'Pengguna';
    protected string $view = 'pengguna.index';

    protected function fields(?int $id = null): array
    {
        return [
            'name' => ['Nama', 'text', 'required|string|max:255'],
            'email' => ['Email', 'email', 'required|email|unique:users,email,'.$id],
            'password' => ['Password', 'password', ($id ? 'nullable' : 'required').'|min:8'],
            'role_id' => ['Role', 'select', 'required|exists:roles,id', Role::pluck('nama', 'id')],
        ];
    }
}
