<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | PT Maju Jaya</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            background: url('<?= base_url('assets/img/bg.jpeg') ?>') no-repeat center center fixed;
            background-size: cover;
        }
        .overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }
        .container {
            position: relative;
            z-index: 1;
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .left-panel {
            background: rgba(255, 193, 7, 0.90); /* kuning terang */
            border-radius: 5px 0 0 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px;
        }
        .btn-primary {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #212529 !important;
        }
        .btn-primary:hover {
            background-color: #e0a800 !important;
            border-color: #e0a800 !important;
        }
</style>
</head>
<body>

<div class="overlay"></div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <!-- Panel Kiri -->
                        <div class="col-lg-6 d-none d-lg-block left-panel">
                            <div class="text-white text-center">
                                <i class="fas fa-tv fa-5x mb-4"></i>
                                <h4 class="font-weight-bold">PT Maju Jaya</h4>
                                <p>Sistem Sales Order</p>
                            </div>
                        </div>

                        <!-- Panel Kanan (Form Login) -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center mb-4">
                                    <h1 class="h4 text-gray-900">Selamat Datang!</h1>
                                </div>

                                <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger">
                                    <?= $this->session->flashdata('error') ?>
                                </div>
                                <?php endif; ?>

                                <form method="POST" action="<?= base_url('auth/login') ?>">
                                    <div class="form-group">
                                        <input type="text" name="username"
                                               class="form-control form-control-user"
                                               placeholder="Username" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password"
                                               class="form-control form-control-user"
                                               placeholder="Password" required>
                                    </div>
                                    <input type="hidden" name="submit" value="1">
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                                    </button>
                                </form>

                                <hr>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>