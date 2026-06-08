<?php

namespace App\Http\Controllers;

use App\Mail\InvitationMail;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function create()
    {
        $this->authorize('invite', Invitation::class);
        return view('invitations.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $this->authorize('invite', Invitation::class);
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'role'  => ['required', 'in:Admin,Member'],
            'company_name' => ['nullable', 'string', 'max:255'],
        ]);

        $role = $request->role;

        // SuperAdmin creates new company ONLY when inviting Admin
        if ($user->isSuperAdmin()) {

            if ($role !== 'Admin') {
                return back()->withErrors([
                    'role' => 'SuperAdmin can only invite Admins'
                ]);
            }

            $company = Company::create([
                'name' => $request->company_name
                    ?? 'Company ' . Str::upper(Str::random(5)),
            ]);
        } else {
            $company = $user->company;

            if (!$company) {
                return back()->withErrors([
                    'company' => 'User does not belong to a company'
                ]);
            }
        }

        $inv = Invitation::create([
            'email' => $request->email,
            'role' => $role,
            'company_id' => $company->id,
            'inviter_id' => $user->id,
            'token' => Str::random(40),
        ]);

        Mail::to($inv->email)->send(new InvitationMail($inv));

        return redirect()->route('dashboard')
            ->with('status', 'Invitation sent.');
    }

    public function accept(string $token)
    {
        $inv = Invitation::where('token', $token)->firstOrFail();
        if ($inv->isAccepted()) {
            return redirect()->route('login')->with('status', 'Invitation already accepted.');
        }
        return view('invitations.accept', compact('inv'));
    }

    public function complete(Request $request, string $token)
    {
        $inv = Invitation::where('token', $token)->firstOrFail();

        if ($inv->accepted_at) {
            return redirect()->route('login')
                ->with('status', 'Invitation already accepted.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $inv->email,
            'password' => bcrypt($data['password']),
            'role' => $inv->role,
            'company_id' => $inv->company_id,
        ]);

        $inv->update([
            'accepted_at' => now()
        ]);

        return redirect()->route('login')
            ->with('status', 'Account created successfully.');
    }
}
