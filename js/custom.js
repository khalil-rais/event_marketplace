(function($) {
	"use strict";
	
	$(document).on('click', '.toggle', function(event) {
		event.preventDefault();
		
		var target = $(this).data('target');
		$('#' + target).toggleClass('hide');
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

  $(".custom-select").each(function() {
	var classes = $(this).attr("class"),
		id      = $(this).attr("id"),
		name    = $(this).attr("name");
	var template =  '<div class="' + classes + '">';
		template += '<span class="custom-select-trigger">' + $(this).attr("placeholder") + '</span>';
		template += '<div class="custom-options">';
		$(this).find("option").each(function() {
		  template += '<span class="custom-option ' + $(this).attr("class") + '" data-value="' + $(this).attr("value") + '">' + $(this).html() + '</span>';
		});
	template += '</div></div>';
	
	$(this).wrap('<div class="custom-select-wrapper"></div>');
	$(this).hide();
	$(this).after(template);
  });
  $(".custom-option:first-of-type").hover(function() {
	$(this).parents(".custom-options").addClass("option-hover");
  }, function() {
	$(this).parents(".custom-options").removeClass("option-hover");
  });
  $(".custom-select-trigger").on("click", function() {
	$('html').one('click',function() {
	  $(".custom-select").removeClass("opened");
	});
	$(this).parents(".custom-select").toggleClass("opened");
	event.stopPropagation();
  });
  $(".custom-option").on("click", function() {
	$(this).parents(".custom-select-wrapper").find("select").val($(this).data("value"));
	$(this).parents(".custom-options").find(".custom-option").removeClass("selection");
	$(this).addClass("selection");
	$(this).parents(".custom-select").removeClass("opened");
	$(this).parents(".custom-select").find(".custom-select-trigger").text($(this).text());
  });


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
	  
	  $label.on('click', ()=> {
		$(this).toggleClass('open');
	  });
  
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
  var menuBtn = document.getElementById("menuBtn")
  var sideNav = document.getElementById("sideNav")
  var menu = document.getElementById("menu")
  sideNav.style.right == "-350px";
  menuBtn.onclick = function() {
	  if (sideNav.style.right == "-350px") {
		  sideNav.style.right = "0";
		  menu.src = "https://i.postimg.cc/cJRss6PP/close.png";
	  } else {
		  sideNav.style.right = "-350px";
		  menu.src = "https://i.postimg.cc/j5RRCtb2/menu.png";
	  }
  }

  $(document).ready(function() {

	/*  $("a").on('click', function(event) {

		  if (this.hash !== "") {

			  event.preventDefault();
			  var hash = this.hash;

			  $('html, body').animate({
				  scrollTop: $(hash).offset().top
			  }, 800, function() {
				  window.location.hash = hash;
			  });
		  }
	  });*/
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
