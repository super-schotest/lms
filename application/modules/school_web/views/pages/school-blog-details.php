<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main>
    <div class="container">
        <section id="notification-details-page">
            <div class="row align-items-center">
                <div class="col-sm-12">
                    <div class="notification-details">
                        <div class="notification-image">
                            <img src="<?php echo !empty($details['image']) ? SCHOTEST . ('assets/uploads/school_blogs/' . $details['image']) : base_url(NO_IMAGE_PATH); ?>" class="img-fluid" alt="<?php echo $details['title']; ?>" />
                        </div>
                        <div class="notification-content">
                            <h3 class="title">
                                <?php echo $details['title']; ?>
                            </h3>
                            <div class="notification-date">
                                <span class="fas fa-calendar-alt text-danger"></span>
                                &nbsp; <?php echo dateFormat('basicTime', $details['date'] . $details['time']); ?>
                            </div>
                            <div class="notification-description">
                                <?php echo stripslashes($details['des']); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<!-- <pre>
<?php
//print_r($school_data);
//print_r($socialData);
?>
</pre> -->