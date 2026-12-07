<?php 

global $pageData,$CCpu;

$this->layout('layouts/headerfooterlayout', ['title' => 'User Profile']) ?>

<?php  

	$this->push('meta'); 

	$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

 	$this->end() 

 ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 


<div class="normalpagestatic clearfix">
	<div class="container">
		<?php 

		echo $pageData['pageData']['text_'.$CCpu->lang]; 

		?>
	</div>
</div>



<?php $this->insert('partials/footer') ?>



<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script>

<?php $this->end() ?>

