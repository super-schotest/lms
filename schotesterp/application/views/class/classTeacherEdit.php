<?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-mortar-board"></i> <?php echo $this->lang->line('academics'); ?>
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php if ($this->rbac->hasPrivilege('assign_class_teacher', 'can_add')) { ?>
                <div class="col-md-4">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('assign_class_teacher'); ?></h3>
                        </div>
                        <form id="form1" action="<?php echo base_url() ?>admin/teacher/<?php echo isset($class_id) && isset($section_id) ? 'update_class_teacher/'.$class_id.'/'.$section_id : 'assign_class_teacher'; ?>" method="post" accept-charset="utf-8">
                            <div class="box-body">
                                <?php if ($this->session->flashdata('msg')) { ?>
                                    <?php echo $this->session->flashdata('msg'); ?>
                                <?php } ?>
                                <?php if (isset($error_message)) { ?>
                                    <div class='alert alert-danger'><?php echo $error_message; ?></div>
                                <?php } ?>
                                <?php echo $this->customlib->getCSRF(); ?>
                                <div class="form-group">
                                    <label for="class_id"><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                    <select class="form-control" name="class" id="class_id">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php foreach ($classlist as $class) { ?>
                                            <option value="<?php echo $class['id']; ?>" <?php echo set_select('class', $class['id'], ($class['id'] == $class_id)); ?>><?php echo $class['class']; ?></option>
                                        <?php } ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="section_id"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                    <select class="form-control" id="section_id" name="section">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('section'); ?></span>
                                </div>

                               <div class="form-group">
    <label for="teachers">
        <?php echo $this->lang->line('class_teacher'); ?>
    </label>
    <small class="req"> *</small>

    <?php foreach ($teacherlist as $tvalue) { ?>
        <div class="radio">
            <label>
                <input type="radio" name="teacher" value="<?php echo $tvalue['id']; ?>" 
                       <?php echo ($tvalue['id'] == $assigned_teacher_ids[0]) ? 'checked' : ''; ?>>
                <?php echo $tvalue['name'] . ' ' . $tvalue['surname'] . ' (' . $tvalue['employee_id'] . ')'; ?>
            </label>
        </div>
    <?php } ?>

    <span class="text-danger">
        <?php echo form_error('teacher'); ?>
    </span>
</div>

                            </div>
                            <div class="box-footer">
                                <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php } ?>
            <div class="col-md-<?php echo $this->rbac->hasPrivilege('assign_class_teacher', 'can_add') ? '8' : '12'; ?>">
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><?php echo $this->lang->line('class_teacher_list'); ?></h3>
                        <div class="box-tools pull-right"></div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive mailbox-messages">
                            <div class="download_label"><?php echo $this->lang->line('class_teacher_list'); ?></div>
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('class'); ?></th>
                                        <th><?php echo $this->lang->line('section'); ?></th>
                                        <th><?php echo $this->lang->line('class_teacher'); ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0; foreach ($assignteacherlist as $teacher) { ?>
                                        <tr>
                                            <td class="mailbox-name"><?php echo $teacher['class']; ?></td>
                                            <td><?php echo $teacher['section']; ?></td>
                                            <td>
                                                <?php foreach ($tlist[$i] as $tsvalue) { ?>
                                                    <?php echo $tsvalue['name'] . ' ' . $tsvalue['surname'] . ' (' . $tsvalue['employee_id'] . ')<br/>'; ?>
                                                    <input type="hidden" name="teacherid[]" value="<?php echo $tsvalue['id']; ?>">
                                                <?php } ?>
                                            </td>
                                            <td class="mailbox-date pull-right">
                                                <?php if ($this->rbac->hasPrivilege('assign_class_teacher', 'can_edit')) { ?>
                                                    <a href="<?php echo base_url(); ?>admin/teacher/update_class_teacher/<?php echo $teacher['class_id']; ?>/<?php echo $teacher['section_id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                <?php } ?>
                                                <?php if ($this->rbac->hasPrivilege('assign_class_teacher', 'can_delete')) { ?>
                                                    <a href="<?php echo base_url(); ?>admin/teacher/classteacherdelete/<?php echo $teacher['class_id']; ?>/<?php echo $teacher['section_id']; ?>" class="btn btn-default btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm'); ?>');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <?php $i++; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12"></div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function getSectionByClass(class_id, section_id) {
        if (class_id !== '') {
            $('#section_id').html('');
            var base_url = '<?php echo base_url(); ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: 'GET',
                url: base_url + 'sections/getByClass',
                data: { 'class_id': class_id },
                dataType: 'json',
                success: function(data) {
                    $.each(data, function(i, obj) {
                        var sel = (section_id == obj.section_id) ? 'selected' : '';
                        div_data += '<option value="' + obj.section_id + '" ' + sel + '>' + obj.section + '</option>';
                    });
                    $('#section_id').html(div_data);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                }
            });
        }
    }

    $(document).ready(function() {
        var class_id = '<?php echo isset($class_id) ? $class_id : ''; ?>';
        var section_id = '<?php echo isset($section_id) ? $section_id : ''; ?>';
        
        if (class_id !== '' && section_id !== '') {
            getSectionByClass(class_id, section_id);
        }

        $(document).on('change', '#class_id', function() {
            $('#section_id').html('');
            var class_id = $(this).val();
            var base_url = '<?php echo base_url(); ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: 'GET',
                url: base_url + 'sections/getByClass',
                data: { 'class_id': class_id },
                dataType: 'json',
                success: function(data) {
                    $.each(data, function(i, obj) {
                        div_data += '<option value="' + obj.section_id + '">' + obj.section + '</option>';
                    });
                    $('#section_id').html(div_data);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                }
            });
        });
    });
</script>