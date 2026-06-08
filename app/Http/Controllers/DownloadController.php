<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use App\Mail\ExportShortUrlsMail;
use Illuminate\Support\Facades\Mail;
class DownloadController extends Controller
{
    public function create(Request $request)
    {
        $user = auth()->user();
        $query = ShortUrl::with(['user', 'company']);

        // Role-based filtering
        if ($user->isAdmin()) {
            $query->where('company_id', $user->company_id);
        }

        if ($user->isMember()) {
            $query->where('user_id', $user->id);
        }

        // Date filter
        switch ($request->filter) {
            case 'today':
                $query->whereDate('created_at', today());
                break;

            case 'last_week':
                $query->where('created_at', '>=', now()->subDays(7));
                break;

            case 'last_month':
                $query->whereBetween('created_at', [
                    now()->subMonth()->startOfMonth(),
                    now()->subMonth()->endOfMonth()
                ]);
                break;
        }

        $urls = $query->latest()->get();

        // Render the HTML string from our blade view
        $htmlContent = view('exports.short_urls', compact('urls'))->render();
        
        // Convert encoding safely so Excel opens special characters cleanly
        $excelContent = mb_convert_encoding($htmlContent, 'Windows-1252', 'UTF-8');

        // Send email
        Mail::to(auth()->user()->email)
            ->send(new ExportShortUrlsMail($excelContent));

        // Force browser download as a native legacy .xls file
        return response($excelContent, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="short_urls.xls"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}