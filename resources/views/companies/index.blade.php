@extends('layouts.app')

@section('content')

<div class="container py-4">

<div class="card">

    <div class="card-header">
        All Companies
    </div>

    <table class="table table-striped mb-0">

        <thead>
            <tr>
                <th>Company</th>
                <th>Users</th>
                <th>URLs</th>
                <th>Visits</th>
            </tr>
        </thead>

        <tbody>

            @foreach($companies as $company)

            <tr>
                <td>{{ $company->name }}</td>
                <td>{{ $company->users_count }}</td>
                <td>{{ $company->short_urls_count }}</td>
                <td>{{ $company->total_visits }}</td>
            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="card-footer d-flex justify-content-center">
    {{ $companies->links('pagination::bootstrap-5') }}
</div>

</div>


</div>
@endsection
