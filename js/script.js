(function(d,p){d.extend({lockfixed:function(a,b){b&&b.offset?(b.offset.bottom=parseInt(b.offset.bottom,10),b.offset.top=parseInt(b.offset.top,10)):b.offset={bottom:100,top:0};if((a=d(a))&&a.offset()){var n=a.css("position"),e=parseInt(a.css("marginTop"),10)||0,l=a.css("top"),h=a.offset().top,f=!1;if(!0===b.forcemargin||navigator.userAgent.match(/\bMSIE (4|5|6)\./)||navigator.userAgent.match(/\bOS ([0-9])_/)||navigator.userAgent.match(/\bAndroid ([0-9])\./i))f=!0;a.wrap("<div style='height:"+a.outerHeight()+
"px;display:"+a.css("display")+"'></div>");d(window).bind("DOMContentLoaded load scroll resize orientationchange lockfixed:pageupdate",a,function(k){if(!f||!document.activeElement||"INPUT"!==document.activeElement.nodeName){var c=0,c=a.outerHeight();k=a.outerWidth();var m=d(document).height()-b.offset.bottom,g=d(window).scrollTop();"fixed"===a.css("position")||f||(h=a.offset().top,l=a.css("top"));g>=h-(e?e:0)-b.offset.top?(c=m<g+c+e+b.offset.top&&c+b.offset.top>d(window).height()?g+c+e+b.offset.top-
m:0,f?a.css({marginTop:parseInt(g-h-c,10)+2*b.offset.top+"px"}):a.css({position:"fixed",top:b.offset.top-c+"px",width:k+"px"})):a.css({position:n,top:l,width:k+"px",marginTop:(e&&!f?e:0)+"px"})}})}}})})(jQuery);

jQuery('.getsite a').on('click', function(e) {
	e.preventDefault();

	jQuery('#popup').bPopup({
		speed:500,
		transition: 'fadeIn' ,
		onClose: function() {
			jQuery('.tnx').hide();
		}
	});
});



$(document).ready(function(){
	$("#mainmenu").on("click","a", function (event) {
		//отменяем стандартную обработку нажатия по ссылке
		event.preventDefault();

		//забираем идентификатор бока с атрибута href
		var id  = $(this).attr('href');
		
		console.log( id );
		
		/*

		//узнаем высоту от начала страницы до блока на который ссылается якорь
		if( $(id).length != 0 ) {
			
			if( id !== "#homepage") {
				$("#hid").show();
				$(id).show();
				topY = $(id).offset().top;
			} else {
				topY = 80;
			}
			
			$("DIV#startbox").hide();

			//анимируем переход на расстояние - top за 1500 мс
			$('body,html').animate({'scrollTop': topY-80}, 1500);
		} 
		
		*/
	});
});

	
function preventSelection(element){
  var preventSelection = false;

  function addHandler(element, event, handler){
    if (element.attachEvent) 
      element.attachEvent('on' + event, handler);
    else 
      if (element.addEventListener) 
        element.addEventListener(event, handler, false);
  }
  function removeSelection(){
    if (window.getSelection) { window.getSelection().removeAllRanges(); }
    else if (document.selection && document.selection.clear)
      document.selection.clear();
  }
  /*
  function killCtrlA(event){
    var event = event || window.event;
    var sender = event.target || event.srcElement;

    if (sender.tagName.match(/INPUT|TEXTAREA/i))
      return;

    var key = event.keyCode || event.which;
    if (event.ctrlKey && key == 'A'.charCodeAt(0))  // 'A'.charCodeAt(0) можно заменить на 65
    {
      removeSelection();

      if (event.preventDefault) 
        event.preventDefault();
      else
        event.returnValue = false;
    }
  }

  /**/
  // не даем выделять текст мышкой
  addHandler(element, 'mousemove', function(){
    if(preventSelection)
      removeSelection();
  });
  addHandler(element, 'mousedown', function(event){
    var event = event || window.event;
    var sender = event.target || event.srcElement;
    preventSelection = !sender.tagName.match(/INPUT|TEXTAREA/i);
  });

  addHandler(element, 'mouseup', function(){
    if (preventSelection)
      removeSelection();
    preventSelection = false;
  });

  addHandler(element, 'keydown', killCtrlA);
  addHandler(element, 'keyup', killCtrlA);
}

function DoubleSafety()
	{
		if(document.all){return false;}
	}

	
/*
function DontRightClick(e)
	{
		if(document.layers||(document.getElementById&!document.all))
			{
				if(e.which==2||e.which==3)
					{
						return false;
					}
			}
	}

if(document.layers)
	{
		document.captureEvents(Event.MOUSEDOWN);document.onmousedown=DontRightClick;
	}
else
	{
		document.onmouseup=DontRightClick;document.oncontextmenu=DoubleSafety;
	}

document.oncontextmenu=new Function("return false")
/* preventSelection(document); */


		
function addLink() {
    var body_element = document.getElementsByTagName('body')[0];
    var selection;
    selection = window.getSelection();
    var pagelink = " Источник: <a href='"+document.location.href+"'>"+document.location.href+"</a>";
    var copytext = selection + pagelink;
    var newdiv = document.createElement('div');
    newdiv.style.position='absolute';
    newdiv.style.left='-99999px';
    body_element.appendChild(newdiv);
    newdiv.innerHTML = copytext;
    selection.selectAllChildren(newdiv);
    window.setTimeout(function() {
        body_element.removeChild(newdiv);
    },0);
}


function doAction(id,type){
    jQuery.post('/php/likes.php', {id:id, type:type}, function(data){
        if(isNaN(parseFloat(data))){

        }else{
            jQuery('#'+id+'_'+type+'s').text(data);
        }
    });
	        
}


// Анимация для прогрессбаров
function progressBarGrow(){
    
    progress(90, jQuery(".progress1"));
    progress(85, jQuery(".progress2"));
    progress(80, jQuery(".progress3"));
    progress(30, jQuery(".progress4"));
    progress(50, jQuery(".progress5"));
    progress(30, jQuery(".progress6"));
    progress(60, jQuery(".progress7"));
    progress(70, jQuery(".progress8"));
    progress(80, jQuery(".progress9"));
    progress(50, jQuery(".progress10"));
    progress(40, jQuery(".progress11"));
    progress(30, jQuery(".progress12"));
    progress(70, jQuery(".progress13"));
    progress(60, jQuery(".progress14"));
    progress(70, jQuery(".progress15"));
    progress(40, jQuery(".progress16"));
    progress(60, jQuery(".progress17"));
    progress(60, jQuery(".progress18"));
    progress(60, jQuery(".progress19"));

    
}


// Отключено добавление ссылки к копированому тексту 
//document.oncopy = addLink;
jQuery(document).ready(function(){


    jQuery(document).on('mousemove', function (e) {
            jQuery('.imgsun').css({
                left: e.pageX / 30 + 20,
                top: -e.pageY / 35 + 10
            });

        });

    jQuery(window).on('mousemove', function (e) {
         var ass = -(e.pageX) / 35 + 10;
                jQuery('.day').css('background-position-x',  + ass + 'px');
      });
      
    jQuery('input, select').styler({
        selectVisibleOptions: '15'
    });

	
/*
jQuery('ul.portfoliolist').slick({
		slidesToShow: 3,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 8000,draggable: false,
		dots: false,variableWidth: true,arrows: true,
		centerMode: false,
		focusOnSelect: false
});
/**/

        
    var Digital=new Date();
    var hours=Digital.getHours();
    if (hours>=5 || hours<=11){

    }
    if (hours>=20 || hours<=5) {
    jQuery('#homepage #header').addClass('night',1000);
    }

	jQuery('.closedbl').on('click', function() {
		jQuery('.closedbl').toggleClass('closedbl');
        jQuery('.closedbl').toggleClass('showed');
			
        // progressBarGrow();
		
        return false;
    });

    jQuery('.mobmenu').on('click', function(e) {
        e.preventDefault();

        jQuery('.mainmenu ul').slideToggle();
    });
	
	jQuery('#getcoolsite a.btn').on('click', function(e) {
        e.preventDefault();

        jQuery('#popup').bPopup({
            speed:200,
			transition: 'fadeIn' ,
            onClose: function() {
                jQuery('.tnx').hide();
            }
        });
    });
	
	

	jQuery(".portmeta a").on("click", function () {
        var $this = jQuery('#filtertab').find('[data-rel="'+jQuery(this).data('rel')+'"]');

        if ( !$this.hasClass("active") ) {
            jQuery(".filter").removeClass("active");
            $this.addClass("active");
            var $filter = $this.data("rel"); 
            $filter == 'all' ? 
                jQuery(".filterlist li")
                .not(":visible")
                .fadeIn(0) 
            : 
                jQuery(".filterlist li")
                .fadeOut(0)
                .filter(function () {
                    return jQuery(this).data("filter") == $filter; 
                })
                .fadeIn(0); 
        } 
		return false;
    }); 
    jQuery(".filter").on("click", function () {
        var $this = jQuery(this);
        if ( !$this.hasClass("active") ) {
            jQuery(".filter").removeClass("active");
            $this.addClass("active");
            var $filter = $this.data("rel"); 
            $filter == 'all' ? 
                jQuery(".filterlist li")
                .not(":visible")
                .fadeIn(0) 
            : 
                jQuery(".filterlist li")
                .fadeOut(0)
                .filter(function () {
                    return jQuery(this).data("filter") == $filter; 
                })
                .fadeIn(0); 
        } 
		return false;
    }); 
	    jQuery(".glfilter").on("click", function () {
			jQuery('.glossarylist ul').removeClass("filtered");
			jQuery('.glossarylist ul').hide(0);
        var $this = jQuery(this);
				var $glossar = jQuery('.glossarylist ul').find('[data-filter="'+jQuery(this).data('rel')+'"]');
				$glossar.parent('ul').show(0);
		$glossar.parent('ul').addClass("filtered");
		
		if($this.data("rel") == 'all'){  jQuery('.glossarylist ul').show(0); }
		
        if ( !$this.hasClass("active") ) {
            jQuery(".glfilter").removeClass("active");
            $this.addClass("active");
            var $filter = $this.data("rel"); 
            $filter == 'all' ? 
                jQuery(".glossarylist ul li")
                .not(":visible")
                .fadeIn(0) 
            : 
                jQuery(".glossarylist ul li")
                .fadeOut(0)
                .filter(function () {
                    return jQuery(this).data("filter") == $filter; 
							
                })
                .fadeIn(0);
							
        } 
		return false;
    }); 
	jQuery(window).scroll(function () {
        
		if (jQuery(window).scrollTop() >300) {
			jQuery(".topbt").fadeIn(200);
			
		} else if (jQuery(window).scrollTop() <= 300) {
			jQuery(".topbt").fadeOut(0);	   jQuery('.topbt a').removeClass('fly');
		} 
		if (jQuery(window).scrollTop() >330) {
			jQuery("#filtertab").addClass('fixedmenu');
			
		} else if (jQuery(window).scrollTop() <= 330) {
			jQuery("#filtertab").removeClass('fixedmenu');
		} 
		var scrollBottom = jQuery(document).height() - jQuery(window).height() - jQuery(window).scrollTop();
		if (scrollBottom <190) {
			jQuery('.topbt').addClass('collaped');
		
		}
		if (scrollBottom >190) {
			jQuery('.topbt').removeClass('collaped');
			
		}

	});
	
	      jQuery('.topbt a').click(function () {
			   jQuery('.topbt a').addClass('fly');
           jQuery('body,html').animate({
                scrollTop: 0
            }, 1100);
            return false;
        });
		
	
jQuery('#abaut h1 span').addLivicon({
  name : "address-book",
  size : 32,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
  jQuery('.mobmenu span').addLivicon({
  name : "responsive-menu",
  size : 28,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
  
  
  jQuery('.moduletable.readelse h3 span').addLivicon({
  name : "list",
  size : 16,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
  
 jQuery('.getsite a span').addLivicon({
  name : "rocket",
  size : 16,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
   jQuery('#getcoolsite a.btn span').addLivicon({
  name : "rocket",
  size : 22,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
       jQuery('.allportf a span').addLivicon({
  name : "key",
  size : 19,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });

     jQuery('.jsn-form-submit span').addLivicon({
  name : "rocket",
  size : 17,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });

  
 jQuery('#popup h5 span').addLivicon({
  name : "mail",
  size : 28,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
    jQuery('.rightblock .populartag h3 span').addLivicon({
  name : "tag",
  size : 21,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
        jQuery('.rightblock .searchinsite h3 span').addLivicon({
  name : "search",
  size : 21,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
      jQuery('.rightblock .mostreaded h3 span').addLivicon({
  name : "notebook",
  size : 21,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
  
jQuery('#service h3 span').addLivicon({
  name : "gears",
  size : 32,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  jQuery('#serviselist h3 span').addLivicon({
  name : "pen",
  size : 32,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
    jQuery('#benefits h2 span').addLivicon({
  name : "dashboard",
  size : 32,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
  
  
    jQuery('#portfolio h3 span').addLivicon({
  name : "image",
  size : 32,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
    jQuery('#cooperation h3 span').addLivicon({
  name : "users",
  size : 32,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
    jQuery('#partners h4 span').addLivicon({
  name : "medal",
  size : 32,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
      jQuery('#resume h3 span').addLivicon({
  name : "briefcase",
  size : 32,
  color : "#fff",
  hovercolor : "#fff",
  animate : "true",
  onparent : true
  });
  
        jQuery('#blog h4 span').addLivicon({
  name : "notebook",
  size : 32,
  color : "#2b2a29",
  hovercolor : "#2b2a29",
  animate : "true",
  onparent : true
  });
  
 jQuery(".mainmenu li a").click(function() {
        elementClick = jQuery(this).attr("href")
		elementClick = elementClick.replace("/","");
        jQuery(".mainmenu li").removeClass('active');
        jQuery(this).parent("li").addClass('active');
        destination = jQuery(elementClick).offset().top;
        jQuery("html:not(:animated),body:not(:animated)").animate({
            scrollTop: destination + 30
        }, 1100);
        return false;
    });

if(jQuery('#homepage').length > 0){
		if(window.location.hash && jQuery(window.location.hash).length > 0){ jQuery('html, body').animate({scrollTop: jQuery(window.location.hash).offset().top+30}, 100);}
	}
	else {
		   jQuery('.mainmenu li').each(function ()
  {
	   var nameurl = jQuery(this).children('a').attr('href');
		 jQuery(this).children('a').attr('href',base_url + '/' + nameurl);
		   }); 
	}
});



function progress(e, s) {
	var t = e * s.width() / 100;
	s.find("div").animate({
		width: t
	},
	700).html(e + "%")
}

function reactionPointCalc(cssSelector){
	const offset = $(cssSelector).offset();
	return offset ? offset.top - $(window).height() : Infinity;
}


// хелпер для тестирования скрола 
function showScroll(){
    /*
	console.log( $(window).scrollTop() );
	console.log( reactionPointCalc("#resume") );
    */
}


// одноразовые действия 
var flag_prem = 0;
var flag_prem_ico = 0;
var flag_about = 0;
var flag_portfolio = 0;
var flag_blog = 0;
var flag_progress = 0;

var reaction_point = 0;

// --------------- Реакции скролла -------------	
$(window).scroll(function() {
	if ( document.body.classList.contains('vencendor-front') ) {
		return;
	}
	
	
	showScroll();
    
    
	// Фон главной
	if ($(this).scrollTop() > 0 && $(this).scrollTop() < 1000) {
		
		$('.mhead').css('background-position', 'center -'+Math.round( $(this).scrollTop()/12 )+'px' );
	}
	// Преимущества заголовок
	reaction_point = reactionPointCalc("#benefits");
	
	
	if ( $(this).scrollTop() > reaction_point && flag_prem == 0 ) {
		$('#benefits .moduletable h2').animate({
			'padding-top' : "0",  
		}, 1000);
		flag_prem = 1;
	}
	if ( $(this).scrollTop() < reaction_point && flag_prem == 1 ) {
		$('#benefits .moduletable h2').animate({
			'padding-top' : "150px",  
		}, 1000);
		flag_prem = 0;
	}
	// Преимущества иконки
	if ( $(this).scrollTop() > reaction_point + 100 && flag_prem_ico == 0 ) {
		$('#benefits ul li').each( function(){
				$(this).addClass('animate');
		});
		flag_prem_ico = 1;
	}
	
	
	// Об мне заголовок
	reaction_point = reactionPointCalc("#abaut");
	if ( $(this).scrollTop() >  reaction_point && flag_about == 0 ) {
		$('#abaut .moduletable h1').animate({
			'padding-top' : "35",  
		}, 1000);
		flag_about = 1;
	}
    
    // Запуск роста для прогресс баров 

    reaction_point = reactionPointCalc("#resume")+500;
	if ( $(this).scrollTop() >  reaction_point && flag_progress == 0) {
		progressBarGrow();
        flag_progress = 1;
	}
	
	
	// Проекты заголовок
	reaction_point = reactionPointCalc("#portfolio");
	if ( $(this).scrollTop() > reaction_point && flag_portfolio == 0 ) {
		$('#portfolio .moduletable h3').animate({
			'padding-top' : "35",  
		}, 1000);
		flag_portfolio = 1;
	}
	// Блог заголовок
	reaction_point = reactionPointCalc("#blog");
	if ( $(this).scrollTop() > reaction_point && flag_blog == 0 ) {
		$('#blog .moduletable h4').animate({
			'padding-top' : "35",  
		}, 1000);
		flag_blog = 1;
	}
	
	// Блог заголовок
	reaction_point = reactionPointCalc("#question");
	if ( $(this).scrollTop() > reaction_point && flag_blog == 0 ) {
		$('#question .moduletable h3').animate({
			'padding-top' : "35",  
		}, 1000);
		flag_blog = 1;
	}
});


function header_title_apear(){
	$('.head-title').animate({
		// "margin-top":"-=150", 
		"opacity":"1",
	},100);
	$('.head-title').addClass('animate');
}

function head_icons_apear(){
	$('.mhead .icons').each( function(){
		var  obleft = Random(50, $(window).width()-100 );
		var  obtop = Random(0, 500 );
		$(this).css({
			"display":"block",
			"top":  obtop + "px",
			"left": obleft + "px",
		});
		var dir = Random(1,15);
		/*
		if(  dir % 4 ==0 ) {
			$(this).animate({"margin-top":dir}, 1500);
		} else {
			$(this).animate({"margin-left":dir}, 1500);
		}
		*/
		$(this).attr('obtop',obtop);
		$(this).attr('obleft',obleft);
		$(this).attr('dir',dir);
	});
}

function Random(min, max) {
  return Math.round(Math.random() * (max - min) + min);
}

var iconsAnimTimer = 0;

jQuery(document).ready(function($){



	
	header_title_apear();
	head_icons_apear();
	
	$(".head .mhead").mousemove(function( event ) {
	
		if( iconsAnimTimer ==0  ){
		
		$('.mhead .icons').each( function(){
			if(  $(this).attr('dir') % 4 ==0 ) {
				$(this).css("left", ( $(this).attr("obleft") *1  +  Math.round( event.pageX  /  $(this).attr('dir')*2 )) + "px");
				$(this).css("top", ($(this).attr("obtop") *1  + Math.round( event.pageY  /  $(this).attr('dir')*2  )) + "px" );
				
			} 
			if(  $(this).attr('dir') % 4 ==1 ) {
				$(this).css("left", ( $(this).attr("obleft") *1  -  Math.round( event.pageX  / $(this).attr('dir')*2 )) + "px");
				$(this).css("top", ($(this).attr("obtop") *1  + Math.round( event.pageY  /  $(this).attr('dir')*2  )) + "px" );
			}
			if(  $(this).attr('dir') % 4 ==2 ) {
				$(this).css("left", ( $(this).attr("obleft") *1  +  Math.round( event.pageX  / $(this).attr('dir')*2 )) + "px");
				$(this).css("top", ($(this).attr("obtop") *1  - Math.round( event.pageY  /  $(this).attr('dir')*2  )) + "px" );
			}
			if(  $(this).attr('dir') % 4 ==3 ) {
				$(this).css("left", ( $(this).attr("obleft") *1  -  Math.round( event.pageX  / $(this).attr('dir')*2 )) + "px");
				$(this).css("top", ($(this).attr("obtop") *1  - Math.round( event.pageY  /  $(this).attr('dir')*2  )) + "px" );
			}
		});
			iconsAnimTimer =1 ;
			setTimeout(" iconsAnimTimer = 0 ; ",500);
		}
	
	});
		
	//set animation timing
	var animationDelay = 2500,
		//loading bar effect
		barAnimationDelay = 3800,
		barWaiting = barAnimationDelay - 3000, //3000 is the duration of the transition on the loading bar - set in the scss/css file
		//letters effect
		lettersDelay = 50,
		//type effect
		typeLettersDelay = 150,
		selectionDuration = 500,
		typeAnimationDelay = selectionDuration + 800,
		//clip effect 
		revealDuration = 600,
		revealAnimationDelay = 1500;

	function animateHeadline($headlines) {
		var duration = animationDelay;
		$headlines.each(function(){
			var headline = $(this);
			
			if(headline.hasClass('loading-bar')) {
				duration = barAnimationDelay;
				setTimeout(function(){ headline.find('.cd-words-wrapper').addClass('is-loading') }, barWaiting);
			} else if (headline.hasClass('clip')){
				var spanWrapper = headline.find('.cd-words-wrapper'),
					newWidth = spanWrapper.width() + 10
				spanWrapper.css('width', newWidth);
			} else if (!headline.hasClass('type') ) {
				//assign to .cd-words-wrapper the width of its longest word
				var words = headline.find('.cd-words-wrapper b'),
					width = 0;
				words.each(function(){
					var wordWidth = $(this).width();
				    if (wordWidth > width) width = wordWidth;
				});
				headline.find('.cd-words-wrapper').css('width', width);
			};

			//trigger animation
			setTimeout(function(){ hideWord( headline.find('.is-visible').eq(0) ) }, duration);
		});
	}

	function hideWord($word) {
		var nextWord = takeNext($word);
		
		if($word.parents('.cd-headline').hasClass('type')) {
			var parentSpan = $word.parent('.cd-words-wrapper');
			parentSpan.addClass('selected').removeClass('waiting');	
			setTimeout(function(){ 
				parentSpan.removeClass('selected'); 
				$word.removeClass('is-visible').addClass('is-hidden').children('i').removeClass('in').addClass('out');
			}, selectionDuration);
			setTimeout(function(){ showWord(nextWord, typeLettersDelay) }, typeAnimationDelay);
		
		} else if($word.parents('.cd-headline').hasClass('letters')) {
			var bool = ($word.children('i').length >= nextWord.children('i').length) ? true : false;
			hideLetter($word.find('i').eq(0), $word, bool, lettersDelay);
			showLetter(nextWord.find('i').eq(0), nextWord, bool, lettersDelay);

		}  else if($word.parents('.cd-headline').hasClass('clip')) {
			$word.parents('.cd-words-wrapper').animate({ width : '2px' }, revealDuration, function(){
				switchWord($word, nextWord);
				showWord(nextWord);
			});

		} else if ($word.parents('.cd-headline').hasClass('loading-bar')){
			$word.parents('.cd-words-wrapper').removeClass('is-loading');
			switchWord($word, nextWord);
			setTimeout(function(){ hideWord(nextWord) }, barAnimationDelay);
			setTimeout(function(){ $word.parents('.cd-words-wrapper').addClass('is-loading') }, barWaiting);

		} else {
			switchWord($word, nextWord);
			setTimeout(function(){ hideWord(nextWord) }, animationDelay);
		}
	}

	function showWord($word, $duration) {
		if($word.parents('.cd-headline').hasClass('type')) {
			showLetter($word.find('i').eq(0), $word, false, $duration);
			$word.addClass('is-visible').removeClass('is-hidden');

		}  else if($word.parents('.cd-headline').hasClass('clip')) {
			$word.parents('.cd-words-wrapper').animate({ 'width' : $word.width() + 10 }, revealDuration, function(){ 
				setTimeout(function(){ hideWord($word) }, revealAnimationDelay); 
			});
		}
	}

	function hideLetter($letter, $word, $bool, $duration) {
		$letter.removeClass('in').addClass('out');
		
		if(!$letter.is(':last-child')) {
		 	setTimeout(function(){ hideLetter($letter.next(), $word, $bool, $duration); }, $duration);  
		} else if($bool) { 
		 	setTimeout(function(){ hideWord(takeNext($word)) }, animationDelay);
		}

		if($letter.is(':last-child') && $('html').hasClass('no-csstransitions')) {
			var nextWord = takeNext($word);
			switchWord($word, nextWord);
		} 
	}

	function showLetter($letter, $word, $bool, $duration) {
		$letter.addClass('in').removeClass('out');
		
		if(!$letter.is(':last-child')) { 
			setTimeout(function(){ showLetter($letter.next(), $word, $bool, $duration); }, $duration); 
		} else { 
			if($word.parents('.cd-headline').hasClass('type')) { setTimeout(function(){ $word.parents('.cd-words-wrapper').addClass('waiting'); }, 200);}
			if(!$bool) { setTimeout(function(){ hideWord($word) }, animationDelay) }
		}
	}

	function takeNext($word) {
		return (!$word.is(':last-child')) ? $word.next() : $word.parent().children().eq(0);
	}

	function takePrev($word) {
		return (!$word.is(':first-child')) ? $word.prev() : $word.parent().children().last();
	}

	function switchWord($oldWord, $newWord) {
		$oldWord.removeClass('is-visible').addClass('is-hidden');
		$newWord.removeClass('is-hidden').addClass('is-visible');
	}
	
	
	
	  jQuery(".nlist li a").click(function () {
    elementClick = jQuery(this).attr("href")
    destination = jQuery(elementClick).offset().top;
    jQuery("html:not(:animated),body:not(:animated)").animate({scrollTop: destination + 30}, 1100);
    return false;
  });
		var $menu = jQuery(".navlist");

		jQuery(window).scroll(function(){
            if ( jQuery(this).scrollTop() >900 && $menu.hasClass("default") ){
                $menu.removeClass("default").addClass("fixed");
            } else if(jQuery(this).scrollTop() <=900 && $menu.hasClass("fixed")) {
                $menu.removeClass("fixed").addClass("default");
            }
        });
		
		
			window.onscroll = function() {	
			
		jQuery('.nlist li').each(function() {
			var title = jQuery(jQuery(this).children('a[href^="#"]').attr("href"));
			if (title.length > 0){
				if 
				(
					jQuery(this).children('a[href^="#"]').offset().top >= title.offset().top &&
					jQuery(this).children('a[href^="#"]').offset().top <= title.offset().top + title.height()
				) {
					jQuery(this).addClass("active").siblings().removeClass("active");
				}else{
					jQuery(this).removeClass("active");
				}
			}
		});
	
	};
	jQuery.lockfixed(".rightblock .modul",{offset: {top: 10, bottom: 674}});
});



   var timeoutID;
function delayedAlert() {
  timeoutID = window.setTimeout(slowAlert, 3000);
}
function dAlert() {
  timeoutID = window.setTimeout(slowAlert, 600000);
}
delayedAlert();
function slowAlert() {
 
}
