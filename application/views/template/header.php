<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
	<meta content="Themesbrand" name="author" />
	<!-- App favicon -->
	<link rel="shortcut icon" href="<?= base_url() ?>/images/favicon.ico">
	<title><?= $title ?? 'School APP Management' ?></title>

	<link href="<?= base_url('assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css') ?>"
		rel="stylesheet" type="text/css" />
	<!-- preloader css -->
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/preloader.min.css" type="text/css" />

	<!-- Bootstrap Css -->
	<link href="<?= base_url() ?>assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet"
		type="text/css" />
	<!-- Icons Css -->
	<link href="<?= base_url() ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
	<!-- App Css-->
	<link href="<?= base_url() ?>assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

</head>

<body>
	<div id="layout-wrapper">

		<!-- start sidebar -->
		<header id="page-topbar">
			<div class="navbar-header">
				<div class="d-flex">
					<!-- LOGO -->
					<div class="navbar-brand-box">
						<a href="index.php" class="logo logo-dark">
							<span class="logo-sm">
								<img src="<?= base_url() ?>assets/images/logo-sm.svg" alt=""
									height="24">
							</span>
							<span class="logo-lg">
								<img src="<?= base_url() ?>assets/images/logo-sm.svg" alt=""
									height="24"> <span class="logo-txt">School Management</span>
							</span>
						</a>

						<a href="index.php" class="logo logo-light">
							<span class="logo-sm">
								<img src="<?= base_url() ?>assets/images/logo-sm.svg" alt=""
									height="24">
							</span>
							<span class="logo-lg">
								<img src="<?= base_url() ?>assets/images/logo-sm.svg" alt=""
									height="24"> <span class="logo-txt">School Management</span>
							</span>
						</a>
					</div>

					<button type="button" class="btn btn-sm px-3 font-size-16 header-item"
						id="vertical-menu-btn">
						<i class="fa fa-fw fa-bars"></i>
					</button>

					<!-- App Search-->
					<form class="app-search d-none d-lg-block">
						<div class="position-relative">
							<input type="text" class="form-control" placeholder="Search">
							<button class="btn btn-primary" type="button"><i
									class="bx bx-search-alt align-middle"></i></button>
						</div>
					</form>
				</div>

				<div class="d-flex">
					<div class="dropdown d-inline-block">
						<button type="button" class="btn header-item right-bar-toggle me-2">
							<i data-feather="settings" class="icon-lg"></i>
						</button>
					</div>

					<div class="dropdown d-inline-block">
						<button type="button" class="btn header-item bg-soft-light border-start border-end"
							id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
							aria-expanded="false">
							<img class="rounded-circle header-profile-user"
								src="<?= base_url() ?>assets/images/users/avatar-1.jpg"
								alt="Header Avatar">
							<span
								class="d-none d-xl-inline-block ms-1 fw-medium"><?= $this->session->userdata('name') ?? 'unknown' ?></span>
							<i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
						</button>
						<div class="dropdown-menu dropdown-menu-end">
							<!-- item-->
							<a class="dropdown-item" href="apps-contacts-profile.php"><i
									class="mdi mdi-face-profile font-size-16 align-middle me-1"></i>
								Profile</a>
							<a class="dropdown-item" href="auth-lock-screen.php"><i
									class="mdi mdi-lock font-size-16 align-middle me-1"></i>
								Lock_screen </a>
							<div class="dropdown-divider"></div>
							<a class="dropdown-item" href="<?= base_url() ?>auth/logout"><i
									class="mdi mdi-logout font-size-16 align-middle me-1"></i>
								Keluar</a>
						</div>
					</div>

				</div>
			</div>
		</header>

		<!-- ========== Left Sidebar Start ========== -->
		<div class="vertical-menu">

			<div data-simplebar class="h-100">

				<!--- Sidemenu -->
				<div id="sidebar-menu">
					<!-- Left Menu Start -->
					<ul class="metismenu list-unstyled" id="side-menu">
						<li class="menu-title mt-4" data-key="t-components">Menu</li>

						<li>
							<a href="index.php">
								<i data-feather="home"></i>
								<span data-key="t-dashboard">Dashboard</span>
							</a>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="grid"></i>
								<span data-key="t-apps">Apps</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li>
									<a href="apps-calendar.php">
										<span data-key="t-calendar">Calendar</span>
									</a>
								</li>

								<li>
									<a href="apps-chat.php">
										<span data-key="t-chat">Chat</span>
									</a>
								</li>

								<li>
									<a href="javascript: void(0);" class="has-arrow">
										<span data-key="t-email">Email</span>
									</a>
									<ul class="sub-menu" aria-expanded="false">
										<li><a href="apps-email-inbox.php"
												data-key="t-inbox">Inbox</a></li>
										<li><a href="apps-email-read.php"
												data-key="t-read-email">Read_Email</a>
										</li>
									</ul>
								</li>
								<li>
									<a href="javascript: void(0);" class="has-arrow">
										<span data-key="t-invoices">Invoices</span>
									</a>
									<ul class="sub-menu" aria-expanded="false">
										<li><a href="apps-invoices-list.php"
												data-key="t-invoice-list">Invoice_List</a></li>
										<li><a href="apps-invoices-detail.php"
												data-key="t-invoice-detail">Invoice_Detail</a>
										</li>
									</ul>
								</li>
								<li>
									<a href="javascript: void(0);" class="has-arrow">
										<span data-key="t-contacts">Contacts</span>
									</a>
									<ul class="sub-menu" aria-expanded="false">
										<li><a href="apps-contacts-grid.php"
												data-key="t-user-grid">User_Grid</a></li>
										<li><a href="apps-contacts-list.php"
												data-key="t-user-list">User_List</a></li>
										<li><a href="apps-contacts-profile.php"
												data-key="t-profile">Profile</a>
										</li>
									</ul>
								</li>
							</ul>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="users"></i>
								<span data-key="t-authentication">Authentication</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="pages-login.php" data-key="t-login">Login</a></li>
								<li><a href="pages-register.php" data-key="t-register">Register</a></li>
								<li><a href="pages-recoverpw.php"
										data-key="t-recover-password">Recover_Password</a>
								</li>
								<li><a href="auth-lock-screen.php"
										data-key="t-lock-screen">Lock_Screen</a></li>
								<li><a href="auth-confirm-mail.php"
										data-key="t-confirm-mail">Confirm_Mail</a></li>
								<li><a href="auth-email-verification.php"
										data-key="t-email-verification">Email_Verification</a>
								</li>
								<li><a href="auth-two-step-verification.php"
										data-key="t-two-step-verification">Two_Step_Verification</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="file-text"></i>
								<span data-key="t-pages">Pages</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="pages-starter.php" data-key="t-starter-page">Starter_Page
									</a></li>
								<li><a href="pages-maintenance.php"
										data-key="t-maintenance">Maintenance</a></li>
								<li><a href="pages-comingsoon.php"
										data-key="t-coming-soon">Coming_Soon</a></li>
								<li><a href="pages-timeline.php" data-key="t-timeline">Timeline</a></li>
								<li><a href="pages-faqs.php" data-key="t-faqs">FAQs</a></li>
								<li><a href="pages-pricing.php" data-key="t-pricing">Pricing</a></li>
								<li><a href="pages-404.php" data-key="t-error-404">Error_404</a></li>
								<li><a href="pages-500.php" data-key="t-error-500">Error_500</a></li>
							</ul>
						</li>

						<li>
							<a href="layouts-horizontal.php">
								<i data-feather="layout"></i>
								<span data-key="t-horizontal">Horizontal</span>
							</a>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="bar-chart"></i>
								<span data-key="t-pages">Penilaian</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url() ?>grades" data-key="t-starter-page">Daftar
										Penilaian
									</a></li>
								<li><a href="<?= base_url() ?>grades/histories"
										data-key="t-starter-page">Riwayat
										Penilaian </a>
								</li>
							</ul>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="git-commit"></i>
								<span data-key="t-pages">Presensi</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url() ?>attendances"
										data-key="t-starter-page">Daftar Presensi
									</a></li>
								<li><a href="pages-starter.php" data-key="t-starter-page">Laporan
										Presensi</a></li>
							</ul>
						</li>

						<li>
							<a href="<?= base_url() ?>schedules">
								<i data-feather="list"></i>
								<span data-key="t-horizontal">Jadwal Pelajaran</span>
							</a>
						</li>

						<li class="menu-title mt-2" data-key="t-components">Master Data</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="briefcase"></i>
								<span data-key="t-components">Kelas</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url() ?>classes" data-key="t-alerts">Daftar
										Kelas</a></li>
							</ul>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="users"></i>
								<span data-key="t-ui-elements">Pengguna</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url('users') ?>?role=guru"
										data-key="t-lightbox">Guru</a></li>
								<li><a href="<?= base_url('users') ?>?role=staff"
										data-key="t-range-slider">Staff</a></li>
								<li><a href="<?= base_url('users') ?>?role=siswa"
										data-key="t-sweet-alert">Siswa</a>
								</li>
								<li><a href="<?= base_url('users') ?>?role=orangtua"
										data-key="t-session-timeout">Orang Tua</a>
								</li>
							</ul>
						</li>

						<li>
							<a href="javascript: void(0);" class="has-arrow">
								<i data-feather="book"></i>
								<span data-key="t-ui-elements">Mata Pelajaran</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="<?= base_url() ?>subjects"
										data-key="t-form-elements">Daftar MAPEL</a>
								</li>
								<li><a href="form-validation.php"
										data-key="t-form-validation">Laporan</a></li>
							</ul>
						</li>

						<li>
							<a href="<?= base_url() ?>facilities">
								<i data-feather="layout"></i>
								<span data-key="t-horizontal">Fasilitas</span>
							</a>
						</li>

						<li>
							<a href="javascript: void(0);">
								<i data-feather="box"></i>
								<span
									class="badge rounded-pill bg-soft-danger text-danger float-end">7</span>
								<span data-key="t-forms">Pengaturan Aplikasi</span>
							</a>
							<ul class="sub-menu" aria-expanded="false">
								<li><a href="form-elements.php" data-key="t-form-elements">Pengaturan
										Pengguna</a>
								</li>
							</ul>
						</li>

					</ul>
				</div>
				<!-- Sidebar -->
			</div>
		</div>
		<!-- Left Sidebar End -->
		<!-- end sidebar -->

		<div class="main-content">

			<!-- fb -->
			<footer class="footer">
				<div class="container-fluid">
					<div class="row">
						<div class="col-sm-6">
							<script>document.write(new Date().getFullYear())</script> © Minia.
						</div>
						<div class="col-sm-6">
							<div class="text-sm-end d-none d-sm-block">
								Design & Develop by <a href="#!"
									class="text-decoration-underline">Themesbrand</a>
							</div>
						</div>
					</div>
				</div>
			</footer>
		</div>
	</div>

	<!-- f -->
	<script src="<?= base_url() ?>assets/libs/jquery/jquery.min.js"></script>
	<script src="<?= base_url() ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="<?= base_url() ?>assets/libs/metismenu/metisMenu.min.js"></script>
	<script src="<?= base_url() ?>assets/libs/simplebar/simplebar.min.js"></script>
	<script src="<?= base_url() ?>assets/libs/node-waves/waves.min.js"></script>
	<script src="<?= base_url() ?>assets/libs/feather-icons/feather.min.js"></script>

	<!-- App js -->
	<script src="<?= base_url('assets/js/app.js') ?>"></script>

</body>

</html>
