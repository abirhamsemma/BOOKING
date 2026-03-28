$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sQuestionId').val(sid);
    $('#sQuestionName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rQuestionId').val(rid);
    $('#rQuestionName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dQuestionId').val(idDelete);
    $('#dQuestionName').text(nameDelete);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {

    var eId = $(this).data('eid');
    var eQuestion = $(this).data('equestion');
    var eChooseOne = $(this).data('echooseone');
    var eChooseTwo = $(this).data('echoosetwo');
    var eChooseThree = $(this).data('echoosethree');
    var eChooseFour = $(this).data('echoosefour');
    var eChooseFive = $(this).data('echoosefive');
    var eCourseId = $(this).data('ecourseid');
    var eLanguageId = $(this).data('elanguageid');
    var eAnswer = $(this).data('eanswer');
    var eAnswerName = $(this).data('eanswername');
    var eQuestionImage = $(this).data('equestionimage');
    var baseUrlImage = $(this).data('baseurlimage');
    var eCourseName = $(this).data('ecoursename');
    var eLanguageName = $(this).data('elanguagename');
    var eAllCourseName = $(this).data('eallcoursename');
    var eAllCourseId = $(this).data('eallcourseid');
    var eAllLanguageName = $(this).data('ealllanguagename');
    var eAllLanguageId = $(this).data('ealllanguageid');

    $('#editCourse').html('');
    $('#editLanguage').html('');
    

    var allCourses = ((eAllCourseId).toString()).split(',');
    var eAllCourseName = ((eAllCourseName).toString()).split(',');
    for (var i = 0; i < allCourses.length; i++) {
        $('#editCourse').append(`<option value="${allCourses[i]}"  ${(allCourses[i] == eCourseId) ? 'selected' : '' } >${eAllCourseName[i]}</option>`);
    }

    var allLanguages = ((eAllLanguageId).toString()).split(',');
    var eAllCourseName = ((eAllLanguageName).toString()).split(',');
    for (var i = 0; i < allLanguages.length; i++) {
        $('#editLanguage').append(`<option value="${allLanguages[i]}"  ${(allLanguages[i] == eLanguageId) ? 'selected' : '' } >${eAllCourseName[i]}</option>`);
    }

    if (eQuestionImage) {
        $('.eQuestionImage').attr("src", eQuestionImage);
    } else {
        $('.eQuestionImage').attr("src", baseUrlImage);
    }

    
    $('#qId').val(eId);
    $('#question').val(eQuestion);
    $('#chooseOne').val(eChooseOne);
    $('#chooseTwo').val(eChooseTwo);
    $('#chooseThree').val(eChooseThree);
    $('#chooseFour').val(eChooseFour);
    $('#chooseFive').val(eChooseFive);



    $('#editModal').modal('show');

    
    $("#answer option:selected").each(function () {
        $(this).removeAttr('selected'); 
    });

    $("#qAnswer option:selected").each(function () {
        $(this).removeAttr('selected'); 
    });

    $("#answer option[value="+eAnswer+"]").attr('selected', 'selected');

    $(document).ready(function() {
        $("#answer option[value="+1+"]").attr('disabled', 'true');
        $("#answer option[value="+2+"]").attr('disabled', 'true');
        $("#answer option[value="+3+"]").attr('disabled', 'true');
        $("#answer option[value="+4+"]").attr('disabled', 'true');
        $("#answer option[value="+5+"]").attr('disabled', 'true');
    
        if ($('#chooseOne').val()) {
            $("#answer option[value="+1+"]").removeAttr('disabled');
        }
        if ($('#chooseTwo').val()) {
            $("#answer option[value="+2+"]").removeAttr('disabled');
        }
        if ($('#chooseThree').val()) {
            $("#answer option[value="+3+"]").removeAttr('disabled');
        }
        if ($('#chooseFour').val()) {
            $("#answer option[value="+4+"]").removeAttr('disabled');
        }
        if ($('#chooseFive').val()) {
            $("#answer option[value="+5+"]").removeAttr('disabled');
        }
    });
    
    
    $( "#chooseOne").keyup(function() {
        if (this.value) {
            $("#answer option[value="+1+"]").removeAttr('disabled');
        } else {
            if ($('#answer').val() == 1) {
                $('#answer').val('');
            }
            $("#answer option[value="+1+"]").attr('disabled', 'true');
        }
    });
    $( "#chooseTwo").keyup(function() {
        if (this.value) {
            $("#answer option[value="+2+"]").removeAttr('disabled');
        } else {
            if ($('#answer').val() == 2) {
                $('#answer').val('');
            }
            $("#answer option[value="+2+"]").attr('disabled', 'true');
        }
    });
    $( "#chooseThree").keyup(function() {
        if (this.value) {
            $("#answer option[value="+3+"]").removeAttr('disabled');
        } else {
            if ($('#answer').val() == 3) {
                $('#answer').val('');
            }
            $("#answer option[value="+3+"]").attr('disabled', 'true');
        }
    });
    $( "#chooseFour").keyup(function() {
        if (this.value) {
            $("#answer option[value="+4+"]").removeAttr('disabled');
            $("#chooseThree").attr('required', 'true');
        } else {
            if ($('#answer').val() == 4) {
                $('#answer').val('');
            }
            $("#chooseThree").removeAttr('required');
            $("#answer option[value="+4+"]").attr('disabled', 'true');
        }
    });
    $( "#chooseFive").keyup(function() {
        if (this.value) {
            $("#answer option[value="+5+"]").removeAttr('disabled');
            $("#chooseThree").attr('required', 'true');
            $("#chooseFour").attr('required', 'true');
        } else {
            if ($('#answer').val() == 5) {
                $('#answer').val('');
            }
            $("#chooseThree").removeAttr('required');
            $("#chooseFour").removeAttr('required');
            $("#answer option[value="+5+"]").attr('disabled', 'true');
        }
    });
    
    });

    $(document).ready(function() {
        $("#qAnswer option[value="+1+"]").attr('disabled', 'true');
        $("#qAnswer option[value="+2+"]").attr('disabled', 'true');
        $("#qAnswer option[value="+3+"]").attr('disabled', 'true');
        $("#qAnswer option[value="+4+"]").attr('disabled', 'true');
        $("#qAnswer option[value="+5+"]").attr('disabled', 'true');

        if ($('#c1').val()) {
            $("#qAnswer option[value="+1+"]").removeAttr('disabled');
        }
        if ($('#c2').val()) {
            $("#qAnswer option[value="+2+"]").removeAttr('disabled');
        }
        if ($('#c3').val()) {
            $("#qAnswer option[value="+3+"]").removeAttr('disabled');
        }
        if ($('#c4').val()) {
            $("#qAnswer option[value="+4+"]").removeAttr('disabled');
        }
        if ($('#c5').val()) {
            $("#qAnswer option[value="+5+"]").removeAttr('disabled');
        }
    });


    $( "#c1").keyup(function() {
        if (this.value) {
            $("#qAnswer option[value="+1+"]").removeAttr('disabled');
        } else {
            if ($('#qAnswer').val() == 1) {
                $('#qAnswer').val('');
            }
            $("#qAnswer option[value="+1+"]").attr('disabled', 'true');
        }
    });
    $( "#c2").keyup(function() {
        if (this.value) {
            $("#qAnswer option[value="+2+"]").removeAttr('disabled');
        } else {
            if ($('#qAnswer').val() == 2) {
                $('#qAnswer').val('');
            }
            $("#qAnswer option[value="+2+"]").attr('disabled', 'true');
        }
    });
    $( "#c3").keyup(function() {
        if (this.value) {
            $("#qAnswer option[value="+3+"]").removeAttr('disabled');
        } else {
            if ($('#qAnswer').val() == 3) {
                $('#qAnswer').val('');
            }
            $("#qAnswer option[value="+3+"]").attr('disabled', 'true');
        }
    });
    $( "#c4").keyup(function() {
        if (this.value) {
            $("#qAnswer option[value="+4+"]").removeAttr('disabled');
            $("#c3").attr('required', 'true');
        } else {
            if ($('#qAnswer').val() == 4) {
                $('#qAnswer').val('');
            }
            $("#c3").removeAttr('required');
            $("#qAnswer option[value="+4+"]").attr('disabled', 'true');
        }
    });
    $( "#c5").keyup(function() {
        if (this.value) {
            $("#qAnswer option[value="+5+"]").removeAttr('disabled');
            $("#c3").attr('required', 'true');
            $("#c4").attr('required', 'true');
        } else {
            if ($('#qAnswer').val() == 5) {
                $('#qAnswer').val('');
            }
            $("#c3").removeAttr('required');
            $("#c4").removeAttr('required');
            $("#qAnswer option[value="+5+"]").attr('disabled', 'true');
        }
    });
