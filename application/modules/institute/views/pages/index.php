<?php $CI = &get_instance(); ?>
<?php echo $this->session->flashdata('msg'); ?>
<!-- carousel  -->
<style>
    .top_icons a {
        margin: auto;
        font-size: 1.5rem;
    }
</style>
<section style="padding: 0; border-bottom:none">
    <div id="demo" class="carousel slide" data-ride="carousel">
        <!-- <ul class="carousel-indicators ">
            <li data-target="#demo" data-slide-to="0" class="active "></li>
            <li data-target="#demo" data-slide-to="1"></li>
            <li data-target="#demo" data-slide-to="2"></li>
        </ul> -->
        <div class="carousel-inner">

          <div class="carousel-item active ">
              <div class="div-image" style="height:350px;width:100%;background-image: url('<?php echo ($institute['image'] != 0) ? SCHOTEST . INSTITUTE_PATH . $institute['image'] : base_url() . NO_INSTITUTE_PATH; ?>');" alt="<?php echo $institute['institute_name']; ?>"></div>

              <div class="carousel-caption">
                  <h1 class="text-left school-title pl-5"> <?php echo ucwords($institute['institute_name']); ?></h1>
                  <br>
                  <p class="text-left school-title-2 pl-5"><?php echo ucwords($institute['district']) ?>
                      (<?php echo ucwords($institute['state']); ?>)</p>
                  <hr class="text-left  carousel-hr  bg-warning">
              </div>
          </div>
            <?php

            //print_r($slidder_data);  die();

            if(!empty($slidder_data)){

            foreach ($slidder_data as $slidder_row) :


        ?>

        <div class="carousel-item ">
            <div class="div-image" style="height:350px;width:100%;background-image: url('<?php echo ($slidder_row['img'] != 0) ? SCHOTEST . INSTITUTE_PATH . 'gallery/'.$slidder_row['img'] : base_url() . NO_INSTITUTE_PATH; ?>');" alt="<?php echo $slidder_row['title']; ?>"></div>

            <div class="carousel-caption">
                <h1 class="text-left school-title pl-5"> <?php echo ucwords($slidder_row['title']); ?></h1>
                <br>
                <p class="text-left school-title-2 pl-5"><?php echo ucwords($slidder_row['caption']) ?>
                  </p>
                <hr class="text-left  carousel-hr  bg-warning">
            </div>
        </div>


            <?php

            endforeach;
          }


            ?>
        </div>
    </div>
    </div>
</section>
<section class="container" style="padding: 0; border: none;">
    <div class="row" style="margin-top: 20px;">
        <div class="col-lg-6 col-md-12 col-12" id="school">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-12">
                    <div class="schooltype-2">
                        <ul class="top_icons" style="display: flex;">

                            <a href="tel:<?php echo $institute['contact_no']; ?>" class="top_icons" title="Phone">
                                <!-- <i  class="fas fa-phone-alt"></i> -->
                                <i style="color: green;" class="fas fa-phone fa-flip-horizontal"></i>
                            </a>
                            <a href="mailto:<?php echo $institute['email']; ?>" class="top_icons" title="E-Mail">
                                <i style="color:#002147" class="fas fa-envelope-open-text" aria-hidden="true"></i>
                            </a>
                            <a target="_blank" href="https://www.google.com/maps/search/?api=1&query=<?php echo $institute['lat'] . "," . $institute['lng']; ?>" class="top_icons" title="Get Directions">
                                <i style="color: green;" class="fas fa-location-arrow" aria-hidden="true"></i>
                            </a>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-sm-12 col-xs-12">
            <div class="d-flex px-3 my-3" id="useful_links">


                <!-- <a href="<?php echo $institute['school_url_link']; ?>" class="btn custom_btn btn-primary m-auto">Admission</a> -->
                <a href="<?php echo base_url('student-registration'); ?>" class="btn custom_btn btn-primary m-auto">Enquiry Now</a>

                <a download="download" href="<?php echo PROSPECTUS_PATH . $institute['prospectus']; ?>" class="btn custom_btn btn-primary m-auto">Prospectus</a>


            </div>
        </div>
    </div>
    </div>
</section>

<!-- <br>
<div class="d-flex mb-5">
    <a target="_blank" href="<?php //echo $institute['school_url_link'];
                                ?>"
        class="btn custom_btn btn-primary m-auto">Admission</a>
    <a href="<?php //echo base_url() . "schools";
                ?>" class="btn custom_btn btn-primary m-auto">Prospectus</a>
</div>
<br> -->

<!-- new data add... -->
<section id="content">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-lg-5 col-md-6" id="notifications">
                <div class="events-container">
                    <h3 class="main-heading-style">Notifications</h3>
                    <div class="events" style="height:100%">
                        <?php
                        if (!empty($notifications)) {
                            foreach ($notifications as $k => $v) { ?>
                                <a href="<?php echo base_url("notification-details/$v[id]"); ?>" class="event">
                                    <div class="event-image">
                                        <img src="<?php $file = new SplFileInfo('assets/uploads/institute_notifications/' . $v['image']);
$ext  = $file->getExtension(); if($ext=="pdf"){ echo SCHOTEST . 'assets/adobepdf.png';}else {
   echo ($v['image'] != 0) ? SCHOTEST . 'assets/uploads/institute_notifications/' . $v['image'] : NO_IMAGE_PATH;
                                                    }?>" alt="<?php echo $v['title']; ?>">
                                    </div>
                                    <div class="event-details flex-column">
                                        <h6><?php echo ucwords($v['title']); ?></h6>
                                        <div class="date-details">
                                            <i class="far fa-calendar-check"></i>
                                            <span><?php echo date("M d, Y H:i a", strtotime($v['time'])); ?></span>
                                        </div>

                                        <div>
                                            <?php echo substr(strip_tags($v['des']), 0, 100); ?>
                                        </div>
                                    </div>
                                </a>
                            <?php }
                        } else { ?>
                            <a href="#" class="event">
                                <div class="event-image">
                                    <img src="<?php echo SCHOTEST . ('assets/images/website/logo-circle.png') ?>">
                                </div>
                                <div class="event-details flex-column">
                                    <h6 style="margin-top: 2.5rem;">Institute has no new notification</h6>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo base_url() . 'notifications'; ?>" class="btn more-button m-2">
                            MORE
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 offset-lg-1" id="events">
                <div class="upcoming-events-container">
                    <h3 class="main-heading-style">Events</h3>
                    <div class="upcoming-events" style="height:100%">
                        <?php
                        if (!empty($events)) {
                            foreach ($events as $k => $v) { ?>
                                <div class="event">
                                    <div class="image-details">
                                        <div class="event-image">
                                            <img src="<?php echo ($v['image'] != 0)
                                                            ? SCHOTEST . ('assets/uploads/institute_events/') . $v['image'] : NO_IMAGE_PATH;
                                                        ?>" alt="<?php echo $v['title']; ?>" />
                                        </div>
                                        <div class="time-details">
                                            <div class="date-details">
                                                <span class="date"><?php echo date('d', strtotime($v['event_time'])); ?></span>
                                                <span class="month"><?php echo date('M', strtotime($v['event_time'])); ?></span>
                                            </div>
                                            <span class="time">
                                                <?php echo date('h:i:A', strtotime($v['event_time'])) . ' - ' . date('h:i:A', strtotime($v['end_time'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="event-details">
                                        <h6>
                                            <a style="text-decoration: none;color: black" href="<?php echo base_url('event-info/' . $v['id']) ?>"><?php echo ucwords($v['title']); ?></a>
                                        </h6>
                                        <p class="details">
                                            <?php echo substr(strip_tags($v['des']), 0, 100); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php }
                        } else { ?>

                            <div class="event">
                                <div class="image-details" style="flex-basis: 25%;">
                                    <div class="event-image">
                                        <img src="<?php echo SCHOTEST . ('assets/images/website/logo-circle.png'); ?>" />
                                    </div>
                                </div>
                                <div class="event-details">
                                    <h6 style="margin-top: 2rem;">
                                        <a style="text-decoration: none;color: black" href="#">Institute has no new event</a>
                                    </h6>
                                    <p class="details">
                                        <?php echo substr(strip_tags($v['des']), 0, 100); ?>
                                    </p>
                                </div>
                            </div>

                        <?php } ?>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo base_url() . 'events'; ?>" class="btn more-button m-2">
                            MORE
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- new data add ..... -->

<section id="founders-pen">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <?php if ($principle) : ?>
                    <div class="row">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-12 col-xs-12">
                            <h5 class="main-heading-style">
                                Founder's Message
                            </h5>
                        </div>
                        <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4">
                            <div class="card founder-image">
                                <img src="<?php echo ($principle['image']) ? SCHOTEST . ('assets/uploads/institutes/' . $principle['image']) : SCHOTEST . NO_IMAGE_PATH; ?>" alt="principle profile image">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-8 col-lg-8 pl-6">
                            <div class="desc">
                                <div class="details">
                                    <p class="description text-justify">
                                        "<?php echo $principle['msg']; ?>”.</p>
                                </div>
                                <p class="author mt-3 p-1">
                                    - <?php echo $principle['first_name'] . ' ' . $principle['last_name']; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                <?php else : ?>
                    <div class="row">
                        <div class="col-sm-12 col-md-4 col-lg-4">
                            <div class="card founder-image">
                                <img src="<?php echo SCHOTEST . NO_IMAGE_PATH; ?>" alt="principle profile image">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-8 col-lg-8 pl-6">
                            <div class="desc">
                                <h5 class="main-heading-style">
                                    Founder's Message
                                </h5>
                                <div class="details">
                                    <p class="description">
                                        "No message from institute's Founder”.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <center>
                    <?php $socialData = $CI->Institute_info->getSocialLinks(INSTITUTE_ID); ?>
                    <h1 class="text-center social-links">Social Links</h1>
                    <div class="social-buttons row">

                        <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['facebook']) ? $socialData['facebook'] : '#'; ?>" target="blank">

                                <div class="social-icon facebook">
                                    <i class="fa fa-facebook" aria-hidden="true"></i>

                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['pinterest']) ? $socialData['pinterest'] : '#'; ?>" target="blank">
                                <div class="social-icon linkedin">
                                    <i class="fa fa-telegram" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>
                        <!-- <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['pinterest']) ? $socialData['pinterest'] : '#'; ?>" target="blank">
                                <div class="social-icon pinterest">
                                    <i class="fa fa-pinterest-p" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div> -->
                        <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['linkedin']) ? $socialData['linkedin'] : '#'; ?>" target="blank">
                                <div class="social-icon linkedin">
                                    <i class="fa fa-linkedin" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['instagram']) ? $socialData['instagram'] : '#'; ?>" target="blank">
                                <div class="social-icon github">
                                    <i class="fa fa-instagram" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['youtube']) ? $socialData['youtube'] : '#'; ?>" target="blank">
                                <div class="social-icon youtube">
                                    <i class="fa fa-youtube" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4 col-4 col-sm-4 col-lg-4">
                            <a href="<?php echo ($socialData['twitter']) ? $socialData['twitter'] : '#'; ?>" target="blank">
                                <div class="social-icon twitter">
                                    <i class="fa fa-twitter" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>

                        <div>

                        </div>
                        <span class="my-share-btn" style="background-color: #002147;color:white" title="Share" data-toggle="modal" data-target="#share"> <span class="mr-2">SHARE</span><i class="fas fa-share-alt "></i></span>
                    </div>
                    <!-- The Modal -->
                    <div class="modal fade" id="share">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border:none;">


                                <!-- Modal body -->
                                <div class="modal-body mybody">
                                    <div>
                                        <span class="h1 text-center">Share on</span>
                                        <hr class="share-on-hr">
                                    </div>
                                    <div class="social-buttons">

                                        <!-- facebook  Button -->
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo base_url(uri_string()); ?>" target="blank" class="social-margin">

                                            <div class="social-icon facebook">
                                                <i class="fa fa-facebook" aria-hidden="true"></i>

                                            </div>
                                        </a>

                                        <!-- pinterest Button -->
                                        <a href="https://in.pinterest.com/pin/create/button/?description=SchoTest&url=<?php echo base_url(uri_string()); ?>" target="blank" class="social-margin">
                                            <div class="social-icon pinterest">
                                                <i class="fa fa-pinterest-p" aria-hidden="true"></i>
                                            </div>
                                        </a>

                                        <!-- LinkedIn Button -->
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo base_url(uri_string()); ?>" class="social-margin" target="blank">
                                            <div class="social-icon linkedin">
                                                <i class="fa fa-linkedin" aria-hidden="true"></i>
                                            </div>
                                        </a>

                                        <!-- instagram Button -->
                                        <a href="https://t.me/share/url?url=https%3A%2F%2Fschotest.com%2Finstitute-info%2F2136%23&amp;text=SchoTest%20%7C%20Scholarship&amp;to=" target="blank" class="social-margin">
                                            <div class="social-icon github">
                                                <i class="fa fa-instagram" aria-hidden="true"></i>
                                            </div>
                                        </a>

                                        <!-- Youtube Button -->
                                        <a href="#" target="blank" class="social-margin">
                                            <div class="social-icon youtube">
                                                <i class="fa fa-youtube" aria-hidden="true"></i>
                                            </div>
                                        </a>


                                        <!-- TwitterButton -->
                                        <a href="https://twitter.com/intent/tweet?text=SchoTest&url=<?php echo base_url(uri_string()); ?>" target="blank" class="social-margin">
                                            <div class="social-icon twitter">
                                                <i class="fa fa-twitter" aria-hidden="true"></i>
                                            </div>
                                        </a>
                                        <!-- mor -->
                                        <br>
                                        <div class="row">
                                            <div class="col">
                                                <a type="button" style="background-color: #002147;color:white" class="btn mt-3" data-dismiss="modal" href="">close</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </center>
            </div>
        </div>
    </div>
</section>

<section class="container">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-12" id="schoolfeatures">
            <h1 class="text-capitalize text-center pb-4">Our specialities</h1>
            <div class="school_features_box" style="min-height: 20rem;" id="school_features_box">
                <div id="child_school_features_box">
                    <div class="row">
                        <?php $features = $CI->Institute_info->getAllMainFeatures(INSTITUTE_ID);
                        $i = 1;
                        $k = 1;
                        if ($features) :
                            foreach ($features as $feature) :
                                $featureDetail = $CI->Institute_info->getFeatureDetail($feature['feature_id']); ?>
                                <!-- card  -->
                                <div class="col-lg-4 col-md-6 col-sm-6 col-12 feature_box">
                                    <div class="card featured-icon-card signpost mycard-2">
                                        <div class="featured-icon-container">
                                            <img src="<?php echo SCHOTEST . FEATURE_PATH . $featureDetail['image']; ?>" alt="<?php echo $featureDetail['image']; ?>">
                                        </div>
                                        <div class="featured-icon-textbox text-center">
                                            <h3 class="basic-parameters-title">
                                                <?php echo ucwords($featureDetail['feature_name']); ?></h3>
                                            <p class="myp">Rating By SchoTest</p>
                                            <div class="star-rating">
                                                <?php if ($feature['rating'] > 0) {
                                                    for ($r = 1; $r <= intval($feature['rating']); $r++) { ?>
                                                        <i class="fas fa-star active"></i>
                                                    <?php }
                                                    $no = intval(round(5 - $feature['rating']));
                                                    for ($s = 1; $s <= intval($no); $s++) { ?>
                                                        <i class="far fa-star"></i>
                                                <?php }
                                                }
                                                ?>
                                                <span>
                                                    <?php echo (intval($feature['rating']) > 0) ? intval($feature['rating']) . "/5" : "Not rated"; ?></span>
                                            </div>
                                            <?php $students_rating = $CI->Institute_info->getStudentsFeatureRating(INSTITUTE_ID, $feature['id']); ?>
                                            <div class="star-rating-container">
                                                <div class="text">Rating By Students</div>
                                                <div class="star-rating">
                                                    <?php if ($students_rating['rating'] > 0) {
                                                        for ($r = 1; $r <= intval($students_rating['rating']); $r++) { ?>
                                                            <i class="fas fa-star custom-color-secondary"></i>
                                                        <?php }
                                                        $no = intval(round(5 - $students_rating['rating']));
                                                        for ($s = 1; $s <= intval($no); $s++) { ?>
                                                            <i class="far fa-star"></i>
                                                    <?php }
                                                    } else {
                                                        echo 'Not Rated';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <a class="btn" style="background-color: #002147;color:white" data-toggle="modal" data-target="#c1-<?php echo $i; ?>">More Info.</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- The Modal -->
                                <div class="modal fade" id="c1-<?php echo $i; ?>">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content" style="background-color:#eeeeee!important ;border: none;">
                                            <div class="modal-header" style="background-color: white;">
                                                <h5 class="modal-title pl-4" id="featureNameH">
                                                    <?php echo $featureDetail['feature_name']; ?></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <!-- Modal body -->
                                            <div class=" modal-body mymodal-body" style="border: none !important;">
                                                <div class=" extra-info-container-test">
                                                    <div class="container-fluid ">
                                                        <div class="row  ml-5">
                                                            <div class="col-sm-12 col-md-4">
                                                                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                                                    <div class="carousel-inner" id="imageslider">
                                                                        <?php $feature_images = $CI->Institute_info->getSchoolFeatureImages($feature['id']);
                                                                        if ($feature_images) :
                                                                            $status = 'active';
                                                                            $j = 1;
                                                                            foreach ($feature_images as $image) :
                                                                                if ($j != 1)
                                                                                    $status = '';
                                                                        ?>
                                                                                <div class="carousel-item <?php echo $status; ?>"><img class="d-block w-100" src="<?php echo SCHOTEST . INSTITUTE_FEATURE_PATH . $image['image'] ?>">
                                                                                </div>
                                                                            <?php
                                                                                $j++;
                                                                            endforeach;
                                                                        else : ?>
                                                                            <div class="carousel-item active"><img height="100px" class="d-block w-100" src="<?php echo SCHOTEST . FEATURE_PATH . $featureDetail['image'] ?>">
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                                <br>
                                                                <div class="extra-info-content">
                                                                    <b style="font-size: 18px" class="main-heading-style">Description</b>
                                                                    <div class="modal_feature_detail">
                                                                        <p id="featureDescription">
                                                                            <?php echo $feature['description'] ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-5 offset-md-1">
                                                                <div class="extra-info-details">

                                                                    <div class="rating-details-container">
                                                                        <div style="font-size: 22px" id="featureName" class="main-heading-style">
                                                                            <?php echo $featureDetail['feature_name']; ?> </div>

                                                                        <div>
                                                                            <div class="rating-details">
                                                                                <div class="title">Rating By SchoTest:</div>
                                                                                <div id="bdeRating" class="star-rating">
                                                                                    <?php if ($feature['rating'] > 0) {
                                                                                        for ($r = 1; $r <= intval($feature['rating']); $r++) { ?>
                                                                                            <i class="fas fa-star custom-color-secondary"></i>
                                                                                        <?php }
                                                                                        $no = intval(round(5 - $feature['rating']));
                                                                                        for ($s = 1; $s <= intval($no); $s++) { ?>
                                                                                            <i class="far fa-star"></i>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="rating-details mt-3">
                                                                            <div class="title">Rating By Students:</div>
                                                                            <div class="star-rating">
                                                                                <?php if ($students_rating['rating'] > 0) {
                                                                                    for ($r = 1; $r <= intval($students_rating['rating']); $r++) { ?>
                                                                                        <i class="fas fa-star custom-color-secondary"></i>
                                                                                    <?php }
                                                                                    $no = intval(round(5 - $students_rating['rating']));
                                                                                    for ($s = 1; $s <= intval($no); $s++) { ?>
                                                                                        <i class="far fa-star"></i>
                                                                                <?php }
                                                                                } else {
                                                                                    echo 'Not Rated';
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                        </div>
                                                                        <?php if ($this->session->userdata('level') == 3 || $this->session->userdata('level') == 5) : ?>
                                                                            <?php $feature_rating =  $CI->Institute_info->getUserFeatureRating($feature['id']); ?>
                                                                            <div class="row">
                                                                                <?php echo form_open(); ?>
                                                                                <input type="hidden" name="feature_id" value="<?php echo $feature['id'] ?>">
                                                                                <input type="hidden" name="id" value="<?php echo INSTITUTE_ID; ?>">
                                                                                <div class="col-md-12 pt-3 pb-3">
                                                                                    <div class="rating-details mb-3">
                                                                                        <div class="rate">
                                                                                            <?php if ($feature_rating) : ?>
                                                                                                <div class="title">Your Rating:</div>
                                                                                                <div class="star-rating">
                                                                                                    <?php if ($feature_rating['rating'] > 0) {
                                                                                                        for ($r = 1; $r <= intval($feature_rating['rating']); $r++) { ?>
                                                                                                            <i class="fas fa-star custom-color-secondary"></i>
                                                                                                        <?php }
                                                                                                        $no = intval(round(5 - $feature_rating['rating']));
                                                                                                        for ($s = 1; $s <= intval($no); $s++) { ?>
                                                                                                            <i class="far fa-star"></i>
                                                                                                    <?php }
                                                                                                    }
                                                                                                    ?>
                                                                                                </div>

                                                                                            <?php else : ?>
                                                                                                <div class="title">Rate this Feature:
                                                                                                </div>
                                                                                                <select name="rating" class="custom-select form-rounded form-width-wide" id="role" required>
                                                                                                    <option selected value="">Give
                                                                                                        Rating </option>
                                                                                                    <option value="1">1 Star</option>
                                                                                                    <option value="2">2 Star</option>
                                                                                                    <option value="3">3 Star</option>
                                                                                                    <option value="4">4 Star</option>
                                                                                                    <option value="5">5 Star</option>
                                                                                                </select>
                                                                                            <?php endif; ?>
                                                                                        </div>
                                                                                    </div>
                                                                                    <?php if (!$feature_rating) : ?>
                                                                                        <div class="col-md-12">
                                                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                                                        </div>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                                <?php echo form_close(); ?>
                                                                                <!-- <div class="col-md-12">
                                                                                            <button onclick="rateFeature(<?php echo $feature['id'] ?>)" class="btn btn-primary">Submit</button>
                                                                                        </div> -->
                                                                            </div>
                                                                        <?php elseif ($this->session->userdata('level') == 1) : ?>
                                                                            <div class="pt-3 pb-3">
                                                                                <span style="color:red;">You can't rate.</span>
                                                                            </div>
                                                                        <?php else : ?>
                                                                            <div class="pt-3 pb-3">
                                                                                <span style="color:red;">Please login to
                                                                                    rate.</span>
                                                                            </div>
                                                                        <?php endif; ?>

                                                                    </div>
                                                                    <br>
                                                                    <div id="subFeaturesContent" class="extra-icon-container">
                                                                        <?php $sub_features = $CI->Institute_info->getSubFeatures($featureDetail['id']);
                                                                        if ($sub_features) :
                                                                            foreach ($sub_features as $sub) :
                                                                                $sub_detail =  $CI->Institute_info->getSubFeatureDetail(INSTITUTE_ID, $sub['id']);
                                                                                if ($sub_detail) : ?>
                                                                                    <a href="#" data-toggle="modal" data-target="#subModal-<?php echo $k; ?>" style="text-decoration: none;">
                                                                                        <div class="extra-icon-content">
                                                                                            <div class="image-icon">
                                                                                                <img src="https://schotest.com/assets/uploads/features/sports_complex.svg" style="width: 65px" alt="Sports Complex">
                                                                                            </div>
                                                                                            <div class="image-icon" style="margin-left:25px">
                                                                                                <img src="https://schotest.com/assets/images/website/right.png" style="width: 20px" alt="Sports Complex">
                                                                                            </div>
                                                                                            <div class="icon-details" style="margin-left: 0;">
                                                                                                <span><?php echo $sub['sub_feature_name'] ?></span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                            <?php endif;
                                                                                $k++;
                                                                            endforeach;
                                                                        else : ?>
                                                                            <h3>No Sub-Features</h3>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="text-center m-5">
                                                        <a type="button" style="background-color: #002147;color:white" class="btn" data-dismiss="modal" href="">close</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- card end -->
                            <?php $i++;
                            endforeach;
                        else : ?>
                            <div class="col-12 col-md-12 text-center">
                                <h5 class="p-5">This Institute has no features</h5>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12" id="basic_parameters">
            <h2 class="text-capitalize text-center pb-4">Latest Blogs </h1>
                <!--<div class="card mycard" style="border: none;">
                <div class="basic-parameters-img text-center">
                    <img class="img-fluid basic-parameters-img" src="https://schotest.com/assets/images/website/nsi/class_room.png" alt="Chania" data-toggle="modal" data-target="#img1">
                </div>
            </div>
            <div class="card mycard mt-1" style="border: none;">
                <div class="basic-parameters-img text-center">
                    <img class="img-fluid basic-parameters-img" src="https://schotest.com/assets/images/website/nsi/str.png" alt="Chania" data-toggle="modal" data-target="#img2">
                </div>
            </div>
            <div class="card mycard mt-1" style="border: none;">
                <div class="basic-parameters-img text-center">
                    <img class="img-fluid basic-parameters-img" src="https://schotest.com/assets/images/website/nsi/pass_result.png" alt="Chania" data-toggle="modal" data-target="#img3">
                </div>
            </div>
            <div class="card mycard mt-1" style="border: none;">
                <div class="basic-parameters-img text-center">
                    <img class="img-fluid basic-parameters-img" src="https://schotest.com/assets/images/website/nsi/alumni.png" alt="Chania" data-toggle="modal" data-target="#img4">
                </div>
            </div>
            <div class="card mycard mt-1" style="border: none;">
                <div class="basic-parameters-img text-center">
                    <img class="img-fluid basic-parameters-img" src="https://schotest.com/assets/images/website/nsi/faculty.png" alt="Chania" data-toggle="modal" data-target="#img5">
                </div>
            </div> -->

                <div class="testimonials-container">
                    <div class="row">
                        <?php if ($blogs) : ?>
                            <?php foreach ($blogs as $blog) : ?>
                                <div class="col-sm-12 col-md-12" onclick="javascript:document.location.href = '<?php echo base_url('social-blog/' . $blog['id']); ?>'">

                                    <a href="#" class="d-flex main-evnt-box">
                                        <div class="event-image-box">
                                            <div style="background-image: url('<?php echo SCHOTEST . ('assets/uploads/institute_blogs/' . $blog['image']); ?>');background-size: cover;background-repeat: no-repeat;background-position: center;height:8rem">

                                            </div>
                                        </div>

                                        <div class="event-datails">
                                            <h3 style="font-size: .9rem;"><?php echo $blog['title'] ?></h3>

                                            <div style="font-size: 15px;">
                                                <i class="far fa-calendar-check" style="color: #dc3545;"></i>
                                                <span style="font-size: .7rem;color: #454851"><?php echo $blog['time'] ?></span>
                                            </div>

                                            <p style="color: #454851;font-size: .8rem;">
                                                <?php echo substr($blog['short_des'], 0, 80) . '...'; ?>
                                            </p>
                                        </div>
                                    </a>
                                </div>
                                <!-- repeat this for loop -->
                            <?php endforeach; ?>
                            <div class="col-12">
                                <div class="d-flex justify-content-start">
                                    <a href="<?php echo base_url() . 'blogs/0' ?>" class="btn more-button">
                                        MORE
                                    </a>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class=" col-sm-12 col-md-6">

                                <a href="#" class="d-flex main-evnt-box" style="width: 30rem;">
                                    <div class="event-image-box">
                                        <div style="background-image: url('<?php echo SCHOTEST . ('assets/images/website/logo-circle.png'); ?>');background-size: cover;background-repeat: no-repeat;background-position: center;height:8rem">

                                        </div>
                                    </div>

                                    <div class="event-datails">
                                        <h3 style="font-size: .9rem;">Institute hasn't added any Contribution</h3>

                                        <p style="color: #454851;font-size: .8rem;">
                                            <?php echo substr($blog['des'], 0, 80) . '...'; ?>
                                        </p>
                                    </div>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
        </div>
    </div>
    <!-- The Modal end -->
    <!-- modal -->
    <!-- The Modal -->
    <div class="modal" id="img1">
        <div class="modal-dialog">
            <div class="modal-content" style="border:none;">
                <!-- Modal body -->
                <div class="modal-body mymodal-body text-justify">
                    <div class="modal-logo text-center">
                        <img class="rounded-circle" style="height: 4rem" src="https://schotest.com/assets/images/website/logo-for-modal.png" alt="logo modal">
                    </div>
                    <div class="row my-5">
                        <?php $classroom_images = $CI->Institute_info->getClassroomImages(INSTITUTE_ID);
                        foreach ($classroom_images as $img) : ?>
                            <div class="row m-3">
                                <div class="col-md-6 col-lg-6 col-sm-6 col-xl-6 col-6">
                                    <img width="100%" src="<?php echo SCHOTEST . ('assets/uploads/institutes/' . $institute['username'] . '/classRoom/' . $img['image']) ?>" alt="">
                                </div>
                                <div class="col-md-6 col-lg-6 col-sm-6 col-xl-6 col-6">
                                    <h3><?php echo $img['field']; ?></h3>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div>
                        <?php echo $CI->config->item('classroom'); ?>
                    </div>
                    <div class="text-center p-3">
                        <a type="button" style="background-color: #002147;color:white" class="btn" data-dismiss="modal" href="">close</a>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <div class="modal" id="img2">
        <div class="modal-dialog">
            <div class="modal-content" style="border:none;">
                <!-- Modal body -->
                <div class="modal-body mymodal-body text-justify">
                    <div class="modal-logo text-center">
                        <img class="rounded-circle" style="height: 4rem" src="https://schotest.com/assets/images/website/logo-for-modal.png" alt="logo modal">
                    </div>
                    <div class="mb-5 p-3" style="width: 100%;">
                        <canvas id="myChart1"></canvas>
                    </div>

                    <div>
                        <?php echo $CI->config->item('str'); ?>
                    </div>
                    <div class="text-center p-3">
                        <a type="button" style="background-color: #002147;color:white" class="btn" data-dismiss="modal" href="">close</a>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <div class="modal" id="img3">
        <div class="modal-dialog">
            <div class="modal-content" style="border:none;">
                <!-- Modal body -->
                <div class="modal-body mymodal-body text-justify">
                    <div class="modal-logo text-center">
                        <img class="rounded-circle" style="height: 4rem" src="https://schotest.com/assets/images/website/logo-for-modal.png" alt="logo modal">
                    </div>
                    <div class="mb-5 p-3" style="width: 100%;">
                        <canvas id="myChart2"></canvas>
                    </div>
                    <div>
                        <?php echo $CI->config->item('past_result'); ?>
                    </div>
                    <div class="text-center p-3">
                        <a type="button" style="background-color: #002147;color:white" class="btn" data-dismiss="modal" href="">close</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="img4">
        <div class="modal-dialog">
            <div class="modal-content" style="border:none;">
                <!-- Modal body -->
                <div class="modal-body mymodal-body text-justify">
                    <div class="modal-logo text-center">
                        <img class="rounded-circle" style="height: 4rem" src="https://schotest.com/assets/images/website/logo-for-modal.png" alt="logo modal">
                    </div>
                    <?php if ($alumnies['list']) : ?>
                        <div class="mb-5 p-3" style="width: 100%;">
                            <canvas id="myChart3"></canvas>
                        </div>
                        <div class="p-3">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Field</th>
                                        <th scope="col">Qualification</th>
                                        <th scope="col">Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 1;
                                    foreach ($alumnies['list'] as $alumni) : ?>
                                        <tr>
                                            <th scope="row"><?php echo $count; ?></th>
                                            <td><?php echo $alumni['name'] ?></td>
                                            <td><?php echo $alumni['field_name'] ?></td>
                                            <td><?php echo $alumni['qualification'] ?></td>
                                            <td><?php echo $alumni['batch_year'] ?></td>
                                        </tr>
                                    <?php $count++;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    <div>
                        <?php echo $CI->config->item('alumni'); ?>
                    </div>
                    <div class="text-center p-3">
                        <a type="button" style="background-color: #002147;color:white" class="btn" data-dismiss="modal" href="">close</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="img5">
        <div class="modal-dialog">
            <div class="modal-content" style="border:none;">
                <!-- Modal body -->
                <div class="modal-body mymodal-body text-justify">
                    <div class="modal-logo text-center">
                        <img class="rounded-circle" style="height: 4rem" src="https://schotest.com/assets/images/website/logo-for-modal.png" alt="logo modal">
                    </div>
                    <?php if ($faculty['list']) : ?>
                        <div class="p-3">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Designation</th>
                                        <th scope="col">Qualification</th>
                                        <th scope="col">Year</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 1;
                                    foreach ($faculty['list'] as $alumni) : ?>
                                        <tr>
                                            <th scope="row"><?php echo $count; ?></th>
                                            <td><?php echo ucfirst($alumni['name']); ?></td>
                                            <td><?php echo ucfirst($alumni['designation']); ?></td>
                                            <td><?php echo $alumni['qualification'] ?></td>
                                            <td><?php echo $alumni['pass_out_year'] ?></td>
                                        </tr>
                                    <?php $count++;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    <div>
                        <?php echo $CI->config->item('faculty'); ?>
                    </div>
                    <div class="text-center p-3">
                        <a type="button" style="background-color: #002147;color:white" class="btn" data-dismiss="modal" href="">close</a>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <!-- modal -->
</section>

<!--Sub  features modals -->
<?php $features = $CI->Institute_info->getAllMainFeatures(INSTITUTE_ID);
$i = 1;
$k = 1;
if ($features) :
    foreach ($features as $feature) :
        $featureDetail = $CI->Institute_info->getFeatureDetail($feature['feature_id']); ?>
        <!-- sub_modal -->
        <?php $sub_features = $CI->Institute_info->getSubFeatures($featureDetail['id']);
        if ($sub_features) :
            foreach ($sub_features as $sub) :
                $sub_detail =  $CI->Institute_info->getSubFeatureDetail(INSTITUTE_ID, $sub['id']);
                if ($sub_detail) : ?>
                    <div class="modal fade custom-modal default-width " id="subModal-<?php echo $k; ?>" tabindex="-1" role="dialog" aria-labelledby="infoModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                            <div class="modal-content" style="border-radius:none;background:white !important;">
                                <div class="modal-header" style="background-color: white;">
                                    <h5 class="modal-title pl-4" id="featureNameH"> <?php echo $sub['sub_feature_name']; ?></h5>
                                    <button type="button" class="close" onclick="javascript:$('#subModal-<?php echo $k; ?>').modal('hide');" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body shadow-lg mymodal-body ">
                                    <!-- ============================= -->
                                    <div class="extra-info-container-test">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-4">
                                                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                                        <ol class="carousel-indicators">
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active">
                                                            </li>
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                                                            <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                                                        </ol>
                                                        <div class="carousel-inner" id="imageslider">
                                                            <?php $feature_images = $CI->Institute_info->getSchoolFeatureImages($sub_detail['id']);
                                                            $status = 'active';
                                                            $j = 1;
                                                            foreach ($feature_images as $image) :
                                                                if ($j != 1)
                                                                    $status = '';
                                                            ?>
                                                                <div class="carousel-item <?php echo $status; ?>"><img class="d-block w-100" src="<?php echo SCHOTEST . INSTITUTE_FEATURE_PATH . $image['image'] ?>">
                                                                </div>
                                                            <?php
                                                                $j++;
                                                            endforeach ?>
                                                        </div>
                                                        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                            <span class="sr-only">Previous</span>
                                                        </a>
                                                        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                            <span class="sr-only">Next</span>
                                                        </a>
                                                    </div>
                                                    <div class="image-carousel col-md-6">

                                                    </div>
                                                    <br>
                                                    <div class="extra-info-content">
                                                        <b style="font-size: 18px" class="main-heading-style">Description</b>
                                                        <div class="modal_feature_detail">
                                                            <p id="featureDescription">
                                                                <?php echo $sub_detail['description'] ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-md-5 offset-md-1">
                                                    <div class="extra-info-details">

                                                        <div class="rating-details-container">
                                                            <div style="font-size: 22px" id="featureName" class="main-heading-style">
                                                                <?php echo $sub['sub_feature_name']; ?> </div>

                                                            <div>
                                                                <div class="rating-details">
                                                                    <div class="title">Rating By SchoTest:</div>
                                                                    <div id="bdeRating" class="star-rating">
                                                                        <?php if ($sub_detail['rating'] > 0) {
                                                                            for ($r = 1; $r <= intval($sub_detail['rating']); $r++) { ?>
                                                                                <i class="fas fa-star custom-color-secondary"></i>
                                                                            <?php }
                                                                            $no = intval(round(5 - $sub_detail['rating']));
                                                                            for ($s = 1; $s <= intval($no); $s++) { ?>
                                                                                <i class="far fa-star"></i>
                                                                        <?php }
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="rating-details">
                                                                <div class="title">Rating By Students:</div>
                                                                <div id="studentRating" class="star-rating">
                                                                    <b>Not Rated</b>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center m-5">
                                        <a type="button" style="background-color: #002147;color:white" class="btn btn-danger mb-5" onclick="javascript:$('#subModal-<?php echo $k; ?>').modal('hide');" aria-label="Close">close</a>
                                    </div>
                                    <!-- ================================= -->
                                </div>
                            </div>
                        </div>
                    </div>
        <?php endif;
                $k++;
            endforeach;
        endif; ?>

        <!-- sub_modal_end -->
<?php $i++;
    endforeach;

endif; ?>

<!-- CONTRIBUTION TOWARDS SOCIETY -->

<style type="text/css">
    .main-evnt-box {
        text-decoration: none !important;
        padding: 7px;

        border: 0.7px solid #e1e1e1;
        border-radius: 6px;

    }

    .main-evnt-box a:hover {
        text-decoration: none !important;
        color: none !important;

    }

    .event-image-box {
        width: 40%;
        margin: 1%;
        height: auto;
    }

    .event-image-box div {
        width: 100%;
        height: 100%;
        background-size: 100% 100%;
    }

    .event-datails {
        width: 58%;
        margin: 1%;
        height: auto;
    }

    .event-datails {
        font-size: 0.8rem;
        color: #222;
    }

    .more-button {
        margin-top: 1rem;
        color: #001a39;
        /* border-radius: 20px; */
        font-weight: bold;
        font-size: .8rem;
        padding: .2rem .4rem;
        background-color: #fdc800;
    }
</style>
<!-- <section id="testimonials" class="mt-5 mb-3 boreder border-bottom-white testionials-bottom-border-none">
    <div class="container">
        <div class="row" id="blogs">
            <div class="col-sm-12 col-md-3 col-lg-3 d-lg-flex align-items-lg-center">
                <h3 class="underline-heading-style">CONTRIBUTION TOWARDS SOCIETY</h3>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-9">
                <div class="testimonials-container">
                    <div class="row">
                        <?php if ($blogs) : ?>
                            <?php foreach ($blogs as $blog) : ?>
                                <div class="col-sm-12 col-md-6" onclick="javascript:document.location.href = '<?php echo base_url('social-blog/' . $blog['id']); ?>'">

                                    <a href="#" class="d-flex main-evnt-box">
                                        <div class="event-image-box">
                                            <div style="background-image: url('<?php echo SCHOTEST . ('assets/uploads/institute_blogs/' . $blog['image']); ?>');background-size: cover;background-repeat: no-repeat;background-position: center;height:8rem">

                                            </div>
                                        </div>

                                        <div class="event-datails">
                                            <h3 style="font-size: .9rem;"><?php echo $blog['title'] ?></h3>

                                            <div style="font-size: 15px;">
                                                <i class="far fa-calendar-check" style="color: #dc3545;"></i>
                                                <span style="font-size: .7rem;color: #454851"><?php echo $blog['time'] ?></span>
                                            </div>

                                            <p style="color: #454851;font-size: .8rem;">
                                                <?php echo substr($blog['short_des'], 0, 80) . '...'; ?>
                                            </p>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                            <div class="col-12">
                                <div class="d-flex justify-content-start">
                                    <a href="<?php echo base_url() . 'blogs/0' ?>" class="btn more-button">
                                        MORE
                                    </a>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class=" col-sm-12 col-md-6">

                                <a href="#" class="d-flex main-evnt-box" style="width: 30rem;">
                                    <div class="event-image-box">
                                        <div style="background-image: url('<?php echo SCHOTEST . ('assets/images/website/logo-circle.png'); ?>');background-size: cover;background-repeat: no-repeat;background-position: center;height:8rem">

                                        </div>
                                    </div>

                                    <div class="event-datails">
                                        <h3 style="font-size: .9rem;">Institute hasn't added any Contribution</h3>

                                        <p style="color: #454851;font-size: .8rem;">
                                            <?php echo substr($blog['des'], 0, 80) . '...'; ?>
                                        </p>
                                    </div>
                                </a>



                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>


    </div>
</section> -->
<br><br>
<section id="gallery">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-12 col-lg-3">
                <div class="d-flex align-items-end h-100 justify-content-center">
                    <div class="underline-heading">
                        Gallery
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-9">
                <div class="gallery-grid">
                    <div class="main-grid">
                        <div class="big-image">
                          <?php if(!empty($gallery_img[0])){ ?>
                            <a href="<?php echo base_url('gallery') ?>">
                                <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[0]['img']; ?>" alt="image">
                            </a>
                          <?php } ?>
                        </div>
                        <div class="small-image">
                          <?php if(!empty($gallery_img[1])){ ?>
                            <a href="<?php echo base_url('gallery') ?>">
                                <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[1]['img']; ?>" alt="image">
                            </a>
                          <?php } ?>
                        </div>
                        <div class="small-image">
                          <?php if(!empty($gallery_img[2])){ ?>
                            <a href="<?php echo base_url('gallery') ?>">
                                <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[2]['img']; ?>" alt="image">
                            </a>
                          <?php } ?>
                        </div>
                    </div>
                    <div class="secondary-grid">
                        <div class="image-row">
                            <div class="small-image">
                              <?php if(!empty($gallery_img[3])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[3]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                            <div class="small-image">
                              <?php if(!empty($gallery_img[4])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[4]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                            <div class="small-image">
                              <?php if(!empty($gallery_img[5])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[5]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                        </div>
                        <div class="image-row">
                            <div class="small-image">
                              <?php if(!empty($gallery_img[5])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[5]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                            <div class="small-image">
                              <?php if(!empty($gallery_img[6])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[6]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                            <div class="small-image">
                              <?php if(!empty($gallery_img[7])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[7]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                        </div>
                        <div class="image-row">
                            <div class="small-image">
                              <?php if(!empty($gallery_img[8])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[8]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                            <div class="small-image">
                              <?php if(!empty($gallery_img[9])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[9]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                            <div class="small-image">
                              <?php if(!empty($gallery_img[10])){ ?>
                                <a href="<?php echo base_url('gallery') ?>">
                                    <img src="<?php echo SCHOTEST ?>assets/uploads/institutes/gallery/<?php echo $gallery_img[10]['img']; ?>" alt="image">
                                </a>
                              <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
