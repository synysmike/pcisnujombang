<!--Sidemenu
============================== -->
<div class="sidemenu-wrapper sidemenu-cart ">
	<div class="sidemenu-content">
		<button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
		<div class="widget woocommerce widget_shopping_cart">
			<h3 class="widget_title">Shopping cart</h3>
			<div class="widget_shopping_cart_content">
				<ul class="woocommerce-mini-cart cart_list product_list_widget ">
					<li class="woocommerce-mini-cart-item mini_cart_item">
						<a href="#" class="remove remove_from_cart_button"><i class="far fa-times"></i></a>
						<a href="#"><img src="<?php echo base_url(); ?>assets/public/assets/img/product/product_thumb_1_1.png" alt="Cart Image">Books</a>
						<span class="quantity">1 ×
							<span class="woocommerce-Price-amount amount">
								<span class="woocommerce-Price-currencySymbol">$</span>940.00</span>
						</span>
					</li>
					<li class="woocommerce-mini-cart-item mini_cart_item">
						<a href="#" class="remove remove_from_cart_button"><i class="far fa-times"></i></a>
						<a href="#"><img src="<?php echo base_url(); ?>assets/public/assets/img/product/product_thumb_1_2.png" alt="Cart Image">Medicine</a>
						<span class="quantity">1 ×
							<span class="woocommerce-Price-amount amount">
								<span class="woocommerce-Price-currencySymbol">$</span>899.00</span>
						</span>
					</li>
					<li class="woocommerce-mini-cart-item mini_cart_item">
						<a href="#" class="remove remove_from_cart_button"><i class="far fa-times"></i></a>
						<a href="#"><img src="<?php echo base_url(); ?>assets/public/assets/img/product/product_thumb_1_3.png" alt="Cart Image">Dress</a>
						<span class="quantity">1 ×
							<span class="woocommerce-Price-amount amount">
								<span class="woocommerce-Price-currencySymbol">$</span>756.00</span>
						</span>
					</li>
					<li class="woocommerce-mini-cart-item mini_cart_item">
						<a href="#" class="remove remove_from_cart_button"><i class="far fa-times"></i></a>
						<a href="#"><img src="<?php echo base_url(); ?>assets/public/assets/img/product/product_thumb_1_4.png" alt="Cart Image">Chair</a>
						<span class="quantity">1 ×
							<span class="woocommerce-Price-amount amount">
								<span class="woocommerce-Price-currencySymbol">$</span>723.00</span>
						</span>
					</li>
					<li class="woocommerce-mini-cart-item mini_cart_item">
						<a href="#" class="remove remove_from_cart_button"><i class="far fa-times"></i></a>
						<a href="#"><img src="<?php echo base_url(); ?>assets/public/assets/img/product/product_thumb_1_5.png" alt="Cart Image">Cloths</a>
						<span class="quantity">1 ×
							<span class="woocommerce-Price-amount amount">
								<span class="woocommerce-Price-currencySymbol">$</span>1080.00</span>
						</span>
					</li>
				</ul>
				<p class="woocommerce-mini-cart__total total">
					<strong>Subtotal:</strong>
					<span class="woocommerce-Price-amount amount">
						<span class="woocommerce-Price-currencySymbol">$</span>4398.00</span>
				</p>
				<p class="woocommerce-mini-cart__buttons buttons">
					<a href="cart.html" class="th-btn wc-forward">View cart</a>
					<a href="checkout.html" class="th-btn checkout wc-forward">Checkout</a>
				</p>
			</div>
		</div>
	</div>
</div>
<div class="popup-search-box d-none d-lg-block">
	<button class="searchClose"><i class="far fa-times"></i></button>
	<form action="#">
		<input type="text" placeholder="What are you looking for?">
		<button type="submit"><i class="fal fa-search"></i></button>
	</form>
</div><!--==============================
    Mobile Menu
  ============================== -->
<div class="th-menu-wrapper">
	<div class="th-menu-area text-center">
		<button class="th-menu-toggle"><i class="fal fa-times"></i></button>
		<div class="mobile-logo">
			<a href="<?php echo base_url(); ?>" class="php">PC ISNU Jombang</a>
			<!-- <a href="index.html"><img src="<?php echo base_url(); ?>assets/public/assets/img/logo.svg" alt="Donat"></a> -->
		</div>
		<div class="th-mobile-menu">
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
					<li><a href="<?php echo base_url('registrasi'); ?>">Registrasi Anggota</a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</div>