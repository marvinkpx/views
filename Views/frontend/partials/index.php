<?= $this->extend('frontend/template') ?>
<?= $this->section('content') ?>
<style>
    @media screen and (min-width: 767px){
        div.owl-nav {
            float: right;
            margin-top: -650px;
            font-size:20px;
        }
        div.olo div.owl-nav {
            float: right;
            margin-top: -640px;
            font-size:20px;
        }
        div.owl-four div.owl-nav {
            float: right;
            margin-top: -120px;
            font-size:20px;
        }
        div.ala div.owl-nav {
            float: right;
            margin-top: -405px;
            font-size:20px;
        }
        .owl-carousel .owl-nav button.owl-prev{
            background:#ecf0f3 !important;   
            border-radius:10px;
            padding:0px 10px !important;   
            margin-right:5px !important;   
            border:2px solid #aaaaaa;
        }
        .owl-carousel .owl-nav button.owl-next{
            background:#ecf0f3 !important;   
            border-radius:10px;
            padding:0px 10px !important;   
            margin-left:5px !important; 
            border:2px solid #aaaaaa;
        }
        .owl-carousel .owl-dots.disabled{
            display: none !important;
        }
        .aselole{
            margin-top:30px;
        }
        .kotak {
            padding: 20px 0px 20px 30px;
        }
    }
    @media screen and (max-width: 767px){
        .mas{
            margin-top: 25px;
        }
        .papada{
            padding:unset;
        }
        .owl-carousel .owl-dots.disabled, .owl-carousel .owl-nav.disabled {
        display: none !important;
        }
        div.owl-dots {
        display: none !important;
        }
        .markotop{
            margin-top:30px;   
        }
        .popon{
            font-size:22px !important;
        }
        .popa{
            padding:unset !important;
        }
        .imag{
            width:100% !important;
        }
        .mar-top{
            margin-bottom:20px !important;
        }
    }
     .no-pad {
        padding: unset !important;
    }
    .section-divider {
        display: block;
        width: 150px;
        height: 3px;
        background: #9a0000;
        margin: 0% 0%;
        margin-bottom: 20px;
    }
   @media (max-width: 767px){
        .elementor-6 .elementor-element.elementor-element-7f8b83ec {
            margin-top: 0px !important;
        }
    }
</style>
<style>
    .owl-carousel .owl-dots.disabled, .owl-carousel .owl-nav.disabled {
        display: none !important;
    }
    div.owl-dots {
        display: none !important;
    }
</style>
<style>
    .grow:hover, .grow:focus, .grow:active {
        -webkit-transform: scale(1.1);
        transform: scale(1.1);
    }
    .grow {
        display: inline-block;
        -webkit-transition-duration: 0.3s;
        transition-duration: 0.3s;
        -webkit-transition-property: transform;
        transition-property: transform;
        -webkit-transform: translateZ(0);
        transform: translateZ(0);
        box-shadow: 0 0 1px rgb(0 0 0 / 0%);
    }
</style>
<style>
    @media screen and (min-device-width: 768px) and (max-device-width: 1024px) {
        .barbar {
            font-size: 28px;
        }
    }
</style>
<div class="col-md-12 col-xs-12 no-pad" style="background:#fff">
    
    <style type="text/css">
	#custom_carousel .item {
		color:#000;
		background-color:#0E29CD;
		padding:20px 0;
	}
	#custom_carousel .controls{
		overflow-x: auto;
		overflow-y: hidden;
		padding:0;
		margin:0;
		white-space: nowrap;
		text-align: center;
		position: relative;
		background:#0E29CD;
                            border-top:3px solid orange;
	}
	#custom_carousel .controls li {
		display: table-cell;
		width: 1%;
		max-width:90px
	}
	#custom_carousel .controls li.active {
		background-color:#eee;
		border-top:3px solid orange;
	}
	#custom_carousel .controls a small {
		overflow:hidden;
		display:block;
		font-size:10px;
		margin-top:5px;
		font-weight:bold
	}
	</style>
    <div id="custom_carousel" class="carousel slide" data-ride="carousel" data-interval="5000">
    <style type="text/css">
        #custom_carousel .item {
            color: #000;
            background-color: #0E29CD;
            padding: 20px 0;
        }

        #custom_carousel .controls {
            overflow-x: auto;
            overflow-y: hidden;
            padding: 0;
            margin: 0;
            white-space: nowrap;
            text-align: center;
            position: relative;
            background: #0E29CD;
            border-top: 3px solid orange;
        }

        #custom_carousel .controls li {
            display: table-cell;
            width: 1%;
            max-width: 90px
        }

        #custom_carousel .controls li.active {
            background-color: #eee;
            border-top: 3px solid orange;
        }

        #custom_carousel .controls a small {
            overflow: hidden;
            display: block;
            font-size: 10px;
            margin-top: 5px;
            font-weight: bold
        }
    </style>
    <!-- Wrapper for slides -->
    <div class="carousel-inner">
            <?php
            $date=date('Y-m-d');
            $slider=$model->searchdatasort(null,null, 'slider', null, null, 'date<="'.$date.'" AND (end_date>="'.$date.'" OR end_date="" OR end_date IS NULL) AND status="Show"', 'id', 'DESC');
            if (isset($slider))
            {
            $index = 0;
            foreach ($slider as $slider){?>
            <div class="item <?php if ($index == 0){?> active <?php } ?>">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6" style="color:#FFFFFF !important;">
                            <h2 style="margin-top:0px;color:#FFFFFF;"><span style="text-align:left;font-weight:bold;"><?= $slider->title?></span></h2>
                            <p>
                                <span style="color:#FFFFFF;"><!--Selasa, 18 Desember 2018--><?= format_date_in($slider->date)?></span>
                            </p>
    
                            <p style="color:#FFFFFF;">
                                <?=$slider->content;?>
                            </p>
                            <p><a href="<?=$slider->url;?>" class="btn btn-sm btn-info">Lebih Lanjut</a></p>
                        </div>
    
                        <div class="col-md-6">
                            <img src="<?= base_url('public/uploads/slider/'.$slider->img)?>" width="100%">
                        </div>
    
                    </div>
                </div>
            </div>
            <?php
            $index++;
            }
            }
            ?>
            <!-- End Item -->
        </div>
        <!-- End Carousel Inner -->
    
        <div class="controls">
            <ul class="nav">
                <?php
                $date=date('Y-m-d');
                $slider=$model->searchdatasort(null,null, 'slider', null, null, 'date<="'.$date.'" AND (end_date>="'.$date.'" OR end_date="" OR end_date IS NULL) AND status="Show"', 'id', 'DESC');
                if (isset($slider))
                {
                $index = 0;
                foreach ($slider as $slider){?>
                <li data-target="#custom_carousel" data-slide-to="<?=$index;?>" style="float: none;">
                    <a href="<?=$slider->url;?>" style="text-align:left;">
  						<img src="<?= base_url('public/uploads/slider/'.$slider->img)?>" width="100%">
  					</a>
                </li>
                <?php
                $index++;
                }
                }
                ?>
            </ul>
        </div>
        <!-- End Carousel -->
        <script type="text/javascript">
            $(document).ready(function(ev) {
                $('#custom_carousel').on('slide.bs.carousel', function(evt) {
                    $('#custom_carousel .controls li.active').removeClass('active');
                    $('#custom_carousel .controls li:eq(' + $(evt.relatedTarget).index() + ')').addClass('active');
                })
            });
        </script>
    </div>
    <div class="col-sm-12" style="background-color:#f79400;height:20px;"></div>
    <div class="col-sm-12" style="background-color:#0E29CD;padding-top:10px;padding-bottom:10px;height:40px;">
			<ul id="marquee" class="marquee">
				<li style="color: rgb(255, 255, 255); top: 0px; left: -1735.12px;" class="marquee-showing">Situs Resmi PENGADILAN TATA USAHA NEGARA KUPANG Website ini Merupakan Standarisasi Website Untuk Seluruh Badan Peradilan Dibawah Naungan Mahkamah Agung Sesuai Pedoman Rancangan Dan Prinsip Aksesibilitas Website Pengadilan</li>
			</ul>
	</div>
	
	
	<div class="" style="background-color:#FFFFFF;
								  padding: 0 !important;
								  -webkit-box-shadow: 0 0 60px 10px #999999;
								  box-shadow: 0 0 60px 10px #999999;">
        
        <div class="row">
            <div class="col-sm-12 section-infomation">
               
                <div class="col-sm-6 col-md-6 col-lg-4">
                    <h3 class="title">Informasi Publik</h3>
                    <ul class="list" style="padding-left: 0px;">
                        <li style="list-style: none;">
                            <i class="fa fa-angle-right"></i> <a href="https://www.ptun-kupang.go.id/page/jam-kerja-pelayanan-publik" target="_blank" rel="noopener noreferrer">Jam
                                Kerja Pelayanan Publik</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://www.ptun-kupang.go.id/page/tata-tertib-persidangan" target="_blank" rel="noopener noreferrer">Tata
                                Tertib di Persidangan</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://sipp.ptun-kupang.go.id/list_jadwal_sidang" target="_blank" rel="noopener noreferrer">Jadwal Sidang</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://www.ptun-kupang.go.id/page/peta-lokasi-yurisdiksi" target="_blank" rel="noopener noreferrer">Wilayah
                                Yuridiksi</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://www.ptun-kupang.go.id/page/struktur-organisasi" target="_blank" rel="noopener noreferrer">Struktur
                                organisasi</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://kepaniteraan.mahkamahagung.go.id/perkara/" target="_blank
                               " rel="noopener noreferrer">Informasi PK/Kasasi</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://www.ptun-kupang.go.id/page/tarif-panjar-biaya-perkara" target="_blank" rel="noopener noreferrer">Panjar Biaya
                                Perkara</a>
                        </li>
                        <li style="list-style: none;"><i class="fa fa-angle-right"></i> <a href="https://putusan3.mahkamahagung.go.id/pengadilan/profil/pengadilan/ptun-kupang" target="_blank" rel="noopener noreferrer">Direktori
                                Putusan</a>
                        </li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4">
                    <h3 class="title">Zona Integritas</h3>
                    <ul class="zona-list list" style="padding-left: 0px;">
                        <li style="list-style: none;"><span class="label label-lg label-primary">Area I</span>
                            <a href="#" target="_blank" rel="noopener noreferrer">Manajemen Perubahan</a>
                        </li>
                        <li style="list-style: none;"><span class="label label-lg label-primary">Area II</span>
                            <a href="#" target="_blank" rel="noopener noreferrer">Penataan Tata Laksana</a>
                        </li>
                        <li style="list-style: none;"><span class="label label-lg label-primary">Area III</span>
                            <a href="#" target="_blank" rel="noopener noreferrer">Manajemen Sistem SDM</a>
                        </li>
                        <li style="list-style: none;"><span class="label label-lg label-primary">Area IV</span>
                            <a href="#" target="_blank" rel="noopener noreferrer">Penguatan Akuntabilitas Kinerja</a>
                        </li>
                        <li style="list-style: none;"><span class="label label-lg label-primary">Area V</span>
                            <a href="#" target="_blank" rel="noopener noreferrer">Penguatan Pengawasan</a>
                        </li>
                        <li style="list-style: none;"><span class="label label-lg label-primary">Area VI</span>
                            <a href="#" target="_blank" rel="noopener noreferrer">Peningkatan Kualitas Layanan</a>
                        </li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 sidebar-information">
                    <div class="row">
                        <h3>Translate</h3>
                        <div id="google_translate_element" class="inputbox" style="width:100%;"></div>  
                            <script type="text/javascript">  
                            function googleTranslateElementInit() {
                                    new google.translate.TranslateElement({pageLanguage: 'id', includedLanguages: 'ar,en,fr,ja,zh-CN', layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false}, 'google_translate_element');
                                } 
                            </script>  
                            
                            <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"> 
                            </script> 
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <img src="<?=base_url('public/uploads/kantor_ptun_kupang.jpg');?>" class="img img-responsive" alt="predikat">
                        </div>
                    </div>

                </div>
            </div> 
            
        </div>
        <div class="row">
            <div class="col-sm-12">
                <hr>
            </div>
        </div>
        <div class="row-fluid">
            <div class="container" style="background-color:#ffffff;padding-right:0px;">
                <div class="col-sm-9">
                    <div class="row" style="padding-top:20px;">
                        <div class="col-sm-6" style="background-color:#ffffff;" align="center">
                            <img src="<?=base_url('public/uploads/informasi.png');?>">
                            <a href="https://www.ptun-kupang.go.id/page/laporan-pelayanan-informasi" style="color:#000000;">
                                <h3>Informasi Publik</h3>
                            </a>
                            Informasi Publik Pengadilan Tata Usaha Negara Kupang menampilkan informasi seputar Lembaga Peradilan yang meliputi lembaga Mahkamah Agung dan jajaran peradilan dibawahnya. Selain dari informasi perkara juga menampilkan berbagai berita terupdate dari
                            Mahkamah Agung RI.
                            <p><a href="https://www.ptun-kupang.go.id/page/laporan-pelayanan-informasi" class="btn btn-sm btn-info">Lebih Lanjut</a></p>
                            <hr>
    
                        </div>
    
                        <div class="col-sm-6" style="background-color:#ffffff;" align="center">
                            <img src="<?=base_url('public/uploads/news.png');?>">
                            <a href="https://www.ptun-kupang.go.id/berita" style="color:#000000;">
                                <h3>Index Berita</h3>
                            </a>
                            Di lajur index berita anda dapat membaca berita-berita terkini yang ada di Pengadilan Tata Usaha Negara Kupang Kegiatan-kegiatan yang diadakan di seputar Pengadilan Tata Usaha Negara Kupang maupun Kota Kupang. Berita adalah telah mengalami uji kelayakan
                            publik.
                            <p><a href="https://www.ptun-kupang.go.id/berita" class="btn btn-sm btn-info">Lebih Lanjut</a></p>
                            <hr>
                        </div>
                    </div>
                    <div class="row" style="padding-top:20px;">
                        <div class="col-sm-6" style="background-color:#ffffff;" align="center">
                            <img src="<?=base_url('public/uploads/triad-info.png');?>">
                            <a href="https://www.sipp.ptun-kupang.go.id/list_jadwal_sidang" style="color:#000000;">
                                <h3>Jadwal Sidang</h3>
                            </a>
                            Sebagai perwujudan dan pelaksanaan Keterbukaan Informasi Publik dan mendukung pelayanan, Pengadilan Tata Usaha Kupang menyediakan Jadwal Sidang yang dapat diakses baik secara Online maupun Offline. Jadwal Sidang ini bisa diakses dimanapun oleh pihak-pihak
                            yang berperkara secara realtime dan update.
                            <p><a href="https://www.sipp.ptun-kupang.go.id/list_jadwal_sidang" target="_blank" class="btn btn-sm btn-info">Lebih Lanjut</a></p>
                            <hr>
    
                        </div>
    
                        <div class="col-sm-6" style="background-color:#ffffff;" align="center">
                            <img src="<?=base_url('public/uploads/sipp.png');?>">
                            <a href="https://www.sipp.ptun-kupang.go.id" target="_blank" style="color:#000000;">
                                <h3>Penelusuran Perkara</h3>
                            </a>
                            Para pencari keadilan silahkan menelusuri perkara anda secara online pada aplikasi Sistem Informasi Penelusuran Perkara yang merupakan aplikasi resmi Mahkamah Agung dan telah digunakan di seluruh Pengadilan Tata Usaha di Indonesia.
                            <p>
                                <a href="https://www.ptun-kupang.go.id/page/pengumuman-pengadaan-langsung-pos-bantuan-hukum" target="_blank" class="btn btn-sm btn-info">Lebih Lanjut</a>
                            </p>
                            <hr>
    
                        </div>
                    </div>
            
                    <div class="row" style="margin-top:30px;">
                        <style>
                        .nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
                            color: #fff;
                            cursor: default;
                            background-color: #176CEA;
                        }
                        </style>
                        <ul class="nav nav-tabs">
                            <li class=""><a href="#permohonan-informasi" data-toggle="tab" aria-expanded="false">Prosedur Perhomonan Informasi</a></li>
                            <li class=""><a href="#prosedur-pengaduan" data-toggle="tab" aria-expanded="true">Pengaduan</a></li>
                            <li class="active"><a href="#prosedur-bankum" data-toggle="tab" aria-expanded="true">Prosedur Bantuan Hukum</a></li>
                        </ul>
                        <div id="myTabContent" class="tab-content">
                            <div class="tab-pane fade" id="permohonan-informasi">
                                <h3>Bagaimana Cara Mendapatkan Pelayanan Informasi?</h3>
                                <div class="col-sm-3">
                                    <img src="<?=base_url('public/uploads/logoptun.png');?>" width="120" height="120">
                                </div>
                                <div class="col-sm-9">
                                    Ketua Mahkamah Agung RI pada tanggal 30 Agustus 2022 telah menerbitkan Surat Keputusan Ketua Mahkamah Agung RI Nomor 2-144/KMA/SK/VIII/2022 tentang Pedoman Pelayanan Informasi di Pengadilan
                                </div>
                                <p>
                                    <a href="https://www.ptun-kupang.go.id/page/prosedur-permohonan-informasi" class="btn btn-sm btn-info">Lebih Lanjut</a>
                                </p>
                            </div>
                            <div class="tab-pane fade" id="prosedur-pengaduan">
                                <h3>Syarat dan Tata cara Pengaduan</h3>
                                <div class="col-sm-3">
                                    <img src="<?=base_url('public/uploads/logoptun.png');?>"  width="120" height="120">
                                </div>
                                <div class="col-sm-9">
                                    Mahkamah Agung RI pada tanggal 4 Juni 2009 telah menerbitkan Surat Keputusan Ketua Mahkamah Agung Republik Indonesia Nomor 76 Tahun 2009 tentang Pedoman Pengaduan di Lingkungan Lembaga Peradilan
                                </div>
                                <p>
                                    <a href="https://www.ptun-kupang.go.id/page/pedoman-pengaduan" class="btn btn-sm btn-info">Lebih Lanjut</a>
                                </p>
                            </div>
                            <div class="tab-pane fade active in" id="prosedur-bankum">
                                <h3>Bantuan Hukum Untuk Masyarakat Tidak Mampu</h3>
                                <div class="col-sm-3">
                                    <img src="<?=base_url('public/uploads/LBH.png');?>" width="120" height="120">
                                </div>
                                <div class="col-sm-9">
                                    Mahkamah Agung RI pada tanggal 9 Januari 2014 telah menerbitkan Peraturan Mahkamah Agung Republik Indonesia Nomor 1 Tahun 2014 tentang Pedoman Pemberian Layanan Hukum Bagi Masyarakat Tidak Mampu di Pengadilan
                                </div>
                                <p>
                                    <a href="https://www.ptun-kupang.go.id/page/pos-bantuan-hukum-posbakum" class="btn btn-sm btn-info">Lebih Lanjut</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div style="padding-left:10px;border-left: 5px solid orange;">
                            <h3>Pelayanan Prima, Putusan Berkualitas</h3><img src="<?=base_url('public/uploads/no.png');?>"></div>
                    </div>
                    <hr>
                   <!-- <div class="row" style="margin-top:30px; margin-bottom:20px;"> 
                        <h3>Survey Pelayanan Publik</h3>
                        <hr>
                        <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSdQxi_-pIJ496cDnVC6xuftmDpxhX0zCg7x20E81DgcaeqCZQ/viewform?embedded=true" width="760" height="500" frameborder="0" marginheight="0" marginwidth="0">Loading...</iframe>
                    </div> --> 
                  <!--  <div class="row" style="margin-top:30px; margin-bottom:20px;"> 
                        <h3>Survei Indeks Persepsi Korupsi</h3>
                        <hr>
                        <iframe src="https://docs.google.com/forms/d/e/1FAIpQLSfuFajgpwBP_je3CRneKUigCfuAn8u4eMbEMHVcJpDvx9Ijvw/viewform?embedded=true" width="760" height="500" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe>
                    </div>-->
                   <div class="row" style="margin-top:30px; margin-bottom:20px;" align="center"> 
                        <h3>Survei Kepuasan Masyarakat dan Survei Indeks Persepsi Korupsi</h3>
                        <hr>
                        <!--<iframe src="https://docs.google.com/forms/d/e/1FAIpQLSeXJyTsKyHFniPJ1w0IdTX_LZwD61tBpjkTvvGRMfWVFtgwPw/viewform?embedded=true" width="760" height="500" frameborder="0" marginheight="0" marginwidth="0">Loading…</iframe>-->
                         <img src="<?= base_url('assets/foto/survei.jpeg')?>" height="200" width="200" />
                         <h3>  link : <a href="https://survei.djmt.id/ptun_kupang">  https://survei.djmt.id/ptun_kupang </a></h3> 
                    </div>
    
                </div>
    
                <div class="col-sm-3" style="padding:0px;">
                    <div class="col-sm-12" style="background-color:#0E29CD;color:#FFFFFF;">
                        <h3>Pencarian</h3>
                        <hr>
                        <form action="<?= base_url('berita/search')?>" method="post" accept-charset="utf-8">
                            <?= csrf_field() ?>
                            <div class="input-group">
                                <input type="text" name="search" id="search"  class="form-control" placeholder="Search" style="color:black">
                                <span class="input-group-addon" style="padding:0px !important">
                                    <button type="submit" class="btn btn-block" style="padding: 0px 10px 0px 10px"><i class="fa fa-search"></i></button>
                                </span>
                            </div>
                        </form>
                        <hr>
                        <a href="https://ecourt.mahkamahagung.go.id/" target="_blank" style="font-weight:bold;font-size:12px;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-book"></i> E - Court Mahkamah Agung RI</a>
                        <a href="https://siwas.mahkamahagung.go.id/" target="_blank" style="font-weight:bold;font-size:12px;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-book"></i> Whistleblowing System MARI</a>
                        <a href="http://putusan.mahkamahagung.go.id/pengadilan/ptun-Kupang/" target="_blank" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-book"></i> Direktori Putusan</a>
                        <a href="http://ptun-Kupang.go.id/index.php/page/51/Posbakum.html" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-envelope"></i> Bantuan Hukum</a>
                        <a href="<?=site_url();?>pendaftaran-perkara" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-info-sign"></i> Pendaftaran Perkara</a>
                        <a href="http://ptun-Kupang.go.id/index.php/page/9/Statistik-Pengadilan.html" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-bullhorn"></i> Statistik Pengadilan</a>
                        <a href="<?=site_url();?>pengaduan" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-bullhorn"></i> Pengaduan Online</a>
                        <a href="http://ptun-Kupang.go.id/index.php/permohonan-informasi-publik" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-bullhorn"></i> Permohonan Informasi</a>
                        <a href="http://jdih.ptun-Kupang.go.id/" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block" target="_blank"><i class="glyphicon glyphicon-book"></i> JDIH Online</a>
                        <a href="https://www.youtube.com/@ptunkupang9707" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block" target="_blank"><i class="glyphicon glyphicon-book"></i> TV PTUN Kupang</a>
                        <a href="http://perpusmari.ptun-Kupang.go.id/" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block" target="_blank"><i class="glyphicon glyphicon-book"></i> e-Perpus</a>
                        <a href="<?=site_url();?>konsultasi-hukum-online" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block"><i class="glyphicon glyphicon-info-sign"></i> Konsultasi Hukum Online</a>
    
    
                        <h3>Pendaftaran Gugatan/ Permohonan/ Keberatan</h3>
                        <hr>
                        <style>
                            input.gsc-input,
                            .gsc-input-box,
                            .gsc-input-box-hover,
                            .gsc-input-box-focus,
                            .gsc-search-button {
                                box-sizing: content-box;
                                line-height: normal;
                            }
                        </style>
                        <a href="<?=site_url();?>gugatan-online" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block">
                            <i class="glyphicon glyphicon-info-sign"></i> Gugatan Online
                        </a>
                        <a href="<?=site_url();?>gugatan-online" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block">
                            <i class="glyphicon glyphicon-info-sign"></i> Pasal 21 UUAP Online
                        </a>
                        <a href="<?=site_url();?>gugatan-online" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block">
                            <i class="glyphicon glyphicon-info-sign"></i> Pasal 53 UUAP Online
                        </a>
                        <a href="<?=site_url();?>gugatan-online" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block">
                            <i class="glyphicon glyphicon-info-sign"></i> Sengketa KIP Online
                        </a>
                        <a href="<?=site_url();?>gugatan-online" style="font-weight:bold;color:#000000;text-align:left;" class="btn btn-md btn-info btn-block">
                            <i class="glyphicon glyphicon-info-sign"></i> Gugatan Penetapan Lokasi
                        </a>
    
                        <p></p>
                    </div>
    
                    <div class="col-sm-12" style="background-color:#f79400;color:#ffffff;">
                        <h3>Situs Terkait</h3>
                        <hr>
                        <?php
                        $situs=$model->searchdatasort(5,0, 'situs', null, null, "status='Show'", 'id', 'DESC');
                        foreach($situs as $situs){
                        ?>
                        <a href="<?=$situs->url;?>" style="font-size:12px;color:#FFFFFF;" target="_blank">
                            <p style="padding-top:5px;">
    
                            </p>
                            <table width="100%" border="0">
                                <tbody>
                                    <tr>
                                        <td valign="top" width="20%">
                                            <img src="<?=base_url('public/uploads/situs/'.$situs->img);?>" height="30">
                                        </td>
                                        <td width="80%"><?=$situs->title;?> </td>
                                    </tr>
                                </tbody>
                            </table>
    
                            <p></p>
                        </a>
                        <?php
                        }
                        ?>
    
                        <a href="<?=site_url();?>situs" class="btn btn-sm- btn-block btn-info"> View More </a>
                        <p></p>
                    </div>
    
                    <!--<div class="col-sm-12" style="background-color:#ffffff;color:#000000;">
                        <h4>Kegiatan Pengadilan</h4>
                        <hr>
                        <a href="<?=site_url();?>index.php/detail-agenda/34/Upacara-Bendera-memperingati-Hari-Sumpah-Pemuda-ke-89--pada-Tanggal-27-Oktober-2017.html" style="font-size:9px;font-weight:bold;color:#000000;">
                            <p style="padding-top:5px;">
                            </p>
                            <h5>Upacara Bendera memperingati Hari Sumpah Pemuda ke 89 pada Tanggal 27 Oktober 2017</h5>
                            <p></p>
                        </a>
                        <hr>
                        <a href="<?=site_url();?>index.php/detail-agenda/33/Kegiatan-Akreditasi-di-PTUN-Kupang-dari-tanggal-24-s.d.-26-Oktober-2017.html" style="font-size:9px;font-weight:bold;color:#000000;">
                            <p style="padding-top:5px;">
                            </p>
                            <h5>Kegiatan Akreditasi di PTUN Kupang dari tanggal 24 s.d. 26 Oktober 2017</h5>
                            <p></p>
                        </a>
                        <hr>
                        <p></p>
                    </div>-->
    
                </div>
            </div>
        </div>
    </div>
	<!-- -------------------------------------------------------------------------------------------------------------------------------------------------------------------------- !-->
	
    <style>
         @media screen and (min-width: 767px){
            .owl-stage-outer{
                padding: 20px 0px;
            }
         }
         .eapps-link{
             display:none !important;
         }
    </style>
</div>
<?= $this->endSection() ?>