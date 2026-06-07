<style>
	header.about-hero {
		background-image: url('<?php echo validate_image($_settings->info('cover')) ?>') !important;
		min-height: 70vh;
		background-size: cover;
		background-position: center;
		position: relative;
	}
	header.about-hero::before {
		content: '';
		position: absolute;
		inset: 0;
		background: rgba(0,0,0,.45);
	}
	header.about-hero .container {
		position: relative;
		z-index: 2;
		padding-top: 8rem;
		padding-bottom: 8rem;
	}
	header.about-hero .masthead-heading,
	header.about-hero .masthead-subheading {
		color: #fff;
	}
	.about-intro {
		font-size: 1.05rem;
		line-height: 1.8;
	}
	.about-feature {
		border: none;
		transition: transform .3s ease, box-shadow .3s ease;
	}
	.about-feature:hover {
		transform: translateY(-10px);
		box-shadow: 0 24px 45px rgba(0,0,0,.12);
	}
	.about-feature .icon-wrap {
		width: 70px;
		height: 70px;
		line-height: 70px;
		border-radius: 50%;
		background: rgba(255, 193, 7, .12);
		display: inline-flex;
		justify-content: center;
		align-items: center;
	}
</style>

<header class="masthead about-hero">
	<div class="container text-center">
		<div class="masthead-subheading animated fadeInUp delay-1">About Travel Compass</div>
		<div class="masthead-heading text-uppercase animated fadeInUp delay-2">Your journey, reimagined</div>
		<p class="lead text-white animated fadeInUp delay-3">We bring destinations to life with carefully curated tours, local experts, and unforgettable travel moments.</p>
		<a class="btn btn-warning btn-xl text-uppercase animated fadeInUp delay-4" href="./?page=packages">Explore Packages</a>
	</div>
</header>

<section class="page-section bg-light">
	<div class="container">
		<div class="row gx-5 align-items-center">
			<div class="col-lg-6 animated fadeInLeft delay-1">
				<h2 class="section-heading text-uppercase">Our story</h2>
				<div class="card p-4 shadow-sm">
					<div class="card-body about-intro">
						<?php echo file_get_contents(base_app.'about.html') ?>
					</div>
				</div>
			</div>
			<div class="col-lg-6 animated fadeInRight delay-2">
				<div class="row gy-4">
					<div class="col-md-6">
						<div class="card about-feature p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-globe-americas fa-2x text-warning"></i></div>
							<h5>Global Experiences</h5>
							<p>Iconic destinations and hidden gems across the world.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card about-feature p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-hands-helping fa-2x text-warning"></i></div>
							<h5>Local Guides</h5>
							<p>Travel with local experts who know every route and story.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card about-feature p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-clock fa-2x text-warning"></i></div>
							<h5>Seamless Planning</h5>
							<p>Everything is organized so you can focus on the adventure.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card about-feature p-4 text-center">
							<div class="icon-wrap mb-3"><i class="fas fa-heart fa-2x text-warning"></i></div>
							<h5>Memorable Moments</h5>
							<p>Trips designed to create lasting memories and joyful stories.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="page-section">
	<div class="container text-center">
		<h2 class="section-heading text-uppercase">Ready to start your next adventure?</h2>
		<p class="text-muted">Contact our travel specialists to craft a custom itinerary or book your dream trip today.</p>
		<a class="btn btn-primary btn-xl text-uppercase" href="./?page=contact">Contact Us</a>
	</div>
</section>
<style>
    header.about-hero {
        background-image: url('<?php echo validate_image($_settings->info('cover')) ?>') !important;
        min-height: 70vh;
        background-size: cover;
        background-position: center;
        position: relative;
    }
    header.about-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,.55);
    }
    header.about-hero .container {
        position: relative;
        z-index: 2;
        padding-top: 8rem;
        padding-bottom: 8rem;
    }
    .about-hero h1,
    .about-hero p,
    .about-hero .btn {
        opacity: 0;
    }
</style>
<header class="masthead about-hero">
    <div class="container text-center hero-content">
        <div class="masthead-subheading animated fadeInUp delay-1">Travel Compass</div>
        <div class="masthead-heading text-uppercase animated fadeInUp delay-2">Your guide to unforgettable journeys</div>
        <p class="lead text-white animated fadeInUp delay-3">We design adventures with heart, culture, and unforgettable moments in every destination.</p>
        <a class="btn btn-warning btn-xl text-uppercase animated fadeInUp delay-4" href="./?page=packages">Explore Packages</a>
    </div>
</header>
<section class="page-section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-heading text-uppercase">About Travel Compass</h2>
            <p class="text-muted">From hidden gems to landmark escapes, we make travel planning feel effortless and exciting.</p>
        </div>
        <div class="row gy-4">
            <div class="col-lg-6 animated fadeInLeft delay-1">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <?php echo file_get_contents(base_app.'about.html') ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 animated fadeInRight delay-2">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card feature-card shadow-sm p-4 text-center">
                            <div class="icon-wrap mb-3"><i class="fas fa-route fa-2x"></i></div>
                            <h5>Curated Journeys</h5>
                            <p>Handcrafted trips built around your interests and travel style.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card feature-card shadow-sm p-4 text-center">
                            <div class="icon-wrap mb-3"><i class="fas fa-users fa-2x"></i></div>
                            <h5>Local Experts</h5>
                            <p>Guides, partners, and experiences sourced from trusted locals.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card feature-card shadow-sm p-4 text-center">
                            <div class="icon-wrap mb-3"><i class="fas fa-calendar-day fa-2x"></i></div>
                            <h5>Flexible Itineraries</h5>
                            <p>Change your travel pace, add stops, or explore on your own terms.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card feature-card shadow-sm p-4 text-center">
                            <div class="icon-wrap mb-3"><i class="fas fa-headset fa-2x"></i></div>
                            <h5>24/7 Support</h5>
                            <p>Always-on travel support for smooth, worry-free adventures.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5 animated fadeInUp delay-3">
            <a class="btn btn-primary btn-lg" href="./?page=contact">Get In Touch</a>
        </div>
    </div>
</section>
<script>
    $(function(){
        $('.hero-content .masthead-subheading, .hero-content .masthead-heading, .hero-content .lead, .hero-content .btn').addClass('animated');
    })
</script>
