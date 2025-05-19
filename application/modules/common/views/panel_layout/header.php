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
            <a href="http://schotest.com/" style="top: 14px;left: 18px;text-transform: none;" class="btn pmd-ripple-effect btn-warning ">SchoTest</a>
        </div>
    </div>

</nav>
<!--End Nav bar -->
<!-- Header Ends -->