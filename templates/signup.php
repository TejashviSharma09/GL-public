<?php $this->layout('layouts/signup', ['title' => 'User Profile']) ?>

<?php

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 



<?php $this->insert('partials/signup',['layout'=>$this]) ?> 



<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

<script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

<?php $this->end() ?>

