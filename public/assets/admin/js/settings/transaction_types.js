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
    var fixed = $(this).data('fixed');
    var rate = $(this).data('rate');
    var crate = $(this).data('crate');
    var cfixed = $(this).data('cfixed');
    var upper = $(this).data('upper');
    var lower = $(this).data('lower');
    var affectedAccount = $(this).data('account');

    var account = $(this).data('account');
    var affectedRate = $(this).data('arate');
    var affectedFixed = $(this).data('afixed');
    
    var rRate = $(this).data('rrate');
    var rFixed = $(this).data('rfixed');
    var rtBirr = $(this).data('rtbirr');
    var rfBirr = $(this).data('rfbirr');

    var affectedAccounts = ((account).toString()).split('*');
    var affectedAccountsRate = ((affectedRate).toString()).split('*');
    var affectedAccountsFixed = ((affectedFixed).toString()).split('*');
    
    var rangeRate = ((rRate).toString()).split('*');
    var rangeFixed = ((rFixed).toString()).split('*');
    var rangeToBirr = ((rtBirr).toString()).split('*');
    var rangeFromBirr = ((rfBirr).toString()).split('*');
    
    var affectedAccountsFirst = affectedAccounts[0];
    var affectedAccountsFixedFirst = affectedAccountsFixed[0];
    var affectedAccountsRateFirst = affectedAccountsRate[0];

    var rangeRateFirst = rangeRate[0];
    var rangeFixedFirst = rangeFixed[0];
    var rangeToBirrFirst = rangeToBirr[0];
    var rangeFromBirrFirst = rangeFromBirr[0];

    $('#edit_inputs').html('');
    for (var i = 1; i < affectedAccounts.length; i++) {
        $('#edit_inputs').append(
            '<div class="form-row" id="row' + i + '">' +
            '<div class="form-group col-md-1"></div>' +
            '<div class="form-group col-md-3">' +
            '<label>Accounts no</label>' +
            '<input class="form-control" type="text" id="affectedAccount" placeholder="Affected Accounts no" name="account_no[]" value="' + affectedAccounts[i] + '" required>' +
            '</div>' +
            '<div class="form-group col-md-3">' +
            '<label>Rate</label>' +
            '<input class="form-control" type="text" id="affectedRate" placeholder="Affected Accounts Rate" name="account_rate[]" value="' + affectedAccountsRate[i] + '" required>' +
            '</div>' +
            '<div class="form-group col-md-3">' +
            '<label>Fixed</label>' +
            '<input class="form-control" type="text" id="affectedFixed" placeholder="Affected Accounts Fixed" name="account_fixed[]" value="' + affectedAccountsFixed[i] + '" required>' +
            '</div>' +
            '<div class="form-group col-md-1">' +
            '<label>&nbsp;</label>' +
            '<a href="#" id="' + i + '" class="form-control btn btn-icon btn-danger btn_remove_edit"><i class="fas fa-minus"></i></a>' +
            '</div>' +
            '<div class="form-group col-md-1"></div>' +
            '</div>'
        );
    }

    $('#edit_range_input').html('');
    for (var i = 1; i < rangeRate.length; i++) {
        $('#edit_range_input').append(
            '<div class="form-row" id="rowRange' + i + '">' +
                '<div class="form-group col-md-3">'+
                    '<label>From Birr</label>'+
                    '<input class="form-control" type="text" placeholder="From Birr" name="from_birr[]" maxlength="18" value="' + rangeFromBirr[i] + '" required>'+
                '</div>'+
                '<div class="form-group col-md-3">'+
                    '<label>To Birr</label>'+
                    '<input class="form-control" type="text" placeholder="To Birr" name="to_birr[]" maxlength="18" value="' + rangeToBirr[i] + '" required>'+
                '</div>'+
                '<div class="form-group col-md-2">'+
                    '<label>Rate</label>'+
                    '<input class="form-control" type="text" placeholder="Rate" name="range_rate[]" value="' + rangeRate[i] + '" required>'+
                '</div>'+
                '<div class="form-group col-md-2">'+
                    '<label>Fixed</label>'+
                    '<input class="form-control" type="text" placeholder="Fixed" name="range_fixed[]" value="' + rangeFixed[i] + '" required>'+
                '</div>'+
                '<div class="form-group col-md-1">'+
                    '<label>&nbsp;</label>'+
                    '<a href="#" id="' + i + '" class="form-control btn btn-icon btn-danger btn_range_remove"><i class="fas fa-minus"></i></a>' +
                '</div>'+
            '<div class="form-group col-md-1"></div>'+
        '</div>');
    }
    $('#agenIdEdit').val(idEdit);
    $('#agentNameEdit').text(nameEdit);
    $('#rate').val(rate);
    $('#fixed').val(fixed);
    $('#upper').val(upper);
    $('#lower').val(lower);
    $('#crate').val(crate);
    $('#cfixed').val(cfixed);

    $('#affectedAccount').val(affectedAccountsFirst);
    $('#affectedRate').val(affectedAccountsFixedFirst);
    $('#affectedFixed').val(affectedAccountsRateFirst);

    $('#fromBirr').val(rangeFromBirrFirst);
    $('#toBirr').val(rangeToBirrFirst);
    $('#rangeRate').val(rangeRateFirst);
    $('#rangeFixed').val(rangeFixedFirst);

    $('#editModal').modal('show');
});



var i = 1;

function addLine() {
    i++
    $('#add_input').append(
        '<div class="form-row" id="row' + i + '">' +
        '<div class="form-group col-md-1"></div>' +
        '<div class="form-group col-md-3">' +
        '<label>Accounts no</label>' +
        '<input class="form-control" type="text" id="affectedAccount" placeholder="Affected Accounts no" name="account_no[]" required>' +
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<label>Rate</label>' +
        '<input class="form-control" type="text" id="affectedRate" placeholder="Affected Accounts Rate" name="account_rate[]" required>' +
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<label>Fixed</label>' +
        '<input class="form-control" type="text" id="affectedFixed" placeholder="Affected Accounts Fixed" name="account_fixed[]" required>' +
        '</div>' +
        '<div class="form-group col-md-1">' +
        '<label>&nbsp;</label>' +
        '<a href="#" id="' + i + '" class="form-control btn btn-icon btn-danger btn_remove"><i class="fas fa-minus"></i></a>' +
        '</div>' +
        '<div class="form-group col-md-1"></div>' +
        '</div>');


    $(document).on('click', '.btn_remove', function() {
        var button_id = $(this).attr("id");
        $('#row' + button_id + '').remove();
    });
}

function addRangeLine() {
    i++
    $('#add_range_input').append(
    '<div class="form-row" id="rowRange' + i + '">' +
        '<div class="form-group col-md-3">'+
            '<label>From Birr</label>'+
            '<input class="form-control" type="text" placeholder="From Birr" name="from_birr[]" maxlength="18" required>'+
        '</div>'+
        '<div class="form-group col-md-3">'+
            '<label>To Birr</label>'+
            '<input class="form-control" type="text" placeholder="To Birr" name="to_birr[]" maxlength="18" required>'+
        '</div>'+
        '<div class="form-group col-md-2">'+
            '<label>Rate</label>'+
            '<input class="form-control" type="text" placeholder="Rate" name="range_rate[]" required>'+
        '</div>'+
        '<div class="form-group col-md-2">'+
            '<label>Fixed</label>'+
            '<input class="form-control" type="text" placeholder="Fixed" name="range_fixed[]" required>'+
        '</div>'+
        '<div class="form-group col-md-1">'+
            '<label>&nbsp;</label>'+
            '<a href="#" id="' + i + '" class="form-control btn btn-icon btn-danger btn_range_remove"><i class="fas fa-minus"></i></a>' +
        '</div>'+
        '<div class="form-group col-md-1"></div>'+
    '</div>');

    $(document).on('click', '.btn_range_remove', function() {
        var button_id = $(this).attr("id");
        $('#rowRange' + button_id + '').remove();
    });
}

function editRangeLine() {
    i++
    $('#edit_range_input').append(
    '<div class="form-row" id="rowRange' + i + '">' +
        '<div class="form-group col-md-3">'+
            '<label>From Birr</label>'+
            '<input class="form-control" type="text" placeholder="From Birr" name="from_birr[]" maxlength="18" required>'+
        '</div>'+
        '<div class="form-group col-md-3">'+
            '<label>To Birr</label>'+
            '<input class="form-control" type="text" placeholder="To Birr" name="to_birr[]" maxlength="18" required>'+
        '</div>'+
        '<div class="form-group col-md-2">'+
            '<label>Rate</label>'+
            '<input class="form-control" type="text" placeholder="Rate" name="range_rate[]" required>'+
        '</div>'+
        '<div class="form-group col-md-2">'+
            '<label>Fixed</label>'+
            '<input class="form-control" type="text" placeholder="Fixed" name="range_fixed[]" required>'+
        '</div>'+
        '<div class="form-group col-md-1">'+
            '<label>&nbsp;</label>'+
            '<a href="#" id="' + i + '" class="form-control btn btn-icon btn-danger btn_range_remove"><i class="fas fa-minus"></i></a>' +
        '</div>'+
        '<div class="form-group col-md-1"></div>'+
    '</div>');

}
$(document).on('click', '.btn_range_remove', function() {
    var button_id = $(this).attr("id");
    $('#rowRange' + button_id + '').remove();
});

function editLine() {
    i++
    $('#edit_inputs').append(
        '<div class="form-row" id="row' + i + '">' +
        '<div class="form-group col-md-1"></div>' +
        '<div class="form-group col-md-3">' +
        '<label>Accounts no</label>' +
        '<input class="form-control" type="text" id="affectedAccount" placeholder="Affected Accounts no" name="account_no[]" required>' +
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<label>Rate</label>' +
        '<input class="form-control" type="text" id="affectedRate" placeholder="Affected Accounts Rate" name="account_rate[]" required>' +
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<label>Fixed</label>' +
        '<input class="form-control" type="text" id="affectedFixed" placeholder="Affected Accounts Fixed" name="account_fixed[]" required>' +
        '</div>' +
        '<div class="form-group col-md-1">' +
        '<label>&nbsp;</label>' +
        '<a href="#" id="' + i + '" class="form-control btn btn-icon btn-danger btn_remove_edit"><i class="fas fa-minus"></i></a>' +
        '</div>' +
        '<div class="form-group col-md-1"></div>' +
        '</div>');


}
$(document).on('click', '.btn_remove_edit', function() {
    var button_id = $(this).attr("id");
    $('#row' + button_id + '').remove();
});
