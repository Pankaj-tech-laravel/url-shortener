@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Super Admin Dashboard</h2>

        <a href="{{ route('invitations.create') }}"
            class="btn btn-primary">
            Invite Client Admin
        </a>
        <form action="{{ route('download.create') }}" method="GET">
            <div class="input-group">
                <select name="filter" class="form-select">
                    <option value="">All</option>
                    <option value="today">Today</option>
                    <option value="last_week">Last Week</option>
                    <option value="last_month">Last Month</option>
                </select>

                <button type="submit" class="btn btn-success">
                    Download
                </button>
            </div>
        </form>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            Clients
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Users</th>
                        <th>Total URLs</th>
                        <th>Total visits</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->users_count }}</td>
                        <td>{{ $company->short_urls_count }}</td>
                        <td>{{ $company->total_visits }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No companies found
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
    <a href="{{ route('companies.index') }}"
        class="btn btn-sm btn-primary">
        View All
    </a>
    <div class="card">
        <div class="card-header">
            All Generated URLs
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Short URL</th>
                        <th>Long URL</th>
                        <th>Hits</th>
                        <th>Company</th>
                        <th>Created On</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($shortUrls as $url)
                    <tr>
                        <td>
                            <a href="{{ url('/s/'.$url->code) }}" target="_blank">
                                {{ $url->code }}
                            </a>
                        </td>
                        <td>{{ Str::limit($url->long_url,50) }}</td>
                        <td>{{ $url->visits }}</td>
                        <td>{{ $url->company->name }}</td>
                        <td>{{ $url->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $shortUrls->links() }}
        </div>


    </div>

    <a href="{{ route('urls.index') }}"
        class="btn btn-sm btn-primary">
        View All
    </a>
</div>
@endsection