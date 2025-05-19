<header>
    <div class="align-to-top">
        <div class="navigation-bar top-navigation">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-2">
                        <a class="navbar-logo" href="<?php echo base_url(); ?>">
                            <img style="border-radius: 5%;" src="<?php echo ($logo) ?  INSTITUTE_LOGO_PATH .  $logo : SCHOTEST . 'assets/uploads/institute_logo/5febde4eba3d7.jpeg'; ?>" alt="logo" />
                        </a>
                    </div>
                    <div class="col-sm-10">
                        <nav class="navbar navbar-expand-lg navbar-dark justify-content-end">
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav mr-auto justify-content-center">
                                    <li class="nav-item <?php echo (current_url() == base_url()) ? 'active' : ''; ?>">
                                        <a class="nav-link" href="<?php echo base_url(); ?>"><i class="fas fa-home" style="color:white"></i>
                                            <span class="sr-only">(current)</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo base_url() . 'about-us'; ?>">
                                            About Us
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo base_url(); ?>#schoolfeatures">
                                            Features
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo base_url(); ?>courses">
                                            Courses
                                        </a>
                                    </li>



                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo base_url('announcements'); ?>">Announcements
                                        </a>
                                    </li>

                                    <li class="nav-item <?php echo (current_url() == base_url() . 'blogs' . '/0') ? 'active' : ''; ?>">
                                        <a class="nav-link" href="<?php echo base_url() . 'blogs' . '/0';
                                                                    ?>">Blogs</a>
                                    </li>

                                    <li class="nav-item <?php echo (current_url() == base_url() . 'notifications') ? 'active' : ''; ?>">
                                        <a class="nav-link" href="<?php echo base_url() . 'notifications'; ?>">Notifications</a>
                                    </li>


                                    <li class="nav-item <?php echo (current_url() == base_url() . 'events') ? 'active' : ''; ?>">
                                        <a class="nav-link" href="<?php echo base_url() . 'events';
                                                                    ?>">Events</a>
                                    </li>

                                    <li class="nav-item <?php echo (current_url() == base_url() . 'gallery') ? 'active' : ''; ?>">
                                        <a class="nav-link" href="<?php echo base_url() . 'gallery';
                                                                    ?>">Gallery</a>
                                    </li>

                                    <!-- <li class="nav-item <?php echo (current_url() == base_url() . 'contact-us') ? 'active' : ''; ?>">
                                        <a class="nav-link" href="<?php echo base_url() . 'contact-us'; ?>"><i class="fas fa-phone-volume" style="color:white"></i></a>
                                    </li> -->
                                    <span class="my-line"></span>
                                    <?php if ($this->session->userdata('logged_in') == true) :
                                        switch ($this->session->userdata('level')) {
                                            case 8:
                                                $url = 'teacher-dashboard';
                                                break;
                                            case 2:
                                                $url = 'student-dashboard';
                                                break;
                                            default:
                                                $url = 'logout';
                                                break;
                                        }
                                    ?>
                                        <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url($url); ?>"><i class="fas fa-list mr-1 ml-2" aria-hidden="true"></i>Dashboard</a></li>
                                        <span class="my-line"></span>
                                        <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url('logout'); ?>"><i class="fas fa-lock mr-1" aria-hidden="true"></i>Logout</a></li>

                                    <?php else : ?>
                                        <?php if (!$this->session->flashdata('school_reg') && !$this->session->flashdata('bde_reg') && !$this->session->flashdata('user_reg') && !$this->session->flashdata('student_reg') && !$this->session->flashdata('se_reg')) : ?>

                                            <li class="nav-ul-li"><a class="nav-ul-li-a" data-toggle="modal" data-target="#loginModal"><i class="fas fa-lock mr-1" aria-hidden="true"></i>Login</a></li>
                                            <span class="my-line"></span>
                                            <li class="nav-ul-li"><a class="nav-ul-li-a" data-toggle="modal" data-target="#signUpModal"><i class="fas fa-list mr-1 ml-2" aria-hidden="true"></i>Sign Up</a></li>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="top-bar">
            <div class="select-location">
                <div class="form-group">
                    <?php
                    // echo form_open('change-location', ['class' => 'form-inline', 'id' => 'change-location']);
                    // $extra = [
                    //     'class' => 'form-control location-selector',
                    //     'aria-labelledby' => 'change-location',
                    //     'onchange' => 'this.form.submit()'
                    // ];
                    // $selected = (isset($_SESSION['location'])) ? $_SESSION['location'] : 0;
                    // echo form_dropdown('location', $locations, $selected, $extra);
                    // echo form_close();
                    ?>
                </div>
            </div> -->


        <?php
        // if ($this->session->userdata('logged_in') == true) :
        //     switch ($this->session->userdata('level')) {
        //         case 1:
        //             $url = 'school-dashboard';
        //             break;
        //         case 2:
        //             $url = 'student-dashboard';
        //             break;
        //         case 3:
        //             $url = 'bde-dashboard';
        //             break;
        //         case 5:
        //             $url = 'sc-dashboard';
        //             break;
        //         default:
        //             $url = 'logout';
        //             break;
        //     }
        ?>

        <!-- <div class="links">
                <a href="<?php //echo base_url($url);
                            ?>" class="login-link">
                    <i class="fas fa-list"></i>
                    Dashboard
                </a>
                <a href="<?php //echo base_url('logout');
                            ?>" class="register-link">
                    Logout
                </a>

            </div> -->

        <?php //else :
        ?>
        <?php //if (!$this->session->flashdata('school_reg') && !$this->session->flashdata('bde_reg') && !$this->session->flashdata('user_reg')) :
        ?>
        <!-- <div class="links">
                <a href="javascript:void(0)" class="login-link" data-toggle="modal" data-target="#loginModal">
                    <i class="fas fa-lock"></i>
                    Login
                </a>

                <a href="javascript:void(0)" class="register-link" data-toggle="modal" data-target="#signUpModal">
                    <i class="fas fa-list"></i>
                    Sign Up
                </a>
            </div> -->
        <?php// endif; ?>
        <?php// endif; ?>
        <!-- </div>
    </div> -->
        <div class="header-container">
            <div class="container">
                <div class="custom-breadcrumb">
                    <h2 class="page-title"><?php echo $pageName;
                                            ?></h2>
                    <div class="breadcrumb-item active">
                        <a class="text-white" href="<?php echo base_url();
                                                    ?>">Institute</a>
                        <i class="text-white fa fa-angle-right" aria-hidden="true"></i>
                        <span class="text-white"><?php echo $title;
                                                    ?></span>
                    </div>
                </div>
            </div>
        </div>
</header>
