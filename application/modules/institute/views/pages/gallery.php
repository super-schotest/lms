<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main id="gallery-page">
    <div class="container">
        <?php
        if (!empty($gallery_data)) {

            foreach ($gallery_data as $rows) { ?>
                <div class="moment-item row align-items-baseline">
                    <div class="col-sm-12 col-md-6">
                        <div class="image ">

                            <img src="<?php echo SCHOTEST . ('assets/uploads/institutes/gallery/') . $rows['img'] ?>" alt="moment image" class="img-fluid" />
                        </div>
                    </div>

                    <div class="col-sm-12 col-md-6">
                        <div class="moment-details">
                            <h2 class="title"><?php echo ucwords($rows['title']); ?></h2>


                            <div class="description">
                                <?php echo word_limiter($rows['caption'], 1000); ?>
                            </div>

                            <a class="btn btn-round-secondary" style="font-size: 10px;"  href="<?php echo base_url(); ?>gallery-detail/<?php echo $rows['institute_id']; ?>/<?php echo $rows['id']; ?>" role="button" >
                                View More
                            </a>

                            <!-- <a class="btn btn-round-secondary" style="font-size: 10px;" data-toggle="collapse" href="#caption_<?php echo $rows['id']; ?>" role="button" aria-expanded="false" aria-controls="caption_<?php echo $rows['id']; ?>">
                                View More
                            </a> -->

                            <!-- <div class="collapse mt-2" id="caption_<?php echo $rows['id']; ?>">
                                <?php echo $rows['caption'];  ?>
                            </div> -->


                        </div>
                    </div>
                </div>
            <?php
            }
        } else {
            ?>
            <h2 class="text-center mt-5 pt-4 mb-1">Image gallery not available.</h2>
        <?php } ?>



</main>
