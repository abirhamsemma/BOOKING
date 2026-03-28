$(document).ready(function () {
	$("#vehicle-parent").select2({
		minimumInputLength: 3,
		placeholder: "Search VIN",
		ajax: {
			url: window.agentURLInJSON,
			dataType: "json",
		},
	});
});

