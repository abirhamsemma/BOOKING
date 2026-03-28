$('.basicModal').click(function() {
    var id = $(this).data('id');
    var name = $(this).data('name');
    var amount = $(this).data('amount');
    // console.log(id)
    $('#donationId').val(id);
    $('#donationName').text(name);
    $('#donationAmount').text(amount);
    $('#basicModal').modal('show');
});

$('.addVolunteerModal').click(function() {
    var idv = $(this).data('idv');
    var namev = $(this).data('namev');
    // console.log(id)
    $('#volunteerId').val(idv);
    $('#volunteerName').text(namev);
    $('#addVolunteerModal').modal('show');
});