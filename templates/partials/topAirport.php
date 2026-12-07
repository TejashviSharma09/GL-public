<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

if(isset($topairport) && !empty($topairport)){ ?>    

<!-- Top Airport -->

<section class="topAirport clearfix">

    <div class="container">

        <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU8']?></h2>              
        	<ul>
        		 <?php
		            foreach($topairport as $key=>$air){

		                if($air['image']){

		                    $image= $air['image'];

		                }else{

		                    for ($i=1; $i < 5; $i++) { 

		                        $key='text'.$i.'_file';

		                        if($air[$key]){

		                            $image= $air[$key];

		                            break;

		                        }

		                    }

		                }

		            ?>

				<li>
					<div class="inner-box clearfix">
						<div class="image-box">
							<img src="<?= $GLOBALS['uploadairporturl'].$image; ?>" class="img-fluid" width="611" height="200" loading="lazy" alt="<?= $air['title'] ?>"/>
						</div>
						<div class="hvr-box">
							<div class="hvr-inner">
								<h4><a href="<?= $CCpu->writelink($GLOBALS['writelink']['airport'],$air['id']) ?>" title="<?= $air['title'] ?>"><?= $air['title'] ?></a></h4>
							</div>
						</div>
					</div>
				</li>
				<?php } ?>
			</ul>		
    </div>
</section>    
<?php } ?>