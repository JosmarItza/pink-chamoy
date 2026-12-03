<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

use Inertia\Inertia;

class viewDataUsersCtrl extends Controller
{
    public function index ()
    {
        $admins = User::with('role')->whereHas('role', function ($query) {
            $query->where('slug', 'admin');
        })->get();
        $empleados = User::with('role')->whereHas('role', function ($query) {
            $query->where('slug', 'empleado');
        })->get();
        $superAdmin = User::with('role')->whereHas('role', function($query) {
            $query->where('slug', 'superadmin');
        })->get();
        $roles = Role::all();

        return Inertia::render('Usuarios/Index', [
            'admins' => $admins,
            'empleados' => $empleados,
            'roles' => $roles,
            'superAdmin' => $superAdmin,
        ]);
    }
}
