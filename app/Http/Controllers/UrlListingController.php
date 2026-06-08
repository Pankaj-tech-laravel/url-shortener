<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;

class UrlListingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {

            $urls = ShortUrl::with([
                'user',
                'company'
            ])
            ->latest()
            ->paginate(3);

        } elseif ($user->isAdmin()) {

            $urls = ShortUrl::with([
                'user',
                'company'
            ])
            ->where(
                'company_id',
                $user->company_id
            )
            ->latest()
            ->paginate(3);

        } else {

            $urls = ShortUrl::with([
                'user',
                'company'
            ])
            ->where(
                'user_id',
                $user->id
            )
            ->latest()
            ->paginate(3);
        }

        return view(
            'urls.index',
            compact('urls')
        );
    }
}
