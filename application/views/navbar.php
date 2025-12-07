			<!-- Preloader Start -->
			<!-- <div id="overlayer">
				<div id="spinner">
					<svg class="spinner-webkit" xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 54 54">
						<path d="M28.14,44a3.26,3.26,0,0,1,.53,1.63l.3,4.93a1.42,1.42,0,0,0,1.66,1.31A25.85,25.85,0,0,0,52.18,26.38v0A25.84,25.84,0,1,0,22.05,51.83a1.43,1.43,0,0,0,1.66-1.31L24,45.6a3.74,3.74,0,0,1,1.7-2.84l6.52-5.18a7.06,7.06,0,0,0,2.61-5.71L33.43,9.11A.16.16,0,0,0,33.26,9L32.18,9A1.4,1.4,0,0,0,30.9,10.4v15a1.46,1.46,0,0,1-1.46,1.46h0A1.46,1.46,0,0,1,28,25.45V10.79a1.65,1.65,0,0,0-1.65-1.65h0a1.65,1.65,0,0,0-1.65,1.65V25.45a1.46,1.46,0,0,1-1.46,1.46h0a1.46,1.46,0,0,1-1.46-1.46v-15A1.4,1.4,0,0,0,20.5,9L19.42,9a.16.16,0,0,0-.17.15L17.84,31.87a7.06,7.06,0,0,0,2.61,5.71l5.89,4.68"></path>
					</svg>
					<div class="spinner-ie"></div>
				</div>
			</div> -->
			<!-- Preloader End -->
			<!-- Header Section Start -->
			<header id="header-homepage1">
				<div class="header-full-section">
					<div class="header-logo">
						<a href="<?= base_url() ?>">
							<img src="<?= base_url() ?>public/assets/images/logo2.png" alt="header-logo" class="homepage1-logo" style="width: 180px; height:40px;">
						</a>
					</div>
					<div class="header-menu-wrap">
						<div class="header-nav-wrap">
							<nav class="navbar navbar-expand-xl p-0">
								<div class="navbar-collapse" id="navbarSupportedContent">
									<div class="navbar-nav mx-auto align-items-center">
										<?php
										$current_url = explode("/", uri_string())[0];
										?>
										<ul class="nav-left p-0">
											<li class="nav-item">
												<a class="nav-link <?= $current_url == '' ? 'active' : '' ?>" aria-current="page" href="home">Home</a>
											</li>
											<li class="nav-item">
												<a class="nav-link <?= $current_url == 'about-us' ? 'active' : '' ?>" href="about-us">
													About Us
												</a>
											</li>
											<li class="nav-item">
												<a class="nav-link <?= $current_url == 'menu' ? 'active' : '' ?>" href="menu">
													Menu
												</a>
											</li>
											<li class="nav-item">
												<a class="nav-link <?= $current_url == 'rooms' ? 'active' : '' ?>" href="rooms">
													Rooms
												</a>
											</li>
											<li class="nav-item">
												<a class="nav-link <?= $current_url == 'contact-us' ? 'active' : '' ?>" href="contact-us">Contact Us</a>
											</li>
										</ul>
									</div>
								</div>
							</nav>
						</div>
					</div>
					<div class="mobile-menu-wrap d-lg-none d-block">
						<div class="mb-header-left">
							<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedmobile" aria-controls="navbarSupportedmobile" aria-expanded="false" aria-label="Toggle navigation">
								<span class="navbar-toggler-icon"><i class="fa-solid fa-bars"></i></span>
							</button>
							<div class="collapse navbar-collapse" id="navbarSupportedmobile">
								<span class="close-menu"><i class="fa-regular fa-xmark"></i></span>
								<nav id='cssmenu'>
									<ul class="open-detail-menu">
										<li>
											<a class="nav-link <?= $current_url == '' ? 'active' : '' ?>" aria-current="page" href="home">Home</a>
										</li>
										<li>
											<a class="nav-link <?= $current_url == 'about-us' ? 'active' : '' ?>" href="about-us">
												About Us
											</a>
										</li>
										<li>
											<a class="nav-link <?= $current_url == 'menu' ? 'active' : '' ?>" href="menu">
												Menu
											</a>
										</li>
										<li>
											<a class="nav-link <?= $current_url == 'rooms' ? 'active' : '' ?>" href="rooms">
												Rooms
											</a>
										</li>
										<li>
											<a class="nav-link <?= $current_url == 'contact-us' ? 'active' : '' ?>" href="contact-us">Contact Us</a>
										</li>
									</ul>
								</nav>
							</div>
						</div>
					</div>
					<div class="header-cart-sec">
						<div class="mobile-menu-icon">
							<a data-bs-toggle="collapse" href="#navbarSupportedmobile" role="button">
								<i class="fa-solid fa-bars"></i>
							</a>
						</div>
						<div class="header-cart-sec-first">
							<a href="<?= base_url("cart") ?>" class="cart-badge">
								<img src="<?= base_url() ?>public/assets/images/Homepage1/cart-icon.svg" alt="cart-icon">
								<div class="cart-no"><?= $this->cart->total_items() ?></div>
							</a>
						</div>
					</div>
				</div>
				<div class="header-boder"></div>
			</header>
			<!-- Header Section End -->