<style>
    .btn-primary {
        background-color: #002147;
    }

    .btn-info {
        background-color: #002147;
    }
</style>
<!-- Header Starts -->
<!--Start Nav bar -->
<nav class="navbar navbar-inverse navbar-fixed-top pmd-navbar pmd-z-depth" style="background-color:#002147;border-color: #002147;">
    <div class="container-fluid">
        <div class="navbar-header">
            <a data-target="basicSidebar" data-placement="left" data-position="slidepush" id="sidebar" is-open="open" is-open-width="1200" class="btn btn-sm pmd-btn-fab  pmd-btn-flat pmd-ripple-effect pull-left margin-r8 pmd-sidebar-toggle">
                <i class="material-icons md-light">menu</i>
            </a>
            <a href="" class="navbar-brand">
                <?php echo (isset($panel_name)) ? $panel_name : "Admin Panel"; ?>
            </a>
            <a href="<?php echo base_url() ?>" style="top: 14px;left: 18px;text-transform: none;" class="btn pmd-ripple-effect btn-warning ">Go To Home</a>
        </div>
        <div class="dropdown" style="float: right;padding:1rem;cursor:pointer">
            <a class="dropdown-toggle" data-toggle="dropdown">
                <i class="material-icons md-light">settings</i> </button>
                <ul class="dropdown-menu" style="left: -80px;">
                    <li><a href="<?php echo base_url('logout'); ?>">Logout</a></li>
                </ul>
        </div>
        <a style="padding: 0.5rem;" href="<?php
                                            if ($this->session->userdata('level') == STUDENT)
                                                echo base_url('student/principle');
                                            elseif ($this->session->userdata('level') == TEACHER)
                                                echo base_url('teacher/principle');
                                            ?>" id="principle_chat"><i class="material-icons md-light" style="float: right;padding:1rem;cursor:pointer">chat</i></a>
    </div>

</nav>
<!--End Nav bar -->
<!-- Header Ends -->