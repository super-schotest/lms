<!doctype html>
<html lang="en">

<head>
    <script>
        parent.document.head.insertAdjacentHTML('afterbegin',
            '<meta dataa-test="aaaaaaaaaaaaaaaaaaaaaaaaa" name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">'
        );
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Scholarship in India, Scholars of India, Scholarship -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/images/favicon.ico">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/bootstrap-reboot.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/lightgallery.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/all.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/style.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/rangeslider.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/comments.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/website/school_info/mystyle.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.css">

    <?php if (!$this->uri->segment(1) == 'school-registration' || !$this->uri->segment(1) == 'student-registration' || !$this->uri->segment(1) == 'user-registration') : ?>
        <!-- ShareThis BEGIN -->
        <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=5f19bf44393df90012ef1b66&product=sticky-share-buttons" async="async"></script>
        <script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5f19bf44393df90012ef1b66' async='async'>
        </script>
        <!-- ShareThis END -->
    <?php endif; ?>
    <!--manifest.json'>-->
    <script src="<?php echo base_url(); ?>assets/js/website/jquery-3.3.1.min.js"></script>

    <meta name="google-signin-client_id" content="123616784765-8dcr3m39dupc0oi04a52uf5to4mq4o59.apps.googleusercontent.com">
    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $description; ?>">
    <meta name="keywords" content="<?php echo $keywords ?>">


    <!-- Global site tag (gtag.js) - Google Analytics -->
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PBKZXBG');
    </script>
    <!-- End Google Tag Manager -->

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-144214353-1');
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        .navbar-logo {
            top: 1.5rem !important;
        }

        .navbar-logo img {
            width: 60% !important;
        }

        .modal-content {
            background-color: #fff !important;
        }
    </style>
    <!-- Facebook Pixel Code -->
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '627634327949220');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=627634327949220&ev=PageView&noscript=1" /></noscript>
    <!-- End Facebook Pixel Code -->
</head>

<body>
    <?php if (!$this->session->flashdata('user_reg') && !$this->session->flashdata('student_reg')) :
        $this->load->view('modal');
    endif; ?>
