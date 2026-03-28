$('.suspendModal').click(function() {
    var idSuspend = $(this).data('ids');
    var nameSuspend = $(this).data('names');
    $('#serviceId').val(idSuspend);
    $('#serviceName').text(nameSuspend);
    $('#suspendModal').modal('show');
});

$('.deleteModal').click(function() {
    var idSuspend = $(this).data('idd');
    var nameSuspend = $(this).data('named');
    $('#serviceIdDelete').val(idSuspend);
    $('#serviceNameDelete').text(nameSuspend);
    $('#deleteModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idReactivate = $(this).data('idr');
    var nameReactivate = $(this).data('namer');
    var descriptionReactivate = $(this).data('descriptionr');
    $('#serviceIdReactivate').val(idReactivate);
    $('#serviceNameReactivate').text(nameReactivate);
    $('#serviceDescriptionReactivate').text(descriptionReactivate);
    $('#reactivateModal').modal('show');
});

$('.editModal').click(function() {
    var idEdit = $(this).data('ide');
    var nameEdit = $(this).data('namee');
    var descriptionEdit = $(this).data('descriptione');
    $('#serviceIdEdit').val(idEdit);
    $('#serviceNameEdit').val(nameEdit);
    $('#serviceDescriptionEdit').text(descriptionEdit);
    $('#editModal').modal('show');
});