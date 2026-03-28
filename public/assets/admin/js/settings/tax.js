$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    var spercent = $(this).data('spercent');
    $('#sTaxId').val(sid);
    $('#sTaxName').text(sname);
    $('#sTaxPercent').text(spercent);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    var rpercent = $(this).data('rpercent');
    $('#rTaxId').val(rid);
    $('#rTaxName').text(rname);
    $('#rTaxPercent').text(rpercent);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    var dpercent = $(this).data('dpercent');
    $('#dTaxId').val(idDelete);
    $('#dTaxName').text(nameDelete);
    $('#dTaxPercent').text(dpercent);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eName = $(this).data('ename');
    var ePercent = $(this).data('epercent');
    $('#eTaxId').val(eId);
    $('#ePercent').val(ePercent);
    $('#eTaxNameVal').val(eName);
    $('#eTaxName').text(eName);
    $('#editModal').modal('show');
});