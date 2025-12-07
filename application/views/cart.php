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
					<h1 class="menupage-1-hero-txt1 wow fadeInDown" data-wow-duration="1s" data-wow-delay="2.5s">Cart View</h1>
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
						<li class="breadcrumb-item active" aria-current="page">Cart View</li>
					</ol>
				</div>
			</div>
			<div class="menupage1-boder"></div>
		</section>
		<!-- Hero Section End -->
		<!-- Cart Section End -->
		<section id="cart-section-deatils">
			<div class="container line">
				<span class="line-3"></span>
				<span class="line-4"></span>
				<span class="line-5"> </span>
				<div class="cart-section-deatils-full">
					<h2 class="d-none">Cart Page</h2>
					<h3 class="d-none">Cart</h3>
					<form action="<?= base_url("update-cart") ?>" method="post">
						<table class="cart-view-table">
							<tr class="cart-view-table-name">
								<th style="width:15%">Image</th>
								<th style="width:35%">Details</th>
								<th style="width:10%">Price</th>
								<th style="width:20%">Quantity</th>
								<th style="width:10%">Total</th>
								<th style="width:10%">Clear All</th>
							</tr>
							<?php foreach ($cart_list as $index => $cart_item) : $total_amount += $cart_item["subtotal"]; ?>
								<tr class="cart-view-table-details">
									<td>
										<?php if ($cart_item['type'] == 'room') : ?>
											<img class="menu-cart-image" src="<?= base_url('public/assets/img/room/' . $cart_item["image"]) ?>" alt="menu-img">
										<?php else : ?>
											<img class="menu-cart-image" src="<?= base_url('public/assets/img/' . $cart_item["image"]) ?>" alt="menu-img">
										<?php endif; ?>
									</td>
									<td>
										<div class="prod-name-cart-view"><?= $cart_item["name"] ?></div>
									</td>
									<td class="prod-name-cart-view">₹<?= $cart_item["price"] ?></td>
									<td>
										<div class="cart-view">
											<span id="minus1" class="sub minus-class">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<mask style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
														<path d="M0 0H24V24H0V0Z" fill="white"></path>
													</mask>
													<g mask="url(#mask0_502_14353)">
														<path d="M5 11H19V13H5V11Z" fill="#99A9AD"></path>
													</g>
												</svg>
											</span>
											<input id="qty1" type="number" value="<?= $cart_item["qty"] ?>" name="qty[<?= $cart_item["rowid"] ?>]" class="qty input-class">
											<span id="add1" class="add add-class">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<mask style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24">
														<path d="M0 0H24V24H0V0Z" fill="white"></path>
													</mask>
													<g mask="url(#mask0_502_14350)">
														<path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z" fill="#99A9AD"></path>
													</g>
												</svg>
											</span>
										</div>
									</td>
									<td class="prod-name-cart-view">₹<?= $cart_item["subtotal"] ?></td>
									<td><a href="<?= base_url('remove-cart-item?rowid=' . $cart_item['rowid']) ?>">
											<i class="fa-regular fa-xmark close-btn"></i>
										</a></td>
								</tr>
							<?php endforeach; ?>
							<?php if ($this->cart->total_items() > 0) : ?>
								<tr>
									<td colspan="3"></td>
									<td style="text-align: right;">
										<a class="btn btn-link" href="<?= base_url('delete-all-cart-item') ?>">Clear all</a>
									</td>
									<td colspan="2" style="text-align: right;">
										<button class="checkout-btn" type="submit">Update Cart</button>
									</td>
								</tr>
							<?php endif; ?>
						</table>
					</form>
				</div>
			</div>
		</section>
		<!-- Cart Section End -->

		<section id="Checkout-section">
			<div class="container line Checkout-section mt-100">
				<span class="line-3"></span>
				<span class="line-4"></span>
				<span class="line-5"> </span>
				<div class="Checkout-section-full">
					<div class="Checkoutpage-left">
						<form id="checkout_form" method="POST" action="<?= base_url("store") ?>" class="checkout-form1">
							<h2 class="d-none">Checkout</h2>
							<div class="bill-txt">
								<h3>Billing details</h3>
							</div>
							<div class="checkout-descrip">
								<div class="checkout-deatils">
									<div class="input-group custom-field">
										<input type="text" id="name" name="name" value="" required class="custom-form-control" placeholder="Full Name*">
									</div>
								</div>
								<div class="checkout-deatils">
									<div class="input-group custom-field">
										<input type="number" id="mobile" value="" name="mobile" required class="custom-form-control" placeholder="Phone*">
									</div>
								</div>
								<div class="checkout-deatils">
									<div class="input-group custom-field">
										<input type="email" id="email" value="" name="email" required class="custom-form-control" placeholder="Email*">
									</div>
								</div>
							</div>
							<input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" />
							<input type="hidden" name="merchant_total" id="merchant_total" />
							<input type="hidden" name="merchant_order_id" id="merchant_order_id" value="<?= $merchant_order_id; ?>" />
						</form>
					</div>
					<div class="Checkoutpage-right">
						<div class="checkout-sec-full checkout-sec-full1 ">
							<div class="checkout-sec-right checkout-sec-right1">
								<div class="cart-sec-coupon">
									<h4 class="chek-txt1">Total Cart Item (<?= $this->cart->total_items() ?>)</h4>
									<p class="total-txt"><span>Total Amount:</span> <span>₹<?= $total_amount ?></span></p><br>
									<button class="checkout-btn" onclick="razorpaySubmit(this);" type="button">Pay Now</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

				<script type="text/javascript">
					var razorpay_submit_btn, razorpay_instance;

					function razorpaySubmit(el) {
						var name = document.getElementById("name").value;
						var mobile = document.getElementById("mobile").value;
						var email = document.getElementById("email").value;

						var price = "<?= $total_amount ?>";
						var price_razorpay = price * 100;

						if (name == '' || email == '' || mobile == '') {
							alert("Please fill all mandatory fields. Mark by * sign.");
							document.getElementById("name").focus();
							return false;
						}

						if (mobile.toString().length != 10) {
							alert("Please enter 10 digit valid mobile number");
							document.getElementById("mobile").focus();
							return false;
						}

						var mailFormat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;

						if (!email.match(mailFormat)) {
							alert("Please enter valid email address");
							document.getElementById("email").focus();
							return false;
						}

						var razorpay_options = {
							key: "<?= KEY_ID; ?>",
							amount: price_razorpay,
							name: name,
							description: "Cost Of Event Fee",
							netbanking: true,
							currency: "INR",
							prefill: {
								name: name,
								email: email,
								contact: mobile
							},
							notes: {
								soolegal_order_id: "<?= $merchant_order_id; ?>",
							},
							handler: function(transaction) {
								document.getElementById('razorpay_payment_id').value = transaction.razorpay_payment_id;
								document.getElementById('merchant_total').value = price;
								document.getElementById('checkout_form').submit();
							},
							"modal": {
								"ondismiss": function() {
									document.getElementById('checkout_form').submit();
								}
							}
						};


						if (typeof Razorpay == 'undefined') {
							setTimeout(razorpaySubmit, 200);
							if (!razorpay_submit_btn && el) {
								razorpay_submit_btn = el;
								el.disabled = true;
								el.value = 'Please wait...';
							}
						} else {
							if (!razorpay_instance) {
								razorpay_instance = new Razorpay(razorpay_options);
								if (razorpay_submit_btn) {
									razorpay_submit_btn.disabled = false;
									razorpay_submit_btn.value = "Pay Now";
								}
							}
							razorpay_instance.open();
						}
					}
				</script>
			</div>
		</section>
		<?php include 'footer.php' ?>
		<!--Scroll Top to Bottom Start -->
		<div class="scroll-top" data-scroll="up" style="">
		</div>
		<!--Scroll Top to Bottom  End -->
	</div>
	<?php include 'script.php' ?>
</body>

</html>