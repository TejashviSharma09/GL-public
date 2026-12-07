header('HTTP/1.0 404 Not Found');

header('Content-Type: text/html; charset=utf-8');

<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?= $GLOBALS['weburl'] ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl'] ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl'] ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl'] ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl'] ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl'] ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl'] ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 

<div id="content" >            

    <div id="page">

        <div class="container">

                

                <div class="function">

                    

                    <div class="page-error" style="text-align:center;">

                        <img src="/images/404.png" class="img-responsive" />

                    </div>                    

                    <div class="clear"></div>                    

                    <div align="center">

                        <div class="btn btn-orange button"> 

                            <a href="<?= $link['home'] ?>">

                                <?= $GLOBALS['ar_define_langterms']['MSG_ALL_GO_TO_HOME_PAGE']?>

                            </a>

                            

                        </div>

                    </div>

                    

                </div>

            

        </div>

    </div>

</div>

</br>

<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['weburl'] ?>js/jquery-1.11.1.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>js/popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>js/bootstrap.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>js/slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl'] ?>js/custom.js" as="script" ></script>

<?php $this->end() ?>

