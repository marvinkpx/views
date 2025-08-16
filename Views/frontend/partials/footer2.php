    	 <style>
        	.shortcut-buttons.mainsocut {
            	border-radius: 20px;
            	margin-top: -130px;
            	margin-bottom: 40px;
            }	
            .contact-us-wrapper {
                padding: 50px 0 30px 0;
                background: #9a0000;
            }
            .contact-us-wrapper .maincontent {
                color: #fff;
                text-align: left;
            }
            .maincontent {
                clear: both;
                width: 80%;
                max-width: 90em;
                margin: 0 auto;
                padding: 1em 0;
                color: #fff;
                line-height: 1.5em;
                position: relative;
            }
            .group {
                zoom: 1;
            }
            .section {
                clear: both;
                padding: 0;
                margin: 0;
            }
            .group:after, .group:before {
                content: "";
                display: table;
            }
            .tis > .col:first-child {
                margin-left: 0;
            }
            .span_2_of_5 {
                width: 39.64%;
            }
            .tis > .col {
    display: inline-block;
}
.cwhite {
    color: #fff;
}
.contact-us-wrapper h2 {
    font-size: 24pt;
    font-weight: 800;
    letter-spacing: 7pt;
    line-height: 1;
    text-transform: uppercase;
    margin-bottom: 0.3em;
}
.contact-us-wrapper .contact-details {
    padding-top: 30px;
}
.tbl-contacts {
    width: 100%;
}
table {
    border-collapse: collapse;
    border-spacing: 0;
    margin-bottom: 1.4em;
    width: 100%;
}
tbody {
    display: table-row-group;
    vertical-align: middle;
    border-color: inherit;
}
.tbl-contacts tr td:first-child {
    width: 60px;
}
.tbl-contacts td {
    vertical-align: top;
}
caption, td, th {
    padding: 0.25em 10px 0.25em 5px;
}
.span_3_of_5 {
    width: 59%;
}
.enquiry-holder {
    padding-top: 30px;
}
.tbl-enquiry tr td {
    padding-left: 0;
}
.tbl-enquiry td {
    vertical-align: top;
    width: 50%;
}
.tbl-enquiry td input, .tbl-enquiry td textarea {
    border: 1px solid #9a0000 !important;
}
.contact-us-wrapper h6 {
    margin-bottom: 3px;
}
.contact-us-wrapper p {
    color: #fff;
    margin-bottom: 1.5em;
}

.tbl-enquiry textarea {
    min-height: 129px!important;
    resize: none;
}
textarea {
    overflow: auto;
    vertical-align: top;
}
.div-tbl {
    display: table;
    width: 100%;
}
.div-tr {
    display: table-row;
}
.div-tc {
    display: table-cell;
    vertical-align: top;
}
.code-input {
    max-width: 150px!important;
}
.cc-code2 {
    font-weight: 800;
    font-size: 30px;
    padding-right: 20px;
    padding-left: 30px;
    padding-top: 15px;
    position: relative;
}
.div-tr .div-tc:last-child {
    text-align: right;
}
</style>
<div class="contact-us-wrapper col-md-12 col-xs-12" id="contactus">
	<div class="maincontent">
		<div class="tis">
			<div class="col span_2_of_5">
				<h3 class="cwhite">Kontak</h3>
				<br>
				<div class="contact-details">
					<table class="tbl-contacts" cellpadding="0" cellspacing="">
						<tbody><tr>
							<td>
								<div class="contacts-icons">
									<img width="40" height="40" alt="<?= $pengaturan->company ?>" src="<?= base_url('public/images/icon-address.png')?>">
								</div>
							</td>
							<td>
								<h6 class="cwhite">Alamat</h6>
								<p><?= $pengaturan->address ?></p>
							</td>
						</tr>
						
						<tr>
							<td>
								<div class="contacts-icons">
									<img width="40" height="40" alt="<?= $pengaturan->company ?>" src="<?= base_url('public/images/icon-phone.png')?>">
								</div>
							</td>
							<td>
								<h6 class="cwhite">Phone</h6>
								<p><?= $pengaturan->phone ?></p>
							</td>
						</tr>
						
						<tr>
							<td>
								<div class="contacts-icons">
									<img width="40" height="40" alt="<?= $pengaturan->company ?>" src="<?= base_url('public/images/icon-email.png')?>">
								</div>
							</td>
							<td>
								<h6 class="cwhite">Email</h6>
								<p><a style="color:#fff" href="mailto:<?= $pengaturan->email ?>"><?= $pengaturan->email ?></a></p>
							</td>
						</tr>
					</tbody></table>
				</div>
			</div>
			<div class="col span_3_of_5 hidden-xs hidden-sm">
				<h3 class="cwhite">Lokasi</h3>
				<br>
				<?php 
				    $map = $model->getSpecificData('embed', array('type' => 'map'));
				?>
				<div class="col-md-12">
				<iframe src="<?= $map->embed ?>" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
				</div>
			</div>
		</div>
	</div>
</div>
<style>
    .site-footer>.wrap, .site-partners>.wrap {
        margin: 0 auto;
        padding-right: 0.75em;
        padding-left: 0.75em;
        max-width: 76.5em;
        width: 100%;
    }
    .site-footer {
        padding: 20px 0;
        background: #023c5f;
    }
    .site-footer p {
        margin: 0 !important;
        color: #fff;
        font-weight: 500;
        font-size: .875em;
        line-height: 1.5;
    }
    .text-xs-center {
        text-align: center;
    }
    .site-footer p .space {
        display: inline-block;
        margin: 0 10px;
        color: #fff;
        font-size: 18px;
        line-height: 21px;
    }
    .site-footer p .highlight, .site-footer p a, .site-footer p a:focus, .site-footer p a:hover {
        color: #fff;
        text-decoration: none;
    }
</style>
<style>
    .hc-footer {
        background: #9a0000;
    }
    .hc-footer-logo {
        text-align: center;
    }
    .hc-spacer-bottom {
        padding-bottom: 80px;
    }
    .hc-spacer-top {
        padding-top: 80px;
    }
    .hc-footer-contact-list {
        display: grid;
        grid-template-columns: repeat(3,1fr);
        text-align: center;
        margin-top: 40px;
        padding-top: 40px;
        padding-bottom: 40px;
        border-top: 1px solid #fff;
        border-bottom: 1px solid #fff;
    }
    .hc-footer-contact-list li {
        border-right: 1px solid #fff;
    }
    .hc-footer-contact-list li:last-child {
        border: none;
    }
    .hc-foot-contact-box h2 {
        font-size: 22px;
        margin-bottom: 5px;
    }
    .hc-foot-contact-box h2, .hc-foot-contact-box p, .hc-footer-links li a {
        color: #fff;
    }
    .hc-foot-contact-box p {
        margin-bottom: 0;
    }
   .hc-footer-contact-list li {
        list-style: none;
    }
    .hc-footer-links {
        padding-top: 40px;
    }
    .hc-footer-links li {
        display: block;
        margin-bottom: 10px;
        position: relative;
        padding-left: 25px;
    }
    .hc-footer-links li:before {
        position: absolute;
        content: '';
        left: 0;
        width: 10px;
        height: 2px;
        background: #fd9678;
        top: 0;
        bottom: 0;
        margin: auto;
    }
    .hc-copyright {
        background: #810101;
        padding: 18px 0;
        text-align: left;
    }
    .hc-copyright1-box {
        background: #810101;
        text-align: right;
    }
    .hc-copyright p {
        margin-bottom: 0;
        color: #fff;
    }
    @media screen and (max-width: 767px){
        .hc-footer-contact-list {
            grid-template-columns: repeat(1,1fr);
            padding-inline-start: 0px;
        }
        .hc-footer-contact-list li {
            border-right: 0px solid #fff;
            border-bottom: 1px solid #fff;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .hc-footer-contact-list li:last-child {
            padding-bottom: 0;
            margin-bottom: 0;
        }
        .hc-copyright1-box {
            text-align: center;
        }
    }
    .hc-copyright-box a {
        color: #fff;
    }
    @media screen and (max-width: 1024px){
        .hc-copyright1-box {
            text-align: center;
        }
        .hc-copyright-box {
            text-align: center;
        }
    }
</style>
<div class="col-md-12 col-xs-12 hc-copyright">
    <div class="container">
        <div class="row">                
            <div class="col-md-9 col-sm-12 col-xs-12">
                <div class="hc-copyright-box">
                    <p><?= $pengaturan->copyright ?></p>
                </div>
            </div>         
            <div class="col-md-3 col-sm-12 col-xs-12">
                <div class="hc-copyright1-box">
                    <?php
                        $media=$model->searchdatasort(null,null, 'media', null, null, null, 'id', 'DESC');
                        if(!empty($media)){
                            foreach ($media as $media)
                            { ?>
                                <a target="_blank" href="<?= $media->url ?>"style="">
                                    <i style="font-size:20px; width:30px; color:#fff" class="fa fa-<?= strtolower($media->title) ?>"></i>
                                </a>
                            <?php }
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>