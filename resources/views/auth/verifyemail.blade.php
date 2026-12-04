@extends('layouts.website.main')

@section('content')
    <div class="container pb-5" style="padding-top: 6rem;">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="h4">Verify your email</h1>
                        <p>Enter the verification code for {{ auth()->user()->email }}.</p>

                        @if(session('verification_email_sent') === true)
                            <p class="alert alert-success" role="status">Verification email sent. Check your inbox and spam folder.</p>
                        @elseif(session('verification_email_sent') === false)
                            <p class="alert alert-warning" role="alert">We couldn’t send your verification email. Your account is saved. Try sending the code again.</p>
                        @endif

                        <form method="POST" action="{{ route('verifyemail') }}">
                            @csrf
                            <label for="verification-code" class="form-label">Verification code</label>
                            <input id="verification-code" type="text" name="code" value="{{ old('code') }}"
                                   class="form-control @error('code') is-invalid @enderror"
                                   inputmode="numeric" autocomplete="one-time-code" maxlength="6" required>
                            @error('code')
                                <span class="invalid-feedback" role="alert">{{ $message }}</span>
                            @enderror
                            <button type="submit" class="btn btn-danger mt-3">Verify email</button>
                        </form>

                        <form method="POST" action="{{ route('verification.resend-code') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="btn btn-link px-0">Resend verification email</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
