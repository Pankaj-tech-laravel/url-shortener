<?php

namespace App\Http\Controllers;

use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $companies = Company::withCount('users')
            ->withCount('shortUrls')
            ->latest()
            ->paginate(3);

        $companies->getCollection()->transform(function ($company) {

            $company->total_visits =
                $company->shortUrls()->sum('visits');

            return $company;
        });

        return view(
            'companies.index',
            compact('companies')
        );
    }
}
