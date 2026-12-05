<!doctype html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
        <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="index,follow">
        <meta name="generator" content="BKCOB">
        <link rel="canonical" href="https://www.bkcob.inspireonline.co.za/admin">
        <link href="/manifest/webmanifest" rel="manifest" type="application/manifest+json">
        <meta property="twitter:card" content="summary_large_image">
        <meta property="twitter:site" content="@BKCOB">
        <meta property="og:site_name" content="BKCOB">
        <meta property="og:title" content="admin">
        <meta property="og:image" content="https://www.bkcob.inspireonline.co.za/storage/icons/icon96.png">
        <meta property="og:url" content="https://www.bkcob.inspireonline.co.za/admin">

        <link rel="icon" href="{{asset('public/favicon.ico')}}">
        <link href="{{asset('public/img/favicon.ico')}}" rel="shortcut icon" type="image/x-icon">
        <link href="{{asset('public/img/favicon.ico')}}" rel="apple-touch-icon-precomposed">
        <title>{{ config('app.name', 'BKCOB') }} | Admin | Admin</title>

	<link rel="stylesheet" href="{{asset('public/css/proxima-nova.css')}}" />
	<link rel="stylesheet" href="{{asset('public/css/theme.css')}}" />
    <link rel="stylesheet" href="{{asset('public/css/style.css')}}" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
	<link href="https://fonts.googleapis.com/css?family=Pacifico" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/jquery.calenstyle/latest/calenstyle.min.css" />

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/chartist/0.10.1/chartist.min.css" />
    <link href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/uikit/3.0.0-beta.18/js/uikit.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/uikit/3.0.0-beta.18/js/uikit-icons.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/js-signals/1.0.0/js-signals.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/hasher/1.2.0/hasher.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/crossroads/0.12.2/crossroads.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.6.2/ckeditor.js"></script>

	<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery.calenstyle/latest/calenstyle.min.js"></script>
	<!-- For i18n -->
	<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery.calenstyle/latest/i18n/calenstyle-i18n.js"></script>
	<script type="text/javascript" src="{{asset('public/js/CalJsonGenerator.js')}}"></script>

	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/chartist/0.10.1/chartist.min.js"></script>
    <script src="https://cloud.tinymce.com/stable/tinymce.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>
<div id="app">

 <div id="wrapper" class="" style="width: 100%">

        <!-- Sidebar -->
        <div id="sidebar-wrapper">

			<div class="uk-panel uk-padding ">
				<a class="uk-logo" href="#">{{ config('app.name', 'BKCOB') }}</a>
			</div>

			<div class="uk-padding uk-padding-remove-top">

            <p class="uk-text-small">
                Hello {{Auth::user()->name, Auth::user()->surname}}.<br />
            <p>
            <!-- #sidebar-nav -->
            @include('partials.b-nav')
            <!-- /#sidebar-nav -->
			</div>
        </div>
        <!-- /#sidebar-wrapper -->



        <!-- Page Content -->
        <div id="page-content-wrapper" style="width: 80%">
			<a href="" class="tm-mobile-menu-toggle" uk-icon="icon: menu" uk-toggle="target: #wrapper; cls: toggled"></a>

			<div class="uk-container uk-container-medium" id="content">
                @include('partials.alerts')
                @yield('content')
			</div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->
    </div>


<script>
    (function($) {
        var $window = $(window),
            $html = $('#wrapper');

        function resize() {
            if ($window.width() < 768) {
                return $html.removeClass('toggled');
            }

            $html.addClass('toggled');
        }

        $window
            .resize(resize)
            .trigger('resize');
    })(jQuery);
</script>
<style>

</style>
</body>
</html>
