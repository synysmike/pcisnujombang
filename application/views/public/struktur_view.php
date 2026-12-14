<style>
	#struktur-sec .org-card {
		height: 100%;
	}

	#struktur-sec .org-card .box-content {
		height: 100%;
		text-align: left;
		display: flex;
		flex-direction: column;
	}

	#struktur-sec .org-card .box-title {
		font-family: var(--title-font);
		font-size: 24px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--title-color);
		margin-bottom: 12px;
	}

	#struktur-sec .org-card .member-count {
		align-self: flex-start;
		display: inline-block;
		margin-bottom: 18px;
		padding: 6px 16px;
		border-radius: 30px;
		background: var(--theme-color2);
		color: var(--title-color);
		font-family: var(--title-font);
		font-size: 14px;
		font-weight: 700;
		line-height: 1.4;
	}

	#struktur-sec .org-card .member-list {
		list-style: none;
		margin: 0;
		padding: 0;
	}

	#struktur-sec .org-card .member-list li {
		display: flex;
		align-items: flex-start;
		gap: 10px;
		padding: 10px 0;
		border-bottom: 1px solid var(--th-border-color);
		font-family: var(--body-font);
		font-size: 16px;
		font-weight: 600;
		line-height: 1.75;
		color: var(--body-color);
	}

	#struktur-sec .org-card .member-list li:last-child {
		border-bottom: 0;
		padding-bottom: 0;
	}

	#struktur-sec .org-card .member-list i {
		color: var(--theme-color);
		margin-top: 4px;
	}

	#struktur-sec .org-card:not(.is-open) .member-list .is-extra {
		display: none;
	}

	#struktur-sec .org-toggle {
		align-self: flex-start;
		margin-top: 16px;
		padding: 0;
		border: 0;
		background: transparent;
		color: var(--theme-color);
		font-family: var(--title-font);
		font-size: 16px;
		font-weight: 700;
		line-height: 1.4;
		cursor: pointer;
	}

	#struktur-sec .org-toggle:hover {
		color: var(--theme-color2);
	}
</style>
<div class="breadcumb-wrapper" data-bg-src="<?php echo base_url(); ?>assets/public/assets/img/bg/breadcumb-bg.jpg" data-overlay="theme">
	<div class="container">
		<div class="breadcumb-content">
			<h1 class="breadcumb-title">Struktur Organisasi</h1>
			<ul class="breadcumb-menu">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li>Struktur Organisasi</li>
			</ul>
		</div>
	</div>
</div>
<section class="space overflow-hidden" id="struktur-sec">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="title-area text-center">
					<span class="sub-title">Pengurus</span>
					<h2 class="sec-title">Struktur Organisasi PC ISNU Jombang</h2>
				</div>
			</div>
		</div>

		<div class="row gy-30 gx-30 justify-content-center">
			<?php foreach ($struktur as $level => $roles): ?>
				<?php foreach ($roles as $role => $members): ?>
					<div class="col-xl-4 col-md-6">
						<div class="service-card org-card">
							<div class="box-content">
								<h3 class="box-title"><?= $role ?></h3>
								<span class="member-count"><?= count($members) ?> anggota</span>
								<ul class="member-list">
									<?php foreach ($members as $index => $name): ?>
										<li class="<?= $index >= 4 ? 'is-extra' : '' ?>">
											<i class="fas fa-user"></i>
											<span><?= $name ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
								<?php if (count($members) > 4): ?>
									<button type="button" class="org-toggle">Show more</button>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
