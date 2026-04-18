<!DOCTYPE html>
<html lang="en">
@include('layout.head')
<body class="loading" style="background-color:lightgray;">
    <div id="wrapper">
        @include('layout.header')
        @include('layout.leftsidebar')

        @yield('content')

        @include('layout.footer')
    </div>
    @include('layout.script')
</body>
</html>