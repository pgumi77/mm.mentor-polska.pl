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

function get_product_atts($pid){
	global $wpdb;
	$atts_2_products_results = $wpdb->get_results("SELECT * FROM mm_atts_2_products WHERE pid='$pid' ORDER BY id ASC");
	$opt_count = 0;
	foreach ( $atts_2_products_results as $atts_2_products_results ){
		$aid=$atts_2_products_results->aid;
		$atts_restulst = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$aid' AND att_status='1' ORDER BY aid ASC");
		foreach ( $atts_restulst as $atts_restulst ){
			$att_name=$atts_restulst->att_name;
			$opt_count++;
			?>
            <em style="width:75px; font-style: normal; display:inline-block;" id="optn_<?php echo $opt_count;?>">
			<?php echo $att_name;?>: </em>
            <input type="hidden" value="<?php echo $aid;?>" name="opt_<?php echo $opt_count;?>" id="opt_<?php echo $opt_count;?>"/>
			<?php
			?><select style="font-size:12px; padding:2px; width:200px;" name="att_<?php echo $opt_count;?>" id="att_<?php echo $opt_count;?>"><?php
			$att_vars_restulst = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$aid' ORDER BY avid ASC");
			foreach ( $att_vars_restulst as $att_vars_restulst ){
				$avid=$att_vars_restulst->avid;
				$att_val=$att_vars_restulst->att_val;
				?><option value="<?php echo $avid;?>"><?php echo $att_val;?></option><?php
			}
            ?></select><br/><?php
		}
	}
?>
<input type="hidden" name="atts_count" id="atts_count" value="<?php echo $opt_count;?>" /><?php
}
if($_POST["pid"]!=null){
	get_product_atts($_POST["pid"]);
}
?>
