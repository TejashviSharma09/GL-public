
    

<div class="airportwrap clearfix">
    <div class="container">
      <?php if(!empty($page_data['text'])){ ?>
        <div class="row mb-80">
          <div class="col-lg-6 col-md-6 col-12 "><img src="<?= $imageurl.$page_data['text1_file'] ?>" class="img-fluid" alt="<?php echo (!empty($page_data['text1_file_alt'])?$page_data['text1_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
          <div class="col-lg-6 col-md-6 col-12">
           <h2> <?= $page_data['title'] ?></h2>
           <p>
             <?= $page_data['text'] ?>
            </p>
          </div>          
        </div> 
      <?php } ?>
      
  
      
      <?php if(!empty($page_data['text1'])){ ?>
        <div class="row mb-80">
          <div class="col-lg-6 col-md-6 col-12"><img src="<?= $imageurl.$page_data['text2_file'] ?>" class="img-fluid" alt="<?php echo (!empty($page_data['text2_file_alt'])?$page_data['text2_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>"/></div>
          <div class="col-lg-6 col-md-6 col-12">
           <h2><?= $page_data['title1'] ?></h2>
            <p> <?= $page_data['text1'] ?></p>
          </div>          
        </div>  
        <?php } ?>   
        <?php if(!empty($page_data['text2'])){ ?>
        <div class="row mb-80">
          <div class="col-lg-6 col-md-6 col-12 "><img src="<?= $imageurl.$page_data['text3_file'] ?>" class="img-fluid" alt="<?php echo (!empty($page_data['text3_file_alt'])?$page_data['text3_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>"/></div>
          <div class="col-lg-6 col-md-6 col-12">
           <h2><?= $page_data['title2'] ?></h2>
            <p> <?= $page_data['text2'] ?></p>
          </div>         
        </div> 
        <?php } ?>
        
        
        
        

        <div class="row">
          <div class="col-lg-6 col-md-6 col-12"><img src="<?= $imageurl.$page_data['text4_file'] ?>" class="img-fluid" alt="<?php echo (!empty($page_data['text4_file_alt'])?$page_data['text4_file_alt']:$GLOBALS['Pagelinks'][$GLOBALS['writelink'][$pagename]][$page_data['id']]) ?>" /></div>
          <div class="col-lg-6 col-md-6 col-12">
            <?php if(!empty($page_data['title3'])){ ?>
            <h2><?= $page_data['title3'] ?></h2>
            <?php } ?>
            <?php if(!empty($page_data['text3'])){ ?>
            <p> <?= $page_data['text3'] ?> </p>
            <?php } ?>             
          </div>          
        </div>
        <?php if(!empty($page_data['text4'])){ ?>
        <div class="row">        
              <p><?= $page_data['text4'] ?></p>          
        </div>
        <?php } ?>
    </div>
</div>