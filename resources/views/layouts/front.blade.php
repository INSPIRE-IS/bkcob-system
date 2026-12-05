
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BKCOB') }}</title>

    <title>{{ config('app.name', 'BKCOB') }}</title>

        <meta name="generator" content="">
        <link rel="canonical" href="">
        <meta property="twitter:card" content="summary_large_image">
        <meta property="og:site_name" content="BKCOB">
        <meta property="og:title" content="Home">
        <meta property="og:url" content="https://www.bkcob.inspireonline.co.za">
        <link rel="icon" href="{{asset('public/favicon.ico')}}">
        <link href="{{asset('public/img/favicon.ico')}}" rel="shortcut icon" type="image/x-icon">
        <link href="{{asset('public/img/favicon.ico')}}" rel="apple-touch-icon-precomposed">

        <link href="{{asset('public/css/uikit.ui3kitify.css?v=935b')}}" type="text/css" rel="stylesheet">
        <script src="{{asset('public/js/jquery.min.js?v=935b')}}"></script>
        <link href="{{asset('public/css/cookieconsent.min.css?v=ceb2')}}" type="text/css" rel="stylesheet">
        <script src="{{asset('public/js/cookieconsent.min.js?v=ceb2')}}" ></script>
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
        @yield('content')
    </body>
</html>
