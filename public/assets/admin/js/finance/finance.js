$('.paymentModal').click(function() {

    var id = $(this).data('id');
    var amount = $(this).data('amount');
    var duration = $(this).data('duration');
    var service = $(this).data('service');
    var name = $(this).data('name');
    var phone = $(this).data('phone');
    var vin = $(this).data('vin');
    var vinfo = $(this).data('vinfo');

    $('#orderId').val(id);
    $('#financeAmount').text(amount);
    $('#financeDuration').text(duration);
    $('#financeServices').text(service);
    $('#financeCustomerName').text(name);
    $('#financeCustomerPhone').text(phone);
    $('#financeVIN').text(vin);
    $('#financeVehicleInfo').text(vinfo);
    $('#paymentModal').modal('show');

});

$(document).ready(function(){
    $('#paymentMethod').on('change', function() {
        if ( this.value == 'cash') {
            $(".imagePhoto").hide();
            $("#bank_payment_button").hide().prop('required',false);
        } else {
            $(".imagePhoto").show();
            $("#bank_payment_button").show().prop('required',true);
      }
    });
});

$('.viewFinanceModal').click(function() {
    var idr = $(this).data('idv');
    var namesr = $(this).data('namev');
    $('#financePassResetId').val(idr);
    $('#financePassName').text(namesr);
    $('#viewFinanceModal').modal('show');
});

$("#payment").change(function () {
    var payment = this.value;
    var fSCPn = $('#financeCategoryAmountNew').val();
    var format = formatter.format(fSCPn)
    var formatHalf = formatter.format(fSCPn/2)
    if(payment == 'half') {
        $('#financeCategoryAmount').val(fSCPn/2);
        $('#financePaymentAmount').text(formatHalf);
    } else if (payment == 'all') {
        $('#financeCategoryAmount').val(fSCPn);
        $('#financePaymentAmount').text(format);
    }
});

// $("#paymentSecond").change(function () {
//     var paymentSecond = this.value;
//     var sfSCPn = $('#financeSecondCategoryAmountNew').val();
//     var sformatHalf = formatter.format(sfSCPn/2)
//     if(paymentSecond == 'half') {
//         $('#financeSecondCategoryAmount').val(sfSCPn/2);
//         $('#financeSecondPaymentAmount').text(sformatHalf);
//     }
// });

const formatter = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'ETB'
});
