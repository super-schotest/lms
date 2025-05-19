<div class="modal in custom-modal" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModal" aria-hidden="true">
    <div class="modal-dialog action-modal" role="document">
        <div class="modal-content">
            <div class="modal-body">

                <?php echo $this->session->flashdata('msg'); ?>

                <div class="modal-header-with-logo">
                    <div class="modal-logo">
                        <img src="<?php echo SCHOTEST . WEBSITE_IMAGE_PATH; ?>logo-for-modal.png" alt="logo modal" />
                    </div>
                    <div class="modal-close-button">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body-with-content">
                    <h3 class="text-center">Log In</h3>
                    <?php echo form_open('login', ['class' => 'modal-form']); ?>
                    <div class="form-group">
                        <div class="icon-inside-right">
                            <input type="text" name="username" class="form-control" placeholder="Username*" autocomplete="off" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="icon-inside-right">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Password*" autocomplete="off" required />
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="icon-inside-right">
                            <select id="user_type" name="user_type" class="form-control" autocomplete="off" required>
                                <option value="">Select Login For*</option>
                                <option value="2">Student</option>
                                <!-- <option value="8">Teacher</option> -->
                            </select>
                            <i class="fas fa-caret-down custom-color-primary"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-round-primary">Log In</button>
                    </div>
                    <center>
                        <span>or</span>
                    </center>
                    <center>
                        <div id="my-signin2"></div>
                    </center>
                    <div class="remember-me-and-forgot">
                        <div class="form-group">
                            <input type="checkbox" id="remember-me" name="remember-me" class="custom-checkbox">
                            <label for="remember-me">Remember Me</label>
                        </div>

                        <div class="forgot-password">
                            <a href="javascript:void(0)" data-dismiss="modal" data-toggle="modal" data-target="#forgotModal" class="btn-link">
                                Forgot Password?
                            </a>
                        </div>
                    </div>
                    <div class="text-center">
                        <p>I Don't Have an Account <a href="javascript:void(0)" data-dismiss="modal" data-toggle="modal" data-target="#signUpModal" class="btn-link pink">Sign Up</a></p>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal in custom-modal" id="forgotModal" tabindex="-1" role="dialog" aria-labelledby="forgotModal" aria-hidden="true">
    <div class="modal-dialog action-modal" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <?php echo $this->session->flashdata('forgot_msg'); ?>
                <div class="modal-header-with-logo">
                    <div class="modal-logo">
                        <img src="<?php echo SCHOTEST . WEBSITE_IMAGE_PATH; ?>logo-for-modal.png" alt="logo modal" />
                    </div>
                    <div class="modal-close-button">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body-with-content">
                    <h3 class="text-center">Forgot Password?</h3>
                    <?php echo form_open('forgotPassword', ['class' => 'modal-form']); ?>
                    <div class="form-group">
                        <div class="icon-inside-right">
                            <label for="forgot-email">Email Id*</label>
                            <input type="text" name="email" id="forgot-email" class="form-control" placeholder="Email Id*" autocomplete="off" required />
                        </div>
                    </div>

                    <div class="form-group">
                        <input type="submit" class="btn btn-round-primary" value="Submit" />
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal in custom-modal" id="signUpModal" tabindex="-1" role="dialog" aria-labelledby="signUpModal" aria-hidden="true">
    <div class="modal-dialog action-modal" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-header-with-logo">
                    <div class="modal-logo">
                        <img src="<?php echo SCHOTEST . WEBSITE_IMAGE_PATH; ?>logo-for-modal.png" alt="logo modal" />
                    </div>
                    <div class="modal-close-button">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body-with-content">
                    <h3 class="text-center">Sign Up</h3>
                    <!-- <a href="<?php echo base_url(); ?>student-registration" class="btn btn-lg btn-round-primary mb-4">Student</a> -->
                    <a href="https://schotest.com/nkc-exam-registration" class="btn btn-lg btn-round-primary mb-4">Student</a>
                    <!-- <a href="<?php echo base_url(); ?>teacher-registration" class="btn btn-lg btn-round-primary">Teacher</a> -->
                    <p class="text-center mt-3">I Already Have an Account <a href="javascript:void(0)" class="btn-link" data-dismiss="modal" data-toggle="modal" data-target="#loginModal">Log In</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal in custom-modal" id="description" tabindex="-1" role="dialog" aria-labelledby="description" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-header-with-logo">
                    <div class="modal-logo">
                        <img class="rounded-circle" style="height: 4rem" src="<?php echo SCHOTEST . WEBSITE_IMAGE_PATH; ?>logo-for-modal.png" alt="logo modal" />
                    </div>
                    <div class="modal-close-button">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="">
                    <div id="modal-des">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal in custom-modal" id="description-img" tabindex="-1" role="dialog" aria-labelledby="description-img" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-header-with-logo">
                    <div class="modal-logo">
                        <img class="rounded-circle" style="height: 4rem" src="<?php echo SCHOTEST . WEBSITE_IMAGE_PATH; ?>logo-for-modal.png" alt="logo modal" />
                    </div>
                    <div class="modal-close-button">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="">
                    <div id="modal-des-img">

                    </div>
                    <div class="value-image">
                        <img src="<?php echo base_url() . VALUE_IMAGE; ?>" alt="SchoTest Values">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal in custom-modal" id="entrance_exam_modal" tabindex="-1" role="dialog" aria-labelledby="entrance_exam_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-body" style="overflow: hidden;">
                <div class="modal-header-with-logo">
                    <!-- <div class="modal-logo">
                        <img class="rounded-circle" style="height: 4rem" src="<?php echo SCHOTEST  ?>assets/entranceexam.png" alt="logo modal" />
                    </div> -->
                    <div class="modal-close-button">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="">

                  <img src="<?php echo base_url(); ?>assets/entranceexam.jpg" class="modalimage" style="height:370px;width:99%" alt="SchoTest Values">




                    <!-- <div class="value-image">
                        <img src="<?php echo base_url(); ?>assets/entranceexam.png" alt="SchoTest Values">
                    </div> -->
                    <br><br>
                    <div class="form-group" style="margin-left: 28%;">
                        <a href="https://schotest.com/nkc-exam-registration"><button type="button" class="btn btn-round-primary">Registration Link</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $("#entrance_exam_modal").modal('show');
    });
</script>
