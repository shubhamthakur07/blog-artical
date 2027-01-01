<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>@yield('title', 'Keto Burn Guide')</title>
        <link rel="canonical" href="@yield('canonical', url()->current())">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|playfair-display:600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead

        @php
            $siteSettings = \App\Models\SiteSetting::getAllMap();
            $pageSchema = data_get($page, 'props.article.schema_markup')
                ?? data_get($page, 'props.page.schema_markup')
                ?? '';
        @endphp
        @if(!empty($siteSettings['default_schema_markup']))
            {!! \App\Support\SchemaMarkupHelper::render($siteSettings['default_schema_markup'], 'global') !!}
        @endif
        @if(!empty($pageSchema))
            {!! \App\Support\SchemaMarkupHelper::render($pageSchema, 'page') !!}
        @endif
        @if(!empty($siteSettings['head_scripts']))
            {!! $siteSettings['head_scripts'] !!}
        @endif
    </head>
    <body class="font-sans antialiased">
        @inertia
        @if(!empty($siteSettings['body_scripts']))
            {!! $siteSettings['body_scripts'] !!}
        @endif
    </body>
</html>
