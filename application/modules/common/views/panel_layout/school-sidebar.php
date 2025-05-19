<!-- Sidebar Starts -->
<div class="pmd-sidebar-overlay"></div>

<!-- Left sidebar -->
<aside id="basicSidebar"
       class="pmd-sidebar  sidebar-default pmd-sidebar-slide-push pmd-sidebar-left pmd-sidebar-open bg-fill-darkblue sidebar-with-icons"
       role="navigation">
    <ul class="nav pmd-sidebar-nav">
        <!-- User info -->
        <li class="dropdown pmd-dropdown pmd-user-info visible-xs visible-md visible-sm visible-lg">
            <a aria-expanded="false" data-toggle="dropdown" class="btn-user dropdown-toggle media" data-sidebar="true"
               aria-expandedhref="javascript:void(0);">
                <div class="media-left">
                    <i class="material-icons md pmd-md">person</i>
                </div>
                <div class="media-body media-middle">
                    <?php if ($this->common->checkLogin(SCHOOL)) {
                        echo $this->session->userdata('name');
                    } ?>
                </div>
                <div class="media-right media-middle"><i class="dic-more-vert dic"></i></div>
            </a>
            <ul class="dropdown-menu">
                <?php if ($this->common->checkLogin(SCHOOL)) { ?>
                    <li><a href="<?php echo base_url() . 'logout'; ?>">Logout</a></li>
                <?php } ?>
            </ul>
        </li><!-- End user info -->
        <?php if ($this->common->checkLogin(SCHOOL)) { // currently else is only defined for the bde panel. ?>
            <li>
                <a href="<?php echo base_url("school-dashboard"); ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Dashboard
                </span>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url() . 'edit-school-info/'.$school_id; ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Edit Basic School Info
                </span>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url() . 'feature-details/'.$school_id; ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Features Of School
                </span>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url() . 'faculty-details/'.$school_id; ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Faculty Of School
                </span>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url() . 'alumni-details/'.$school_id; ?>">
                <span class="media-body">
                    <i class="material-icons md pmd-xs">person</i>
                    Alumni Of School
                </span>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url() . 'rating-info-details/'.$school_id ?>">
                    <span class="media-body">
                        <i class="material-icons md pmd-xs">assignment</i>
                        Rating Info Of School
                    </span>
                </a>
            </li>
        <?php } ?>
    </ul>
</aside><!-- End Left sidebar -->
<!-- Sidebar Ends -->
