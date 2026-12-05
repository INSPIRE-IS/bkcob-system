@extends('layouts.backend')

@section('content')
<div class="uk-width-auto">
    <h2>Add Business Type</h2>
    <div class="uk-card">
        <div class="uk-card-header">
            <h3 class="uk-card-title"></h3>
        </div>
        <div class="uk-card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form class="uk-form-horizontal"action={{route('author.type.store')}} method="POST">
            @csrf
            <div class="uk-child-width-expand@s uk-margin-medium-top" uk-grid>
                <div>
                    <div class="uk-margins">
                        <label class="uk-form-label" for="cell">Business Type</label>
                        <div class="uk-form-controls">
                            <input class="uk-input uk-width-1-2 @error('name') is-invalid @enderror" id="name" name="name" type="text" required placeholder="Business Type" autocomplete="business type" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="uk-card-footer">
            <a href="{{ route('author.type.index') }}" class="uk-button uk-button-primary uk-icon uk-align-right">
                <span uk-icon="icon: back; "></span> Cancel
            </a>
            <button type="submit" id="data-btn" class="uk-button uk-button-default uk-icon uk-align-right uk-margin-remove-bottom uk-width-1-4"><span uk-icon="icon: file-edit; "></span> Submit</button>
        </div>
        </form>
    </div>
</div>
@endsection
