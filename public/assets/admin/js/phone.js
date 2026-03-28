/**
 * When document is loaded, attach a phone validation
 * jquery selector on keyup and input that accepts digits only
 * 
 */

$(document).ready(function () {
	$(".phone-number").on("keyup input", function () {
		this.value = this.value.replace(/[^0-9]*$/gm, "");
	});
});

