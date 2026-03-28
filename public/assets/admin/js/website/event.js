$('.suspendModal').click(function() {
    var idSuspend = $(this).data('ids');
    var nameSuspend = $(this).data('names');
    $('#eventId').val(idSuspend);
    $('#eventName').text(nameSuspend);
    $('#suspendModal').modal('show');
});

$('.deleteModal').click(function() {
    var idSuspend = $(this).data('idd');
    var nameSuspend = $(this).data('named');
    $('#eventIdDelete').val(idSuspend);
    $('#eventNameDelete').text(nameSuspend);
    $('#deleteModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idReactivate = $(this).data('idr');
    var nameReactivate = $(this).data('namer');
    var descriptionReactivate = $(this).data('descriptionr');
    $('#eventIdReactivate').val(idReactivate);
    $('#eventNameReactivate').text(nameReactivate);
    $('#eventDescriptionReactivate').text(descriptionReactivate);
    $('#reactivateModal').modal('show');
});

$('.editModal').click(function() {
    var idEdit = $(this).data('ide');
    var nameEdit = $(this).data('namee');
    var descriptionEdit = $(this).data('descriptione');
    var startdateEdit = $(this).data('startdate');
    var enddateEdit = $(this).data('enddate');
    $('#eventIdEdit').val(idEdit);
    $('#eventNameEdit').val(nameEdit);
    $('#eventDescriptionEdit').text(descriptionEdit);
    // $('#eventStartEdit').val(startdateEdit);
    $('#eventStartEdit').val(startdateEdit);
    $('#eventEndEdit').val(enddateEdit);
    $('#editModal').modal('show');
});