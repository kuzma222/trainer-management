<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainerStoreRequest;
use App\Http\Requests\TrainerUpdateRequest;
use App\Models\Role;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    public function index(Request $request)
    {
        $query = Trainer::query()->with('role');

        $q = $request->string('q')->toString();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->string('role_id'));
        }

        $trainers = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('name')->get(['id', 'name']);

        return view('trainers.index', [
            'trainers' => $trainers,
            'roles' => $roles,
            'filters' => $request->only(['q', 'status', 'role_id']),
        ]);
    }

    public function create()
    {
        return view('trainers.create', [
            'roles' => Role::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(TrainerStoreRequest $request)
    {
        Trainer::create($request->validated());

        return redirect()
            ->route('trainers.index')
            ->with('success', 'Trainer created.');
    }

    public function edit(Trainer $trainer)
    {
        return view('trainers.edit', [
            'trainer' => $trainer->load('role'),
            'roles' => Role::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(TrainerUpdateRequest $request, Trainer $trainer)
    {
        $trainer->update($request->validated());

        return redirect()
            ->route('trainers.index')
            ->with('success', 'Trainer updated.');
    }

    public function destroy(Trainer $trainer)
    {
        $trainer->delete();

        return redirect()
            ->route('trainers.index')
            ->with('success', 'Trainer deleted.');
    }
}

