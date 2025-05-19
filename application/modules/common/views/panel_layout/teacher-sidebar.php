<!-- Sidebar Starts -->
<div class="pmd-sidebar-overlay"></div>

<!-- Left sidebar -->
<aside id="basicSidebar" class="pmd-sidebar  sidebar-default pmd-sidebar-slide-push pmd-sidebar-left pmd-sidebar-open bg-fill-darkblue sidebar-with-icons" role="navigation">
    <ul class="nav pmd-sidebar-nav">
        <!-- User info -->
        <li class="dropdown pmd-dropdown pmd-user-info visible-xs visible-md visible-sm visible-lg">
            <a aria-expanded="false" data-toggle="dropdown" class="btn-user dropdown-toggle media" data-sidebar="true" aria-expandedhref="javascript:void(0);">
                <div class="media-left">
                    <i class="material-icons md pmd-md">person</i>
                </div>
                <div class="media-body media-middle">
                    <?php
                    echo $this->session->userdata('name');
                    ?>
                </div>
                <div class="media-right media-middle"><i class="dic-more-vert dic"></i></div>
            </a>
            <ul class="dropdown-menu">

                <li><a href="<?php echo base_url() . 'teacher-dashboard'; ?>">Profile</a></li>
                <li><a href="<?php echo base_url() . 'logout'; ?>">Logout</a></li>
            </ul>
        </li><!-- End user info -->
        <li class="dropdown pmd-dropdown pmd-user-info visible-xs visible-md visible-sm visible-lg">
            <a aria-expanded="false" data-toggle="dropdown" class="btn-user dropdown-toggle media" data-sidebar="true" aria-expandedhref="javascript:void(0);">
                <div class="media-left">
                    <i class="material-icons md pmd-md">person</i>
                </div>
                <div class="media-body media-middle">
                    Students
                </div>
                <div class="media-right media-middle"><i class="dic-more-vert dic"></i></div>
            </a>
            <ul class="dropdown-menu">
                <li><a href="<?php echo base_url("teacher/students/class/5"); ?>">5th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/6"); ?>">6th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/7"); ?>">7th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/8"); ?>">8th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/8"); ?>">8th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/9"); ?>">9th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/10"); ?>">10th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/11"); ?>">11th</a></li>
                <li><a href="<?php echo base_url("teacher/students/class/12"); ?>">12th</a></li>
            </ul>
        </li><!-- End user info -->

        <li>
            <a href="<?php echo base_url("teacher-liked-blogs/all/0"); ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Liked Blogs
                </span>
            </a>
        </li>

        <li>
            <a href="<?php echo base_url("teacher-announcement/all/0"); ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Announcements
                </span>
            </a>
        </li>
    </ul>
</aside><!-- End Left sidebar -->
<!-- Sidebar Ends -->