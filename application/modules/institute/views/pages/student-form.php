<style>
    header:not(#home) {
        background: url(https://schotest.com/assets/images/website/events-header.png) no-repeat 100%;
        background-size: cover;
    }
</style>
<main>
    <section id="student-form">
        <div class="container">
            <?php echo $this->session->flashdata('msg'); ?>
            <h4 class="main-heading-style">Registration Form</h4>
            <div class="container">
                <?php echo form_open('', ['enctype' => 'multipart/form-data']); ?>
                <div class="form-row">
                    <div class="form-group col-sm-12 col-md-5">
                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label for="fatherName"><strong>Name</strong></label>
                                <input name="first_name" value="<?php echo set_value('first_name') ?>" type="text" class="form-control form-width form-rounded" id="fatherName" placeholder="First Name" required autofocus>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="fatherName"></label>
                                <input name="last_name" value="<?php echo set_value('last_name') ?>" type="text" class="form-control form-label form-width form-rounded" id="fatherName" placeholder="Last Name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <div class="form-row">
                            <div class="form-group col-sm-6">
                                <label for="fatherName"><strong>Father Name</strong></label>
                                <input name="father_first_name" value="<?php echo set_value('father_first_name') ?>" type="text" class="form-control form-width form-rounded" id="fatherNamef" placeholder="First Name" required>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="fatherName"></label>
                                <input name="father_last_name" value="<?php echo set_value('father_last_name') ?>" type="text" class="form-control form-label form-width form-rounded" id="fatherName" placeholder="Last Name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="gender"><strong>Gender</strong></label><br>
                        <select name="gender" class="custom-select form-rounded form-width-wide" id="gender" required>
                            <option selected value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <script>
                            $('#gender').val('<?php echo set_value('gender'); ?>');
                        </script>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="gender"><strong>Date of Birth</strong></label>
                        <input name="dob" type="date" value="<?php echo set_value('dob') ?>" class="form-control form-width form-rounded" required>
                    </div>
                    <!-- <div class="form-group col-sm-12 col-md-5">
                        <label for="schoolName"><strong>School Name</strong></label>
                        <input type="text" name="institute_name" value="<?php echo set_value('institute_name') ?>" class="form-control form-width-wide form-rounded" id="schoolName" placeholder="School Name" required>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="class"><strong>Class</strong></label><br>
                        <select name="class" id="class" class="custom-select form-width-wide form-rounded" required>
                            <?php foreach ($class as $key => $value) { ?>
                                <option value="<?php echo $key; ?>">
                                    <?php echo $value; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <script>
                            $('#class').val('<?php echo set_value('class'); ?>');
                        </script>
                    </div>
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="rollNo"><strong>Roll No</strong></label><br>
                        <input type="number" name="roll_no" value="<?php echo set_value('roll_no') ?>" id="rollNo" class="form-control form-width-wide form-rounded" required>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="section"><strong>Section</strong></label><br>
                        <select name="section" id="section" class="custom-select form-width-wide form-rounded" required>
                            <?php foreach ($section as $key => $value) { ?>
                                <option value="<?php echo $key; ?>">
                                    <?php echo $value; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <script>
                            $('#section').val('<?php echo set_value('section'); ?>');
                        </script>
                    </div> -->
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="email"><strong>Email Address</strong></label><br>
                        <input type="email" name="email" value="<?php echo set_value('email') ?>" id="email" placeholder="email@gmail.com" class="form-control form-width-wide form-rounded" required>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="phone"><strong>Phone Number</strong></label><br>
                        <input type="text" name="contact_no" value="<?php echo set_value('contact_no') ?>" maxlength="10" pattern="[6-9]{1}[0-9]{9}" id="phone" class="form-rounded form-width-wide form-control" required>
                    </div>
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="image"><strong>Passport Size Photo</strong></label><br>
                        <input type="file" name="image" id="image" class="form-control form-rounded form-width-wide" required>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="code">
                            <strong>Referral Code</strong>
                        </label>
                        <input type="text" name="code" value="<?php echo set_value('code') ?>" id="code" class="form-control form-rounded form-width-wide">
                    </div>
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="state"><strong>State</strong></label><br>
                        <select name="lid" id="state" class="custom-select form-width-wide form-rounded" required>
                            <?php foreach ($location as $key => $value) { ?>
                                <option value="<?php echo $key ?>">
                                    <?php echo $value; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <script>
                            $('#state').val('<?php echo set_value('lid'); ?>');
                        </script>
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="district"><strong>District</strong></label><br>
                        <select name="district_id" id="district" class="custom-select form-width-wide form-rounded" required>
                        </select>
                        <script>
                            $('#district').val('<?php echo set_value('district_id'); ?>');
                        </script>
                    </div>
                    <div class="form-group col-sm-12 col-md-5">
                        <label for="address"><strong>Permanent Address</strong></label>
                        <input name="address1" type="text" value="<?php echo set_value('address1') ?>" class="form-control text-rounded" placeholder="      Flat No/House No/Floor/Building">
                        <input name="address2" type="text" value="<?php echo set_value('address2') ?>" class="form-control" placeholder="     Colony/Street/Locality">
                        <input name="address3" type="text" value="<?php echo set_value('address3') ?>" class="form-control text-rounded-inverse" placeholder="     Landmark">
                    </div>
                    <div class="form-group col-sm-12 col-md-5 offset-md-2">
                        <label for="pincode"><strong>Pincode</strong></label>
                        <input type="text" id="pincode" name="pincode" value="<?php echo set_value('pincode') ?>" class="form-control form-width-wide form-rounded" maxlength="6" pattern="[0-9]{6}" required>
                    </div>
                </div>
                <br><br>
                <div class="row justify-content-center">
                    <button style="padding: 10px;" type="submit" class="btn-custom-secondary btn-round-secondary">Submit</button>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </section>
</main>