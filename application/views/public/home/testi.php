<style>
	#testi-sec .org-card {
		height: 100%;
	}

	#testi-sec .org-card .box-content {
		height: 100%;
		text-align: left;
		display: flex;
		flex-direction: column;
	}

	#testi-sec .org-card .box-title {
		font-family: var(--title-font);
		font-size: 24px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--title-color);
		margin-bottom: 12px;
	}

	#testi-sec .org-card .member-count {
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

	#testi-sec .org-card .member-list {
		list-style: none;
		margin: 0;
		padding: 0;
	}

	#testi-sec .org-card .member-list li {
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

	#testi-sec .org-card .member-list li:last-child {
		border-bottom: 0;
		padding-bottom: 0;
	}

	#testi-sec .org-card .member-list i {
		color: var(--theme-color);
		margin-top: 4px;
	}

	#testi-sec .org-card:not(.is-open) .member-list .is-extra {
		display: none;
	}

	#testi-sec .org-toggle {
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

	#testi-sec .org-toggle:hover {
		color: var(--theme-color2);
	}

	#testi-sec .org-more {
		margin-top: 40px;
	}
</style>
<section class="testi-area-1 space overflow-hidden" id="testi-sec">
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
			<?php $count = 0; ?>
			<?php foreach ($struktur as $level => $roles): ?>
				<?php if ($count++ >= 3) break; ?>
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

		<div class="text-center org-more">
			<a href="<?= base_url('/anggota/get_struktur') ?>" class="th-btn">Lihat Selengkapnya <i class="fas fa-arrow-up-right ms-2"></i></a>
		</div>
	</div>
</section>
