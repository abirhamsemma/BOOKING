$('.suspendModal').click(function() {
    var sid = $(this).data('sid');
    var sname = $(this).data('sname');
    $('#sCategoryId').val(sid);
    $('#sCategoryName').text(sname);
    $('#suspendModal').modal('show');
});

$('.reactivateModal').click(function() {
    var rid = $(this).data('rid');
    var rname = $(this).data('rname');
    $('#rCategoryId').val(rid);
    $('#rCategoryName').text(rname);
    $('#reactivateModal').modal('show');
});

$('.deleteModal').click(function() {
    var idDelete = $(this).data('did');
    var nameDelete = $(this).data('dname');
    $('#dCategoryId').val(idDelete);
    $('#dCategoryName').text(nameDelete);
    $('#deleteModal').modal('show');
});

$('.editModal').click(function() {
    var eId = $(this).data('eid');
    var eName = $(this).data('ename');
    var eDays = $(this).data('edays');
    var eImage = $(this).data('eimage');
    var eCourses = $(this).data('ecourses');
    var eCoursesid = $(this).data('ecoursesid');
    var eCoursesname = $(this).data('ecoursesname');
    var eCoursesIdInactive = $(this).data('ecoursesinactiveid');
    var eCoursesNameInactive = $(this).data('ecoursesinactivename');
    $('#editCourse').html('');
    var activeCourses = ((eCoursesid).toString()).split(',');
    var activeCoursesName = ((eCoursesname).toString()).split(',');
    for (var i = 0; i < activeCourses.length; i++) {
        console.log(activeCourses[i])
        $('#editCourse').append(`<option value="${activeCourses[i]}" selected>${activeCoursesName[i]}</option>`);
    }
    
    // not selected course
    var inActiveCourses = ((eCoursesIdInactive).toString()).split(',');
    var inActiveCoursesName = ((eCoursesNameInactive).toString()).split(',');
    for (var i = 0; i < inActiveCourses.length; i++) {
        $('#editCourse').append(`<option value="${inActiveCourses[i]}">${inActiveCoursesName[i]}</option>`);
    }
    $('#test').append(`<option value="2" selected>Test2</option>`);
    var ePrice = $(this).data('eprice');
    $('#eCategoryName').text(eName);
    $('#eCategoryId').val(eId);
    $('#eCategoryNameVal').val(eName);
    $('#eCategoryDays').val(eDays);
    $('.eCategoryImage').attr("src", eImage);
    $('#eCategoryCourse').val(eCourses);
    $('#eCategoryPrice').val(ePrice);
    $('#editModal').modal('show');
});