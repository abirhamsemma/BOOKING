<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from booking.webestica.com/admin-booking-list.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 16 Nov 2022 15:56:40 GMT -->
<head>
	<title>Booking - Multipurpose Online Booking Theme</title>

    <?= $this->include('company/layouts/asset_link') ?>

    <!-- Page-specific CSS -->
    <?= $this->renderSection('styles') ?>
</head>

<body>

<!-- **************** MAIN CONTENT START **************** -->
<main>
	
	<!-- Sidebar START -->
    <?= $this->include('company/layouts/left_menu') ?>

	<!-- Sidebar END -->
	
	<!-- Page content START -->
	<div class="page-content">
	
		<!-- Top bar START -->
        <?= $this->include('company/layouts/header') ?>

		<!-- Top bar END -->
	
		<!-- Page main content START -->
        <?= $this->renderSection('content') ?>
		<!-- Page main content END -->
	</div>
	<!-- Page content END -->
	
	</main>
<!-- **************** MAIN CONTENT END **************** -->

<?= $this->include('company/layouts/asset_js') ?>


</body>

</html>