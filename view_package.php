<?php
$package_found = false;
$review_count = 0;
$rate = 0;
$feed = array();
$files = array();

if (isset($_GET['id'])) {
    $package_id_hash = preg_replace('/[^a-f0-9]/i', '', $_GET['id']);
    if (strlen($package_id_hash) === 32) {
        $package_id_hash = $conn->real_escape_string($package_id_hash);
        $packages = $conn->query("SELECT * FROM `packages` WHERE md5(id) = '{$package_id_hash}' LIMIT 1");
        if ($packages && $packages->num_rows > 0) {
            $package_found = true;
            foreach ($packages->fetch_assoc() as $k => $v) {
                $$k = $v;
            }
            $review = $conn->query("SELECT r.*, concat(firstname,' ',lastname) as name FROM `rate_review` r inner join users u on r.user_id = u.id where r.package_id='{$id}' order by unix_timestamp(r.date_created) desc ");
            if ($review) {
                $review_count = $review->num_rows;
                while ($row = $review->fetch_assoc()) {
                    $rate += $row['rate'];
                    if (!empty($row['review'])) {
                        $row['review'] = stripslashes(html_entity_decode($row['review']));
                        $feed[] = $row;
                    }
                }
            }
            if ($rate > 0 && $review_count > 0) {
                $rate = number_format($rate / $review_count, 0, "");
            }
            $user_reviewed = false;
            if(isset($_settings) && $_settings->userdata('id') > 0){
                $chk = $conn->query("SELECT id FROM `rate_review` WHERE package_id='{$id}' AND user_id='".$_settings->userdata('id')."' LIMIT 1");
                if($chk && $chk->num_rows > 0) $user_reviewed = true;
            }
            if (is_dir(base_app . 'uploads/package_' . $id)) {
                $ofile = scandir(base_app . 'uploads/package_' . $id);
                foreach ($ofile as $img) {
                    if (in_array($img, array('.', '..'))) {
                        continue;
                    }
                    $files[] = validate_image('uploads/package_' . $id . '/' . $img);
                }
            }
        }
    }
}
?>
<?php if (!$package_found): ?>
<section class="page-section">
    <div class="container text-center py-5">
        <h3 class="text-muted">Package not found</h3>
        <p class="mb-4">This tour may have been removed or the link is invalid.</p>
        <a href="./?page=packages" class="btn btn-primary">Back to Packages</a>
    </div>
</section>
<?php else: ?>
<section class="page-section">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div id="tourCarousel"  class="carousel slide" data-ride="carousel" data-interval="3000">
                    <div class="carousel-inner h-100">
                        <?php if (!empty($files)): ?>
                        <?php foreach ($files as $k => $img): ?>
                        <div class="carousel-item  h-100 <?php echo $k == 0 ? 'active' : '' ?>">
                            <img class="d-block w-100  h-100" src="<?php echo $img ?>" alt="">
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="carousel-item h-100 active">
                            <img class="d-block w-100 h-100" src="<?php echo validate_image('') ?>" alt="">
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if (count($files) > 1): ?>
                    <a class="carousel-control-prev" href="#tourCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#tourCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="w-100">
                    <hr class="border-warning">
                    <h5>Ratings (<?php echo $review_count ?>)</h5>
                    <div>
                        <div class="stars">
                                <input disabled class="star star-5" id="star-5" type="radio" name="star" <?php echo $rate == 5 ? "checked" : '' ?>/> <label class="star star-5" for="star-5"></label>
                                <input disabled class="star star-4" id="star-4" type="radio" name="star" <?php echo $rate == 4 ? "checked" : '' ?>/> <label class="star star-4" for="star-4"></label>
                                <input disabled class="star star-3" id="star-3" type="radio" name="star" <?php echo $rate == 3 ? "checked" : '' ?>/> <label class="star star-3" for="star-3"></label>
                                <input disabled class="star star-2" id="star-2" type="radio" name="star" <?php echo $rate == 2 ? "checked" : '' ?>/> <label class="star star-2" for="star-2"></label>
                                <input disabled class="star star-1" id="star-1" type="radio" name="star" <?php echo $rate == 1 ? "checked" : '' ?>/> <label class="star star-1" for="star-1"></label>
                        </div>
                    </div>
                    <hr>
                    <div class="w-100 d-flex justify-content-between">
                        <span class="rounded-0 btn-flat btn-sm btn-primary d-flex align-items-center  justify-content-between"><i class="fa fa-tag"></i>tickets start at <span class="ml-1"><?php echo number_format($cost) ?></span> FCFA/day</span>
                        <button class="btn btn-flat btn-warning" type="button" id="book">Book Now</button>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <h3><?php echo $title ?></h3>
                <hr class="border-warning">
                <small class='text-muted'>Location: <?php echo $tour_location ?></small>
                <h4>Details</h4>
                <div><?php echo stripslashes(html_entity_decode($description)) ?></div>
                <hr>
                <h5>Reviews (<?php echo count($feed) ?>)</h5>
                <?php if(isset($_settings) && $_settings->userdata('id') > 0 && !$user_reviewed): ?>
                <form id="package-review" class="w-100 mb-3">
                    <div class="form-group">
                        <label class="control-label">Your rating</label>
                        <div class="stars">
                            <input value="5" class="star star-5" id="review-star-5" type="radio" name="rate" checked /> <label class="star star-5" for="review-star-5"></label>
                            <input value="4" class="star star-4" id="review-star-4" type="radio" name="rate" /> <label class="star star-4" for="review-star-4"></label>
                            <input value="3" class="star star-3" id="review-star-3" type="radio" name="rate" /> <label class="star star-3" for="review-star-3"></label>
                            <input value="2" class="star star-2" id="review-star-2" type="radio" name="rate" /> <label class="star star-2" for="review-star-2"></label>
                            <input value="1" class="star star-1" id="review-star-1" type="radio" name="rate" /> <label class="star star-1" for="review-star-1"></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <textarea name="review" id="review-text" rows="4" class="form-control" placeholder="Write your review..."></textarea>
                        <input type="hidden" name="package_id" value="<?php echo $id ?>">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </div>
                </form>
                <?php elseif(isset($_settings) && $_settings->userdata('id') > 0): ?>
                    <div class="alert alert-success">You already reviewed this package.</div>
                <?php else: ?>
                    <div class="alert alert-info">Please login to submit a review.</div>
                <?php endif; ?>
                <hr class="border-primary">
                <?php foreach ($feed as $r): ?>
                <div class="w-100 d-flex justify-content-between  align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="<?php echo validate_image('assets/img/user.jpg') ?>" class="border mr-3 review-user-avatar" alt="">
                        <span><?php echo $r['name'] ?></span>
                    </div>
                    <span class='text-muted'><?php echo date("Y-m-d H:i A", strtotime($r['date_created'])) ?></span>
                </div>
                <div class="w-100 review-feedback">
                    <?php echo $r['review'] ?>
                </div>
                <hr class='border-light'>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<script>
    $(function(){
        $('#book').click(function(){
            if("<?php echo $_settings->userdata('id') ?>" > 0)
                uni_modal("Book Info","book_form.php?package_id=<?php echo $id ?>");
            else
                uni_modal("","login.php","large");
        })
        $('#package-review').submit(function(e){
            e.preventDefault();
            start_loader();
            $.ajax({
                url:_base_url_+"classes/Master.php?f=rate_review",
                method:"POST",
                data:$(this).serialize(),
                dataType:"json",
                error:err=>{
                    console.log(err)
                    alert_toast("An error occured","error")
                    end_loader()
                },
                success:function(resp){
                    if(typeof resp == 'object' && resp.status == 'success'){
                        alert_toast("Review submitted successfully.", 'success')
                        setTimeout(function(){ location.reload() }, 1200)
                    }else{
                        alert_toast(resp.error || "An error occured","error")
                        end_loader()
                    }
                }
            })
        })
    })
</script>
<?php endif; ?>
