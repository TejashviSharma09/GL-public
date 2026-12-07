<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

$getblog = $Db->getall("SELECT title__ as title ,id FROM ws_news WHERE active=1 ORDER BY RAND() LIMIT 10");
$getblogs='';
foreach($getblog as $key=>$blog){
  $inlink =$CCpu->writelink(25,$blog['id']);
  $getblogs .= '<li><a href="'.$inlink.'">'.$blog['title'].'</a></li>';  
}

if(isset($getblogs) && !empty($getblogs)){
    echo "<ul>".$getblogs."</ul>";
} 
?>