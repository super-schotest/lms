<ul class="sessionul fixedmenu" >
    <?php
    if ($this->rbac->hasPrivilege('quick_session_change', 'can_view')) {
        ?>
        <li class="removehover">
            <a data-toggle="modal" data-target="#sessionModal" style="color:black"><?php echo $this->lang->line('current_session') . ": " . $this->setting_model->getCurrentSessionName(); ?><i class="fa fa-pencil pull-right"></i></a>


        </li>
    <?php } ?>
    <li class="dropdown">
        <a class="dropdown-toggle drop5" data-toggle="dropdown" href="#" aria-expanded="false" style="color:black">
            <?php echo $this->lang->line('quick_links'); ?> <span class="glyphicon glyphicon-th pull-right"></span>
        </a>

    </li>
</ul>
