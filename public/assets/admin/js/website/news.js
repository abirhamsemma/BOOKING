$('.suspendModal').click(function() {
    var idSuspend = $(this).data('ids');
    var nameSuspend = $(this).data('names');
    $('#newsId').val(idSuspend);
    $('#newsName').text(nameSuspend);
    $('#suspendModal').modal('show');
});

$('.deleteModal').click(function() {
    var idSuspend = $(this).data('idd');
    var nameSuspend = $(this).data('named');
    $('#newsIdDelete').val(idSuspend);
    $('#newsNameDelete').text(nameSuspend);
    $('#deleteModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idReactivate = $(this).data('idr');
    var nameReactivate = $(this).data('namer');
    var descriptionReactivate = $(this).data('descriptionr');
    $('#newsIdReactivate').val(idReactivate);
    $('#newsNameReactivate').text(nameReactivate);
    $('#newsDescriptionReactivate').text(descriptionReactivate);
    $('#reactivateModal').modal('show');
});

$('.editModal').click(function() {
    var idEdit = $(this).data('ide');
    var nameEdit = $(this).data('namee');
    var descriptionEdit = $(this).data('descriptione');
    $('#newsIdEdit').val(idEdit);
    $('#newsNameEdit').val(nameEdit);
    $('#newsDescriptionEdit').text(descriptionEdit);
    $('#editModal').modal('show');
});