// assets/admin/js/users/users.js

$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Modal event handlers
    $('.suspendModal').click(function() {
        var ids = $(this).data('ids');
        var names = $(this).data('names');
        console.log('Suspend clicked:', ids, names);
        $('#userIds').val(ids);
        $('#userNames').text(names);
        $('#suspendModal').modal('show');
    });

    $('.reactivateModal').click(function() {
        var idr = $(this).data('idr');
        var namer = $(this).data('namer');
        var reasonr = $(this).data('reasonr');
        console.log('Reactivate clicked:', idr, namer);
        $('#agenIdReactivate').val(idr);
        $('#userNameReactivate').text(namer);
        $('#userSuspendReason').val(reasonr || 'No reason provided');
        $('#reactivateModal').modal('show');
    });

    $('.changePasswordModal').click(function() {
        var idc = $(this).data('idc');
        var namec = $(this).data('namec');
        console.log('Change Password clicked:', idc, namec);
        $('#userPassResetId').val(idc);
        $('#userPassName').text(namec);
        $('#changePasswordModal').modal('show');
    });

    $('.editModal').click(function() {
        var ide = $(this).data('ide');
        var firstName = $(this).data('firstname');
        var middleName = $(this).data('middlename');
        var lastName = $(this).data('lastname');
        var userName = $(this).data('username');
        var userPhone = $(this).data('userphone');
        var userRole = $(this).data('userrole');
        var userBranch = $(this).data('userbranch');
        var userEmail = $(this).data('useremail');
        var userCompanyId = $(this).data('usercompanyid');
        
        console.log('Edit clicked:', ide, firstName);
        
        $('#ide').val(ide);
        $('#firstNameUser').val(firstName);
        $('#middleNameUser').val(middleName);
        $('#lastNameUser').val(lastName);
        $('#userNameUser').val(userName);
        $('#userPhoneUser').val(userPhone);
        $('#selectedBranch').val(userBranch);
        $('#selectedRole').val(userRole);
        $('#userEmailUser').val(userEmail);
        $('#userIdNumber').val(userCompanyId);
        $('#editUserModalUser').modal('show');
    });

    $('#first_name').blur(function() {
        if ($('#first_name').val()) {
            first_name = $('#first_name').val();
            $.post(userNameScript, {
                first_name: first_name,
            }, function(response) {
                response = JSON.parse(response);
                $('#username').val(response.username);
            });
        }
    });
});