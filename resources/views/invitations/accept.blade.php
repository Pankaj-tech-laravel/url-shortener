<x-guest-layout>
    <div class="container py-4" style="max-width:560px">
        <div class="card p-4">
            <h4 class="mb-3">Accept Invitation</h4>

            <p>
                Invited as <strong>{{ $inv->role }}</strong> to
                <strong>{{ $inv->company?->name ?? 'a new company' }}</strong>
                with email <strong>{{ $inv->email }}</strong>.
            </p>

            <form method="POST" action="{{ route('invitations.complete', $inv->token) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input name="name" class="form-control" value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>

                <button class="btn btn-primary w-100">Create Account</button>
            </form>
        </div>
    </div>
</x-guest-layout>