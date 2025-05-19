<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main>
    <div class="container">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="row event-content">
            <div class="col-sm-12 col-md-6">
                <div class="event-image">
                    <img src="<?php echo $details['image'] != 0 ? SCHOTEST . ('assets/uploads/institute_events/' . $details['image']) : NO_IMAGE_PATH; ?>" alt="event image" />
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="content">
                    <div class="time-details">
                        <div class="date-details mt-4 pb-3">
                            <span class="date"><?php echo date('d', strtotime($details['event_time'])); ?></span>
                            <span class="month"><?php echo date('M', strtotime($details['event_time'])); ?></span>
                        </div>
                        <div class="time"><?php echo date('h:i:A', strtotime($details['event_time'])); ?>
                            to <?php echo date('h:i:A', strtotime($details['end_time'])); ?></div>
                    </div>

                    <h3 class="main-heading-style">
                        <?php echo ucfirst($details['title']); ?>
                    </h3>

                    <div class="details">
                        <?php echo ucfirst($details['des']); ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="event-share">
                    <p>Share This:</p>
                    <div class="share-icons">
                        <a target="_blank" href="https://in.pinterest.com/pin/create/button/?description=SchoTest%20%7C%20Scholarship&amp;media=&amp;url=<?php echo base_url(uri_string()); ?>">
                            <i class="fab fa-pinterest-square" style="color: rgb(0, 0, 0);"></i>
                        </a>
                        <a target="_blank" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo base_url(uri_string()); ?>">
                            <i class="fab fa-linkedin" style="color: black"></i>
                        </a>
                        <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo base_url(uri_string()); ?>">
                            <i class="fab fa-facebook-square" style="color:black"></i>
                        </a>
                        <a target="_blank" href="https://twitter.com/intent/tweet?text=SchoTest&amp;url=<?php echo base_url(uri_string()); ?>">
                            <i class="fab fa-twitter" style="color: rgb(0, 0, 0);"></i>
                        </a>
                        <a target="_blank" href="https://t.me/share/url?url=<?php echo base_url(uri_string()); ?>">
                            <i class="fab fa-telegram" style="color: rgb(0, 0, 0);"></i>
                        </a>
                        <a target="_blank" href="https://web.whatsapp.com/send?text=<?php echo base_url(uri_string()); ?>">
                            <i class="fab fa-whatsapp" style="color: rgb(0, 0, 0);"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="address">
                    <?php echo $details['location']; ?>
                </div>
            </div>
        </div>
        <div class="event-extra-details row">
            <div class="col-sm-12 col-md-6">
                <h3 class="main-heading-style mb-4">Join Event</h3>
                <?php echo form_open("school/event/join", array('class' => "join-form row")); ?>
                <input type="hidden" name="event_id" value="<?php echo ucfirst($details['id']); ?>">

                <input type="hidden" name="event_title" value="<?php echo ucfirst($details['title']); ?>">

                <div class="col-sm-12 col-lg-4">
                    <div class="form-group">
                        <input type="text" name="event_name" class="form-control form-rounded less-height-input" id="event_name" placeholder="Name" required />
                    </div>
                </div>

                <div class="col-sm-12 col-lg-4">
                    <div class="form-group">
                        <input type="text" name="event_email" class="form-control form-rounded less-height-input" id="event_email" placeholder="Email" required />
                    </div>
                </div>

                <div class="col-sm-12 col-lg-4">
                    <div class="form-group">
                        <input type="text" name="event_phone" class="form-control form-rounded less-height-input" id="event_phone" placeholder="Phone" required />
                    </div>
                </div>

                <div class="col-sm-12 col-lg-12">
                    <div class="form-group">
                        <textarea name="event_message" id="event_message" class="form-control form-rounded less-height-input" placeholder="Message" style="min-height: 120px;" required></textarea>
                    </div>
                </div>
                <div class="col-sm-12 text-center">
                    <button type="submit" class="btn btn-round-secondary">Send Reservation</button>
                </div>
                <?php echo form_close(); ?>
            </div>
            <div class="col-sm-12 col-md-6">
                <div id="map">
                    <iframe src="https://maps.google.com/maps?q=www.schotest.com&t=&z=13&ie=UTF8&iwloc=&output=embed" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</main>