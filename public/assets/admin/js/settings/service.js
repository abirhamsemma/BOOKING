$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sServiceId').val(sid);
    $('#sServiceName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rServiceId').val(rid);
    $('#rServiceName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dServiceId').val(idDelete);
    $('#dServiceName').text(nameDelete);
    console.log(nameDelete)
    console.log(idDelete)
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eName = $(this).data('ename');
    var eProductType = $(this).data('eproducttype');
    var eInventoryProduct = $(this).data('einventoryproduct');
    var eInventoryProductName = $(this).data('einventoryproductname');
    var eNotInventoryProduct = $(this).data('enotinventoryproduct');
    var eNotInventoryProductName = $(this).data('enotinventoryproductname');
    var eServiceType = $(this).data('eservicetype');
    var ePaymentDescription = $(this).data('epaymentdescription');
    var ePaymentTime = $(this).data('epaymenttime');
    var ePaymentPrice = $(this).data('epaymentprice');
    // alert(ePaymentPrice)
    $('#editProduct').html('');
    //selected
    var activeProducts = ((eInventoryProduct).toString()).split(',');
    var activeProductName = ((eInventoryProductName).toString()).split(',');
    for (var i = 0; i < activeProducts.length; i++) {
        $('#editProduct').append(`<option value="${activeProducts[i]}" selected>${activeProductName[i]}</option>`);
    }
    //not selected
    var inactiveProducts = ((eNotInventoryProduct).toString()).split(',');
    var inactiveProductsProductName = ((eNotInventoryProductName).toString()).split(',');
    for (var i = 0; i < inactiveProducts.length; i++) {
        $('#editProduct').append(`<option value="${inactiveProducts[i]}">${inactiveProductsProductName[i]}</option>`);
    }

    $('#settingServicePaymentId').val(eId);
    $('#settingServicePaymentName').val(eName);
    $('#settingServicePaymentServiceType').val(eServiceType);
    $('#settingServiceProductType').val(eProductType);
    // $('#settingServiceInventoryProducts').val(eInventoryProduct);
    $('#settingServicePrice').val(ePaymentPrice);
    $('#settingServiceMinute').val(ePaymentTime);
    $('#settingServiceDescription').val(ePaymentDescription);
    $('#editModal').modal('show');
});