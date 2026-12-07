<?php 

global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout',['page_data'=>$pageData]) 

?>


<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['blogurl'].($page_data['image']?$page_data['image']:''),'ogtype'=>'blog']);

 $this->end() ?>



<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 





<?php if (!empty($GLOBALS['grandlaneRefreshShellEnabled'])): ?><!-- $$$$$ Refresh shell: reuse the home hero and live booking card on the legacy blog post page. -->
<?php
// $$$$$ Decode the stored post title before the final escape so entities such as &#38; render as their intended character.
$glBlogHeroTitle = (string) (($page_data['title'] ?? '') ?: ($page_data['page_title'] ?? ''));
for ($glTitlePass = 0; $glTitlePass < 3; $glTitlePass++) {
	$glDecodedTitle = html_entity_decode($glBlogHeroTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	if ($glDecodedTitle === $glBlogHeroTitle) {
		break;
	}
	$glBlogHeroTitle = $glDecodedTitle;
}
$glBlogHeroTitle = trim((string) preg_replace('/\s+/u', ' ', strip_tags($glBlogHeroTitle)));
$glBlogHeroDate = ''; // $$$$$ Only rendered for a real calendar date: legacy rows keep 0000-00-00, which strtotime() happily turns into a year-zero timestamp.
$glBlogHeroRawDate = trim((string) (isset($page_data['date']) ? $page_data['date'] : ''));
if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})/', $glBlogHeroRawDate, $glBlogHeroDateParts) && checkdate((int) $glBlogHeroDateParts[2], (int) $glBlogHeroDateParts[3], (int) $glBlogHeroDateParts[1])) {
	$glBlogHeroDate = date('F jS, Y', strtotime($glBlogHeroRawDate));
}
?>
<div class="grandlane-page gl-blog-hero"><!-- $$$$$ Same overflow-safe wrapper as the blog listing so the custom calendar and time panels are never clipped. -->
  <section class="gl-hero" id="booking">
    <div class="gl-hero__media" aria-hidden="true">
      <img src="<?= $GLOBALS['weburl']; ?>images/aboutbg.png" alt="" width="1921" height="300" loading="eager" fetchpriority="high" style="display:block;width:100%;height:100%;object-fit:cover;object-position:center top;">
    </div>
    <div class="gl-hero__overlay"></div>
    <div class="gl-container gl-hero__content">
      <div class="gl-hero__copy">
        <h1><?= htmlspecialchars($glBlogHeroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if ($glBlogHeroDate !== ''): ?><!-- $$$$$ The existing lead-copy style renders the post date under the title. -->
        <p>Posted on <?= htmlspecialchars($glBlogHeroDate, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
      </div>
      <div class="gl-booking gl-booking--site-form" id="booking-form">
        <?php $this->insert('partials/heroarea-h-new', ['layout' => $this, 'home_figma_test' => true]); ?><!-- $$$$$ Shared refresh booking form keeps the live reservation workflow. -->
      </div>
    </div>
  </section>
</div>
<?php $this->push('afterscriptsbottom') ?><!-- $$$$$ Blog post hero reuses the homepage booking enhancement (custom calendar, time list, Places dropdown) after the shared booking scripts. -->
<script src="<?= $GLOBALS['weburl']; ?>js/grandlane-booking-form.js?v=20261121-blog-hero-1"></script>
<?php $this->end() ?>
<?php else: ?>
<!-- HEROAREA  -->

<section class="inner-banner clearfix" style="background: url(<?php echo $GLOBALS['weburl'] ?>images/aboutbg.png) center top no-repeat; background-size: cover;">

    <div class="container">

      <h1><?= $page_data['title'] ?></h1>

    </div>

</section>
<?php endif; ?>



<!--  Blogs  -->

<section class="blogpagewrap clearfix">

	<div class="container">

		<div class="row">

		  <div class="col-lg-8 col-md-8 col-12">

			 	<div class="blogheader">

					<img src="<?php echo $GLOBALS['blogurl'].$page_data['image']; ?>" class="img-fluid" alt=""/>

				</div>

			  <div class="blogdetailpage clearfix">

			   <?=$page_data['text']?>			  

			  </div>

		     

			  

			</div>	

	        

			<div class="col-lg-4 col-md-4 col-12">

			    <?php if (empty($GLOBALS['grandlaneRefreshShellEnabled'])): ?><!-- $$$$$ The refreshed hero owns the only booking form, so the legacy sidebar copy is skipped and duplicate field IDs never reach the page. -->
			    <div class="BookingFrom  blogform clearfix">

			    	<div class="col-lg-4 col-md-6 col-12">

                    	<?php $this->insert('partials/heroarea',["layout"=>$this]) ?> 

                    </div>

                </div>
                <?php endif; ?>

			  

			  <div class="RecentPosts clearfix">

				<h4>Recent Posts</h4>

				<?php $this->insert('partials/recentpost') ?> 

			  </div>	

				

				

			</div>			

			

		</div>

	</div>

</section>

    



  





<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

<?php $this->end() ?>





