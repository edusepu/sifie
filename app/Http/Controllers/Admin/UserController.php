<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      /*   $user = Auth::user();

        // Obtén los roles y permisos del usuario
        $roles = $user->getRoleNames();
        $permissions = $user->getAllPermissions(); */

        // Dump de roles y permisos
       /*  dump('Roles:', $roles);
        dump('Permisos:', $permissions); */
        $usuarios = User::all();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = User::find($id);
        $roles = Role::all();

        $titulo = 'Asignar Roles';
        $vista = "admin.usuarios.edit";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = User::find($id);
        $usuario->roles()->sync($request->roles);

        return redirect()->route('usuarios.index')->with('info', 'Se asignaron los roles correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
