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
        background: #9a0000;
        padding: 18px 0;
        text-align: left;
    }
    .hc-copyright1-box {
        background: #9a0000;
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
<div class="col-md-12 col-xs-12 hc-footer hc-spacer-top hc-spacer-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="hc-footer-logo">
                  <a href="<?= base_url()?>"><img alt="<?= $pengaturan->company?>" src="<?= base_url('public/uploads/'.$pengaturan->background)?>" alt="logo"></a>
                </div>
            </div>
            <div class="col-md-12 col-xs-12">
                <ul class="hc-footer-contact-list">
                    <li>
                        <div class="hc-foot-contact-box">
                            <h2>Alamat</h2>
                            <p><?= $pengaturan->address ?></p>
                         </div>
                    </li>
                    <li>
                        <div class="hc-foot-contact-box">
                            <h2>Telp</h2>
                            <p><?= $pengaturan->phone ?></p>
                         </div>
                    </li>
                    <li>
                        <div class="hc-foot-contact-box">
                            <h2>Email</h2>
                            <p><?= $pengaturan->email ?></p>
                         </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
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
                                    <i style="font-size:20px; width:30px; color:#fff" class="fa fa-<?= $media->title ?>"></i>
                                </a>
                            <?php }
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>