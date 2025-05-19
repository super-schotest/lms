<link rel="stylesheet" type="text/css" href="https://js.api.here.com/v3/3.1/mapsjs-ui.css" />
<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }

    #map {
        width: 100%;
        height: 450px;
        background: grey;
    }
</style>
<main>
    <section id="bde-form">
        <div class="container mb-5">
            <?php echo $this->session->flashdata('msg'); ?>
            <h4 class="main-heading-style mb-5">Contact Us</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="row">
                        <div class="col-sm-12 office">
                            <div><i class="fas fa-home fa-2x"></i>
                                <strong class="ml-2 contact-heading">Office Address</strong>
                            </div>
                            <p>
                                <?php echo (!empty($institute['address'])) ? $institute['address'] : '' ?>
                            </p>
                        </div>
                        <div class="col-sm-12 phone mt-5">
                            <i class="fas fa-phone fa-rotate-90 fa-2x"></i>
                            <strong class="ml-2 contact-heading">Phone Number</strong> <br>
                            <p class="m-0"> <?php echo (!empty($institute['contact_no'])) ? $institute['contact_no'] : '' ?>
                            </p>
                        </div>
                        <div class="col-sm-12 email mt-5">
                            <i class="fas fa-envelope fa-2x"></i>
                            <strong class="ml-2 contact-heading"> Email Address</strong><br>
                            <p><?php echo (!empty($institute['email'])) ? $institute['email'] : '' ?></p>
                        </div>
                        <div class="col-sm-12 social-links mt-5">
                            <strong class=" contact-heading">Social Links</strong><br>
                            <?php $socialData = $this->Institute_info->getSocialLinks(INSTITUTE_ID); ?>
                            <ul class="list-unstyled links-container contact-page">
                                <li>
                                    <a target="__blank" href="<?php echo ($socialData['instagram']) ? $socialData['instagram'] : '#'; ?>">
                                        <img src="<?php echo SCHOTEST; ?>assets/images/website/socials/instagram.png" alt="instagram">
                                    </a>
                                </li>
                                <li>
                                    <a target="__blank" href="<?php echo ($socialData['facebook']) ? $socialData['facebook'] : '#'; ?>">
                                        <img src="<?php echo SCHOTEST; ?>assets/images/website/socials/facebook.png" alt="facebook">
                                    </a>
                                </li>
                                <li>
                                    <a target="__blank" href="<?php echo ($socialData['twitter']) ? $socialData['twitter'] : '#'; ?>">
                                        <img src="<?php echo SCHOTEST; ?>assets/images/website/socials/twitter.png" alt="twitter">
                                    </a>
                                </li>
                                <li>
                                    <a target="__blank" href="<?php echo ($socialData['youtube']) ? $socialData['youtube'] : '#'; ?>">
                                        <img src="<?php echo SCHOTEST; ?>assets/images/website/socials/youtube.png" alt="youtube">
                                    </a>
                                </li>
                                <li>
                                    <a target="__blank" href="<?php echo ($socialData['linkedin']) ? $socialData['linkedin'] : '#'; ?>">
                                        <img src="<?php echo SCHOTEST; ?>assets/images/website/socials/linkedin.png" alt="linkedin">
                                    </a>
                                </li>
                                <li>
                                    <a target="__blank" href="<?php echo ($socialData['pinterest']) ? $socialData['pinterest'] : '#'; ?>">
                                        <img src="<?php echo SCHOTEST; ?>assets/images/website/socials/pintrest.png" alt="pintrest">
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-8">
                    <?php echo form_open(base_url("school-contact-inquiry/" . $institute['institute_id']), array('class' => "contact-form")); ?>
                    <div class="form-row">
                        <div class="form-group input-group col-sm-6">
                            <div class="icon-inside-left">
                                <input type="text" name="name" placeholder="Name" id="name" class="form-control input-rounded" autofocus required>
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="form-group input-group col-sm-6">
                            <div class="icon-inside-left">
                                <input type="email" name="email" placeholder="Email" id="email" class="form-control input-rounded" required>
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <div class="form-group input-group col-sm-6">
                            <div class="icon-inside-left">
                                <input type="text" pattern="[0-9]{10}" name="mobile" minlength="10" maxlength="10" placeholder="Mobile" id="mobile" class="form-control input-rounded" required>
                                <i class="fas fa-mobile"></i>
                            </div>
                        </div>
                        <div class="form-group input-group col-sm-6">
                            <div class="icon-inside-left">
                                <input type="text" name="subject" placeholder="Subject" id="subject" class="form-control input-rounded" required>
                                <i class="fas fa-paper-plane"></i>
                            </div>
                        </div>
                        <div class="form-group col-sm-12">
                            <textarea name="message" id="message" class="form-control input-rounded" placeholder="Your Message" rows="8" required></textarea>
                        </div>
                        <br><br>
                        <div class="col-sm-12 text-center">
                            <button type="submit" class="btn-custom-secondary btn-round-secondary">Submit
                            </button>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
        <div class="google-contact-map col-sm-12">
            <div id="map"></div>
        </div>
    </section>
</main>
<script type="text/javascript" src="https://js.api.here.com/v3/3.1/mapsjs-core.js"></script>
<script type="text/javascript" src="https://js.api.here.com/v3/3.1/mapsjs-service.js"></script>
<script type="text/javascript" src="https://js.api.here.com/v3/3.1/mapsjs-ui.js"></script>
<script type="text/javascript" src="https://js.api.here.com/v3/3.1/mapsjs-mapevents.js"></script>
<script>
    <?php if ($institute['lat'] && $institute['lng']) : ?>
        const userCords = {
            lat: <?php echo $institute['lat'] ?>,
            lng: <?php echo $institute['lng'] ?>
        };
    <?php else : ?>
        const userCords = {
            lat: 22.3511148,
            lng: 78.6677428
        };
    <?php endif; ?>
    /**
     * Boilerplate map initialization code starts below:
     */

    //Step 1: initialize communication with the platform

    var platform = new H.service.Platform({
        apikey: 'SAXJPqm7aPLazynabw1Y_3bpJl8_4majbnhzpQSLZQs'
    });
    var defaultLayers = platform.createDefaultLayers();

    //Step 2: initialize a map - this map is centered over India
    var map = new H.Map(document.getElementById('map'),
        defaultLayers.vector.normal.map, {
            center: userCords,
            zoom: <?php echo ($institute['lat'] && $institute['lng']) ? '14' : '4' ?>,
            pixelRatio: window.devicePixelRatio || 1
        });
    // add a resize listener to make sure that the map occupies the whole container
    window.addEventListener('resize', () => map.getViewPort().resize());

    //Step 3: make the map interactive
    // MapEvents enables the event system
    // Behavior implements default interactions for pan/zoom (also on mobile touch environments)
    var behavior = new H.mapevents.Behavior(new H.mapevents.MapEvents(map));

    // Step 4: Create the default UI:
    var ui = H.ui.UI.createDefault(map, defaultLayers, 'en-US');

    window.onload = function() {
        var marker = new H.map.Marker(userCords);
        map.addObject(marker);
    }
</script>