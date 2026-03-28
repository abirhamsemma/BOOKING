$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sInventoryItemId').val(sid);
    $('#sInventoryItemName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rInventoryItemId').val(rid);
    $('#rInventoryItemName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dInventoryItemId').val(idDelete);
    $('#dInventoryItemName').text(nameDelete);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eName = $(this).data('ename');
    var eQuantity = $(this).data('equantity');
    var eDescription = $(this).data('edescription');
    var eNotify = $(this).data('enotify');
    var ePrice = $(this).data('eprice');
    $('#eInventoryItemId').val(eId);
    $('#eInventoryItemName').text(eName);
    $('#eInventoryItemNameVal').val(eName);
    $('#eInventoryQuantityId').val(eQuantity);
    $('#eInventoryPriceId').val(ePrice);
    // $('#eInventoryQuantityId').val(eQuantity);
    $('#eInventoryDescriptionId').val(eDescription);
    $('#eInventoryNotifyId').val(eNotify);
    $('#editModal').modal('show');
});