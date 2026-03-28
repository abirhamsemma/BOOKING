$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sMaterialId').val(sid);
    $('#sMaterialName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rMaterialId').val(rid);
    $('#rMaterialName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dMaterialId').val(idDelete);
    $('#dMaterialName').text(nameDelete);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eTitle = $(this).data('etitle');
    var eDescriprion = $(this).data('edescriprion');
    var eLanguageid = $(this).data('elanguageid');
    var eCoursesid = $(this).data('ecourseid');
    var eMaterial = $(this).data('ematerial');
    $('#editCourse').html('');
    $('#editLanguage').html('');
    var eLanguageActiveId = $(this).data('elanguageactiveid');
    var elanguageActivename = $(this).data('elanguageactivename');
    var activeLanguageId = ((eLanguageActiveId).toString()).split(',');
    var activeLanguageName = ((elanguageActivename).toString()).split(',');
    var eLanguageIdInactive = $(this).data('elanguageinactiveid');
    var elanguageinactivename = $(this).data('elanguageinactivename');
    var inactiveLanguageId = ((eLanguageIdInactive).toString()).split(',');
    var inactiveLanguageName = ((elanguageinactivename).toString()).split(',');
    for (var i = 0; i < activeLanguageId.length; i++) {
        $('#editLanguage').append(`<option value="${activeLanguageId[i]}" selected>${activeLanguageName[i]}</option>`);
    }
    for (var i = 0; i < inactiveLanguageId.length; i++) {
        $('#editLanguage').append(`<option value="${inactiveLanguageId[i]}">${inactiveLanguageName[i]}</option>`);
    }

    $('#eMaterialId').val(eId);
    $('#eMaterialTitle').val(eTitle);
    $('#eMaterialDescription').val(eDescriprion);
    $('#eMaterial').attr("value", eMaterial);
    $("#eMaterialCourseId option[value="+eCoursesid+"]").attr('selected', 'selected');

    $('#editModal').modal('show');
});