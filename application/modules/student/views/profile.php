<div id="content" class="pmd-content inner-page">

    <!--tab start-->
    <div class="container-fluid full-width-container about">
        <!-- Title -->
        <?php echo $this->session->flashdata('msg'); ?>
        <?php echo validation_errors('<p style="color:red">*', '</p>'); ?>
        <h1 class="section-title" id="services">
            <span>Profile</span>
        </h1><!-- End Title -->
        <!--breadcrum start-->
        <ol class="breadcrumb text-left">
            <li><a href="/">SchoTest Home</a></li>
            <li class="active">Profile</li>
        </ol>
        <!--breadcrum end-->
        <div id="error_profile_image"></div>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <h2>Personal Information</h2>
                <div class="page-content profile-edit section-custom">
                    <div class="pmd-card pmd-z-depth">
                        <div class="pmd-card-body">
                            <div class="row">
                                <div class="col-lg-9 custom-col-9">
                                    <?php echo form_open_multipart('', 'class="form-horizontal"') ?>
                                    <div data-provides="fileinput" class="fileinput fileinput-new col-lg-3">

                                        <div data-trigger="fileinput" class="fileinput-preview thumbnail img-circle img-responsive">
                                            <?php
                                            if (!empty($user['image'])) {
                                                $img = base_url('assets/uploads/student/') . $user['image'];
                                            } else {
                                                $img = SCHOTEST . "assets/images/avatar.png";
                                            }

                                            ?>
                                            <img src="<?php echo $img; ?>" alt="profile avatar" id="preview_1">
                                        </div>
                                        <div class="action-button">
                                            <span class="btn btn-default btn-raised btn-file ripple-effect">
                                                <label class="fileinput-new" for="photo_file_1">
                                                    <i class="material-icons md-light pmd-xs">add</i>
                                                </label>
                                                <input type="file" id="photo_file_1" onChange='img_preview_fun(this,$("#preview_1"))'>
                                            </span>
                                        </div>
                                    </div>

                                    <fieldset>
                                        <h3 class="heading">Personal Information</h3>
                                        <div class="row">
                                            <div class="form-group prousername pmd-textfield">
                                                <label class="control-label col-sm-3">Username</label>
                                                <div class="col-sm-9">
                                                    <p class="form-control-static"><strong><?php echo $user['username'] ?></strong></p>
                                                </div>
                                            </div>
                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="u_fname">Name</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control empty" id="u_fname" name="name" placeholder="Name" value="<?php echo set_value('name', $user['name']); ?>">
                                                </div>
                                            </div>

                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="institute_name">Institute Name</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="institute_name" value="<?php echo set_value('institute_name', $user['institute_name']); ?>" id="institute_name" placeholder="Enter your instutute name">
                                                </div>
                                            </div>
                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="Class">Class</label>
                                                <div class="col-sm-9">
                                                    <select name="class" id="class">
                                                        <?php foreach ($page['class'] as $key => $value) { ?>
                                                            <option value="<?php echo $key; ?>">
                                                                <?php echo $value; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <script>
                                                        $('#class').val('<?php echo $user['class'] ?>');
                                                    </script>
                                                </div>
                                            </div>

                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="section">Section</label>
                                                <div class="col-sm-9">
                                                    <select name="section" id="section">
                                                        <?php foreach ($page['section'] as $key => $value) { ?>
                                                            <option value="<?php echo $key; ?>">
                                                                <?php echo $value; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <script>
                                                        $('#section').val('<?php echo $user['section'] ?>');
                                                    </script>
                                                </div>
                                            </div>
                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="roll_no">Roll No.</label>
                                                <div class="col-sm-9">
                                                    <input type="number" class="form-control" name="roll_no" value="<?php echo set_value('roll_no', $user['roll_no']); ?>" id="roll_no" placeholder="Enter your roll number">
                                                </div>
                                            </div>
                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="phone">Phone</label>
                                                <div class="col-sm-9">
                                                    <input type="number" class="form-control" name="contact_no" value="<?php echo set_value('contact_no', $user['contact_no']); ?>" id="phone" placeholder="Enter your phone number">
                                                </div>
                                            </div>

                                            <div class="form-group btns">
                                                <div class="col-sm-9 col-sm-offset-3">
                                                    <button type="submit" class="btn btn-primary pmd-ripple-effect">
                                                        Update
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                    </fieldset>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <h2>Additional Information</h2>
                <div class="page-content profile-edit section-custom">
                    <div class="pmd-card pmd-z-depth">
                        <div class="pmd-card-body">
                            <div class="row">
                                <div class="col-lg-9 custom-col-9">
                                    <h3 class="heading">Extra Info</h3>
                                    <?php
                                    if (!$user['role']) {
                                        echo form_open('su-dashboard/change_role', 'class="form-horizontal"');
                                    } ?>
                                    <div class="row">
                                        <fieldset>
                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="inputEmail">Email</label>
                                                <div class="col-sm-9">
                                                    <input disabled type="email" class="form-control" value="<?php echo $user['email'] ?>" id="inputEmail" placeholder="">
                                                </div>
                                            </div>
                                            <br>
                                            <div class="form-group pmd-textfield">
                                                <label class="col-sm-3 control-label" for="u_fname">Role</label>
                                                <div class="col-sm-9">
                                                    <select id="role" disabled>
                                                        <option value="student" selected>Student</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group" style="margin-top: 3rem;">
                                                <div class="col-sm-9 col-sm-offset-3">
                                                    <input type="submit" class="btn btn-primary pmd-ripple-effect" disabled value="Update"></input>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <?php
                                    if (!$user['role']) {
                                        echo form_close();
                                    } ?>

                                    <br><br>
                                    <h3 class="heading">Change Password</h3>
                                    <br>
                                    <?php echo form_open('student-change-pass', 'class="form-horizontal"') ?>
                                    <div class="row">
                                        <fieldset>
                                            <div class="form-group pmd-textfield">
                                                <label class="control-label col-sm-3" for="old_pass">Old Password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="old_pass" class="form-control empty" id="old_pass" required>
                                                </div>
                                            </div>
                                            <!-- <br> -->
                                            <div class="form-group pmd-textfield">
                                                <label class="control-label col-sm-3" for="pass1">Password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="pass_1" class="form-control empty" id="pass1">
                                                </div>
                                            </div>
                                            <!-- <br> -->
                                            <div class="form-group pmd-textfield">
                                                <label class="control-label col-sm-3" for="pass2">Repeat password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="pass_2" class="form-control empty" id="pass2">
                                                </div>
                                            </div>
                                            <!-- <br><br> -->
                                            <div class="form-group btns mb-4">
                                                <div class="col-sm-9 col-sm-offset-3">
                                                    <input type="submit" value="Update" class="btn btn-primary pmd-ripple-effect"></input>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- tab end -->

</div><!-- content area end -->
<script type="text/javascript">
    function img_preview_fun(id_e, img_pre) {
        let file = id_e.files[0];
        var reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = function() {

            let form_data = new FormData();
            form_data.append('profile_image', file);

            fetch('<?php echo base_url("student-update-profile-pic"); ?>', {
                    method: "POST",
                    body: form_data
                }).then(resp => resp.json())
                .then(data => {
                    if (data.textStatus == "PROFILE_UPDATE") {
                        img_pre[0].src = reader.result;
                        show_errors('Profile image updated')

                    } else if (data.textStatus == "PROFILE_NOT_UPDATE") {
                        show_errors('OOP! something went wrong.', 'warning')


                    } else if (data.textStatus == "PROFILE_ERROR") {
                        show_errors(data.profile_error, 'danger');

                    }
                })

        };
    }

    function show_errors(msg, color = "info") {
        $('#error_profile_image').html(
            `<div role="alert" class="alert alert-${color} alert-dismissible">
                                        <button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span></button>
                                        ${msg} </div>`);

    }
</script>