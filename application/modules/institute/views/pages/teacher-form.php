<style>
    .center {
        margin: 0;
        position: absolute;
        top: 50%;
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
    }

    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main>
    <section id="bde-form">
        <div class="container">
            <?php echo $this->session->flashdata('msg'); ?>
            <h4 class="main-heading-style">Teacher Registration</h4>
            <div class="container">
                <?php echo validation_errors('<p>', '</p>'); ?>
                <?php echo form_open(); ?>
                <div class="form-row">
                    <div class="form-group col-sm-12 col-md-5">
                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label for="fatherName"><strong>Name</strong></label>
                                <input name="first_name" value="<?php echo set_value('first_name') ?>" type="text" class="form-control form-width form-rounded" id="fatherName" placeholder="First Name" autofocus required>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="fatherName"></label>
                                <input name="last_name" value="<?php echo set_value('last_name') ?>" type="text" class="form-control form-label form-width form-rounded" id="fatherName" placeholder="Last Name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="email"><strong>Email Address</strong></label><br>
                        <input value="<?php echo set_value('email') ?>" type="email" name="email" id="email" placeholder="email@gmail.com" class="form-control form-width-wide form-rounded" required>
                    </div>

                    <div class="form-group col-sm-12 col-md-5">
                        <label for="gender"><strong>Gender</strong></label><br>
                        <select name="gender" class="custom-select form-rounded form-width-wide" id="gender" required>
                            <option selected value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                        <?php if (set_value('gender')) : ?>
                            <script>
                                $('#gender').val('<?php echo set_value('gender'); ?>');
                            </script>
                        <?php endif; ?>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="datepicker"><strong>Date of Birth</strong></label>
                        <input value="<?php echo set_value('dob') ?>" name="dob" type="date" id="datepicker" class="form-control form-width form-rounded" required>
                    </div>
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="lastSchoolName"><strong>Last School Name</strong></label>
                        <input value="<?php echo set_value('institute_name') ?>" type="text" name="institute_name" class="form-control form-width-wide form-rounded" id="lastSchoolName" placeholder="School Name" required>
                    </div>

                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="stream"><strong>Passout Year</strong></label><br>
                        <select name="passout_year" class="custom-select form-width-wide form-rounded" required>
                            <?php
                            $y = 200;
                            for ($i = 1; $i < 21; $i++) {
                                if ($i > 9)
                                    $y = 20;
                                echo '<option value="' . $y . $i . '">' . $y . $i . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-sm-12 col-md-5">
                        <label for="qualification"><strong>Highest Qualification</strong></label><br>
                        <?php $options = array(
                            ''                          => 'Select Qualification',
                            'Graduate'                  => 'Graduate',
                            'Graduate Diploma'          => 'Graduate Diploma',
                            'Post Graduate'             => 'Post Graduate',
                            'Post Graduate diploma'     => 'Post Graduate diploma',
                            'Doctorate'                 => 'Doctorate',
                        );
                        echo form_dropdown('qualification', $options, set_value('qualification'), array('id' => 'qualification', 'class' => 'custom-select form-width-wide form-rounded'));
                        ?>
                    </div>

                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label><strong>Total Experience (in years)</strong></label><br>
                        <select name="exp" class="custom-select form-width-wide form-rounded" required>
                            <?php
                            for ($i = 1; $i < 6; $i++) {
                                echo '<option value="' . $i . '">' . $i . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-sm-12 col-md-5">
                        <label for="designation"><strong>Designation</strong></label><br>
                        <input value="<?php echo set_value('designation') ?>" type="text" name="designation" id="designation" placeholder="Enter you designation" class="form-control form-width-wide form-rounded" required>
                    </div>

                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="phone"><strong>Phone Number</strong></label><br>
                        <input value="<?php echo set_value('contact_no') ?>" type="text" name="contact_no" maxlength="10" pattern="[6-9]{1}[0-9]{9}" id="phone" class="form-rounded form-width-wide form-control" required>
                    </div>

                </div>
                <br><br>
                <div class="row justify-content-center">
                    <button type="submit" class="btn-custom-secondary btn-round-secondary p-2">Submit</button>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </section>
</main>

<script>
    $(document).ready(function() {
        var current = null;
        $('#role').change(function() {
            if (current)
                $('#' + current).css('display', 'none');
            current = $('#role').val();
            if (current)
                $('#' + current).css('display', 'block');
        })
    });
</script>