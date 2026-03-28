$('.suspendModal').click(function() {
    var ids = $(this).data('ids');
    var names = $(this).data('names');
    $('#employeesIds').val(ids);
    $('#employeesNames').text(names);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idr = $(this).data('idr');
    var namer = $(this).data('namer');
    var reasonr = $(this).data('reasonr');
    var reasondate = $(this).data('reasondate');
    $('#agenIdReactivate').val(idr);
    $('#employeesNameReactivate').text(namer);
    $('#employeesSuspendReason').text(reasonr);
    $('#employeesSuspendDate').text(reasondate);
    $('#reactivateModal').modal('show');
});

$('.completeSchoolModal').click(function() {
    var idc = $(this).data('idcs');
    var namec = $(this).data('namecs');
    var phonec = $(this).data('phonecs');
    var categoryc = $(this).data('categorycs');
    $('#employeesCompleteId').val(idc);
    $('#employeesCompleteName').text(namec);
    $('#employeesCompleteNameText').text(namec);
    $('#employeesCompletePhoneText').text(phonec);
    $('#employeesCompleteCategoryText').text(categoryc);
    $('#completeSchoolModal').modal('show');
});

$('.editModal').click(function() {
    var ide = $(this).data('ide');
    var firstName = $(this).data('firstname');
    var middleName = $(this).data('middlename');
    var lastName = $(this).data('lastname');
    var employeesName = $(this).data('employeesname');
    var employeesPhone = $(this).data('employeesphone');
    var employeesRole = $(this).data('employeesrole');
    var employeesEmail = $(this).data('employeesemail');
    // var suspendReason = $(this).data('suspendreason');
    $('#ide').val(ide);
    $('#firstNameemployees').val(firstName);
    $('#middleNameemployees').val(middleName);
    $('#lastNameemployees').val(lastName);
    $('#employeesNameemployees').val(employeesName);
    $('#employeesPhoneemployees').val(employeesPhone);
    $('#employeesRoleemployees').text(employeesRole);
    $('#selectedRole').val(employeesRole);
    $('#employeesEmailemployees').val(employeesEmail);
    // $('#suspendReasonemployees').text(suspendReason);
    $('#editemployeesModalemployees').modal('show');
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
        $.post(employeesNameScript, {
            first_name: first_name,
        }, function(response) {
            response = JSON.parse(response);
            $('#employeesname').val(response.employeesname);
        });
    }
});

$('.editCustomerModal').click(function() {
    $('#editCustomerModal').modal('show');
});