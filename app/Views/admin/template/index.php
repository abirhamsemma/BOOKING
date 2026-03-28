<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Dashboard</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__))); ?>
    <?php require_once(__ROOT__.'/include/asset_link.php'); ?> 
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>

      <!-- page header -->
      <?php require_once(__ROOT__.'/include/header.php'); ?> 
      
      <?php require_once(__ROOT__.'/include/left_menu.php'); ?> 

      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="row ">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
            </div>
          </div>
        </section>
      </div>
      <!-- footer links -->
      <?php require_once(__ROOT__.'/include/footer.php'); ?> 
      
    </div>
</div>

<!-- scripts customized as one -->
  <?php require_once(__ROOT__.'/include/asset_js.php'); ?> 

</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>