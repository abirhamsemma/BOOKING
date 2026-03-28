$('.suspendModal').click(function() {
    var id = $(this).data('id');
    var name = $(this).data('name');
    $('#agenId').val(id);
    $('#agentName').text(name);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idReactivate = $(this).data('ids');
    var nameReactivate = $(this).data('names');
    $('#agenIdReactivate').val(idReactivate);
    $('#agentNameReactivate').text(nameReactivate);
    $('#reactivateModal').modal('show');
});

$('.editModal').click(function() {
    var idEdit = $(this).data('ide');
    var nameEdit = $(this).data('description');
    var max = $(this).data('max');
    $('#agenIdEdit').val(idEdit);
    $('#agentNameEdit').text(nameEdit);
    $('#max').val(max);
    $('#editModal').modal('show');
});