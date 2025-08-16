<!DOCTYPE html>
<html lang="id">
    <head>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-219722242-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-219722242-1');
</script>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        
        <title><?= $meta_title ?></title>
        <meta name="description" content="<?= $meta_description?>">
        <meta name="title" content="<?= $meta_title ?>">
        <meta name="keyword" content="<?= $meta_keyword?>">
        
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:site" content="@<?php echo $pengaturan->company; ?>">
        <meta name="twitter:title" content="<?= $meta_title ?>">
        <meta name="twitter:creator" content="@<?php echo $pengaturan->company; ?>">
        <meta name="twitter:description" content="<?= $meta_description?>">
        <meta name="twitter:image" content="<?= $meta_image?>">
        
        <meta property="og:site_name" content="<?php echo $pengaturan->company; ?>">
        <meta property="og:image" content="<?= $meta_image?>">
        <meta property="og:image:width" content="600">
        <meta property="og:image:height" content="315">
        <meta property="og:locale" content="id_ID">
        <meta property="og:title" content="<?= $meta_title ?>">
        <meta property="og:description" content="<?= $meta_description?>">
        <meta property="og:type" content="article">
        <meta name="msapplication-TileImage" content="<?= $meta_image?>">
        <meta name="msapplication-TileImage" content="<?= $meta_image?>">
        <meta name="msapplication-TileColor" content="#b60107">
        <meta name="theme-color" content="#b60107">
            
        <link rel="shortcut icon" href="<?= base_url('public/images/'.$pengaturan->favicon)?>">
        <link rel="apple-touch-icon" href="<?= base_url('public/images/'.$pengaturan->favicon)?>">
        <link rel="apple-touch-icon" sizes="152x152" href="<?= base_url('public/images/'.$pengaturan->favicon)?>">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('public/images/'.$pengaturan->favicon)?>">
        <link rel="apple-touch-icon" sizes="167x167" href="<?= base_url('public/images/'.$pengaturan->favicon)?>">
        <link rel="icon" href="<?= base_url('public/images/'.$pengaturan->favicon)?>" sizes="32x32" />
        <link rel="icon" href="<?= base_url('public/images/'.$pengaturan->favicon)?>" sizes="192x192" />
        <link rel="apple-touch-icon" href="<?= base_url('public/images/'.$pengaturan->favicon)?>" />
        <link rel="mask-icon" href="<?= base_url('public/images/'.$pengaturan->favicon)?>" color="#b60107">
        
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/sm-simple.css');?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/sm-core-css.css');?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/bootstrap.css');?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/color.css');?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/font-awesome.css');?>">
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('public/css/jquery.contactus.min.css');?>">
        <link type="text/css" href="<?php echo base_url('public/css/jquery.marquee.min.css');?>" rel="stylesheet" title="default" media="all">
    </head>
    <style>
        #notifications {
            cursor: pointer;
            position: fixed;
            right: 0px;
            z-index: 9999;
            bottom: 0px;
            margin-bottom: 22px;
            margin-right: 15px;
            min-width: 300px; 
            max-width: 800px;  
        }
        .arcontactus-widget.arcontactus-message {
            left: 20px !important;
            right: 0px;
        }
        
        .section-infomation h3 {
            margin-bottom: 15px;
        }
        
        h3.title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0e29cd;
        }
        .fa, .fas {
            font-weight: 900;
        }

        .section-infomation .list i {
            padding-right: 8px;
            color: #0e29cd;
            font-size: 16px;
            line-height: 1;
        }
        
        .section-infomation .list li a {
            font-size: 16px;
            color: #000;
            font-weight: 700;
            font-family: "Lucida Sans Unicode", "Lucida Sans", "Lucida Grande", Arial, sans-serif;
        }
        
        .section-infomation .list li {
            margin-bottom: 10px;
        }
        
    </style>
    
    <body style="background-color: #fff">
        <div class="container" style="padding:0px;">
            <?= $this->include('frontend/partials/header') ?>
            <?= $this->renderSection('content') ?>
            <?= $this->include('frontend/partials/footer') ?>
            
            <div id="notifications"><?php echo session()->getFlashData('msg'); ?></div>    
            <div id="contact"></div>
            <!-- enabled suara this plugin -->
            <!--<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>-->
            <!--<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>-->
            <!-- end -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
            <script src="<?php echo base_url('public/js/jquery.smartmenus.min.js');?>"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
            <script src='https://www.google.com/recaptcha/api.js?render=6Ldmw7EUAAAAABLEE7bQc-bzgVmdcf20q7sN2JMV'></script>
            <script src="<?php echo base_url('public/js/jquery.contactus.min.js');?>"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>  
            <script type="text/javascript" src="<?php echo base_url('public/js/jquery.marquee.min.js');?>"></script>
            <?php 
            $kontak = $model->searchdatasort(null,null, 'kontak_kami', null, null, null, 'id', 'ASC');
            ?>
            <script type="text/javascript">
			<!--//
			var use_debug = false;
		
			function debug(){
				if( use_debug && window.console && window.console.log ) console.log(arguments);
			}
		
			// on DOM ready
			$(document).ready(function (){
				$(".marquee").marquee({
					loop: -1
					// this callback runs when the marquee is initialized
					, init: function ($marquee, options){
						debug("init", arguments);
		
						// shows how we can change the options at runtime
						if( $marquee.is("#marquee2") ) options.yScroll = "bottom";
					}
					// this callback runs before a marquee is shown
					, beforeshow: function ($marquee, $li){
						debug("beforeshow", arguments);
		
						// check to see if we have an author in the message (used in #marquee6)
						var $author = $li.find(".author");
						// move author from the item marquee-author layer and then fade it in
						if( $author.length ){
							$("#marquee-author").html("<span style='display:none;'>" + $author.html() + "</span>").find("> span").fadeIn(850);
						}
					}
					// this callback runs when a has fully scrolled into view (from either top or bottom)
					, show: function (){
						debug("show", arguments);
					}
					// this callback runs when a after message has being shown
					, aftershow: function ($marquee, $li){
						debug("aftershow", arguments);
		
						// find the author
						var $author = $li.find(".author");
						// hide the author
						if( $author.length ) $("#marquee-author").find("> span").fadeOut(250);
					}
				});
			});
			
			var iNewMessageCount = 0;
			
			function addMessage(selector){
				// increase counter
				iNewMessageCount++;
		
				// append a new message to the marquee scrolling list
				var $ul = $(selector).append("<li>New message #" + iNewMessageCount + "</li>");
				// update the marquee
				$ul.marquee("update");
			}
			
			function pause(selector){
				$(selector).marquee('pause');
			}
			
			function resume(selector){
				$(selector).marquee('resume');
			}
			//-->
                window.addEventListener('load', function(){
                    $('#contact').contactUs({
                        align: 'right',
                        reCaptcha: true,
                        reCaptchaKey: '6Ldmw7EUAAAAAPFpUQb-zuhMRUQBx7VOW0bQpKKt',
                        theme: '#b60107',
                        items: [
                            <?php 
                                foreach($kontak as $kontak){
                                    if($kontak->type=="Whatsapp"){ 
                                        $wa= $kontak->kontak;
                                        if (substr($wa,0, 1)=='0'){
                                            $wa='62'.substr($wa,1);
                                        }
                                        ?>
                                        {
                                            title: '<?= $kontak->title?>',
                                            icon: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>',
                                            href: 'https://api.whatsapp.com/send?phone=<?= $wa?>',
                                            color: '#4EB625',
                                        },
                                    <?php }else if($kontak->type=="Call"){ ?>
                                        {
                                            title: '<?= $kontak->title?>',
                                            icon: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3 6.9 28l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9l-112 48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512c256.1 0 464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z"></path></svg>',
                                            href: 'tel:<?= $kontak->kontak?>',
                                            color: '#4EB625'
                                        },
                                    <?php }else if($kontak->type=="Email"){ ?>
                                        {
                                            title: '<?= $kontak->title?>',
                                            icon: '<svg  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M464 64H48C21.5 64 0 85.5 0 112v288c0 26.5 21.5 48 48 48h416c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48zM48 96h416c8.8 0 16 7.2 16 16v41.4c-21.9 18.5-53.2 44-150.6 121.3-16.9 13.4-50.2 45.7-73.4 45.3-23.2.4-56.6-31.9-73.4-45.3C85.2 197.4 53.9 171.9 32 153.4V112c0-8.8 7.2-16 16-16zm416 320H48c-8.8 0-16-7.2-16-16V195c22.8 18.7 58.8 47.6 130.7 104.7 20.5 16.4 56.7 52.5 93.3 52.3 36.4.3 72.3-35.5 93.3-52.3 71.9-57.1 107.9-86 130.7-104.7v205c0 8.8-7.2 16-16 16z"></path></svg>',
                                            href: 'mailto:<?= $kontak->kontak?>',
                                            color: '#FF643A'
                                        },
                                    <?php }
                                }
                            ?>
                        ]
                    });
                });
            </script>
            <script>
                $(document).ready(function() {
                    $('#main-menu').smartmenus();
                });
            </script>
            <script type="text/javascript"> 
              $(window).scroll(function () {
                if ($(window).scrollTop() > 125){
            	   $('#diam').addClass('sticky');
                }
                else if ($(window).scrollTop() < 125){
            	   $('#diam').removeClass('sticky');
                }
              });
            
            </script>
            <script>
            $(document).ready(function(){
              $("#tombol_cari").hover(function(){
                $('#cari').css("display", "unset");
                }, function(){
                $('#cari').css("display", "none");
              });
            });
            </script>
            <script>
            $(document).ready(function(){
              $("#cari").hover(function(){
                $('#cari').css("display", "unset");
                }, function(){
                $('#cari').css("display", "none");
              });
            });
            </script>
            <script>   
                $('#notifications').slideDown('slow').delay(6000).slideUp('slow');
            </script>
            <script>
                var owl = $('.owl-one');
                owl.owlCarousel({
                    loop:true,
                    margin:20,
                    autoplay:true,
                    autoplayTimeout:4000,
                    autoplayHoverPause:true,
                    responsive: { 0: { items: 3 }, 1024: { items: 6 }}
                });
                var owl = $('.owl-seven');
                owl.owlCarousel({
                    loop:true,
                    margin:20,
                    autoplay:true,
                    autoplayTimeout:4000,
                    autoplayHoverPause:true,
                    responsive: { 0: { items: 3 }, 1024: { items: 7 }}
                });
                var owl = $('.owl-two');
                owl.owlCarousel({
                    loop:true,
                    margin:20,
                    autoplay:true,
                    autoplayTimeout:4000,
                    autoplayHoverPause:true,
                    responsive: { 0: { items: 1 }, 768: { items: 2 }}
                });
                var owl = $('.owl-four');
                owl.owlCarousel({
                    loop:true,
                    margin:20,
                    autoplay:true,
                    autoplayTimeout:4000,
                    autoplayHoverPause:true,
                    responsive: { 0: { items: 1 }, 768: { items: 4 }}
                });
            </script>
            <script>
              $('.gallery-popup').magnificPopup({
                type: 'image',
                removalDelay: 300,
                mainClass: 'mfp-fade',
                gallery: {
                  enabled: true
                },
                zoom: {
                  enabled: true,
                  duration: 300,
                  easing: 'ease-in-out',
                  opener: function(openerElement) {
                    return openerElement.is('img') ? openerElement : openerElement.find('img');
                  }
                }
              });
            </script>
            <script type="text/javascript">
                var htmlobjek;
                $(document).ready(function(){
                	$("#id_model").on("change",function(){
                        var value = $(this).val();
                        $.ajax({
                             url : "<?php echo base_url() ?>/home/get_data_tahun/"+value,
                             type: "POST",
                             data: {"value":value},
                             success : function(data){
                                 $('#tahun').html(' ');
                                data = JSON.parse(data);
                                console.log(data);
                                $.each(data,function(key, value)
                                {
                                    $("#tahun").append('<option value=' + value.id + '>' + value.tahun + '</option>');
                                });
                             }
                        });
                    });
                });
            </script>
        </div>
        
        <script src="https://code.responsivevoice.org/responsivevoice.js?key=I12hLzLE"></script>
        <script>(function(d){var s = d.createElement("script");s.setAttribute("data-account", "LiybEmAM2f");s.setAttribute("src", "https://cdn.userway.org/widget.js");(d.body || d.head).appendChild(s);})(document)</script><noscript>Please ensure Javascript is enabled for purposes of <a href="https://userway.org">website accessibility</a></noscript>
      <!---  <script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="82f9ff13-72e8-40d7-8f1f-b43ea7059cb2";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script> -->

    </body>
</html>