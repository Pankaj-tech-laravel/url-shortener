<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ShortUrl;

class TeamMemberController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        abort_unless($user->isAdmin(), 403);

        $members = User::where(
                'company_id',
                $user->company_id
            )
            ->paginate(10);

        $members->getCollection()->transform(function ($member) {

            $member->total_urls =
                ShortUrl::where(
                    'user_id',
                    $member->id
                )->count();

            $member->total_visits =
                ShortUrl::where(
                    'user_id',
                    $member->id
                )->sum('visits');

            return $member;
        });

        return view(
            'team-members.index',
            compact('members')
        );
    }
}
