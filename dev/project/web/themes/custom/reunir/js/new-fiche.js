(function($) {
	'use strict';
	// Localize the internal menu position.
	var fixmeTop = $('.internal-menu').offset().top - 100;

	$(window).scroll(function() {
		var currentScroll = $(window).scrollTop();
		if (currentScroll >= fixmeTop) {
			// Menu is up
			$('.internal-menu').removeClass( "menu-still-down" ).addClass( "menu-reached" );
		} else {
			// Menu is down
			$('.internal-menu').removeClass( "menu-reached" ).addClass( "menu-still-down" );
		}
	});
})(jQuery);