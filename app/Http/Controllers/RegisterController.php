<?php

namespace App\Http\Controllers;

use App\Mail\SendInvitation;
use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'organization_name' => 'required|string|max:255',
            'organization_description' => 'nullable|string',
        ],[
            'firstname.required' => __('validation.custom.firstname.required'),
            'firstname.string' => __('validation.custom.firstname.string'),

            'lastname.required' => __('validation.custom.lastname.required'),
            'lastname.string' => __('validation.custom.lastname.string'),

            'email.required' => __('validation.custom.email.required'),
            'email.email' => __('validation.custom.email.email'),
            'email.unique' => __('validation.custom.email.unique'),

            'organization_name.required' => __('validation.custom.organization_name.required'),
            'organization_name.string' => __('validation.custom.organization_name.string'),

            'organization_description.string' => __('validation.custom.organization_description.string'),
        ]);

        $organization = Organization::create([
            'name' => $validated['organization_name'],
            'description' => $validated['organization_description'] ?? null,
            'pages' => [],
        ]);

        $userName = $validated['firstname'] . ' ' . $validated['lastname'];

        $user = User::create([
            'name' => $userName,
            'email' => $validated['email'],
            'email_verified_at' => null,
            'current_organization_id' => $organization->id,
            'default_organization_id' => $organization->id,
            'password' => Hash::make(Str::password()),
            'remember_token' => Str::random(10),
        ]);

        $role = Role::create([
            'reference' => 'admin',
            'name' => 'Administrator',
            'organization_id' => $organization->id,
        ]);

        OrganizationUser::create([
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'role_id' => $role->id,
        ]);

        $mail = new SendInvitation($user, Password::createToken($user));

        Mail::to($user->email)->send($mail);

        return redirect()->route('dashboard');
    }

    public function new(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_description' => 'nullable|string',
        ]);

        $organization = Organization::create([
            'name' => $validated['organization_name'],
            'description' => $validated['organization_description'] ?? null,
            'pages' => [],
        ]);

        $user = auth()->user();

        $user->current_organization_id = $organization->id;
        $user->save();

        $role = Role::create([
            'reference' => 'admin',
            'name' => 'Administrator',
            'organization_id' => $organization->id,
        ]);

        OrganizationUser::create([
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'role_id' => $role->id,
        ]);

        return redirect()
            ->route('login')
            ->with('success', "L’organisation a bien été créée et vous avez été ajouté comme administrateur.");
    }
}
