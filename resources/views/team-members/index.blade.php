@extends('layouts.app')

@section('content')

<div class="container py-4">

<div class="card">

    <div class="card-header">
        Team Members
    </div>

    <table class="table table-striped mb-0">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>URLs</th>
                <th>Visits</th>
            </tr>
        </thead>

        <tbody>

            @foreach($members as $member)

            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td>{{ $member->role }}</td>
                <td>{{ $member->total_urls }}</td>
                <td>{{ $member->total_visits }}</td>
            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="card-footer">
        {{ $members->links() }}
    </div>

</div>


</div>
@endsection
