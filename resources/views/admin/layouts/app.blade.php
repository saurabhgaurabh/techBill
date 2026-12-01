<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"> --}}
    <link href="{{ asset('dist/css/variables.css') }}" rel="stylesheet">
      <link href="{{ asset('dist/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('dist/css/custome.css') }}" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
     <link rel="stylesheet" href="{{ asset('assets/iconsax/css/iconsax.css') }}">
     <meta name="csrf-token" content="{{ csrf_token() }}">
     <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.17.4/dist/cdn.min.js"></script>
    @yield('css')
    @stack('styles')
    @livewireStyles
</head>

<body class=" layout-fluid">
@include('admin.layouts.header')
<div class="content" style="background-color: #e2e6ff; margin-top: 0px; padding-top: 0px;">
    @yield('content')
</div>

@include('admin.layouts.footer')

@if(session('success'))
<script>
    window.onload=function(){
        Swal.fire({
        icon:'success',
        title:'Success',
        text:"{{ session('success') }}"
        });
    }

</script>
@endif

<script src="{{ asset('assets/js/app.js') }}"></script>
{{-- <script src="{{ asset('dist/js/tabler.min.js') }}"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 @yield('script')
 @livewireScripts   
</body>
</html>