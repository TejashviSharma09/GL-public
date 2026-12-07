<?php 
global $pageData,$CCpu,$Main,$db,$Db;
$this->layout('layouts/homelayout',['page_data'=>$pageData]) 
?>
<?php  
	$this->push('meta'); 
	$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
 	$this->end() 
 ?>

<?php $this->push('csshead') ?>
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?= $GLOBALS['weburl']; ?>css/styles.css?v=20260821-blog-grid-1" rel="stylesheet" async="async" type="text/css"/><!-- $$$$$ Cache-bust the corrected two-column blog layout. -->
<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 


<?php if (!empty($GLOBALS['grandlaneRefreshShellEnabled'])): ?><!-- $$$$$ Refresh shell: reuse the home hero and live booking card on the legacy blog listing. -->
<div class="grandlane-page gl-blog-hero"><!-- $$$$$ Refresh booking selectors are descendant-based, so the blog hero needs this wrapper; gl-blog-hero stops it clipping the booking panels that open below the card. -->
  <section class="gl-hero" id="booking">
    <div class="gl-hero__media" aria-hidden="true">
      <img src="<?= $GLOBALS['weburl']; ?>images/aboutbg.png" alt="" width="1921" height="300" loading="eager" fetchpriority="high" style="display:block;width:100%;height:100%;object-fit:cover;object-position:center top;">
    </div>
    <div class="gl-hero__overlay"></div>
    <div class="gl-container gl-hero__content">
      <div class="gl-hero__copy">
        <h1>Grandlane Transfer's Blog<?= isset($_GET['page']) ? ': Page ' . htmlspecialchars((string) $_GET['page'], ENT_QUOTES, 'UTF-8') : '' ?></h1>
      </div>
      <div class="gl-booking gl-booking--site-form" id="booking-form">
        <?php $this->insert('partials/heroarea-h-new', ['layout' => $this, 'home_figma_test' => true]); ?><!-- $$$$$ Shared refresh booking form keeps the live reservation workflow. -->
      </div>
    </div>
  </section>
</div>
<?php $this->push('afterscriptsbottom') ?><!-- $$$$$ Blog hero reuses the homepage booking enhancement (custom calendar, time list, Places dropdown) after the shared booking scripts. -->
<script src="<?= $GLOBALS['weburl']; ?>js/grandlane-booking-form.js?v=20261121-blog-hero-1"></script>
<?php $this->end() ?>
<?php else: ?>
<!-- HEROAREA  -->
<section class="heroarea newformupdate innerbanner clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/aboutbg.png) center top no-repeat; background-size: cover;">
    <div class="container">
      <h1>Grandlane Transfer's Blog<?= isset($_GET['page']) ? ': Page ' . htmlspecialchars((string) $_GET['page'], ENT_QUOTES, 'UTF-8') : '' ?></h1>
      <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>
    </div>
</section>
<?php endif; ?>
<?php
// print_r($Paginator);die;
// $query = "SELECT id FROM ws_news ";
	// $Paginator = pagination( $query , 10);										
	// $blogelement = $Db->getall("SELECT * FROM ws_news WHERE active=1 ORDER BY id DESC LIMIT ".$Paginator['from'].", ".$Paginator['per_page'] );	

// print_r($blogelement);die;
?>
<!--  Blogs  -->
<section class="blogpagewrap clearfix">
	<div class="container">
			<div class="row blogpagewrap__layout">
				<div class="col-lg-8 col-12 blog-listing">
					<div class="blog-list-grid"><!-- $$$$$ Keep every blog card in a stable two-column grid independent of its stored body HTML. -->
					<?php  							
						foreach ($blogelement as $elm) {					
							$blogUrl = $GLOBALS['weburl'] . ltrim((string) ($elm['cpu'] ?? ''), '/');
							$blogTitle = (string) (($elm['page_title'] ?? '') ?: ($elm['title'] ?? ''));
							// $$$$$ Decode stored title entities before final escaping so values such as &#38; render as their intended character.
							for ($titleDecodePass = 0; $titleDecodePass < 3; $titleDecodePass++) {
								$decodedBlogTitle = html_entity_decode($blogTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
								if ($decodedBlogTitle === $blogTitle) {
									break;
								}
								$blogTitle = $decodedBlogTitle;
							}
							$blogTitle = trim((string) preg_replace('/\s+/u', ' ', strip_tags($blogTitle)));
							// $$$$$ Build plain, balanced excerpt text so truncated editor HTML cannot swallow the following layout.
							$blogExcerptSource = (string) ($elm['text'] ?? '');
							for ($decodePass = 0; $decodePass < 3; $decodePass++) {
								$decodedExcerptSource = html_entity_decode($blogExcerptSource, ENT_QUOTES | ENT_HTML5, 'UTF-8');
								if ($decodedExcerptSource === $blogExcerptSource) {
									break;
								}
								$blogExcerptSource = $decodedExcerptSource;
							}
							$blogExcerpt = trim((string) preg_replace('/\s+/u', ' ', strip_tags($blogExcerptSource)));
							if (function_exists('mb_strlen') && mb_strlen($blogExcerpt, 'UTF-8') > 260) {
								$blogExcerpt = rtrim(mb_substr($blogExcerpt, 0, 257, 'UTF-8')) . '...';
							} elseif (strlen($blogExcerpt) > 260) {
								$blogExcerpt = rtrim(substr($blogExcerpt, 0, 257)) . '...';
							}
					?>
							<div class="blowpost clearfix">
								<div class="blogheader">
									<img src="<?= htmlspecialchars($GLOBALS['blogurl'] . (string) ($elm['image'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid" alt="<?= htmlspecialchars($blogTitle, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"/>
								</div>
							  	<div class="blogContent clearfix">
								  	<h2><a href="<?= htmlspecialchars($blogUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($blogTitle, ENT_QUOTES, 'UTF-8'); ?></a></h2>
								  	<h6>								  	
										Posted on <?php $orgDate = (string) ($elm['date'] ?? ''); echo htmlspecialchars(date("F jS, Y", strtotime($orgDate)), ENT_QUOTES, 'UTF-8'); ?>
								  	</h6>	
								  	<p class="blogContent__excerpt"><?= htmlspecialchars($blogExcerpt, ENT_QUOTES, 'UTF-8'); ?></p>
									<p class="blogContent__action"><a href="<?= htmlspecialchars($blogUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn-orange">Read More</a></p>
							    </div>		  
						    </div>					
					<?php   
						}
					?>
					</div>
					<div class="blog-pagination"><?php paginate($Paginator); ?></div><!-- $$$$$ Pagination sits outside the card grid at the listing's full width. -->
				</div>	
		  <!-- <div class="col-lg-8 col-md-8 col-12">
			 
			    <div class="blowpost clearfix">
					<div class="blogheader"><img src="images/Things-to-Do-in-Geneva-with-your-Family.jpg" class="img-fluid" alt=""/></div>
				  	<div class="blogContent clearfix">
					  <h2><a href="#">Explore the marvels of Castlefield</a></h2>
					  <h6>Posted on October 15th, 2022</h6>
					  <p>Whether you are planning to settle in Newcastle or just going there for the weekend, the place won’t cease to surprise you. Located in the north of England, the city has something for every kind of visitor. Its historical architecture, splendid green areas, concert halls, and restaurants serving some amazing dishes have always been popular amo ...</p>
					  <p><a href="#" class="btn-orange">Read More </a></p>
				    </div>		  
			    </div>
				
				<div class="blowpost clearfix">
					 <div class="blogheader"><img src="images/Things-to-Do-in-Geneva-with-your-Family.jpg" class="img-fluid" alt=""/></div>
				  <div class="blogContent clearfix">
					  <h2><a href="#">Explore the marvels of Castlefield</a></h2>
					  <h6>Posted on October 15th, 2022</h6>
					  <p>Whether you are planning to settle in Newcastle or just going there for the weekend, the place won’t cease to surprise you. Located in the north of England, the city has something for every kind of visitor. Its historical architecture, splendid green areas, concert halls, and restaurants serving some amazing dishes have always been popular amo ...</p>
					  <p><a href="#" class="btn-orange">Read More </a></p>
				    </div>		  
			    </div>
				  
				<div class="blowpost clearfix">
					 <div class="blogheader"><img src="images/Things-to-Do-in-Geneva-with-your-Family.jpg" class="img-fluid" alt=""/></div>
				  <div class="blogContent clearfix">
					  <h2><a href="#">Explore the marvels of Castlefield</a></h2>
					  <h6>Posted on October 15th, 2022</h6>
					  <p>Whether you are planning to settle in Newcastle or just going there for the weekend, the place won’t cease to surprise you. Located in the north of England, the city has something for every kind of visitor. Its historical architecture, splendid green areas, concert halls, and restaurants serving some amazing dishes have always been popular amo ...</p>
					  <p><a href="#" class="btn-orange">Read More </a></p>
				    </div>		  
			    </div>  
			  
			  
			</div>	 -->
			        
				<aside class="col-lg-4 col-12 blog-sidebar">
				  	<div class="RecentPosts clearfix">
						<h4>Recent Posts</h4>					
						<?php $this->insert('partials/recentpost') ?>
					</div>
				</aside>						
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
