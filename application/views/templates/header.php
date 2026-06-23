<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?> | PT Maju Jaya</title>
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">

<style>
    /* Sidebar kuning */
    .sidebar .nav-item .nav-link {
        color: #212529 !important;
    }
    .sidebar .nav-item .nav-link:hover {
        color: #000 !important;
        background: rgba(0,0,0,0.1);
    }
    .sidebar .nav-item.active .nav-link {
        color: #000 !important;
        font-weight: bold;
    }
    .sidebar-brand {
        background: rgba(0,0,0,0.15) !important;
    }
    .sidebar-brand-text, .sidebar-brand-icon {
        color: #212529 !important;
    }
    .sidebar-heading {
        color: #5a4000 !important;
        font-weight: bold;
    }
    .sidebar-divider {
        border-top-color: rgba(0,0,0,0.2) !important;
    }
    /* Topbar & button */
    .btn-primary {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: #212529 !important;
    }
    .btn-primary:hover {
        background-color: #e0a800 !important;
        border-color: #e0a800 !important;
    }
    /* Badge */
    .badge-primary {
        background-color: #ffc107 !important;
        color: #212529 !important;
    }
    /* Topbar active */
    .topbar {
        border-bottom: 3px solid #ffc107;
    }
</style>
</head>
<body id="page-top">
<div id="wrapper">

<!-- SIDEBAR -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background: linear-gradient(180deg, #ffc107 0%, #e0a800 100%);">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('index.php/dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-laptop"></i>
        </div>
        <div class="sidebar-brand-text mx-3">PT Maju Jaya</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('index.php/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Menu Admin -->
    <?php if ($this->session->userdata('role') == 'admin'): ?>
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Master Data</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('index.php/produk') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Produk</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('index.php/pelanggan') ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Pelanggan</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Menu Sales & Admin -->
    <?php if (in_array($this->session->userdata('role'), ['admin', 'sales'])): ?>
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Transaksi</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('SalesOrder') ?>">
            <i class="fas fa-fw fa-file-invoice"></i>
            <span>Sales Order</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Menu Admin & Manager -->
    <?php if (in_array($this->session->userdata('role'), ['admin', 'manager'])): ?>
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Laporan</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('index.php/laporan') ?>">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Laporan Penjualan</span>
        </a>
    </li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- END SIDEBAR -->

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<!-- TOPBAR -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" 
               role="button" data-toggle="dropdown">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    <?= $this->session->userdata('nama') ?>
                    <span class="badge badge-primary ml-1">
                        <?= strtoupper($this->session->userdata('role')) ?>
                    </span>
                </span>
                <i class="fas fa-user-circle fa-fw fa-lg"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                <div class="dropdown-item">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    <?= $this->session->userdata('nama') ?>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?= base_url('index.php/auth/logout') ?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                    Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
<!-- END TOPBAR -->

<div class="container-fluid">

<!-- Flash Message -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle mr-2"></i>
    <?= $this->session->flashdata('success') ?>
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle mr-2"></i>
    <?= $this->session->flashdata('error') ?>
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>