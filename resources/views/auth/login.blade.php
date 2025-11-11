@extends('layouts.master-mini')

@section('content')
<div class="content-wrapper d-flex align-items-center justify-content-center auth theme-one" style="background-image: url({{ url('assets/images/auth/login_1.jpg') }}); background-size: cover;">
  <div class="row w-100">
    <div class="col-lg-4 mx-auto">
      <div class="auto-form-wrapper">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username / Email -->
            <div class="form-group">
                <label class="label">Username</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required autofocus>
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                    </div>
                </div>
                @error('email')
                    <span class="text-danger mt-1 d-block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control" placeholder="*********" required>
                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="mdi mdi-check-circle-outline"></i>
                        </span>
                    </div>
                </div>
                @error('password')
                    <span class="text-danger mt-1 d-block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-group d-flex justify-content-between">
                <div class="form-check form-check-flat mt-0">
                    <label class="form-check-label">
                        <input type="checkbox" class="form-check-input" name="remember" {{ old('remember') ? 'checked' : '' }}> Keep me signed in
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-small forgot-password text-black">Forgot Password</a>
                @endif
            </div>

            <!-- Login Button -->
            <div class="form-group">
                <button type="submit" class="btn btn-primary submit-btn btn-block">Login</button>
            </div>

            <!-- Optional Google Login -->
            <div class="form-group">
                <button type="button" class="btn btn-block g-login">
                    <img class="mr-3" src="{{ url('assets/images/file-icons/icon-google.svg') }}" alt="">Log in with Google
                </button>
            </div>

            <!-- Register Link -->
            <div class="text-block text-center my-3">
                <span class="text-small font-weight-semibold">Not a member ?</span>
                <a href="#" class="text-black text-small">Create new account</a>
            </div>
        </form>
      </div>

      <!-- Footer -->
      <ul class="auth-footer">
        <li><a href="#">Conditions</a></li>
        <li><a href="#">Help</a></li>
        <li><a href="#">Terms</a></li>
      </ul>
    
    </div>
  </div>
</div>
@endsection
