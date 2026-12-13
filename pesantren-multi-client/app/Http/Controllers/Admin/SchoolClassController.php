<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\SchoolClass;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolClassController extends Controller
{
public function index()
{
    $classes = SchoolClass::withoutGlobalScopes()->orderBy('name')->paginate(20);
    return view('admin.classes.index', compact('classes'));
}

public function create()
{
    return view('admin.classes.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'level' => 'nullable|string|max:100',
        'academic_year' => 'nullable|string|max:50',
    ]);

    $client = $request->route('client');
    $clientId = $client instanceof Client
        ? $client->id
        : DB::table('clients')->where('slug', (string) $client)->value('id');

    if (! $clientId) {
        $clientId = 1;
    }

    $validated['client_id'] = $clientId;
    $validated['academic_year'] = ! empty($validated['academic_year'])
        ? $validated['academic_year']
        : '2026/2027';

    SchoolClass::create($validated);

    return redirect(client_route('client.admin.classes.index'))
        ->with('success', 'Kelas ditambahkan.');
}

public function show(...$args)
{
    $id = end($args);
    $class = SchoolClass::withoutGlobalScopes()->findOrFail($id);
    $students = DB::table('students')
        ->where('class_id', $class->id)
        ->orderBy('name')
        ->get();

    return view('admin.classes.show', compact('class', 'students'));
}

public function edit(...$args)
{
    $id = end($args);
    $class = SchoolClass::withoutGlobalScopes()->findOrFail($id);

    return view('admin.classes.edit', compact('class'));
}

public function update(Request $request, ...$args)
{
    $id = end($args);
    $class = SchoolClass::withoutGlobalScopes()->findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'level' => 'nullable|string|max:100',
        'academic_year' => 'nullable|string|max:50',
    ]);

    if (empty($validated['academic_year'])) {
        $validated['academic_year'] = $class->academic_year ?: '2026/2027';
    }

    $class->update($validated);

    return redirect(client_route('client.admin.classes.index'))
        ->with('success', 'Kelas diperbarui.');
}

public function destroy(...$args)
{
    $id = end($args);

    try {
        SchoolClass::withoutGlobalScopes()->findOrFail($id)->delete();

        return redirect(client_route('client.admin.classes.index'))
            ->with('success', 'Kelas dihapus.');
    } catch (QueryException $e) {
        return redirect(client_route('client.admin.classes.index'))
            ->with('error', 'Kelas tidak dapat dihapus karena masih digunakan pada data santri.');
    }
}
}
