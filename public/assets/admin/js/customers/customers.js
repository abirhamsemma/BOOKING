$('.suspendModal').click(function() {
    var ids = $(this).data('ids');
    var names = $(this).data('names');
    $('#customersIds').val(ids);
    $('#customersNames').text(names);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idr = $(this).data('idr');
    var namer = $(this).data('namer');
    var reasonr = $(this).data('reasonr');
    var reasondate = $(this).data('reasondate');
    $('#agenIdReactivate').val(idr);
    $('#customersNameReactivate').text(namer);
    $('#customersSuspendReason').text(reasonr);
    $('#customersSuspendDate').text(reasondate);
    $('#reactivateModal').modal('show');
});

$('.completeSchoolModal').click(function() {
    var idc = $(this).data('idcs');
    var namec = $(this).data('namecs');
    var phonec = $(this).data('phonecs');
    var categoryc = $(this).data('categorycs');
    $('#customersCompleteId').val(idc);
    $('#customersCompleteName').text(namec);
    $('#customersCompleteNameText').text(namec);
    $('#customersCompletePhoneText').text(phonec);
    $('#customersCompleteCategoryText').text(categoryc);
    $('#completeSchoolModal').modal('show');
});

$('.editModal').click(function() {
    var ide = $(this).data('ide');
    var firstName = $(this).data('firstname');
    var middleName = $(this).data('middlename');
    var lastName = $(this).data('lastname');
    var customersName = $(this).data('customersname');
    var customersPhone = $(this).data('customersphone');
    var customersRole = $(this).data('customersrole');
    var customersEmail = $(this).data('customersemail');
    // var suspendReason = $(this).data('suspendreason');
    $('#ide').val(ide);
    $('#firstNamecustomers').val(firstName);
    $('#middleNamecustomers').val(middleName);
    $('#lastNamecustomers').val(lastName);
    $('#customersNamecustomers').val(customersName);
    $('#customersPhonecustomers').val(customersPhone);
    $('#customersRolecustomers').text(customersRole);
    $('#selectedRole').val(customersRole);
    $('#customersEmailcustomers').val(customersEmail);
    // $('#suspendReasoncustomers').text(suspendReason);
    $('#editcustomersModalcustomers').modal('show');
});
$('.editVehicleModal').click(function() {
    var eId = $(this).data('eid');
    var eVin = $(this).data('evin');
    var eBrand = $(this).data('ebrand');
    var ePlate = $(this).data('eplate');
    var eEngine = $(this).data('eengine');
    var eThird = $(this).data('ethird');
    var eInsurance = $(this).data('einsurance');
    var eBolo = $(this).data('ebolo');
    var eManufacture = $(this).data('emanufacture');
    
    $('#urlId').text(eId);
    $('#vehicleId').val(eId);
    $('#vehicleVin').val(eVin);
    $('#vehicleManufactureYear').val(eManufacture);
    $('#vehicleBrand').val(eBrand);
    $('#vehiclePlate').val(ePlate);
    $('#vehicleEngine').val(eEngine);
    $('#vehicleThird').val(eThird);
    $('#vehicleInsurance').val(eInsurance);
    $('#vehicleBolo').val(eBolo);
    
    $('#editVehicleModal').modal('show');
});

$('#first_name').blur(function() {
    if ($('#first_name').val()) {
        first_name = $('#first_name').val();
        $.post(customersNameScript, {
            first_name: first_name,
        }, function(response) {
            response = JSON.parse(response);
            $('#customersname').val(response.customersname);
        });
    }
});

$('.editCustomerModal').click(function() {
    $('#editCustomerModal').modal('show');
});