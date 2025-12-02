<!DOCTYPE html>
<html lang="en">

<head>
	<?php include 'link.php' ?>
</head>

<body>
	<div class="site_content">
		<!-- Preloader Start -->
		<div id="overlayer">
			<div id="spinner">
				<svg class="spinner-webkit" xmlns="http://www.w3.org/2000/svg" viewBox="-1 -1 54 54">
					<path d="M28.14,44a3.26,3.26,0,0,1,.53,1.63l.3,4.93a1.42,1.42,0,0,0,1.66,1.31A25.85,25.85,0,0,0,52.18,26.38v0A25.84,25.84,0,1,0,22.05,51.83a1.43,1.43,0,0,0,1.66-1.31L24,45.6a3.74,3.74,0,0,1,1.7-2.84l6.52-5.18a7.06,7.06,0,0,0,2.61-5.71L33.43,9.11A.16.16,0,0,0,33.26,9L32.18,9A1.4,1.4,0,0,0,30.9,10.4v15a1.46,1.46,0,0,1-1.46,1.46h0A1.46,1.46,0,0,1,28,25.45V10.79a1.65,1.65,0,0,0-1.65-1.65h0a1.65,1.65,0,0,0-1.65,1.65V25.45a1.46,1.46,0,0,1-1.46,1.46h0a1.46,1.46,0,0,1-1.46-1.46v-15A1.4,1.4,0,0,0,20.5,9L19.42,9a.16.16,0,0,0-.17.15L17.84,31.87a7.06,7.06,0,0,0,2.61,5.71l5.89,4.68"></path>
				</svg>
				<div class="spinner-ie"></div>
			</div>
		</div>
		<!-- Preloader End -->
		<?php include 'header.php' ?>
		<!--Header Section Start -->
		<section id="menupage-1-section">
			<div class="contact-us-img">
				<div class="menupage-1-overlay"></div>
				<div class="menupage-1-conten">
					<h1 class="menupage-1-hero-txt1 wow fadeInDown" data-wow-duration="1s" data-wow-delay="2.5s">Contact Us</h1>
				</div>
			</div>
			<div class="breadcrumb-section">
				<div class="container">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">
							<a href="home">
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
						<li class="breadcrumb-item active" aria-current="page">Contact Us</li>
					</ol>
				</div>
			</div>
			<div class="menupage1-boder"></div>
		</section>
		<!-- Header Section Start -->
		<!-- Contact  Section Start -->
		<section id="contact-us-page">
			<div class="container ptb-100 line ">
				<span class="line-3"></span>
				<span class="line-4"></span>
				<span class="line-5"> </span>
				<div class="about-us-page-full">
					<div class="about-us-left">
						<form class="about-us-form">
							<div class="about-us-form-top">
								<h2 class="about-us-txt1">Got Any Questions?</h2>
								<p class="about-us-txt2">Use the form below to get in touch with the support team</p>
							</div>
							<div class="about-us-form-bottom">
								<div class="single-input-form-about-us">
									<input type="text" name="name" placeholder="Name" class="about-us-input-custom name-icon">
								</div>
								<div class="single-input-form-about-us">
									<input type="email" name="email" placeholder="Email Address" class="about-us-input-custom email-icon">
								</div>
								<div class="single-input-form-about-us">
									<input type="tel" name="number" placeholder="Phone Number" class="about-us-input-custom mobile-icon">
								</div>
								<div class="single-input-form-about-us">
									<textarea name="comment" placeholder="Message" class="about-us-message message-icon"></textarea>
								</div>
								<div class="send-message-btn">
									<a href="#">Send Your Message</a>
								</div>
							</div>
						</form>
					</div>
					<div class="about-us-right">
						<div class="about-us-right-full">
							<div class="about-first-img">
								<img src="<?= base_url() ?>public/assets/images/contact-us/contact-1.png" alt="item-img" class="img-fluid">
							</div>
							<div class="about-second-img">
								<img src="<?= base_url() ?>public/assets/images/contact-us/contact-2.png" alt="item-img" class="img-fluid">
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Contact  Section End -->
		<!-- Map Section Start -->
		<div class="map-section-about-us">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3637.5522297977363!2d80.75387807499303!3d24.25743497832788!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39838b251cb7a71b%3A0xef92483d1eb75859!2sKadambari%20Hotel%20and%20Restaurant!5e0!3m2!1sen!2sin!4v1764590157236!5m2!1sen!2sin" width="1920" height="690" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

		</div>
		<!-- Map Section End -->
		<?php include 'footer.php' ?>
		<!--Scroll Top to Bottom Section Start -->
		<div class="scroll-top" data-scroll="up" style="">
		</div>
		<!--Scroll Top to Bottom Section End -->
	</div>
	<?php include 'script.php' ?>
</body>

</html>