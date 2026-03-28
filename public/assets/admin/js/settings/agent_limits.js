$('.suspendModal').click(function() {
    var id = $(this).data('id');
    var name = $(this).data('name');
    $('#agenId').val(id);
    $('#agentName').text(name);
    $('#suspendModal').modal('show');
});

$('.editModal').click(function() {
    var agentId = $(this).data('ids');
    var names = $(this).data('names');
    var minReactivate = $(this).data('min');
    var maxReactivate = $(this).data('max');
    $('#agentId').val(agentId);
    $('#names').text(names);
    $('#agentMin').val(minReactivate);
    $('#agentMax').val(maxReactivate);
    $('#editModal').modal('show');
});