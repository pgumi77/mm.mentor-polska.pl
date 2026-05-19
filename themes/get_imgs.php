<?php
//get product atts
$url = (!empty($_SERVER['HTTPS'])) ? "https://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'] : "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$url = $_SERVER['REQUEST_URI'];
$my_url = explode('wp-content' , $url); 
$path = $_SERVER['DOCUMENT_ROOT']."/".$my_url[0];

define( 'SHORTINIT', true );
include_once( '/strony_www/mentor-manager/wp-load.php' );

//include_once $path . '/wp-config.php';
//include_once $path . '/wp-includes/wp-db.php';
//include_once $path . '/wp-includes/pluggable.php';

function get_product_img($pid){
	global $wpdb;
	$products_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' AND p_status='1' ORDER BY p_name ASC");
foreach ( $products_result as $products_result ){
	$p_img  = $products_result->p_img ;
	$p_img_type = $products_result->p_img_type;
	$full_path = wp_get_upload_dir();
	$full_path = "http://mm.mentor-polska.pl/wp-content/uploads";//$full_path['baseurl'];
	$full_path = $full_path."/products/";
	$disp_img = $full_path."".$p_img;
	$img_src = $disp_img;
	echo $img_src;
}

}
if($_POST["pid"]!=null){
	get_product_img($_POST["pid"]);
}
?>
