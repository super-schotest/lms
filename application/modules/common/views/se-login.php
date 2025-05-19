<!doctype html>
<html lang="">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Material Design Login Page with Bootstrap in Free Propeller Material Admin Theme by Propeller.">
    <meta content="width=device-width, initial-scale=1, user-scalable=no" name="viewport">
    <title>Login | Schotest </title>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url() ?>assets/images/favicon.ico">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/css/panel/propeller-admin-compress.css">
</head>

<body class="body-custom">
    <div class="container">
        <?php
        echo $this->session->flashdata('msg');
        ?>
    </div>
    <div class="logincard">
        <div class="pmd-card card-default pmd-z-depth">
            <div class="login-card">
                <?php echo form_open('', ['id' => 'login-form']); ?>
                <div class="pmd-card-title card-header-border text-center">
                    <!--<h1 class="">
                    <img src="<?php /*echo base_url() */ ?>assets/images/logo-circle.png"
                         height="200px" width="200px" alt="Schotest Logo">
                </h1>-->
                </div>

                <div class="pmd-card-body">
                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label for="inputError1" class="control-label pmd-input-group-label">Username</label>
                        <div class="input-group">
                            <div class="input-group-addon"><i class="material-icons md-dark pmd-sm">perm_identity</i>
                            </div>
                            <input type="text" name="username" class="form-control pmd-textfield-floating-label" id="username" required>
                        </div>
                    </div>

                    <div class="form-group pmd-textfield pmd-textfield-floating-label">
                        <label for="inputError1" class="control-label pmd-input-group-label">Password</label>
                        <div class="input-group">
                            <div class="input-group-addon"><i class="material-icons md-dark pmd-sm">lock_outline</i>
                            </div>
                            <input type="password" name="password" class="form-control pmd-textfield-floating-label" id="password" required>
                        </div>
                    </div>
                </div>
                <div class="pmd-card-footer card-footer-no-border card-footer-p16 text-center">
                    <button style="margin-top: 50px" class="btn pmd-ripple-effect btn-primary btn-block ">
                        Login
                    </button>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    <script src="<?php echo base_url(); ?>assets/js/panel/jquery.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/panel/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/panel/propeller.min.js"></script>
</body>

</html>