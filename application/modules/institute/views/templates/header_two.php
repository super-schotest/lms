<style>
    @media (max-width: 858px) {
        .re-ul {
            width: 55% !important;
            padding-left: 0.5rem;
            padding-top: 10px;

        }


    }

    .navul {

        margin-right: 13px;
        margin-top: 8px;
    }
</style>
<header>
    <nav class="top-nev" style="top: 0px;">
        <input type="checkbox" id="check">
        <div class="nev-div-main">
            <a href="<?php echo base_url(); ?>" title="School Information">
                <span class="fa-stack">
                    <i class="fas fa-school fa-stack-1x"></i>
                </span>
            </a>

            <a href="<?php echo base_url() . 'about-us'; ?>" title="School Information">
                <span class="fa-stack">
                    <i class="fas fa-user-tie fa-stack-1x"></i>
                </span>
            </a>
            <a href="<?php echo base_url() . 'blogs' . '/0';
                        ?>" title="Blogs">
                <span class="fa-stack">
                    <i class="fas fa-blog fa-stack-1x"></i>
                </span>
            </a>
            <a href="<?php echo base_url() . 'notifications'; ?>" title="Notifications">
                <span class="fa-stack">
                    <i class="fas fa-bell fa-stack-1x"></i>
                </span>
            </a>
            <a href="<?php echo base_url() . 'events';
                        ?>" title="Events">
                <span class="fa-stack">
                    <i class="fas fa-calendar-alt fa-stack-1x"></i>
                </span>
            </a>
            <a href="<?php echo base_url() . 'gallery';
                        ?>" title="Gallery">
                <span class="fa-stack">
                    <i class="far fa-images fa-stack-1x"></i>
                </span>
            </a>

            <!-- <a href="<?php echo base_url() . 'contact-us'; ?>" title="School Information">
                <span class="fa-stack">
                    <i class="far fa-envelope fa-stack-1x"></i>
                </span>
            </a> -->
        </div>
        <label for="check" class="checkbtn">

            <i class="fas fa-bars nev-label-fa"></i>
        </label>
        <label class="logo d-none d-md-block">
          <a href="<?php echo base_url(); ?>">
                <img style="border-radius: 5%;" class="img-fluid" src="<?php echo ($logo) ?  INSTITUTE_LOGO_PATH .  $logo : SCHOTEST . 'assets/uploads/institute_logo/5febde4eba3d7.jpeg'; ?>" alt="logo" />
            </a>
        </label>
        <ul class="navul re-ul ">
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url(); ?>"><i class="fas fa-home" style="color:white"></i></a></li>
            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'about-us'; ?>">About Us</a></li>
            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url(); ?>#schoolfeatures">Features</a>
            </li>

            <span class="my-line "></span>
            <li class="nav-ul-li pl-3"><a class="nav-ul-li-a pl-0" href="<?php echo base_url('announcements'); ?>">Announcements</a></li>

            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url('courses'); ?>">Courses</a></li>


            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'blogs' . '/0';
                                                                ?>">Blogs</a></li>

            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'notifications'; ?>">Notifications</a></li>

            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'events';
                                                                ?>">Events</a></li>
            <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'gallery';
                                                                ?>">Gallery</a></li>

            <!-- <span class="my-line"></span>
            <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'contact-us'; ?>"><i class="fas fa-phone-volume" style="color:white"></i></a></li> -->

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
    </nav>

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
