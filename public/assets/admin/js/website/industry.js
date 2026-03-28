$('.suspendModal').click(function() {
    var idSuspend = $(this).data('ids');
    var nameSuspend = $(this).data('names');
    $('#industryId').val(idSuspend);
    $('#industryName').text(nameSuspend);
    $('#suspendModal').modal('show');
});

$('.deleteModal').click(function() {
    var idSuspend = $(this).data('idd');
    var nameSuspend = $(this).data('named');
    $('#industryIdDelete').val(idSuspend);
    $('#industryNameDelete').text(nameSuspend);
    $('#deleteModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idReactivate = $(this).data('idr');
    var nameReactivate = $(this).data('namer');
    $('#industryIdReactivate').val(idReactivate);
    $('#industryNameReactivate').text(nameReactivate);
    $('#reactivateModal').modal('show');
});

$('.editModal').click(function() {
    var idEdit = $(this).data('ide');
    var nameEdit = $(this).data('namee');
    $('#industryIdEdit').val(idEdit);
    $('#industryNameEdit').val(nameEdit);
    $('#editModal').modal('show');
});