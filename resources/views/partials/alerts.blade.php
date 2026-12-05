@if(Session::has('message'))
<div class="col-sm-12">
    <div class="uk-alert-success uk-alert" uk-alert="">
        <a class="uk-alert-close uk-close uk-icon" uk-close=""></a>
        <h3><strong>{{session::get('message')}}</strong></h3>
    </div>
</div>
@endif
@if(count($errors) > 0)
    @foreach($errors->all() as $error)
    <div class="uk-alert-danger uk-alert" uk-alert="">
        <a class="uk-alert-close uk-close uk-icon" uk-close=""></a>
        <h3><strong>{{$error}}</strong></h3>
    </div>
    @endforeach
@endif
@if(session('success'))
    <div class="uk-alert-primary uk-alert" uk-alert="">
        <a class="uk-alert-close uk-close uk-icon" uk-close=""></a>
        <strong>{{session('success')}}</strong>
    </div>
@endif
@if(session('error'))
    <div class="uk-alert-danger uk-alert" uk-alert="">
        <a class="uk-alert-close uk-close uk-icon" uk-close=""></a>
        <strong>{{session('error')}}</strong>
    </div>
    @endif
@if(session('warning'))
    <div class="uk-alert-warning uk-alert" uk-alert="">
        <a class="uk-alert-close uk-close uk-icon" uk-close=""></a>
        <p>{{session('warning')}}</p>
    </div>
    @endif
@if(session('info'))
    <div class="uk-alert-primary uk-alert" uk-alert="">
        <a class="uk-alert-close uk-close uk-icon" uk-close=""></a>
        <p>{{session('info')}}</p>
    </div>
@endif
