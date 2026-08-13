<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')
<body>
    <div id="wrapper">
        @include('layouts.navbar')
        @include('layouts.sidebar')

        <main class="py-4">
            @yield('content')
        </main>

        @include('layouts.script')
    </div>
</body>
</html>
