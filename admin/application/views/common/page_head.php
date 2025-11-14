<!DOCTYPE html>
<html lang="en">
        <head>
            <title>Y4D Admin</title>
            <meta charset="utf-8">
            <meta content="ie=edge" http-equiv="x-ua-compatible">
            <meta content="Santosh Badal" name="author">
            <meta content="width=device-width, initial-scale=1" name="viewport">
            <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/img/favicon.png" type="image/x-icon">
            <!-- <link href="http://fast.fonts.net/cssapi/487b73f1-c2d1-43db-8526-db577e4c822b.css" rel="stylesheet" type="text/css"> -->
            <link href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.dataTables.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/bower_components/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/simple-line-icons/css/simple-line-icons.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/themefy/themify-icons.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/font-awesome/css/font-awesome.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/feather/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/picons-thin/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/dripicons/webfont.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/eightyshades/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/entypo/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/foundation-icon-font/foundation-icons.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/metrize-icons/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/picons-social/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/batch-icons/style.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/typicons/typicons.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/icon_fonts_assets/weather-icons/css/weather-icons.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/css/ladda.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/css/main.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/css/pnotify.custom.min.css" rel="stylesheet">
            <link href="<?php echo base_url(); ?>assets/css/pretty-checkbox.min.css" rel="stylesheet">
            <?php
            if (isset($subview) && $subview != '') {
                $subviewPathArray = explode('/', $subview);
                if (!empty($subviewPathArray)) {
                    if (isset($subviewPathArray[0]) && $subviewPathArray[0] != '') {
                        $subviewPathArray[0] = strtolower($subviewPathArray[0]);
                        $this->load->view($subviewPathArray[0] . '/css_view');
                    }
                }
            } ?>
            <script type="text/javascript">
                var base_url='<?php echo base_url(); ?>';
            </script>
        </head>
        <body <?php if (isset($subview) && $subview == 'auth/login_view' || $subview == 'auth/resetpassword_view' || $subview == 'auth/forgotpassword_view' || $subview == 'auth/updatepassword_view') {echo 'class="auth-wrapper"';} else {echo 'class="full-screen with-content-panel menu-position-side menu-side-left"';}?>>
            <div <?php if (isset($subview) && $subview == 'auth/login_view' || $subview == 'auth/resetpassword_view' || $subview == 'auth/forgotpassword_view' || $subview == 'auth/updatepassword_view') {echo 'class="all-wrapper menu-side with-pattern"';} else {echo 'class="all-wrapper with-side-panel solid-bg-all"';}?>>
                <?php if (isset($subview) && $subview != 'auth/login_view' && $subview != 'auth/resetpassword_view' && $subview != 'auth/forgotpassword_view' && $subview != 'auth/updatepassword_view') {?>
                <?php }?>