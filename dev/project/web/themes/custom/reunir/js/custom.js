(function($) {
	"use strict";
	
	$(".Click-here").on('click', function() {
		var $position = $('.Click-here').position();
		$(".custom-model-main").addClass('model-open');
		$(".custom-model-main").css('left', $position.left - 100);
		$(".custom-model-main").css('top', $position.top + 60);
	}); 

	$(".close-btn, .bg-overlay").click(function(){
		$(".custom-model-main").removeClass('model-open');
	});

	$(".popup-card").click(function(){
		$(this).find(".form-radio.form-check-input").click();
		event.stopPropagation();
	});

	// When we click on title, the color changes.
	$(".popup-card .form-check-label.card-title").click(function(){
		$(this).find(".form-radio.form-check-input").click();
		event.stopPropagation();
	});

	$(".mini-devis-form .popup-card .form-radio.form-check-input").click(function(event){
		if($(this).parents('.popup-card').hasClass('hovered')){
			$(this).parents('.popup-card').removeClass('hovered');			
		}
		else{
			$(this).parents('.lieu-cards').find(".popup-card").removeClass('hovered');
			$(this).parents('.popup-card').addClass('hovered');
		}
		event.stopPropagation();
	});

	$(".dropdown-list .checkbox .dropdown-option input.form-checkbox.form-check-input").click(function(event){		
		var number_of_services = $(this).parents('.checkbox').find("input:checked").length;
		if (number_of_services > 1){
			$(this).parents('form.mini-devis-form .dropdown').find(".dropdown-label").text("-- " + number_of_services + " services sélectionnés --");
		}
		else if(number_of_services == 1){
			$(this).parents('form.mini-devis-form .dropdown').find(".dropdown-label").text("-- " + number_of_services + " service sélectionné --");
		}
		else{
			$(this).parents('form.mini-devis-form .dropdown').find(".dropdown-label").text("-- Sélectionner les services  --");
		}
	});
	  
	  
	$(document).on('click', '.toggle', function(event) {
		event.preventDefault();
		
		var target = $(this).data('target');
		$('#' + target).toggleClass('hide');
	});

	$(document).ready(function(){
		if($('.my-slider').length) {
			$('.my-slider').slick({
				slidesToShow: 5,
				slidesToScroll: 1,
				arrows: true,
				infinite: true,
				autoplay: false,
				responsive: [
					{
						breakpoint: 991,
						settings: {
						slidesToShow: 3,
						slidesToScroll: 1,
						}
					},
					{
						breakpoint: 767,
						settings: {
						slidesToShow: 2,
						slidesToScroll: 1,
						}
					},
					{
						breakpoint: 576,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 1,
						}
					}
				]
			});
		}

		if ($('.my-slider-v3').length) {
			$('.my-slider-v3').slick({
				slidesToShow: 3,
				slidesToScroll: 1,
				arrows: true,
				infinite: true,
				autoplay: true,
				responsive: [
					{
						breakpoint: 991,
						settings: {
							slidesToShow: 3,
							slidesToScroll: 1,
						}
					},
					{
						breakpoint: 958,
						settings: {
							slidesToShow: 3,
							slidesToScroll: 1,
						}
					},
					{
						breakpoint: 767,
						settings: {
							arrows: false,
							slidesToShow: 1,
							slidesToScroll: 1,
						}
					},
					{
						breakpoint: 576,
						settings: {
							arrows: false,
							slidesToShow: 1,
							slidesToScroll: 1,
						}
					}
				]
			});
		}
		if ($('.my-slider-v4').length) {
			$('.my-slider-v4').slick({
				slidesToShow: 4,
				slidesToScroll: 1,
				arrows: true,
				infinite: true,
				autoplay: false,
				responsive: [
					{
						breakpoint: 991,
						settings: {
							slidesToShow: 3,
							slidesToScroll: 1,
						}
					},
					{
						breakpoint: 767,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 1,
						}
					},
					{
						breakpoint: 576,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 1,
						}
					}
				]
			});
		}
		if ($('.recommended-us').length) {
			$('.recommended-us').slick({
				slidesToShow: 4,
				slidesToScroll: 1,
				autoplay: true,
				autoplaySpeed: 2000,
				prevArrow: false,
				nextArrow: false,
				responsive: [
					{
						breakpoint: 767,
						settings: {
						slidesToShow: 2,
						slidesToScroll: 1,
						}
					}
				]
			});
		}
		// Once the page is loaded, show the express search
		setTimeout(function() {
			$('#express-search-form-container.hide-first-load').removeClass("hide-first-load").fadeIn(2000);
			$('.editorial-content.hide-first-load').removeClass("hide-first-load");
		}, 3000);		
	});
	  
  var $ = jQuery;
  var hash = window.location.hash;
  
  // cache some selectors
  var activeClass = 'active'
  var $slideContainer = $('.slider');
  var $nav = $('<nav id="slider-nav"><ul></ul></nav>');
  var $slides = $('.slide');

  // append the navigation to the page
  $slideContainer.before($nav);

  window.onhashchange = function(event) {
    $('#slider-nav').find('a').removeClass(activeClass);
    setActiveAppearance();
  }

  function setActiveAppearance() {
    // check the hash value in the URL. If there's a match
    // in our navigation, highlight the correct link.
    hash = window.location.hash;
    var selector = $('#slider-nav').find('a:first');
    if (hash) selector = $('[href="'+ hash + '"]')
    selector.addClass(activeClass);
  }

  function getActiveSlide () {
    var slides = $slideContainer.children();
    var activeSlideIndex = 0;
    // compare the window's hash value with our slides. If there's a match,
    // return the active slide index to slick can use that as the first slide on init
    slides.each(function(idx, slide) {
      if (slide.dataset.hash == hash.substring(1)) {
        activeSlideIndex = idx
      }
    });

    setActiveAppearance();

    return activeSlideIndex;
  }
  
  // call the slick method!
  var $slider = $slideContainer.slick({
    arrows: false,
    initialSlide: getActiveSlide(),
    waitForAnimate: false,
  });
  
  $slides.each(function(i, e) {
    var $element = $(e);
    var $anchor = $('<a />');
    $anchor.attr('href', '#' + e.dataset.hash);
    $anchor.text(e.dataset.title);
    $anchor.on('click', function(e) { 
      $slider.slick('slickGoTo', i); 
    });
    var $listitem = $('<li />');
    $listitem.append($anchor);
    $nav.find('ul').append($listitem);
  });
  
  setActiveAppearance();



function checkboxDropdown(el) {
	var $el = $(el)
	
	$el.each(function(i, element) {
	  var $list = $(this).find('.dropdown-list'),
		$label = $(this).find('.dropdown-label'),
		$checkAll = $(this).find('.check-all'),
		$inputs = $(this).find('.check'),
		defaultChecked = $(this).find('input[type=checkbox]:checked'),
		result = [];
	  
	  
	  if(defaultChecked.length) {
		defaultChecked.each(function () {
		  result.push($(this).next().text());
		  $label.html(result.join(", "));
		});
	  }
	  
	  /*$label.on('click', ()=> {
		$(this).toggleClass('open');
	  });*/
  
	  $checkAll.on('change', function() {
		var checked = $(this).is(':checked');
		var checkedText = $(this).next().text();
		result = [];
		if(checked) {
		  result.push(checkedText);
		 
		  $inputs.prop('checked', false);
		}
		  
	  });
  
	  $inputs.on('change', function() {
		var checked = $(this).is(':checked');
		var checkedText = $(this).next().text();
		if($checkAll.is(':checked')) {
		  result = [];
		}
		if(checked) {
		  result.push(checkedText);
		  
		  $checkAll.prop('checked', false);
		}else{
		  let index = result.indexOf(checkedText);
		  if (index >= 0) {
			result.splice(index, 1);
		  }
		  
		}
		
	  });
  
	  $(document).on('click touchstart', e => {
		if(!$(e.target).closest($(this)).length) {
		  $(this).removeClass('open');
		}
	  });
	});
  };
  
  checkboxDropdown('.dropdown');
  
  /* Begin Menu */
  /*var menuBtn = document.getElementById("menuBtn")
  var sideNav = document.getElementById("sideNav")
	var menu = document.getElementById("menu")
	if ($('#sideNav').length) {
		  sideNav.style.right == "-350px";
	}

  menuBtn.onclick = function() {
	  if (sideNav.style.right == "-350px") {
		  sideNav.style.right = "0";
		  menu.src = "https://i.postimg.cc/cJRss6PP/close.png";
	  } else {
		  sideNav.style.right = "-350px";
		  menu.src = "https://i.postimg.cc/j5RRCtb2/menu.png";
	  }
  }*/

  $(document).ready(function() {

	  $("a.up").on('click', function(event) {

		  if (this.hash !== "") {

			  event.preventDefault();
			  var hash = this.hash;

			  $('html, body').animate({
				  scrollTop: $(hash).offset().top
			  }, 800, function() {
				  window.location.hash = hash;
			  });
		  }
	  });
  });
  /* End Menu */

  $('.timeline .js-anchor-link').click(function(e){
	e.preventDefault();
	var target = $($(this).attr('href'));
	if(target.length){
	  var scrollTo = target.offset().top - 800 ;
	  $('.timeline').animate({scrollTop: scrollTo+'px'}, 800);
	}
  });
  
  

	// define variables
	var items = document.querySelectorAll(".timeline-left li");
  
	// check if an element is in viewport
	// http://stackoverflow.com/questions/123999/how-to-tell-if-a-dom-element-is-visible-in-the-current-viewport
	function isElementInViewport(el) {
	  var rect = el.getBoundingClientRect();
	  return (
		rect.top >= 0 &&
		rect.left >= 0 &&
		rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
		rect.right <= (window.innerWidth || document.documentElement.clientWidth)
	  );
	}
  
	function callbackFunc() {
	  for (var i = 0; i < items.length; i++) {
		if (isElementInViewport(items[i])) {
		  items[i].classList.add("in-view");
		}
	  }
	}
  
	// listen for events
	window.addEventListener("load", callbackFunc);
	window.addEventListener("resize", callbackFunc);
	window.addEventListener("scroll", callbackFunc);



})(jQuery);
