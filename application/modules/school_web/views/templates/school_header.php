<style>
    @media (max-width: 858px) {
        .re-ul {
            width: 55% !important;
            padding-left: 0.5rem;
            padding-top: 10px;

        }


    }

    .navul {
        float: none;
        margin-right: 0;
        padding-top: 5px;
    }
</style>
<nav class="top-nev">
    <input type="checkbox" id="check">
    <div class="nev-div-main">
        <a href="#school" title="School Information">
            <span class="fa-stack">
                <i class="fas fa-school fa-stack-1x"></i>
            </span>
        </a>

        <a href="<?php echo base_url() . 'about-us'; ?>" title="School Information">
            <span class="fa-stack">
                <i class="fas fa-user-tie fa-stack-1x"></i>
            </span>
        </a>

        <!-- <a href="#schoolfeatures" title="School Features">
            <span class="fa-stack">
                <i class="fas fa-info-circle fa-stack-1x"></i>
            </span>
        </a>
        <a href="#basic_parameters" title="Basic Parameters">
            <span class="fa-stack">
                <i class="far fa-newspaper fa-stack-1x"></i>
            </span>
        </a> -->
        <a href="#blogs" title="Blogs">
            <span class="fa-stack">
                <i class="fas fa-blog fa-stack-1x"></i>
            </span>
        </a>
        <a href="#notifications" title="Notifications">
            <span class="fa-stack">
                <i class="fas fa-bell fa-stack-1x"></i>
            </span>
        </a>
        <a href="#events" title="Events">
            <span class="fa-stack">
                <i class="fas fa-calendar-alt fa-stack-1x"></i>
            </span>
        </a>
        <a href="#gallery" title="Gallery">
            <span class="fa-stack">
                <i class="far fa-images fa-stack-1x"></i>
            </span>
        </a>

        <a href="<?php echo base_url() . 'contact-us'; ?>" title="School Information">
            <span class="fa-stack">
                <i class="far fa-envelope fa-stack-1x"></i>
            </span>
        </a>
    </div>
    <label for="check" class="checkbtn">

        <i class="fas fa-bars nev-label-fa"></i>
    </label>
    <label class="logo d-none d-md-block"><a href="#school">
            <img class="img-fluid" src="<?php echo ($this->session->userdata('logo')) ?  SCHOOL_LOGO_PATH .  $this->session->userdata('logo') : SCHOTEST . 'assets/images/website/logo-circle.png'; ?>" alt="logo">

        </a>
    </label>
    <ul class="navul re-ul ">
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="#school">HOME</a>

        </li>
        <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'about-us'; ?>">About Us</a></li>
        <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="#schoolfeatures">Features</a></li>

        <!-- <span class="my-line "></span>
        <li class="nav-ul-li pl-3"><a class="nav-ul-li-a pl-0" href="#basic_parameters">Basic Parameters</a></li> -->

        <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="#events">Events</a></li>
        <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="#blogs">Blogs</a></li>

        <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="#notifications">Notifications</a></li>

        <span class="my-line"></span>
        <li class="nav-ul-li"><a href="<?php echo base_url()?>course" class="nav-ul-li-a" >Course</a></li>
        <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="#gallery">Gallery</a></li>

        <!-- <span class="my-line"></span>
        <li class="nav-ul-li"><a class="nav-ul-li-a" href="<?php echo base_url() . 'contact-us'; ?>">Contact Us</a></li> -->

        <span class="my-line"></span>

        <li class="nav-ul-li dropdown">
                            <a class="nav-ul-li-a dropdown-toggle dropdown-on-hover" data-toggle="" href="#" aria-expanded="true">
                                Mandatory Disclosure
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                             <?php foreach ($cbse_links as $cbse_link) : ?>
                                <a class="dropdown-item" href="<?php echo !empty($cbse_link['link']) ? SCHOTEST . ('assets/uploads/cbse_links/' . $cbse_link['link']) : base_url(NO_IMAGE_PATH); ?>" target="_blank">
                                 <?php echo $cbse_link['title']; ?>
                                </a>
                                  <?php endforeach; ?>
                            </div>
                        </li>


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
