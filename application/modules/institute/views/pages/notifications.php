<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main>
    <div class="container">
        <section id="notification-page">
            <div class="row align-items-center">
                <div class="col-sm-12">
                    <div class="notification-container">
                        <?php foreach ($notifications as $notification) { ?>
                            <div class="notification-item" style="height: 10rem;">
                                <div class="image">
                                    <img style="height: 100%;" src="<?php echo !empty($notification['image']) ? SCHOTEST . ('assets/uploads/institute_notifications/' . $notification['image']) : base_url(NO_IMAGE_PATH); ?>" alt="<?php echo $notification['title']; ?>">
                                </div>

                                <div class="notification-details">
                                    <h6><?php echo $notification['title']; ?></h6>

                                    <div class="post-date">
                                        <p><?php echo dateFormat('basicTime', $notification['date'] . $notification['time']); ?>
                                        </p>

                                        <div class="divider"></div>
                                    </div>

                                    <div class="details">
                                        <?php echo substr(strip_tags($notification['short_des']), 0, 200); ?>
                                    </div>

                                    <div class="details-button">
                                        <a href="<?php echo base_url("notification-details/$notification[id]"); ?>" class="read-more">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>