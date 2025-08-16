<style>
    @media screen and (max-width: 767px){
        .markotop1{
            margin-top:20px;   
        }
        
    }
</style>
<style>
    .event-date {
        text-align: center;
        width: 60px;
        background-color: #eee;
        border: 1px solid #ddd;
        padding: 5px;
        border-radius: 3px;
    }
    .ce-menu-container {
        background: #b60107;
        display: block;
        float: left;
        width: 100%;
        color: #fff;
        position: relative;
        margin-bottom: 1px;
    }
    .ce-menu-container:hover {
        background: #FD2A27;
    }
    .ce-menu-container:hover .icon-text-ce {
        transform: translate(5px,2px);
        opacity: 1;
    }
    .ce-menu-container:hover .text-ce {
        transform: translate(-5px,0);
    }
    .flaticon-right-arrow:before {
        font-family: FontAwesome;
        content:"\f061";
    }
    .icon-text-ce {
        transform: translate(-10px,0);
        opacity: 0;
    }   
    .text-ce-wrp > span {
        display: inline-block;
    }
    .icon-ce {
        width: 60px;
        float: left;
        border-right: 1px solid #fff;
        padding: 10px;
        z-index: 0;
        position: relative;
    }
    .text-ce-wrp {
        float: left;
        padding: 23px 15px;
    }
    a{
        -webkit-transition: all .3s ease-in-out;
    }
    .center-excelent > a:hover, a:focus {
        color: #fff;
    }
</style>
<div class="col-md-4 col-xs-12">
    <div class="col-md-12 col-xs-12 no-pad" style="margin-top:0px">
        <p style="color:#b60107; font-size:20px;margin-bottom: 15px;"><b>Berita Terbaru</b></p>
        <div class="col-md-12" style="padding:unset">
            <?php
            $berita = $model->searchdatasort('5','0', 'berita', null, null, 'status="Show"', 'date', 'DESC');
            if (!empty($berita)){
                foreach ($berita as $berita){ ?>
    				<div class="cp-news-list" style="">
    					<ul class="col-xs-12" style="list-style:none; padding:0px">
    						<li class="col-md-4 col-xs-4" style="padding:0px">
    							<div class="">
    							    <a href="<?= base_url('berita/'.$berita->slug)?>">
        								<img src="<?= base_url('public/uploads/berita/'.$berita->img)?>" alt="<?= $berita->title ?>" style="width:100%">
        							</a>
    							</div>
    						</li>
    						<li class="col-md-8 col-xs-8">
    							<div class="cp-post-content">
    								<span style="font-size:11px"><i class="fa fa-clock-o"></i> <?= conHari($berita->date);?>, <?= format_date_in($berita->date); ?></span>
    								<a href="<?= base_url('berita/'.$berita->slug)?>">
    								    <p style="font-size:12px; line-height:unset">
    								        <b><?= $berita->title ?></b>
    								    </p>
    								</a>
    							</div>
    						</li>
    					</ul>
    				</div>
                <?php }
            } ?>
        </div>
    </div>
</div>