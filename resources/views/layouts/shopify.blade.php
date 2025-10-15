<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{env('APP_NAME_FORMATTED')}}</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="shortcut icon" type="image/x-icon" href="/images/favicon.png"/>
    <script src="https://cdn.shopify.com/s/assets/external/app.js"></script>

    <script>
        ShopifyApp.init({
            apiKey: '{{$api_key}}',
            shopOrigin: 'https://{{$shop}}'
        });
        window.projectCSRF = '{{ csrf_token() }}';
        window.shop = '{{$shop}}';
        window.appBase = '{{env('APP_URL')}}';
        window.appName = '{{env('APP_NAME_FORMATTED')}}';
    </script>
</head>

<body>
@yield('content')
@include('includes')
<script src="{{ mix('js/app.js') }}"></script>
</body>
</html>