<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Super Admin Dashboard
        if ($user->isSuperAdmin()) {

            $companies = Company::withCount('users')
                ->withCount('shortUrls')
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($company) {

                    $company->total_visits =
                        $company->shortUrls()->sum('visits');

                    return $company;
                });

            $shortUrls = ShortUrl::with([
                'user',
                'company'
            ])
                ->latest()
                ->paginate(5);

            return view(
                'dashboards.super-admin',
                compact(
                    'companies',
                    'shortUrls'
                )
            );
        }

        //Admin Dashboard
        if ($user->isAdmin()) {

            $shortUrls = ShortUrl::with([
                'user',
                'company'
            ])
                ->where('company_id', $user->company_id)
                ->latest()
                ->paginate(5);

            $teamMembers = User::withCount('shortUrls')
                ->where('company_id', $user->company_id)
                ->latest()
                ->paginate(1);

            $teamMembers->getCollection()->transform(function ($member) {

                $member->total_urls = $member->short_urls_count;

                $member->total_visits = ShortUrl::where(
                    'user_id',
                    $member->id
                )->sum('visits');

                return $member;
            });

            return view(
                'dashboards.admin',
                compact(
                    'shortUrls',
                    'teamMembers'
                )
            );
        }

        //Member Dashboard
        $shortUrls = ShortUrl::where(
            'user_id',
            auth()->id()
        )
            ->latest()
            ->paginate(5);

        return view(
            'dashboards.member',
            compact('shortUrls')
        );
    }
}