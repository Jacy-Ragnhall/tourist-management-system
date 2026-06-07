<section class="page-section bg-dark" id="home">
	<div class="container">
		<h2 class="text-center">Tour Packages</h2>
	<div class="d-flex w-100 justify-content-center">
		<hr class="border-warning" style="border:3px solid" width="15%">
	</div>
	<div class="row g-4">
		<?php
		$packages = $conn->query("SELECT * FROM `packages` order by rand() ");
		$delay = 1;
			while($row = $packages->fetch_assoc() ):
				$cover='';
				if(is_dir(base_app.'uploads/package_'.$row['id'])){
					$img = scandir(base_app.'uploads/package_'.$row['id']);
					$k = array_search('.',$img);
					if($k !== false)
						unset($img[$k]);
					$k = array_search('..',$img);
					if($k !== false)
						unset($img[$k]);
					$cover = isset($img[2]) ? 'uploads/package_'.$row['id'].'/'.$img[2] : "";
				}
				$row['description'] = strip_tags(stripslashes(html_entity_decode($row['description'])));
				$review = $conn->query("SELECT * FROM `rate_review` where package_id='{$row['id']}'");
				$review_count =$review->num_rows;
				$rate = 0;
				while($r= $review->fetch_assoc()){
					$rate += $r['rate'];
				}
				if($rate > 0 && $review_count > 0)
				$rate = number_format($rate/$review_count,0,"");
		?>
			<div class="col-lg-4 col-md-6 animated fadeInUp" style="animation-delay: <?php echo ($delay * 0.1); ?>s">
				<div class="card package-card w-100 h-100 border-0 shadow-lg overflow-hidden">
					<div class="package-img-container position-relative overflow-hidden" style="height: 280px;">
						<img class="card-img-top package-img" src="<?php echo validate_image($cover) ?>" alt="<?php echo $row['title'] ?>" style="width: 100%; height: 100%; object-fit: cover;">
						<div class="package-overlay"></div>
						<div class="package-badge position-absolute"><i class="fas fa-award\"></i> <?php echo $rate >= 4 ? 'Highly Rated' : 'Popular'; ?></div>
					</div>
					<div class="card-body d-flex flex-column">
						<h5 class="card-title truncate-1"><?php echo $row['title'] ?></h5>
						<div class="w-100 d-flex justify-content-start mb-2">
							<div class="stars stars-small">
									<input disabled class="star star-5" id="star-5-<?php echo $row['id']; ?>" type="radio" name="star-<?php echo $row['id']; ?>" <?php echo $rate == 5 ? "checked" : '' ?>/> <label class="star star-5" for="star-5-<?php echo $row['id']; ?>"></label>
									<input disabled class="star star-4" id="star-4-<?php echo $row['id']; ?>" type="radio" name="star-<?php echo $row['id']; ?>" <?php echo $rate == 4 ? "checked" : '' ?>/> <label class="star star-4" for="star-4-<?php echo $row['id']; ?>"></label>
									<input disabled class="star star-3" id="star-3-<?php echo $row['id']; ?>" type="radio" name="star-<?php echo $row['id']; ?>" <?php echo $rate == 3 ? "checked" : '' ?>/> <label class="star star-3" for="star-3-<?php echo $row['id']; ?>"></label>
									<input disabled class="star star-2" id="star-2-<?php echo $row['id']; ?>" type="radio" name="star-<?php echo $row['id']; ?>" <?php echo $rate == 2 ? "checked" : '' ?>/> <label class="star star-2" for="star-2-<?php echo $row['id']; ?>"></label>
									<input disabled class="star star-1" id="star-1-<?php echo $row['id']; ?>" type="radio" name="star-<?php echo $row['id']; ?>" <?php echo $rate == 1 ? "checked" : '' ?>/> <label class="star star-1" for="star-1-<?php echo $row['id']; ?>"></label>
							</div>
						</div>
						<p class="card-text truncate text-muted flex-grow-1"><?php echo $row['description'] ?></p>
						<div class="w-100 d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
							<span class="badge bg-warning text-dark price-badge"><i class="fa fa-tag"></i> FCFA<?php echo number_format($row['cost']) ?></span>
							<a href="./?page=view_package&id=<?php echo md5($row['id']) ?>" class="btn btn-sm btn-primary btn-animated">View <i class="fa fa-arrow-right"></i></a>
						</div>
					</div>
				</div>
			</div>
		<?php 
		$delay++;
		if($delay > 5) $delay = 1;
		endwhile; 
		?>
	</div>
	</div>
</section>