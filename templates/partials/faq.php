<?php global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks;       

 ?>
 <?php
    if(isset($faq_type)){
        $dataget=mysqli_query($db,"SELECT * FROM ws_faq where active='1' and faq_title='".$page_data['id']."' and page_type='".$faq_type."'");   
    }else{
        $dataget=mysqli_query($db,"SELECT * FROM ws_footer_faq");       
    }                        
    $rowcount=mysqli_num_rows($dataget);            
if($rowcount>0){    
?>

<!-- FAQ SECTION -->
<section class="homeFaq clearfix">
    <div class="container">
     <h3><span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU32']?></span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU33']?></h3>    
                <div class="accordion " id="faq">
                    <?php
                        $i=1;    
                        foreach($dataget as $value){
                    ?>
                        
                        <div class="card">
                            <div class="card-header" id="faqhead<?php echo $i; ?>"> <a href="#" class="btn-header-link collapsed" data-toggle="collapse" data-target="#faq<?php echo $i; ?>"
                                aria-expanded="true" aria-controls="faq<?php echo $i; ?>"><?php echo $value['title_'.$CCpu->lang];?></a> </div>
                            <div id="faq<?php echo $i; ?>" class="collapse" aria-labelledby="faqhead<?php echo $i; ?>" data-parent="#faq">
                              <div class="card-body"><?php echo $value['text_'.$CCpu->lang];?></div>
                            </div>
                        </div>
                       
					
					   
					

                    <?php
                         $i++;   
                        }
                    ?>
                </div>  
		<div class="text-center mt-5 mb-4"><a class="btn-orange" href="https://grandlanetransfer.com/faq/">View All</a> </div>
    </div>
</section>
<?php } ?>