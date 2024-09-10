<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <title>@yield('title')</title>
</head>
<body>
    <div class="container">
        <div class="sidebar active">
            <div class="nav">
                <div class="menu">
                    <p class="title">Menu</p>
                    <ul>
                        <li>
                            <a href="{{ route('page.dashboard') }}">
                                <i class="icon ph-bold ph-house-simple">
                                    <span class="text">Dashboard</span>
                                </i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('page.report') }}">
                                <i class="icon ph-bold ph-file-text">
                                    <span class="text">Report</span>
                                </i>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="menu">
                    <p class="title">Lab</p>
                    <ul>
                        <li>
                            <a href="#">
                                <i class="icon ph-bold ph-house-simple">
                                    <span class="text">Peminjaman</span>
                                </i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="icon ph-bold ph-house-simple">
                                    <span class="text">Kalibrasi</span>
                                </i>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="icon ph-bold ph-house-simple"></i>
                                <span class="text">Master Data</span>
                                <i class="arrow ph-bold ph-caret-down"></i>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="{{ route('page.instrument') }}">
                                        <span class="text">Instrument</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('page.supplier') }}">
                                        <span class="text">Supplier</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('page.user') }}">
                                        <span class="text">User</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('page.lab') }}">
                                        <span class="text">Lab</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="menu">
                <p class="title">Akun</p>
                
                <div class="head">
                    <div class="user-img">
                        <img src="{{ asset('images/img.png') }}" alt="">
                    </div>
                    <div class="user-details">
                        <p class="name">Anonymus</p>
                        <p class="role">Admin</p>
                    </div>
                </div>

                <ul>
                    <li>
                        <a href="#">
                            <i class="icon ph-bold ph-sign-out">
                                <span class="text">Logout</span>
                            </i>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="content">
            <div class="flex justify-between">
                <div class="menu-btn">
                    <i class="ph-bold ph-caret-left"></i>
                </div>

                <ol class="flex items-center whitespace-nowrap">
                    <li class="inline-flex items-center">
                        <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-none focus:text-blue-600 " href="#">
                            Lab
                        </a>
                        <svg class="shrink-0 size-5 text-gray-400 mx-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M6 13L10 3" stroke="currentColor" stroke-linecap="round"></path>
                        </svg>
                    </li>
                    <li class="inline-flex items-center">
                        <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-none focus:text-blue-600" href="#">
                            App Center
                            <svg class="shrink-0 size-5 text-gray-400 mx-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M6 13L10 3" stroke="currentColor" stroke-linecap="round"></path>
                            </svg>
                        </a>
                    </li>
                    <li class="inline-flex items-center text-sm font-semibold text-gray-800 truncate" aria-current="page">
                        Instrument
                    </li>
                </ol>
            </div>

            <nav class="navbar">
                <div class="navbar-brand">
                    <h1>@yield('navbar-title', 'Dashboard')</h1>
                </div>
            </nav>
            
            <div class="main-content">
                @yield('content')
            </div>
        </div>
    </div>
</body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('js/sidebar.js') }}"></script>
    <script type="text/javascript" src="https://unpkg.com/external-svg-loader@1.0.0/svg-loader.min.js" async></script>
</html>