<h5 class="section-title">Profile Information</h5>
<p class="section-subtitle">Update your account's profile information and email address.</p>

{{-- Send email verification --}}
<form id="send-verification" method="POST" action="{{ route('verification.send') }}">
    @csrf
</form>

{{-- Profile form --}}
<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')

    {{-- Name --}}
    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Name</label>
        <input type="text" name="name" id="name"
               class="form-control"
               required
               value="{{ old('name', $user->name) }}">
        @error('name')
        <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Email</label>
        <input type="email" name="email" id="email"
               class="form-control"
               required
               value="{{ old('email', $user->email) }}">

        @error('email')
        <div class="text-danger small">{{ $message }}</div>
        @enderror

        {{-- Verification Notice --}}
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <div class="mt-2">
            <p class="small text-warning">Your email address is unverified.</p>

            <button form="send-verification"
                    class="btn btn-sm neon-pill np-1">
                Resend Verification Email
            </button>

            @if (session('status') === 'verification-link-sent')
                <p class="text-success small mt-2">A new verification link has been sent.</p>
            @endif
        </div>
        @endif
    </div>

    {{-- Save --}}
    <button class="btn-sm neon-pill np-1 ">Save</button>

    @if(session('status') === 'profile-updated')
        <span class="text-success small ms-2">Saved.</span>
    @endif

</form>
