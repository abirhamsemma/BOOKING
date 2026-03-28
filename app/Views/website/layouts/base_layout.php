<!DOCTYPE html>
<html lang="en">

<head>
	<title>Booking - Multipurpose Online Booking</title>

    <?= $this->include('website/layouts/asset_link') ?>
    
    <!-- Page-specific CSS -->
    <?= $this->renderSection('styles') ?>

</head>

<body class="has-navbar-mobile">

    <!-- Header -->
    <?= $this->include('website/layouts/header') ?>

<!-- **************** MAIN CONTENT START **************** -->
<main>
    <?= $this->renderSection('content') ?>
</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- =======================
Footer START -->
<?= $this->include('website/layouts/footer') ?>

<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"></div>

<?= $this->include('website/layouts/asset_js') ?>



</body>

</html>