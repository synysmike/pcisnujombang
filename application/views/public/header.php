<style>
	.header-default .menu-top {
		padding: 16px 0 10px;
	}

	.header-default .menu-top .menu-top-row {
		align-items: center;
		flex-wrap: nowrap;
	}

	.header-default .menu-top .header-logo a {
		gap: 14px;
	}

	.header-default .menu-top #logoImage {
		width: 72px;
		height: auto;
	}

	.header-default .menu-top #title {
		margin: 0;
		max-width: 150px;
		font-family: var(--title-font);
		font-size: 22px;
		font-weight: 800;
		line-height: 1.2;
		text-align: left;
		color: var(--title-color);
	}

	.header-default .menu-top .info-card-wrap {
		gap: 0;
		align-items: center;
	}

	.header-default .menu-top .info-card-wrap .info-card {
		align-items: center;
		gap: 12px;
		margin: 0;
		padding: 0 22px;
		border-left: 1px solid var(--th-border-color);
	}

	.header-default .menu-top .info-card-wrap .info-card:first-child {
		padding-left: 8px;
		border-left: 0;
	}

	.header-default .menu-top .info-card .box-icon {
		width: 46px;
		height: 46px;
		line-height: 46px;
		border-radius: 50%;
		background: var(--theme-color);
		color: var(--white-color);
		font-size: 16px;
	}

	.header-default .menu-top .info-card .box-content {
		min-width: 0;
	}

	.header-default .menu-top .info-card .box-text {
		margin: 0 0 2px;
		font-size: 13px;
		line-height: 1.3;
	}

	.header-default .menu-top .info-card .box-title {
		margin: 0;
		font-size: 16px;
		font-weight: 700;
		line-height: 1.3;
	}

	.header-default .menu-top .info-card .box-title a {
		color: var(--title-color);
	}

	.header-default .menu-top .info-card .box-title a:hover {
		color: var(--theme-color);
	}

	@media (max-width: 1199px) {
		.header-default .menu-top .info-card-wrap .info-card {
			padding: 0 12px;
		}

		.header-default .menu-top .info-card .box-title {
			font-size: 14px;
		}

		.header-default .menu-top #title {
			font-size: 18px;
		}
	}
</style>
<header class="th-header header-default onepage-nav">
	<div class="menu-top">
		<div class="container">
			<div class="row menu-top-row justify-content-between align-items-center">
				<div class="col-auto d-none d-lg-block">
					<div class="header-logo">
						<a href="<?php echo base_url(); ?>" class="d-flex align-items-center">
							<img id="logoImage" width="72" src="<?php echo base_url(); ?>assets/public/assets/img/logo.svg" alt="PC ISNU Jombang">
							<h5 id="title">PC ISNU Jombang</h5>
						</a>
					</div>
				</div>

				<div class="col-auto d-none d-md-block">
					<div class="info-card-wrap">
						<div class="info-card">
							<div class="box-icon">
								<i class="fal fa-map-marker-alt"></i>
							</div>
							<div class="box-content">
								<p class="box-text">Alamat Kantor</p>
								<h4 id="text_alamat" class="box-title"><a target="_blank" id="url_alamat" href="https://www.google.com/maps">Jombang, Indonesia</a></h4>
							</div>
						</div>
						<div class="info-card">
							<div class="box-icon">
								<i class="fal fa-phone"></i>
							</div>
							<div class="box-content">
								<p class="box-text">Kontak Admin</p>
								<h4 id="text_kontak" class="box-title"><a target="_blank" id="url_kontak" href="https://wa.me/6281332444088">Teguh : 081332444088</a></h4>
							</div>
						</div>
						<div class="info-card">
							<div class="box-icon">
								<i class="fal fa-envelope-open"></i>
							</div>
							<div class="box-content">
								<p class="box-text">Email Kantor</p>
								<h4 id="text_email" class="box-title"><a target="_blank" id="url_email" href="mailto:irteguh95@hmail.com">irteguh95@hmail.com</a></h4>
							</div>
						</div>
					</div>
				</div>
				<!-- <div class="col-auto header-social-col">
					<div class="th-social">
						<a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
						<a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
						<a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
						<a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
					</div>
				</div> -->
			</div>
		</div>
	</div>
	<div class="sticky-wrapper">
		<!-- Main Menu Area -->
		<div class="container">
			<div class="menu-area">
				<div class="menu-area-wrap">
					<div class="col-auto d-inline-block d-lg-none">
						<div class="header-logo">
							<a href="<?php echo base_url(); ?>" class="php">PC ISNU Jombang</a>
							<!-- <a href="index.html"><img src="<?php echo base_url() . ""; ?>assets/public/assets/img/logo-white.svg" alt="Donat"></a> -->
						</div>
					</div>
					<nav class="main-menu d-none d-lg-block">
						<?php
						$seg = (string) $this->uri->segment(1);
						$on_home = ($seg === '' || $seg === 'home');
						$home = rtrim(base_url(), '/') . '/';
						$section = function ($id) use ($on_home, $home) {
							return $on_home ? '#' . $id : $home . '#' . $id;
						};
						?>
						<ul>
							<li><a href="<?php echo $home; ?>">Home</a></li>
							<li><a href="<?php echo $section('service-sec'); ?>">Visi/Misi</a></li>
							<li><a href="<?php echo $section('blog-sec'); ?>">Berita</a></li>
							<li><a href="<?php echo $section('galls-sec'); ?>">Galeri</a></li>
							<li><a target="_blank" href="https://taplink.cc/pusatlayananisnujombang">Layanan Administrasi ISNU</a></li>
							<?php if ($this->session->userdata('user_id')): ?>
								<li><a href="<?php echo site_url('logout'); ?>">Logout</a></li>
							<?php else: ?>
								<li>
									<a href="<?php echo base_url('registrasi'); ?>" class="th-btn style2"><span class="btn-icon"><i class="far fa-plus"></i></span><span class="btn-text">Registrasi Anggota</span></a>
								</li>
							<?php endif; ?>
						</ul>
					</nav>
					<!-- <p class="header-notice"><img class="me-1" src="<?php echo base_url(); ?>assets/public/assets/img/icon/heart-icon.svg" alt="img">Are you ready to help them? Let’s become a volunteers...</p> -->
				</div>
				<div class="header-button">
					<!-- <button type="button" class="icon-btn style2 searchBoxToggler d-lg-block d-none"><i class="far fa-search"></i></button> -->
					<!-- <button type="button" class="icon-btn sideMenuToggler">
						<span class="badge">5</span>
						<i class="fa-regular fa-cart-shopping"></i>
					</button> -->
					<button type="button" class="icon-btn th-menu-toggle d-lg-none"><i class="far fa-bars"></i></button>
				</div>
			</div>
		</div>
	</div>
</header>
