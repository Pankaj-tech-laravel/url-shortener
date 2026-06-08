<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        $this->authorize('create', ShortUrl::class);

        $request->validate([
            'long_url' => ['required','url','max:2048'],
        ]);

        $code = $this->uniqueCode();

        ShortUrl::create([
            'code' => $code,
            'long_url' => $request->long_url,
            'user_id' => $user->id,
            'company_id' => $user->company_id,
        ]);

        return back()->with('status', 'Short URL created: '.url('/s/'.$code));
    }

    private function uniqueCode(): string
    {
        do {
            $code = Str::random(7);
        } while (ShortUrl::where('code', $code)->exists());
        return $code;
    }
}
