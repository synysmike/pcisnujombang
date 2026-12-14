<!doctype html>

<html
	lang="en"
	class="light-style layout-menu-fixed layout-compact"
	dir="ltr"
	data-theme="theme-default"
	data-assets-path="<?php echo base_url(); ?>assets/admin/assets/"
	data-template="vertical-menu-template-free"
	data-style="light">

<head>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">

	<title>CRUD PCisnuJombang | Ir.Teguh</title>

	<meta name="description" content="" />

	<!-- Favicon -->
	<link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/admin/assets/img/favicon/favicon.ico" />

	<!-- Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link
		href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap"
		rel="stylesheet" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/modules/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/modules/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/modules/prism/prism.css">

	<?php
	$css = $css;
	$this->load->view($css); ?>
	<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/custom.css"> -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/style.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/components.css">
	<style>
		.layout-page {
			display: flex;
			flex-direction: column;
			min-height: 100vh;
		}

		.layout-page > .main-content {
			flex: 1 0 auto;
			display: flow-root;
		}

		.layout-page > .main-footer {
			flex: 0 0 auto;
			display: block;
			clear: both;
			margin-top: auto;
			position: relative;
			z-index: 2;
		}
	</style>
</head>

<body class="sidebar-mini">
	<!-- Layout wrapper -->
	<div id="app">
		<div class="main-wrapper main-wrapper-1">
			<div class="navbar-bg"></div>
			<?php $this->load->view('admin/nav'); ?>
			<div class="main-sidebar">
				<?php $this->load->view('admin/sidebar'); ?>
			</div>
			<!-- / Menu -->

			<!-- Layout container -->
			<div class="layout-page">
				<div class="main-content">
					<?php $ct = $ct;
					$this->load->view($ct); ?>
				</div>
				<footer class="main-footer">
					<div class="footer-left">
						©
						<script>
							document.write(new Date().getFullYear());
						</script>
						, made with ❤️ by
						<a href="https://github.com/synysmike/" target="_blank">Ir.Teguh</a>
					</div>
				</footer>
				<!-- / Footer -->
				<div class="content-backdrop fade"></div>
			</div>
			<!-- Content wrapper -->
		</div>
		<!-- / Layout page -->
	</div>

	<!-- Overlay -->
	<div class="layout-overlay layout-menu-toggle"></div>
	</div>
	<!-- / Layout wrapper -->


	<!-- <script src="<?php echo base_url(); ?>assets/admin/modules/jquery.min.js"></script> -->
	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

	<script src="<?php echo base_url(); ?>assets/admin/modules/popper.js"></script>
	<script src="<?php echo base_url(); ?>assets/admin/modules/tooltip.js"></script>
	<!-- <script src="<?php echo base_url(); ?>assets/admin/modules/bootstrap/js/bootstrap.min.js"></script> -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

	<script src="<?php echo base_url(); ?>assets/admin/modules/nicescroll/jquery.nicescroll.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/admin/modules/moment.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/admin/js/stisla.js"></script>
	<!-- Template JS File -->
	<?php $js = $js;
	$this->load->view($js); ?>
	<script src="<?php echo base_url(); ?>assets/admin/js/scripts.js"></script>
	<script src="<?php echo base_url(); ?>assets/admin/js/custom.js"></script>
</body>

</html>