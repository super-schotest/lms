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

                          <?php $file = new SplFileInfo('assets/uploads/institute_notifications/' . $details['image']);
$ext  = $file->getExtension(); if($ext=="pdf"){?>
  <a href="<?php echo  SCHOTEST . ('assets/uploads/institute_notifications/' . $details['image']) ?>" target="_blank" download>
<img style="height:10rem" src="<?php  echo SCHOTEST . 'assets/pdf-download.png'; ?>" class="img-fluid" alt="<?php echo $details['title']; ?>" /> </a>
<?php }
else {?>
  <img style="height:30rem" src="<?php echo !empty($details['image']) ? SCHOTEST . ('assets/uploads/institute_notifications/' . $details['image']) : base_url(NO_IMAGE_PATH); ?>" class="img-fluid" alt="<?php echo $details['title']; ?>" />
<?php }
 ?>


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
        <!-- ShareThis BEGIN -->
        <div class="sharethis-inline-reaction-buttons"></div><!-- ShareThis END -->
    </div>
</main>
