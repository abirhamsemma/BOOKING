$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sBrandId').val(sid);
    $('#sBrandName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rBrandId').val(rid);
    $('#rBrandName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dBrandId').val(idDelete);
    $('#dBrandName').text(nameDelete);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eName = $(this).data('ename');
    $('#eBrandId').val(eId);
    $('#eBrandName').text(eName);
    $('#eBrandNameVal').val(eName);
    $('#editModal').modal('show');
});