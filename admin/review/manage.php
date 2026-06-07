<?php
require_once('../../config.php');
if(!isset($_GET['id'])){
    echo '<div class="alert alert-danger">Review ID is required.</div>';
    return;
}
$id = intval($_GET['id']);
$qry = $conn->query("SELECT r.*, concat(u.firstname,' ',u.lastname) as name, p.title FROM `rate_review` r inner join users u on u.id=r.user_id inner join `packages` p on p.id=r.package_id WHERE r.id='{$id}' LIMIT 1");
if(!$qry || $qry->num_rows <= 0){
    echo '<div class="alert alert-danger">Review not found.</div>';
    return;
}
$row = $qry->fetch_assoc();
$row['review'] = stripslashes(html_entity_decode($row['review']));
?>
<div class="container-fluid">
    <form action="" id="manage-review">
        <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
        <div class="form-group">
            <label class="control-label">User</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="control-label">Package</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['title']) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="control-label">Rate</label>
            <div class="stars">
                <?php for($i=5;$i>=1;$i--): ?>
                <input value="<?php echo $i ?>" class="star star-<?php echo $i ?>" id="star-<?php echo $i ?>" type="radio" name="rate" <?php echo $row['rate'] == $i ? 'checked' : '' ?> />
                <label class="star star-<?php echo $i ?>" for="star-<?php echo $i ?>"></label>
                <?php endfor; ?>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label">Feedback</label>
            <textarea name="review" id="review" cols="30" rows="8" class="form-control"><?php echo htmlspecialchars($row['review']) ?></textarea>
        </div>
    </form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-primary" id="save_review" onclick="$('#uni_modal form').submit()">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>
<script>
$(function(){
    $('#manage-review').submit(function(e){
        e.preventDefault();
        start_loader();
        $.ajax({
            url:_base_url_+'classes/Master.php?f=update_review',
            method:'POST',
            data:$(this).serialize(),
            dataType:'json',
            error:err=>{
                console.log(err);
                alert_toast('An error occured.','error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp == 'object' && resp.status == 'success'){
                    alert_toast('Review updated successfully.','success');
                    setTimeout(function(){ location.reload() }, 1200);
                } else {
                    alert_toast(resp.error || 'An error occured.','error');
                    end_loader();
                }
            }
        });
    });
});
</script>
