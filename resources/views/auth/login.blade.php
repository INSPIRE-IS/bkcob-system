@extends('layouts.frontend')

@section('content')
<div class="uk-container uk-section-medium">

    <form class="uk-form-stacked" method="POST" action="{{ route('login') }}">
    @csrf

    <div class="uk-child-width-expand@s uk-margin-medium-top uk-width-1-2" uk-grid>
        <div>
            <div class="uk-margins">
                <label class="uk-form-label" for="email">E-Mail Address</label>
                <div class="uk-form-controls">
                    <input class="uk-input" id="email" name="email" value="" type="email" @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    <div class="uk-child-width-expand@s uk-margin-medium-top uk-width-1-2" uk-grid>
        <div>
            <div class="uk-margins">
                <label class="uk-form-label" for="password">{{ __('Password') }}</label>
                <div class="uk-form-controls">
                    <input class="uk-input" id="password" name="password" value="" type="password" @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    <div class="uk-child-width-expand@s uk-margin-medium-top uk-width-1-2" uk-grid>
        <div>
            <div class="uk-margins">
                <div class="uk-form-controls">

                    <label class="uk-form-label" for="remember">
                    <input class="uk-checkbox" id="remember" name="remember" value="" type="checkbox"{{ old('remember') ? 'checked' : '' }}>    {{ __('Remember Me') }}
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="uk-child-width-expand@s uk-margin-medium-top uk-text-right" uk-grid>
        <button type="submit" id="data-btn" class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-2">
            <span uk-icon="icon: file-edit; "></span>
            {{ __('Login') }}</button>
        @if (Route::has('password.request'))
            <a class=" uk-width-1-2" href="{{ route('password.request') }}">
                {{ __('Forgot Your Password?') }}
            </a>
        @endif
    </div>
</form>
</div>
@endsection
