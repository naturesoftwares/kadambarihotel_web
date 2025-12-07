	<!DOCTYPE html>
	<html lang="en">

	<head>
		<?php include 'header.php' ?>
	</head>

	<body>
		<div class="site_content">
			<?php include 'navbar.php' ?>
			<!-- Hero Section Start -->
			<section id="menupage-1-section">
				<div class="menupage-1-section-img">
					<div class="menupage-1-overlay"></div>
					<div class="menupage-1-conten">
						<h1 class="menupage-1-hero-txt1 wow fadeInDown" data-wow-duration="1s" data-wow-delay="1s">Rooms</h1>
					</div>
				</div>
				<div class="breadcrumb-section">
					<div class="container">
						<ol class="breadcrumb">
							<li class="breadcrumb-item">
								<a href="index.html">
									<span class="home-icon">
										<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<mask id="mask0_564_5237" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
												<rect width="24" height="24" fill="white" />
											</mask>
											<g mask="url(#mask0_564_5237)">
												<path d="M9.15722 20.7714V17.7047C9.1572 16.9246 9.79312 16.2908 10.581 16.2856H13.4671C14.2587 16.2856 14.9005 16.9209 14.9005 17.7047V17.7047V20.7809C14.9003 21.4432 15.4343 21.9845 16.103 22H18.0271C19.9451 22 21.5 20.4607 21.5 18.5618V18.5618V9.83784C21.4898 9.09083 21.1355 8.38935 20.538 7.93303L13.9577 2.6853C12.8049 1.77157 11.1662 1.77157 10.0134 2.6853L3.46203 7.94256C2.86226 8.39702 2.50739 9.09967 2.5 9.84736V18.5618C2.5 20.4607 4.05488 22 5.97291 22H7.89696C8.58235 22 9.13797 21.4499 9.13797 20.7714V20.7714" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
											</g>
										</svg>
									</span>Home
								</a>
							</li>
							<li class="breadcrumb-item active" aria-current="page">Rooms</li>
						</ol>
					</div>
				</div>
				<div class="menupage1-boder"></div>
			</section>
			<!-- Hero Section End -->
			<!-- Menu Section Start -->
			<section id="menupage-6-menu-section">
				<div class="container ptb-100 line">
					<span class="line-3"></span>
					<span class="line-4"></span>
					<span class="line-5"> </span>
					<div class="menupage-6-menu-top">
						<p class="homemenu-txt1"><span class="pr-10"><img src="<?= base_url('public/assets/images/Homepage1/yellow-star.png') ?>" alt="yellow-star"></span>Our Rooms<span class="pf-10"><img src="<?= base_url('public/assets/images/Homepage1/yellow-star.png') ?>" alt="yellow-star"></span></p>
						<h2 class="homemenu-txt2">Comfortable With Good Price</h2>
						<p class="homemenu-txt3">Diam leo massa pellentesque a neque turpis cum mi gravida. Amet massa adipiscing mi dictum urna commodo. Fringilla ipsum etiam habitasse dolor lacus viverra.</p>
					</div>
					<div class="menupage-6-menu-bottom">


						<?php foreach ($room_list as $row) { ?>
							<div class="menupage-6-menu-bottom-full wow fadeInUp mt-3" data-wow-duration="1s" data-wow-delay="1.5s">
								<a href="#">
									<img class="room-image" src="<?= base_url('public/assets/img/room/' . $row->image1) ?>" class="img-fluid" alt="menu-img">
								</a>
								<p class="home3-menu-txt1"><?= $row->category ?> (<?= $row->text ?>)</p>
								<p class="home3-menu-txt2">₹<?= $row->price ?></p>
								<a href="<?= base_url("rooms?single_room=" . base64_encode($row->id)) ?>">
									<p class="home3-menu-txt2"><button class="btn btn-sm btn-warning">Add to cart</button></p>
								</a>
							</div>
						<?php } ?>

					</div>
				</div>
			</section>
			<!-- Menu Section End -->
			
			<!-- Testimonial Section Start -->
			<section id="menupage-1-testimonials-sec">
				<div class="menupage-1-testimo-overlay"></div>
				<div class="container">
					<div class="home2-testimonials-sec-full">
						<div class="home2-test-top">
							<p class="homemenu-txt1 wow fadeInUp  " data-wow-duration="1s"><span class="pr-10"><img src="<?= base_url("public/assets/images/Homepage1/yellow-star.png") ?>" alt="yellow-star"></span>TESTIMONIALS<span class="pf-10"><img src="<?= base_url("public/assets/images/Homepage1/yellow-star.png") ?>" alt="yellow-star"></span></p>
							<h2 class="homemenu-txt2 homemenu-txt22 wow fadeInUp " data-wow-duration="1.4s">The Reviews Of Customers When Coming To Our Restaurant!</h2>
						</div>
						<div class="home2-test-bottom wow fadeInUp" data-wow-duration="1.6s">
							<div class="home2-test-bottom-full">
								<div class="home2-test-slider">
									<p class="home2-test-txt1">“ This bermiz restaurant has left the best impressions! Hospitable hosts, delicious dishes, beautiful presentation, wide wine
										list and wonderful dessert. I recommend to everyone! I would like to come back here again and again.”</p>
									<p class="home2-test-txt2">PAUL SERGEO</p>
								</div>
								<div class="home2-test-slider">
									<p class="home2-test-txt1">“ This bermiz restaurant has left the best impressions! Hospitable hosts, delicious dishes, beautiful presentation, wide wine
										list and wonderful dessert. I recommend to everyone! I would like to come back here again and again.”</p>
									<p class="home2-test-txt2">PAUL SERGEO</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- Testimonial Section End -->
			<?php include 'footer.php' ?>
			<!--Scroll Top to Bottom Start -->
			<div class="scroll-top" data-scroll="up" style="">
			</div>
			<!--Scroll Top to Bottom  End -->
		</div>
		<?php include 'script.php' ?>
	</body>

	</html>