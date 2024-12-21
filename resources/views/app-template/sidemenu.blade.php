<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<script src="https://unpkg.com/@phosphor-icons/web"></script>
	<link rel="stylesheet" href="{{ asset('css/sidemenu.css') }}">
	@vite('resources/css/app.css')
	@vite('resources/js/app.js')
	<title>@yield('title')</title>
</head>

<body>

	<!-- SIDEBAR -->
	<section id="sidebar">
	<a href="{{ route('page.dashboard') }}" class="brand">
			<img src="{{ asset('images/logo-sky.png') }}" alt="" class="image-brand">
			<img src="{{ asset('images/text-sky.png') }}" alt="" class="text-brand">
		</a>
		<ul class="side-menu">
			<li><a href="{{ route('page.dashboard') }}" class=""><i class='bx bxs-dashboard bx-rotate-180 icon'></i>Dashboard</a></li>
			{{-- <li class="divider" data-text="menu">Menu</li> --}}
			<li>
				<a href="#"><i class='ph ph-tray icon' ></i>Inventory<i class='bx bx-chevron-right icon-right' ></i></a>
				<ul class="side-dropdown">
					<li><a href="{{ route('page.instrument') }}">Instrument</a></li>
					<li><a href="{{ route('page.alat-lapangan') }}">Alat Lapangan</a></li>
					<li><a href="{{ route('page.alat-umum') }}">Alat Umum</a></li>
				</ul>
			</li>
			<li><a href="{{ route('page.peminjaman') }}"><i class='ph ph-file-text icon'></i>Peminjaman</a></li>
			<li><a href="{{ route('page.kalibrasi') }}"><i class='ph ph-file-text icon'></i>Kalibrasi</a></li>
			<li><a href="{{ route('page.maintenance') }}"><i class='ph ph-gear icon'></i>Maintenance</a></li>
			<li>
				<a href="#"><i class='ph ph-clipboard-text icon'></i>Report<i class='bx bx-chevron-right icon-right'></i></a>
				<ul class="side-dropdown">
					<li><a href="{{ route('page.report-peminjaman') }}">Peminjaman</a></li>
					<li><a href="{{ route('page.report-kalibrasi') }}">Kalibrasi</a></li>
					<li><a href="{{ route('page.report-maintenance') }}">Maintenance</a></li>
					<li>
						<a href="#" class="has-submenu">Inventory<i class='bx bx-chevron-right icon-right'></i></a>
						<ul class="side-sub-dropdown">
							<li><a href="{{ route('page.report-instrument') }}">Instrument</a></li>
							<li><a href="{{ route('page.report-alat-lapangan') }}">Alat Lapangan</a></li>
							<li><a href="{{ route('page.report-alat-umum') }}">Alat Umum</a></li>
						</ul>
					</li>
				</ul>
			</li>
			<li>
				<a href="#"><i class='ph ph-folder-simple icon'></i>Master Data<i class='bx bx-chevron-right icon-right'></i></a>
				<ul class="side-dropdown">
					<li><a href="{{ route('page.lab') }}">Lab</a></li>
					<li><a href="{{ route('page.supplier') }}">Supplier</a></li>
					<li><a href="{{ route('page.user') }}">User</a></li>
					<li><a href="{{ route('page.lokasi') }}">Lokasi</a></li>
				</ul>
			</li>
		</ul>
		{{-- <div class="ads">
			<div class="wrapper">
				<a href="#" class="btn-upgrade">Upgrade</a>
				<p>Become a <span>PRO</span> member and enjoy <span>All Features</span></p>
			</div>
		</div> --}}
	</section>
	<!-- SIDEBAR -->

	<!-- NAVBAR -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='toggle-sidebar '>
				<img src="{{ asset('images/menu.png') }}" alt="" class="w-8 h-auto m-1">
			</i>
			<form action="#" class="">
				<div class="form-group">
					<input type="text" placeholder="Search...">
					<i class='bx bx-search icon'></i>
				</div>
			</form>
			<span class="divider"></span>
			<div class="profile">
				<img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixid=MnwxMjA3fDB8MHxzZWFyY2h8NHx8cGVvcGxlfGVufDB8fDB8fA%3D%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="">
				<ul class="profile-link">
					<li><a href="#"><i class='bx bxs-user-circle icon'></i> Profile</a></li>
					<li><a href="#"><i class='bx bxs-cog'></i> Settings</a></li>
					<li><a href="#"><i class='bx bxs-log-out-circle'></i> Logout</a></li>
				</ul>
			</div>
		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>
			{{-- <h1 class="font-bold text-2xl mb-1">@yield('page-title', '')</h1> --}}

			<ol class="flex items-center whitespace-nowrap mb-5">
				<li class="inline-flex items-center">
					<a class="flex items-center text-md text-gray-800 font-semibold hover:text-green-700 focus:outline-none focus:text-green-700" href="#">
						@yield('breadcrumb-menu', '')
					</a>
					<svg class="shrink-0 size-5 text-gray-400" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M6 13L10 3" stroke="currentColor" stroke-linecap="round"></path>
					</svg>
				</li>
				<li class="inline-flex items-center">
					<a class="flex items-center text-sm text-gray-500 hover:text-green-700 focus:outline-none focus:text-green-700" href="#">
						@yield('breadcrumb-submenu', '')
					</a>
				</li>
			</ol>

			<div class="main-content">
				@yield('content')
			</div>


			{{-- <h1 class="title">Dashboard</h1>
			<ul class="breadcrumbs">
				<li><a href="#">Home</a></li>
				<li class="divider">/</li>
				<li><a href="#" class="active">Dashboard</a></li>
			</ul> --}}
			{{-- <div class="info-data">
				<div class="card">
					<div class="head">
						<div>
							<h2>1500</h2>
							<p>Traffic</p>
						</div>
						<i class='bx bx-trending-up icon' ></i>
					</div>
					<span class="progress" data-value="40%"></span>
					<span class="label">40%</span>
				</div>
				<div class="card">
					<div class="head">
						<div>
							<h2>234</h2>
							<p>Sales</p>
						</div>
						<i class='bx bx-trending-down icon down' ></i>
					</div>
					<span class="progress" data-value="60%"></span>
					<span class="label">60%</span>
				</div>
				<div class="card">
					<div class="head">
						<div>
							<h2>465</h2>
							<p>Pageviews</p>
						</div>
						<i class='bx bx-trending-up icon' ></i>
					</div>
					<span class="progress" data-value="30%"></span>
					<span class="label">30%</span>
				</div>
				<div class="card">
					<div class="head">
						<div>
							<h2>235</h2>
							<p>Visitors</p>
						</div>
						<i class='bx bx-trending-up icon' ></i>
					</div>
					<span class="progress" data-value="80%"></span>
					<span class="label">80%</span>
				</div>
			</div> --}}
			{{-- <div class="data">
				<div class="content-data">
					<div class="head">
						<h3>Sales Report</h3>
						<div class="menu">
							<i class='bx bx-dots-horizontal-rounded icon'></i>
							<ul class="menu-link">
								<li><a href="#">Edit</a></li>
								<li><a href="#">Save</a></li>
								<li><a href="#">Remove</a></li>
							</ul>
						</div>
					</div>
					<div class="chart">
						<div id="chart"></div>
					</div>
				</div>
				<div class="content-data">
					<div class="head">
						<h3>Chatbox</h3>
						<div class="menu">
							<i class='bx bx-dots-horizontal-rounded icon'></i>
							<ul class="menu-link">
								<li><a href="#">Edit</a></li>
								<li><a href="#">Save</a></li>
								<li><a href="#">Remove</a></li>
							</ul>
						</div>
					</div>
					<div class="chat-box">
						<p class="day"><span>Today</span></p>
						<div class="msg">
							<img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixid=MnwxMjA3fDB8MHxzZWFyY2h8NHx8cGVvcGxlfGVufDB8fDB8fA%3D%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="">
							<div class="chat">
								<div class="profile">
									<span class="username">Alan</span>
									<span class="time">18:30</span>
								</div>
								<p>Hello</p>
							</div>
						</div>
						<div class="msg me">
							<div class="chat">
								<div class="profile">
									<span class="time">18:30</span>
								</div>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eaque voluptatum eos quam dolores eligendi exercitationem animi nobis reprehenderit laborum! Nulla.</p>
							</div>
						</div>
						<div class="msg me">
							<div class="chat">
								<div class="profile">
									<span class="time">18:30</span>
								</div>
								<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam, architecto!</p>
							</div>
						</div>
						<div class="msg me">
							<div class="chat">
								<div class="profile">
									<span class="time">18:30</span>
								</div>
								<p>Lorem ipsum, dolor sit amet.</p>
							</div>
						</div>
					</div>
					<form action="#">
						<div class="form-group">
							<input type="text" placeholder="Type...">
							<button type="submit" class="btn-send"><i class='bx bxs-send' ></i></button>
						</div>
					</form>
				</div>
			</div> --}}
		</main>
		<!-- MAIN -->
	</section>
	<!-- NAVBAR -->

	<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
	<script src="{{ asset('js/sidemenu.js') }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script type="text/javascript" src="https://unpkg.com/external-svg-loader@1.0.0/svg-loader.min.js" async></script>
	{{-- <script src="./node_modules/lodash/lodash.min.js"></script>
	<script src="./node_modules/dropzone/dist/dropzone-min.js"></script> --}}
	<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

	@yield('daterangepicker')
</body>

</html>