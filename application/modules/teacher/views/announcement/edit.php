<div id="content" class="pmd-content content-area dashboard">
    <div class="container-fluid">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="row" id="card-masonry">

            <div class="col-sm-12">
                <div class="component-box">
                    <div class="pmd-card pmd-z-depth pmd-card-custom-view">
                        <div class="card-header">
                            <div class="card-title pmd-card-title">
                                <h2 class="pmd-card-title-text">
                                    Edit Announcement
                                </h2>
                            </div>
                        </div>
                        <div class="card-body pmd-card-body">
                            <?php echo form_open_multipart(); ?>
                            <div class="form-group pmd-textfield">
                                <label for="title">Title *</label>
                                <input type="text" name="title" value="<?php echo set_value('title', $data['title']); ?>" id="title" class="form-control" autofocus required />
                            </div>
                            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                            <div class="form-group">
                                <label for="new_image">Select Image</label>
                                <input type="file" name="image" id="new_image" class="form-control-file" />
                            </div>

                            <div class="form-group">
                                <label for="file">Select File: </label>
                                <input type="file" name="file" id="file" class="form-control-file" />
                                <p class="help-block">Allowed Files are pdf, txt, zip.</p>
                            </div>

                            <div class="form-group" style="margin: 2rem 0rem;">
                                <label for="class">Class</label>
                                <select name="class" class="form-control" style="width: 30%;" id="class" required>
                                    <option value="">Select Class</option>
                                    <option value="1">1st</option>
                                    <option value="2">2nd</option>
                                    <option value="3">3rd</option>
                                    <option value="4">4th</option>
                                    <option value="5">5th</option>
                                    <option value="6">6th</option>
                                    <option value="7">7th</option>
                                    <option value="8">8th</option>
                                    <option value="9">9th</option>
                                    <option value="10">10th</option>
                                    <option value="11">11th</option>
                                    <option value="12">12th</option>
                                </select>
                                <script>
                                    $('#class').val('<?php echo set_value('class', $data['class']) ?>');
                                </script>
                            </div>

                            <div class="form-group" style="margin: 2rem 0rem;">
                                <label for="section">Section</label>
                                <select name="section" class="form-control" style="width: 30%;" id="section" required>
                                    <option value="">Select Section</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="Other">Other</option>
                                </select>
                                <script>
                                    $('#section').val('<?php echo set_value('section', $data['section']) ?>');
                                </script>
                            </div>

                            <div class="form-group pmd-textfield">
                                <label for="short_des">Short Description *</label>
                                <input type="text" name="short_des" value="<?php echo set_value('short_des', $data['short_des']); ?>" id="short_des" class="form-control" autofocus required />
                            </div>

                            <div class="form-group">
                                <label for="description">Description *</label>
                                <textarea name="des" id="description" class="form-control"><?php echo set_value('des', $data['des']); ?></textarea>
                            </div>


                            <div class="form-group" style="margin: 2rem 0rem;">
                                <label for="Publish">Publish</label>
                                <select name="publish" class="form-control" style="width: 30%;" id="Publish" required>
                                    <option value="0">Don't Publish</option>
                                    <option value="1">Publish</option>
                                </select>
                                <script>
                                    $('#Publish').val('<?php echo set_value('publish', $data['publish']) ?>');
                                </script>
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary pmd-ripple-effect">Update</button>
                            </div>

                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        init_tiny();
    });
</script>