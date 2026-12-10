<?php
global $app, $content;

if (!$app) {
	exit();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Propeller_Admin_Dashboard">
    <meta content="width=device-width, initial-scale=1, user-scalable=no" name="viewport">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $app->app_name; ?></title>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $app->domain; ?>/assets/images/home.png">
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/fonts/material-icons/material-icons.css">
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/css/propeller.min.css">
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/js/data-table/media/css/jquery.dataTables.css" />
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/js/datetimepicker/css/bootstrap-datetimepicker.css" />
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/js/datetimepicker/css/pmd-datetimepicker.css" />
	<link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/js/select2/select2.min.css">
	<link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/js/select2/select2-bootstrap.css">
	<link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/js/select2/pmd-select2.css">
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/css/propeller-theme.css" />
    <link rel="stylesheet" href="<?php echo $app->domain; ?>/assets/css/propeller-admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>
<body>
<?php
    if (isset($_SESSION['user'])) {
        // Tampilkan header
?>
    <nav class="navbar navbar-inverse navbar-fixed-top pmd-navbar pmd-z-depth">
        <div class="container-fluid">
            
            <div class="navbar-header">
                <a href="javascript:void(0);" class="btn btn-sm pmd-btn-fab pmd-btn-flat pmd-ripple-effect pull-left margin-r8 pmd-sidebar-toggle"><i class="material-icons">menu</i></a>	
                <a href="<?php echo $app->domain; ?>" class="navbar-brand">
                    <img src="<?php echo $app->domain; ?>/assets/images/home.png" width="40" style="float:left;">
                    <?php echo $app->app_name; ?>
                </a>
            </div>
        </div>
    </nav>
<?php
        
        // Tampilkan menu
?>
    <aside class="pmd-sidebar sidebar-default pmd-sidebar-slide-push pmd-sidebar-left pmd-sidebar-open bg-fill-darkblue sidebar-with-icons" role="navigation">
        <ul class="nav pmd-sidebar-nav">
            <!-- User info -->
            <li class="dropdown pmd-dropdown pmd-user-info visible-xs visible-md visible-sm visible-lg">
                <a aria-expanded="false" data-toggle="dropdown" class="btn-user dropdown-toggle media" data-sidebar="true" aria-expandedhref="javascript:void(0);">
                    <div class="media-left">
                        <img src="<?php echo $app->domain; ?> /assets/images/hjb.png"  height="30" width="30">
                    </div>
                    <div class="media-body media-middle"><?php echo $_SESSION['user']->username; ?></div>
                    <div class="media-right media-middle"><i class="dic-more-vert dic"></i></div>
                </a>
            </li>
            <!-- End user info -->
            <li> 
                <a class="pmd-ripple-effect" href="<?php echo $app->domain; ?>">	
                <i class="media-left media-middle material-icons md-light pmd-sm">dashboard</i> 
                    <span class="media-body">Halaman Utama</span>
                </a> 
            </li>
            <li> 
                <a class="pmd-ripple-effect" href="<?php echo $app->domain; ?>/halamandatakamar">
                    <i class="media-left media-middle material-icons md-light pmd-sm">home</i> 
                    <span class="media-body">Data Kamar</span>
                </a> 
            </li>
            <li> 
                <a style="display:flex" class="pmd-ripple-effect" href="<?php echo $app->domain; ?>/halamandatapenghuni">	
                    <i class="media-left media-middle material-icons md-light pmd-sm">group</i> 
                    <span class="media-body">Data Penghuni</span>
                </a> 
            </li>
            <li> 
                <a style="display:flex" class="pmd-ripple-effect" href="<?php echo $app->domain; ?>/halamanbuattagihan">	
                    <i class="media-left media-middle material-icons md-light pmd-sm">book</i> 
                    <span class="media-body">Buat tagihan</span>
                </a> 
            </li>
            <li> 
                <a style="display:flex" class="pmd-ripple-effect" href="<?php echo $app->domain; ?>/halamandatatagihan">	
                    <i class="media-left media-middle material-icons md-light pmd-sm">event_note</i> 
                    <span class="media-body">Data tagihan</span>
                </a> 
            </li>

            <li> 
                <a style="display:flex" class="pmd-ripple-effect" href="<?php echo $app->domain; ?>/halamanlaporanpembayaran">	
                    <i class="media-left media-middle material-icons md-light pmd-sm">attach_money</i> 
                    <span class="media-body">Laporan Pembayaran</span>
                </a> 
            </li>
            
            <li>
                <a href="<?php echo $app->domain; ?>/HalamanLogin/logout">
                <i class="media-left media-middle ">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0v2z"/>
                <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
                </svg></i>
                <span class="media-body">Logout</span>    
                </a>         
            </li>
            
        </ul>
    </aside>
<?php
    }
?>
    <?php echo $content; ?>
    <script src="<?php echo $app->domain; ?>/js/jquery-1.12.2.min.js"></script>
    <script src="<?php echo $app->domain; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $app->domain; ?>/js/propeller.min.js"></script> 
    <script src="<?php echo $app->domain; ?>/js/data-table/media/js/jquery.dataTables.js"></script>
    <script src="<?php echo $app->domain; ?>/js/datetimepicker/js/moment-with-locales.js"></script>
    <script src="<?php echo $app->domain; ?>/js/datetimepicker/js/bootstrap-datetimepicker.js"></script>
	<script src="<?php echo $app->domain; ?>/js/select2/js/select2.full.js"></script>
	<script src="<?php echo $app->domain; ?>/js/select2/js/pmd-select2.js"></script>
</body>
</html>