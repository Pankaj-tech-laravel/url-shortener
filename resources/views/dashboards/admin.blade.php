@extends('layouts.app')

@section('content')

<div class="container py-4">

<div class="d-flex justify-content-between mb-4">
    <h2>Company Admin Dashboard</h2>

    <div class="d-flex gap-2">

        <a href="{{ route('invitations.create') }}"
           class="btn btn-primary">
            Invite Team Member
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
</div>

<div class="card mb-4">
    <div class="card-header">
        Generate Short URL
    </div>

    <div class="card-body">
        <form action="{{ route('short-urls.store') }}"
              method="POST">
            @csrf

            <div class="row">
                <div class="col-md-10">
                    <input type="url"
                           name="long_url"
                           class="form-control"
                           placeholder="https://example.com">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-success w-100">
                        Generate
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        Company URLs
    </div>

    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Long URL</th>
                <th>Hits</th>
                <th>Created By</th>
                <th>Created</th>
            </tr>
        </thead>

        <tbody>
            @foreach($shortUrls as $url)
                <tr>
                    <td><a href="{{ url('/s/'.$url->code) }}" target="_blank">
                                {{ $url->code }}
                            </a></td>
                    <!-- <td>{{ $url->code }}</td> -->
                    <td>{{ Str::limit($url->long_url,50) }}</td>
                    <td>{{ $url->visits }}</td>
                    <td>{{ $url->user->name }}</td>
                    <td>{{ $url->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="card-footer">
        {{ $shortUrls->links() }}
    </div>
</div>

<div class="card">
    <div class="card-header">
        Team Members
    </div>

    <table class="table table-bordered mb-0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Total URLs</th>
                <th>Total Hits</th>
            </tr>
        </thead>

        <tbody>
            @foreach($teamMembers as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ ucfirst($member->role) }}</td>
                    <td>{{ $member->total_urls }}</td>
                    <td>{{ $member->total_visits }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card-footer">
            {{ $shortUrls->links() }}
        </div>
        

</div>
@endsection
