<div id="content" class="pmd-content content-area dashboard">
    <div class="container-fluid">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="row" id="card-masonry">

            <div class="col-sm-12">
                <div class="component-box">
                    <div class="pmd-card pmd-z-depth pmd-card-custom-view">
                        <div class="card-header">
                            <div class="card-title pmd-card-title">
                                <div class="col-sm-12 col-md-6">
                                    <h2 class="pmd-card-title-text">
                                        All Liked/Disliked Blogs
                                    </h2>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table pmd-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Title</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                            <th>View Blog</th>
                                            <th>Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        foreach ($blogs as $blog) { ?>
                                            <tr data-title="<?php echo $blog['title']; ?>" data-id="<?php echo $blog['id']; ?>" data-type="<?php echo $blog['school_type']; ?>" data-email="<?php echo $blog['email']; ?>" data-image="<?php echo base_url(SCHOOL_PATH . $blog['image']); ?>" data-state="<?php echo $blog['state']; ?>">
                                                <td><?php echo $i + 1; ?></td>
                                                <td><?php echo $blog['title']; ?></td>
                                                <td> <?php echo date('h:i A, d M Y', strtotime($blog['time'])); ?></td>
                                                <td>
                                                    <?php echo ($blog['status'] == 1)? 'Liked' : 'Disliked'; ?>
                                                </td>
                                                <td><a target="_blank" href="<?php echo base_url('blog-details/' . $blog['id']) ?>" class="btn btn-warning">View Blog</a></td>
                                                <td>
                                                    <a href="<?php echo base_url("su-liked-schools/delete/" . $blog['id']) ?>" class="btn btn-sm pmd-btn-flat pmd-btn-fab pmd-ripple-effect">
                                                        <i class="material-icons md-dark pmd-sm">delete_forever</i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                            $i++;
                                        } ?>
                                    </tbody>
                                </table>
                                <?php echo $pagination; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>