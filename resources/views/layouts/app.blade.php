<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    
        @stack('styles')

        <style>
        body{
            opacity:0;
            transition:.3s;
        }

        body.loaded{
            opacity:1;
        }
        </style>
    </head>
    <body class="bg-light">
        @include('layouts.navigation')
        <main class="py-4">
            <div class="container">
                
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                {{ $slot ?? '' }}
                @yield('content')
            </div>

        </main>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @stack('scripts')

        @push('scripts')
        <script>
            setTimeout(function () {
                let alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                });
            }, 5000);
        </script>
        @endpush
        <div id="loader">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <style>
        #loader{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(255,255,255,.8);
            display:none;
            justify-content:center;
            align-items:center;
            z-index:99999;
        }
        </style>

        <script>
        document.querySelectorAll('a').forEach(link=>{
            link.addEventListener('click',function(e){
                if(
                    this.href &&
                    !this.href.includes('#') &&
                    this.target!="_blank"
                ){
                    document.getElementById('loader').style.display='flex';
                }
            });
        });
        </script>

        {{-- load pindah halaman --}}
        <script>
        document.querySelectorAll('form').forEach(form=>{
            form.addEventListener('submit',function(){
                document.getElementById('loader').style.display='flex';
            });
        });
        </script>

        {{-- efek fade halaman --}}
        <script>
        window.onload=function(){
            document.body.classList.add('loaded');
        }
        </script>
        
    </body>
</html>