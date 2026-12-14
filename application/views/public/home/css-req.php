	<!-- Bootstrap -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/assets/css/bootstrap.min.css">
	<!-- Fontawesome Icon -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/assets/css/fontawesome.min.css">
	<!-- Magnific Popup -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/assets/css/magnific-popup.min.css">
	<!-- datetimepicker -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/assets/css/jquery.datetimepicker.min.css">
	<!-- Swiper Js -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/assets/css/swiper-bundle.min.css">
	<!-- Theme Custom CSS -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/public/assets/css/style.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
	<style>
		@font-face {
			font-family: "Font Awesome 6 Free";
			font-style: normal;
			font-weight: 900;
			font-display: block;
			src: url("<?php echo base_url(); ?>assets/public/assets/fonts/fontawesome/fa-solid-900.woff2") format("woff2"),
				url("<?php echo base_url(); ?>assets/public/assets/fonts/fontawesome/fa-solid-900.ttf") format("truetype");
		}

		@font-face {
			font-family: "Font Awesome 6 Brands";
			font-style: normal;
			font-weight: 400;
			font-display: block;
			src: url("<?php echo base_url(); ?>assets/public/assets/fonts/fontawesome/fa-brands-400.woff2") format("woff2"),
				url("<?php echo base_url(); ?>assets/public/assets/fonts/fontawesome/fa-brands-400.ttf") format("truetype");
		}

		:root {
			--icon-font: "Font Awesome 6 Free";
			--fa-style-family: "Font Awesome 6 Free";
			--fa-style: 900;
		}

		.fa, .fas, .far, .fal, .fad, .fat,
		.fa-solid, .fa-regular, .fa-light, .fa-thin, .fa-duotone {
			font-family: "Font Awesome 6 Free" !important;
			font-weight: 900 !important;
		}

		.fab, .fa-brands {
			font-family: "Font Awesome 6 Brands" !important;
			font-weight: 400 !important;
		}

		/* Free solid has no arrow-up-right (U+E09F). Draw the free arrow-right glyph. */
		.fa-arrow-up-right:before {
			content: "\f061";
		}

		.th-btn {
			align-items: center;
			gap: 10px;
		}

		.th-btn i {
			font-size: 14px;
			line-height: 1;
		}

		.th-btn:hover i.fa-arrow-up-right,
		.th-btn:active i.fa-arrow-up-right,
		.th-btn:hover i.fa-arrow-right,
		.th-btn:active i.fa-arrow-right {
			-webkit-transform: translateX(4px);
			transform: translateX(4px);
		}

		.gallery-card .icon-btn,
		.project-card .icon-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			line-height: 1;
			padding: 0;
		}

		.gallery-card .icon-btn i,
		.project-card .icon-btn i {
			display: block;
			font-size: 16px;
			line-height: 1;
		}
	</style>

	<style>
		.user-icon {
			width: 50px;
			height: 50px;
			border-radius: 50%;
			background-color: #007bff;
			/* Default background color */
			color: white;
			font-size: 20px;
			font-weight: bold;
			display: flex;
			align-items: center;
			justify-content: center;
			margin: 10px;
			text-transform: uppercase;
		}
	</style>