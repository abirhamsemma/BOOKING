/**
 *
 * You can write your JS code here, DO NOT touch the default style file
 * because it will make it harder for you to update.
 * 
 */

"use strict";

$(document).ready(function () {
	$("#agent-parent").select2({
		minimumInputLength: 3,
		placeholder: "Search agent",
		ajax: {
			url: window.agentURLInJSON,
			dataType: "json",
		},
	});
});