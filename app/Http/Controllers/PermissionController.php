<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionStoreRequest;
use App\Http\Requests\PermissionUpdateRequest;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Permission::query();

        $q = $request->string('q')->toString();
        if ($q !== '') {
            $query->where('name', 'like', "%{$q}%");
        }

        $permissions = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('permissions.index', [
            'permissions' => $permissions,
            'filters' => $request->only(['q']),
        ]);
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(PermissionStoreRequest $request)
    {
        Permission::create($request->validated());

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission created.');
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', [
            'permission' => $permission,
        ]);
    }

    public function update(PermissionUpdateRequest $request, Permission $permission)
    {
        $permission->update($request->validated());

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission deleted.');
    }
}

