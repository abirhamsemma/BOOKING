$('.suspendModal').click(function() {
    var id = $(this).data('id');
    var name = $(this).data('name');
    $('#roleId').val(id);
    $('#roleName').text(name);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var idReactivate = $(this).data('idr');
    var nameReactivate = $(this).data('namer');
    var reasonReactivate = $(this).data('reason');
    $('#roleIdReactivate').val(idReactivate);
    $('#roleNameReactivate').text(nameReactivate);
    $('#roleSuspendReason').text(reasonReactivate);
    $('#reactivateModal').modal('show');
});

var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));

elems.forEach(function(html) {
    var switchery = new Switchery(html, { size: 'small', className: 'switchery ' + html.id });
});

$('.js-switch').change(function(e) {
    if ($(this).data('parent')) {
        if (String(($(this).data('parent'))).search(',') != -1)
            var parents = $(this).data('parent').split(',');
        else
            var parents = [$(this).data('parent')];

        for (var j = 0; j < parents.length; j++) {
            if (($('#' + parents[j]).is(':checked'))) {
                if (this.checked)
                    e.preventDefault();
                else
                    $(this).click();
                break;
            }
        }
    }

    if (this.checked) {
        if ($(this).data('toggle')) {
            if (String(($(this).data('toggle'))).search(',') != -1)
                var toggles = $(this).data('toggle').split(',');
            else
                var toggles = [$(this).data('toggle')];

            for (var i = 0; i < toggles.length; i++) {
                if (!($('#' + toggles[i]).is(':checked')))
                    $('#' + toggles[i]).click();
            }
        }
    }

});

$('label').css('color', 'black');
$('small').css('color', 'red');
// $('#role_pannel').css('color', '#DBDBDB');