<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<table>
    <thead>
        <tr>
            <th style="font-weight: bold; background-color: #e2e2e2;">Short Code</th>
            <th style="font-weight: bold; background-color: #e2e2e2;">Long URL</th>
            <th style="font-weight: bold; background-color: #e2e2e2;">Visits</th>
            <th style="font-weight: bold; background-color: #e2e2e2;">Created By</th>
            <th style="font-weight: bold; background-color: #e2e2e2;">Company</th>
            <th style="font-weight: bold; background-color: #e2e2e2;">Created At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($urls as $url)
            <tr>
                <td>{{ $url->code }}</td>
                <td>{{ $url->long_url }}</td>
                <td>{{ $url->visits }}</td>
                <td>{{ $url->user?->name }}</td>
                <td>{{ $url->company?->name }}</td>
                <td>{{ $url->created_at->format('Y-m-d H:i:s') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>