<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('name')->paginate(20);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'employee_number' => 'nullable|string|max:30',
            'nip' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $client = $request->route('client');
        $clientId = $client instanceof \App\Models\Client
            ? $client->id
            : DB::table('clients')->where('slug', (string) $client)->value('id');

        if (! $clientId) {
            $clientId = 1;
        }

        $code = $validated['employee_number'] ?? $validated['nip'] ?? null;
        $data = [
            'client_id' => $clientId,
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'status' => 'active',
        ];

        if (Schema::hasColumn('teachers', 'employee_number')) {
            $data['employee_number'] = $code;
        }
        if (Schema::hasColumn('teachers', 'nip')) {
            $data['nip'] = $validated['nip'] ?? $code;
        }
        if (Schema::hasColumn('teachers', 'email')) {
            $data['email'] = $validated['email'] ?? null;
        }
        if (Schema::hasColumn('teachers', 'specialization')) {
            $data['specialization'] = $validated['specialization'] ?? null;
        }
        if (! empty($validated['user_id']) && Schema::hasColumn('teachers', 'user_id')) {
            $data['user_id'] = $validated['user_id'];
        }

        Teacher::create($data);

        return redirect(client_route('client.admin.teachers.index'))
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(...$args)
    {
        $id = end($args);
        $teacher = Teacher::findOrFail($id);
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, ...$args)
    {
        $id = end($args);
        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'employee_number' => 'nullable|string|max:30',
            'nip' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
            'status_note' => 'nullable|string|max:500',
        ]);

        $code = $validated['nip'] ?? $validated['employee_number'] ?? ($teacher->nip ?? $teacher->employee_number);
        $data = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
        ];

        if (! empty($validated['status'])) {
            $data['status'] = $validated['status'];
        }
        if (Schema::hasColumn('teachers', 'employee_number')) {
            $data['employee_number'] = $code;
        }
        if (Schema::hasColumn('teachers', 'nip')) {
            $data['nip'] = $code;
        }
        if (Schema::hasColumn('teachers', 'email')) {
            $data['email'] = $validated['email'] ?? null;
        }
        if (Schema::hasColumn('teachers', 'specialization')) {
            $data['specialization'] = $validated['specialization'] ?? null;
        }

        $teacher->update($data);

        return redirect(client_route('client.admin.teachers.index'))
            ->with('success', 'Data guru diperbarui.');
    }

    public function destroy(...$args)
    {
        $id = end($args);
        Teacher::findOrFail($id)->delete();
        return redirect(client_route('client.admin.teachers.index'))
            ->with('success', 'Guru dihapus.');
    }
}