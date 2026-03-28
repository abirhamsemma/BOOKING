$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sExamId').val(sid);
    $('#sExamName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rExamId').val(rid);
    $('#rExamName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dExamId').val(idDelete);
    $('#dExamName').text(nameDelete);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    $("#eType option[value="+eType+"]").removeAttr('selected');
    $("#eCategory option[value="+eCategory+"]").removeAttr('selected');
    var eId = $(this).data('eid');
    var eTitle = $(this).data('etitle');
    var eType = $(this).data('etype');
    var eCategory = $(this).data('ecategory');
    var eTime = $(this).data('etime');
    var eTotalquestions = $(this).data('etotalquestions');
    var eTotalDetails = $(this).data('edetails');
    $('#eId').val(eId);
    $('#eTitle').val(eTitle);
    $("#eType option[value="+eType+"]").attr('selected', 'selected');
    $("#eCategory option[value="+eCategory+"]").attr('selected', 'selected');
    $('#eTime').val(eTime);
    $('#eTotalquestions').val(eTotalquestions);
    var eDetails = ((eTotalDetails).toString()).split(',');
    console.log(eDetails)
    $('.edit_question').html('');
    for (var i = 0; i < eDetails.length; i++) {
        var eDetail = ((eDetails[i]).toString()).split('*');
        var feildName = eDetail[0] 
        var labelName = eDetail[1] 
        var questionOrdered = eDetail[2] 
        var questionCapacity = eDetail[3] 
        $('#edit_question').after(
            '<div class="form-group col-md-3 edit_question"  id=edit_'+feildName+'>'+
                '<label><b>'+labelName+'('+questionCapacity+')</b></label>'+
                '<input class="form-control editCourse" type="number" min="0" max='+questionCapacity+' placeholder='+labelName+' name=edit_'+feildName+' value='+questionOrdered+' required>'+
            '</div>'
        );
    }

    $('#editModal').modal('show');
});



$('#totalQuestions').val('0');
$(".allCourse").keyup(function() {
    var sum = 0;
    $('.allCourse').each(function(){
        if (this.value) {
            sum += parseFloat(this.value);
        }
    });
    $('#totalQuestions').val(sum);
});

$('#eTotalquestions').val('0');
$(".editCourse").keyup(function() {
    console.log("editCourse")
    var sum = 0;
    $('.editCourse').each(function(){
        if (this.value) {
            sum += parseFloat(this.value);
        }
    });
    $('#eTotalquestions').val(sum);
});

function changeCourse() {
    $('#new_exam').val('');
    var sel = document.getElementById('course_id');
    var selected = sel.options[sel.selectedIndex];
    var selectAllCourse = selected.getAttribute('data-acourse');
    var selectCourseInfo = selected.getAttribute('data-ccourse');
    $('#new_exam').val(selectCourseInfo);
    var selectedCourses = ((selectCourseInfo).toString()).split(',');
    var allCourses = ((selectAllCourse).toString()).split(',');   
    var differenceCourse = $(allCourses).not(selectedCourses).get();
    for (var i = 0; i < differenceCourse.length; i++) {
        $("#"+differenceCourse[i]).find('input[type="number"]').each(function() {
            $(this).val(0);
            // console.log($(this).val)
            var sum = 0;
            $('.allCourse').each(function(){
                if (this.value) {
                    sum += parseFloat(this.value);
                }
            });
            $('#totalQuestions').val(sum);
        });
        $( "#"+differenceCourse[i] ).hide();

    }
    for (var i = 0; i < selectedCourses.length; i++) {
        $("#"+selectedCourses[i]).find('input[type="number"]').each(function() {
            ($(this).val()) ? $(this).val() : $(this).val(0);
            var sum = 0;
            $('.allCourse').each(function(){
                if (this.value) {
                    sum += parseFloat(this.value);
                }
            });
            $('#totalQuestions').val(sum);
        });
        $( "#"+selectedCourses[i] ).show();
        $(this).val(0);
    }
    
}
function editCourses() {
    $('#new_exam').val('');
    var sel = document.getElementById('e_course_id');
    var selected = sel.options[sel.selectedIndex];
    var selectAllCourse = selected.getAttribute('data-eacourse');
    var selectCourseInfo = selected.getAttribute('data-eccourse');
    $('#new_exam').val(selectCourseInfo);
    var selectedCourses = ((selectCourseInfo).toString()).split(',');
    var allCourses = ((selectAllCourse).toString()).split(',');   
    var differenceCourse = $(allCourses).not(selectedCourses).get();
    console.log(allCourses)
    console.log(selectedCourses)
    console.log(differenceCourse)
    for (var i = 0; i < differenceCourse.length; i++) {
        $("#"+differenceCourse[i]).find('input[type="number"]').each(function() {
            $(this).val(0);
            var sum = 0;
            $('.editCourse').each(function(){
                if (this.value) {
                    sum += parseFloat(this.value);
                }
            });
            $('#eTotalquestions').val(sum);
        });
        $( "#edit_"+differenceCourse[i] ).hide();

        console.log("#edit_"+differenceCourse[i])
    }
    for (var i = 0; i < selectedCourses.length; i++) {
        $("#"+selectedCourses[i]).find('input[type="number"]').each(function() {
            ($(this).val()) ? $(this).val() : $(this).val(0);
            var sum = 0;
            $('.editCourse').each(function(){
                if (this.value) {
                    sum += parseFloat(this.value);
                }
            });
            $('#eTotalquestions').val(sum);
        });
        $( "#edit_"+selectedCourses[i] ).show();
        $(this).val(0);
    }
    
}
