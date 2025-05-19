<!-- FOOTER -->

<footer>
    <div class="floating-container-triggerer" data-toggle="collapse" data-target="#floating-contact" onclick="checkAndToggle(this)">
        <p>
            Contact Us
        </p>
        <i class="fa fa-caret-up fa-2x"></i>
    </div>
    <section class="collapse floating-contact" id="floating-contact">
        <div class="contact-item">
            <div class="contact-container">
                <div class="heading-container">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Address</h3>
                </div>
                <a style="text-decoration: none" href="https://goo.gl/maps/5d4SifsjuEv3A1yK6" class="description">
                    <?php echo $address; ?>
                </a>
            </div>
        </div>

        <div class="vertical-line"></div>
        <div class="vertical-line-middle"></div>
        <div class="vertical-line-last"></div>

        <div class="contact-item">
            <div class="contact-container">
                <div class="heading-container">
                    <i class="fas fa-phone fa-rotate-90"></i>
                    <h3>Phone</h3>
                </div>
                <p class="description">
                    <?php echo $contact_no; ?>
                </p>
            </div>
        </div>

        <div class="vertical-line"></div>
        <div class="vertical-line-middle"></div>
        <div class="vertical-line-last"></div>

        <div class="contact-item">
            <div class="contact-container">
                <div class="heading-container">
                    <i class="fas fa-envelope"></i>
                    <h3>Mail</h3>
                </div>
                <p class="description">
                    Email: <a class="text-white" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>


                </p>
            </div>
        </div>
    </section>

    <section id="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6 col-md-3 col-lg-3">
                    <div class="footer-information">
                        <h3 class="main-heading-style">
                            About Us
                        </h3>
                        <!-- <p><?php echo $information; ?></p> -->

                    </div>
                </div>

                <div class="col-sm-6 col-md-3 col-lg-3">
                    <div class="footer-quick-links">
                        <h3 class="main-heading-style">Quick Links</h3>

                        <ul class="list-unstyled">
                            <li>
                                <a href="<?php echo base_url(); ?>">
                                    <i class="fas fa-angle-right"></i>
                                    Home
                                </a>
                            </li>
                            <!-- <li>
                                <a href="<?php // echo base_url() . "privacy-policy";
                                            ?>">
                                    <i class="fas fa-angle-right"></i>
                                    Privacy Policy
                                </a>
                            </li> -->
                            <li>
                                <a href="<?php echo base_url() . 'about-us' ?>">
                                    <i class="fas fa-angle-right"></i>
                                    About
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() . 'contact-us' ?>">
                                    <i class="fas fa-angle-right"></i>
                                    Contact Us

                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() . 'gallery' ?>">
                                    <i class="fas fa-angle-right"></i>
                                    Gallery
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() . 'student-registration' ?>">
                                    <i class="fas fa-angle-right"></i>
                                    Student Registeration
                                </a>
                            </li>
                            <!-- <li>
                                <a href="<?php echo base_url() . 'teacher-registration' ?>">
                                    <i class="fas fa-angle-right"></i>
                                    Teacher Registeration
                                </a>
                            </li> -->
                            <?php if ($this->session->userdata('logged_in')) : ?>
                                <li>
                                    <a href="<?php echo base_url(); ?>/login">
                                        <i class="fas fa-angle-right"></i>
                                        Dashboard
                                    </a>
                                </li>
                            <?php else : ?>
                                <li>
                                    <a href="#" onclick="javascript:$('#loginModal').modal();">
                                        <i class="fas fa-angle-right"></i>
                                        Login
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 col-lg-3">
                    <div class="newsletter">
                        <h3 class="main-heading-style">Newsletter</h3>

                        <!-- <div class="newsletter-container">
                            <p><?php echo $newsNote;
                                ?></p>

                            <?php echo form_open('newsletter/add', array('class' => "newsletter-form"));
                            ?>
                            <input type="email" name="newsletter-email" id="newsletter-email"
                                class="form-control newsletter-input" placeholder="Enter Your Email Here" required>
                            <button type="submit" class="btn btn-custom-secondary custom-color-primary">
                                <i class="far fa-paper-plane"></i>
                            </button>
                            <?php echo form_close(); ?>
                        </div> -->
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 col-lg-3">
                    <div class="social-links">
                        <h3 class="main-heading-style">
                            Social Links
                        </h3>
                        <?php $socialData = $this->Institute_info->getSocialLinks(INSTITUTE_ID); ?>

                        <ul class="list-unstyled links-container">

                            <li>

                                <a href="<?php echo ($socialData['facebook']) ? $socialData['facebook'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-facebook" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li>

                            <!-- <li>
                                <a href="<?php echo ($socialData['pinterest']) ? $socialData['pinterest'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-pinterest" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li> -->

                            <li>
                                <a href="<?php echo ($socialData['pinterest']) ? $socialData['pinterest'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-telegram" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo ($socialData['linkedin']) ? $socialData['linkedin'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-linkedin" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo ($socialData['instagram']) ? $socialData['instagram'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-instagram" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo ($socialData['youtube']) ? $socialData['youtube'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-youtube" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo ($socialData['twitter']) ? $socialData['twitter'] : '#'; ?>">
                                    <i onmouseover="this.style.color='white'" onmouseout="this.style.color='#fdc800'" class="fab fa-twitter" style="color: #fdc800;font-size: 2.5rem" aria-hidden="true"></i>
                                </a>
                            </li>



                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="copyright-footer">
        <div class="container">
            <div class="content">
                <p>&copy; 2019 SchoTest All Rights Reserved. Designed and Developed by
                    <a href="http://sjjs.in">
                        S.J.J.S Pvt. Ltd.
                    </a>
                </p>
            </div>
        </div>
    </div>
</footer>
<script>
    let csrf = '<?php echo $this->security->get_csrf_token_name(); ?>';
    let csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';
    let baseUrl = '<?php echo base_url(); ?>';
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/website/slick.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/website/popper.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/website/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/website/custom.js"></script>
<script>
    const page_id = '<?php echo uri_string(); ?>';
</script>
<script src="<?php echo base_url(); ?>assets/js/website/comments.js"></script>
<script src="<?php echo base_url(); ?>assets/js/all.js"></script>
<script src="https://use.fontawesome.com/e7ea8f443e.js"></script>
<!-- open modal if any validation errors  -->
<?php if ($this->session->flashdata('show_modal')) : ?>
    <script>
        $('#<?php echo $this->session->flashdata('show_modal') ?>Modal').modal();
    </script>
<?php endif; ?>
<!-- chart js -->
<script>
    var ctx = document.getElementById('myChart1');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Pre Primary', 'Primary', 'Middle', 'Secondary', 'Higher Secondary'],
            datasets: [{
                    label: 'Teachers',
                    data: [, , , , , ],
                    backgroundColor: [
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                    ],
                    borderColor: [
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                    ],
                    borderWidth: 1
                },
                {
                    label: 'Students',
                    data: [, , , , , ],
                    backgroundColor: [
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                    ],
                    borderColor: [
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                    ],
                    borderWidth: 1
                },
                {
                    label: 'Student-Teacher Ratio',
                    data: [, , , , , ],
                    backgroundColor: [
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                    ],
                    borderColor: [
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                    ],
                    borderWidth: 1
                }
            ],


        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            },
        },
    });

    var ctx = document.getElementById('myChart2');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['5th Class', '8th Class', '10th Class', '12th Class'],
            datasets: [{
                    label: 'Average Marks',
                    data: [, , , ],
                    backgroundColor: [
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                        'rgba(204, 0, 0, 0.5)',
                    ],
                    borderColor: [
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                        'rgba(204, 0, 0, 0.7)',
                    ],
                    borderWidth: 1
                },
                {
                    label: 'Past Percentage',
                    data: [, , , ],
                    backgroundColor: [
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                        'rgba(0, 0, 255, 0.5)',
                    ],
                    borderColor: [
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                        'rgba(0, 0, 255, 0.7)',
                    ],
                    borderWidth: 1
                },
                {
                    label: 'Merits',
                    data: [, , , ],
                    backgroundColor: [
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                        'rgb(0, 204, 0,0.5)',
                    ],
                    borderColor: [
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                        'rgb(0, 204, 0,0.7)',
                    ],
                    borderWidth: 1
                }
            ],


        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            },
        },
    });
</script>
<!-- chart js ended -->

</body>

</html>
