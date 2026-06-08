<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ShortUrlsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $urls;

    public function __construct($urls)
    {
        $this->urls = $urls;
    }

    public function collection()
    {
        return $this->urls;
    }

    public function headings(): array
    {
        return [
            'Short Code',
            'Long URL',
            'Visits',
            'Created By',
            'Company',
            'Created At'
        ];
    }

    public function map($url): array
    {
        return [
            $url->code,
            $url->long_url,
            $url->visits,
            $url->user?->name,
            $url->company?->name,
            $url->created_at->format('Y-m-d H:i:s'),
        ];
    }
}