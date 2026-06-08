@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Dashboard</h3>
        <div>
          @if($user->isSuperAdmin() || $user->isAdmin())
            <a class="btn btn-outline-secondary" href="{{ route('invitations.create') }}">Invite</a>
          @endif
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if(!$user->isSuperAdmin())
    <div class="card mb-4">
        <div class="card-header">Generate Short URL</div>
        <div class="card-body">
            <form method="POST" action="{{ route('short-urls.store') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-10">
                        <input type="url" name="long_url" class="form-control" placeholder="[example.com](https://example.com/very/long/url)" value="{{ old('long_url') }}">
                        @error('long_url')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-2">
                        <button class="btn btn-primary w-100">Generate</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            @if($user->isSuperAdmin()) All Short URLs
            @elseif($user->isAdmin()) Company Short URLs
            @else My Short URLs
            @endif
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Long URL</th>
                        <th>Creator</th>
                        <th>Company</th>
                        <th>Visits</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shortUrls as $s)
                    <tr>
                        <td><a href="{{ url('/s/'.$s->code) }}" target="_blank">{{ $s->code }}</a></td>
                        <td class="text-truncate" style="max-width: 420px;"><a href="{{ $s->long_url }}" target="_blank">{{ $s->long_url }}</a></td>
                        <td>{{ $s->user->name }}</td>
                        <td>{{ $s->company->name }}</td>
                        <td>{{ $s->visits }}</td>
                        <td>{{ $s->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center p-4">No URLs yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $shortUrls->links() }}
        </div>
    </div>
</div>
@endsection