@extends('layouts.app')

@section('content')
<div class="container py-4">
  <h3>Send Invitation</h3>

  @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

  <form method="POST" action="{{ route('invitations.store') }}" class="card p-3">
    @csrf
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email') }}">
      @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Role</label>
      <select name="role" class="form-select">
        @if(auth()->user()->isSuperAdmin())
          <option value="Admin" @selected(old('role')==='Admin')>Admin</option>
        @else
          <option value="Admin" @selected(old('role')==='Admin')>Admin</option>
          <option value="Member" @selected(old('role')==='Member')>Member</option>
        @endif
      </select>
      @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    @if(auth()->user()->isSuperAdmin())
      <div class="mb-3">
        <label class="form-label">Company Name (optional)</label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" placeholder="Will create a new company">
      </div>
    @else
      <div class="mb-3">
        <label class="form-label">Company</label>
        <input type="text" class="form-control" value="{{ auth()->user()->company?->name }}" disabled>
      </div>
    @endif

    <button class="btn btn-primary">Send Invitation</button>
  </form>
</div>
@endsection
