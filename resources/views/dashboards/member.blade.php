@extends('layouts.app')

@section('content')

<div class="container py-4">

<h2 class="mb-4">Member Dashboard</h2>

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

<div class="card">
    <div class="card-header">
        My URLs
    </div>

    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Long URL</th>
                <th>Hits</th>
                <th>Created On</th>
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
                    <td>{{ $url->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="card-footer">
        {{ $shortUrls->links() }}
    </div>
</div>

</div>
@endsection
