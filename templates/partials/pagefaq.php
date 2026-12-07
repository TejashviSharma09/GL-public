<?php global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks;       

 ?>
<!-- FAQ SECTION -->
<section class="homeFaq clearfix">
    <div class="container">
     <h2><span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU32']?></span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU33']?></h2>    
      <div class="row justify-content-center">
            <div class="col-lg-9 col-md-10 col-12">
                <div class="accordion" id="faq">
                    <?php
                        $dataget=mysqli_query($db,"SELECT * FROM faq where active='1' and page_type='".$faq_type."'");   
                        $rowcount=mysqli_num_rows($dataget);            
                        $i=1;    
                        foreach($dataget as $value){
                    ?>

                        <div class="card">
                            <div class="card-header" id="faqhead<?php echo $i; ?>"> <a href="#" class="btn-header-link collapsed" data-toggle="collapse" data-target="#faq<?php echo $i; ?>"
                                aria-expanded="true" aria-controls="faq<?php echo $i; ?>"><?php echo $i.'.';  echo $value['title_'.$CCpu->lang];?></a> </div>
                            <div id="faq<?php echo $i; ?>" class="collapse" aria-labelledby="faqhead<?php echo $i; ?>" data-parent="#faq">
                              <div class="card-body"><?php echo $value['text_'.$CCpu->lang];?></div>
                            </div>
                        </div>

                    <?php
                         $i++;   
                        }
                    ?>
                </div>
            </div>
        </div>        
    </div>
</section>