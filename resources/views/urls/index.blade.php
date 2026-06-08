@extends('layouts.app')

@section('content')

<div class="container py-4">

<div class="card">

    <div class="card-header">
        All URLs
    </div>

    <table class="table table-striped mb-0">

        <thead>
            <tr>
                <th>Code</th>
                <th>Long URL</th>
                <th>Visits</th>
                <th>User</th>
                <th>Company</th>
            </tr>
        </thead>

        <tbody>

            @foreach($urls as $url)

            <tr>
                <td>
                    <a href="{{ url('/s/'.$url->code) }}"
                       target="_blank">
                        {{ $url->code }}
                    </a>
                </td>

                <td>
                    {{ \Illuminate\Support\Str::limit($url->long_url,60) }}
                </td>

                <td>{{ $url->visits }}</td>

                <td>{{ $url->user->name }}</td>

                <td>{{ $url->company->name }}</td>
            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="card-footer">
        {{ $urls->links() }}
    </div>

</div>


</div>
@endsection
