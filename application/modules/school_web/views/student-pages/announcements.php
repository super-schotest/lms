<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }

    .event {
        /* border-bottom: 1px solid; */
        background: rgb(224 238 238 / 80%);
        border-radius: 15px;
    }

    h6 {
        font-weight: unset !important;
    }

    .unread {
        font-weight: bold;
        background: white;
    }

    .events-container .event .image img {
        width: 100px;
        height: 100px;
    }

    .events-container .event {
        padding: 2rem 1rem 1rem 1rem;
    }

    main {
        min-height: 20rem;
    }

    .events-container .event .image {
        flex-basis: 25%;
    }

    .events-container .event .event-details {
        flex-basis: 75%;
    }

    @media (max-width: 991.98px) and (min-width: 768px) {
        .events-container .event .event-details {
            flex-basis: calc(100% - 50%);
        }
    }

    @media (max-width: 767.98px) and (min-width: 576px) {
        .events-container .event .event-details {
            flex-basis: 65%;
        }
    }

    @media (max-width: 575.98px) {
        .events-container .event .event-details {
            flex-basis: 55%;
        }
    }

    hr:last-child {
        border: none;
    }
</style>
<main>
    <div class="container">
        <div class="events-container" style="margin-top: 2rem;">
            <?php if ($announcements) {
                foreach ($announcements as $v) { ?>
                    <a href="<?php echo base_url('announcement/' . $v['id']) ?>">
                        <div class="event <?php echo ($v['readed']) ? '' : 'unread'; ?>">
                            <div class="image">
                                <div class="event-image">
                                    <img src="<?php echo ($v['img'] != 0)
                                                    ? base_url() . S_ANNOUNCEMENT_PATH . 'thumbnails/' . $v['img'] : NO_IMAGE_PATH;
                                                ?>" alt="<?php echo $v['title']; ?>" />
                                </div>

                                <div class="time-details">
                                    <div class="date-details mt-4 pb-3">
                                        <span class="date"><?php echo date('d', strtotime($v['time'])); ?></span>
                                        <span class="month"><?php echo date('M', strtotime($v['time'])); ?></span>
                                    </div>
                                    <div class="time"><?php echo date('h:i:A', strtotime($v['time'])); ?></div>
                                </div>
                            </div>

                            <div class="event-details">
                                <div class="main-details">
                                    <h6><?php echo ucwords($v['title']); ?></h6>

                                    <p class="details">
                                        <?php echo ucfirst($v['short_des']); ?>
                                    </p>

                                    <p style="float: right;">
                                        Teacher: <strong><?php echo $this->student->getUser($v['user_id'])['name']; ?></strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <hr>
                <?php }
            } else { ?>
                <h2>There are no any announcements.</h2>
            <?php } ?>
        </div>
    </div>
</main>