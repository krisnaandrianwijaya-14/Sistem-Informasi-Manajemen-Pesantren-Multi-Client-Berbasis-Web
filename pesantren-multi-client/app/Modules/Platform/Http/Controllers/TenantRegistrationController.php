<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TenantRegistrationController extends Controller
{
    public function create(): View
    {
        return view('platform::public.register-tenant');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:clients,slug',
                'not_in:admin,login,register,logout,forgot-password,reset-password,two-factor-challenge,user,settings,dashboard,up,daftar-pesantren,webhooks',
            ],
            'nsp' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'estimated_students' => ['nullable', 'integer', 'min:1'],
            'pic_name' => ['required', 'string', 'max:255'],
            'pic_position' => ['required', 'string', 'max:100'],
            'pic_phone' => ['required', 'string', 'max:30'],
            'pic_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'slug.unique' => 'Alamat slug portal ini sudah dipakai pesantren lain.',
            'slug.not_in' => 'Alamat slug tidak boleh memakai kata kunci sistem.',
            'pic_email.unique' => 'Email ini sudah terdaftar di sistem.',
        ]);

        DB::transaction(function () use ($validated) {
            $client = Client::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'nsp' => $validated['nsp'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'estimated_students' => $validated['estimated_students'] ?? null,
                'pic_name' => $validated['pic_name'],
                'pic_position' => $validated['pic_position'],
                'pic_phone' => $validated['pic_phone'],
                'pic_email' => $validated['pic_email'],
                'status' => 'pending',
            ]);

            $userData = [
                'name' => $validated['pic_name'],
                'email' => $validated['pic_email'],
                'password' => Hash::make($validated['password']),
            ];

            if (Schema::hasColumn('users', 'role')) {
                $userData['role'] = 'user';
            }

            $user = User::create($userData);

            $client->users()->attach($user->id, [
                'role' => Role::ADMIN_PESANTREN,
            ]);
        });

        return redirect()
            ->route('tenant.register')
            ->with('success', 'Pendaftaran berhasil dikirim! Tim kami akan memverifikasi data pesantren Anda dan mengirimkan pemberitahuan ke email ' . $validated['pic_email'] . '.');
    }
}
