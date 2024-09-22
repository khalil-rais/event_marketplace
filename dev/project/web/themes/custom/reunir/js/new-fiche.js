(function($) {
	'use strict';
	// Localize the internal menu position.
  if ( $( ".internal-menu" ).length ) {
    var fixmeTop = $('.internal-menu').offset().top - 100;
  }
  // List of the sections to be monitored.
  const sections = document.querySelectorAll(".internal-menu-item");
  // List of the navigations item
  const navLi = document.querySelectorAll(".internal-menu ul li");
  const navUl = document.querySelectorAll(".internal-menu ul");

	$(window).scroll(function() {
    if ( !$( ".internal-menu" ).length ) {
      return;
    }
		var currentScroll = $(window).scrollTop();
		if (currentScroll >= fixmeTop) {
			// Menu is up
			$('.internal-menu').removeClass( "menu-still-down" ).addClass( "menu-reached" );
		} else {
			// Menu is down
			$('.internal-menu').removeClass( "menu-reached" ).addClass( "menu-still-down" );
		}

    // Change the class of the current menu item.
    let current = "";
    let isMenuAssigned = false;
    // Hover the different sections
    sections.forEach((section) => {
      const sectionConfiguration = section.getBoundingClientRect();
      const sectionTop = sectionConfiguration.y;
      const sectionHeight = section.getBoundingClientRect().height;
      const threshold1 = Number(navUl[0].getBoundingClientRect().y + navUl[0].getBoundingClientRect().height);
      const threshold2 = Number(navUl[0].getBoundingClientRect().y + 2 * navUl[0].getBoundingClientRect().height);

      if (
          sectionTop > 0
        &&
        (
          // 130 is the offset of the hidden anchor element.
          threshold1 < sectionTop + 130
          ||
          threshold2 < sectionTop + sectionHeight + 130
        )
        &&
          isMenuAssigned == false
      ) {
        current = section.getAttribute("id");
        // This assignment is to force the leaving of the loop.
        isMenuAssigned = true;
      }
      // Specific case of last section when we reach the end of page.
      if($(window).scrollTop() + $(window).height() > $(document).height() - 100){
        current = "section-carte-access";
      }
    });

    navLi.forEach((li) => {

      li.classList.remove("active");
      if (li.classList.contains(current)) {
        li.classList.add("active");
      }
    });

	});

  // Favoris link in detailed new fiche
  $( ".reunir-new-fiche .devis-submit-button .like-link" ).on( "click", function() {
    if($(this).find(".fa-heart-o").length){
      $(this).find(".fa-heart-o" ).removeClass("fa-heart-o").addClass("fa-heart");
    }
    else{
      $(this).find(".fa-heart" ).removeClass(".fa-heart").addClass("fa-heart-o");
    }
  });

  // Gestion des têtes de tables des capacités de salles
  $('[data-toggle="tooltip"]').tooltip();

})(jQuery);