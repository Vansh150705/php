<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">


<!--  Basic Page Needs -->

<title>Pro Sport Development</title>
<meta name="description" content="">
<meta name="author" content="">

<!-- Favicon -->
<link rel="shortcut icon" href="images/favicon.ico">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<!-- Mobile Specific Meta -->
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<?php include_once("includes/header-includes.php");?>

<style type="text/css">

/* =====================
   GENERAL STYLES
   ===================== */

div > a > img:not(.image){
  width: 100%;
  height: 130px;
  margin-left: 20px;
}

.image {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

.card-container {
  box-sizing: border-box !important;
  height: 267px;
}

.card-container a {
  height: 100%;
}

.box-content {
  width: 100%;
  left: 0;
}

a {
  text-decoration: none;
}

.link-text {
  display: flex;
  height: 50px;
  background: white;
  align-items: center;
  justify-content: center;
  font-size: 1.3em;
  font-weight: bold;
}

/* =====================
   HEADER & MENU (NO FIXED / NO STICKY)
   ===================== */

/* Header stays in normal flow */
#sticky_navigation {
  position: relative;
  z-index: 10000;
  background: #fff;
}

/* Navigation above all content */
.site-navigation,
.main-navigation,
.main-navigation ul,
.main-navigation li ul {
  position: relative;
  z-index: 10001;
}

/* =====================
   SLIDER BELOW HEADER
   ===================== */

#teaser,
.flexslider {
  position: relative;
  z-index: 1;
}

/* Allow dropdowns to render outside */
.site-header,
#branding,
.container_16 {
  overflow: visible !important;
}

/* =====================
   iOS HARD FIX (CORE PART)
   ===================== */

/* iOS Safari + iOS Chrome */
@supports (-webkit-touch-callout: none) {

  /* Kill Flexslider GPU layers */
  .flexslider,
  .flexslider *,
  #teaser {
    transform: none !important;
    -webkit-transform: none !important;
    will-change: auto !important;
  }

}


/* =====================================
   EMERGENCY FIX: MENU ALWAYS ABOVE IMAGES
   ===================================== */

/* Mobile only */
@media (max-width: 768px) {

  /* Header stays on top */
  #sticky_navigation {
    position: relative;
    z-index: 999999 !important;
  }

  /* FORCE dropdown above EVERYTHING */
  .main-navigation li ul {
    position: fixed !important;
    top: 70px;              /* below header */
    left: 0;
    right: 0;
    background: #ffffff;
    z-index: 1000000 !important;

    /* visual safety */
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
  }

}





</style>



</head>
<body class="home blog two-column right-sidebar" data-twttr-rendered="true">
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v19.0" nonce="wOgAdwkT"></script>
<div id="page"> 
  
  <!-- Toolbar -->
   
  <!-- /#toolbar -->
  
  <header id="branding" class="site-header" role="banner">
    <div id="sticky_navigation" style="opacity: 1; min-height: 60px; position: relative;">
     <?php include_once("includes/smedia.php");?>
      <div class="container_16">
        <hgroup class="fleft grid_5">
          <?php include_once("includes/logo.php");?>
          <h2 id="site-description"></h2>
        </hgroup>
        <nav role="navigation" class="site-navigation main-navigation" id="site-navigation">
          <?php include_once("includes/main-menus.php");?>
        </nav>
        <!-- .site-navigation .main-navigation -->
        <div class="grid_16 mob-nav"></div>
        <div class="clear"></div>
      </div>
    </div>
  </header>
  <!-- #masthead .site-header --> 
  
  <!-- Teaser / Slider -->
  <div id="teaser">
    <div class="flexslider">
      <ul class="slides">
         <!-- <li> <img src="slider-images/Slider_image 1.png" alt="image allt"> </li> -->
          
         
         <!-- <li><a href="https://www.pria.org/courses-details.php?cid=46" target="_blank"><img src="slider-images/online-img.jpg" alt="image allt"></a> </li> -->
          
       
         <li> <img src="images/slider-image-new-1.JPG" alt="image alt"> </li>
        <li> <img src="images/slider-image-new-2.JPG" alt="image alt"> </li>
       
        <li> <img src="images/slider-image-new-3.jpg" alt="image alt"> </li>
        <li> <img src="images/slider-image-new-4.JPG" alt="image alt"> </li>
        <li> <img src="images/slider-image-new-5.jpg" alt="image alt"> 
        </li>
        <li> <img src="images/slider-image-new-6.JPG" alt="image alt"> </li>
        <li> <img src="images/slider-image-new-7.jpeg" alt="image alt"> </li>
      </ul>
      <ul class="flex-direction-nav">
        <li><a class="flex-prev" href="#">Previous</a></li>
        <li><a class="flex-next" href="#">Next</a></li>
      </ul>
    </div>
  </div>
  <div id="main" class="site-main container_16">
    <div class="inner"> 
      
      <!-- First widget areea -->
      <div class="grid_16 first-home-widget-area">
        <aside id="flexlatestnews" class="WPlookLatestNews flex-container-news">
          <div class="widget-title v2 mright mleft text-center">
            <h3>What We Do</h3>
            <div class="clear"></div>
          </div>
          <div class="entry-content v2 latestnews-body flexslider-news" >
            <ul class="slides">
              <li style="width: 100%; float: left; margin-right: -100%; position: relative; display: list-item;" class="flex-active-slide"> 
                <!--  <div class="image fright"><img class="radius" src="images/big-10.jpg" alt="Image alt"></div>-->
                <p dir="ltr" class="text-center">Founded in 2013, Pro Sport Development (PSD) works towards creating an ecosystem that utilizes sport, physical activity and play to empower young people by enhancing their health and well-being, building life skills, and addressing gender inequality, to enable them to become leaders in the future.</p>
              </li>
            </ul>
          </div>
        </aside>
      </div>
      <div class="grid_16 entry-content v2">
        <aside id="flexlatestnews" class="WPlookLatestNews flex-container-news">
          <div class="widget-title v2 mright mleft text-center">
            <h3>Why We Exist</h3>
            <div class="clear"></div>
          </div>
        </aside>
        <p dir="ltr" class="text-center">Young people, especially girls, from marginalized and underserved communities in India face significant socio-economic challenges due to inadequacies in their education and a lack of opportunities to develop critical life skills. They lack access to basic services and opportunities for adequate growth and development. Due to these deficiencies, they face greater hurdles in dealing effectively with the demands and challenges of everyday life, hence decreasing their chances of enrolling in higher education and/or gaining meaningful employment in the future.</p>
       <img src="images/why-we-exist.png" class="expertise" />
       <!--<ul style="list-style-type: disc">-->
       <!--    <li>3 in 4 young people aged 15 to 24 years across 92 countries, including India, are not on track to gain essential employment skills, highlighting a significant skills gap (Unicef, 2022)</li>-->
       <!--    <li>1 in 3 ever-married women aged 18-49 years in India have experienced spousal violence</li>-->
       <!--    <li>23 million girls in India drop out of school annually</li>-->
       <!--</ul>-->
       <!-- <div class="grid_5expertise"> <img src="expertise/sports-coaching_new.jpg" class="expertise"/>
          <div class="box-content">
            <h3 class="title"><a href="sports-coaching">Sports Coaching</a></h3>
            <span class="post">&nbsp;</span> </div>
          <ul class="icon">
            <li><a href="sports-coaching"><i class="fa fa-search"></i></a></li>
          </ul>
        </div>
        <div class="grid_5expertise"> <img src="expertise/events.jpg" class="expertise"/>
          <div class="box-content">
            <h3 class="title"><a href="http://www.prosportdev.in/events">Events</a></h3>
            <span class="post">&nbsp;</span> </div>
          <ul class="icon">
            <li><a href="http://www.prosportdev.in/events"><i class="fa fa-search"></i></a></li>
          </ul>
        </div> -->
      </div>
      <div class="clear"></div>
      <div class="grid_16 entry-content v2">
        <aside id="flexlatestnews" class="WPlookLatestNews flex-container-news">
          <div class="widget-title mright mleft v2 text-center">
            <h3>How We Work</h3>
            <div class="clear"></div>
          </div>
        </aside>
        <p dir="ltr" class="text-center">In order to tackle these issues, PSD builds an ecosystem that utilizes the participatory tools of sport, physical activity and play to engage young people from marginalized and underserved communities in purposefully-designed and evidence-based interventions to enable their holistic development.</p>
        <div class="d-flex flex-wrap ga-5">
            <a href="young-people" class="col-lg-3 col-sm-5 col-12">
                <img src="images/youngpeople.JPG" class="image" />
                <span class="link-text text-center">Working with young people</span>
            </a>
            <a href="working-with-facilitators" class="col-lg-3 col-sm-5 col-12">
                <img src="images/workingwith.JPG" class="image" />
                <span class="link-text text-center">Working with facilitators</span>
            </a>
            <a href="working-with-organisations" class="col-lg-3 col-sm-5 col-12">
                <img src="images/workingorg.jpeg" class="image" />
                <span class="link-text text-center">Working with organizations</span>
            </a>
        </div>
        <!--<ul>-->
        <!--    <li>Working with young people: Delivering sport-based programs aligned with the UN SDGs</li>-->
        <!--    <li>Working with facilitators: Building capacities of facilitators to utilize sport-based approaches to work with young people more effectively</li>-->
        <!--    <li>Working with organizations: Providing technical expertise to organizations  in order for them to leverage sport for sustainable impact</li>-->
        <!--</ul>-->
      </div>
      <!--<div class="container_16" style="margin-bottom:50px;"> -->
        <!-- Fifth Widget area -->
        <!--<div class="grid_8 fifth-home-widget-area">-->
        <!--  <aside id="wpltfbe-2" class="widget WPlookStaff">-->
        <!--    <div class="widget-title">-->
        <!--      <div class="clear"></div>-->
        <!--      <div id="fbfeed" style="margin-top:15px;width:44%;float:left;padding:2%">-->
        <!--        <div class="fb-like-box" data-href="https://www.facebook.com/prosportdev" data-height="450" data-width="500" data-colorscheme="light" data-show-faces="true" data-header="true" data-stream="true" data-show-border="true"></div>-->
        <!--        <div class="fb-page" data-href="https://www.facebook.com/prosportdev" data-tabs="timeline" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/prosportdev" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/prosportdev">Pro Sport Development</a></blockquote></div>-->
        <!--      </div>-->
        <!--    </div>-->
        <!--  </aside>-->
        <!--</div>-->
        <!--<div class="grid_8">-->
         <!-- <aside id="wpltfbe-2" class="widget WPlookStaff">
            <div class="widget-title">
              <div class="clear"></div>
              <a class="twitter-timeline" data-height="500" href="https://twitter.com/ProSportDev" data-widget-id="557725207671373826"> </a> 
              <script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0],p=/^http:/.test(d.location)?'http':'https';if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src=p+"://platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script> 
            </div>
          </aside>-->
          
          <!--<iframe src="https://embedsocial.com/api/pro_hashtag/dd37cdddabde4f87fdc3ac4282067c79b1ae42f6" width="100%" height="500px" frameborder="0" marginheight="0" marginwidth="0"></iframe>-->
        <!--</div>-->
      <!--</div>-->
      <div class="clear"></div>
      
      <div class="grid_16 entry-content v2 my-5">
        <aside id="flexlatestnews" class="WPlookLatestNews flex-container-news">
          <div class="widget-title mright mleft v2 text-center">
            <h3>Our Outreach</h3>
            <div class="clear"></div>
          </div>
        </aside>
        <img src="images/total-outreach.png" class="size-auto" />
        <!--<div class="d-flex">-->
        <!--    <img src="images/partnership-goals-image.png" class="col-4" />-->
        <!--    <img src="images/gender-equality-image.png" class="col-4" />-->
        <!--    <img src="images/quality-education-image.png" class="col-4" />-->
        <!--    <img src="images/good-health-well-being-image.png" class="col-4" />-->
        <!--</div>-->
      </div>
      
      <div class="clear"></div>
      <div class="entry-content v2" style="margin-bottom:100px;">
        <aside id="flexlatestnews" class="WPlookLatestNews flex-container-news">
          <div class="widget-title mright mleft v2 text-center">
            <h3>Stories of Change</h3>
            <div class="clear"></div>
          </div>
        </aside>
        <div class="row mt-5 mb-4 row-gap-5">
            <div class="col-lg-3 col-sm-6 col-12 card-container rounded">
                <a class="d-block" href="https://drive.google.com/file/d/1Rvlw9af_-4SUDZpB0WGy38xBu4bUxRPX/view" target="_blank">
                    <div class="w-100 overflow-hidden">
                        <img src="/images/home/stories_of_change-archana_pradhan.png"  class="expertise" />
                    </div>
                    <div class="box-content d-flex flex-column">
                        <h3 class="fw-bold text-center card-title mt-3">
                            Archana Pradhan
                        </h3>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 card-container">
                <a class="d-block" href="https://drive.google.com/file/d/1sE51ihFQZo3xnMUcQu0ndsjKsHS81ixr/view" target="_blank">
                    <div class="w-100 overflow-hidden">
                        <img src="/images/home/stories_of_change-udit_narayan_sahoo.png" class="expertise" />
                    </div>
                    <div class="box-content d-flex flex-column">
                        <h3 class="fw-bold text-center card-title mt-3">
                            Udit Narayan Sahoo
                        </h3>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 card-container">
                <a class="d-block" href="https://drive.google.com/file/d/1TKlutk1gjvfUZhGGx3NCZw1Qkw7_FdeO/view" target="_blank">
                    <div class="w-100 overflow-hidden">
                        <img src="/images/home/stories_of_change-subashree_raj.png" class="expertise" />
                    </div>
                    <div class="box-content d-flex flex-column">
                        <h3 class="fw-bold text-center card-title mt-3">
                            Subashree Raj
                        </h3>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 card-container">
                <a class="d-block" href="https://drive.google.com/file/d/1hBU8MFvrfenQ4UR56SwxTgYvspt7CbHP/view" target="_blank">
                    <div class="w-100 overflow-hidden">
                        <img src="/images/home/stories_of_change-deepak_kishan.png" class="expertise" />
                    </div>
                    <div class="box-content d-flex flex-column">
                        <h3 class="fw-bold text-center card-title mt-3">
                            Deepak Kishan
                        </h3>
                    </div>
                </a>
            </div>
            <!--<div class="d-flex ga-5">-->
            <!--    <a class="col-6" href="https://drive.google.com/file/d/1Rvlw9af_-4SUDZpB0WGy38xBu4bUxRPX/view" target="_blank">-->
            <!--        <img src="/images/home/stories_of_change-archana_pradhan.png" class="h-100 object-fit--contain" style="margin-left: 0" />-->
            <!--    </a>-->
            <!--    <a class="col-6" href="https://drive.google.com/file/d/1sE51ihFQZo3xnMUcQu0ndsjKsHS81ixr/view" target="_blank">-->
            <!--        <img src="/images/home/stories_of_change-udit_narayan_sahoo.png" class="h-100 object-fit--contain" style="margin-left: 0" />-->
            <!--    </a>-->
            <!--</div>-->
            <!--<div class="d-flex ga-5">-->
            <!--    <a class="col-6" href="https://drive.google.com/file/d/1TKlutk1gjvfUZhGGx3NCZw1Qkw7_FdeO/view" target="_blank">-->
            <!--        <img src="/images/home/stories_of_change-subashree_raj.png" class="h-100 object-fit--contain" style="margin-left: 0" />-->
            <!--    </a>-->
            <!--    <a class="col-6" href="https://drive.google.com/file/d/1hBU8MFvrfenQ4UR56SwxTgYvspt7CbHP/view" target="_blank">-->
            <!--        <img src="/images/home/stories_of_change-deepak_kishan.png" class="h-100 object-fit--contain" style="margin-left: 0" />-->
            <!--    </a>-->
            <!--</div>-->
            <div class="d-flex flex-wrap ga-5">
                <div class="col-lg-3 col-sm-5 col-12">
                    <div class="video-container">
                        <iframe src="https://www.youtube.com/embed/SLNpj4zCoSY?si=8iAcIn-YeQdK3sJ8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-5 col-12">
                    <div class="video-container">
                        <iframe src="https://www.youtube.com/embed/g93oweCeDug?si=EFSE9BGYbv72CRWG" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="clear"></div>
  
  <!-- Footer -->
  <footer id="colophon" class="site-footer" role="contentinfo">
    <?php include_once("includes/footer.php");?>
  </footer>
  <!-- #colophon .site-footer --> 
  
</div>
<!-- /#page --> 
<script type="text/javascript">
jQuery(document).ready(function(){
  jQuery('.gs_logo_container').bxSlider({
  	slideWidth: 200,
    minSlides: 1,
    maxSlides: 5,
    slideMargin: 10,
  	moveSlides: 1,
  	speed: 750,
  	controls: true,
  	autoHover: true,
  	pager: false,
  	auto: true
  });
 
});
</script>
</body>
</html>