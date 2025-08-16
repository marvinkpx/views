<style>
.footer-top {
    border-top: 4px solid #b60107;
    background: #111517;
    padding: 66px 0;
}
h4.site-name {
    color: #fff;
    font-size: 16px;
    font-weight: 500;
    line-height: 24px;
    margin-bottom: 28px;
}
.alamat {
    color: #bebec8;
    margin: 24px 0;
}
.footer-social-wrap {
    color: #fff;
}
.footer-title {
    color: #fff;
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 8px;
}
.menu-footer {
    padding: 0;
    list-style: none;
}
footer a {
    color: #ffffff;
    margin: 8px 0;
    display: inline-block;
}
footer a:hover, a:focus {
    color: #ffffff;
    text-decoration: underline;
}
footer .hidden-md a {
    margin: 0px 0;
}
.peta iframe {
    max-width: 100%;
    height: 240px;
    border: none;
}
.footer-bottom {
    background-color: #f7941d;
    /*height: 80px;*/
    padding: 24px 0;
    color: #fff;
    line-height: 32px;
    font-weight: 400;
    letter-spacing: 0.2px;
}
@media screen and (max-width: 767px){
    .footer-title {
        margin-top: 40px;
    }
    .footer-bottom {
        height: unset;
    }
}


.bottom-links {
        height: 50px;
        display: block;
        float: right;
        margin-top: 5px;
    }
</style>
<footer>
	<div class="footer-bottom col-md-12 col-xs-12">
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-xs-6 hidden-xs hidden-sm">
					<div class="pull-leff">
					    <p style="margin:unset; color:#fff" ><?= $pengaturan->copyright ?>. Website by <a href='https://www.rumahmedia.com'>Bali Web Design</a></p>
				    </div>
				</div>
				<div class="col-md-4 col-xs-6 hidden-xs hidden-sm">
				    <div class="pull-right">
				        <div class="footer-social-wrap">
    						<span>Follow Us : </span>
    						<?php
                                $media=$model->searchdatasort(null,null, 'media', null, null, null, 'id', 'DESC');
                                if(!empty($media)){
                                    foreach ($media as $media)
                                    { ?>
                                        <a target="_blank" href="<?= $media->url ?>"style="">
                                            <i style="font-size:20px; width:30px; color:#fff; padding-left:20px" class="fa fa-<?= strtolower($media->title) ?>"></i>
                                        </a>
                                    <?php }
                                }
                            ?>
    					</div>
    					
                    </div>
				</div>
			</div>
		</div>
	</div>
	<!-- .footer-bottom -->
</footer>