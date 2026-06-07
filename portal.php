
<style>
	header.masthead{
		background-image: url('<?php echo validate_image($_settings->info('cover')) ?>') !important;
	}
	header.masthead .container{
		background:#0000006b;
	}
</style>
<!-- Masthead-->
<header class="masthead home-hero">
	<div class="container hero-content text-center">
		<div class="masthead-subheading animated fadeInUp delay-1">Welcome To Travel Compass</div>
		<div class="masthead-subheading animated fadeInUp delay-2">Your next unforgettable escape starts here</div>
		<div class="masthead-heading text-uppercase animated fadeInUp delay-3">Explore the world with style</div>
		<div class="d-flex justify-content-center gap-3 animated fadeInUp delay-4">
			<a class="btn btn-primary btn-xl text-uppercase" href="./?page=packages">View Tours</a>
			<a class="btn btn-outline-light btn-xl text-uppercase" href="./?page=about">Our Story</a>
		</div>
	</div>
</header>
<!-- Services-->

<!-- Travel highlight -->
<section class="page-section bg-light py-5">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-6 animated fadeInLeft delay-1">
				<h2 class="section-heading text-uppercase">Why travel with us?</h2>
				<p class="text-muted">From sun-soaked beaches to vibrant city escapes, Travel Compass delivers handcrafted journeys with local insight, VIP experiences, and joyful planning.</p>
				<ul class="list-unstyled feature-list">
					<li><i class="fas fa-map-marker-alt text-warning"></i> Handpicked destinations chosen for adventure and comfort</li>
					<li><i class="fas fa-hiking text-warning"></i> Local guides, immersive activities, and hidden gems</li>
					<li><i class="fas fa-star text-warning"></i> Flexible itineraries backed by 24/7 support</li>
				</ul>
				<a class="btn btn-warning btn-lg text-uppercase mt-3" href="./?page=packages">Browse Tours</a>
			</div>
			<div class="col-lg-6 animated fadeInRight delay-2">
				<div class="row gy-4">
					<div class="col-md-6">
						<div class="card feature-card shadow-sm p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-sun fa-2x"></i></div>
							<h5>Sunrise adventures</h5>
							<p>Discover breathtaking landscapes, cultural stories, and unforgettable days.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card feature-card shadow-sm p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-hands-helping fa-2x"></i></div>
							<h5>Local expertise</h5>
							<p>Travel like a local with trusted plans built by our expert team.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card feature-card shadow-sm p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-globe-americas fa-2x"></i></div>
							<h5>Global escapes</h5>
							<p>Choose from coastal hideaways, city breaks, and cultural journeys worldwide.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card feature-card shadow-sm p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-heart fa-2x"></i></div>
							<h5>Feel-good travel</h5>
							<p>Every package is designed to create memories, not just itineraries.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Call to Action -->
<section class="page-section bg-primary text-white text-center py-5 animated fadeInUp delay-2">
	<div class="container">
		<h2 class="section-heading text-uppercase">Ready for an adventure?</h2>
		<p class="lead mb-4">Start planning your perfect trip today with Travel Compass.</p>
		<div class="d-flex justify-content-center gap-3 flex-wrap">
			<a class="btn btn-warning btn-lg text-uppercase" href="./?page=packages">Browse Packages</a>
			<a class="btn btn-outline-light btn-lg text-uppercase" href="./?page=contact">Get in Touch</a>
		</div>
	</div>
</section>