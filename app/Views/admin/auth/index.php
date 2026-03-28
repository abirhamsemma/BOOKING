<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Booking - Login</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/app.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bundles/bootstrap-social/bootstrap-social.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/style.css">
  <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='<?= base_url() ?>public/assets/admin/bundles/img/favicon.ico' />
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <section class="section">
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-6">
                <div class="card-body">
                    <div class="author-box-center">
                      <img alt="image" style="max-width: 100%;" src="<?= base_url() ?>public/assets/admin/bundles/img/logo.png" class="rounded-circle author-box-picture">
                      <div class="clearfix"></div>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                <div class="page-error">
                    
                  <div class="page-inner">
                      <?php if (session()->getFlashdata('success')): ?>
                      <div class="alert alert-success alert-dismissible show fade">
                          <div class="alert-body">
                              <button class="close" data-dismiss="alert">
                                  <span>×</span>
                              </button>
                              <b>Success</b>, <?= session()->getFlashdata('success'); ?>
                          </div>
                      </div>
                      <?php endif; ?>
                      
                      <?php if (session()->getFlashdata('fail')): ?>
                      <div class="alert alert-danger alert-dismissible show fade">
                          <div class="alert-body">
                              <button class="close" data-dismiss="alert">
                                  <span>×</span>
                              </button>
                              <b>Failed</b>, <?= session()->getFlashdata('fail'); ?>
                          </div>
                      </div>
                      <?php endif; ?>
                      
                    <h2>Login</h2>
                    
                    <div class="page-search">
                    <form method="POST" action="<?= site_url('auth') ?>" class="needs-validation" novalidate="">
                      <div class="form-group">
                        <label for="email">Username</label>
                        <input id="text" type="text" class="form-control" name="username" tabindex="1" required autofocus
                               value="<?= $_COOKIE['username'] ?? '' ?>">
                        <div class="invalid-feedback">
                          Please fill in your username
                        </div>
                      </div>
                      <div class="form-group">
                        <div class="d-block">
                          <label for="password" class="control-label">Password</label>
                        </div>
                        <input id="password" type="password" class="form-control" name="password" tabindex="2" required
                               value="<?= $_COOKIE['password'] ?? '' ?>">
                        <div class="invalid-feedback">
                          please fill in your password
                        </div>
                      </div>
                      <div class="form-group">
                        <div class="custom-control custom-checkbox">
                          <input type="checkbox" name="remember" class="custom-control-input" tabindex="3" id="remember-me"
                                <?= isset($_COOKIE['username']) ? 'checked' : '' ?>>
                          <label class="custom-control-label" for="remember-me">Remember Me</label>
                        </div>
                      </div>
                      <div class="form-group">
                        <button type="submit" name="login" class="btn btn-primary btn-lg btn-block" tabindex="4">
                          Login
                        </button>
                      </div>
                      </form>
                      <div class="mt-3">
                        <a href="<?= site_url() ?>">Back to Home</a>
                      </div>
                    </div>
                  </div>
                </div>
                </div>
                <div class="col-md-12">
                  <p>2025 &copy; Copyright Booking | Powered By <a href="https://www.dalloltech.com/">DallolTech PLC</a></p>
                </div>
            </div>
      </div>
    </section>
  </div>
  <!-- General JS Scripts -->
  <script src="<?= base_url() ?>public/assets/admin/bundles/js/app.min.js"></script>
  <!-- JS Libraies -->
  <!-- Page Specific JS File -->
  <!-- Template JS File -->
  <script src="<?= base_url() ?>public/assets/admin/bundles/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="<?= base_url() ?>public/assets/admin/bundles/js/custom.js"></script>
</body>
</html>