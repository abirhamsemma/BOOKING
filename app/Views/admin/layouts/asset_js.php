<!-- General JS Scripts -->
<script src="<?= base_url('public/assets/admin/bundles/js/app.min.js') ?>" ></script>
<!-- Template JS File -->
<script src="<?= base_url('public/assets/admin/bundles/js/scripts.js') ?>"></script>
<!-- Custom JS File -->
<script src="<?= base_url('public/assets/admin/bundles/js/custom.js') ?>"></script>

<!-- JS Libraies -->
<!-- <script src="<?= base_url() ?>public/assets/admin/bundles/apexcharts/apexcharts.min.js"></script> -->
<!-- Page Specific JS File -->
<!-- <script src="<?= base_url() ?>public/assets/admin/bundles/js/page/index.js"></script> -->
<!-- Template JS File -->

<script>
    $(document).ready(function() {
        $('.parent-container').magnificPopup({
            delegate: 'a', // child items selector, by clicking on it popup will open
            type: 'image',
            gallery: {
                enabled:true
            },
            zoom: {
                enabled: true, // By default it's false, so don't forget to enable it
            },
        });
    });    
</script>
