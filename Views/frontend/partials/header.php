<style>
    .cp-topbar, .cp-mega-menu>ul>li>a:hover, .cp-mega-menu>ul>li:hover>a, .cp-mega-menu .drop-down.full-width.col-4 ul.sub-menu li a:hover, .drop-down.full-width.text-links li:hover, .drop-down.full-width.text-links li:hover a, .cp-mega-menu .search-bar:hover, .loadmore, .pagination-holder .pagination>.active>a, .pagination-holder .pagination>.active>span, .pagination-holder .pagination>.active>a:hover, .pagination-holder .pagination>.active>span:hover, .pagination-holder .pagination>.active>a:focus, .pagination-holder .pagination>.active>span:focus, .most-commented ul li i, .sidebar .cat-holder .count, .sidebar .widget .cp-newsletter-holder .btn.btn-submit, .cp-cart-button .cart-button, .footer .material .material-bar::before, .footer .material .material-bar::after, .footer .form-widget .btn-submit, .cp-category-mainpost-style-4 .cp-post-content, .cp-single-post .cp-post-content blockquote:before, .cp-comments-form .btn-submit, .audioplayer-playpause, .p404 .btn-submit, .cp-review-form .btn-submit, .cp-contact-form .btn-submit, .toggle-map, .cp-login-form .btn-submit, .cp-login-form .or-sp strong, .load, .cp-mega-menu .slogo {
        background-color: #9a0000;
    }
    .pagination > .active > a, .pagination > .active > span, .pagination > .active > a:hover, .pagination > .active > span:hover, .pagination > .active > a:focus, .pagination > .active > span:focus {
        background-color: #9a0000;
        border-color: #9a0000;
    }
    .carousel-inner > .item {
        height: unset; 
    }
    .collapse.in {
        height: unset;
    }
    .sm-simple a, .sm-simple a:hover, .sm-simple a:focus, .sm-simple a:active{
        font-size: 11px;
        font-weight: bold;
    }
    .sticky{ /*CSS Sticky ternyata sudah ada*/   
        box-shadow: 12px 0 13px rgba(0, 0, 0, 0.1);
        position: fixed;
        z-index: 5;
        top:0;
    }
    @media screen and (max-width: 767px){
        #defaultNavbar1 {
            background: #0e29cd;
            padding-top: 5%;
            width:100%;
        }
         .navbar-collapse.in {
            display: block;
            height: 320px !important;
        }
        .hede{
            padding:unset !important;
            background-color: #b60107;
        }
        .wow{
            background: #b60107;
        }
        .navbar-default .navbar-toggle {
            background-color: unset;
        }
        .navbar-default .navbar-toggle .icon-bar {
            /*background-color: #fff;*/
            background-color: #000;
        }
        .navbar-default .navbar-toggle:hover, .navbar-default .navbar-toggle:focus {
            background-color: unset;
        }
    }
    @media screen and (min-device-width: 768px) and (max-device-width: 1024px) {
        #defaultNavbar1 {
            /*background: transparent !important;*/
            background: #0e29cd;
            padding-top: 5%;
            width:100%;
        }
        .navbar-collapse.collapse {
            display: none !important;
        }
         .navbar-collapse.in {
            display: block !important;
            height: 500px !important;
        }
        .hede{
            padding:unset !important;
            background-color: #b60107;
        }
        .wow{
            background: #b60107;
        }
        .navbar-default .navbar-toggle {
            background-color: unset;
        }
        .navbar-default .navbar-toggle .icon-bar {
            background-color: #fff;
        }
        .navbar-default .navbar-toggle:hover, .navbar-default .navbar-toggle:focus {
            background-color: unset;
        }
        .navbar-toggle {
            display: block;
        }
        .hc-blog-title{
            font-size:16px !important;
        }
    }
    @media screen and (min-width: 767px){
       .sm-simple ul li a {
           padding:15px 10px !important;
       }
       .wow{
           padding:unset;
       }
       .sm-simple ul a.has-submenu {
            padding-right: 30px !important;
        }
    }
    #cari:hover{
        animation: hover-expand .2s linear 0s forwards;
        -moz-animation: hover-expand .2s linear 0s forwards;
        -ms-animation: hover-expand .2s linear 0s forwards;
        -o-animation: hover-expand .2s linear 0s forwards;
        -webkit-animation: hover-expand .2s linear 0s forwards;
    }
    .navbar-collapse input[type=text] {
      width: 100%;
      box-sizing: border-box;
      border: 2px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
      background-color: white;
      background-image: url('https://www.w3schools.com/howto/searchicon.png');
      background-position: 10px 5px; 
      background-repeat: no-repeat;
      padding: 5px 20px 5px 40px;
      -webkit-transition: width 0.4s ease-in-out;
      transition: width 0.4s ease-in-out;
    }

</style>
<style>
    .hc-btn {
        display: inline-block;
        min-width: 140px;
        background: #0066b4;
        color: #fff;
        text-transform: capitalize;
        outline: none;
        padding: 10px 20px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 400;
        text-align: center;
        vertical-align: middle;
        border: none;
        border-radius: 50px;
        transition: 0.3s;
        max-width: max-content;
        line-height: normal;
        position: relative;
        box-shadow: 0px 0px 0px 4px rgb(245 245 245 / 95%);
    }
    .hc-btn:hover {
        background: #b60107;
        color: #fff;
        box-shadow: 0px 0px 0px 4px rgb(245 245 245 / 95%);
        transform: scale(1.05);
        text-decoration: none;
    }
    .navbar-toggle {
        float:left;
    }
</style>
<div class="">
    <nav class="navbar navbar-default img-rounded" style="width: 100%; position: relative;border:0px; padding: 0px; border-radius:0px; margin-bottom: unset;">
        <div class="col-sm-12" style="background-color:#222;font-size:13px;font-weight:bold;color:#FFFFFF;border-radius:0px;">
    		 <div class="col-sm-6">
    			<div class="pull-left" style="font-size:11px;font-family:Arial, Helvetica, sans-serif;">
    					<h5 style="margin-top:15px;font-weight:bold;color:#fff">
    						<span>
    						Last Update on  <?=date("Y-m-d H:i:s");?>
    						</span>
    					</h5>
    			</div>
    		</div>
    		<div class="col-sm-6">
    			<div class="pull-right">
    				<span>
    					<img src="<?=base_url('public/uploads/w3c20.png');?>" border="0">
    				</span>
    			</div>
    		</div>	
    	</div>
    	
        <!--Banner untuk Mobile-->
        <div class="col-xs-12 hidden-md hidden-lg" style="padding: 0px 0px; z-index:1">
            <a href="<?= base_url() ?>">
            <!--<img alt="<?= $pengaturan->company?>" class="hidden-md hidden-lg img-responsive" style="margin-left:0px; margin-top:5px" src="<?= base_url('public/uploads/'.$pengaturan->header) ?>"> -->
            <!--<img alt="<?= $pengaturan->company?>" class="hidden-md hidden-lg img-responsive" style="margin-left:0px; margin-top:0px; width:100%" src="<?= base_url('public/uploads/'.$pengaturan->background) ?>">-->
            <!--    <img alt="<?= $pengaturan->company?>" class="hidden-md hidden-lg img-responsive" style="margin-left:0px; margin-top:5px" src="<?= base_url('public/uploads/'.$pengaturan->header) ?>">-->
            <img alt="<?= $pengaturan->company?>" class="hidden-md hidden-lg img-responsive" style="margin-left:0px; margin-top:0px;" src="<?= base_url('public/uploads/'.$pengaturan->background) ?>">
            </a>
        </div>
        
        <!--Banner untuk Desktop-->
        <div class="col-md-12 col-xs-12 hidden-sm hidden-xs" style="padding: unset; z-index:1">
            <div style="background-color:#ffffff;background:url(<?= base_url('public/uploads/'.$pengaturan->background) ?>);padding:0px;height:33vh; class="img-responsive">
        	    <!--<img src="<?= base_url('public/uploads/'.$pengaturan->header) ?>" class="img-responsive">-->				
        	</div>
        </div>
        <!--<div class="col-sm-12" style="background-color:#0e29cd;margin-top: 0px;height:20px;"></div>-->
        <div class="col-md-12 col-xs-2 hidden-lg hidden-md" style="color:#000;padding: 0px 0px; float:right;text-align:right; ">
            <style>
                .dropdown-menu {
                    left:unset;
                    margin:unset;
                    right: 5px;
                }
                @media screen and (max-width: 767px){
                    .dropdown-menu {
                        left: 0px !important;
                    }
                }
            </style>
            <!--navbar hamburger-->
            <div class="" style="display: inline-block;padding:0px 0px; padding-right:0px;  z-index:10;">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#defaultNavbar1"
                        aria-expanded="false" style="z-index: 11111; margin-top:15px; margin-right:unset;border: 0px;"><span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span></span>
                </button>
            </div>
        </div>
        <div class="col-sm-12" style="padding:unset;background-color:#f79400">
            <div class="collapse navbar-collapse" id="defaultNavbar1" style="float: right; padding:unset">
                <ul class="nav navbar-nav mytopnav nav-justified" style="margin-left:unset; z-index:500000;">
                    <?php
                        echo menunavbar();
                    ?>
                </ul>
            </div>
        </div>
        <div class="col-sm-12" style="background-color:#0e29cd;padding-top:0px;height:20px;"></div>
        <div class="col-sm-12" style="background-color:#f79400;padding-top:0px;height:20px;"></div>
    </nav>
</div>
