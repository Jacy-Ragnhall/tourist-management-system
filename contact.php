<style>
	header.contact-hero {
		background-image: url('<?php echo validate_image($_settings->info('cover')) ?>') !important;
		min-height: 65vh;
		background-size: cover;
		background-position: center;
		position: relative;
	}
	header.contact-hero::before {
		content: '';
		position: absolute;
		inset: 0;
		background: rgba(0,0,0,.55);
	}
	header.contact-hero .container {
		position: relative;
		z-index: 2;
		padding-top: 7rem;
		padding-bottom: 7rem;
	}
	.contact-card {
		border: none;
		transition: transform .3s ease, box-shadow .3s ease;
	}
	.contact-card:hover {
		transform: translateY(-10px);
		box-shadow: 0 24px 45px rgba(0,0,0,.12);
	}
	.contact-info i {
		font-size: 1.5rem;
		color: #ffc107;
		margin-right: .75rem;
	}
	.form-control {
		border-radius: .5rem;
	}
</style>

<header class="masthead contact-hero">
	<div class="container text-center">
		<div class="masthead-subheading animated fadeInUp delay-1">Get in touch</div>
		<div class="masthead-heading text-uppercase animated fadeInUp delay-2">Let's plan your escape</div>
		<p class="lead text-white animated fadeInUp delay-3">Our travel experts are ready to answer questions, tailor itineraries, and help you book the perfect trip.</p>
	</div>
</header>

<section class="page-section bg-light">
	<div class="container">
		<div class="text-center mb-5">
			<h2 class="section-heading text-uppercase">Contact details</h2>
			<p class="text-muted">Choose the best way to reach us and let travel inspiration take over.</p>
		</div>
		<div class="row gy-4">
			<div class="col-md-4 animated fadeInLeft delay-1">
				<div class="card contact-card p-4 text-center">
					<div class="mb-3 contact-info"><i class="fas fa-phone"></i><strong>Phone</strong></div>
					<p>+1 234 567 890</p>
			</div>
			</div>
			<div class="col-md-4 animated fadeInUp delay-2">
				<div class="card contact-card p-4 text-center">
					<div class="mb-3 contact-info"><i class="fas fa-envelope"></i><strong>Email</strong></div>
					<p>hello@travelcompass.com</p>
				</div>
			</div>
			<div class="col-md-4 animated fadeInRight delay-3">
				<div class="card contact-card p-4 text-center">
					<div class="mb-3 contact-info"><i class="fas fa-map-marker-alt"></i><strong>Office</strong></div>
					<p>123 Adventure Lane, Vacation City</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="page-section">
	<div class="container">
		<div class="text-center mb-5">
			<h2 class="section-heading text-uppercase">Send us a message</h2>
			<p class="text-muted">Tell us about your ideal trip and we’ll help bring it to life.</p>
		</div>
		<div class="row justify-content-center">
			<div class="col-lg-8 animated fadeInUp delay-2">
				<form id="contactForm">
					<div class="row g-3">
						<div class="col-md-6">
							<input class="form-control" id="name" name="name" type="text" placeholder="Your Name *" required />
						</div>
						<div class="col-md-6">
							<input class="form-control" id="email" name="email" type="email" placeholder="Your Email *" required />
						</div>
						<div class="col-12">
							<input class="form-control" id="subject" name="subject" type="text" placeholder="Subject *" required />
						</div>
						<div class="col-12">
							<textarea class="form-control" id="message" name="message" placeholder="Your Message *" rows="5" required></textarea>
						</div>
					</div>
					<div class="text-center mt-4"><button class="btn btn-primary btn-xl text-uppercase" id="submitButton" type="submit">Send Message</button></div>
				</form>
			</div>
		</div>
	</div>
</section>

<script>
$(function(){
	$('#contactForm').submit(function(e){
		e.preventDefault()
		$.ajax({
			url:_base_url_+"classes/Master.php?f=save_inquiry",
			method:"POST",
			data:$(this).serialize(),
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured",'error')
				end_loader()
			},
			success:function(resp){
				if(typeof resp == 'object' && resp.status == 'success'){
					alert_toast("Inquiry sent",'success')
					$('#contactForm').get(0).reset()
				}else{
					console.log(resp)
					alert_toast("An error occured",'error')
					end_loader()
				}
			}
		})
	})
})
</script>
