$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sInventorytypeId').val(sid);
    $('#sInventorytypeName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rInventorytypeId').val(rid);
    $('#rInventorytypeName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dInventorytypeId').val(idDelete);
    $('#dInventorytypeName').text(nameDelete);
    console.log(nameDelete)
    console.log(idDelete)
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eName = $(this).data('ename');
    $('#eInventorytypeId').val(eId);
    $('#eInventorytypeName').text(eName);
    $('#eInventorytypeNameVal').val(eName);
    $('#editModal').modal('show');
});