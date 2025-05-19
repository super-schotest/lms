<style>
    .blog-details p img {
        display: none;
    }

    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }

    .div_image {
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        height: 8rem;
    }
</style>
<main>

    <div class="container">
        <div id="blogs">
            <ul class="nav nav-tabs events-tab" id="eventsTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="latest-tab" data-toggle="tab" href="#latest" role="tab" aria-controls="latest" aria-selected="true">Latest</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="popular-tab" data-toggle="tab" href="#popular" role="tab" aria-controls="popular" aria-selected="false">Popular</a>
                </li>
            </ul>
            <div class="tab-content" id="eventsTabContent">
                <div class="tab-pane fade show active" id="latest" role="tabpanel" aria-labelledby="latest-tab">
                    <div class="blog-flex">
                        <div class="blogs-container">
                            <?php foreach ($latestBlogs as $blogList) : ?>
                                <div class="blog-item">
                                    <div class="image div_image" style="background-image: url('<?php echo SCHOTEST . ('assets/uploads/institute_blogs/' . $blogList['image']); ?>');">
                                    </div>

                                    <div class="blog-details">
                                        <h6><?php echo $blogList['title']; ?></h6>

                                        <div class="post-date">
                                            <p><?php echo dateFormat('basicText', $blogList['time']); ?>.</p>

                                            <div class="divider"></div>
                                        </div>

                                        <p class="details" style="width: 100%;">
                                            <?php echo $blogList['short_desc']; ?>
                                        </p>

                                        <div class="details-button">
                                            <a href="<?php echo base_url("social-blog/$blogList[id]"); ?>" class="read-more">
                                                Read More
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>


                    </div>
                </div>

                <div class="tab-pane fade" id="popular" role="tabpanel" aria-labelledby="popular-tab">
                    <div class="blog-flex">
                        <div class="blogs-container">
                            <?php foreach ($popularBlogs as $blogList) { ?>
                                <div class="blog-item">
                                    <div class="image div_image" style="background-image: url('<?php echo SCHOTEST . ('assets/uploads/institute_blogs/' . $blogList['image']); ?>');">
                                    </div>

                                    <div class="blog-details">
                                        <h6><?php echo $blogList['title']; ?></h6>

                                        <div class="post-date">
                                            <p><?php echo dateFormat('basicText', $blogList['time']); ?>.</p>

                                            <div class="divider"></div>
                                        </div>

                                        <p class="details">
                                            <?php echo $blogList['short_desc']; ?>
                                        </p>

                                        <div class="details-button">
                                            <a href="<?php echo base_url("social-blog/$blogList[id]"); ?>" class="read-more">
                                                Read More
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                    </div>
                </div>

            </div>
            <?php echo $pagination; ?>
        </div>

    </div>


</main>