    <div id="content" class="pmd-content content-area dashboard">
        <div class="container-fluid" style="padding: 3rem;background-color:white">
            <?php echo $this->session->flashdata('msg'); ?>
            <table id="example" class="table table-light table-striped table-bordered table-hover" style="width:100%;">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Status</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) : ?>
                        <tr>
                            <td><?php echo $user['name'] ?></td>
                            <td><?php echo ($user['status']) ? 'Liked' : 'Disliked'; ?></td>
                            <td><?php echo date('h:i:A, d M Y', strtotime($user['time'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example').DataTable();
        });
    </script>