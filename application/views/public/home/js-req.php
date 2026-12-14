<script src="<?php echo base_url(); ?>assets/public/assets/js/vendor/jquery-3.7.1.min.js"></script>
<!-- Swiper Js -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/swiper-bundle.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/bootstrap.min.js"></script>
<!-- Magnific Popup -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/jquery.magnific-popup.min.js"></script>
<!-- Counter Up -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/jquery.counterup.min.js"></script>
<!-- Range Slider -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/jquery-ui.min.js"></script>
<!-- Isotope Filter -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/imagesloaded.pkgd.min.js"></script>
<script src="<?php echo base_url(); ?>assets/public/assets/js/isotope.pkgd.min.js"></script>



<!-- Main Js File -->
<script src="<?php echo base_url(); ?>assets/public/assets/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
	$('.popup-image').magnificPopup({
		type: 'image',
		gallery: {
			enabled: true // Enables gallery mode
		},
		callbacks: {
			open: function() {
				console.log("Magnific Popup is working!"); // Optional for debugging
			}
		}
	});

	// Prevent default link behavior
	$('.popup-image').on('click', function(event) {
		event.preventDefault(); // Stops the link from opening in a new tab
	});

	$(document).on('click', '.org-toggle', function() {
		var card = $(this).closest('.org-card');
		var opening = !card.hasClass('is-open');

		$('.org-card.is-open').not(card).removeClass('is-open').find('.org-toggle').text('Show more');
		card.toggleClass('is-open', opening);
		$(this).text(opening ? 'Show less' : 'Show more');
	});
</script>
