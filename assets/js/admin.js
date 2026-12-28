jQuery(function ($) {
	$('.sp-color-picker').wpColorPicker();

	$('.sp-tabs .nav-tab').on('click', function (e) {
		e.preventDefault();
		var tab = $(this).data('tab');
		$('.sp-tabs .nav-tab').removeClass('nav-tab-active');
		$(this).addClass('nav-tab-active');
		$('.sp-tab-panel').removeClass('is-active');
		$('.sp-tab-panel[data-panel="' + tab + '"]').addClass('is-active');
	});
});
