<h5 class="section-title">Update Password</h5>
<p class="section-subtitle">Ensure your account uses a long, secure password.</p>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    {{-- Current Password --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Current Password</label>
        <input type="password" name="current_password" class="form-control">
        <div class="text-danger small">
            {{ $errors->updatePassword->first('current_password') }}
        </div>
    </div>

    {{-- New Password --}}
    <div class="mb-3">
        <label class="form-label fw-bold">New Password</label>
        <input type="password" name="password" class="form-control">
        <div class="text-danger small">
            {{ $errors->updatePassword->first('password') }}
        </div>
    </div>

    {{-- Confirm Password --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
        <div class="text-danger small">
            {{ $errors->updatePassword->first('password_confirmation') }}
        </div>
    </div>

    <button class="btn-sm neon-pill np-1 ">Save</button>

    @if (session('status') === 'password-updated')
        <span class="text-success small ms-2">Saved.</span>
    @endif

</form>
