$('.suspendModal').click(function() {
    var ids = $(this).data('ids');
    var names = $(this).data('names');
    $('#userIds').val(ids);
    $('#userNames').text(names);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idr = $(this).data('idr');
    var namer = $(this).data('namer');
    var reasonr = $(this).data('reasonr');
    $('#agenIdReactivate').val(idr);
    $('#userNameReactivate').text(namer);
    $('#userSuspendReason').text(reasonr);
    $('#reactivateModal').modal('show');
});

$('.changePasswordModal').click(function() {
    var idc = $(this).data('idc');
    var namec = $(this).data('namec');
    $('#userPassResetId').val(idc);
    $('#userPassName').text(namec);
    $('#changePasswordModal').modal('show');
});

$('.editModal').click(function() {
    var ide = $(this).data('ide');
    var name = $(this).data('namee');
    var phone = $(this).data('phonee');
    var email = $(this).data('emaile');
    var address = $(this).data('addresse');
    var contactpersonname = $(this).data('contactpersonnamee');
    var contactpersonphone = $(this).data('contactpersonphonee');
    var lefaydaaccount = $(this).data('lefaydaaccounte');
    console.log(contactpersonname)
    console.log(contactpersonphone)
    var description = $(this).data('descriptione');
    $('#eid').val(ide);
    $('#ename').val(name);
    $('#ephone').val(phone);
    $('#eemail').val(email);
    $('#eaddress').val(address);
    $('#econtactpersonname').val(contactpersonname);
    $('#econtactpersonphone').val(contactpersonphone);
    $('#elefaydaaccount').val(lefaydaaccount);
    $('#edescription').val(description);
    $('#editUserModalUser').modal('show');
});
$('#voucher_company_name').blur(function() {
    if ($('#voucher_company_name').val()) {
        voucher_company_name = $('#voucher_company_name').val();
        $.post(userNameScript, {
            voucher_company_name: voucher_company_name,
        }, function(response) {
            response = JSON.parse(response);
            $('#username').val(response.username);
        });
    }
});