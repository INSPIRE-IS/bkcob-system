
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index,follow">
            <meta name="generator" content="BKCOB">
        <link rel="canonical" href="{{request()->url()}}">
        <link href="/manifest/webmanifest" rel="manifest" type="application/manifest+json">
        <meta property="twitter:card" content="{{'bkcob-'.request()->segment(1)}}">
        <meta property="twitter:site" content="@BKCOB">
        <meta property="og:site_name" content="BKCOB">
        <meta property="og:title" content="{{'bkcob-'.request()->segment(1)}}">
        <meta property="og:image" content="https://bkcob.inspireonline.co.za/storage/icons/icon96.png">
        <meta property="og:url" content="{{request()->url()}}">
        <link rel="icon" href="{{asset('public/favicon.ico')}}">
        <link href="{{asset('public/img/favicon.ico')}}" rel="shortcut icon" type="image/x-icon">
        <link href="{{asset('public/img/favicon.ico')}}" rel="apple-touch-icon-precomposed">
        <title>{{ config('app.name', 'BKCOB') }} | {{request()->segment(1)}}</title>
        <link href="{{asset('public/css/uikit.ui3kitify.css?v=935b')}}" rel="stylesheet">
        <script src="{{asset('public/js/jquery.min.js?v=935b')}}"></script>
        <link href="{{asset('public/css/cookieconsent.min.css?v=ceb2')}}" rel="stylesheet">
        <script src="{{asset('public/js/cookieconsent.min.js?v=ceb2')}}"></script>
        <script src="{{asset('public/js/uikit.min.js?v=935b')}}"></script>
        <script src="{{asset('public/js/uikit-icons.min.js?v=935b')}}"></script>
        <script>
        window.addEventListener('load', function(){

            window.cookieconsent.initialise({
	                    'palette': {
	                       'popup': {
		                         'background': '#222',
		                         'text': '#FFF'
	                       },
									       'button': {
											       'background': '#3399ff',
										         'text': '#ffffff'
									       },
                         'highlight': {
											       'background': '#3399ff',
										         'text': '#ffffff'
									       },
                         'cc-button:hover': {
                             'background': '#000000 !important',
                             'text': '#ffffff'
                         }
	                    },
	                       'theme': 'classic',
                         'type': 'opt-out',
                         'position': 'bottom',
                         'content': {
                         'message': 'This site is using session cookies to provide you the best possible user experience. Check out our pivacy policy:',
                         'dismiss': 'accept',
                         'deny': 'decline',
                         'allow': 'cookies allow',
                         'link': 'Privacy policy',
                         'href': '/privacy-policy'
                                    }
            })});
        </script>
      </head>
  <body>
    <nav class="uk-navbar-container">
        <div class="uk-container" uk-navbar>
            @include('partials.nav-menu')
        </div>
    </nav>
    @include('partials.nav-offcanvas')
    @yield('content')
    @include('partials.frontend-footer')
  </body>
</html>
