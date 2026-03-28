$('.morningAttendanceModal').click(function() {
    var idm = $(this).data('idm');
    var namem = $(this).data('namem');
    $('#userMorningId').val(idm);
    $('#userMorningName').text(namem);
    $('#morningAttendanceModal').modal('show');
});

$('.afternoonAttendanceModal').click(function() {
    var ida = $(this).data('ida');
    var namea = $(this).data('namea');
    $('#userAfternoonId').val(ida);
    $('#userAfternoonName').text(namea);
    $('#afternoonAttendanceModal').modal('show');
});