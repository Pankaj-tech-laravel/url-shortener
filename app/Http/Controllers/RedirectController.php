<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;

class RedirectController extends Controller
{
    public function __invoke(string $code)
    {
        $short = ShortUrl::where('code', $code)->firstOrFail();
        $short->increment('visits');
        return redirect()->away($short->long_url, 302);
    }
}
