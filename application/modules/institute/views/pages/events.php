<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main>
    <div class="container">
        <ul class="nav nav-tabs events-tab" id="eventsTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="happening-tab" data-toggle="tab" href="#happening">Happening</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="upcoming-tab" data-toggle="tab" href="#upcoming">Upcoming</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="expired-tab" data-toggle="tab" href="#expired">Previous</a>
            </li>
        </ul>
        <div class="tab-content" id="eventsTabContent">
            <div class="tab-pane fade show active" id="happening" role="tabpanel" aria-labelledby="home-tab">
                <div class="events-container">
                    <?php if ($events['happening']) {
                        foreach ($events['happening'] as $v) { ?>
                            <div class="event">
                                <div class="image">
                                    <div class="event-image">
                                        <img src="<?php echo ($v['image'] != 0)
                                                        ? SCHOTEST . 'assets/uploads/institute_events/' . $v['image'] : NO_IMAGE_PATH;
                                                    ?>" alt="<?php echo $v['title']; ?>" />
                                    </div>

                                    <div class="time-details">
                                        <div class="date-details mt-4 pb-3">
                                            <span class="date"><?php echo date('d', strtotime($v['event_time'])); ?></span>
                                            <span class="month"><?php echo date('M', strtotime($v['event_time'])); ?></span>
                                        </div>
                                        <div class="time"><?php echo date('h:i:A', strtotime($v['event_time'])); ?>
                                            to <?php echo date('h:i:A', strtotime($v['end_time'])); ?></div>
                                    </div>
                                </div>

                                <div class="event-details">
                                    <div class="main-details">
                                        <h6><?php echo ucwords($v['title']); ?></h6>

                                        <p class="details">
                                            <?php echo ucfirst($v['short_des']); ?>
                                        </p>

                                        <p class="address">
                                            <?php echo $v['location'];
                                            ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="details-button">
                                    <a href="<?php echo base_url("event-info/$v[id]"); ?>" class="btn btn-round-secondary">
                                        View Details
                                    </a>
                                </div>
                            </div>
                    <?php }
                    } else {
                        echo "There are no any event.";
                    } ?>
                </div>
            </div>
            <div class="tab-pane fade" id="upcoming" role="tabpanel" aria-labelledby="profile-tab">
                <div class="events-container">
                    <?php if ($events['upcomingEvents']) {
                        foreach ($events['upcomingEvents'] as $v) { ?>
                            <div class="event">
                                <div class="image">
                                    <div class="event-image">
                                        <img src="<?php echo ($v['image'] != 0)
                                                        ? SCHOTEST . 'assets/uploads/institute_events/' . $v['image'] : NO_IMAGE_PATH;
                                                    ?>" alt="<?php echo $v['title']; ?>" />
                                    </div>


                                    <div class="time-details">
                                        <div class="date-details mt-4 pb-3">
                                            <span class="date"><?php echo date('d', strtotime($v['event_time'])); ?></span>
                                            <span class="month"><?php echo date('M', strtotime($v['event_time'])); ?></span>
                                        </div>
                                        <div class="time"><?php echo date('h:i:A', strtotime($v['event_time'])); ?>
                                            to <?php echo date('h:i:A', strtotime($v['end_time'])); ?></div>
                                    </div>
                                </div>

                                <div class="event-details">
                                    <div class="main-details">
                                        <h6><?php echo ucwords($v['title']); ?></h6>

                                        <p class="details">
                                            <?php echo ucfirst($v['short_des']); ?>
                                        </p>

                                        <p class="address">
                                            <?php echo $v['location'];
                                            ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="details-button">
                                    <a href="<?php echo base_url("event-info/$v[id]"); ?>" class="btn btn-round-secondary">
                                        View Details
                                    </a>
                                </div>
                            </div>
                    <?php }
                    } else {
                        echo "There are no any event.";
                    } ?>
                </div>
            </div>
            <div class="tab-pane fade" id="expired" role="tabpanel" aria-labelledby="contact-tab">
                <div class="events-container">
                    <?php if ($events['previousEvents']) {
                        foreach ($events['previousEvents'] as $v) { ?>
                            <div class="event">
                                <div class="image">
                                    <div class="event-image">
                                        <img src="<?php echo ($v['image'] != 0)
                                                        ? SCHOTEST . 'assets/uploads/institute_events/' . $v['image'] : NO_IMAGE_PATH;
                                                    ?>" alt="<?php echo $v['title']; ?>" />
                                    </div>




                                    <div class="time-details">
                                        <div class="date-details mt-4 pb-3">
                                            <span class="date"><?php echo date('d', strtotime($v['event_time'])); ?></span>
                                            <span class="month"><?php echo date('M', strtotime($v['event_time'])); ?></span>
                                        </div>
                                        <div class="time"><?php echo date('h:i:A', strtotime($v['event_time'])); ?>
                                            to <?php echo date('h:i:A', strtotime($v['end_time'])); ?></div>
                                    </div>

                                </div>

                                <div class="event-details">
                                    <div class="main-details">
                                        <h6><?php echo ucwords($v['title']); ?></h6>

                                        <p class="details">
                                            <?php echo ucfirst($v['short_des']); ?>
                                        </p>

                                        <p class="address">
                                            <?php echo $v['location'];
                                            ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="details-button">
                                    <a href="<?php echo base_url("event-info/$v[id]"); ?>" class="btn btn-round-secondary">
                                        View Details
                                    </a>
                                </div>
                            </div>
                    <?php }
                    } else {
                        echo "There are no any event.";
                    } ?>
                </div>
            </div>
        </div>
    </div>
</main>