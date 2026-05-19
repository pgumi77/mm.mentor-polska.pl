<?php
/**
 * GeneratePress.
 *
 * Please do not make any edits to this file. All edits should be done in a child theme.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Set our theme version.
define( 'GENERATE_VERSION', '2.2.1' );

if ( ! function_exists( 'generate_setup' ) ) {
	add_action( 'after_setup_theme', 'generate_setup' );
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since 0.1
	 */
	function generate_setup() {
		// Make theme available for translation.
		load_theme_textdomain( 'generatepress' );

		// Add theme support for various features.
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'post-formats', array( 'aside', 'image', 'video', 'quote', 'link', 'status' ) );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-color-palette', array() );

		add_theme_support( 'custom-logo', array(
			'height' => 70,
			'width' => 350,
			'flex-height' => true,
			'flex-width' => true,
		) );

		// Register primary menu.
		register_nav_menus( array(
			'primary' => __( 'Primary Menu', 'generatepress' ),
		) );

		/**
		 * Set the content width to something large
		 * We set a more accurate width in generate_smart_content_width()
		 */
		global $content_width;
		if ( ! isset( $content_width ) ) {
			$content_width = 1200; /* pixels */
		}

		// This theme styles the visual editor to resemble the theme style.
		add_editor_style( 'css/admin/editor-style.css' );
	}
}

/**
 * Get all necessary theme files
 */
require get_template_directory() . '/inc/theme-functions.php';
require get_template_directory() . '/inc/defaults.php';
require get_template_directory() . '/inc/class-css.php';
require get_template_directory() . '/inc/css-output.php';
require get_template_directory() . '/inc/general.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/markup.php';
require get_template_directory() . '/inc/typography.php';
require get_template_directory() . '/inc/plugin-compat.php';
require get_template_directory() . '/inc/block-editor.php';
require get_template_directory() . '/inc/migrate.php';
require get_template_directory() . '/inc/deprecated.php';

if ( is_admin() ) {
	require get_template_directory() . '/inc/meta-box.php';
	require get_template_directory() . '/inc/dashboard.php';
}

/**
 * Load our theme structure
 */
require get_template_directory() . '/inc/structure/archives.php';
require get_template_directory() . '/inc/structure/comments.php';
require get_template_directory() . '/inc/structure/featured-images.php';
require get_template_directory() . '/inc/structure/footer.php';
require get_template_directory() . '/inc/structure/header.php';
require get_template_directory() . '/inc/structure/navigation.php';
require get_template_directory() . '/inc/structure/post-meta.php';
require get_template_directory() . '/inc/structure/sidebars.php';


/**
  * Custom functions and settings
  */
  
add_filter('show_admin_bar', '__return_false');
add_action('check_admin_referer', 'logout_without_confirm', 10, 2);
function logout_without_confirm($action, $result)
{
    /**
     * Allow logout without confirmation
     */
    if ($action == "log-out" && !isset($_GET['_wpnonce'])) {
        $redirect_to = isset($_REQUEST['redirect_to']) ? $_REQUEST['redirect_to'] : esc_url( home_url( '/' ) );
        $location = str_replace('&amp;', '&', wp_logout_url($redirect_to));
        header("Location: $location");
        die;
    }
}

function get_user_role($user_id) {
	global $wp_roles;

	$roles = array();
	$user = new WP_User( $user_id );
	if ( !empty( $user->roles ) && is_array( $user->roles ) ) {
		foreach ( $user->roles as $role )
			$roles[] .= translate_user_role($wp_roles->roles[$role]['name']);
		}
	echo " <i>(".implode(', ',$roles).")</i>";
}


function mm_content($page_id){
	//echo $page_id;
	switch ($page_id) {
		case 7:
			//Ekran startowy
			mm_home();
			break;
		case 11:
			//Zamówienia lista ogólna
			mm_orders_list();
			break;
		case 36:
			//Nowe zamówienie formularz
			mm_new_order();
			break;
		case 77:
			//Detale zamówienia
			mm_order_details();
			break;
		case 138:
			//Formularz Zamówienia z wyceną
			//order_form_with_price();
			order_form_with_price_v2();
			break;
		case 380: // local
			// Dane Wyjazdu
			delivery_addres_protocol();
			break;
		case 382: //378 local
			// Protokół Wyjazdowy
			delivery_asemblly_protocol();
			break;
		case 384: // 380 local
			// Protokół Zdawczo-Odbiorczy
			pickup_delivery_protocol();
			break;
		case 42:
			//Edycja zamówienia
			mm_order_edit();
			break;
		case 80:
			//Zarządzanie zamówieniami
			mm_orders_manage_list();
			break;
		case 13:
			//Produkcja
			mm_production_overview();
			break;
		case 61:
			//Produkcja - Dział Graficzny
			mm_production_graphical();
			break;
		case 92:
			//Produkcja - Dział Graficzny - detale zamówienia
			mm_production_graphical_details();
			break;
		case 386: //382 local
			//Produkcja - Dział Graficzny - Dane Wyjazdu
			delivery_addres_protocol();
			break;
		case 389: //384 local
			//Produkcja - Dział Graficzny - Protokół Wyjazdowy
			delivery_asemblly_protocol();
			break;
		case 391: //386 local
			//Produkcja - Dział Graficzny - Protokół Zdawczo-Odbiorczy
			pickup_delivery_protocol();
			break;	
		case 134:
			//Produkcja - Dział Graficzny - Rozpiska produkcyjna
			production_sheet();
			break;
		case 136:
			//Produkcja - Dział Graficzny - Formularz Zamówienia
			//order_form_with_price();
			order_form_without_price_v2();
			break;
		case 308:
			//Produkcja - Dział Graficzny - Edycja zamówienia
			mm_order_edit();
			break;
		case 63:
			//Produkcja - Dział Drukarski
			mm_production_printing();
			break;
		case 94:
			//Produkcja - Daiał Drukarski - detale zamówienia
			mm_production_printing_details();
			break;
		case 140:
			//Formularz Zamówienia z wyceną
			//order_form_with_price_KSG();
			order_form_without_price_v2();
			break;
		case 142:
			//Rozpiska na produkcje
			production_sheet();
			break;
		case 144:
			//Rozpiska na produkcje
			production_sheet();
			break;
		case 65:
			//Produkcja - Hala Mentor
			mm_production_hala();
			break;
		case 96:
			//Produkcja - Hala Mentor - detale zamówienia
			mm_production_hala_details();
			break;
		case 15:
			//Wysyłka
			mm_shiping_list();
			break;
		case 106:
			//Wysyłka - detale zamówienia
			mm_shiping_details();
			break;
		case 244:
			//Wysyłka - Formularz zamówienia
			//order_form_with_price_KSG();
			order_form_without_price_v2();
			break;
		case 17:
			//Dostaw
			mm_delivery_list();
			break;
		case 108:
			//Dostaw - detale zamówienia
			mm_delivery_details();
			break;
		case 246:
			//Dostawa - Formularz zamówienia
			//order_form_with_price_KSG();
			order_form_without_price_v2();
			break;
		case 123:
			//Dostawa -Protokół Wyjazdowy
			delivery_asemblly_protocol();
			break;
		case 125:
			//Dostawa -Protokół Zdawczo-Odbiorczy
			pickup_delivery_protocol();
			break;
		case 120:
			//Dostawa -Dane Wyjazdu
			delivery_addres_protocol();
			break;
		case 19:
			//Montaż
			mm_asemblly_list();
			break;
		case 111:
			//Montaż - detale zamówienia
			mm_asemblly_details();
			break;
		case 248:
			//Montaż - Formularz zamówienia
			//order_form_with_price_KSG();
			order_form_without_price_v2();
			break;
		case 250:
			//Montaż - Dane Wyjazdu
			delivery_addres_protocol();
			break;
		case 114:
			//Montaż - Protokół Wyjazdowy
			delivery_asemblly_protocol();
			break;
		case 116:
			//Montaż - Protokół Zdawczo-Odbiorczy
			pickup_delivery_protocol();
			break;
		case 118:
			//Montaż - Dane Montażu
			asemblly_addres_protocol();
			break;
		case 147:
			//Administracja
			admin_overview();
			break;
		case 151:
			//Produkty
			products_list_view();
			break;
		case 155:
			//Edytuj produkt
			edit_product_view();
			break;
		case 153:
			//Nowy produkt
			new_product_view();
			break;
		case 157:
			//Opcje produktów
			product_options_list_view();
			break;
		case 161:
			//Edytuj opcje produktu
			edit_product_options_view();
			break;
		case 159:
			//Nowa opcja produktu
			new_product_options_view();
			break;
		case 163:
			//Klienci
			client_list_view();
			break;
		case 168:
			//Edytuj klienta
			edit_client_view();
			break;
		case 165:
			//Nowy klient
			new_client_view();
			break;
		case 181:
			//Magazyn 
			storage_overview();
			break;
		case 183:
			//Magazyn - Wydania lista
			storage_ins_list();
			break;
		case 185:
			//Magazyn - Wydania lista
			storage_outs_list();
			break;
		case 201:
			// Nowe wydanie elementów
			new_storage_out();
			break;
		case 203:
			//Detale wydania elementów
			details_storage_outs();
			break;
		case 187:
			//Magazyn - Elementy lista
			storage_elements_list();
			break;
		case 189:
			//Nowy element magazynowy
			new_storage_element();
			break;
		case 193:
			//Edytuj element magazynowy
			edit_storage_element();
			break;
		case 191:
			//Detale elementu magazynowego
			view_storage_element();
			break;
		case 197:
			//Nowe przyjecie elementów
			new_storage_in();
			break;
		case 199:
			//Detale przyjecie elementów
			details_storage_ins();
			break;
		case 268:
			//Magazyn - Zamówienia
			mm_orders_list_mag();
			mm_orders_list_mag_internal();
			mm_mag_current_demand();
			break;
		case 270:
			//Magazyn - Zamówienia - detale zamówienia
			mm_production_storage_details();
			break;
		case 276:
			//Magazyn - RNP
			production_sheet();
			break;
		case 321:
			//Magazyn - Narzędzia
			mm_storage_tools_list();
			break;
		case 324:
			//Magazyn - Nowe Narzędzie
			new_storage_tool();
			break;
		case 327:
			//Magazyn - Edytuj Narzędzie
			edit_storage_tool();
			break;
		case 219:
			//Księgowość
			overview_screen_ksg();
			break;
		case 312:
			//Księgowość
			mm_orders_list_ksg();
			break;
		case 221:
			//Ksiegowość - detalie zamówienia
			mm_order_details_KSG();
			break;
		case 224;
			//Formularz Zamówienia z wyceną
			//order_form_with_price_KSG();
			order_form_with_price_v2();
			break;
		case 226:
			//Księgowość - Klienci lista
			client_list_view_KSG();
			break;
		case 228:
			//Księgowość - Detale klienta
			detail_client_view();
			break;
		case 234;
			//Księgowość - Płatnicy lista
			payer_list_view_KSG();
			break;
		case 236;
			//Księgowość - Detale płatnika
			detail_payer_view();
			break;
		case 230:
			//Księgowość - Odbiorcy lista
			recipients_list_view_KSG();
			break;
		case 232:
			//Księgowość - Detale odbiorcy
			detail_recipient_view();
			break;
		case 371:
			//Księgowość - Dane podstawowe do FZ
			order_forms_defaults();
			break;
		case 369:
			//Księgowość - Dane podstawowe do FZ
			order_forms_defaults();
			break;
		case 252:
			//Odbiór Osobisty -lista
			mm_own_pickup_list_display();
			break;
		case 255:
			//Odbiór osobisty - detale
			mm_own_pickup_details();
			break;
		case 261:
			//Odbiór osobisty - Formularz zamówienia
			//order_form_with_price_KSG();
			order_form_without_price_v2();
			break;
		case 263:
			//Odbiór osobisty - Protokół Zdawczo-Odbiorczy
			pickup_delivery_protocol();
			break;
		case 258:
			//WDM
			mm_wdm_overview();
			break;
		case 265:
			//Activity Log
			mm_activity_log();
			break;
		case 306:
			//spis stron z id
			//pages_test();
			break;
		case 332:
			//Mapa
			mm_map_clusters();
			break;
		case 337:
			//Import produktów
			mm_product_import();
			break;
		case 344:
			//Reports section
			mm_reports_main();
			break;
		case 365:
			//Production orders summary list section
			mm_production_summary_list();
			break;	
		default:
			echo $page_id;
	}
}

function mm_home(){
	global $wpdb;
	@$accesss_denied = $_GET["access_denied"];
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$user_ID = get_current_user_id();
	$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
	@$url = $_SERVER["HTTP_REFERER"];
	//echo $url;
	if($accesss_denied=="true"){
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '6', '$user_ID', 'Access denied $url - @$ipAddress', '$current_time_log')");		
		?>
		<script>
		//window.setTimeout(function(){
		//window.location.href = "<?php echo get_permalink();?>";
		//}, 0);
		</script>
		<?php
	}
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;
	
	if(in_array('administrator', $user_role, true)){
		home_screen_admin();
	}
	
	if(in_array('brygadzista_hala_mentor', $user_role, true)){
		home_screen_hala();
	}
	
	if(in_array('pracownik_dzia_wysylkowy', $user_role, true)){
		home_screen_del();
	}
	
	if(in_array('pracownik_dzial_dostawczy_montazowy', $user_role, true)){
		home_screen_assem();
	}
	
	if(in_array('pracownik_dzial_drukarski', $user_role, true)){
		home_screen_printing();
	}
	
	if(in_array('pracownik_dzial_graficzny', $user_role, true)){
		home_screen_graphical();
	}
	
	if(in_array('pracownik_ksiegowosc', $user_role, true)){
		home_screen_ksg();
	}
	
	if(in_array('pracownik_magazyn', $user_role, true)){
		home_storage_overview();
	}
	
	if(in_array('pracownik_sekretariat', $user_role, true)){
		home_screen_sek();
	}
}

function home_screen_admin(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
    
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>zamowienia/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>folder</i></i><em><?php count_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Zamówienia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
        
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>produkcja/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>layers</i><em><?php count_production_orders();?>  obsługiwanych</em></div>
       	<div class="dep_name_holder">Produkcja</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>wdm/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>local_shipping</i><em><?php count_wdm_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">WDM</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>odbior-osobisty/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>person_pin</i><em><?php count_oo_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Odbiór osobisty</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>magazyn/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>dvr</i></i><em><?php count_mag_orders();?> zew. / <?php count_mag_internal_orders();?> zew.</em></div>
        <div class="dep_name_holder">Magazyn</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
        
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>ksiegowosc/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>monetization_on</i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Księgowość</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>administracja/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>assignment</i><em>&nbsp;</em></div>
        <div class="dep_name_holder">Administracja</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>wp-admin/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>select_all</i><em>&nbsp;</em></div>
        <div class="dep_name_holder">WP-Admin</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    <br/>
    <br/>
    <br/>
    </div>
    <?php
}


function home_screen_ksg(){
	global $wpdb;
	?>
    <div class="production_overview_holder">   
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>ksiegowosc/zamowienia/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>folder</i></i><em><?php count_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Zamówienia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>   
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>ksiegowosc/klienci/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>account_circle</i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Klienci</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>ksiegowosc/platnicy/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>monetization_on</i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Płatnicy</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>ksiegowosc/odbiorcy/">
    	<div class="task_count_holder"><i class='fas fa-dolly' style='font-size:80px'></i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Odbiorcy</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function overview_screen_ksg(){
	global $wpdb;
	?>
    <div class="production_overview_holder">   
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>zamowienia/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>folder</i></i><em><?php count_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Zamówienia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>   
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>klienci/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>account_circle</i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Klienci</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>platnicy/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>monetization_on</i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Płatnicy</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>odbiorcy/">
    	<div class="task_count_holder"><i class='fas fa-dolly' style='font-size:80px'></i><em>&nbsp;</em></div>
       	<div class="dep_name_holder">Odbiorcy</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function home_screen_hala(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
        
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>produkcja/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>layers</i><em><?php echo get_hala_count();?>  obsługiwanych</em></div>
       	<div class="dep_name_holder">Produkcja</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    </div>
    <?php
}

function home_screen_sek(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
    
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>zamowienia/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>folder</i></i><em><?php count_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Zamówienia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
        
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>administracja/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>assignment</i><em>&nbsp;</em></div>
        <div class="dep_name_holder">Administracja</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function home_screen_graphical(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
          
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>produkcja/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>layers</i><em><?php count_production_orders_personal();?>  obsługiwanych</em></div>
       	<div class="dep_name_holder">Produkcja</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>odbior-osobisty/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>person_pin</i><em><?php count_oo_orders_personal();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Odbiór osobisty</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function home_screen_printing(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
          
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>produkcja/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>layers</i><em><?php echo get_printing_count();?>  obsługiwanych</em></div>
       	<div class="dep_name_holder">Produkcja</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    </div>
    <?php
}

function home_screen_del(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
        
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>wdm/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>local_shipping</i><em><?php echo get_ship_count();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Wysyłka</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function home_screen_assem(){
	global $wpdb;
	?>
    <div class="production_overview_holder">
        
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>wdm/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>local_shipping</i><em><?php echo count_dm_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Wysyłka</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function mm_orders_list(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowe-zamowienie"><i class='fas fa-plus-circle'></i><em>Nowe Zamówienie</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    	<?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", intval($get_orders_results->in_date));
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			@$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				@$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			@$first_name = substr($user_info->first_name, 0, 1).".";
			@$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status); ?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_orders_list_ksg(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    	<?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", intval($get_orders_results->in_date));
			@$out_date = date("d.m.Y", intval($get_orders_results->out_date));
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			@$first_name = substr($user_info->first_name, 0, 1).".";
			@$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status); ?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_storage_tools_list(){
	global $wpdb;
	@$action=$_GET["action"];
	@$oid_get=$_GET["tid"];
	@$del_oid=$_POST["del_oid"];
	
	if($del_oid!=""){
		$wpdb->query("DELETE FROM mm_tools WHERE tid='$del_oid'");
		$wpdb->query("DELETE FROM mm_tools_2_employes WHERE tid='$del_oid'");
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '52', '$user_ID', '$del_oid @$ipAddress', '$current_time_log')");
		?><div class="form_msg_holder">
        Narzędzie zostało usunięte.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 100);
		</script>
		<?php
	}
	if($action=="delete" && $oid_get!=null){
		$o_del_name = "";
		$o_del_result = $wpdb->get_results("SELECT * FROM mm_tools WHERE tid='$oid_get'");
		foreach ( $o_del_result as $o_del_result ){
			$o_del_name = $o_del_result->t_name;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_order" id="del_order">
        	<input type="hidden" value="<?php echo $oid_get;?>" name="del_oid" />
        </form>
		<u class="red"><strong>Usuwanie Narzędzia:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $o_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_order_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowe-narzedzie"><i class='fas fa-plus-circle'></i><em>Nowe Narzędzie</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:20px"></th>
    <th style="width:150px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('t_serial')" title="Sortuj według: Nr Z">Nr Seryjny</a>
        <?php 
		if($sort_by=="t_serial"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:400px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('t_name')" title="Sortuj według: Klienta">Nazwa</a>
        <?php 
		if($sort_by=="t_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Dodano</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:200px;">
    	<a href="javascript:void(0)" onclick="sort_by('t_status')" title="Sortuj według: Data realizaji">Status</a>
        <?php 
		if($sort_by=="t_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    
    <tbody>
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_tools ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_tools");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$tid = $get_orders_results->tid;
			$t_name = $get_orders_results->t_name;
			$t_serial = $get_orders_results->t_serial;
			@$in_date = date("d.m.Y - H:i:s", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$t_status = $get_orders_results->t_status;
			
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_tools_status WHERE ts_id='$t_status' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$ts_name=$get_client_results->ts_name;
				$ts_desc=$get_client_results->ts_desc;
			}
			
			$get_emp_results = $wpdb->get_results("SELECT * FROM mm_tools_2_employes WHERE tid='$tid' AND status='$t_status' ORDER BY date DESC LIMIT 0, 1");
			foreach ( $get_emp_results as $get_emp_results ){
				$emp_id=$get_emp_results->emp_id;
			}
			if($emp_id!="0"){
				$user_info = get_userdata($emp_id);
				$emp_name = " &#9874; ".$user_info->last_name." ".$user_info->first_name;
			}else{
				$emp_name="";
			}
			
			$o_count++;

			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>edytuj-narzedzie/?tid=<?php echo $tid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $t_serial;?></td>
                <td><?php echo $t_name;?></td>
                <td><?php echo $in_date;?></td>
                <td title="<?php echo $ts_desc." ".$emp_name;?>"><?php echo $ts_name;?></td>
                <td><a href="<?php echo get_permalink();?>edytuj-narzedzie/?tid=<?php echo $tid;?>"><i class='fas fa-edit'></i></a> <a href="<?php echo get_permalink();?>?action=delete&tid=<?php echo $tid;?>"><i class='far fa-trash-alt'></i></a></td>
			</tr>   
			<?php
		}
		?>
   
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_new_order(){
	@$current_step = $_GET["step"];
	if($current_step==""){
		$current_step =1; 
	}
	
	order_steps_header();
	switch ($current_step) {
		case 1:
			order_step_1();
			break;
		case 2:
			order_step_2();
			break;
		case 3:
			order_step_3();
			break;
	}
}

function order_steps_header(){
	@$current_step = $_GET["step"];
	@$order_id = $_GET["order_id"];
	if($current_step==null){
		$current_step =1; 
	}

	switch ($current_step) {
		case 1:
			?>
			<div class="order_steps_holder">
				<div class="order_step active"><p>&#10102;</p>Dane Klienta</div>
                <div class="order_arrow">&#10140;</div>
				<div class="order_step"><?php if($order_id!=""){ ?><a href="?step=2&order_id=<?php echo $order_id;?>"> <?php } ?><p>&#10103;</p>Zamawiane Produkty<?php if($order_id!=""){ ?></a><?php } ?></div>
                <div class="order_arrow">&#10140;</div>
				<div class="order_step"><?php if($order_id!=""){ ?><a href="?step=3&order_id=<?php echo $order_id;?>"> <?php } ?><p>&#10104;</p>Podsumowanie<?php if($order_id!=""){ ?></a><?php } ?></div>
			</div>
			<?php
			break;
		case 2:
			?>
			<div class="order_steps_holder">
				<div class="order_step"><?php if($order_id!=""){ ?><a href="?step=1&order_id=<?php echo $order_id;?>"><?php } ?><p>&#10102;</p>Dane Klienta<?php if($order_id!=""){ ?></a><?php } ?></div>
                <div class="order_arrow">&#10140;</div>
				<div class="order_step active"><p>&#10103;</p>Zamawiane Produkty</div>
                <div class="order_arrow">&#10140;</div>
				<div class="order_step"><?php if($order_id!=""){ ?><a href="?step=3&order_id=<?php echo $order_id;?>"><?php } ?><p>&#10104;</p>Podsumowanie<?php if($order_id!=""){ ?></a><?php } ?></div>
			</div>
			<?php
			break;
		case 3:
			?>
			<div class="order_steps_holder">
				<div class="order_step"><?php if($order_id!=""){ ?><a href="?step=1&order_id=<?php echo $order_id;?>"><?php } ?><p>&#10102;</p>Dane Klienta<?php if($order_id!=""){ ?></a><?php } ?></div>
                <div class="order_arrow">&#10140;</div>
				<div class="order_step"><?php if($order_id!=""){ ?><a href="?step=2&order_id=<?php echo $order_id;?>"><?php } ?><p>&#10103;</p>Zamawiane Produkty<?php if($order_id!=""){ ?></a><?php } ?></div>
                <div class="order_arrow">&#10140;</div>
				<div class="order_step active"><p>&#10104;</p>Podsumowanie</div>
			</div>
			<?php
			break;
	}
	?><div class="order_separator"><hr/></div><?php
}

function order_step_1(){
	global $wpdb;
	@$stepver = $_GET["step"];
	@$page_action = $_POST["action"];
	@$oid_back = $_GET["oid"];
	
	if($stepver=="1"){		
		$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid_back'");
		foreach ( $oid_results as $oid_results ){
			$cid_back = $oid_results->cid;
			$rid_back = $oid_results->rid;
			$ot_back = $oid_results->o_type;
			$pt_back = $oid_results->p_type;
			$od_back = $oid_results->out_date;
			$ud_back = $oid_results->u_date;
			@$od_back = date('Y-m-d',$od_back);
			if($ud_back!=""){	
			@$ud_back = date('Y-m-d',$ud_back);
			}
		}
		
		$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
		foreach ( $result_c_step_back as $result_c_step_back ){
			$c_name_back = $result_c_step_back->c_name;
			$c_address_back = base64_encode($result_c_step_back->c_address);
			$c_nip_back = $result_c_step_back->c_nip;
			$c_per_back = $result_c_step_back->c_per;
			$c_tel_back = $result_c_step_back->c_tel;
			$c_email_back = $result_c_step_back->c_email;
		
		}
		
		$result_r_step_back = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid_back'");
		foreach ( $result_r_step_back as $result_r_step_back ){
			$r_name_back = $result_r_step_back->r_name;
			$r_address_back = base64_encode($result_r_step_back->r_address);
			$r_per_back = $result_r_step_back->r_per;
			$r_tel_back = $result_r_step_back->r_tel;		
		}
		?>
		<script>
		window.setTimeout(function(){
		populate_new_order_data_back(<?php echo '"'.$c_name_back.'","'.$c_address_back.'","'.$c_nip_back.'","'.$c_per_back.'","'.$c_tel_back.'","'.$c_email_back.'","'.$r_name_back.'","'.$r_address_back.'","'.$r_per_back.'","'.$r_tel_back.'","'.$ot_back.'","'.$pt_back.'","'.$od_back.'","'.$ud_back.'"';?>);
		}, 100);
		</script>
		<?php		
	}
	
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php
if($_POST["c_name"]=="" || $_POST["c_address"]=="" || $_POST["c_per"]=="" || $_POST["c_tel"]=="" || $_POST["c_email"]=="" || !filter_var($_POST["c_email"], FILTER_VALIDATE_EMAIL) || $_POST["d_name"]=="" || $_POST["d_address"]=="" || $_POST["d_per"]=="" || $_POST["d_tel"]=="" || $_POST["o_type"]=="" || $_POST["p_type"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["c_name"]==""){
				?><em class="red">- Klient/Zamawiający nie może być pusty.</em><br/><?php
			}
			
			if($_POST["c_address"]==""){
				?><em class="red">- Adres nie może być pusty.</em><br/><?php
			}
			
			if($_POST["c_per"]==""){
				?><em class="red">- Osoba zamawiająca nie może być pusta.</em><br/><?php
			}
			
			if($_POST["c_tel"]==""){
				?><em class="red">- Tel. kontaktowy nie może być pusty.</em><br/><?php
			}
			
			if($_POST["c_email"]==""){
				?><em class="red">- E-mail nie może być pusty.</em><br/><?php
			}
			
			if (!filter_var($_POST["c_email"], FILTER_VALIDATE_EMAIL) && $_POST["c_email"]!="") {
				?><em class="red">- Format e-mail nieprawidłowy.</em><br/><?php
			}
			
			if($_POST["d_name"]==""){
				?><em class="red">- Odbiorca nie może być pusty.</em><br/><?php
			}
			
			if($_POST["d_address"]==""){
				?><em class="red">- Adres odbioru nie może być pusty.</em><br/><?php
			}
			
			if($_POST["d_per"]==""){
				?><em class="red">- Osoba kontaktowa nie może być pusta.</em><br/><?php
			}
			
			if($_POST["d_tel"]==""){
				?><em class="red">- Tel. kontaktowy odbiorcy nie może być pusty.</em><br/><?php
			}
			
			if($_POST["o_type"]=="" ){
				?><em class="red">- Rodzaj zamówienia nie może być pusty.</em><br/><?php
			}
			
			if($_POST["p_type"]==""){
				?><em class="red">- Sposób realizacji nie może być pusty.</em><br/><?php
			}
		}else{
			$c_name = $_POST['c_name'];
			$c_address = $_POST['c_address'];
			$c_nip = $_POST['c_nip'];
			$c_per = $_POST['c_per'];
			$c_tel = $_POST['c_tel'];
			$c_email = $_POST['c_email'];
			$c_status = "1";
			$c_date = time();
			
			$d_name = $_POST['d_name'];
			$d_address = $_POST['d_address'];
			$d_per = $_POST['d_per'];
			$d_tel = $_POST['d_tel'];
			
			$o_type = $_POST["o_type"];
			$p_type = $_POST["p_type"];
			
			$u_date = strtotime($_POST["u_date"]);
			$out_date = strtotime($_POST["out_date"]);
			
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_client_log = $c_name.";/n".$c_address.";/n".$c_nip.";/n".$c_per.";/n".$c_tel.";/n".$c_email.";/n";
			$data_recipient_log = $d_name.";/n".$d_address.";/n".$d_per.";/n".$d_tel.";/n";
			$data_full_log = "{ ".$data_client_log."; /n/n".$data_recipient_log."; /n/n".$o_type."; ".$p_type."; ".$out_date." }";
						
			$c_in_db = "";
			$c_in_db = $wpdb->query("SELECT cid FROM mm_clients WHERE c_name='$c_name' AND c_address='$c_address' AND c_nip='$c_nip' AND c_per='$c_per' AND c_tel='$c_tel' AND c_email='$c_email'");
			if($c_in_db=="" || $c_in_db=="0"){
				$wpdb->query("INSERT INTO mm_clients (cid, c_name, c_address, c_nip, c_per, c_tel, c_email, c_status, c_date) VALUES ('', '$c_name', '$c_address', '$c_nip', '$c_per', '$c_tel', '$c_email', '$c_status', '$c_date')"  );
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '12', '$user_ID', '$data_client_log @$ipAddress', '$current_time_log')");
				echo "Nowe dane klienta został zapisany.<br/>";
			}
			
			$r_in_db = "";
			$r_in_db = $wpdb->query("SELECT rid FROM mm_recipients WHERE r_name='$d_name' AND r_address='$d_address' AND r_per='$d_per' AND r_tel='$d_tel'");
			
			if($r_in_db=="" || $r_in_db=="0"){
				$wpdb->query("INSERT INTO mm_recipients (rid, r_name, r_address, r_per, r_tel) VALUES ('', '$d_name', '$d_address', '$d_per', '$d_tel')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '13', '$user_ID', '$data_client_log @$ipAddress', '$current_time_log')");
				echo "Nowe dane odbiorcy został zapisane.<br/>";
			}
			
			echo "Dane klienta i odbiorcy zostały zapisane.<br/>";
			
			$cid_step2_results = $wpdb->get_results("SELECT cid FROM mm_clients WHERE c_name='$c_name' AND c_address='$c_address' AND c_nip='$c_nip' AND c_status='1' AND c_per='$c_per'");
			foreach ( $cid_step2_results as $cid_step2_results ){
				$cid_step2 = $cid_step2_results->cid;
			}
			
			$rid_step2_results = $wpdb->get_results("SELECT rid FROM mm_recipients WHERE r_name='$d_name' AND r_address='$d_address' AND r_per='$d_per' AND r_tel='$d_tel'");
			foreach ( $rid_step2_results as $rid_step2_results ){
				$rid_step2 = $rid_step2_results->rid;
			}
			
			if($oid_back==""){
			$wpdb->query("INSERT INTO mm_orders (oid, o_no, cid, rid, pyid, o_type, p_type, u_date, in_date, out_date, o_notes, o_lead, o_status) VALUES ('', '', '$cid_step2', '$rid_step2', '', '$o_type', '$p_type', '$u_date', '', '$out_date', '', '', '1')");
			}else{
				$wpdb->query("UPDATE mm_orders SET o_no='', cid='$cid_step2', rid='$rid_step2',o_type='$o_type', p_type='$p_type', u_date='$u_date', out_date='$out_date' WHERE oid='$oid_back'");
			}
			
			$oid_step2_results = $wpdb->get_results("SELECT oid FROM mm_orders WHERE o_no='' AND cid='$cid_step2' AND rid='$rid_step2' AND o_type='$o_type' AND p_type='$p_type' AND in_date='' AND out_date='$out_date' AND o_notes='' AND o_lead='' AND o_status='1'");
			foreach ( $oid_step2_results as $oid_step2_results ){
				$oid_step2 = $oid_step2_results->oid;
			}
			
			@$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid_step2', '1', '1', '$c_date')"  );
			@$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '11', '$user_ID', '$data_full_log oid $oid_step2 @$ipAddress', '$current_time_log')");
			
			if($oid_back!=""){
				$linkvars = "&oid=".$oid_back;
			}else{
				$linkvars = "&oid=".$oid_step2;
			}
			
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?step=2<?php echo $linkvars;?>";
            }, 100);
            </script>
			<?php
		}
		?></div><?php
	}
	@$client_def_id = $_POST["client_def_id"];
	if($client_def_id!=""){
		$cdef_result_push = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$client_def_id'");
		foreach ( $cdef_result_push as $cdef_result_push ){
			$cid_push= $cdef_result_push->cid;
			$c_name_push = $cdef_result_push->c_name;
			$c_address_push = base64_encode($cdef_result_push->c_address);
			$c_nip_push = $cdef_result_push->c_nip;
			$c_per_push = $cdef_result_push->c_per;
			$c_tel_push = $cdef_result_push->c_tel;
			$c_email_push = $cdef_result_push->c_email;
		
		}
		?>
		<script>
		window.setTimeout(function(){
		populate_new_order_data(<?php echo '"'.$c_name_push.'","'.$c_address_push.'","'.$c_nip_push.'","'.$c_per_push.'","'.$c_tel_push.'","'.$c_email_push.'","'.$client_def_id.'"';?>);
		}, 100);
		</script>
		<?php
	}
	?>
    <div class="order_step_holder">
    	<div class="order_no">Nowe Zamówienie</div>
        <div class="order_col_left">
        	Dane Klienta:<br/><br/>
            <form action="<?php echo get_permalink();?><?php if($oid_back!=""){echo "?step=1&oid=".$oid_back;}?>" method="post" id="client_def_data">
            <label for="client_def_id">Zdefiniowany Klient/Zamawiający:</label>
            <!--<select name="client_def_id" style="font-size:12px; padding:2px; width:90%;">-->
            <input list="client_def" id="clien_datalist" style="font-size:12px; padding:2px; width:90%;" placeholder="szukaj lub kliknij dwa razy..." autocomplete="off" onchange="pop_client_hidden()">
           		<datalist id="client_def">
                <option data-value="" value="---">---</option>
                <?php
				$cdef_result = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_status='1'");
				foreach ( $cdef_result as $cdef_result ){
					$cid = $cdef_result->cid;
					$c_name = $cdef_result->c_name;
					$c_per = $cdef_result->c_per;
					$c_nip = $cdef_result->c_nip;
					?><option data-value="<?php echo $cid;?>" value="<?php echo $c_name." - ".$c_per." (NIP ".$c_nip.")";?>"><?php echo $c_name." - ".$c_per." (NIP ".$c_nip.")";?></option><?php
				}
				?>
                </datalist>
                <input type="hidden" name="client_def_id"  id="client_def_id" value=""/>
            <!--</select>-->
     		<a href="javascript:void(0)" onclick="push_client_def_data()"><i class="material-icons" style="vertical-align:middle;">group_add</i></a>
            </form>
            <br/><br/>
            <form action="<?php echo get_permalink();?>?oid=<?php echo $oid_back;?>" method="post" id="step_1_data">
            <input type="hidden" name="cid" id="cid" value="test"/>
            <label for="client_name">Klient/Zamawiający:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_name" name="c_name" required="required"/>
            <label for="client_adres">Adres:</label>
            <textarea style="font-size:12px; padding:2px; width:95%; height:50px;" id="c_address" name="c_address" required="required"></textarea>
            <label for="client_nip">Nr NIP:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_nip" name="c_nip" required="required"/>
            <label for="client_contact_person">Osoba zamawiająca:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_per" name="c_per" required="required"/>
            <label for="client_contact_tel">Tel. kontaktowy:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_tel" name="c_tel" required="required"/>
            <label for="client_email">E-mail:</label>
            <input type="email" style="font-size:12px; padding:2px; width:95%;" id="c_email" name="c_email" required="required"/>
        </div>
        <div class="order_col_right">
        	Dane Odbiorcy:<br/><br/> 
            <label for="client_name">Odbiorca:</label>
            <input type="text" style="font-size:12px; padding:2px; width:60%;" id="d_name" name="d_name" required="required"/> <input type="checkbox" name="copy_details" id="copy_details" style="vertical-align: middle;" onchange="copy_client_2_delivery_data()"><span id="copy_details"> Taki sam jak zamawiający</span>
            <label for="client_adres">Adres:</label>
            <textarea style="font-size:12px; padding:2px; width:95%; height:50px;" id="d_address" name="d_address" required="required"></textarea>
            <label for="client_contact_person">Osoba do kontaktu:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="d_per" name="d_per" required="required"/>
            <label for="client_contact_tel">Tel. kontaktowy:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="d_tel" name="d_tel" required="required"/>
            <hr />
            <label for="client_def">Rodzaj zamówienia:</label>
            <select style="font-size:12px; padding:2px; width:95%;" name="o_type" id="o_type" required="required">
            <option value="">---</option>
            <?php
			$types_result = $wpdb->get_results("SELECT * FROM mm_o_types WHERE t_status='1' ORDER BY t_name ASC");
				foreach ( $types_result as $types_result ){
					$tid = $types_result->id;
					$t_name = $types_result->t_name;
					?><option value="<?php echo $tid;?>"><?php echo $t_name;?></option><?php
				}
			?>
            </select>
            <label for="client_def">Sposób realizacji:</label>
            <select style="font-size:12px; padding:2px; width:95%;" name="p_type" id="p_type" required="required">
            <option value="">---</option>
            <?php
			$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE pt_status='1' ORDER BY pt_name ASC");
				foreach ( $p_types_result as $p_types_result ){
					$ptid = $p_types_result->id;
					$pt_name = $p_types_result->pt_name;
					?><option value="<?php echo $ptid;?>"><?php echo $pt_name;?></option><?php
				}
			?>
            </select>
            <label for="client_contact_tel">Termin realizacji:</label>
            <input type="date" style="font-size:12px; padding:2px; width:94%;" name="out_date" id="out_date" required="required"/>
            <hr />
            <label for="client_contact_tel">Data podpisania zlecenia/umowy:</label>
            <input type="date" style="font-size:12px; padding:2px; width:94%;" name="u_date" id="u_date"/>
            
            <input type="hidden" name="action" value="submit" />
            </form>
        </div>
        <div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="javascript:void(0)" onclick="clear_step_1_form()">Wyczyść</a></div>
    	    <div class="next_step"><a href="javascript:void(0)" onclick="submit_step_1_form()">Dalej</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function order_step_2(){
	global $wpdb;
	$linkvars = "&oid=".$_GET["oid"];
	$oid = $_GET["oid"];
	//$goback = $_GET['goback'];
	$newurl = get_template_directory_uri();
	
	@$page_action = $_POST["action"];
	if($page_action=="submit"){
		?>
		<div class="form_msg_holder">
		<?php 
		if(@$posts_count>1){
		?>
        <u class="red"><strong>BŁĄD:</strong></u><br/>
        <em class="red">- Przynajmniej jeden produkt musi być dodany do zamówienia.</em><br/>
		<?php
		}else{
			$data_products_log="";			
			$wpdb->query("DELETE FROM mm_products_2_order WHERE oid='$oid'");
			$wpdb->query("DELETE FROM mm_atts_2_order WHERE oid='$oid'");
			$new_temp = 0;
			foreach($_POST as $key => $value){
				$needle1 = "p_";
				$temp = str_replace($needle1, '', $key);
				@$quantity = $_POST["q_".$temp];
				@$note = $_POST["n_".$temp];
				if(strpos($key,$needle1) !== false){
					//$new_temp++;
					$wpdb->query("INSERT INTO mm_products_2_order (id, pid, oid, quant, note, temp) VALUES ('', '$value', '$oid', '$quantity', '$note', '$temp')" );
					$data_products_log .=$value."; ".$oid."; ".$quantity."; ".$note."; ".$temp." /n";
				}				
			}
				
				$products_ordered_result = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
				foreach($products_ordered_result as $products_ordered_result){
					$ppid = $products_ordered_result->temp;
					$rppid = $products_ordered_result->pid;
					$data_products_log .=" {";
					foreach($_POST as $key1 => $value1){
						$needle2 = "p".$ppid."_opt_";
						if(strpos($key1,$needle2)!==false && $ppid!=""){
							$opts_array = (explode("_",$value1));
							$opt1 = $opts_array[0];
							$att1 = $opts_array[1];
							$wpdb->query("INSERT INTO mm_atts_2_order (id, opt, avid, oid, pid, temp) VALUES ('', '$opt1', '$att1', '$oid', '$rppid', '$ppid')" );
							$data_products_log .=$opt1."; ".$att1."; ".$rppid."; ".$ppid." | ";
						}
					}
					$data_products_log .=" }/n";
				}
				
			$data_products_log .=" /n";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());	
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '14', '$user_ID', '$data_products_log @$ipAddress', '$current_time_log')");			
			echo "Dodane produkty zostały zapisane.<br/>";
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?step=3<?php echo $linkvars;?>";
            }, 100);
            </script>
			<?php
		}
		?>
		</div>
		<?php
	}
	generate_order_no($oid);
	?>
    <div class="order_step_holder">
    <div class="order_no">Zamówienie <?php get_order_no($oid);?></div>
    <div class="order_add_products">
        <p>Dodaj produkt do zamówienia:</p>
        <table class="tg1">
        <tbody><tr>
        <th class="tg-0lax" width="350px">Produkt</th>
        <th class="tg-0lax" width="200px"> </th>
        <th class="tg-0lax">Ilość</th>
        <th class="tg-0lax">Opcje</th>
        <th class="tg-0lax-action">&nbsp;</th>
        </tr>
        <tr>
        <td class="tg-0lax" width="350px">
        <!--<select style="font-size:12px; padding:2px; width:350px;" name="product_selector" id="product_selector" onchange="get_product_img_and_options('<?php echo $newurl;?>')">-->
        <input type="text" list="products_list" id="products" style="font-size:12px; padding:2px; width:350px;" placeholder="szukaj lub kliknij dwa razy..." onchange="pop_products_hidden(); get_product_img_and_options('<?php echo $newurl;?>')" autocomplete="off" />
            <datalist id="products_list">
            <option data-value="" value="">---</option>
            <?php
				$products_result = $wpdb->get_results("SELECT * FROM mm_products WHERE p_status='1' ORDER BY p_name ASC");
				foreach ( $products_result as $products_result ){
					$pid = $products_result->pid;
					$p_name = $products_result->p_name;
					$p_code = $products_result->p_code;
					?><option data-value="<?php echo $pid;?>" value="<?php echo $p_code." ".$p_name;?>"><?php echo $p_code." ".$p_name;?></option><?php
				}
			?>
            </datalist>
        <!--</select>-->
        <input type="hidden" name="product_selector" id="product_selector" value="" />
        <script>
		$('#products').on('input', function(){
			var options = $('datalist')[0].options;
			for (var i=0;i<options.length;i++){
			   if (options[i].value == $(this).val()) 
				 {document.getElementById("quantity").focus();break;}
			}
		});
		</script>
        </td>
        <td class="tg-0lax" width="75px" style="text-align:center;">
        <img id="imageToSwap" src="" width="150px">
        </td>
        <td class="tg-0lax" width="75px">
        <!--<select name="quantity" id="quantity" style="font-size:12px; padding:2px; width:50px;">
        <option value="0" selected>0</option>
        <?php
			for($i=1; $i<=100; $i++){
				?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php echo "\n";
			}
			?>
        </select>-->
        <input type="number" id="quantity" name="quantity" min="1" step="1" style="font-size:12px; padding:2px; width:70px;">
        </td>
        <td class="tg-0lax" id="product_options">
        
        </td>
        <td class="tg-0lax"><a href="javascript:void(0)" class="add_to_order" onclick="add_order_row();clearEditor();">&#10010;</a></td>
        </tr>
        </tbody>
        </table>
        <br/>
        <div id="trackingDiv" style="visibility:hidden;"></div>
        <label>Uwagi:</label>
        <textarea style="width:100%; font-size:12px;" id="notes" name="notes"></textarea>
        <script>
		CKEDITOR.replace('notes',{
			height: 100,
			width: 1000
			});
		timer = setInterval(updateDiv,100);
		function updateDiv(){
			var editorText = CKEDITOR.instances.notes.getData();
			$('#trackingDiv').html(editorText);
		}
		function clearEditor(){
			var editorText = CKEDITOR.instances.notes.setData('');
		}
		</script>
        <hr/>
        <!-- pracuj tutaj -->
        <p>Dodane produkty :</p>
        <input id="pcounter" value="0" readonly="readonly" type="hidden"/><input id="pcounter_old" value="0" readonly="readonly" type="hidden"/>
        <input type="hidden" id="pcounter" value="0" />
        <form action="<?php echo get_permalink();?>?step=2<?php echo $linkvars;?>" method="post" id="step_2_data">
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        	<th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
            <th class="tg-0lax" width="250px"><strong>Produkt</strong></th>
        	<th class="tg-0lax" width="100px"> </th>
        	<th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        	<th class="tg-0lax" width="200px"><strong>Opcje</strong></th>
            <th class="tg-0lax" width="200px"><strong>Uwagi</strong></th>
        	<th class="tg-0lax-action">&nbsp;</th>
        </tr>
     	<!-- dynamic products here -->
        <?php
			if($oid!==""){
				get_order_products_step2($oid);
			}else{}
		?>
        </tbody>
        </table>
        <input type="hidden" name="action" value="submit" />
        </form>
        </div>
    </div>
    <div class="order_footer">
    	<hr />
   		<div class="prev_step"><a href="?step=1<?php echo $linkvars;?>">Wstecz</a></div>
    	<div class="next_step"><a href="javascript:void(0)" onclick="submit_step_2_form()">Dalej</a></div>
        <br/><br/><br/><br/>
    </div>
    </div>
    <?php
}

function order_step_3(){
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	global $wpdb;
	$linkvars = "&oid=".$_GET["oid"]."&goback=true";
	$oid = $_GET["oid"];	
	@$page_action = $_POST["action"];
	if($page_action=="submit"){
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$data_final_log="";
		?>
		<div class="form_msg_holder">
		<?php 
		$o_note = $_POST["o_note"];
		$o_lead = $_POST["o_lead"];
		$o_warr = $_POST["o_warr"];
		$data_final_log="{ ".$oid."; ".$o_note."; ".$o_lead."; ".$o_warr."; }/n/n";
		$current_date = time();
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '15', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
		if($o_lead!==""){
			$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_lead='$o_lead', o_warr='$o_warr', o_status='3', in_date='$current_date' WHERE oid='$oid'");
			$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '3', '1', '$current_date')"  );
			
			$blogusers = get_users();
			foreach ( $blogusers as $user ) {
				$uid = $user->ID;
				$wpdb->query("INSERT INTO mm_orders_notifications (id, oid, uid, status) VALUES ('', '$oid', '$uid', '1')"  );
			}
						
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '16', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', 'os_log 3 @$ipAddress', '$current_time_log')");
			new_order_mail_notification($oid);
		}else{
			$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_warr='$o_warr', o_status='2' WHERE oid='$oid'");
			$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '2', '1', '$current_date')"  );
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', 'os_log 2 @$ipAddress', '$current_time_log')");
		}
		echo "Zamówienie zostało zapisane.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo $linkToParent;?>";
        }, 1000);
        </script>
        <?php
	}
	?>
    <div class="order_step_holder">
    <div class="order_no">Zamówienie <?php get_order_no($oid);?></div>
    <div class="order_summary">
        <div class="order_col_left1">
        	<?php get_client_data($oid);?>
        </div>
        <div class="order_col_right1">
        	<?php get_delivery_data($oid);?>
            <hr/>
            <?php get_order_types($oid);?>
        </div>
        &nbsp;<hr/>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="330px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="150px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax"><strong>Opcje</strong></th>
        <th class="tg-0lax" width="300px"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products($oid);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <form action="<?php echo get_permalink();?>?step=3<?php echo'&oid='.$oid;?>" method="post" id="step_3_data">
        <textarea style="font-size:12px;" name="o_note" id="o_note"></textarea>
        <script>
		CKEDITOR.replace('o_note');
		</script>
        <br/>
        <p>Okres Gwarancji:</p>
        <textarea style="font-size:12px;" name="o_warr" id="o_warr"></textarea>
        <script>
		CKEDITOR.replace('o_warr');
		</script>
        <br/>
        <label for="client_def">Opiekun zamówienia:</label>
        <select style="font-size:12px; padding:2px; width:100%;" name="o_lead" id="o_lead">
            <option value="">---</option>
            <?php
			$blogusers = get_users(array());
			// Array of WP_User objects.
			foreach ( $blogusers as $user ) {
			//$user = new WP_User( $user->ID );
				if ( ! empty( $user->roles ) && is_array( $user->roles ) && in_array( 'pracownik_dzial_graficzny', $user->roles ) ) {
					?>
					<option value="<?php echo $user->ID;?>">
					<?php
					echo esc_html( $user->display_name);
					get_user_role($user->ID);
					?>
					</option>
					<?php
				}
			}
			?>
        </select>
        <input type="hidden" name="action" value="submit" />
        </form>
    </div>
    <div class="order_footer">
   		<hr />
	    <div class="prev_step"><a href="?step=2<?php echo $linkvars;?>">Wstecz</a></div>
    	<div class="next_step"><a href="javascript:void(0)" onclick="submit_step_3_form()">Zapisz zamówienie</a></div>
        <br/><br/><br/><br/>
    </div>
    </div>
    <?php
}

function new_order_mail_notification($oid){
global $wpdb;
$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
$user_info = get_userdata($o_lead);		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Nowe zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało dodane, zlecenie to jest obsługiwane przez Ciebie.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź poprawność wprowadzonego zlecenia.<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Nowe zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało dodane, zlecenie to jest obsługiwane przez Ciebie.<br/>Proszę sprawdź poprawność wprowadzonego zlecenia.';

$subject = "Nowe zlecenie - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '$o_lead', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function mm_order_details(){
	global $post;
	$got_order_id = $_GET['order_id'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($got_order_id==null){
		?>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo $linkToParent;?>";
        }, 100);
        </script>
        <?php
	}else{
		mm_order_details_view($got_order_id);
	}
}

function mm_order_details_KSG(){
	global $post;
	$got_order_id = $_GET['order_id'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($got_order_id==null){
		?>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo $linkToParent;?>";
        }, 100);
        </script>
        <?php
	}else{
		mm_order_details_view_KSG($got_order_id);
	}
}

function mm_order_details_view($order_id){
	global $wpdb;
	
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'SEK $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'SEK $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}	
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}
	
	if(@$notification_status=="1" && $o_status>="3"){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">
			Zamówienie <?php get_order_no($order_id);?>
		</div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        <!-- tutaj -->
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor" style="height:300px; width:100%;"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
       <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree($order_id);?>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_home_url();?>/zamowienia/edytuj-zamowienie/?step=1&order_id=<?php echo $order_id;?>">Edytuj Zamówienie</a>
        </div>
        <div class="edit_order_button">
        	<p class="edit_order_heading">Rozpiska produkcyjna:</p>
        </div>
        <form action="<?php echo get_template_directory_uri();?>/print_production_sheet.php" method="post" name="print_form" id="print_form" target="_blank">
        <input type="hidden" name="order_id" value="<?php echo $order_id;?>" id="order_id"/>
        <input type="hidden" name="bogucki" value="no" id="bogucki"/>
        </form>
        <div class="edit_order_button">
	        <a href="#" onclick="document.getElementById('print_form').submit();">Rozpiska na produkcje</a>
        </div>
        <form action="<?php echo get_template_directory_uri();?>/print_production_sheet.php" method="post" name="print_form_bogucki" id="print_form_bogucki" target="_blank">
        <input type="hidden" name="order_id" value="<?php echo $order_id;?>" id="order_id"/>
        <input type="hidden" name="bogucki" value="yes" id="bogucki"/>
        </form> 
        <div class="edit_order_button">
	        <a href="#" onclick="document.getElementById('print_form_bogucki').submit();">Rozpiska bez nazwy klienta i daty realizacji</a>
        </div>       
        <div class="edit_order_button">
        	<p class="edit_order_heading">Protokoły:</p>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>dane-wyjazdu/?oid=<?php echo $order_id;?>">Dane Wyjazdu</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-wyjazdowy/?order_id=<?php echo $order_id;?>">Protokół Wyjazdowy (PW)</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-zdawczo-odbiorczy/?order_id=<?php echo $order_id;?>">Protokół Zdawczo/Odbiorczy (PZO)</a>
        </div>
    </div>
    <?php	
}

function mm_order_details_view_KSG($order_id){
	global $wpdb;
	
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'KSG $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'KSG $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}
	
	if(@$notification_status=="1" && $o_status>="3"){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left3">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_center3">
        	<?php get_payer_data($order_id);?>
        </div>
        <div class="order_col_right3">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree($order_id);?>
        <hr/>
        <?php mm_order_status_tree_ksg($order_id);?>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
        	<p class="edit_order_heading">Rozpiska produkcyjna:</p>
        </div>
        <form action="<?php echo get_template_directory_uri();?>/print_production_sheet.php" method="post" name="print_form" id="print_form" target="_blank">
        <input type="hidden" name="order_id" value="<?php echo $order_id;?>" id="order_id"/>
        <input type="hidden" name="bogucki" value="no" id="bogucki"/>
        </form>
        <div class="edit_order_button">
	        <a href="#" onclick="document.getElementById('print_form').submit();">Rozpiska na produkcje</a>
        </div>
        <form action="<?php echo get_template_directory_uri();?>/print_production_sheet.php" method="post" name="print_form_bogucki" id="print_form_bogucki" target="_blank">
        <input type="hidden" name="order_id" value="<?php echo $order_id;?>" id="order_id"/>
        <input type="hidden" name="bogucki" value="yes" id="bogucki"/>
        </form> 
        <div class="edit_order_button">
	        <a href="#" onclick="document.getElementById('print_form_bogucki').submit();">Rozpiska bez nazwy klienta i daty realizacji</a>
        </div>
    </div>
    <?php	
}

function mm_order_status_tree($order_id){
	global $wpdb;
	$status_count = 1;
	$temp_last = 0;
	$upcomming_one = 0;
	$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $order_type_result as $order_type_result ){
		$p_type = $order_type_result->p_type;
		$o_type = $order_type_result->o_type;
		$out_date = $order_type_result->out_date;
		$now = time();
	}
	if($o_type!='7'){
	?>
    <p class="order_no">Status</p>
    <table class="status_table">
    <tbody>
	<?php
	$main_statuses_result = $wpdb->get_results("SELECT * FROM mm_os_groups WHERE osg_id!='10' ORDER BY order_no ASC");
	foreach ( $main_statuses_result as $main_statuses_result ){
		$osg_id = $main_statuses_result->osg_id;
		$osg_name = $main_statuses_result->osg_name;
		$osg_p_type = $main_statuses_result->p_type;
		if($osg_p_type==$p_type || $osg_p_type=="0"){	
			$status_count++;	
			$sub_group_status_result = $wpdb->get_results("SELECT * FROM mm_os_log WHERE osg_id='$osg_id' AND oid='$order_id' ORDER BY log_date DESC LIMIT 0, 1");
				foreach ( $sub_group_status_result as $sub_group_status_result ){
					$os_id = $sub_group_status_result->os_id;
					$log_date = $sub_group_status_result->log_date;
					$log_date = date("d.m.Y - H:i:s",$log_date);
					$sub_group_details_result = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$os_id' ORDER BY os_id ASC LIMIT 0, 1");
					foreach ( $sub_group_details_result as $sub_group_details_result ){
						$os_name = $sub_group_details_result->os_name;
						$is_last = $sub_group_details_result->is_last;
					}
				}
				if($is_last=="1"){
					$temp_last=$status_count+1;
				}
				
				if($log_date!=""){
					$test_result = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$os_id' ORDER BY os_id ASC LIMIT 0, 1");
					foreach ( $test_result as $test_result ){
					$test_result_name = $test_result->os_name;
					}
					$sub_status = $test_result_name." - ".$log_date;
					$upcomming_one = 1;
				}else{
					$sub_group_status_next_result = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='$osg_id' ORDER BY os_id ASC LIMIT 0, 1");
					foreach ( $sub_group_status_next_result as $sub_group_status_next_result ){
					$os_name_next = $sub_group_status_next_result->os_name;
					}
					if($upcomming_one=="1" && $temp_last==$status_count){
						$sub_status = $os_name_next;
					}else{
						$sub_status="";
					}
					$upcomming_one=0;
				}
				?>
				<tr>
				<td class="status_no <?php if($is_last=="1"){?>completed<?php }elseif($os_name!="" || $temp_last==$status_count){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#1010".$status_count.";";?></td>
				<td class="status_msg"><?php echo $osg_name;?><br/><em><?php echo $sub_status;?></em></td>
				<td class="status_check"><?php if($is_last=="1"){?>&#10003;<?php }elseif($os_name!=""){?>&#9744;<?php }else{?> &#9744; <?php } ?></td>
				</tr>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php				
				$os_id = NULL;
				$log_date = NULL;
				$os_name = NULL;
				$is_last  = "";
		}
	}
	$completed="0";
	$check_completion_result = $wpdb->get_results("SELECT * FROM mm_os_log WHERE oid='$order_id' ORDER BY log_date DESC");
	foreach ( $check_completion_result as $check_completion_result ){
		$stage_completed = $check_completion_result->os_id;
		$date_completed = $check_completion_result->log_date;
		if($stage_completed=="34" || $stage_completed=="40" || $stage_completed=="46" || $stage_completed=="48"){
			$completed="1";
		}
	}
	?>
    <tr>
    <td class="status_no <?php if($completed=="1"){?>completed<?php }else{?>not_active<?php } ?>"><?php echo "&#1010".($status_count+1).";";?></td>
    <td class="status_msg">Zakończone</td>
    <td class="status_check"><?php if($completed=="1"){?>&#10003;<?php }else{?> &#9744; <?php } ?></td>
    </tr>
    </tbody>
    </table>
    <?php
	}else{
	}
}

function mm_order_status_tree_mag($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$temp_last = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	
	$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $order_type_result as $order_type_result ){
		$p_type = $order_type_result->p_type;
		$o_type = $order_type_result->o_type;
		$out_date = $order_type_result->out_date;
		$now = time();
	}
	
	if($o_type!='7'){
	?>
	<p class="order_no">Status</p><table class="status_table">
	<tbody>
	<?php
	$main_statuses_result = $wpdb->get_results("SELECT * FROM mm_os_groups WHERE osg_id!='10' ORDER BY order_no ASC");
	foreach ( $main_statuses_result as $main_statuses_result ){
		$osg_id = $main_statuses_result->osg_id;
		$osg_name = $main_statuses_result->osg_name;
		$osg_p_type = $main_statuses_result->p_type;
		if($osg_p_type==$p_type || $osg_p_type=="0"){	
			$status_count++;	
			$sub_group_status_result = $wpdb->get_results("SELECT * FROM mm_os_log WHERE osg_id='$osg_id' AND oid='$order_id' ORDER BY log_date DESC LIMIT 0, 1");
				foreach ( $sub_group_status_result as $sub_group_status_result ){
					$os_id = $sub_group_status_result->os_id;
					$log_date = date("d.m.Y - H:i:s",$sub_group_status_result->log_date);
					$sub_group_details_result = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$os_id' ORDER BY os_id ASC LIMIT 0, 1");
					foreach ( $sub_group_details_result as $sub_group_details_result ){
						$os_name = $sub_group_details_result->os_name;
						$is_last = $sub_group_details_result->is_last;
					}
				}
				if($is_last=="1"){
					$temp_last=$status_count+1;
				}
				
				if($log_date!=""){
					$test_result = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$os_id' ORDER BY os_id ASC LIMIT 0, 1");
					foreach ( $test_result as $test_result ){
					$test_result_name = $test_result->os_name;
					}
					$sub_status = $test_result_name." - ".$log_date;
					$upcomming_one = 1;
				}else{
					$sub_group_status_next_result = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='$osg_id' ORDER BY os_id ASC LIMIT 0, 1");
					foreach ( $sub_group_status_next_result as $sub_group_status_next_result ){
					$os_name_next = $sub_group_status_next_result->os_name;
					}
					if($upcomming_one=="1" && $temp_last==$status_count){
						$sub_status = $os_name_next;
					}else{
						$sub_status="";
					}
					$upcomming_one=0;
				}
				?>
				<tr>
				<td class="status_no <?php if($is_last=="1"){?>completed<?php }elseif($os_name!="" || $temp_last==$status_count){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#1010".$status_count.";";?></td>
				<td class="status_msg"><?php echo $osg_name;?><br/><em><?php echo $sub_status;?></em></td>
				<td class="status_check"><?php if($is_last=="1"){?>&#10003;<?php }elseif($os_name!=""){?>&#9744;<?php }else{?> &#9744; <?php } ?></td>
				</tr>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php				
				$os_id = NULL;
				$log_date = NULL;
				$os_name = NULL;
				$is_last  = "";
		}
	}
	$completed="0";
	$check_completion_result = $wpdb->get_results("SELECT * FROM mm_os_log WHERE oid='$order_id' ORDER BY log_date DESC");
	foreach ( $check_completion_result as $check_completion_result ){
		$stage_completed = $check_completion_result->os_id;
		$date_completed = $check_completion_result->log_date;
		if($stage_completed=="34" || $stage_completed=="40" || $stage_completed=="46" || $stage_completed=="48"){
			$completed="1";
		}
	}
	?>
    <tr>
    <td class="status_no <?php if($completed=="1"){?>completed<?php }else{?>not_active<?php } ?>"><?php echo "&#1010".($status_count+1).";";?></td>
    <td class="status_msg">Zakończone</td>
    <td class="status_check"><?php if($completed=="1"){?>&#10003;<?php }else{?> &#9744; <?php } ?></td>
    </tr>
    </tbody>
    </table>
    <?php
	}else{
	?>
   	<table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='10' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
			}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
	}
}

function mm_order_status_tree_ksg($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					//$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	
	
	$check_order_type_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid LIMIT 0, 1");
	foreach ( $check_order_type_results as $check_order_type_results ){
		$o_type = $check_order_type_results->o_type;
	}
	if($o_type!="7"){
	?>
   	<table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='9' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
			}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
	}else{
	}
}

function mm_order_edit(){
	global $post;
	$got_order_id = $_GET['order_id'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;

	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$got_order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_lead = $getordersresults->o_lead;
	}

	if($user_ID!=$o_lead){
		if(in_array('administrator', $user_role, true) || in_array('pracownik_sekretariat', $user_role, true)){}else{
		?>
       <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
		}
	}
	
	if($got_order_id==null){
		?>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo $linkToParent;?>";
        }, 100);
        </script>
        <?php
	}else{
		mm_order_edit_view($got_order_id);
	}
}

function mm_orders_edit_list(){
	global $wpdb;
	$action=$_GET["action"];
	$oid_get=$_GET["oid"];
	$del_oid=$_POST["del_oid"];
	
	if($del_oid!=""){
		
		$wpdb->query("DELETE FROM mm_orders WHERE oid='$del_oid'");
		$wpdb->query("DELETE FROM mm_products_2_order WHERE oid='$del_oid'");
		$wpdb->query("DELETE FROM mm_atts_2_order WHERE oid='$del_oid'");
		?><div class="form_msg_holder">
        Zamówienie zostało usunięte.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 100);
		</script>
		<?php
	}
	if($action=="delete" && $oid_get!=null){
		$o_del_name = "";
		$o_del_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid_get'");
		foreach ( $o_del_result as $o_del_result ){
			$o_del_name = $o_del_result->o_no;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_order" id="del_order">
        	<input type="hidden" value="<?php echo $oid_get;?>" name="del_oid" />
        </form>
		<u class="red"><strong>Usuwanie Zamówienia:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $o_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_order_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	?>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">Nr Z</th>
    <th style="max-width:300px; text-align:left">Klienta</th>
    <th style="text-align:center; width:50px;">Data przyjęcia</th>
    <th style="text-align:center; width:50px;">Data realizaji</th>
    <th style="width:100px; text-align:left;">Opiekun</th>
    <th style="width:75px; text-align:left;">Status</th>
    <th style="width:25px">
    <select name="product" style="font-size:12px; padding:2px;">
    	<option>10</option>
        <option>25</option>
        <option>50</option>
        <option>100</option>
    </select></th>
    </tr>
    </thead>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links"><a href="#">&laquo;</a> <a class="active" href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>
    </td>
    </tr>
    </tfoot>
    <tbody>
    <?php
		$o_count=0;
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders ORDER BY out_date DESC");
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			$o_count++;
			$user_info = get_userdata($o_lead);
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_home_url();?>/zamowienia/edytuj-zamowienie/?step=1&order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td><?php echo $out_date;?></td>
                <td><?php echo $user_info->first_name;?></td>
                <td><?php echo $o_status;?></td>
                <td><a href="<?php echo get_home_url();?>/zamowienia/edytuj-zamowienie/?step=1&order_id=<?php echo $oid;?>"><i class='fas fa-edit'></i></a></td>
			</tr>   
			<?php
		}
		?>
   
    </tbody>
    </table>
    <?php
}

function mm_order_edit_view($got_order_id){
	@$current_step = $_GET["step"];
	@$order_id = $_GET["order_id"];
	if($current_step==null){
		$current_step =1; 
	}
	order_steps_header();
	switch ($current_step) {
		case 1:
			order_edit_step_1($order_id);
			break;
		case 2:
			order_edit_step_2($order_id);
			break;
		case 3:
			order_edit_step_3($order_id);
			break;
	}
}

function order_edit_step_1($order_id){
	global $wpdb;
	$stepver = $_GET["step"];
	@$page_action = $_POST["action"];
	$oid_back = $_GET["order_id"];
	
	if($stepver=="1"){	
		$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid_back'");
		foreach ( $oid_results as $oid_results ){
			$cid_back = $oid_results->cid;
			$rid_back = $oid_results->rid;
			$ot_back = $oid_results->o_type;
			$pt_back = $oid_results->p_type;
			$od_back = $oid_results->out_date;
			$ud_back = $oid_results->u_date;
			@$od_back = date('Y-m-d',$od_back);
			if($ud_back!=""){	
			@$ud_back = date('Y-m-d',$ud_back);
			}
			$o_no = $oid_results->o_no;
		}
		
		
		$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
		foreach ( $result_c_step_back as $result_c_step_back ){
			$c_name_back = $result_c_step_back->c_name;
			$c_address_back = base64_encode($result_c_step_back->c_address);
			$c_nip_back = $result_c_step_back->c_nip;
			$c_per_back = $result_c_step_back->c_per;
			$c_tel_back = $result_c_step_back->c_tel;
			$c_email_back = $result_c_step_back->c_email;
		
		}
		
		$result_r_step_back = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid_back'");
		foreach ( $result_r_step_back as $result_r_step_back ){
			$r_name_back = $result_r_step_back->r_name;
			$r_address_back = base64_encode($result_r_step_back->r_address);
			$r_per_back = $result_r_step_back->r_per;
			$r_tel_back = $result_r_step_back->r_tel;		
		}
		?>
		<script>
		window.setTimeout(function(){
		populate_new_order_data_back_edit(<?php echo '"'.$c_name_back.'","'.$c_address_back.'","'.$c_nip_back.'","'.$c_per_back.'","'.$c_tel_back.'","'.$c_email_back.'","'.$r_name_back.'","'.$r_address_back.'","'.$r_per_back.'","'.$r_tel_back.'","'.$ot_back.'","'.$pt_back.'","'.$od_back.'","'.$ud_back.'"';?>);
		}, 100);
		</script>
		<?php		
	}
	
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php
if($_POST["c_name"]=="" || $_POST["c_address"]=="" || $_POST["c_per"]=="" || $_POST["c_tel"]=="" || $_POST["c_email"]=="" || !filter_var($_POST["c_email"], FILTER_VALIDATE_EMAIL) || $_POST["d_name"]=="" || $_POST["d_address"]=="" || $_POST["d_per"]=="" || $_POST["d_tel"]=="" || $_POST["o_type"]=="" || $_POST["p_type"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["c_name"]==""){
				?><em class="red">- Klient/Zamawiający nie może być pusty.</em><br/><?php
			}
			
			if($_POST["c_address"]==""){
				?><em class="red">- Adres nie może być pusty.</em><br/><?php
			}
			
			if($_POST["c_per"]==""){
				?><em class="red">- Osoba zamawiająca nie może być pusta.</em><br/><?php
			}
			
			if($_POST["c_tel"]==""){
				?><em class="red">- Tel. kontaktowy nie może być pusty.</em><br/><?php
			}
			
			if($_POST["c_email"]==""){
				?><em class="red">- E-mail nie może być pusty.</em><br/><?php
			}
			
			if (!filter_var($_POST["c_email"], FILTER_VALIDATE_EMAIL) && $_POST["c_email"]!="") {
				?><em class="red">- Format e-mail nieprawidłowy.</em><br/><?php
			}
			
			if($_POST["d_name"]==""){
				?><em class="red">- Odbiorca nie może być pusty.</em><br/><?php
			}
			
			if($_POST["d_address"]==""){
				?><em class="red">- Adres odbioru nie może być pusty.</em><br/><?php
			}
			
			if($_POST["d_per"]==""){
				?><em class="red">- Osoba kontaktowa nie może być pusta.</em><br/><?php
			}
			
			if($_POST["d_tel"]==""){
				?><em class="red">- Tel. kontaktowy odbiorcy nie może być pusty.</em><br/><?php
			}
			
			if($_POST["o_type"]=="" ){
				?><em class="red">- Rodzaj zamówienia nie może być pusty.</em><br/><?php
			}
			
			if($_POST["p_type"]==""){
				?><em class="red">- Sposób realizacji nie może być pusty.</em><br/><?php
			}
		}else{
			$c_name = $_POST['c_name'];
			$c_address = $_POST['c_address'];
			$c_nip = $_POST['c_nip'];
			$c_per = $_POST['c_per'];
			$c_tel = $_POST['c_tel'];
			$c_email = $_POST['c_email'];
			$c_status = "1";
			$c_date = time();
			
			$d_name = $_POST['d_name'];
			$d_address = $_POST['d_address'];
			$d_per = $_POST['d_per'];
			$d_tel = $_POST['d_tel'];
			
			$o_type = $_POST["o_type"];
			$p_type = $_POST["p_type"];
			
			$out_date = strtotime($_POST["out_date"]);
			$u_date = strtotime($_POST["u_date"]);
			
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_client_log = $c_name.";/n".$c_address.";/n".$c_nip.";/n".$c_per.";/n".$c_tel.";/n".$c_email.";/n";
			$data_recipient_log = $d_name.";/n".$d_address.";/n".$d_per.";/n".$d_tel.";/n";
			$data_full_log = "{ ".$data_client_log."; /n/n".$data_recipient_log."; /n/n".$o_type."; ".$p_type."; ".$out_date." }";
			
			$c_in_db = "";
			$c_in_db = $wpdb->query("SELECT cid FROM mm_clients WHERE c_name='$c_name' AND c_address='$c_address' AND c_nip='$c_nip' AND c_per='$c_per' AND c_tel='$c_tel' AND c_email='$c_email'");
			//tu problem z edycja step 1
			if($c_in_db=="" || $c_in_db=="0"){
				$wpdb->query("INSERT INTO mm_clients (cid, c_name, c_address, c_nip, c_per, c_tel, c_email, c_status, c_date) VALUES ('', '$c_name', '$c_address', '$c_nip', '$c_per', '$c_tel', '$c_email', '$c_status', '$c_date')"  );
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '12', '$user_ID', '$data_client_log @$ipAddress', '$current_time_log')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '12', '$user_ID', '$data_client_log @$ipAddress', '$current_time_log')");
				echo "Nowe dane klienta został zapisany.<br/>";
			}
			
			$r_in_db = "";
			$r_in_db = $wpdb->query("SELECT rid FROM mm_recipients WHERE r_name='$d_name' AND r_address='$d_address' AND r_per='$d_per' AND r_tel='$d_tel'");
			//tu problem z edycja step 1
			if($r_in_db=="" || $r_in_db=="0"){
				$wpdb->query("INSERT INTO mm_recipients (rid, r_name, r_address, r_per, r_tel) VALUES ('', '$d_name', '$d_address', '$d_per', '$d_tel')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '13', '$user_ID', '$data_recipient_log @$ipAddress', '$current_time_log')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '13', '$user_ID', '$data_client_log @$ipAddress', '$current_time_log')");
				echo "Nowe dane odbiorcy został zapisany.<br/>";
			}
			
			if($c_in_db=="" || $c_in_db=="0" || $r_in_db=="" || $r_in_db=="0"){
				//notyfikacje zmiany danych klienta lub odbiorcy
				edit_order_mail_notification_contacts($oid_back, $user_ID);
				edit_order_mail_notification_contacts_KSG($oid_back, $user_ID);
				edit_order_mail_notification_contacts_admin($oid_back, $user_ID);
				edit_order_mail_notification_contacts_WDM($oid_back, $user_ID);
			}
			
			echo " Dane klienta i odbiorcy został zapisany.<br/>";
			
			$cid_step2_results = $wpdb->get_results("SELECT cid FROM mm_clients WHERE c_name='$c_name' AND c_address='$c_address' AND c_nip='$c_nip' AND c_status='1'");
			foreach ( $cid_step2_results as $cid_step2_results ){
				$cid_step2 = $cid_step2_results->cid;
			}
			
			$rid_step2_results = $wpdb->get_results("SELECT rid FROM mm_recipients WHERE r_name='$d_name' AND r_address='$d_address' AND r_per='$d_per' AND r_tel='$d_tel'");
			foreach ( $rid_step2_results as $rid_step2_results ){
				$rid_step2 = $rid_step2_results->rid;
			}
			
			if($oid_back==""){
			$wpdb->query("INSERT INTO mm_orders (oid, o_no, cid, rid, pyid, o_type, p_type, u_date, in_date, out_date, o_notes, o_lead, o_status) VALUES ('', '', '$cid_step2', '$rid_step2', '$o_type', '$p_type', '$u_date', '', '$out_date', '', '', '1')");
			}else{
				$wpdb->query("UPDATE mm_orders SET o_no='', cid='$cid_step2', rid='$rid_step2',o_type='$o_type', p_type='$p_type', u_date='$u_date', out_date='$out_date' WHERE oid='$oid_back'");
			}
			
			$oid_step2_results = $wpdb->get_results("SELECT oid FROM mm_orders WHERE o_no='' AND cid='$cid_step2' AND rid='$rid_step2' AND o_type='$o_type' AND p_type='$p_type' AND in_date='' AND out_date='$out_date' AND o_notes='' AND o_lead='' AND o_status=''");
			foreach ( $oid_step2_results as $oid_step2_results ){
				$oid_step2 = $oid_step2_results->oid;
			}
			
			
			if($oid_back!=""){
				$linkvars = "&order_id=".$oid_back;
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '18', '$user_ID', '$data_full_log oid $oid_back @$ipAddress', '$current_time_log')");
			}else{
				$linkvars = "&order_id=".$oid_step2;
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '18', '$user_ID', '$data_full_log oid $oid_step2 @$ipAddress', '$current_time_log')");
			}
			
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?step=2<?php echo $linkvars;?>";
            }, 100);
            </script>
			<?php
		}
		?></div><?php
	}
	@$client_def_id = $_POST["client_def_id"];
	if($client_def_id!=""){
		$cdef_result_push = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$client_def_id'");
		foreach ( $cdef_result_push as $cdef_result_push ){
			$cid_push= $cdef_result_push->cid;
			$c_name_push = $cdef_result_push->c_name;
			$c_address_push = base64_encode($cdef_result_push->c_address);
			$c_nip_push = $cdef_result_push->c_nip;
			$c_per_push = $cdef_result_push->c_per;
			$c_tel_push = $cdef_result_push->c_tel;
			$c_email_push = $cdef_result_push->c_email;
		
		}
		?>
		<script>
		window.setTimeout(function(){
		populate_new_order_data(<?php echo '"'.$c_name_push.'","'.$c_address_push.'","'.$c_nip_push.'","'.$c_per_push.'","'.$c_tel_push.'","'.$c_email_push.'","'.$client_def_id.'"';?>);
		}, 100);
		</script>
		<?php
	}
	?>
    <div class="order_step_holder">
    	<div class="order_no">Edycja - <?php echo $o_no;?></div>
        <div class="order_col_left">
        	Dane Klienta:<br/><br/>
            <form action="<?php echo get_permalink();?><?php if($oid_back!=""){echo "?step=1&order_id=".$oid_back;}?>" method="post" id="client_def_data">
            <label for="client_def_id">Zdefiniowany Klient/Zamawiający:</label>
            <!--<select name="client_def_id" style="font-size:12px; padding:2px; width:90%;">-->
            <input list="client_def" id="clien_datalist" style="font-size:12px; padding:2px; width:90%;" placeholder="szukaj lub kliknij dwa razy..." autocomplete=off onchange="pop_client_hidden()">
           		<datalist id="client_def">
                <option data-value="" value="---">---</option>
                <?php
				$cdef_result = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_status='1'");
				foreach ( $cdef_result as $cdef_result ){
					$cid = $cdef_result->cid;
					$c_name = $cdef_result->c_name;
					$c_per = $cdef_result->c_per;
					$c_nip = $cdef_result->c_nip;
					?><option data-value="<?php echo $cid;?>" value="<?php echo $c_name." - ".$c_per." (NIP ".$c_nip.")";?>"><?php echo $c_name." - ".$c_per." (NIP ".$c_nip.")";?></option><?php
				}
				?>
                </datalist>
                <input type="hidden" name="client_def_id"  id="client_def_id" value=""/>
            <!--</select>-->
     		<a href="javascript:void(0)" onclick="push_client_def_data()"><i class="material-icons" style="vertical-align:middle;">group_add</i></a>
            </form>
            <br/><br/>
            <form action="<?php echo get_permalink();?>?step=1&order_id=<?php echo $oid_back;?>" method="post" id="step_1_data">
            <!--<input type="hidden" name="cid" id="cid" value="test"/>-->
            <label for="client_name">Klient/Zamawiający:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_name" name="c_name" />
            <label for="client_adres">Adres:</label>
            <textarea style="font-size:12px; padding:2px; width:95%; height:50px;" id="c_address" name="c_address"></textarea>
            <label for="client_nip">Nr NIP:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_nip" name="c_nip"/>
            <label for="client_contact_person">Osoba zamawiająca:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_per" name="c_per"/>
            <label for="client_contact_tel">Tel. kontaktowy:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="c_tel" name="c_tel"/>
            <label for="client_email">E-mail:</label>
            <input type="email" style="font-size:12px; padding:2px; width:95%;" id="c_email" name="c_email"/>
        </div>
        <div class="order_col_right">
        	Dane Odbiorcy:<br/><br/> 
            <label for="client_name">Odbiorca:</label>
            <input type="text" style="font-size:12px; padding:2px; width:60%;" id="d_name" name="d_name"/> <input type="checkbox" name="copy_details" id="copy_details" style="vertical-align: middle;" onchange="copy_client_2_delivery_data()"><span id="copy_details"> Taki sam jak zamawiający</span>
            <label for="client_adres">Adres:</label>
            <textarea style="font-size:12px; padding:2px; width:95%; height:50px;" id="d_address" name="d_address"></textarea>
            <label for="client_contact_person">Osoba do kontaktu:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="d_per" name="d_per"/>
            <label for="client_contact_tel">Tel. kontaktowy:</label>
            <input type="text" style="font-size:12px; padding:2px; width:95%;" id="d_tel" name="d_tel"/>
            <hr />
            <label for="client_def">Rodzaj zamówienia:</label>
            <select style="font-size:12px; padding:2px; width:95%;" name="o_type" id="o_type">
            <option value="">---</option>
            <?php
			$types_result = $wpdb->get_results("SELECT * FROM mm_o_types WHERE t_status='1' ORDER BY t_name ASC");
				foreach ( $types_result as $types_result ){
					$tid = $types_result->id;
					$t_name = $types_result->t_name;
					?><option value="<?php echo $tid;?>"><?php echo $t_name;?></option><?php
				}
			?>
            </select>
            <label for="client_def">Sposób realizacji:</label>
            <select style="font-size:12px; padding:2px; width:95%;" name="p_type" id="p_type">
            <option value="">---</option>
            <?php
			$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE pt_status='1' ORDER BY pt_name ASC");
				foreach ( $p_types_result as $p_types_result ){
					$ptid = $p_types_result->id;
					$pt_name = $p_types_result->pt_name;
					?><option value="<?php echo $ptid;?>"><?php echo $pt_name;?></option><?php
				}
			?>
            </select>
            <label for="client_contact_tel">Termin realizacji:</label>
            <input type="date" style="font-size:12px; padding:2px; width:94%;" name="out_date" id="out_date"/>
            <hr />
            <label for="client_contact_tel">Data podpisania zlecenia/umowy:</label>
            <input type="date" style="font-size:12px; padding:2px; width:94%;" name="u_date" id="u_date"/>
            <input type="hidden" name="action" value="submit" />
            </form>
        </div>
        <div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="javascript:void(0)" onclick="clear_step_1_form()">Wyczyść</a></div>
    	    <div class="next_step"><a href="javascript:void(0)" onclick="submit_step_1_form()">Dalej</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function order_edit_step_2($order_id){
	global $wpdb;
	$linkvars = "&order_id=".$_GET["order_id"];
	$oid = $_GET["order_id"];
	//$goback = $_GET['goback'];
	$newurl = get_template_directory_uri();
	
	@$page_action = $_POST["action"];
	
	if($page_action=="submit"){
		?>
		<div class="form_msg_holder">
		<?php 
		if(@$posts_count>1){
		?>
        <u class="red"><strong>BŁĄD:</strong></u><br/>
        <em class="red">- Przynajmniej jeden produkt musi być dodany do zamówienia.</em><br/>
		<?php
		}else{			
			$wpdb->query("DELETE FROM mm_products_2_order WHERE oid='$oid'");
			$wpdb->query("DELETE FROM mm_atts_2_order WHERE oid='$oid'");
			
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_products_log="";
			$new_temp = 0;
			foreach($_POST as $key => $value){
				$needle1 = "p_";
				$temp = str_replace($needle1, '', $key);
				@$quantity = $_POST["q_".$temp];
				@$note = $_POST["n_".$temp];
				if(strpos($key,$needle1) !== false){
					//$new_temp++;
					$wpdb->query("INSERT INTO mm_products_2_order (id, pid, oid, quant, note, temp) VALUES ('', '$value', '$oid', '$quantity', '$note', '$temp')" );
					$data_products_log .=$value."; ".$oid."; ".$quantity."; ".$note."; ".$temp." /n";
				}				
			}
				
				$products_ordered_result = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
				foreach($products_ordered_result as $products_ordered_result){
					$ppid = $products_ordered_result->temp;
					$rppid = $products_ordered_result->pid;
					$data_products_log .=" {";
					foreach($_POST as $key1 => $value1){
						$needle2 = "p".$ppid."_opt_";
						if(strpos($key1,$needle2)!==false && $ppid!=""){
							$opts_array = (explode("_",$value1));
							$opt1 = $opts_array[0];
							$att1 = $opts_array[1];
							$wpdb->query("INSERT INTO mm_atts_2_order (id, opt, avid, oid, pid, temp) VALUES ('', '$opt1', '$att1', '$oid', '$rppid', '$ppid')" );
							$data_products_log .=$opt1."; ".$att1."; ".$rppid."; ".$ppid." | ";
						}
					}
					$data_products_log .=" }/n";
				}
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '14', '$user_ID', '$data_products_log @$ipAddress', '$current_time_log')");	
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '19', '$user_ID', '$data_products_log oid $oid @$ipAddress', '$current_time_log')");		
			echo "Dodane produkty zostały zapisane.<br/>";
			edit_order_mail_notification($oid, $user_ID);
			edit_order_mail_notification_admin($oid, $user_ID);
			edit_order_mail_notification_hala($oid, $user_ID);
			edit_order_mail_notification_druk($oid, $user_ID);
			edit_order_mail_notification_KSG($oid, $user_ID);
			edit_order_mail_notification_WDM($oid, $user_ID);
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?step=3<?php echo $linkvars;?>";
            }, 100);
            </script>
			<?php
		}
		?>
		</div>
		<?php
	}
	generate_order_no($oid);
	?>
    <form>
    <div class="order_step_holder">
    <div class="order_no">Zamówienie <?php get_order_no($oid);?></div>
    <div class="order_add_products">
        <p>Dodaj produkt do zamówienia:</p>
        <table class="tg1">
        <tbody><tr>
        <th class="tg-0lax" width="350px">Produkt</th>
        <th class="tg-0lax" width="200px"> </th>
        <th class="tg-0lax">Ilość</th>
        <th class="tg-0lax">Opcje</th>
        <th class="tg-0lax-action">&nbsp;</th>
        </tr>
        <tr>
        <td class="tg-0lax" width="350px">
        <!--<select style="font-size:12px; padding:2px; width:350px;" name="product_selector" id="product_selector" onchange="get_product_img_and_options('<?php echo $newurl;?>')">-->
        <input type="text" list="products_list" id="products" style="font-size:12px; padding:2px; width:350px;" placeholder="szukaj lub kliknij dwa razy..." onchange="pop_products_hidden(); get_product_img_and_options('<?php echo $newurl;?>')" autocomplete="off" />
            <datalist id="products_list">
            <option data-value="" value="">---</option>
            <?php
				$products_result = $wpdb->get_results("SELECT * FROM mm_products WHERE p_status='1' ORDER BY p_name ASC");
				foreach ( $products_result as $products_result ){
					$pid = $products_result->pid;
					$p_name = $products_result->p_name;
					$p_code = $products_result->p_code;
					?><option data-value="<?php echo $pid;?>" value="<?php echo $p_code." ".$p_name;?>"><?php echo $p_code." ".$p_name;?></option><?php
				}
			?>
            </datalist>
        <!--</select>-->
        <input type="hidden" name="product_selector" id="product_selector" value="" />
        <script>
		$('#products').on('input', function(){
			var options = $('datalist')[0].options;
			for (var i=0;i<options.length;i++){
			   if (options[i].value == $(this).val()) 
				 {document.getElementById("quantity").focus();break;}
			}
		});
		</script>
        </td>
        <td class="tg-0lax" width="75px" style="text-align:center;">
        <img id="imageToSwap" src="" width="150px">
        </td>
        <td class="tg-0lax" width="75px">
        <!--<select name="quantity" id="quantity" style="font-size:12px; padding:2px; width:50px;">
        <option value="0" selected>0</option>
        <?php
			for($i=1; $i<=100; $i++){
				?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php echo "\n";
			}
			?>
        </select>-->
        <input type="number" id="quantity" name="quantity" min="1" step="1" style="font-size:12px; padding:2px; width:70px;">
        </td>
        <td class="tg-0lax" id="product_options">
        
        </td>
        <td class="tg-0lax"><a href="javascript:void(0)" class="add_to_order" onclick="add_order_row();clearEditor();">&#10010;</a></td>
        </tr>
        </tbody>
        </table>
        <br/>
        <div id="trackingDiv" style="visibility:hidden;"></div>
        <label>Uwagi:</label>
        <textarea style="width:100%; font-size:12px;" id="notes" name="notes"></textarea>
        <script>
		CKEDITOR.replace('notes',{
			height: 100,
			width: 1000
			});
		timer = setInterval(updateDiv,100);
		function updateDiv(){
			var editorText = CKEDITOR.instances.notes.getData();
			$('#trackingDiv').html(editorText);
		}
		function clearEditor(){
			var editorText = CKEDITOR.instances.notes.setData('');
		}
		</script>
        <hr/>
        <!-- pracuj tutaj -->
        <p>Dodane produkty :</p>
        <input id="pcounter" value="0" readonly="readonly" type="hidden"/><input id="pcounter_old" value="0" readonly="readonly" type="hidden"/>
        </form>
        <form action="<?php echo get_permalink();?>?step=2<?php echo $linkvars;?>" method="post" id="step_2_data">
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        	<th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        	<th class="tg-0lax" width="230px"><strong>Produkt</strong></th>
        	<th class="tg-0lax" width="100px"> </th>
        	<th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        	<th class="tg-0lax" width="200px"><strong>Opcje</strong></th>
            <th class="tg-0lax" width="200px"><strong>Uwagi</strong></th>
        	<th class="tg-0lax-action">&nbsp;</th>
        </tr>
     	<!-- dynamic products here -->
        <?php
			if($oid!==""){
				get_order_products_step2($oid);
			}else{}
		?>
        </tbody>
        </table>
        <input type="hidden" name="action" value="submit" />
        </form>
        </div>
    </div>
    <div class="order_footer">
    	<hr />
   		<div class="prev_step"><a href="?step=1<?php echo $linkvars;?>">Wstecz</a></div>
    	<div class="next_step"><a href="javascript:void(0)" onclick="submit_step_2_form()">Dalej</a></div>
        <br/><br/><br/><br/>
    </div>
    </div>
    <?php
}

function order_edit_step_3($order_id){
	global $wpdb;
	@$linkvars = "&order_id=".$_GET["order_id"]."&goback=true";
	@$oid = $_GET["order_id"];	
	@$page_action = $_POST["action"];
	if($page_action=="submit"){
		?>
		<div class="form_msg_holder">
		<?php 
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$data_final_log="";
		
		$o_note = $_POST["o_note"];
		$o_warr = $_POST["o_warr"];
		$o_lead = $_POST["o_lead"];
		
		$data_final_log="{ ".$oid."; ".$o_note."; ".$o_lead."; ".$o_warr."; }/n/n";
		
		$current_date = time();
		
		$get_order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
		foreach ( $get_order_results as $get_order_results ){
			$o_status = $get_order_results->o_status;
		}
		if($o_lead!=""){
			//$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_lead='$o_lead' WHERE oid='$oid'");
			if($o_status<3){			
				$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_warr='$o_warr', o_lead='$o_lead', o_status='3', in_date='$current_date' WHERE oid='$oid'");
				
				$blogusers = get_users();
				foreach ( $blogusers as $user ) {
					$uid = $user->ID;
					$wpdb->query("INSERT INTO mm_orders_notifications (id, oid, uid, status) VALUES ('', '$oid', '$uid', '1')"  );
				}
				
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '3', '1', '$current_date')"  );
			}else{
				$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_warr='$o_warr', o_lead='$o_lead' WHERE oid='$oid'");
			}			
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '16', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', 'os_log 3 @$ipAddress', '$current_time_log')");
		}else{
			//$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_lead='$o_lead' WHERE oid='$oid'");
			if($o_status<=2){
			$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_status='2' WHERE oid='$oid'");
			$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '2', '1', '$current_date')"  );
			}else{
				$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_lead='$o_lead' WHERE oid='$oid'");
			}
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', 'os_log 2 @$ipAddress', '$current_time_log')");
		}
		//$wpdb->query("UPDATE mm_orders SET o_notes='$o_note', o_lead='$o_lead' WHERE oid='$oid'");
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '20', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
		echo "Zamówienie zostało zapisane.<br/>";
		edit_order_mail_notification($oid, $user_ID);
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_home_url();?>/zarzadzaj-zamowieniami/";
        }, 100);
        </script>
        <?php
	}
	$order_resultsx = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
	foreach($order_resultsx as $order_resultsx){
		$o_notes = $order_resultsx->o_notes;
		$o_leads = $order_resultsx->o_lead;
		$o_warrs = $order_resultsx->o_warr;
	}
	?>
    <div class="order_step_holder">
    <div class="order_no">Zamówienie <?php get_order_no($oid);?></div>
    <div class="order_summary">
        <div class="order_col_left1">
        	<?php get_client_data($oid);?>
        </div>
        <div class="order_col_right1">
        	<?php get_delivery_data($oid);?>
            <hr/>
            <?php get_order_types($oid);?>
        </div>
        &nbsp;<hr/>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="330px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="150px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax"><strong>Opcje</strong></th>
        <th class="tg-0lax" width="300px"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products($oid);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <form action="<?php echo get_permalink();?>?step=3<?php echo'&order_id='.$oid;?>" method="post" id="step_3_data">
        <textarea style="font-size:12px;" name="o_note" id="o_note"><?php echo $o_notes;?></textarea>
        
        <script>
		CKEDITOR.replace('o_note');
		</script>
        <br/>
        <p>Okres Gwarancji:</p>
        <textarea style="font-size:12px;" name="o_warr" id="o_warr"><?php echo $o_warrs;?></textarea>
        <script>
		CKEDITOR.replace('o_warr');
		</script>
        <br/>
        <label for="client_def">Opiekun zamówienia:</label>
        <select style="font-size:12px; padding:2px; width:100%;" name="o_lead" id="o_lead">
            <option value="">---</option>
            <?php
			$blogusers = get_users(array());
			// Array of WP_User objects.
			foreach ( $blogusers as $user ) {
			//$user = new WP_User( $user->ID );
				if ( ! empty( $user->roles ) && is_array( $user->roles ) && in_array( 'pracownik_dzial_graficzny', $user->roles ) ) {
					?>
					<option value="<?php echo $user->ID;?>" <?php if($o_leads==$user->ID){?> selected<?php }?>>
					<?php
					echo esc_html( $user->display_name);
					get_user_role($user->ID);
					?>
					</option>
					<?php
				}
			}
			?>
        </select>
        <input type="hidden" name="action" value="submit" />
        </form>
    </div>
    <div class="order_footer">
   		<hr />
	    <div class="prev_step"><a href="?step=2<?php echo $linkvars;?>">Wstecz</a></div>
    	<div class="next_step"><a href="javascript:void(0)" onclick="submit_step_3_form()">Zapisz zamówienie</a></div>
        <br/><br/><br/><br/>
    </div>
    </div>
    <?php
}

function edit_order_mail_notification($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;	

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
		$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info = get_userdata($o_lead);		
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.'. Jesteś opiekunem tego zamówienia.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź poprawność zmienionych elementów. <br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.'. Jesteś opiekunem tego zamówienia.<br/>Proszę sprawdź poprawność zmienionych elementów';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '$o_lead', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_order_mail_notification_admin($oid, $user_ID){
global $wpdb;
	
$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
		$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(35);
$user_info2 = get_userdata(50);
$user_info3 = get_userdata(52);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message3 = 'Dzień dobry '.$user_info3->first_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź wprowadzone zmiany.';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 = $user_info2->user_email;
$user_email_address3 = $user_info3->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '35', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '50', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '52', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
wp_mail($user_email_address3, $subject, $message3, $headers);
}

function edit_order_mail_notification_hala($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;
	
$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(31);	
$user_info2 = get_userdata(32);	
$home_url = $home_url."/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź wprowadzone zmiany';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '31', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '32', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}

function edit_order_mail_notification_druk($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;
	
$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(28);	
$user_info2 = get_userdata(44);	
$home_url = $home_url."/produkcja/dzial-drukarski/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź wprowadzone zmiany';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');

//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '28', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '44', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}

function edit_order_mail_notification_KSG($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;	
	
$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(18);	
$home_url = $home_url."/ksiegowosc/zamowienia/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź wprowadzone zmiany';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '18', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_order_mail_notification_WDM($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;
	

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$p_type = $order_type_result->p_type;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(27);	
$home_url = $home_url."/wdm/wysylka/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź wprowadzone zmiany<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostało zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź wprowadzone zmiany';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
// Send
if($p_type=="1" || $p_type=="4"){
	//db notification
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '27', '$subject', '$message_db', '$current_time_log', '1')");
	wp_mail($user_email_address, $subject, $message, $headers);	
}
}



function edit_order_mail_notification_contacts($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;	

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info = get_userdata($o_lead);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.'. Jesteś opiekunem tego zamówienia.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź poprawność zmienionych danych<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.'. Jesteś opiekunem tego zamówienia.<br/>Proszę  sprawdź poprawność zmienionych danych';

$subject = "Zmiana danych kontakowych w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '$o_lead', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_order_mail_notification_contacts_KSG($oid, $user_ID){
global $wpdb;
	
$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(18);		
$home_url = $home_url."/ksiegowosc/zamowienia/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź poprawność zmienionych danych<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź poprawność zmienionych danych<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$subject = "Zmiana danych kontakowych w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '18', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_order_mail_notification_contacts_admin($oid, $user_ID){
global $wpdb;

$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;	
	
$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(35);
$user_info2 = get_userdatea(50);
$user_info3 = get_userdata(52);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message3 = 'Dzień dobry '.$user_info3->first_name.',<br/><br/>Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź poprawność zmienionych danych';

$subject = "Zmiana danych kontakowych w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$user_email_address3 =  $user_info3->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '35', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '50', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '52', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);	
wp_mail($user_email_address3, $subject, $message3, $headers);
}

function edit_order_mail_notification_contacts_WDM($oid, $user_ID){
global $wpdb;
	
$user_edit = get_userdata($user_ID);	
$user_edit_name = $user_edit->first_name.' '.$user_edit->last_name;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(27);		
$home_url = $home_url."/wdm/wysylka/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę <a href="'.$home_url.'">zaloguj się</a> i sprawdź poprawność zmienionych danych<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Dane zamawiającego lub odbiorcy w zleceniu o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> zostały zedytowane przez '.$user_edit_name.', zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Proszę sprawdź poprawność zmienionych danych';

$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '27', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_date_mail_notification_admin($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(35);
$user_info2 = get_userdata(50);
$user_info3 = get_userdata(52);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message3 = 'Dzień dobry '.$user_info3->first_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b>';

$subject = "Zmiana terminu realizacji zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$user_email_address3 =  $user_info3->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '35', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '50', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '52', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
wp_mail($user_email_address3, $subject, $message3, $headers);
}

function edit_date_mail_notification_lead($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata($o_lead);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez Ciebie.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez Ciebie.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b>';

$subject = "Zmiana terminu realizacji zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '$o_lead', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_date_mail_notification_KSG($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(35);	
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b>';

$subject = "Zmiana terminu realizacji zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '35', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_date_mail_notification_hala($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(31);	
$user_info2 = get_userdata(32);
$home_url = $home_url."/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b>';

$subject = "Zmiana terminu realizacji zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '31', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '32', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}

function edit_date_mail_notification_druk($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(28);	
$user_info2 = get_userdata(44);	
$home_url = $home_url."/produkcja/dzial-drukarski/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.@$user_info2->first_name.' '.@$user_info2->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b>';

$subject = "Zmiana terminu realizacji zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
@$user_email_address2 =  $user_info2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '28', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '44', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}

function edit_date_mail_notification_contacts_WDM($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(27);
$home_url = $home_url."/wdm/wysylka/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Termin realizacji zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy termin realizacji to: <b>'.$out_date.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
$subject = "Zmiana w zleceniu - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}


function edit_status_mail_notification_admin($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$o_status = $order_type_result->o_status;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(35);
$user_info2 = get_userdata(50);
$user_info3 = get_eserdata(52);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message3 = 'Dzień dobry '.$user_info2->first_name.',<br/><br/>Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b>';

$subject = "Zmiana statusu zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;	
$user_email_address3 =  $user_info3->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '35', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '50', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '52', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
wp_mail($user_email_address3, $subject, $message3, $headers);
}

function edit_status_mail_notification_lead($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$o_status = $order_type_result->o_status;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata($o_lead);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez Ciebie.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez Ciebie.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b>';

$subject = "Zmiana statusu zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '$o_lead', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function edit_status_mail_notification_KSG($oid){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$o_status = $order_type_result->o_status;
	$cid = $order_type_result->cid;
	$out_date = date("d.m.Y", intval($order_type_result->out_date));
	
	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(18);
$home_url = $home_url."/ksiegowosc/zamowienia/detale-zamowienia/?order_id=".$oid;		
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Status zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> został zmieniony, zlecenie to jest obsługiwane przez '.$user_info_olead->first_name.' '.$user_info_olead->last_name.'.<br/>Nowy status to: <b>'.get_order_status_mail($o_status).'</b>';

$subject = "Zmiana statusu zlecenia - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '18', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function mm_orders_manage_list(){
	global $wpdb;
	@$action=$_GET["action"];
	@$oid_get=$_GET["oid"];
	@$del_oid=$_POST["del_oid"];
	
	if($del_oid!=""){
		$wpdb->query("DELETE FROM mm_orders WHERE oid='$del_oid'");
		$wpdb->query("DELETE FROM mm_products_2_order WHERE oid='$del_oid'");
		$wpdb->query("DELETE FROM mm_atts_2_order WHERE oid='$del_oid'");
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '21', '$user_ID', '$del_oid @$ipAddress', '$current_time_log')");
		?><div class="form_msg_holder">
        Zamówienie zostało usunięte.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 100);
		</script>
		<?php
	}
	if($action=="delete" && $oid_get!=null){
		$o_del_name = "";
		$o_del_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid_get'");
		foreach ( $o_del_result as $o_del_result ){
			$o_del_name = $o_del_result->o_no;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_order" id="del_order">
        	<input type="hidden" value="<?php echo $oid_get;?>" name="del_oid" />
        </form>
		<u class="red"><strong>Usuwanie Zamówienia:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $o_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_order_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    
    <tbody>
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", intval($get_orders_results->in_date));
			@$out_date = date("d.m.Y", intval($get_orders_results->out_date));
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			@$first_name = substr($user_info->first_name, 0, 1).".";
			@$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_home_url();?>/zamowienia/edytuj-zamowienie/?step=1&order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_home_url();?>/zamowienia/edytuj-zamowienie/?step=1&order_id=<?php echo $oid;?>"><i class='fas fa-edit'></i></a> <a href="<?php echo get_permalink();?>?action=delete&oid=<?php echo $oid;?>"><i class='far fa-trash-alt'></i></a> <a href="#"><i class='far fa-clone'></i></a></td>
			</tr>   
			<?php
		}
		?>
   
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_production_overview(){
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;
	
	if(in_array('administrator', $user_role, true)){
	}
	?>
    <div class="production_overview_holder">
    <div class="graphical_overview_holder">
    	<a href="<?php echo get_permalink();?>dzial-graficzny/">
    	<div class="task_count_holder"><?php 
		if(in_array('pracownik_dzial_graficzny', $user_role, true)){
			count_production_orders_personal();
		}else{
			echo get_graphica_count();
		}
		?><em>zamówień obsługiwanych</em></div>
        <div class="dep_name_holder">Dział Graficzny</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="printing_overview_holder">
	    <a href="<?php echo get_permalink();?>dzial-drukarski/">
    	<div class="task_count_holder"><?php echo get_printing_count();?><em>zamówień obsługiwanych</em></div>
        <div class="dep_name_holder">Dział Drukarski</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="hala_overview_holder">
	    <a href="<?php echo get_permalink();?>hala-produkcyjna/">
    	<div class="task_count_holder"><?php echo get_hala_count();?><em>zamówień obsługiwanych</em></div>
       	<div class="dep_name_holder">Hala Mentor</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function mm_wdm_overview(){
	?>
    <div class="production_overview_holder">
    <div class="graphical_overview_holder">
    	<a href="<?php echo get_permalink();?>wysylka/">
    	<div class="task_count_holder"><?php echo get_ship_count();?><em>zamówień obsługiwanych</em></div>
        <div class="dep_name_holder">Dział Wysyłki</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="printing_overview_holder">
	    <a href="<?php echo get_permalink();?>dostawa/">
    	<div class="task_count_holder"><?php echo get_del_count();?><em>zamówień obsługiwanych</em></div>
        <div class="dep_name_holder">Dział Dostawy</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="hala_overview_holder">
	    <a href="<?php echo get_permalink();?>montaz/">
    	<div class="task_count_holder"><?php echo get_assem_count();?><em>zamówień obsługiwanych</em></div>
       	<div class="dep_name_holder">Dział Montażu</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function mm_production_graphical(){
	$userX = wp_get_current_user();
	$roles = ( array ) $userX->roles;
	if (in_array( 'pracownik_dzial_graficzny', $roles, true )){
		mm_orders_list_graphical_personal();
	}else{
		mm_orders_list_graphical();
	}
}

function mm_production_printing(){
	mm_orders_list_printing();
}

function mm_production_hala(){
	mm_orders_list_hala();
}

function mm_orders_list_graphical_personal(){
	global $wpdb;
	$user = wp_get_current_user();
	$user_ID = $user->ID;
	
	$results_per_page = $_GET["per_page_sel"];
	$curretn_page = $_GET["pg"];
	$sort_by = $_GET["sort_by"];
	$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		//AND o_status<'11'
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_lead='$user_ID' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		//AND o_status<'11'
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_lead='$user_ID' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$finished_style = "";
			$finished_text = "";
			if($o_status>=30){
				$finished_style = "opacity: 0.25 !important;";
				$finished_text = "Proces produkcji został zakończony dla tego zlecenia.\nMoże ono jeszcze oczekiwać na wysyłkę/dostawę/montaż/odbiór osobisty.";				
			}else{
				$finished_style = "";
				$finished_text = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $finished_style;?> <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'" title="<?php echo $finished_text;?>">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>  
	<tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_orders_list_graphical(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'11' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'11' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>  
	<tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_orders_list_printing(){
	global $wpdb;
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
	<tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_orders_list_hala(){
	global $wpdb;
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_orders_list_mag(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_orders_list_mag_internal(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <p>Lista zamówień wewnetrznych magazynowych obsługiwanych obecnie: </p>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_type='7' AND o_status<'53' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_type='7' AND o_status<'53' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_production_graphical_details(){
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;

	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_lead = $getordersresults->o_lead;
		$o_status = $getordersresults->o_status;
	}
	
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}
	
	if(@$notification_status=="1" && $o_status>="3" && $o_status<"11"){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}

	if($user_ID!=$o_lead){
		if(in_array('administrator', $user_role, true)){}else{
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
		}
	}
	
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
		
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'DG $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'DG $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards_cdr($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_graphical($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>edytuj-zamowienie/?step=1&order_id=<?php echo $order_id;?>">Edytuj Zamówienie</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>rozpiska-na-produkcje/?order_id=<?php echo $order_id;?>">Rozpiska na produkcje</a>
        </div>
        <div class="edit_order_button">
        	<p class="edit_order_heading">Protokoły:</p>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>dane-wyjazdu/?oid=<?php echo $order_id;?>">Dane Wyjazdu</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-wyjazdowy/?order_id=<?php echo $order_id;?>">Protokół Wyjazdowy (PW)</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-zdawczo-odbiorczy/?order_id=<?php echo $order_id;?>">Protokół Zdawczo/Odbiorczy (PZO)</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php		
}

function mm_order_status_tree_graphical($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
				
				
				if($value=="11"){
					//$wpdb->query("UPDATE mm_orders_notifications SET status='1' WHERE oid='$oid'");
				}else{
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='2' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}

function mm_production_printing_details(){
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	
	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_status = $getordersresults->o_status;
	}
	$user_ID = get_current_user_id();
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}

	if(@$notification_status=="1" && $o_status>='11' && $o_status<'30'){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'DD $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'DD $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
        <p style="cursor: pointer;" onclick="show_const_elem_list();"><strong>Spis elementów konstrukcyjnych: </strong></p>
        <?php elements_list($order_id);?>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_printing($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>rozpiska-na-produkcje/?order_id=<?php echo $order_id;?>">Rozpiska na produkcje</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php	
}

function mm_order_status_tree_printing($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$new_count = $status_count;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$new_count++;
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				if($value=="30"){
					$status_group="4";
				}
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
				
				if($value=="30"){
					//$wpdb->query("UPDATE mm_orders_notifications SET status='1' WHERE oid='$oid'");
				}else{
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='3' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2" && $status_count!="6" && $status_count!="7" && $status_count!="8" && $status_count!="12"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				
				if($status_count=="6"){
					?>
                    </tbody>
                    </table>                    
                    <p class="order_no_mat">PCV</p><table class="status_table">
                    <tbody>
                    <?php
				}
				
				if($status_count=="7"){
					?>
                    </tbody>
                    </table>                    
                    <p class="order_no_mat">ALU</p><table class="status_table">
                    <tbody>
                    <?php
				}
				
				if($status_count=="12"){
					?>
                    </tbody>
                    </table>                    
                    <p class="order_no_mat">&nbsp;</p><table class="status_table">
                    <tbody>
                    <?php
				}
				
				if($status_count>=8){
					$x = $status_count-2;
					$temp_count = sprintf('%02d', $x);
				}else{
					$temp_count = sprintf('%02d', $status_count);
				}
				?>
				<?php if($status_count!="7"){
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				}
				$is_first="0";
}
	
	$get_special_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='30' ORDER BY order_no ASC");
				foreach ( $get_special_statuses_results as $get_special_statuses_results ){
				$special_os_id = $get_special_statuses_results->os_id;
				$special_os_name = $get_special_statuses_results->os_name;
				$special_os_desc = $get_special_statuses_results->os_desc;
				$special_os_group = $get_special_statuses_results->os_group;
	}
	
	$special_log_date ="";
					$get_special_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$special_os_id' AND oid='$order_id' AND osg_id='$special_os_group' LIMIT 0, 1");
					foreach ( $get_special_os_log_results as $get_special_os_log_results ){
					$special_log_date = $get_special_os_log_results->log_date;
					$special_log_date = date('d.m.y H:i:s', $special_log_date);
	}
	?>
    <tr>
    <td class="status_no <?php if($special_log_date!=""){?>completed<?php }elseif(($special_log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".($temp_count+1).";";?></td>
    <td class="status_msg"><?php echo $special_os_name;?><br/><em><?php echo $special_log_date;?></em></td>
    <td class="status_check"><?php if($special_log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo ($form_count+1);?>" value="<?php echo $special_os_id;?>"><?php } ?></td>
    </tr>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}

function mm_production_hala_details(){
	global $wpdb;
	$order_id = $_GET["order_id"];
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'HM $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'HM $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_production_data($order_id); ?>
        </div>
        <div class="order_col_right2">
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
        <p style="cursor: pointer;" onclick="show_const_elem_list();"><strong>Spis elementów konstrukcyjnych: </strong></p>
        <?php elements_list($order_id);?>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_hala($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>rozpiska-na-produkcje/?order_id=<?php echo $order_id;?>">Rozpiska na produkcje</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php		
}

function mm_order_status_tree_hala($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
				
				if($value=="30"){
					//$wpdb->query("UPDATE mm_orders_notifications SET status='1' WHERE oid='$oid'");
				}else{
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='4' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}


function mm_production_storage_details(){
	global $wpdb;
	$order_id = $_GET["order_id"];
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'MAG $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'MAG $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_production_data($order_id); ?>
        </div>
        <div class="order_col_right2">
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
        <p style="cursor: pointer;" onclick="show_const_elem_list();"><strong>Spis elementów konstrukcyjnych: </strong></p>
        <?php elements_list_special($order_id);?>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_mag($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>rozpiska-na-produkcje/?order_id=<?php echo $order_id;?>">Rozpiska na produkcje</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php		
}

function mm_shiping_list(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'34' AND p_type='1' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'34' AND p_type='1' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_shiping_details(){
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	
	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_status = $getordersresults->o_status;
	}
	$user_ID = get_current_user_id();
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}

	if(@$notification_status=="1" && $o_status>='3' && $o_status<'34'){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'DW $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'DW $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	if($page_action=="save_shipping" && @$_POST["tracking_no"]!="" && @$_POST["shipper"]!=""){
		@$sid_post = $_POST["shipper"];
		@$s_no_post = $_POST["tracking_no"];
		$current_date = time();
		?>
		<div class="form_msg_holder">
		<?php 
		@$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$is_indb = "";
		$is_in = "";
		$is_indb = $wpdb->get_results("SELECT id FROM mm_ship_log WHERE oid='$order_id'");	
		foreach ( $is_indb as $is_indb ){
			$is_in = $is_indb->id;
		}
		if($is_in==""){
			$wpdb->query("INSERT INTO mm_ship_log (id, oid, sid, s_no, s_date) VALUES ('', '$order_id', '$sid_post', '$s_no_post', '$current_date')");
		}else{
			$wpdb->query("UPDATE mm_ship_log SET sid='$sid_post', s_no='$s_no_post', s_date='$current_date' WHERE oid='$order_id'");
		}
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$data_final_log = "{ ".$order_id."; ".$sid_post."; ".$s_no_post." } ";
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '28', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
		echo "Numer przesyłki i Przewoźnik zostały zapisane.<br/>";
		shiping_order_mail_notification($order_id, $sid_post, $s_no_post);
		shiping_order_mail_notification_ksg($order_id, $sid_post, $s_no_post);
		shiping_order_mail_notification_admin($order_id, $sid_post, $s_no_post);
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}elseif($page_action=="save_shipping"){
		?>
		<div class="form_msg_holder">
		<?php 
		echo "Numer przesyłki i Przewoźnik nie mogą być puste.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 1000);
        </script>
        <?php
	}
	$get_s_log_results = $wpdb->get_results("SELECT * FROM mm_ship_log WHERE oid='$order_id' ORDER BY id DESC LIMIT 0, 1");
	foreach ( $get_s_log_results as $get_s_log_results ){
		$sid_saved = $get_s_log_results->sid;
		$s_no_saved = $get_s_log_results->s_no;
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        <!-- -->
        <br/>
		<br/>
        <div class="order_col_left2">
        <p>Notatka produkcyjna:</p><br/>
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="add_notes_button" style="float:right;">
        	<a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div> 
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
        </div>
		<div class="order_col_right2">
        <p>Dane listu przewozowego:</p><br/>
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="shipping_form">
       	<label>Numer przesyłki: </label><input type="text" style="font-size:12px; padding:0px; width:220px;" name="tracking_no" value="<?php echo @$s_no_saved;?>"/><br/><br/>
       	<label>Przewoźnik:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><select style="font-size:12px; padding:0px; width:220px;" name="shipper">
        <option value="">---</option>
        <?php
		$get_shippers_results = $wpdb->get_results("SELECT * FROM mm_shippers WHERE s_status='1' ORDER BY sid ASC");
				foreach ( $get_shippers_results as $get_shippers_results ){
				$sid = $get_shippers_results->sid;
				$s_name = $get_shippers_results->s_name;
				?><option value="<?php echo @$sid;?>" <?php if(@$sid==@$sid_saved){?>selected="selected"<?php } ?>><?php echo @$s_name;?></option><?php
				}
		?>
       	</select>
        <input type="hidden" name="action" value="save_shipping" />
       	</form><br/>
        <div class="add_notes_button" style="float:right;">
        	<a href="javascript:void(0)" onclick="submit_shipping_form();">Zapisz dane</a>
        </div>
        </div>
        <br/><br/>
        <!-- -->
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_shiping($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php		
}

function shiping_order_mail_notification($oid, $sid_post, $s_no_post){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
}

$client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
foreach ( $client_results as $client_results ){
	$c_name = $client_results->c_name;
	$c_address= preg_replace( "/[\n]/", "<br/>", $client_results->c_address );
}

$get_shippers_results = $wpdb->get_results("SELECT * FROM mm_shippers WHERE sid='$sid_post' ORDER BY sid ASC");
foreach ( $get_shippers_results as $get_shippers_results ){
	$s_name = $get_shippers_results->s_name;
}
$home_url = get_home_url();
$user_info = get_userdata($o_lead);		
$clinet_name = $cid;
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.'</b></a> zostało wysłane, zlecenie to jest obsługiwane przez Ciebie.<br/>Możesz teraz poinformować klienta o nadaniu przesyłki.<br/><br/>Klient: <b>'.$c_name.'</b><br>Adres dostawy: <br/><b>'.$c_address.'</b><br>Przesyłka obsługiwana prze: <b>'.$s_name.'</b><br/>Numer przesyłki: <b>'.$s_no_post.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
$subject = "Zlecenie wysłane - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function shiping_order_mail_notification_ksg($oid, $sid_post, $s_no_post){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
}

$client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
foreach ( $client_results as $client_results ){
	$c_name = $client_results->c_name;
	$c_address= preg_replace( "/[\n]/", "<br/>", $client_results->c_address );
}

$get_shippers_results = $wpdb->get_results("SELECT * FROM mm_shippers WHERE sid='$sid_post' ORDER BY sid ASC");
foreach ( $get_shippers_results as $get_shippers_results ){
	$s_name = $get_shippers_results->s_name;
}
$home_url = get_home_url();
$user_info = get_userdata($o_lead);		
$user_info_ksg = get_userdata(18);	
$clinet_name = $cid;
$home_url = $home_url."/ksiegowosc/zamowienia/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info_ksg->first_name.' '.$user_info_ksg->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.'</b></a> zostało wysłane, zlecenie to jest obsługiwane przez '.$user_info->first_name.' '.$user_info->last_name.'.<br/><br/>Klinet: <b>'.$c_name.'</b><br>Adres dostawy: <br/><b>'.$c_address.'</b><br>Przesyłka obsługiwana prze: <b>'.$s_name.'</b><br/>Numer przesyłki: <b>'.$s_no_post.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
$subject = "Zlecenie wysłane - ".$o_no;
$user_email_address =  $user_info_ksg->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function shiping_order_mail_notification_admin($oid, $sid_post, $s_no_post){
global $wpdb;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$cid = $order_type_result->cid;
}

$client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
foreach ( $client_results as $client_results ){
	$c_name = $client_results->c_name;
	$c_address= preg_replace( "/[\n]/", "<br/>", $client_results->c_address );
}

$get_shippers_results = $wpdb->get_results("SELECT * FROM mm_shippers WHERE sid='$sid_post' ORDER BY sid ASC");
foreach ( $get_shippers_results as $get_shippers_results ){
	$s_name = $get_shippers_results->s_name;
}
$home_url = get_home_url();
$user_info = get_userdata($o_lead);		
$user_info_admin = get_userdata(35);
$user_info_admin2 = get_userdata(50);

$clinet_name = $cid;
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info_admin->first_name.' '.$user_info_admin->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.'</b></a> zostało wysłane, zlecenie to jest obsługiwane przez '.$user_info->first_name.' '.$user_info->last_name.'.<br/><br/>Klinet: <b>'.$c_name.'</b><br>Adres dostawy: <br/><b>'.$c_address.'</b><br>Przesyłka obsługiwana prze: <b>'.$s_name.'</b><br/>Numer przesyłki: <b>'.$s_no_post.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$message2 = 'Dzień dobry '.$user_info_admin2->first_name.' '.$user_info_admin2->last_name.',<br/><br/>Zlecenie o numerze <a href="'.$home_url.'"><b>'.$o_no.'</b></a> zostało wysłane, zlecenie to jest obsługiwane przez '.$user_info->first_name.' '.$user_info->last_name.'.<br/><br/>Klinet: <b>'.$c_name.'</b><br>Adres dostawy: <br/><b>'.$c_address.'</b><br>Przesyłka obsługiwana prze: <b>'.$s_name.'</b><br/>Numer przesyłki: <b>'.$s_no_post.'</b><br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';
	
$subject = "Zlecenie wysłane - ".$o_no;
$user_email_address =  $user_info_admin->user_email;
$user_email_address2 =  $user_info_admin2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}


function mm_order_status_tree_shiping($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='5' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}

function mm_delivery_list(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'40' AND p_type='2' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'40' AND p_type='2' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_delivery_details(){
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	
	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_status = $getordersresults->o_status;
	}
	$user_ID = get_current_user_id();
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}

	if(@$notification_status=="1" && $o_status>='30' && $o_status<'40'){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'DDos $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'DDos $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_delivery($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>dane-wyjazdu/?oid=<?php echo $order_id;?>">Dane Wyjazdu</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-wyjazdowy/?order_id=<?php echo $order_id;?>">Protokół Wyjazdowy (PW)</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-zdawczo-odbiorczy/?order_id=<?php echo $order_id;?>">Protokół Zdawczo/Odbiorczy (PZO)</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php			
}

function mm_order_status_tree_delivery($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='6' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
			}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}

function mm_own_pickup_list_display(){
	$userX = wp_get_current_user();
	$roles = ( array ) $userX->roles;
	if (in_array( 'pracownik_dzial_graficzny', $roles, true )){
		mm_own_pickup_list_personal();
	}else{
		mm_own_pickup_list();
	}	
}

function mm_own_pickup_list_personal(){
	global $wpdb;
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;
	
	$results_per_page = $_GET["per_page_sel"];
	$curretn_page = $_GET["pg"];
	$sort_by = $_GET["sort_by"];
	$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<='50' AND p_type='4' AND o_lead='$user_ID' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<='50' AND p_type='4' AND o_lead='$user_ID' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}


function mm_own_pickup_list(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'49' AND p_type='4' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'49' AND p_type='4' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_own_pickup_details(){
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	
	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_status = $getordersresults->o_status;
	}
	$user_ID = get_current_user_id();
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}

	if(@$notification_status=="1" && $o_status>='47' && $o_status<'49'){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;

	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_lead = $getordersresults->o_lead;
	}

	if($user_ID!=$o_lead){
		if(in_array('administrator', $user_role, true)){}else{
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
		}
	}
	
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'OO $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'OO $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_own_pickup($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-zdawczo-odbiorczy/?order_id=<?php echo $order_id;?>">Protokół Zdawczo/Odbiorczy (PZO)</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php			
}

function mm_order_status_tree_own_pickup($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='8' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
			}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}

function mm_asemblly_list(){
	global $wpdb;
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="max-width:300px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('cid')" title="Sortuj według: Klienta">Klienta</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="text-align:center; width:120px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'46' AND p_type='3' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'46' AND p_type='3' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$cid = $get_orders_results->cid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$notification_status="";
			$user_ID = get_current_user_id();
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			?>
			<tr style="cursor: pointer; <?php echo $notification_style;?>" onclick="location.href='<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>'">
                <td><?php echo $o_count;?></td>
                <td><?php echo $o_no;?></td>
                <td><?php echo $c_name." - ".$c_per;?></td>
                <td><?php echo $in_date;?></td>
                <td class="<?php echo $datestyle;?>"><?php echo $out_date;?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_status($o_status);?></td>
                <td><a href="<?php echo get_permalink();?>detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function mm_asemblly_details(){
	$order_id = $_GET["order_id"];
	global $wpdb;
	global $post;
	
	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $getordersresults as $getordersresults ){
		$o_status = $getordersresults->o_status;
	}
	$user_ID = get_current_user_id();
	$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$order_id' AND uid='$user_ID'");
	foreach ( $get_notification_result as $get_notification_result ){
		$notification_status = $get_notification_result->status;
	}

	if(@$notification_status=="1" && $o_status>='30' && $o_status<'46'){
		$wpdb->query("UPDATE mm_orders_notifications SET status='0' WHERE oid='$order_id' AND uid='$user_ID'");
	}else{
	}
	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	@$page_action = $_POST["action"];
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO o_notes (nid, oid, n_type, note, n_date) VALUES ('', '$order_id', 'DM $user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '31', '$user_ID', 'DM $ksg_note @$ipAddress', '$current_time_log')");
		note_order_mail_notification($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_admin($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_hala($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_druk($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_KSG($order_id, $user_ID, $ksg_note);
		note_order_mail_notification_WDM($order_id, $user_ID, $ksg_note);
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
        }, 100);
        </script>
        <?php
	}
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$o_status = $get_orders_results->o_status;
	}
	?>
    <div class="order_details_holder"> 
    	<div class="order_no">Zamówienie <?php get_order_no($order_id);?></div>
        <p style="font-size:12px; width:100%; height:15px; text-align:center; color:#09F;">Zamówienie na etapie: <b><?php get_order_status_full($o_status);?></b></p>
        <div cass="order_summary">
        <br/>
        <div class="order_col_left2">
        	<?php get_client_data($order_id); ?>
        </div>
        <div class="order_col_right2">
        	<?php get_delivery_data($order_id);?>
            <hr/>
            <?php get_order_types($order_id);?>
            <?php get_order_lead($order_id);?>
            <hr/>
            <?php get_order_warr($order_id);?>
        </div>
        <div class="order_hr_separator"><hr/></div>
        <div>
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        <th class="tg-0lax" width="20px"><strong>Lp.</strong></th>
        <th class="tg-0lax" width="190px"><strong>Produkt</strong></th>
        <th class="tg-0lax" width="50px"> </th>
        <th class="tg-0lax" width="50px"><strong>Ilość</strong></th>
        <th class="tg-0lax" width="120px;"><strong>Opcje</strong></th>
        <th class="tg-0lax"><strong>Uwagi</strong></th>
        </tr>
        <?php get_order_products_with_pcards($order_id);?>
        </tbody>
        </table>
        </div>
        <p>Uwagi dodatkowe:</p>
        <em><?php get_order_notes($order_id);?></em>
        <br/><br/>
       	<?php get_production_notes($order_id);?>
        <br/>
        Notatka produkcyjna:
        <form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" id="note_form">
       	 <textarea name="ksg_note" id="SCEditor"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz</a>
        </div>
        <script>
		CKEDITOR.replace('SCEditor');
		</script>
    </div>
    </div>
    <div class="order_status_holder">
    	<?php mm_order_status_tree_asemblly($order_id);?>
        <hr style="margin:15px 0px 15px 0px;"/>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>formularz-zamowienia/?oid=<?php echo $order_id;?>">Fromularz Zamówienia</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>dane-wyjazdu/?oid=<?php echo $order_id;?>">Dane Wyjazdu</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-wyjazdowy/?order_id=<?php echo $order_id;?>">Protokół Wyjazdowy (PW)</a>
        </div>
        <div class="edit_order_button">
	        <a href="<?php echo get_permalink();?>protokol-zdawczo-odbiorczy/?order_id=<?php echo $order_id;?>">Protokół Zdawczo/Odbiorczy (PZO)</a>
        </div>
        <br/>
        <br/>
    </div>
    <?php	
}

function mm_order_status_tree_asemblly($order_id){
	global $wpdb;
	$upcomming_one = 0;
	$status_count=1;
	$is_first = 1;
	$form_count = 0;
	$oid = $_GET["order_id"];
	@$page_action = $_POST["action"];
	
	if($page_action=="update_status"){			
		foreach($_POST as $key => $value){
			$status_group = $_POST["statusgroup"];
			$needle1 = "status_";
			$current_time = time();
			$o_status ="0";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			if(strpos($key,$needle1) !== false){
				$wpdb->query("INSERT INTO mm_os_log (id, oid, os_id, osg_id, log_date) VALUES ('', '$oid', '$value', '$status_group', '$current_time')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', '$oid os_log $value @$ipAddress', '$current_time_log')");
				$get_current_status_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
				foreach ( $get_current_status_results as $get_current_status_results ){
					$o_status = $get_current_status_results->o_status;
				}
				if($o_status<$value){
					$wpdb->query("UPDATE mm_orders SET o_status='$value' WHERE oid='$oid'");
				}
			}else{}				
		}	
		?>
		<script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>";
		}, 100);
		</script>
        <?php
	}
	?>
    <p class="order_no">Status</p><table class="status_table">
    <tbody>
    		<form action="<?php echo get_permalink();?>?order_id=<?php echo $order_id;?>" method="post" name="status_update" id="status_update">
			<?php
				$get_graphical_statuses_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_group='7' ORDER BY order_no ASC");
				foreach ( $get_graphical_statuses_results as $get_graphical_statuses_results ){
				$os_id = $get_graphical_statuses_results->os_id;
				$os_name = $get_graphical_statuses_results->os_name;
				$os_desc = $get_graphical_statuses_results->os_desc;
				$os_group = $get_graphical_statuses_results->os_group;
				$is_last = $get_graphical_statuses_results->is_last;
				$status_count++;
				$form_count++;
				$temp_count = sprintf('%02d', $status_count);
					$log_date ="";
					$get_os_log_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$os_id' AND oid='$order_id' AND osg_id='$os_group' LIMIT 0, 1");
					foreach ( $get_os_log_results as $get_os_log_results ){
					$log_date = $get_os_log_results->log_date;
					$log_date = date('d.m.y H:i:s', $log_date);
					}
					if($log_date!=""){
						$upcomming_one=$status_count+1;
					}
					
				?>
                <?php if($status_count!="2"){?>
				<tr class="status_row">
				<td>&#10074;</td>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
				</tr>
				<?php	
				}else{}
				?>
				<tr>
				<td class="status_no <?php if($log_date!="" && $upcomming_one!=$status_count){?>completed<?php }elseif(($log_date=="" && $upcomming_one==$status_count) || $is_first=="1"){?>active<?php }else{?> not_active <?php } ?>"><?php echo "&#101".$temp_count.";";?></td>
				<td class="status_msg"><?php echo $os_name;?><br/><em><?php echo $log_date;?></em></td>
				<td class="status_check"><?php if($log_date!=""){?>&#10003;<?php }else{?><input type="checkbox" name="status_<?php echo $form_count;?>" value="<?php echo $os_id;?>"><?php } ?></td>
				</tr>
       			<?php
				$is_first="0";
}
	?>
    </tbody>
    </table>
    <input type="hidden" name="statusgroup" value="<?php echo $os_group;?>" />
    <input type="hidden" name="action" value="update_status" />
    </form>
    <div class="edit_order_button">
        <a href="javascript:void(0)" onclick="submit_status_update()">Aktualizuj status zamówienia</a>
    </div>
    <?php
}

function delivery_asemblly_protocol(){
	$order_id = $_GET['order_id'];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}else{
		
	$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $oid_results as $oid_results ){
		$o_no = $oid_results->o_no;
		$o_lead = $oid_results->o_lead;
		$ot_back = $oid_results->o_type;
		$rid_back = $oid_results->rid;
	}
	
	$user_info = get_userdata($o_lead);
	$display_name = $user_info->display_name;
	
	$get_rec_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid_back' LIMIT 0, 1");
	foreach ( $get_rec_results as $get_rec_results ){
		$r_name = $get_rec_results->r_name;
		$r_address = $get_rec_results->r_address;
		$r_per = $get_rec_results->r_per;
		$r_tel = $get_rec_results->r_tel;
	}
	?>
    <div>
        <div class="order_form_header_holder">
            <div class="order_form_logo_holder">
                <?php 
                // change header date basde on order type
                if($ot_back=="1" || $ot_back=="2" || $ot_back=="3" || $ot_back=="4" || $ot_back=="7"){ 
                ?>
                <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form.png" alt="Mentor - przyrodnicze ścieżki edukacyjne" />
                <p class="bold">Mentor sp. j. Agencja Reklamy i Dydaktyki<br/>Elżbieta i Paweł Majchrzak</p>
                <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-18-82-542 / Telefon: 94 366 59 75<br/>e-mail: biuro@mentor-polska.pl</p>
                <?php
                }
                // header for wydawnictwo
                if($ot_back=="5"){ 
                ?>
                <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_w.png" alt="Mentor Wydawnictwo Elżbieta Majchrzak" />
                <p class="bold">Mentor Wydawnictwo Elżbieta Majchrzak</p>
                <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-12-06-048 / Telefon: 94 366 59 60<br/>e-mail: wydawnictwo@mentor-polska.pl</p>
                <?php
                }
                
                // header for premium
                if($ot_back=="6"){ 
                ?>
                <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_p.png" alt="PREMIUM sp. z o.o." />
                <p class="bold">PREMIUM sp. z o.o.<br/>Grupa MENTOR sp.j.</p>
                <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-20-89-343 / Telefon: 94 366 59 60<br/>e-mail: biuro@mentorpremium.com</p>
                <?php
                }
                ?>
            </div>
        </div>
        <br/><br/>
        <div class="order_no">PROTOKÓŁ WYJAZDOWY</div>
        <div class="order_no"><?php echo $o_no;?></div>
        <div class="order_lead">Opiekun zlecenia:<p><?php echo $display_name;?></p></div>
        <div class="order_protocol_content">
        Data i godzina wyjazdu spod siedziby: ...........................................................................<br/>
        Data i godzina powrotu: .......................................................................................................<br/>
        Marka i nr rejestracyjny pojazdu: ......................................................................................<br/>
        Ilość dni w trasie:........................................<br/><br/>
        Wyjazd do: <b><?php echo $r_name;?></b><br/>
        Adres: <b><?php echo $r_address;?></b><br/>
        Kontakt: <b><?php echo $r_per;?></b> tel. <b><?php echo $r_tel;?></b><br/><br/>
        Odwóz: <div class="checkbox_protocol">&#9744;</div><div class="horizontal_spacer">&nbsp;</div>*zaznaczyć X lub nie zaznaczać<br/><br/>
        Kierowca (imię i nazwisko):<br/><br/>
        1)	…………………………………………………………………………………………………..<br/>
        2)	…………………………………………………………………………………………………..<br/><br/>
        Osoby towarzyszące (imię i nazwisko):<br/><br/>
        1)	…………………………………………………………………………………………………..<br/>
        2)	…………………………………………………………………………………………………..<br/>
        3)	…………………………………………………………………………………………………..<br/>
        4)	…………………………………………………………………………………………………..<br/>
        5)	…………………………………………………………………………………………………..<br/>
        <br/>
        Montaż: <div class="checkbox_protocol">&#9744;</div><div class="horizontal_spacer">&nbsp;</div>*zaznaczyć X lub nie zaznaczać<br/><br/>
        Kierowca (imię i nazwisko):<br/><br/>
        1)	…………………………………………………………………………………………………..<br/>
        2)	…………………………………………………………………………………………………..<br/><br/>
        Montażyści (imię i nazwisko):<br/><br/>
        1)	…………………………………………………………………………………………………..<br/>
        2)	…………………………………………………………………………………………………..<br/>
        3)	…………………………………………………………………………………………………..<br/>
        4)	…………………………………………………………………………………………………..<br/>
        5)	…………………………………………………………………………………………………..<br/><br/>
        
        Stan początkowy licznika: ………………………………………………………………………………<br/>
		Stan końcowy licznika: …………………………………………………………………………………..<br/><br/>
        Tankowanie:<br/><br/>
        1. Spod firmy:<br />
		<div class="horizontal_spacer_small">&nbsp;</div>a) TAK <div class="checkbox_protocol">&#9744;</div><br />
		<div class="horizontal_spacer_small">&nbsp;</div>b) NIE <div class="checkbox_protocol">&#9744;</div><br /><br />
        
        2. W trasie : <br />
        <div class="horizontal_spacer_small">&nbsp;</div>a) Miejscowość:………………………………………………………………………………………………<br />
       	<div class="horizontal_spacer_small">&nbsp;</div>b) Data:…………………………………………………………………………………………………………..<br />
        <div class="horizontal_spacer_small">&nbsp;</div>c) Ilość paliwa:………………………………………………………………………………………………..<br />
		<div class="signature"><img src="<?php echo get_template_directory_uri();?>/img/signature.png" /></div>
        </div>
      </div>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?>?order_id=<?php echo $order_id;?>">Wstecz</a></div>
    <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_delivery_assemblly_protocol.php?oid=<?php echo $order_id;?>" target="_blank">Drukuj</a></div>
    <?php
	}
}

function pickup_delivery_protocol(){
	$order_id = $_GET['order_id'];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}else{	
		$get_order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' LIMIT 0, 1");
		foreach ( $get_order_results as $get_order_results ){
			$rid = $get_order_results->rid;
			$o_no = $get_order_results->o_no;
			$cid = $get_order_results->cid;
			$o_type = $get_order_results->o_type;
			$p_type = $get_order_results->p_type;
		}
		
		$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$p_type' ORDER BY pt_name ASC");
		foreach ( $p_types_result as $p_types_result ){
			$pt_name = $p_types_result->pt_name;
		}
		
		$get_rec_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
		foreach ($get_rec_results as $get_rec_results){
			$r_name = $get_rec_results->r_name;
			$r_address = $get_rec_results->r_address;
			$r_per = $get_rec_results->r_per;
			$r_tel = $get_rec_results->r_tel;
		}
		
		$client_date_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
		foreach ( $client_date_results as $client_date_results ){
			$c_name = $client_date_results->c_name;
			$c_address = preg_replace( "/[\n]/", "<br/>", $client_date_results->c_address );
			$c_nip = $client_date_results->c_nip;
			$c_per = $client_date_results->c_per;
			$c_tel = $client_date_results->c_tel;
		}
		
		//if(@$of_date==""){
		//	$of_date = date("d.m.Y");
		//}else{
		//	$of_date = date("d.m.Y", $of_date);
		//}
		if(@$of_date==""){
		$of_date = date("Y-m-d");
		}else{
			$of_date = date("Y-m-d", $of_date);
		}
	?>
    <br/>
    <div class="container_prints" style="text-align:right;">
 		<input type="button" value="POL" onclick="selected_PL()" /> <input type="button" value="SLO" onclick="selected_SLO()" /> <input type="button" value="ENG" onclick="selected_ENG()" />
    </div>
    <br/><br/>
    <div class="order_form_header_holder">
		<div class="order_form_logo_holder">
        	<?php 
			// change header date basde on order type
			if($o_type=="1" || $o_type=="2" || $o_type=="3" || $o_type=="4" || $o_type=="7"){ 
			?>
		   	<img src="<?php echo get_template_directory_uri();?>/img/logo_order_form.png" alt="Mentor - przyrodnicze ścieżki edukacyjne" />
            <p class="bold">Mentor sp. j. Agencja Reklamy i Dydaktyki<br/>Elżbieta i Paweł Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-18-82-542 / Telefon: 94 366 59 75<br/>e-mail: biuro@mentor-polska.pl</p>
            <?php
            }
			// header for wydawnictwo
			if($o_type=="5"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_w.png" alt="Mentor Wydawnictwo Elżbieta Majchrzak" />
            <p class="bold">Mentor Wydawnictwo Elżbieta Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-12-06-048 / Telefon: 94 366 59 60<br/>e-mail: wydawnictwo@mentor-polska.pl</p>
            <?php
			}
			
			// header for premium
			if($o_type=="6"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_p.png" alt="PREMIUM sp. z o.o." />
            <p class="bold">PREMIUM sp. z o.o.<br/>Grupa MENTOR sp.j.</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-20-89-343 / Telefon: 94 366 59 60<br/>e-mail: biuro@mentorpremium.com</p>
            <?php
			}
			?>
        </div>
        <form action="<?php echo get_template_directory_uri();?>/print_poz.php" method="get" name="print_poz" id="print_poz" target="_blank">
        <input type="hidden" value="<?php echo $order_id;?>" name="oid" id="oid" />
        <input type="hidden" value="PL" name="lang" id="lang" />
        <input type="hidden" value="yes" name="stamp" id="stamp" />
        <input type="hidden" value="yes" name="wood" id="wood" />
        <div class="order_form_client_data_holder">
            <div class="order_form_date">Przyrowo <input type="date" value="<?php echo $of_date;?>" name="of_date" id="of_date" /></div>
        </div>
        </form>
        <div class="order_form_order_no_holder">
        	<span class="PL_ is-visible">Protokół Zdawczo/Odbiorczy</span>
            <span class="SLO_ hidden">Protokol o odovzdaní a prebratí tovaru</span>
            <span class="ENG_ hidden">Delivery / Assembly / Pickup Protocol</span>
            <br/><?php echo $o_no;?>
        </div>
        <div>
        <div class="order_protocol_content">
        <div class="container_prints">
            <div class="row_prints">
                <div class="cell_prints" style="width:25px; text-align:left;">
                <strong><span class="PL_ is-visible">Lp.</span><span class="SLO_ hidden">P.č.</span><span class="ENG_ hidden">No.</span></strong>
                </div>
                <div class="cell_prints" style="width:300px; text-align:left;">
               	<strong><span class="PL_ is-visible">Nazwa towaru:</span><span class="SLO_ hidden">Názov tovaru:</span><span class="ENG_ hidden">Product Name:</span></strong>
                </div>
                <div class="cell_prints" style="width:450px; text-align:left;">
                <strong><span class="PL_ is-visible">Opcje:</span><span class="SLO_ hidden">Špecifikácia tovaru:</span><span class="ENG_ hidden">Options:</span></strong>
                </div>
                <div class="cell_prints" style="width:20px; text-align:center;">
                <strong><span class="PL_ is-visible">Ilość:</span><span class="SLO_ hidden">Množstvo:</span><span class="ENG_ hidden">Quantity:</span></strong>
                </div>
            </div>
        <?php
		$lp_count = 1;
		$total_quant=0;
		$get_products_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
		foreach ( $get_products_results as $get_products_results ){
			$pid = $get_products_results->pid;
			$temp = $get_products_results->temp;
			$quant = $get_products_results->quant;
			$note = $get_products_results->note;
			$get_pro_det_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
			foreach ( $get_pro_det_results as $get_pro_det_results ){
				$p_name = $get_pro_det_results->p_name;
				$p_name = str_replace("OLD_", "", $p_name);
				$p_code = $get_pro_det_results->p_code;
				$p_code = str_replace("OLD_", "", $p_code);
			}
			
			$options = get_product_opts_ret($order_id, $pid, $temp);
			if($options!=""){
				$options = $options;
			}else{
				$options=$note;
			}
		if($p_code!="M-MWG" && $p_code!="M-OPG" && $p_code!="M-ODB" && $p_code!="M-WYSP" && $p_code!="M-WYS" && $p_code!="M-DOS" && $p_code!="M-DBP" && $p_code!="M-MON"){	
		$total_quant+=$quant;	
		?>
            <div class="row_prints">
                <div class="cell_prints" style="width:25px; text-align:left; vertical-align:top;">
                <?php echo $lp_count;?>.
                </div>
                <div class="cell_prints" style="width:300px; text-align:left; vertical-align:top;">
               	<em style=" font-size:8px; color:#999; float:right;">(<?php echo $p_code;?>)</em><?php echo $p_name;?>
                </div>
                <div class="cell_prints" style="width:450px; text-align:left; vertical-align:top; font-size:10px; line-height:10px;">
				<?php echo $options;?>
                </div>
                <div class="cell_prints" style="width:20px; text-align:center; vertical-align:middle;">
                <?php echo $quant;?>
                </div>
            </div>

        <?php
			$lp_count++;
		}
		}
        ?>
        	<div class="row_prints">
                <div class="cell_prints" style="width:25px; text-align:left; vertical-align:top;">
                &nbsp;
                </div>
                <div class="cell_prints" style="width:300px; text-align:left; vertical-align:top;">
               	&nbsp;
                </div>
                <div class="cell_prints" style="width:450px; text-align:right; vertical-align:top; font-size:12px; line-height:12px;">
				<span class="PL_ is-visible">Razem:</span><span class="SLO_ hidden">Spolu:</span><span class="ENG_ hidden">Total:</span>
                </div>
                <div class="cell_prints" style="width:20px; text-align:center; vertical-align:middle;">
                <b><?php echo $total_quant;?></b>
                </div>
            </div>
        </div>
		<br/><br/>
        <div class="container_prints">
        	<div class="row_prints">
                <div class="cell_prints" style="width:33%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                	<p style="padding:0px 0px 0px 20px;"><span class="PL_ is-visible">Przekazujący:</span><span class="SLO_ hidden">Odovzdávajúci:</span><span class="ENG_ hidden">Transferor:</span></p>
                </div>
                <div class="cell_prints" style="width:33%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                	<p style="padding:0px 0px 0px 20px;"><span class="PL_ is-visible">Zamawiający:</span><span class="SLO_ hidden">Objednávajúci:</span><span class="ENG_ hidden">Purchaser:</span></p>
                </div>
                <div class="cell_prints" style="width:33%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                	<p style="padding:0px 0px 0px 20px;"><span class="PL_ is-visible">Przyjmujący:</span><span class="SLO_ hidden">Preberajúci:</span><span class="ENG_ hidden">Recipient:</span></p>
                </div>
            </div>
            <div class="row_prints">
                <div class="cell_prints" style="width:33%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                <?php 
				// change header date basde on order type
				if($o_type=="1" || $o_type=="2" || $o_type=="3" || $o_type=="4" || $o_type=="7"){ 
				?>
					<p class="bold" style="padding:0px 0px 0px 20px;">Mentor sp. j. Agencja Reklamy i Dydaktyki<br/>Elżbieta i Paweł Majchrzak</p>
					<p style="padding:0px 0px 0px 20px;">Przyrowo 14 B, 78-320 Połczyn-Zdrój</p>
				<?php
				}
				// header for wydawnictwo
				if($o_type=="5"){ 
				?>
					<p class="bold" style="padding:0px 0px 0px 20px;">Mentor Wydawnictwo Elżbieta Majchrzak</p>
					<p style="padding:0px 0px 0px 20px;">Przyrowo 14 B, 78-320 Połczyn-Zdrój</p>
				<?php
				}
				
				// header for premium
				if($o_type=="6"){ 
				?>
                    <p class="bold" style="padding:0px 0px 0px 20px;">PREMIUM sp. z o.o.<br/>Grupa MENTOR sp.j.</p>
					<p style="padding:0px 0px 0px 20px;">Przyrowo 14 B, 78-320 Połczyn-Zdrój</p>
				<?php
				}
				?>
                </div>
                <div class="cell_prints" style="width:33%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                    <p class="bold" style="padding:0px 0px 0px 20px;"><?php echo $c_name;?></p>
                    <p style="padding:0px 0px 0px 20px;"><?php echo $c_address;?></p>
                </div>  
                <div class="cell_prints" style="width:33%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                    <p class="bold" style="padding:0px 0px 0px 20px;"><?php echo $r_name;?></p>
                    <p style="padding:0px 0px 0px 20px;"><?php echo $r_address;?></p>
                </div>          
            </div>
		</div>
        <br/><br/>
        <div class="container_prints">
        	<div class="cell_prints" style="width:100%; text-align:justify; vertical-align:top; border:0px solid #FFF;">
            	<div id="wood_info">
                <span class="PL_ is-visible">
                <p style="padding:0px 0px 0px 20px; color:#F00;">
                	<strong>UWAGA:</strong> Produkty drewniane powinny być przechowywane w odpowiednich warunkach. Drewno musi być składowane w przewiewnym oraz osłoniętym miejscu, jak najbardziej zbliżonym do warunków naturalnych. Za sposób oraz warunki przechowywania zamówionych produktów odpowiada klient. Niestosowanie się do wskazanych warunków przechowywania może skutkować utratą gwarancji. 
                </p>
                </span>
                <span class="SLO_ hidden">
                <p style="padding:0px 0px 0px 20px; color:#F00;">
                	<strong>POZOR:</strong> Drevené produkty musia byť skladované vo vhodných podmienkach, to znamená na dobre vetrateľnom a tienistom mieste, tak aby sa podmienky skladovania čo najviac približovali prírodným podmienkam prostredia. Za spôsob a podmienky skladovania objednaných produktov zodpovedá zákazník. V prípade, že zákazník uskladní drevené produkty na nevhodnom mieste a za nevhodných podmienok, môže produkt stratiť záruku poskytovanú výrobcom. 
                </p>
                </span>
                <span class="ENG_ hidden">
                <p style="padding:0px 0px 0px 20px; color:#F00;">
                	<strong>NOTE:</strong> Wooden products should be stored in proper conditions. Wood must be stored in an airy and sheltered place as close to natural conditions as possible. The customer is responsible for the manner and conditions of storage of the ordered products. Failure to comply with the indicated storage conditions may result in the loss of the warranty. 
                </p>
                </span>
                <span class="PL_ is-visible">
                <p style="padding:0px 0px 0px 20px;">
                	Szczegółowy opis rekomendowanego przechowywania produktów drewnianych znajduje się w Regulaminie Zakupów na https://mentorsklep.pl/pl/i/Regulamin-zakupow/2 oraz w  Instrukcji Kontroli i Konserwacji (przekazanej wraz z Kartą Gwarancyjną) 
                </p> 
                </span>
                <span class="SLO_ hidden">               
                <p style="padding:0px 0px 0px 20px;">
                	Podmienky odporúčaného skladovania drevených produktov, ako aj bližšie pokyny k staroslivosti o drevené produkty nájdete v inštrukciách, ktoré ste od nás obdŕžali e-mailom.  
                </p>
                </span>
                <span class="ENG_ hidden">
                <p style="padding:0px 0px 0px 20px;">
                	A detailed description of the recommended storage of wooden products can be found in the Purchasing Regulations at https://mentorsklep.pl/pl/i/Regulamin-zakupow/2 and in the Inspection and Maintenance Manual (provided with the Warranty Card)  
                </p>
                </span>
                </div>
                <div class="wood_select_holder">
                    <p>Wydruk z informacją o przechowywaniu produktów drewnianych:
                    <input type="button" value="TAK" onclick="wood_print('yes')" />
                    <input type="button" value="NIE" onclick="wood_print('no')" /></p>
                </div>
                <span class="PL_ is-visible">
            	<p class="bold" style="padding:0px 0px 0px 20px;">
                	Towar przyjmuje się kompletny, w dobrym stanie, nowy, zgodny z zamówieniem i bez zastrzeżeń.
                </p>
                </span>
                <span class="SLO_ hidden">
                <p class="bold" style="padding:0px 0px 0px 20px;">
                	Svojím podpisom potvrdzujete, že tovar prijímate nový, kompletný, v nepoškodenom stave, v súlade s objednávkou a bez pripomienok.  
                </p>
                </span>
                <span class="ENG_ hidden">
                <p class="bold" style="padding:0px 0px 0px 20px;">
                	Merchandise are accepted complete, in good condition, new, in accordance with the order and without reservations.  
                </p>
                </span>
            </div>
        </div>
        <br/><br/>
        <div class="container_prints">
        <div class="row_prints">
                <div class="cell_prints" style="width:50%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                    <p class="bold" style="padding:0px 0px 0px 20px;"><span class="PL_ is-visible">Przekazujący:</span><span class="SLO_ hidden">Odovzdávajúci:</span><span class="ENG_ hidden">Transferor:</span></p>
                    <p style="text-align:center;">
                    <img src="<?php echo get_template_directory_uri();?>/img/signature.png" id="stamp_img" />
                    <div class="stamp_select_holder">
                    	<p>Wydruk z pieczątką i podpisem:</p>
                        <input type="button" value="TAK" onclick="stamp_print('yes')" />
                        <input type="button" value="NIE" onclick="stamp_print('no')" />
                    </div>
                    </p>
                </div>
                <div class="cell_prints" style="width:50%; text-align:left; vertical-align:top; border:0px solid #FFF;">
                    <p class="bold" style="padding:0px 0px 0px 20px;"><span class="PL_ is-visible">Osoba upoważniona z ramienia Zamawiającego do odbioru przedmiotu Umowy:</span><span class="SLO_ hidden">Preberajúci:</span><span class="ENG_ hidden">Recipient:</span></p>
                    <p>&nbsp;</p>
					<p style="padding:0px 0px 0px 20px;">
                    	<span class="PL_ is-visible">Data: <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="SLO_ hidden">Dátum: <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="ENG_ hidden">Date: <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                    </p>
                    <p style="padding:0px 0px 0px 20px;">
                    	<span class="PL_ is-visible"><b>Imię i nazwisko czytelnie:</b> <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="SLO_ hidden"><b>Celé meno, čitateľne:</b>  <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="ENG_ hidden"><b>Full name, legibly:</b> <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                    </p>
                    <p style="padding:0px 0px 0px 20px;">
                    	<span class="PL_ is-visible"><b>Stanowisko służbowe:</b> <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="SLO_ hidden"><b>Pozícia:</b> <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="ENG_ hidden"><b>Job title:</b> <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                    </p>
                    <p style="padding:0px 0px 0px 20px;">
                        <span class="PL_ is-visible">Podpis: <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="SLO_ hidden">Podpis: <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                        <span class="ENG_ hidden">Signature: <em style="float:right; margin:0px 20px 0px 0px;">..............................................................</em></span>
                    </p>
                </div>
            </div>
        </div>
        <br/><br/>
        <div class="container_prints" style="text-align:right;">
            <input type="button" value="POL" onclick="selected_PL()" /> <input type="button" value="SLO" onclick="selected_SLO()" /> <input type="button" value="ENG" onclick="selected_ENG()" />
        </div>
        </div>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?>?order_id=<?php echo $order_id;?>">Wstecz</a></div>
    <div class="print_btn"><a href="javascript:void(0)" onclick="submit_print_poz_form();">Drukuj</a></div>
    <?php
	}
}


function asemblly_addres_protocol(){
	$order_id = $_GET['order_id'];
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	?>
        <div>
        <div class="pickup_header">
        <div class="pickup_logo">
       		<img src="<?php echo get_template_directory_uri();?>/img/pickup_logo.png" />
        </div>
        </div>
        <div class="order_no">Dane Montażowe</div>
        <div class="order_protocol_content">
        Wyjazd do (dane klienta): <br/>
        Adres: <b>PRODUKCJA I EKSPLOATACJA KRUSZYWA FORMELLA S.C 84-223 Linia Niepoczołowice 3A</b><br/>
        Kontakt: <b>Mariusz Formella tel. 501028979</b><br/><br/>
        Towaru do zamontowania:<br/><br/>
        <div class="horizontal_spacer_small"></div>1. Czas zaklęty w drzewach - szt. 1<br/>
        <div class="horizontal_spacer_small"></div>2. Koło wiedzy (3 słupy) - szt. 2<br/>
        <div class="horizontal_spacer_small"></div>3. Labirynt Natury - Multilabirynt - szt. 2<br/>
        <div class="horizontal_spacer_small"></div>4. Światowid - Multilabirynt - szt. 4<br/>
        <div class="vertical_spacer_big">&nbsp;</div>
        </div>
      </div>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?>?order_id=<?php echo $order_id;?>">Wstecz</a></div>
    <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_delivery_protocol.php?oid=<?php echo $order_id;?>" target="_blank">Drukuj</a></div>
    <?php
}

function delivery_addres_protocol(){
	$order_id = $_GET['oid'];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}else{	
		$get_order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id' LIMIT 0, 1");
		foreach ( $get_order_results as $get_order_results ){
			$rid = $get_order_results->rid;
			$o_no = $get_order_results->o_no;
			$o_type = $get_order_results->o_type;
			$p_type = $get_order_results->p_type;
		}
		
		$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$p_type' ORDER BY pt_name ASC");
		foreach ( $p_types_result as $p_types_result ){
			$pt_name = $p_types_result->pt_name;
		}
		
		$get_rec_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
		foreach ($get_rec_results as $get_rec_results){
			$r_name = $get_rec_results->r_name;
			$r_address = $get_rec_results->r_address;
			$r_per = $get_rec_results->r_per;
			$r_tel = $get_rec_results->r_tel;
		}
		
		$of_date = date("d.m.Y");
	?>
    <br/>
    <div class="order_form_header_holder">
		<div class="order_form_logo_holder">
        	<?php 
			// change header date basde on order type
			if($o_type=="1" || $o_type=="2" || $o_type=="3" || $o_type=="4" || $o_type=="7"){ 
			?>
		   	<img src="<?php echo get_template_directory_uri();?>/img/logo_order_form.png" alt="Mentor - przyrodnicze ścieżki edukacyjne" />
            <p class="bold">Mentor sp. j. Agencja Reklamy i Dydaktyki<br/>Elżbieta i Paweł Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-18-82-542 / Telefon: 94 366 59 75<br/>e-mail: biuro@mentor-polska.pl</p>
            <?php
            }
			// header for wydawnictwo
			if($o_type=="5"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_w.png" alt="Mentor Wydawnictwo Elżbieta Majchrzak" />
            <p class="bold">Mentor Wydawnictwo Elżbieta Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-12-06-048 / Telefon: 94 366 59 60<br/>e-mail: wydawnictwo@mentor-polska.pl</p>
            <?php
			}
			
			// header for premium
			if($o_type=="6"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_p.png" alt="PREMIUM sp. z o.o." />
            <p class="bold">PREMIUM sp. z o.o.<br/>Grupa MENTOR sp.j.</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-20-89-343 / Telefon: 94 366 59 60<br/>e-mail: biuro@mentorpremium.com</p>
            <?php
			}
			?>
        </div>
        <div class="order_form_client_data_holder">
            <div class="order_form_date">Przyrowo <?php echo $of_date;?></div>
        </div>
        <div class="order_form_order_no_holder">
        	Dane Wyjazdu<br/><?php echo $o_no;?>
        </div>
        <div>
        <div class="order_protocol_content">
        Wyjazd do : <b><?php echo $r_name;?></b><br/>
        Adres: <b><?php echo $r_address;?></b><br/>
        Kontakt: <b><?php echo $r_per;?></b> tel.: <b><?php echo $r_tel?></b><br/><br/>
        <?php echo $pt_name;?> elementów:<br/><br/>
        <div class="container_prints">
            <div class="row_prints">
                <div class="cell_prints" style="width:25px; text-align:left;">
                <strong>Lp.</strong>
                </div>
                <div class="cell_prints" style="width:300px; text-align:left;">
               	<strong>Produkt</strong>
                </div>
                <div class="cell_prints" style="width:350px; text-align:left;">
                <strong>Opcje</strong>
                </div>
                <div class="cell_prints" style="width:20px; text-align:center;">
                <strong>Ilość</strong>
                </div>
                <div class="cell_prints" style="width:50px; text-align:center;">
                <strong>Spr.</strong>
                </div>
            </div>
        <?php
		$lp_count = 1;
		$total_quant=0;
		$get_products_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
		foreach ( $get_products_results as $get_products_results ){
			$pid = $get_products_results->pid;
			$temp = $get_products_results->temp;
			$quant = $get_products_results->quant;
			$note = $get_products_results->note;
			$get_pro_det_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
			foreach ( $get_pro_det_results as $get_pro_det_results ){
				$p_name = $get_pro_det_results->p_name;
				$p_name = str_replace("OLD_", "", $p_name);
				$p_code = $get_pro_det_results->p_code;
				$p_code = str_replace("OLD_", "", $p_code);
			}
			
			$options = get_product_opts_ret($order_id, $pid, $temp);
			if($options!=""){
				$options = $options;
			}else{
				$options=$note;
			}
		if($p_code!="M-MWG" && $p_code!="M-OPG" && $p_code!="M-ODB" && $p_code!="M-WYSP" && $p_code!="M-WYS" && $p_code!="M-DOS" && $p_code!="M-DBP" && $p_code!="M-MON"){	
		$total_quant+=$quant;	
		?>
            <div class="row_prints">
                <div class="cell_prints" style="width:25px; text-align:left; vertical-align:top;">
                <?php echo $lp_count;?>.
                </div>
                <div class="cell_prints" style="width:300px; text-align:left; vertical-align:top;">
               	<em style=" font-size:8px; color:#999; float:right;">(<?php echo $p_code;?>)</em><?php echo $p_name;?>
                </div>
                <div class="cell_prints" style="width:350px; text-align:left; vertical-align:top; font-size:10px; line-height:10px;">
				<?php echo $options;?>
                </div>
                <div class="cell_prints" style="width:20px; text-align:center; vertical-align:middle;">
                <?php echo $quant;?>
                </div>
                <div class="cell_prints" style="width:50px; text-align:center; vertical-align:middle;">
                ...
                </div>
            </div>

        <?php
			$lp_count++;
		}
		}
        ?>
        	<div class="row_prints">
                <div class="cell_prints" style="width:25px; text-align:left; vertical-align:top;">
                &nbsp;
                </div>
                <div class="cell_prints" style="width:300px; text-align:left; vertical-align:top;">
               	&nbsp;
                </div>
                <div class="cell_prints" style="width:350px; text-align:right; vertical-align:top; font-size:12px; line-height:12px;">
				Razem:
                </div>
                <div class="cell_prints" style="width:20px; text-align:center; vertical-align:middle;">
                <b><?php echo $total_quant;?></b>
                </div>
                <div class="cell_prints" style="width:50px; text-align:center; vertical-align:middle;">
                ...
                </div>
            </div>
        </div>
        <div class="confirm_data">
        	<p>Potwierdzam przyjęcie wszystkich elementów wchodzączych w skład zamówienia.</p>
           	<p>Podpis: ..........................................</p>
            <p>Nr. rej.:..........................................</p>
            <p>Data: ..........................................</p>
        </div>
        <div class="vertical_spacer_big">&nbsp;</div>
        </div>

    <div class="back_btn"><a href="<?php echo $linkToParent; ?>?order_id=<?php echo $order_id;?>">Wstecz</a></div>
    <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_delivery_data.php?oid=<?php echo $order_id;?>" target="_blank">Drukuj</a></div>
    <?php
	}
}

function production_sheet(){
	$order_id = $_GET['order_id'];
	global $post;
	global $wpdb;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	?>
    <!-- RNP START -->
    <div id="RNP_full">
    <?php	
	$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $oid_results as $oid_results ){
		$o_no = $oid_results->o_no;
		$cid_back = $oid_results->cid;
		$rid_back = $oid_results->rid;
		$ot_back = $oid_results->o_type;
		$pt_back = $oid_results->p_type;
		$in_date = $oid_results->in_date;
		@$in_date = date('d.m.Y',$in_date);	
		$od_back = $oid_results->out_date;
		$o_lead = $oid_results->o_lead;
		$o_notes = $oid_results->o_notes;
		@$od_back = date('d.m.Y',$od_back);	
		$o_no = $oid_results->o_no;
	}
	
	$datestyle = date_style($oid_results->out_date);

	$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$pt_back' ORDER BY pt_name ASC");
	foreach ( $p_types_result as $p_types_result ){
		$pt_name = $p_types_result->pt_name;
	}
		
	$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
	foreach ( $result_c_step_back as $result_c_step_back ){
		$c_name_back = $result_c_step_back->c_name;
		$c_address_back = base64_encode($result_c_step_back->c_address);
		$c_nip_back = $result_c_step_back->c_nip;
		$c_per_back = $result_c_step_back->c_per;
		$c_tel_back = $result_c_step_back->c_tel;
		$c_email_back = $result_c_step_back->c_email;
	}
	
	$user_info = get_userdata($o_lead);
	$display_name = $user_info->display_name;
	
	$prod_worker = "&nbsp;";
	$page_count = 1;
	$page_total = 0;
	
	$total_products_count = 0;
	
	$product_count_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
	foreach ( $product_count_results as $product_count_results ){
		$product_count_pid = $product_count_results->pid;
		
		$product_count_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$product_count_pid' LIMIT 0, 1");
		foreach ( $product_count_data_results as $product_count_data_results ){
			$product_count_p_code = $product_count_data_results->p_code;
		}
		
		if($product_count_p_code!="M-MWG" && $product_count_p_code!="M-OPG" && $product_count_p_code!="M-ODB" && $product_count_p_code!="M-WYSP" && $product_count_p_code!="M-WYS" && $product_count_p_code!="M-DOS" && $product_count_p_code!="M-DBP" && $product_count_p_code!="M-MON"){
			$total_products_count++;
		}
	}
	
	$all_pages_count = 0;
	$all_pages_count += ($total_products_count*2);
	$all_pages_count += ceil($total_products_count/13);
	$list_pages_rounde = ceil($total_products_count/13);
	if($list_pages_rounde % 2 == 0){
	}else{
		$all_pages_count += 1;
	}
	//add final pages - notes
	$all_pages_count += 1;
	?>
    <!-- NEW RNP HERE -->
	<input type="hidden" id="current_page" name="current_page" value="1" />
    <div class="page_jumpers">
        <div class="jump_to_prev_page"><i class="fa fa-arrow-circle-up" aria-hidden="true" onclick="jump_to_page('up')"></i></div>
        <div class="jump_to_spacer">&nbsp;</div>
        <div class="jump_to_next_page"><i class="fa fa-arrow-circle-down" aria-hidden="true" onclick="jump_to_page('down')"></i></div>
    </div>
    <!-- SUMMARY LIST AT FRONT -->
    <div class="rnp_page_container" id="page_1">
    	<div class="rnp_order_header">
        	<div class="rnp_oid_and_cname">
            	<span class="rnp_oid"><?php echo $o_no;?></span>
                <span class="rnp_cname"><?php echo $c_name_back;?></span>
            </div>
            <div class="rnp_outdate_and_ptype">
            	<span class="rnp_outdate <?php echo $datestyle;?>"><?php echo $od_back;?></span>
                <span class="rnp_ptype"><em><?php echo $pt_name;?> do dnia</em></span>
            </div>
        </div>
        <div class="rnp_order_header_line_2">
			<div class="rnp_indate_and_desc">
            	<span class="rnp_indate"><?php echo $in_date;?></span>
                <span class="rnp_indate_desc"><em>data przygotowania dokument</em></span>
            </div>
            <div class="rnp_copy_for">
            	<span class="rnp_copy_name">&nbsp;</span>
                <span class="rnp_copy_desc"><em>kopia dla</em></span>
            </div>
            <div class="rnp_olead_and_desc">
            	<span class="rnp_olead"><?php echo $display_name;?></span>
                <span class="rnp_olead_desc"><em>opiekun zlecenia</em></span>
            </div>
        </div>
        <div class="rnp_summary_list_table_holder">
        	<div class="rnp_row_prints_first">
                <div class="rnp_cell_first_prints" style="width:20px; text-align:center;">
                    <strong>Lp.</strong>
                </div>
                <div class="rnp_cell_prints" style="width:505px;">
                    <strong>Nazwa produktu</strong>
                </div>
                <div class="rnp_cell_prints" style="width:50px; text-align:center;">
                    <strong>Ilość</strong>
                </div>
                <div class="rnp_cell_prints" style="width:80px; text-align:center;">
                    <strong>Status</strong>
                </div>
            </div>
            <?php
			$lp = 0; 
			$quant_count = 0;
			$list_item_stauts = "..................................";
			$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
			foreach ( $order_results as $order_results ){
				$pid = $order_results->pid;
				$quant = $order_results->quant;
				$note = $order_results->note;
				$temp = $order_results->temp;
				
				
				$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
				foreach ( $product_data_results as $product_data_results ){
					$p_name = $product_data_results->p_name;
					$p_code = $product_data_results->p_code;
					$p_img = $product_data_results->p_img;
					$p_img_type = $product_data_results->p_img_type;
					$full_path = wp_get_upload_dir();
					$full_path = $full_path['baseurl'];
					$full_path = $full_path."/products/";
					$disp_img = $full_path."".$p_img;
					//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
				}
			
				if($p_code!="M-MWG" && $p_code!="M-OPG" && $p_code!="M-ODB" && $p_code!="M-WYSP" && $p_code!="M-WYS" && $p_code!="M-DOS" && $p_code!="M-DBP" && $p_code!="M-MON"){
				$lp++;	
				$quant_count=$quant_count + $quant;
				
				$jump_link_list_pages_rounde = ceil($total_products_count/13);
				if($jump_link_list_pages_rounde % 2 == 0){
				}else{
				$jump_link_list_pages_rounde += 1;
				}
				
				$jump_link = ($lp*2)+$jump_link_list_pages_rounde - 1;
				$jump_link = "#page_".$jump_link;
				
				?>
				<div class="rnp_row_prints">
					<div class="rnp_cell_first_prints" style="width:20px; height:60px;">
						<a href="<?php echo $jump_link;?>" title="przejdź do strony"><?php echo $lp;?>.</a>
					</div>
					<div class="rnp_cell_prints" style="width:505px; height:60px;">
                    	<?php
						if($note!=""){
							?>
                            <div class="has_more_notes">
                            	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                            </div>
							<?php
						}
						?>
                        <a href="<?php echo $jump_link;?>" title="przejdź do strony">
						<strong><?php echo $p_name;?> <em style="color:#999;">(<?php echo $p_code;?>)</em></strong><br/>
						<span style="font-size:11px;"><?php get_product_opts_production($order_id, $pid, $temp);?></span>
                        </a>
					</div>
					<div class="rnp_cell_prints" style="width:50px; height:60px; text-align:center; vertical-align:middle;">
						<strong><?php echo $quant;?></strong>
					</div>
					<div class="rnp_cell_prints" style="width:80px; height:60px; color:#999;">
						<?php echo $list_item_stauts;?><br />
						<?php echo $list_item_stauts;?><br />
						<?php echo $list_item_stauts;?>
					</div>
				</div>
				<?php 
				}
				
				if($lp % 13 == 0 && $lp!=$total_products_count){
				$page_count++;
				?>
				</div>
                <div class="rnp_summary_list_table_holder">
                    <div class="rnp_row_prints_last">
                        <div class="rnp_cell_first_prints_summary" style="width:659px;"></div>
                    </div>
                </div>
                	<div class="rnp_footer_oid_and_page_no"><?php echo $o_no;?><br/><?php echo ($page_count-1);?> / <?php echo $all_pages_count;?></div>
				</div>
				<div class="rnp_page_container" id="page_<?php echo $page_count;?>">
                <div class="rnp_order_header">
                    <div class="rnp_oid_and_cname">
                        <span class="rnp_oid"><?php echo $o_no;?></span>
                        <span class="rnp_cname"><?php echo $c_name_back;?></span>
                    </div>
                    <div class="rnp_outdate_and_ptype">
                        <span class="rnp_outdate <?php echo $datestyle;?>"><?php echo $od_back;?></span>
                        <span class="rnp_ptype"><em><?php echo $pt_name;?> do dnia</em></span>
                    </div>
                </div>
                <div class="rnp_order_header_line_2">
                    <div class="rnp_indate_and_desc">
                        <span class="rnp_indate"><?php echo $in_date;?></span>
                        <span class="rnp_indate_desc"><em>data przygotowania dokument</em></span>
                    </div>
                    <div class="rnp_copy_for">
                        <span class="rnp_copy_name">&nbsp;</span>
                        <span class="rnp_copy_desc"><em>kopia dla</em></span>
                    </div>
                    <div class="rnp_olead_and_desc">
                        <span class="rnp_olead"><?php echo $display_name;?></span>
                        <span class="rnp_olead_desc"><em>opiekun zlecenia</em></span>
                    </div>
                </div>
				<div class="rnp_summary_list_table_holder">
					<div class="rnp_row_prints_first">
						<div class="rnp_cell_first_prints" style="width:20px; text-align:center;">
							<strong>Lp.</strong>
						</div>
						<div class="rnp_cell_prints" style="width:505px;">
							<strong>Nazwa produktu</strong>
						</div>
						<div class="rnp_cell_prints" style="width:50px; text-align:center;">
							<strong>Ilość</strong>
						</div>
						<div class="rnp_cell_prints" style="width:80px; text-align:center;">
							<strong>Status</strong>
						</div>
					</div>
				<?php
				}
				
				if($lp==$total_products_count){
				$page_count++;	
				?>
				</div>
                <div class="rnp_summary_list_table_holder">
                    <div class="rnp_row_prints_last">
                        <div class="rnp_cell_first_prints_summary" style="width:529px; text-align:right;">
                            <strong>RAZEM :</strong>
                        </div>
                        <div class="rnp_cell_prints_summary" style="width:50px; text-align:center;">
                            <strong><?php echo $quant_count;?></strong>
                        </div>
                        <div class="rnp_cell_prints_summary" style="width:80px;">
                            <?php echo $list_item_stauts;?>
                        </div>
                    </div>
                </div>
                <?php
                if($o_notes!=""){
					$how_many_ps = substr_count($o_notes,'</p>');
					$how_many_brs = substr_count($o_notes,'<br />');
					$how_many_chars = strlen($o_notes);
					$max_lines=6;
					$max_chars=600;
                    ?>
                    <div class="rnp_general_notes_holder" style="
                    <?php if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){}else{ echo "overflow:hidden;"; } ?>">
                    	<div class="rnp_has_more_general_notes">
                    		<i class="fa fa-info-circle" aria-hidden="true"></i>
                        </div>
                        <p class="blue"><b>Uwagi ogólne:</b></p>
                            <div class="rnp_general_notes_disp">
                            <?php 
								
								if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){
									echo $o_notes;
								}else{
									echo '<p class="red" style="font-size:9px;"><strong>!!! UWAGA: zlecenie posiada dodakowe uwagi które tu się nie zmieściły - sprawdź w MM !!!</strong></p>';
									echo $o_notes;
								}
							?>
                            </div>
					</div>
                    <?php
					}
					?>
                	<div class="rnp_footer_oid_and_page_no"><?php echo $o_no;?><br/><?php echo ($page_count-1);?> / <?php echo $all_pages_count;?></div>
				</div>
				<?php
				}
			}
			?>
    </div>
    <?php
	$page_check = $page_count-1;
	if($page_check % 2 == 0){
	}else{
		?>
        <div class="rnp_page_container" id="page_<?php echo $page_count;?>">
            <div class="rnp_order_header">
                <div class="rnp_oid_and_cname">
                    <span class="rnp_oid"><?php echo $o_no;?></span>
                    <span class="rnp_cname"><?php echo $c_name_back;?></span>
                </div>
                <div class="rnp_outdate_and_ptype">
                    <span class="rnp_outdate <?php echo $datestyle;?>"><?php echo $od_back;?></span>
                    <span class="rnp_ptype"><em><?php echo $pt_name;?> do dnia</em></span>
                </div>
            </div>
            <div class="rnp_page_filler_holder">
            	<span><?php echo $o_no;?></span>
            </div>
            <div class="rnp_footer_oid_and_page_no"><?php echo $o_no;?><br/><?php echo $page_count;?> / <?php echo $all_pages_count;?></div>
        </div>
        <?php
		$page_count++;
	}
	?>
    <!-- SUMMARY LIST AT FRONT END-->
    <!-- INDIVIDUAL PRODUCT PAGES -->
    <?php
		$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
		foreach ( $order_results as $order_results ){
			$pid = $order_results->pid;
			$quant = $order_results->quant;
			$note = $order_results->note;
			$temp = $order_results->temp;
			
			
			$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
			foreach ( $product_data_results as $product_data_results ){
				$p_name = $product_data_results->p_name;
				$p_code = $product_data_results->p_code;
				$p_img = $product_data_results->p_img;
				$p_card = $product_data_results->p_card;
				$full_path_org = wp_get_upload_dir();
				
				$full_path = $full_path_org['baseurl'];
				$full_path_x = $full_path_org['basedir'];
				
				$full_path = $full_path."/products/";
				$full_path_x = $full_path_x."/products/";
				
				$disp_img = $full_path."".$p_img;
				$disp_img_x = $full_path_x."".$p_img;
				//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			}
		
			if($p_code!="M-MWG" && $p_code!="M-OPG" && $p_code!="M-ODB" && $p_code!="M-WYSP" && $p_code!="M-WYS" && $p_code!="M-DOS" && $p_code!="M-DBP" && $p_code!="M-MON"){
				?>
                <div class="rnp_page_container" id="page_<?php echo $page_count;?>">
                	<div class="rnp_order_header">
                        <div class="rnp_oid_and_cname">
                            <span class="rnp_oid"><?php echo $o_no;?></span>
                            <span class="rnp_cname"><?php echo $c_name_back;?></span>
                        </div>
                        <div class="rnp_outdate_and_ptype">
                            <span class="rnp_outdate <?php echo $datestyle;?>"><?php echo $od_back;?></span>
                            <span class="rnp_ptype"><em><?php echo $pt_name;?> do dnia</em></span>
                        </div>
                    </div>
                    <div class="rnp_order_header_line_2">
                        <div class="rnp_indate_and_desc">
                            <span class="rnp_indate"><?php echo $in_date;?></span>
                            <span class="rnp_indate_desc"><em>data przygotowania dokument</em></span>
                        </div>
                        <div class="rnp_copy_for">
                            <span class="rnp_copy_name">&nbsp;</span>
                            <span class="rnp_copy_desc"><em>kopia dla</em></span>
                        </div>
                        <div class="rnp_olead_and_desc">
                            <span class="rnp_olead"><?php echo $display_name;?></span>
                            <span class="rnp_olead_desc"><em>opiekun zlecenia</em></span>
                        </div>
                    </div>
                    <div class="rnp_product_name_header">
                    	<div class="rnp_product_name_and_code">
                        	<span class="rnp_product_code">(<?php echo $p_code;?>)</span>
                    		<span class="rnp_product_name"><?php echo $p_name;?></span>
                    	</div>
                        <div class="rnp_quant_and_desc">
	                        <span class="rnp_quant_desc"><em>szt. / kpl.</em></span>
                        	<span class="rnp_quant"><?php echo $quant;?></span>
                        </div>
                    </div>
                    <?php
					$imgage_spec = getimagesize($disp_img_x);
					$image_X=$imgage_spec[0];
					$image_Y=$imgage_spec[1]+30;
					//echo $image_X." - ".$image_Y."<br/>".$disp_img_x;
					if(get_product_options_without_subjects($order_id, $pid, $temp)!==""){
						if($image_X<$image_Y){
							$image_proportion = "auto 85%";
							$image_position = "center left";
						}else{
							$image_proportion = "85% auto";
							$image_position = "center left";
						}
					}else{
						if($image_X<$image_Y){
							$image_proportion = "auto 100%";
							$image_position = "center center";
						}else{
							$image_proportion = "100% auto";
							$image_position = "center center";
						}
					}
					?>
                    <div class="rnp_img_and_options_holder" style="background:url(<?php echo $disp_img;?>;) no-repeat <?php echo $image_position;?>; background-size: <?php echo $image_proportion;?>, contain;">
                        <div class="rnp_options_and_desc_holder">
                        <?php echo get_product_options_without_subjects($order_id, $pid, $temp);?>
                        </div>
                    	<?php if(get_product_option_subjects_only($order_id, $pid, $temp)!==""){?>
                        <div class="rnp_product_subject">
                        	<?php echo get_product_option_subjects_only($order_id, $pid, $temp);?>
                        </div>
                        <?php } ?>                    
                    </div>
					<?php
                    if($note!=""){
						$how_many_ps = substr_count($note,'</p>');
						$how_many_brs = substr_count($note,'<br />');
						$how_many_chars = strlen($note);
						$max_lines=6;
						$max_chars=600;
                    ?>
                    <div class="rnp_notes_holder" style="
                    <?php if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){}else{ echo "overflow:hidden;"; } ?>">
                            <div class="rnp_has_more_notes">
                            	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                            </div>
                            <p class="red"><b>Uwagi dla produktu:</b></p>
                            <div class="rnp_notes_disp">
                            <?php 
								
								if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){
									echo $note;
								}else{
									echo '<p class="red" style="font-size:9px;"><strong>!!! UWAGA: produkt posiada dodakowe uwagi które tu się nie zmieściły - sprawdź w MM !!!</strong></p>';
									echo $note;
								}
							?>
                            </div>
                    </div>
					<?php
                    }
					
					if($o_notes!=""){
						$how_many_ps = substr_count($o_notes,'</p>');
						$how_many_brs = substr_count($o_notes,'<br />');
						$how_many_chars = strlen($o_notes);
						$max_lines=6;
						$max_chars=600;
                    ?>
                    <div class="rnp_general_notes_holder" style="
                    <?php if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){}else{ echo "overflow:hidden;"; } ?>">
                    	<div class="rnp_has_more_general_notes">
                    		<i class="fa fa-info-circle" aria-hidden="true"></i>
                        </div>
                        <p class="blue"><b>Uwagi ogólne:</b></p>
                            <div class="rnp_general_notes_disp">
                            <?php 
								
								if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){
									echo $o_notes;
								}else{
									echo '<p class="red" style="font-size:9px;"><strong>!!! UWAGA: zlecenie posiada dodakowe uwagi które tu się nie zmieściły - sprawdź w MM !!!</strong></p>';
									echo $o_notes;
								}
							?>
                            </div>
					</div>
                    <?php
					}
					?>
                <div class="rnp_footer_oid_and_page_no"><?php echo $o_no;?><br/><?php echo $page_count;?> / <?php echo $all_pages_count;?></div>
                </div>
                <?php
				$page_count++;
				?>
                <div class="rnp_page_container" id="page_<?php echo $page_count;?>">
                	<div class="rnp_order_header">
                        <div class="rnp_oid_and_cname">
                            <span class="rnp_oid"><?php echo $o_no;?></span>
                            <span class="rnp_cname"><?php echo $c_name_back;?></span>
                        </div>
                        <div class="rnp_outdate_and_ptype">
                            <span class="rnp_outdate <?php echo $datestyle;?>"><?php echo $od_back;?></span>
                            <span class="rnp_ptype"><em><?php echo $pt_name;?> do dnia</em></span>
                        </div>
                    </div>
                    <div class="rnp_order_header_line_2">
                        <div class="rnp_indate_and_desc">
                            <span class="rnp_indate"><?php echo $in_date;?></span>
                            <span class="rnp_indate_desc"><em>data przygotowania dokument</em></span>
                        </div>
                        <div class="rnp_copy_for">
                            <span class="rnp_copy_name">&nbsp;</span>
                            <span class="rnp_copy_desc"><em>kopia dla</em></span>
                        </div>
                        <div class="rnp_olead_and_desc">
                            <span class="rnp_olead"><?php echo $display_name;?></span>
                            <span class="rnp_olead_desc"><em>opiekun zlecenia</em></span>
                        </div>
                    </div>
                	<div class="rnp_product_name_header">
                    	<div class="rnp_product_name_and_code">
                        	<span class="rnp_product_code">(<?php echo $p_code;?>)</span>
                    		<span class="rnp_product_name"><?php echo $p_name;?></span>
                    	</div>
                        <div class="rnp_quant_and_desc">
	                        <span class="rnp_quant_desc"><em>szt. / kpl.</em></span>
                        	<span class="rnp_quant"><?php echo $quant;?></span>
                        </div>
                    </div>
                    <div class="rnp_img_and_options_holder">
                    	<?php if(get_product_option_subjects_only($order_id, $pid, $temp)!==""){?>
                        <div class="rnp_product_subject_long">
                        	<?php echo get_product_option_subjects_only($order_id, $pid, $temp);?>
                        </div>
                        <?php } ?>                    
                        <div class="rnp_vis_print">Wizualizacja poglądowa nośników zadrukowanych</div>
                    	<div class="rnp_img_holder_vis">
                        	<?php if(get_product_option_subjects_only($order_id, $pid, $temp)!==""){?>
                            <?php
							$vis_path = wp_get_upload_dir();
							$vis_path = $vis_path['baseurl'];
							$vis_path = $vis_path."/products";
							$vis_img = get_product_option_subjects_only_vis($order_id, $pid, $temp);
							$vis_img = preg_replace('/[^A-Za-z0-9 . -ąśżźćłóńę]/',' ',$vis_img);
							$vis_img = str_replace('?','',$vis_img);
							$vis_p_code = trim($p_code);
							$vis_disp_img = $vis_path."/".$vis_p_code."/".$vis_img.".jpg";
							$vis_disp_imp_pcard = $vis_path."/".$p_card;
							//echo $vis_disp_img."<br/>";
							//echo $vis_disp_imp_pcard."<br/>";
								if($p_card==""){
								// image dynamic from p_code and options name
								$count_array  = count(get_product_option_subjects_only_vis_v2($order_id, $pid, $temp));
								$img_array = get_product_option_subjects_only_vis_v2($order_id, $pid, $temp);
								//more than one img
								if($count_array>1){
									foreach($img_array as $value){
										$value = preg_replace('/[^A-Za-z0-9 . -ąśżźćłóńę]/',' ',$value);
										$value = str_replace('?','',$value);
										$img_link_array = $vis_path."/".$vis_p_code."/".$value.".jpg";
										?>
										<img src="<?php echo $img_link_array;?>" alt="<?php echo $value;?>" onerror="this.src='<?php echo $vis_path;?>/default.jpg';" <?php if($img_array>1){ ?> style="max-width:45% !important;" <?php } ?>/>
										<?php
									}
									$img_array="";
								}else{
								?>
								<img src="<?php echo $vis_disp_img;?>" alt="<?php echo get_product_option_subjects_only_vis($order_id, $pid, $temp);?>" onerror="this.src='<?php echo $vis_path;?>/default.jpg';"/>
								<?php 
								}
								}else{
								//image that has been uploaded and has an options name
								?>
                                <img src="<?php echo $vis_disp_imp_pcard;?>" alt="<?php echo get_product_option_subjects_only_vis($order_id, $pid, $temp);?>" onerror="this.src='<?php echo $vis_path;?>/default.jpg';"/>
                                <?php
								}
							}else{
								// image that has been uploaded and does not have option name
								$vis_path = wp_get_upload_dir();
								$vis_path = $vis_path['baseurl'];
								$vis_path = $vis_path."/products";
								$vis_disp_imp_pcard = $vis_path."/".$p_card;
								?>
                                <img src="<?php echo $vis_disp_imp_pcard;?>" alt="<?php echo $p_name;?>" onerror="this.src='<?php echo $vis_path;?>/default.jpg';"/>
                                <?php
							}
							?>
                        </div>
                    </div>
					<?php
                    if($note!=""){
						$how_many_ps = substr_count($note,'</p>');
						$how_many_brs = substr_count($note,'<br />');
						$how_many_chars = strlen($note);
						$max_lines=6;
						$max_chars=600;
                    ?>
                    <div class="rnp_notes_holder" style="
                    <?php if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){}else{ echo "overflow:hidden;"; } ?>">
                            <div class="rnp_has_more_notes">
                            	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                            </div>
                            <p class="red"><b>Uwagi dla produktu:</b></p>
                            <div class="rnp_notes_disp">
                            <?php 
								
								if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){
									echo $note;
								}else{
									echo '<p class="red" style="font-size:9px;"><strong>!!! UWAGA: produkt posiada dodakowe uwagi które tu się nie zmieściły - sprawdź w MM !!!</strong></p>';
									echo $note;
								}
							?>
                            </div>
                    </div>
					<?php
                    }
					
					if($o_notes!=""){
						$how_many_ps = substr_count($o_notes,'</p>');
						$how_many_brs = substr_count($o_notes,'<br />');
						$how_many_chars = strlen($o_notes);
						$max_lines=6;
						$max_chars=600;
                    ?>
                    <div class="rnp_general_notes_holder" style="
                    <?php if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){}else{ echo "overflow:hidden;"; } ?>">
                    	<div class="rnp_has_more_general_notes">
                    		<i class="fa fa-info-circle" aria-hidden="true"></i>
                        </div>
                        <p class="blue"><b>Uwagi ogólne:</b></p>
                            <div class="rnp_general_notes_disp">
                            <?php 
								
								if($how_many_ps<$max_lines && $how_many_brs<$max_lines && $how_many_chars<$max_chars){
									echo $o_notes;
								}else{
									echo '<p class="red" style="font-size:9px;"><strong>!!! UWAGA: zlecenie posiada dodakowe uwagi które tu się nie zmieściły - sprawdź w MM !!!</strong></p>';
									echo $o_notes;
								}
							?>
                            </div>
					</div>
                    <?php
					}
					?>
                <div class="rnp_footer_oid_and_page_no"><?php echo $o_no;?><br/><?php echo $page_count;?> / <?php echo $all_pages_count;?></div>
                </div>
                <?php
				$page_count++;
			}
		}
	?>
        <div class="rnp_page_container" id="page_<?php echo $page_count;?>">
            <div class="rnp_order_header">
                <div class="rnp_oid_and_cname">
                    <span class="rnp_oid"><?php echo $o_no;?></span>
                    <span class="rnp_cname"><?php echo $c_name_back;?></span>
                </div>
                <div class="rnp_outdate_and_ptype">
                    <span class="rnp_outdate <?php echo $datestyle;?>"><?php echo $od_back;?></span>
                    <span class="rnp_ptype"><em><?php echo $pt_name;?> do dnia</em></span>
                </div>
            </div>
            <div class="rnp_page_filler_holder">
            	<span>notatki</span>
            </div>
            <div class="rnp_footer_oid_and_page_no"><?php echo $o_no;?><br/><?php echo $page_count;?> / <?php echo $all_pages_count;?></div>
        </div>
    <!-- INDIVIDUAL PRODUCT PAGES -->
    <!-- NEW RNP END -->   
    <hr/>
    <?php 
	$print_user_ID = get_current_user_id();
	?>
    <form action="<?php echo get_template_directory_uri();?>/print_production_sheet.php" method="post" name="print_form" id="print_form" target="_blank">
    <input type="hidden" name="order_id" value="<?php echo $order_id;?>" id="order_id"/>
    </form>
    <script>
    var print_out_data= document.getElementById("RNP_full").innerHTML;
	document.getElementById("print_data_val").value = print_out_data;
    </script>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?>?order_id=<?php echo $order_id;?>">Wstecz</a></div>
    <div class="print_btn"><a href="#" onclick="document.getElementById('print_form').submit();">Drukuj</a></div>
    <?php
}

function production_sheet_new(){
	$order_id = $_GET['order_id'];
	global $post;
	global $wpdb;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	$per_page = 13;
	if($order_id==""){
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
        <?php
	}
	
	rnp_first_page($order_id, $per_page);
	rnp_products_pages($order_id,$per_page);
	rnp_summary_pages($order_id,$per_page);
	
	?>
    <hr/>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?>?order_id=<?php echo $order_id;?>">Wstecz</a></div>
    <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_production_sheet.php?oid=<?php echo $order_id;?>" target="_blank">Drukuj 1 kopie</a></div>
    <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_production_sheet.php?oid=<?php echo $order_id;?>&type=full" target="_blank">Drukuj kopie dla wszystkich</a></div>
    <?php
}

function rnp_first_page($order_id, $per_page){
	global $post;
	global $wpdb;
	$page_no = 1;
	$total_page_no = get_rnp_page_count($order_id, $per_page);
	$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $oid_results as $oid_results ){
		$o_no = $oid_results->o_no;
		$cid_back = $oid_results->cid;
		$rid_back = $oid_results->rid;
		$ot_back = $oid_results->o_type;
		$pt_back = $oid_results->p_type;
		$in_date = $oid_results->in_date;
		@$in_date = date('d.m.Y',$in_date);	
		$od_back = $oid_results->out_date;
		$o_lead = $oid_results->o_lead;
		$o_notes = $oid_results->o_notes;
		@$od_back = date('d.m.Y',$od_back);	
		$o_no = $oid_results->o_no;
	}
	
	$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$pt_back' ORDER BY pt_name ASC");
	foreach ( $p_types_result as $p_types_result ){
		$pt_name = $p_types_result->pt_name;
	}
		
	$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
	foreach ( $result_c_step_back as $result_c_step_back ){
		$c_name_back = $result_c_step_back->c_name;
		$c_address_back = base64_encode($result_c_step_back->c_address);
		$c_nip_back = $result_c_step_back->c_nip;
		$c_per_back = $result_c_step_back->c_per;
		$c_tel_back = $result_c_step_back->c_tel;
		$c_email_back = $result_c_step_back->c_email;
	
	}
	
	$user_info = get_userdata($o_lead);
	$display_name = $user_info->display_name;
	
	$prod_worker = "&nbsp;";
	
	?>
    <div class="psheet">
    	<div class="psheet_head">
    		<div class="psheet_head_order_title">
            	<p class="order_number"><?php echo $o_no;?><em class="order_lead_name"><?php echo $display_name;?><i>opiekun zlecenia</i></em></p>
                <p class="order_name"><?php echo $c_name_back;?></p>
            </div>
            <div class="psheet_head_due_date">
            	<p class="date"><?php echo $od_back;?></p>
                <p class="implementation"><?php echo $pt_name;?></p>
            </div>
        </div>
        <?php
		$ix = 0;
		$lp = 1;
		$total_count = 0;
		$products_in_order = 0;
		$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
		foreach ( $order_results as $order_results ){
			$pid = $order_results->pid;
			$quant = $order_results->quant;
			$note = $order_results->note;
			$temp = $order_results->temp;
			$total_count +=$quant;
			$products_count_total = 0;
			$products_in_order++;
			$product_count_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
			foreach ( $product_count_results as $product_count_results ){
				$products_count_total++;
			}
			$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
			foreach ( $product_data_results as $product_data_results ){
				$p_name = $product_data_results->p_name;
				$p_code = $product_data_results->p_code;
				$p_img = $product_data_results->p_img;
				$p_desc = $product_data_results->p_desc;
				$p_img_type = $product_data_results->p_img_type;
				$full_path = wp_get_upload_dir();
				$full_path = $full_path['baseurl'];
				$full_path = $full_path."/products/";
				$disp_img = $full_path."".$p_img;
				//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			}
			
		if($ix % $per_page == 0 && $lp!=1){
		$page_no++;
		?>
        </div>
        <div class="psheet">
        <div class="psheet_head">
    		<div class="psheet_head_order_title">
            	<p class="order_number"><?php echo $o_no;?></p>
                <p class="order_name"><?php echo $c_name_back;?></p>
            </div>
            <div class="psheet_head_due_date">
            	<p class="date"><?php echo $od_back;?></p>
                <p class="implementation"><?php echo $pt_name;?></p>
            </div>
        </div>
        <div class="psheet_product_head">
        	<div class="psheet_product_lp">
            	<?php echo $lp.".";?>
            </div>
        	<div class="psheet_product_head_pnc">
            <p><?php echo $p_name;?>&nbsp;<em>(<?php echo $p_code;?>)</em></p>
            <div class="psheet_product_head_rating"><?php rand_rating($pid);?></div>
            </div>
            <div class="psheet_product_head_shop_img">
            	<img src="<?php echo $disp_img;?>" />
            </div>
            <div class="psheet_product_head_pquant">
             <p><em>ilość:</em> <?php echo $quant;?></p>
            </div>
        </div>
        <?php
		}else{
		?>
        <div class="psheet_product_head">
            <div class="psheet_product_lp">
                <?php echo $lp.".";?>
            </div>
            <div class="psheet_product_head_pnc">
            <p><?php echo $p_name;?>&nbsp;<em>(<?php echo $p_code;?>)</em></p>
            <div class="psheet_product_head_rating"><?php rand_rating($pid);?></div>
            </div>
            <div class="psheet_product_head_shop_img">
                <img src="<?php echo $p_desc;?>" />
            </div>
            <div class="psheet_product_head_pquant">
             <p><em>ilość:</em> <?php echo $quant;?></p>
            </div>
        </div>
        <?php
			if($lp % $per_page == 0){
				?>
                <div class="page_no_holder">
                <?php
				echo $o_no." -  strona ".$page_no." z ".$total_page_no;
				?>
                </div>
                <?php
			}
			if($products_count_total==$lp){
				?>
                <div class="psheet_footer_first">
                    <div class="psheet_footer_first_title">
                    &nbsp;
                    </div>
                    <div class="psheet_footer_first_count">
                        <p class="date"><em>razem<br/>elementów</em> <?php echo $total_count;?></p>
                        <p><?php rand_rating($pid);?></p>
                    </div>
                </div>
                <div class="psheet_gnotes_holder">
                <div class="note">
                	<b>Uwagi ogólne:</b> <?php echo $o_notes;?>
                </div>
                </div>
                <?php
				?>
                <div class="page_no_holder">
                <?php
				echo $o_no." -  strona ".$page_no." z ".$total_page_no;
				?>
                </div>
                </div>
                <?php
			}
			?>
            <?php
		}
		$lp++;
		$ix++;
		}
		
		$summary_pages = $products_in_order/$per_page;
		$summary_pages = round($summary_pages, 0, PHP_ROUND_HALF_UP);
		
		$remainder = $summary_pages % 2;
		if($remainder != 0 || $summary_pages==0){
			$page_no++;
			?>
            <div class="psheet">
            <div class="empty_page_filler">
            	&nbsp;
            </div>
            <div class="page_no_holder">
			<?php
            echo $o_no." -  strona ".$page_no." z ".$total_page_no;
            ?>
            </div>
          	</div>
            <?php
		}
		
		?>
    <?php		
}

function rnp_products_pages($order_id, $per_page){
	global $post;
	global $wpdb;
	
	$page_no = 1;
	$total_page_no = get_rnp_page_count($order_id, $per_page);
	
	$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $oid_results as $oid_results ){
		$o_no = $oid_results->o_no;
		$cid_back = $oid_results->cid;
		$rid_back = $oid_results->rid;
		$ot_back = $oid_results->o_type;
		$pt_back = $oid_results->p_type;
		$in_date = $oid_results->in_date;
		@$in_date = date('d.m.Y',$in_date);	
		$od_back = $oid_results->out_date;
		$o_lead = $oid_results->o_lead;
		$o_notes = $oid_results->o_notes;
		@$od_back = date('d.m.Y',$od_back);	
		$o_no = $oid_results->o_no;
	}
	
	$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$pt_back' ORDER BY pt_name ASC");
	foreach ( $p_types_result as $p_types_result ){
		$pt_name = $p_types_result->pt_name;
	}
		
	$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
	foreach ( $result_c_step_back as $result_c_step_back ){
		$c_name_back = $result_c_step_back->c_name;
		$c_address_back = base64_encode($result_c_step_back->c_address);
		$c_nip_back = $result_c_step_back->c_nip;
		$c_per_back = $result_c_step_back->c_per;
		$c_tel_back = $result_c_step_back->c_tel;
		$c_email_back = $result_c_step_back->c_email;
	
	}
	
	$user_info = get_userdata($o_lead);
	$display_name = $user_info->display_name;
	
	$total_count = 0;
	$products_in_order = 0;
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$total_count +=$quant;
		$products_count_total = 0;
		$products_in_order++;

		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_card = $product_data_results->p_card;
			$p_desc = $product_data_results->p_desc;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			$disp_const_inn_img = $full_path."".$p_card;
		}
	
	?>
    <div class="psheet">
    <div class="psheet_head">
    		<div class="psheet_head_order_title">
            	<p class="order_number"><?php echo $o_no;?><em class="order_lead_name"><?php echo $display_name;?><i>opiekun zlecenia</i></em></p>
                <p class="order_name"><?php echo $c_name_back;?></p>
            </div>
            <div class="psheet_head_due_date">
            	<p class="date"><?php echo $od_back;?></p>
                <p class="implementation"><?php echo $pt_name;?></p>
            </div>
        </div>
    <div class="psheet_product_head">
        <div class="psheet_product_head_single">
        <p><?php echo $p_name;?>&nbsp;<em>(<?php echo $p_code;?>)</em></p>
        <div class="psheet_product_head_rating"><?php rand_rating($pid);?></div>
        </div>
        <div class="psheet_product_head_pquant">
         <p><em>ilość:</em> <?php echo $quant;?></p>
        </div>
    </div>
    <div class="psheet_image_options_holder">
    	<div class="psheet_t_img">
        	<img src="<?php echo $disp_img;?>" />
        </div>
        <div class="psheet_options">
        	<?php get_product_options($order_id, $pid, $temp);?>           
        </div>
    </div>
    <div class="psheet_product_status_construction_holder">
    	<div class="psheet_status_holder">
        	<div class="psheet_status_title">
        		status
            </div>
            <div class="psheet_status_notes">
				<p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
            </div>
        </div>
        <div class="psheet_construction_holder">
        	<p>Elementy:
            <em class="const_number"><?php if($p_img_type!=""){echo $p_img_type;}else{echo "&nbsp;&nbsp;&nbsp;&nbsp;";}?></em></p>
        </div>
    </div>
    <div class="psheet_pnotes_holder">
        <div class="note">
       		<b>Uwagi:</b> <em><?php echo $note;?></em><br/>
            <b>Uwagi ogólne:</b> <em><?php echo $o_notes;?></em>
        </div>
    </div>
    <div class="psheet_production_notes_holder">
        <p>Notatki: &nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
    </div>
    <div class="page_no_holder">
	<?php
	$summary_pages = $products_in_order/$per_page;
	$summary_pages = round($summary_pages, 0, PHP_ROUND_HALF_UP);
	
	$remainder = $summary_pages % 2;
	if($remainder != 0){
    	$summary_pages++;
	}
	
	if($summary_pages==0){
		$summary_pages=2;
	}
	
	if($products_in_order==1){
		$page_no = $summary_pages + $products_in_order;
	}else{
		$page_no = $page_no +1;
	}
    echo $o_no." -  strona ".$page_no." z ".$total_page_no;
    ?>
    </div>
    </div>
    <div class="psheet">
    <div class="psheet_head">
    		<div class="psheet_head_order_title">
            	<p class="order_number"><?php echo $o_no;?><em class="order_lead_name"><?php echo $display_name;?><i>opiekun zlecenia</i></em></p>
                <p class="order_name"><?php echo $c_name_back;?></p>
            </div>
            <div class="psheet_head_due_date">
            	<p class="date"><?php echo $od_back;?></p>
                <p class="implementation"><?php echo $pt_name;?></p>
            </div>
        </div>
    <div class="psheet_product_head">
        <div class="psheet_product_head_single">
        <p><?php echo $p_name;?>&nbsp;<em>(<?php echo $p_code;?>)</em></p>
        <div class="psheet_product_head_rating"><?php rand_rating($pid);?></div>
        </div>
        <div class="psheet_product_head_pquant">
         <p><em>ilość:</em> <?php echo $quant;?></p>
        </div>
    </div>
    <div class="psheet_product_const_content">
    	<div class="psheet_product_mini_img"><img src="<?php echo $p_desc;?>" alt="x" /></div>
    	<img src="<?php echo $disp_const_inn_img;?>" alt="Nie dotyczy lub brak wizualizacji nośników zadrukowanych..." />
    </div>
    <div class="page_no_holder">
	<?php
	$summary_pages = $products_in_order/$per_page;
	$summary_pages = round($summary_pages, 0, PHP_ROUND_HALF_UP);
	
	$remainder = $summary_pages % 2;
	if($remainder != 0){
    	$summary_pages++;
	}
	
	if($summary_pages==0){
		$summary_pages=2;
	}
	
	$page_no = $page_no + 1;
	
    echo $o_no." -  strona ".$page_no." z ".$total_page_no;
    ?>
    </div>
    </div>
    <?php
	}
}

function rnp_summary_pages($order_id,$per_page){
	global $post;
	global $wpdb;
	
	$page_no = 1;
	$total_page_no = get_rnp_page_count($order_id, $per_page);
	
	$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $oid_results as $oid_results ){
		$o_no = $oid_results->o_no;
		$cid_back = $oid_results->cid;
		$rid_back = $oid_results->rid;
		$ot_back = $oid_results->o_type;
		$pt_back = $oid_results->p_type;
		$in_date = $oid_results->in_date;
		@$in_date = date('d.m.Y',$in_date);	
		$od_back = $oid_results->out_date;
		$o_lead = $oid_results->o_lead;
		$o_notes = $oid_results->o_notes;
		@$od_back = date('d.m.Y',$od_back);	
		$o_no = $oid_results->o_no;
	}
	
	$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$pt_back' ORDER BY pt_name ASC");
	foreach ( $p_types_result as $p_types_result ){
		$pt_name = $p_types_result->pt_name;
	}
		
	$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
	foreach ( $result_c_step_back as $result_c_step_back ){
		$c_name_back = $result_c_step_back->c_name;
		$c_address_back = base64_encode($result_c_step_back->c_address);
		$c_nip_back = $result_c_step_back->c_nip;
		$c_per_back = $result_c_step_back->c_per;
		$c_tel_back = $result_c_step_back->c_tel;
		$c_email_back = $result_c_step_back->c_email;
	
	}
	
	$user_info = get_userdata($o_lead);
	$display_name = $user_info->display_name;
	?>
    <div class="psheet">
    <div class="psheet_head">
    		<div class="psheet_head_order_title">
            	<p class="order_number"><?php echo $o_no;?><em class="order_lead_name"><?php echo $display_name;?><i>opiekun zlecenia</i></em></p>
                <p class="order_name"><?php echo $c_name_back;?></p>
            </div>
            <div class="psheet_head_due_date">
            	<p class="date"><?php echo $od_back;?></p>
                <p class="implementation"><?php echo $pt_name;?></p>
            </div>
        </div>
        <div class="psheet_summary_holder">
        	<table class="psheet_summary_table">
                <thead>
                    <tr>
                        <th class="psheet_lp">lp.</th>
                        <th class="psheet_p">produkt</th>
                        <th class="psheet_count">ilość</th>
                        <th class="psheet_anc">kotwy</th>
                        <th class="psheet_bench">ławki</th>
                        <th class="psheet_roof">dachy</th>
                        <th class="psheet_eindex">elementy nr</th>
                        <th class="psheet_check">&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>cell2_1</td>
                        <td>cell3_1</td>
                        <td>cell4_1</td>
                        <td>cell2_1</td>
                        <td>cell3_1</td>
                        <td>cell4_1</td>
                        <td>cell4_1</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>cell2_2</td>
                        <td>cell3_2</td>
                        <td>cell4_2</td>
                        <td>cell2_1</td>
                        <td>cell3_1</td>
                        <td>cell4_1</td>
                        <td>cell4_1</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>cell2_3</td>
                        <td>cell3_3</td>
                        <td>cell4_3</td>
                        <td>cell2_1</td>
                        <td>cell3_1</td>
                        <td>cell4_1</td>
                        <td>cell4_1</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>cell2_4</td>
                        <td>cell3_4</td>
                        <td>cell4_4</td>
                        <td>cell2_1</td>
                        <td>cell3_1</td>
                        <td>cell4_1</td>
                        <td>cell4_1</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="page_no_holder">
		<?php
		
		
        $summary_pages = $products_in_order/$per_page;
        $summary_pages = round($summary_pages, 0, PHP_ROUND_HALF_UP);
        
        $remainder = $summary_pages % 2;
        if($remainder != 0){
            $summary_pages++;
        }
        
        if($summary_pages==0){
            $summary_pages=2;
        }
        
        $page_no = $page_no + 1;
        
        echo $o_no." -  strona ".$page_no." z ".$total_page_no;
        ?>
        </div>
    </div>
    <?php	
}

function get_product_options($order_id, $pid, $temp){
	global $wpdb;

	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$order_id' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		
		?>
        <div class="psheet_option">
            <div class="titles">
                <?php echo $att_name;?>
            </div>
            <div class="options">
                <div <?php if($att_name=="Kolor"){?> class="roof_const_colors"<?php } ?>><?php echo $att_val;?></div>
                <?php
				if($att_name=="Kolor"){
					
					switch($att_val){
					case("całość - DĄB"):
						?>
						<div class="roof_color" style="background-color:#c58531">&nbsp;</div>
						<?php
						break;
					case("całość - BRĄZ"):
						?>
						<div class="roof_color" style="background-color:#674530">&nbsp;</div>
						<?php	
						break;
					case("całość - ZIELONY"):
						?>
						<div class="roof_color" style="background-color:#090">&nbsp;</div>
						<?php	
						break;
					case("dach: DĄB, słupy: BRĄZ"):
						?>
						<div class="roof_color" style="background-color:#c58531">&nbsp;</div>
						<div class="const_color" style="background-color:#674530">&nbsp;</div>
						<?php	
						break;
					case("dach: DĄB, słupy: ZIELONE"):
						?>
						<div class="roof_color" style="background-color:#c58531">&nbsp;</div>
						<div class="const_color" style="background-color:#090">&nbsp;</div>
						<?php	
						break;
					case("dach: BRĄZ, słupy: DĄB"):
						?>
						<div class="roof_color" style="background-color:#674530">&nbsp;</div>
						<div class="const_color" style="background-color:#c58531">&nbsp;</div>
						<?php	
						break;
					case("dach: BRĄZ, słupy: ZIELONE"):
						?>
						<div class="roof_color" style="background-color:#674530">&nbsp;</div>
						<div class="const_color" style="background-color:#090">&nbsp;</div>
						<?php	
						break;
					case("dach: ZIELONY, słupy: DĄB"):
						?>
						<div class="roof_color" style="background-color:#090">&nbsp;</div>
						<div class="const_color" style="background-color:#c58531">&nbsp;</div>
						<?php	
						break;
					case("dach: ZIELONY, słupy: BRĄZ"):
						?>
						<div class="roof_color" style="background-color:#090">&nbsp;</div>
						<div class="const_color" style="background-color:#674530">&nbsp;</div>
						<?php	
						break;
					case("inny"):
						?>
						<div class="roof_color" style="background-color:#FFF; border:1px solid #666;">&nbsp;</div>
						<?php	
						break;
					default:
					}
				}
				?>
            </div>
        </div>
        <?php
	}
}

function rand_rating($pid){
	$rating = rand(1, 5);
	$white_stars=(5 - $rating);
	$black_stars= $rating;
	
	for($i=1;$i<=$white_stars;$i++){
		echo "&#9734;";
	}
	for($x=1;$x<=$black_stars;$x++){
		echo "&#9733;";
	}
}

function get_rnp_page_count($order_id, $per_page){
	global $post;
	global $wpdb;
	$rnp_page_count = 0;
	$products_in_order = 0;
	//add pages for each product	
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$rnp_page_count++;
		$rnp_page_count++;
		$products_in_order++;
	}
	
	$summary_pages = $products_in_order/$per_page;
	$summary_pages = round($summary_pages, 0, PHP_ROUND_HALF_UP);
	
	$remainder = $summary_pages % 2;
	if($remainder != 0){
    	$summary_pages++;
	}
	
	if($summary_pages==0){
		$summary_pages=2;
	}
	
	
	$rnp_page_count = $summary_pages + $rnp_page_count;
	
	return $rnp_page_count;
}

function order_form_with_price(){
	global $wpdb;
	global $post;
	$oid = $_GET['oid'];
	
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;

	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid'");
	foreach ( $getordersresults as $getordersresults ){
		$o_lead = $getordersresults->o_lead;
	}

	if($user_ID!=$o_lead){
		if(in_array('administrator', $user_role, true) || in_array('pracownik_sekretariat', $user_role, true)){}else{
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo get_home_url();?>";
		}, 0);
		</script>
        <?php
		}
	}
	
	@$page_action = $_POST['action'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$o_no = $order_results->o_no;
		$cid = $order_results->cid;
		$rid = $order_results->rid;
		$o_type = $order_results->o_type;
		$old_pyid = $order_results->pyid;
	}
	$of_date = "";
	$ofid ="";
	$of_basic_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $of_basic_results as $of_basic_results ){
		$ofid = $of_basic_results->ofid;
		$of_date = $of_basic_results->of_date;
	}
	
	$old_py_name = "";
	$old_py_address = "";
	$old_py_nip = "";
	$old_py_per = "";
	$old_py_tel = "";

	$old_payers_results = $wpdb->get_results("SELECT * FROM mm_payers WHERE pyid='$old_pyid' LIMIT 0, 1");
	foreach ( $old_payers_results as $old_payers_results ){
		$old_py_name = $old_payers_results->py_name;
		$old_py_address = $old_payers_results->py_address;
		$old_py_nip = $old_payers_results->py_nip;
		$old_py_per = $old_payers_results->py_per;
		$old_py_tel = $old_payers_results->py_tel;
	}
	
	
	if($of_date==""){
		$of_date = date("Y-m-d");
	}else{
		$of_date = date("Y-m-d", $of_date);
	}
	
	$c_name=".........................................";
	$c_address=".........................................";
	$c_nip=".........................................";
	$c_per=".........................................";
	$c_tel=".........................................";
	$client_date_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_date_results as $client_date_results ){
		$c_name = $client_date_results->c_name;
		$c_address = preg_replace( "/[\n]/", "<br/>", $client_date_results->c_address );
		$c_nip = $client_date_results->c_nip;
		$c_per = $client_date_results->c_per;
		$c_tel = $client_date_results->c_tel;
	}
	
	$recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
	foreach ( $recipient_results as $recipient_results ){
		$rid = $recipient_results->rid;
		$r_name = $recipient_results->r_name;
		$r_address= preg_replace( "/[\n]/", "<br/>", $recipient_results->r_address );
		$r_per= $recipient_results->r_per;
		$r_tel= $recipient_results->r_tel;
	}
	
	if($page_action=="save"){
		$of_date_post = $_POST["of_date"];
		$of_date_post = strtotime($of_date_post);
		//$wpdb->query("INSERT INTO mm_order_forms (ofid, oid, pid, temp, qt, u_price, of_date) VALUES ('', '', '', '', '', '', '')");
		
		$py_name = $_POST["py_name"];
		$py_address = $_POST["py_address"];
		$py_nip = $_POST["py_nip"];
		$py_per = $_POST["py_per"];
		$py_tel = $_POST["py_tel"];
		
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());	
		$data_payer_log="";
		
		if($py_name!="" && $py_address!="" && $py_nip!=""){
			
			$py_id_db="";
			$py_db_check = $wpdb->get_results("SELECT * FROM mm_payers WHERE py_nip='$py_nip' LIMIT 0, 1");
			foreach ( $py_db_check as $py_db_check ){
				$py_id_db = $py_db_check->pyid;
			}
			
			if($py_id_db==""){
			$wpdb->query("INSERT INTO mm_payers (pyid, py_name, py_address, py_nip, py_per, py_tel) VALUES ('', '$py_name', '$py_address', '$py_nip', '$py_per', '$py_tel')");
			$data_payer_log = $py_name.'; '.$py_address.';, '.$py_nip.'; '.$py_per.'; '.$py_tel.'; /n/n';
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '22', '$user_ID', '$data_payer_log $oid @$ipAddress', '$current_time_log')");
			}else{
			$wpdb->query("UPDATE mm_payers SET py_name='$py_name', py_address='$py_address', py_nip='$py_nip', py_per='$py_per', py_tel='$py_tel' WHERE pyid='$py_id_db'");
			}
			
			$py_id_db_check_after="";
			$py_db_check_after = $wpdb->get_results("SELECT * FROM mm_payers WHERE py_nip='$py_nip' LIMIT 0, 1");
			foreach ( $py_db_check_after as $py_db_check_after ){
				$py_id_db_check_after = $py_db_check_after->pyid;
			}	
			
			$wpdb->query("UPDATE mm_orders SET pyid='$py_id_db_check_after' WHERE oid='$oid'");
			
		}
		$data_price_log="";
		foreach($_POST as $key => $value){
			$needle1 = "p_";
			$temp = str_replace($needle1, '', $key);
			$quantity = $_POST["q_".$temp];
			$u_price = $_POST["u_price_".$temp];
			if(strpos($key,$needle1) !== false){
				$ofid="";
				$db_check = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' AND pid='$value' AND temp='$temp' LIMIT 0, 1");
				foreach ( $db_check as $db_check ){
					$ofid = $db_check->ofid;
				}
				if($ofid==""){
					$wpdb->query("INSERT INTO mm_order_forms (ofid, oid, pid, temp, qt, u_price, of_date) VALUES ('', '$oid', '$value', '$temp', '$quantity', '$u_price', '$of_date_post')");
					$data_price_log.="{ ".$oid."; ".$value."; ".$temp."; ".$quantity."; ".$u_price."; ".$of_date_post."; }/n";
				}else{
					$wpdb->query("UPDATE mm_order_forms SET u_price='$u_price', of_date='$of_date_post' WHERE ofid='$ofid'");
					$data_price_log.="{ ".$oid."; ".$ofid."; ".$temp."; ".$quantity."; ".$u_price."; ".$of_date_post."; }/n";
				}
			}				
		}
		$data_price_log.=" /n/n";
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '23', '$user_ID', '$data_price_log $oid @$ipAddress', '$current_time_log')");
		?>
        <div class="form_msg_holder">
        	Formularz Zamówienia został zapisany.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?oid=<?php echo $oid;?>";
		}, 100);
		</script>
		<?php
	}
	?>
    <form action="<?php echo get_permalink();?>?oid=<?php echo $oid;?>" method="post" name="of_form" id="of_form">
    <div>
    	<div class="pickup_header">
        	<div class="pickup_logo">
            	<img src="<?php echo get_template_directory_uri();?>/img/pickup_logo.png" />
            </div>
            <div class="pickup_date_holder">
            	<div class="location_doc">Przyrowo</div>
            	<div class="location_date_doc"><input type="date" value="<?php echo $of_date;?>" name="of_date" id="of_date"/></div>
           	</div>
        </div>
        <div class="order_no_with_price">FORMULARZ<br />
		ZAMÓWIENIA<br/><em style="font-size:14px;"><?php echo $o_no;?></em><div class="order_no_with_price_subhead">formularz proszę przesłać na adres e-mail:<br />
		<u>sklep@mentor-polska.pl</u></div>
		</div>
        <div class="order_protocol_content"><br/><br/><br/><br/>
        <div class="order_fwp_customer_table">
        <table class="order_form_with_price_order_details">
        <tbody>
        <tr>
        <td>Klient / Zamawiający</td>
        <td><?php echo $c_name;?></td>
        </tr>
        <tr>
        <td>Adres</td>
        <td><?php echo $c_address;?></td>
        </tr>
        <tr>
        <td>NIP</td>
        <td><?php echo $c_nip;?></td>
        </tr>
        <tr>
        <td>Tel.</td>
        <td><?php echo $c_tel;?></td>
        </tr>
        <tr>
        <td>os. zamawiając</td>
        <td><?php echo $c_per;?></td>
        </tr>
        </tbody>
        </table>
       	</div>
        <div class="order_fwp_main_table">
            <table>
            <tbody>
            <tr>
            <td style="width:20px;">lp.</td>
            <td style="width:400px;">Produkt</td>
            <td style="width:50px;">Symbol</td>
            <td style="width:150px;">Opcje</td>
            <td style="width:50px;">Ilość</td>
            <td style="text-align:center;width:5px;">&nbsp;</td>
            <td style="width:150px;">Cena netto</td>
            <td style="width:150px;">Wartość netto</td>
            </tr>
            <?php 
			if($oid=="") {
				for($i=1; $i<=15; $i++){
				?>
                <tr>
                <td style="text-align:right;"><?php echo $i;?>.</td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align:right;"></td>
                <td>x</td>
                <td style="text-align:right;"> zł.</td>
                <td style="text-align:right;"> zł.</td>
                </tr>
            	<?php
				}
            }else{
				$i=0;
				$products_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid'");
				foreach ( $products_results as $products_results ){
					$pid = $products_results->pid;
					$quant = $products_results->quant;
					$temp = $products_results->temp;	
					$i++;	
					$p_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid'");
					foreach ($p_result as $p_result){
						$p_name = $p_result->p_name;
						$p_code = $p_result->p_code;
					}
					$u_price = 0.00;
					$of_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' AND pid='$pid' AND temp='$temp' LIMIT 0, 1");
					foreach ($of_results as $of_results){
						$u_price = $of_results->u_price;
					}
				?>
				<tr>
				<td style="text-align:right;"><?php echo $i;?>.</td>
				<td><?php echo $p_name;?><input type="hidden" name="p_<?php echo $temp;?>" id="p_<?php echo $pid;?>" value="<?php echo $pid;?>" /></td>
				<td><?php echo $p_code;?></td>
				<td><?php get_product_opts($oid, $pid, $temp);?></td>
				<td style="text-align:right;"><?php echo $quant;?><input type="hidden" name="q_<?php echo $temp;?>" id="q_<?php echo $temp;?>" value="<?php echo $quant;?>" /></td>
				<td>x</td>
				<td><input type="number" placeholder="0.00" step="0.01" min="0.00" name="u_price_<?php echo $temp;?>" id="u_price_<?php echo $temp;?>" value="<?php echo $u_price;?>" onchange="calc_unit(<?php echo $temp;?>)" onfocus="clear_uprice(<?php echo $temp;?>)"/> zł.</td>
				<td><input type="number" placeholder="0.00" step="0.01" min="0.00" name="sub_total_price_<?php echo $temp;?>" id="sub_total_price_<?php echo $temp;?>" value="0.00"  readonly="readonly"/> zł.</td>
				</tr>
			<?php
				}
			}
			?>
            </tbody>
            </table>
        </div>
        <div>
        	<table style="width:92%;">
            	<tbody>
                	<tr>
                    	<td style="text-align:center; width:50%;">DANE PŁATNIKA</td><td style="text-align:center; width:50%;">MIEJSCE DOSTAWY</td>
                    </tr>
                    <tr>
                    	<td style="height:100px; font-size:12px; vertical-align:top;">
                            <table class="form_no_border">
                            <tbody>
                            <tr>
                            	<td style="width:120px;">Nazwa:</td><td><input type="text" name="py_name" style="padding:0px; width:100%;border:0px solid #FFF;" value="<?php echo $old_py_name;?>"/></td>
                            </tr>
                            <tr>
                                <td>Adres:</td><td><textarea name="py_address" style="padding:0px; width:100%; border:0px solid #FFF;"><?php echo $old_py_address;?></textarea></td>
                            </tr>
                            <tr>
                                <td>NIP:</td><td><input type="text" name="py_nip" style="padding:0px; width:100%; border:0px solid #FFF;" value="<?php echo $old_py_nip;?>"/></td>
                            </tr>
                            <tr>
                                <td>Osoba do kontaktu:</td><td><input type="text" name="py_per" style="padding:0px; width:100%; border:0px solid #FFF;" value="<?php echo $old_py_per;?>"/></td>
                            </tr>
                            <tr>
                                <td>Tel.:</td><td><input type="text" name="py_tel" style="padding:0px; width:100%; border:0px solid #FFF;" value="<?php echo $old_py_tel;?>"/></td>
                            </tr>
                            </tbody>
                            </table>
                        </td>
                        <td style="height:100px; font-size:12px; vertical-align:top;">
                        	<table class="form_no_border">
                            <tbody>
                            <tr>
                            	<td style="width:120px;">Nazwa:</td><td><?php echo $r_name;?></td>
                            </tr>
                            <tr>
                                <td>Adres:</td><td><?php echo $r_address;?></td>
                            </tr>
                            <tr>
                                <td>Osoba do kontaktu:</td><td><?php echo $r_per;?></td>
                            </tr>
                            <tr>
                                <td>Tel.:</td><td><?php echo $r_tel;?></td>
                            </tr>
                            <tr>
                                <td>&nbsp;</td><td>&nbsp;</td>
                            </tr>
                            </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p><strong class="red">Razem wartość zamówienia</strong> netto <strong id="net_total">..................................</strong>+23% Vat = <strong id="gros_total">..................................</strong>(brutto)</p>

<p><strong>SPEŁNIENIE OBOWIĄZKU INFORMACYJNEGO:</strong><br/>
Zamawiający zaznajomił się z klauzulą informacyjną dotyczącą ochrony danych osobowych, która znajduje się w siedzibie firmy bądź jest dostępna pod adresem internetowym <a href="https://mentorsklep.pl/pl/i/Polityka-prywatnosci/18">https://mentorsklep.pl/pl/i/Polityka-prywatnosci/18</a></p>
<p><strong class="red">WAŻNE:</strong><br/>
Produkty personalizowane <u>nie podlegają</u> zwrotowi. Natomiast do momentu zapłaty całości wynagrodzenia wskazanego w formularzu zamówienia, wszystkie konstrukcje i produkty stanowią własność firmy <strong>Mentor sp.j.</strong> W przypadku braku zapłaty wymaganej kwoty po okresie 7 dni od dnia wskazania w fakturze sprzedaży jako ostateczny, towar zostanie zdeinstalowany i zabrany do siedziby firmy na koszt zamawiającego. 
Po uregulowaniu w/w należności koszty odbioru z <strong>Mentor sp.j.</strong> pokrywa Zamawiający. <u>Korekty są odpłatne</u>.
</p>
	    </div>
        <input type="hidden" name="action" value="save" />
        </form>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?><?php if($oid!=""){?>?order_id=<?php echo $oid;?><?php } ?>">Wstecz</a></div>
    <div class="print_btn">
    <a href="<?php echo get_template_directory_uri();?>/print_order_form.php?oid=<?php echo $oid;?>" target="_blank">Drukuj</a></div>
    <?php if($oid!=""){?>
    <div class="print_btn">
    <a href="javascript:void(0)" onclick="saveOF()">Zapisz</a>
    </div>
    <script>
	$(document).ready(function(){ start_calc_of();}) 
	</script>
    <?php
	}
}

function order_form_with_price_v2(){
	global $wpdb;
	global $post;
	$oid = $_GET['oid'];
	@$page_action = $_POST['action'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	// get operator data
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;

	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid'");
	foreach ( $getordersresults as $getordersresults ){
		$o_lead = $getordersresults->o_lead;
	}
	// check user access admin and SEK
	if($user_ID!=$o_lead){
		if(in_array('administrator', $user_role, true) || in_array('pracownik_sekretariat', $user_role, true)){}else{
		?>
        <script>
		window.setTimeout(function(){
		window.location.href = "<?php echo get_home_url();?>";
		}, 0);
		</script>
        <?php
		}
	}
	
	if($page_action=="save"){

		// preset data for logging data	
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());	
		
		
		//save update payer data
		$data_payer_log="";
		$NEW_py_name = $_POST["py_name"];
		$NEW_py_address = $_POST["py_address"];
		$NEW_py_nip = $_POST["py_nip"];
		$NEW_py_per = $_POST["py_per"];
		$NEW_py_tel = $_POST["py_tel"];
		
		if($NEW_py_name!="" && $NEW_py_address!="" && $NEW_py_nip!=""){
			
			$py_id_db="";
			$py_db_check = $wpdb->get_results("SELECT * FROM mm_payers WHERE py_nip='$NEW_py_nip' LIMIT 0, 1");
			foreach ( $py_db_check as $py_db_check ){
				$py_id_db = $py_db_check->pyid;
			}
			
			$data_payer_log = $NEW_py_name.'; '.$NEW_py_address.';, '.$NEW_py_nip.'; '.$NEW_py_per.'; '.$NEW_py_tel.'; /n/n';
			
			if($py_id_db==""){
				$wpdb->query("INSERT INTO mm_payers (pyid, py_name, py_address, py_nip, py_per, py_tel) VALUES ('', '$NEW_py_name', '$NEW_py_address', '$NEW_py_nip', '$NEW_py_per', '$NEW_py_tel')");
			}else{
				$wpdb->query("UPDATE mm_payers SET py_name='$NEW_py_name', py_address='$NEW_py_address', py_nip='$NEW_py_nip', py_per='$NEW_py_per', py_tel='$NEW_py_tel' WHERE pyid='$py_id_db'");
			}
			
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '22', '$user_ID', '$data_payer_log $oid @$ipAddress', '$current_time_log')");
			
			$py_id_db_check_after="";
			$py_db_check_after = $wpdb->get_results("SELECT * FROM mm_payers WHERE py_nip='$NEW_py_nip' LIMIT 0, 1");
			foreach ( $py_db_check_after as $py_db_check_after ){
				$py_id_db_check_after = $py_db_check_after->pyid;
			}	
			
			$wpdb->query("UPDATE mm_orders SET pyid='$py_id_db_check_after' WHERE oid='$oid'");
			
		}
		
		//save only new recipent data
		$data_recipent_log="";
		$NEW_r_name = $_POST["r_name"];
		$NEW_r_address = $_POST["r_address"];
		$NEW_r_per = $_POST["r_per"];
		$NEW_r_tel = $_POST["r_tel"];
		
		if($NEW_r_name!="" && $NEW_r_address!="" && $NEW_r_per!="" && $NEW_r_tel!=""){
			
			$r_id_db="";
			$r_db_check = $wpdb->get_results("SELECT * FROM mm_recipients WHERE r_name='$NEW_r_name' AND r_address='$NEW_r_address' AND r_per='$NEW_r_per' AND r_tel='$NEW_r_tel' LIMIT 0, 1");
			foreach ( $r_db_check as $r_db_check ){
				$r_id_db = $r_db_check->rid;
			}
			
			$data_recipent_log = $NEW_r_name.';, '.$NEW_r_address.'; '.$NEW_r_per.'; '.$NEW_r_tel.'; /n/n';
		
			if($r_id_db==""){
				$wpdb->query("INSERT INTO mm_recipients (rid, r_name, r_address, r_per, r_tel) VALUES ('', '$NEW_r_name', '$NEW_r_address', '$NEW_r_per', '$NEW_r_tel')");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '18', '$user_ID', '$data_recipent_log $oid @$ipAddress', '$current_time_log')");
			}else{
			}			
			
			$r_id_db_check_after="";
			$r_db_check_after = $wpdb->get_results("SELECT * FROM mm_recipients WHERE r_name='$NEW_r_name' AND r_address='$NEW_r_address' AND r_per='$NEW_r_per' AND r_tel='$NEW_r_tel' LIMIT 0, 1");
			foreach ( $r_db_check_after as $r_db_check_after ){
				$r_id_db_check_after = $r_db_check_after->rid;
			}	
			
			$wpdb->query("UPDATE mm_orders SET rid='$r_id_db_check_after' WHERE oid='$oid'");
			
		}
		
		//save update order form notes data
		$NEW_notes = $_POST["notes"];
		$NEW_pay = $_POST["pay"];
		$NEW_pay_note = $_POST["pay_note"];
		
		$ofn_id_db="";
		$ofn_db_check = $wpdb->get_results("SELECT * FROM mm_order_forms_default WHERE  fzd_id='$oid' LIMIT 0, 1");
		foreach ( $ofn_db_check as $ofn_db_check ){
			$ofn_id_db = $ofn_db_check->fzd_id;
		}
		
		if($ofn_id_db==""){
			$wpdb->query("INSERT INTO mm_order_forms_default (fzd_id, vat, info, pay, pay_note) VALUES ('$oid', '', '$NEW_notes', '$NEW_pay', '$NEW_pay_note')");
		}else{
			$wpdb->query("UPDATE mm_order_forms_default SET info='$NEW_notes', pay='$NEW_pay', pay_note='$NEW_pay_note' WHERE fzd_id='$ofn_id_db'");
		}
		
		//save update products netto burtto and vat values		
		$data_price_log="";
		foreach($_POST as $key => $value){
			@$needle1 = "p_";
			@$temp = str_replace($needle1, '', $key);
			@$of_date_post = $_POST["of_date"];
			@$of_date_post = strtotime($of_date_post);
			@$netto_brutto = $_POST["netto_brutto"];
			@$quantity = $_POST["q_".$temp];
			@$u_price_netto = $_POST["unit_price_netto_".$temp];
			@$u_price_brutto = $_POST["unit_price_brutto_".$temp];
			@$u_vat = $_POST["tax_".$temp];
			
			if(strpos($key,$needle1) !== false){
				$ofid="";
				$db_check = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' AND pid='$value' AND temp='$temp' LIMIT 0, 1");
				foreach ( $db_check as $db_check ){
					$ofid = $db_check->ofid;
				}
				if($ofid==""){
					$wpdb->query("INSERT INTO mm_order_forms (ofid, oid, pid, temp, qt, u_price_netto, u_price_brutto, vat, calc_by, of_date) VALUES ('', '$oid', '$value', '$temp', '$quantity', '$u_price_netto', '$u_price_brutto', '$u_vat', '$netto_brutto', '$of_date_post')");
					$data_price_log.="{ ".$oid."; ".$value."; ".$temp."; ".$quantity."; ".$u_price_netto."; ".$u_price_brutto."; ".$u_vat."; ".$of_date_post."; }/n";
				}else{
					$wpdb->query("UPDATE mm_order_forms SET temp='$temp', qt='$quantity', u_price_netto='$u_price_netto', u_price_brutto='$u_price_brutto', vat='$u_vat', calc_by='$netto_brutto', of_date='$of_date_post' WHERE ofid='$ofid'");
					$data_price_log.="{ ".$oid."; ".$value."; ".$temp."; ".$quantity."; ".$u_price_netto."; ".$u_price_brutto."; ".$u_vat."; ".$of_date_post."; }/n";
				}
			}				
		}
		$data_price_log.=" /n/n";
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '23', '$user_ID', '$data_price_log $oid @$ipAddress', '$current_time_log')");
		
		?>
        <div class="form_msg_holder">
        	Formularz Zamówienia został zapisany.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>?oid=<?php echo $oid;?>";
		}, 100);
		</script>
		<?php	
	}
	
	$vat = "";
	$pay = "";
	$info = "";
	$pay_note = "";
	
	$is_default = "";
	
	// check and get saved order form data
	$order_fz_results = $wpdb->get_results("SELECT * FROM mm_order_forms_default WHERE fzd_id='$oid' ORDER BY fzd_id ASC");
	foreach ( $order_fz_results as $order_fz_results ){
		@$vat = $order_fz_results->vat;
		@$pay = $order_fz_results->pay;
		@$info = $order_fz_results->info;
		@$pay_note = $order_fz_results->pay_note;
		$is_default=0;
	}
	
	if($vat==""){
		// get default order form data
		$order_fz_results = $wpdb->get_results("SELECT * FROM mm_order_forms_default WHERE fzd_id='1' ORDER BY fzd_id ASC");
		foreach ( $order_fz_results as $order_fz_results ){
			@$vat = $order_fz_results->vat;
			@$pay = $order_fz_results->pay;
			@$info = $order_fz_results->info;
			@$pay_note = $order_fz_results->pay_note;
			$is_default=1;
		}
	}
	
	
	//get basic order data
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$o_no = $order_results->o_no;
		$cid = $order_results->cid;
		$rid = $order_results->rid;
		$o_type = $order_results->o_type;
		$pyid = $order_results->pyid;
		$out_date = $order_results->out_date;
		$out_date = date("d.m.Y", $out_date);
	}
	
	// get client data for order
	$client_date_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_date_results as $client_date_results ){
		$c_name = $client_date_results->c_name;
		$c_address = preg_replace( "/[,]/", ", <br/>", $client_date_results->c_address );
		$c_nip = $client_date_results->c_nip;
		$c_per = $client_date_results->c_per;
		$c_tel = $client_date_results->c_tel;
		$c_email=$client_date_results->c_email;
	}
	
	//get recipient data for order
	$recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
	foreach ( $recipient_results as $recipient_results ){
		$rid = $recipient_results->rid;
		$r_name = $recipient_results->r_name;
		//$r_address= preg_replace( "/[\n]/", "<br/>", $recipient_results->r_address );
		$r_address= $recipient_results->r_address;
		$r_per= $recipient_results->r_per;
		$r_tel= $recipient_results->r_tel;
	}
	
	// get payers data for order check if saved
	if($pyid!="0"){
		$payers_results = $wpdb->get_results("SELECT * FROM mm_payers WHERE pyid='$pyid' LIMIT 0, 1");
		foreach ( $payers_results as $payers_results ){
			$py_name = $payers_results->py_name;
			$py_address = $payers_results->py_address;
			$py_nip = $payers_results->py_nip;
			$py_per = $payers_results->py_per;
			$py_tel = $payers_results->py_tel;
		}
	}else{
		$py_name = "";
		$py_address = "";
		$py_nip = "";
		$py_per = "";
		$py_tel = "";
	}
	
	// get saved order form basic data
	$of_date = "";
	$ofid = "";
	$calc_by = "";
	
	$of_basic_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $of_basic_results as $of_basic_results ){
		$ofid = $of_basic_results->ofid;
		$of_date = $of_basic_results->of_date;
		$calc_by = $of_basic_results->calc_by;
	}
	
	// set current order form data if not saved
	if($of_date==""){
		$of_date = date("Y-m-d");
	}else{
		$of_date = date("Y-m-d", $of_date);
	}
	
	?>
    <br/>
    <form action="<?php echo get_permalink();?>?oid=<?php echo $oid;?>" method="post" name="of_form" id="of_form">
    <div class="order_form_header_holder">
    	<div class="order_form_logo_holder">
        	<?php 
			// change header date basde on order type
			if($o_type=="1" || $o_type=="2" || $o_type=="3" || $o_type=="4" || $o_type=="7"){ 
			?>
		   	<img src="<?php echo get_template_directory_uri();?>/img/logo_order_form.png" alt="Mentor - przyrodnicze ścieżki edukacyjne" />
            <p class="bold">Mentor sp. j. Agencja Reklamy i Dydaktyki<br/>Elżbieta i Paweł Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-18-82-542 / Telefon: 94 366 59 75<br/>e-mail: biuro@mentor-polska.pl</p>
            <?php
            }
			// header for wydawnictwo
			if($o_type=="5"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_w.png" alt="Mentor Wydawnictwo Elżbieta Majchrzak" />
            <p class="bold">Mentor Wydawnictwo Elżbieta Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-12-06-048 / Telefon: 94 366 59 60<br/>e-mail: wydawnictwo@mentor-polska.pl</p>
            <?php
			}
			
			// header for premium
			if($o_type=="6"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_p.png" alt="PREMIUM sp. z o.o." />
            <p class="bold">PREMIUM sp. z o.o.<br/>Grupa MENTOR sp.j.</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-20-89-343 / Telefon: 94 366 59 60<br/>e-mail: biuro@mentorpremium.com</p>
            <?php
			}
			?>
        </div>
        <div class="order_form_client_data_holder">
            <div class="order_form_date">Przyrowo <input type="date" value="<?php echo $of_date;?>" name="of_date" id="of_date"/></div>
            <p class="bold"><?php echo $c_name;?></p>
            <p><?php echo $c_address."<br/>"."NIP: ".$c_nip."<br/><br/>".$c_per.", tel.: ".$c_tel."<br/> e-mail: ".$c_email;?></p>
        </div>
    </div>
    <div class="order_form_order_no_holder">
    	FORMULARZ  ZAMÓWIENIA<br/>
		<?php echo $o_no;?>
    </div>
    <div class="order_form_order_data_holder">
		<input type="text" name="netto_brutto" id="netto_brutto" value="<?php echo $calc_by;?>" hidden="hidden"/>
        <table>
            <tbody>
                <tr>
                    <th style="width:20px; text-align:left;">Lp.</th>
                    <th style="width:250px;">Opis przedmiotu zamówienia</th>
                    <th style="width:100px;">Poglądowa wizualizacja</th>
                    <th style="width:30px;">Ilość</th>
                    <th style="width:100px;">Cena jednostkowa netto</th>
                    <th style="width:60px;">Stawka podatku VAT</th>
                    <th style="width:75px;">Wartość podatku VAT</th>
                    <th style="width:75px;">Wartość netto<br/>(3x4)</th>
                    <th style="width:100px;">Cena jednostkowa brutto<br/>(4+6)</th>
                    <th style="width:75px;">Wartość brutto<br/>(3x8)</th>
                </tr>
                <tr class="special">
                	<td>1</td>
                    <td>2</td>
                    <td>2a</td>
                    <td>3</td>
                    <td>4</td>
                    <td>5</td>
                    <td>6</td>
                    <td>7</td>
                    <td>8</td>
                    <td>9</td>
                </tr>
                <?php	
				// select products assigned to order			
				$i=0;
				$products_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid'");
				foreach ( $products_results as $products_results ){
					$pid = $products_results->pid;
					$quant = $products_results->quant;
					$note = $products_results->note;
					$temp = $products_results->temp;	
					$i++;	
					$p_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid'");
					foreach ($p_result as $p_result){
						$p_name = $p_result->p_name;
						$p_code = $p_result->p_code;
						$p_img = $p_result->p_img;
						$p_img_type = $p_result->p_img_type;
						$full_path = wp_get_upload_dir();
						$full_path = $full_path['baseurl'];
						$full_path = $full_path."/products/";
						$disp_img = $full_path."".$p_img;
					}
					// select order form price netto brutto and vat for product saved 
					$u_price_netto="";
					$u_price_brutto="";
					$u_vat="";
					
					$of_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' AND pid='$pid' AND temp='$temp' LIMIT 0, 1");
					foreach ($of_results as $of_results){
						$u_price_netto = $of_results->u_price_netto;
						$u_price_brutto = $of_results->u_price_brutto;
						$u_vat = $of_results->vat;
					}
					//if not saved set defaults
					if($u_vat==""){
						$u_vat=$vat;
					}
										
					if($u_price_netto==""){
						$u_price_netto="0,00";
					}
					
					if($u_price_brutto==""){
						$u_price_brutto="0,00";
					}
					
					//toPrecision( sprawdz tutaj 17.11.2022 !!!
					
					// display normal product that is not one of delivery or special product
					if($p_code!="M-MWG" && $p_code!="M-OPG" && $p_code!="M-ODB" && $p_code!="M-WYSP" && $p_code!="M-WYS" && $p_code!="M-DOS" && $p_code!="M-DBP" && $p_code!="M-MON"){
					?>
                        <tr>
                            <td><?php echo $i;?>.</td>
                            <td>
								<em style="font-size:10px; color:#999; float:right;">(<?php echo $p_code;?>)</em><b><?php echo $p_name;?></b>
                                <input type="hidden" name="p_<?php echo $temp;?>" id="p_<?php echo $pid;?>" value="<?php echo $pid;?>" />
                            	<hr/ style=" margin:5px 0px 2px; 0px">
                                <?php get_product_opts($oid, $pid, $temp);?>
                                <?php echo $note;?>
                            </td>
                            <td style="text-align:center; vertical-align:middle;"><img src="<?php echo $disp_img;?>" width="100px"></td>
                            
                            <td style="background-color:#C9F7D7; font-weight:bold; text-align:center;">
								<?php echo $quant;?>
                                <input type="hidden" name="q_<?php echo $temp;?>" id="q_<?php echo $temp;?>" value="<?php echo $quant;?>" readonly="readonly"/>
                            </td>
                            
                            <td style="text-align:right;">
                            	<input type="number" placeholder="0,00" step="0.01" min="0.00"  name="unit_price_netto_<?php echo $temp;?>" id="unit_price_netto_<?php echo $temp;?>" value="<?php echo $u_price_netto;?>" onchange="calc_unit_netto(<?php echo $temp;?>)" style="padding:2px 2px; width:75px;"/> zł
                            </td>
                            
                            <td style="text-align:center;">
                            	<input type="number" placeholder="0" step="1" min="0" name="tax_<?php echo $temp;?>" id="tax_<?php echo $temp;?>" value="<?php echo $u_vat;?>" onchange="calc_vat(<?php echo $temp;?>)" style="padding:2px 2px; width:40px;" />%
                            </td>
                            
                            <td style="text-align:right;" name="tax_total_disp_<?php echo $temp;?>" id="tax_total_disp_<?php echo $temp;?>">0,00 zł</td>
                            <input hidden="hidden" name="tax_total_<?php echo $temp;?>" id="tax_total_<?php echo $temp;?>" />
                            
                            <td style="text-align:right;" name="netto_price_line_total_disp_<?php echo $temp;?>" id="netto_price_line_total_disp_<?php echo $temp;?>">0,00 zł</td>
                            <input hidden="hidden" name="netto_price_line_total_<?php echo $temp;?>" id="netto_price_line_total_<?php echo $temp;?>" />
                            
                            <td style="text-align:right;">
                            <input type="number" placeholder="0,00" step="0.01" min="0.00" name="unit_price_brutto_<?php echo $temp;?>" id="unit_price_brutto_<?php echo $temp;?>" value="<?php echo $u_price_brutto;?>" onchange="calc_unit_brutto(<?php echo $temp;?>)" style="padding:2px 2px; width:75px;"/> zł
                            </td>
                            
                            <td style="font-weight:bold; text-align:right;" name="brutto_price_line_total_disp_<?php echo $temp;?>" id="brutto_price_line_total_disp_<?php echo $temp;?>">0,00 zł</td> 
                            <input hidden="hidden" name="brutto_price_line_total_<?php echo $temp;?>" id="brutto_price_line_total_<?php echo $temp;?>" />
                            
                        </tr>
					<?php
					// display special style product that is one of delivery or special product
					}else{
					?>
                 	
                        <tr>
                            <td><?php echo $i;?>.</td>
                            <td colspan="2">
								<b><?php echo $p_name;?></b>
                                <input type="hidden" name="p_<?php echo $temp;?>" id="p_<?php echo $pid;?>" value="<?php echo $pid;?>" />
                                <hr/ style=" margin:5px 0px 2px; 0px">
                                <?php get_product_opts($oid, $pid, $temp);?>
                                <?php echo $note;?>
                            </td>
                                                     
                            <td style="background-color:#C9F7D7; font-weight:bold; text-align:center;">
								<?php echo $quant;?>
                                <input type="hidden" name="q_<?php echo $temp;?>" id="q_<?php echo $temp;?>" value="<?php echo $quant;?>" readonly="readonly"/>
                            </td>
                            
                            <td style="text-align:right;">
                            	<input type="number" placeholder="0,00" step="0.01" min="0.00"  name="unit_price_netto_<?php echo $temp;?>" id="unit_price_netto_<?php echo $temp;?>" value="<?php echo $u_price_netto;?>" onchange="calc_unit_netto(<?php echo $temp;?>)" style="padding:2px 2px; width:75px;"/> zł
                            </td>
                            
                            <td style="text-align:center;">
                            	<input type="number" placeholder="0" step="1" min="0" name="tax_<?php echo $temp;?>" id="tax_<?php echo $temp;?>" value="<?php echo $u_vat;?>" onchange="calc_vat(<?php echo $temp;?>)" style="padding:2px 2px; width:40px;" />%
                            </td>
                            
                            <td style="text-align:right;" name="tax_total_disp_<?php echo $temp;?>" id="tax_total_disp_<?php echo $temp;?>">0,00 zł</td>
                            <input hidden="hidden" name="tax_total_<?php echo $temp;?>" id="tax_total_<?php echo $temp;?>" />
                            
                            <td style="text-align:right;" name="netto_price_line_total_disp_<?php echo $temp;?>" id="netto_price_line_total_disp_<?php echo $temp;?>">0,00 zł</td>
                            <input hidden="hidden" name="netto_price_line_total_<?php echo $temp;?>" id="netto_price_line_total_<?php echo $temp;?>" />
                            
                            <td style="text-align:right;">
                            <input type="number" placeholder="0,00" step="0.01" min="0.00" name="unit_price_brutto_<?php echo $temp;?>" id="unit_price_brutto_<?php echo $temp;?>" value="<?php echo $u_price_brutto;?>" onchange="calc_unit_brutto(<?php echo $temp;?>)" style="padding:2px 2px; width:75px;"/> zł
                            </td>
                            
                            <td style="font-weight:bold; text-align:right;" name="brutto_price_line_total_disp_<?php echo $temp;?>" id="brutto_price_line_total_disp_<?php echo $temp;?>">0,00 zł</td> 
                            <input hidden="hidden" name="brutto_price_line_total_<?php echo $temp;?>" id="brutto_price_line_total_<?php echo $temp;?>" />
                            
                        </tr>
                                
					<?php
					}
				}
				?>
                <tfoot>
                <tr>
                    <td colspan="7" style="text-align:right; background-color:#E7E6E6; font-weight:bold;"><em style="float:left;" id="netto_brutto_info"></em> RAZEM WARTOŚĆ NETTO: </td>
                    <td style="text-align:right; background-color:#FFFF00; font-weight:bold;" name="total_netto_disp" id="total_netto_disp">0,00 zł</td>
                    <td style="text-align:right; font-size:10px;  background-color:#E7E6E6; font-weight:bold;">RAZEM WARTOŚC BRUTTO:</td>
                    <td style="font-weight:bold; text-align:right; background-color:#FFFF00;" name="total_brutto_disp" id="total_brutto_disp">0,00 zł</td>
                </tr>
                </tfoot>
            </tbody>
        </table>
    </div>
    <div class="order_form_note">
        <textarea style="width:100%; font-size:12px;" id="notes" name="notes">
        	<?php echo $info;?>
		</textarea>
        <script>
		CKEDITOR.replace('notes',{
			height: 350,
			width: 916
			});
		</script>
    </div>
    <div class="order_form_note_header"><p>UWAGI:</p></div>
    <div class="order_form_notes_adds">
    	<table>
            <thead>
              <tr>
                <td><b>TERMIN REALIZACJI:</b> do dnia <b><?php echo $out_date?></b></td>
                <td rowspan="5" class="stamp_holder">/pieczęć i podpis Zamawiającego/</td>
              </tr>
              <tr>
                <td style="width:70%; text-align:right;">
                <p style="text-align:left;"><b>SPOSÓB ZAPŁATY:</b></p>
                <textarea style="width:80%; font-size:12px;" id="pay" name="pay">
                <?php echo $pay;?>
                </textarea>
                <script>
                CKEDITOR.replace('pay',{
                    height: 100,
                    width: 625
                    });
                </script>
                </td>
              </tr>
              <tr>
                <td style="width:70%; text-align:right;">
                	<p style="text-align:left;"><b>DANE DO FAKTURY VAT W TYM NIP:</b></p>
                    <p style="margin:3px 0px;">Nazwa: <input type="text" name="py_name" style="padding:0px; width:80%;border:1px solid #CCC;" value="<?php echo $py_name;?>" required="required"/> <b style="color:#F00;">*</b></p>
                    <p style="margin:3px 0px;">Adres: <textarea name="py_address" style="padding:0px; width:80%; border:1px solid #CCC;" required="required"><?php echo $py_address;?></textarea> <b style="color:#F00;">*</b></p>
                    <p style="margin:3px 0px;">NIP: <input type="text" name="py_nip" style="padding:0px; width:80%; border:1px solid #CCC;" value="<?php echo $py_nip;?>" required="required"/> <b style="color:#F00;">*</b></p>
                    <p style="margin:3px 0px;">Osoba do kontaktu: <input type="text" name="py_per" style="padding:0px; width:80%; border:1px solid #CCC;" value="<?php echo $py_per;?>"/>&nbsp;&nbsp;&nbsp;</p>
                    <p style="margin:3px 0px;">Tel.: <input type="text" name="py_tel" style="padding:0px; width:80%; border:1px solid #CCC;" value="<?php echo $py_tel;?>"/>&nbsp;&nbsp;&nbsp;</p>
                    <em style="color:#F00; font-size:10px;">* - wymagane&nbsp;&nbsp;</em>
                </td>
              </tr>
              <tr>
                <td style="width:70%; text-align:right;">
                	<p style="text-align:left;"><b>DANE DO WYSYŁKI/DOSTAWY:</b></p>
                    <p style="margin:3px 0px;">Nazwa: <input type="text" name="r_name" style="padding:0px; width:80%;border:1px solid #CCC;" value="<?php echo $r_name;?>" required="required"/> <b style="color:#F00;">*</b></p>
                    <p style="margin:3px 0px;">Adres: <textarea name="r_address" style="padding:0px; width:80%; border:1px solid #CCC;" required="required"><?php echo $r_address;?></textarea> <b style="color:#F00;">*</b></p>
                    <p style="margin:3px 0px;">Osoba do kontaktu: <input type="text" name="r_per" style="padding:0px; width:80%; border:1px solid #CCC;" value="<?php echo $r_per;?>" required="required"/> <b style="color:#F00;">*</b></p>
                    <p style="margin:3px 0px;">Tel.: <input type="text" name="r_tel" style="padding:0px; width:80%; border:1px solid #CCC;" value="<?php echo $r_tel;?>" required="required"/> <b style="color:#F00;">*</b></p>
                    <em style="color:#F00; font-size:10px;">* - wymagane&nbsp;&nbsp;</em>
              	</td>
              </tr>
              <tr>
                <td style="width:70%; text-align:right;">
                <p style="text-align:left;"><b>INNE UWAGI:</b></p>
                <textarea style="width:80%; font-size:12px;" id="pay_note" name="pay_note">
                <?php echo $pay_note;?>
                </textarea>
                <script>
                CKEDITOR.replace('pay_note',{
                    height: 100,
                    width: 625
                    });
                </script>
                </td>
              </tr>
            </thead>
        </table>
    </div>
    <input type="hidden" name="action" value="save" />
    </form>
    <div class="order_form_note_footer">
    	<div class="order_form_note_prepared_by">Formularz sporządził(a): <b><?php get_preping_user($oid);?></b></div>
        <div class="back_btn"><a href="<?php echo $linkToParent; ?><?php if($oid!=""){?>?order_id=<?php echo $oid;?><?php } ?>">Wstecz</a></div>
        <div class="print_btn"><a href="javascript:void(0)" onclick="submit_order_form();">Zapisz</a></div>
        <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_order_form.php?oid=<?php echo $oid;?>" target="_blank">Drukuj</a></div>
    </div>
    <script>
	$(document).ready(function(){ start_calc_of();}) 
	</script>
    <?php
}

function order_form_without_price_v2(){
	global $wpdb;
	global $post;
	$oid = $_GET['oid'];
	@$page_action = $_POST['action'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	// get operator data
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;

	$getordersresults = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid'");
	foreach ( $getordersresults as $getordersresults ){
		$o_lead = $getordersresults->o_lead;
	}
	
	$vat = "";
	$pay = "";
	$info = "";
	$pay_note = "";
	
	$is_default = "";
	
	// check and get saved order form data
	$order_fz_results = $wpdb->get_results("SELECT * FROM mm_order_forms_default WHERE fzd_id='$oid' ORDER BY fzd_id ASC");
	foreach ( $order_fz_results as $order_fz_results ){
		@$vat = $order_fz_results->vat;
		@$pay = $order_fz_results->pay;
		@$info = $order_fz_results->info;
		@$pay_note = $order_fz_results->pay_note;
		$is_default=0;
	}
	
	if($vat==""){
		// get default order form data
		$order_fz_results = $wpdb->get_results("SELECT * FROM mm_order_forms_default WHERE fzd_id='1' ORDER BY fzd_id ASC");
		foreach ( $order_fz_results as $order_fz_results ){
			@$vat = $order_fz_results->vat;
			@$pay = $order_fz_results->pay;
			@$info = $order_fz_results->info;
			@$pay_note = $order_fz_results->pay_note;
			$is_default=1;
		}
	}
	
	
	//get basic order data
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$o_no = $order_results->o_no;
		$cid = $order_results->cid;
		$rid = $order_results->rid;
		$o_type = $order_results->o_type;
		$pyid = $order_results->pyid;
		$out_date = $order_results->out_date;
		$out_date = date("d.m.Y", $out_date);
	}
	
	// get client data for order
	$client_date_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_date_results as $client_date_results ){
		$c_name = $client_date_results->c_name;
		$c_address = preg_replace( "/[,]/", ", <br/>", $client_date_results->c_address );
		$c_nip = $client_date_results->c_nip;
		$c_per = $client_date_results->c_per;
		$c_tel = $client_date_results->c_tel;
		$c_email=$client_date_results->c_email;
	}
	
	//get recipient data for order
	$recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
	foreach ( $recipient_results as $recipient_results ){
		$rid = $recipient_results->rid;
		$r_name = $recipient_results->r_name;
		//$r_address= preg_replace( "/[\n]/", "<br/>", $recipient_results->r_address );
		$r_address= $recipient_results->r_address;
		$r_per= $recipient_results->r_per;
		$r_tel= $recipient_results->r_tel;
	}
	
	// get payers data for order check if saved
	if($pyid!="0"){
		$payers_results = $wpdb->get_results("SELECT * FROM mm_payers WHERE pyid='$pyid' LIMIT 0, 1");
		foreach ( $payers_results as $payers_results ){
			$py_name = $payers_results->py_name;
			$py_address = $payers_results->py_address;
			$py_nip = $payers_results->py_nip;
			$py_per = $payers_results->py_per;
			$py_tel = $payers_results->py_tel;
		}
	}else{
		$py_name = "";
		$py_address = "";
		$py_nip = "";
		$py_per = "";
		$py_tel = "";
	}
	
	// get saved order form basic data
	$of_date = "";
	$ofid = "";
	$calc_by = "";
	
	$of_basic_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $of_basic_results as $of_basic_results ){
		$ofid = $of_basic_results->ofid;
		$of_date = $of_basic_results->of_date;
		$calc_by = $of_basic_results->calc_by;
	}
	
	// set current order form data if not saved
	if($of_date==""){
		$of_date = date("d.m.Y");
	}else{
		$of_date = date("d.m.Y", $of_date);
	}
	
	?>
    <br/>
    <div class="order_form_header_holder">
    	<div class="order_form_logo_holder">
        	<?php 
			// change header date basde on order type
			if($o_type=="1" || $o_type=="2" || $o_type=="3" || $o_type=="4" || $o_type=="7"){ 
			?>
		   	<img src="<?php echo get_template_directory_uri();?>/img/logo_order_form.png" alt="Mentor - przyrodnicze ścieżki edukacyjne" />
            <p class="bold">Mentor sp. j. Agencja Reklamy i Dydaktyki<br/>Elżbieta i Paweł Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-18-82-542 / Telefon: 94 366 59 75<br/>e-mail: biuro@mentor-polska.pl</p>
            <?php
            }
			// header for wydawnictwo
			if($o_type=="5"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_w.png" alt="Mentor Wydawnictwo Elżbieta Majchrzak" />
            <p class="bold">Mentor Wydawnictwo Elżbieta Majchrzak</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-12-06-048 / Telefon: 94 366 59 60<br/>e-mail: wydawnictwo@mentor-polska.pl</p>
            <?php
			}
			
			// header for premium
			if($o_type=="6"){ 
			?>
            <img src="<?php echo get_template_directory_uri();?>/img/logo_order_form_p.png" alt="PREMIUM sp. z o.o." />
            <p class="bold">PREMIUM sp. z o.o.<br/>Grupa MENTOR sp.j.</p>
            <p>Przyrowo 14 B, 78-320 Połczyn-Zdrój<br/>NIP: 672-20-89-343 / Telefon: 94 366 59 60<br/>e-mail: biuro@mentorpremium.com</p>
            <?php
			}
			?>
        </div>
        <div class="order_form_client_data_holder">
            <div class="order_form_date">Przyrowo <?php echo $of_date;?></div>
            <p class="bold"><?php echo $c_name;?></p>
            <p><?php echo $c_address."<br/>"."NIP: ".$c_nip."<br/><br/>".$c_per.", tel.: ".$c_tel."<br/> e-mail: ".$c_email;?></p>
        </div>
    </div>
    <div class="order_form_order_no_holder">
    	FORMULARZ  ZAMÓWIENIA<br/>
		<?php echo $o_no;?>
    </div>
    <div class="order_form_order_data_holder">
        <table>
            <tbody>
                <tr>
                    <th style="width:20px; text-align:left;">Lp.</th>
                    <th style="width:250px;">Opis przedmiotu zamówienia</th>
                    <th style="width:100px;">Poglądowa wizualizacja</th>
                    <th style="width:30px;">Ilość</th>
                    <th style="width:100px;">Cena jednostkowa netto</th>
                    <th style="width:60px;">Stawka podatku VAT</th>
                    <th style="width:75px;">Wartość podatku VAT</th>
                    <th style="width:75px;">Wartość netto<br/>(3x4)</th>
                    <th style="width:100px;">Cena jednostkowa brutto<br/>(4+6)</th>
                    <th style="width:75px;">Wartość brutto<br/>(3x8)</th>
                </tr>
                <tr class="special">
                	<td>1</td>
                    <td>2</td>
                    <td>2a</td>
                    <td>3</td>
                    <td>4</td>
                    <td>5</td>
                    <td>6</td>
                    <td>7</td>
                    <td>8</td>
                    <td>9</td>
                </tr>
                <?php	
				// select products assigned to order			
				$i=0;
				$products_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid'");
				foreach ( $products_results as $products_results ){
					$pid = $products_results->pid;
					$quant = $products_results->quant;
					$note = $products_results->note;
					$temp = $products_results->temp;	
					$i++;	
					$p_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid'");
					foreach ($p_result as $p_result){
						$p_name = $p_result->p_name;
						$p_code = $p_result->p_code;
						$p_img = $p_result->p_img;
						$p_img_type = $p_result->p_img_type;
						$full_path = wp_get_upload_dir();
						$full_path = $full_path['baseurl'];
						$full_path = $full_path."/products/";
						$disp_img = $full_path."".$p_img;
					}
					// select order form price netto brutto and vat for product saved 
					$u_price_netto="";
					$u_price_brutto="";
					$u_vat="";
					
					$of_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' AND pid='$pid' AND temp='$temp' LIMIT 0, 1");
					foreach ($of_results as $of_results){
						$u_price_netto = $of_results->u_price_netto;
						$u_price_brutto = $of_results->u_price_brutto;
						$u_vat = $of_results->vat;
					}
					//if not saved set defaults
					if($u_vat==""){
						$u_vat=$vat;
					}
										
					if($u_price_netto==""){
						$u_price_netto="0,00";
					}
					
					if($u_price_brutto==""){
						$u_price_brutto="0,00";
					}
					
					// display normal product that is not one of delivery or special product
					if($p_code!="M-MWG" && $p_code!="M-OPG" && $p_code!="M-ODB" && $p_code!="M-WYSP" && $p_code!="M-WYS" && $p_code!="M-DOS" && $p_code!="M-DBP" && $p_code!="M-MON"){
					?>
                        <tr>
                            <td><?php echo $i;?>.</td>
                            <td>
								<em style="font-size:10px; color:#999; float:right;">(<?php echo $p_code;?>)</em><b><?php echo $p_name;?></b>
                            	<hr/ style=" margin:5px 0px 2px; 0px">
                                <?php get_product_opts($oid, $pid, $temp);?>
                                <?php echo $note;?>
                            </td>
                            <td style="text-align:center; vertical-align:middle;"><img src="<?php echo $disp_img;?>" width="100px"></td>                            
                            <td style="background-color:#C9F7D7; font-weight:bold; text-align:center;"><?php echo $quant;?></td>                            
                            <td style="text-align:right;">... zł</td>                            
                            <td style="text-align:center;"><?php echo $u_vat;?> %</td>                           
                            <td style="text-align:right;">... zł</td>                            
                            <td style="text-align:right;">... zł</td>                            
                            <td style="text-align:right;">... zł</td>                            
                            <td style="font-weight:bold; text-align:right;">... zł</td>  
                        </tr>
					<?php
					// display special style product that is one of delivery or special product
					}else{
					?>                	
                        <tr>
                            <td><?php echo $i;?>.</td>
                            <td colspan="2">
								<b><?php echo $p_name;?></b>
                                <hr/ style=" margin:5px 0px 2px; 0px">
                                <?php get_product_opts($oid, $pid, $temp);?>
                                <?php echo $note;?>
                            </td>                                                     
                            <td style="background-color:#C9F7D7; font-weight:bold; text-align:center;"><?php echo $quant;?></td>                            
                            <td style="text-align:right;"><?php echo $u_price_netto;?> zł</td>                            
                            <td style="text-align:center;"><?php echo $u_vat;?> %</td>                            
                            <td style="text-align:right;">... zł</td>                            
                            <td style="text-align:right;">... zł</td>                         
                            <td style="text-align:right;"><?php echo $u_price_brutto;?> zł</td>                            
                            <td style="font-weight:bold; text-align:right;" name="brutto_price_line_total_disp_<?php echo $temp;?>" id="brutto_price_line_total_disp_<?php echo $temp;?>">... zł</td>  
                        </tr>
                                
					<?php
					}
				}
				?>
                <tfoot>
                <tr>
                    <td colspan="7" style="text-align:right; background-color:#E7E6E6; font-weight:bold;">RAZEM WARTOŚĆ NETTO: </td>
                    <td style="text-align:right; background-color:#FFFF00; font-weight:bold;" name="total_netto_disp" id="total_netto_disp">... zł</td>
                    <td style="text-align:right; font-size:10px;  background-color:#E7E6E6; font-weight:bold;">RAZEM WARTOŚC BRUTTO:</td>
                    <td style="font-weight:bold; text-align:right; background-color:#FFFF00;" name="total_brutto_disp" id="total_brutto_disp">... zł</td>
                </tr>
                </tfoot>
            </tbody>
        </table>
    </div>
    <div class="order_form_note_disp">
        	<?php echo $info;?>
    </div>
    <div class="order_form_note_header"><p>UWAGI:</p></div>
    <div class="order_form_notes_adds">
    	<table>
            <thead>
              <tr>
                <td><b>TERMIN REALIZACJI:</b> do dnia <b><?php echo $out_date?></b></td>
                <td rowspan="5" class="stamp_holder">/pieczęć i podpis Zamawiającego/</td>
              </tr>
              <tr>
                <td style="width:70%; text-align:left;">
                <?php echo $pay;?>
                </td>
              </tr>
              <tr>
                <td style="width:70%; text-align:left;">
                	<p style="margin:1px 0px;"><b>DANE DO FAKTURY VAT W TYM NIP:</b></p>
                    <p style="margin:1px 0px;">Nazwa: <?php echo $py_name;?></p>
                    <p style="margin:1px 0px;">Adres: <?php echo $py_address;?></p>
                    <p style="margin:1px 0px;">NIP: <?php echo $py_nip;?></p>
                    <p style="margin:1px 0px;">Osoba do kontaktu: <?php echo $py_per;?></p>
                    <p style="margin:1px 0px;">Tel.: <?php echo $py_tel;?></p>
                </td>
              </tr>
              <tr>
                <td style="width:70%; text-align:left;">
                	<p style="margin:1px 0px;"><b>DANE DO WYSYŁKI/DOSTAWY:</b></p>
                    <p style="margin:1px 0px;">Nazwa: <?php echo $r_name;?></p>
                    <p style="margin:1px 0px;">Adres: <?php echo $r_address;?></p>
                    <p style="margin:1px 0px;">Osoba do kontaktu: <?php echo $r_per;?></p>
                    <p style="margin:1px 0px;">Tel.: <?php echo $r_tel;?></p>
              	</td>
              </tr>
              <tr>
                <td style="width:70%; text-align:left;">
                <p style="margin:1px 0px;"><b>INNE UWAGI:</b></p>
                <?php echo $pay_note;?>
                </td>
              </tr>
            </thead>
        </table>
    </div>
    <div class="order_form_note_footer">
    	<div class="order_form_note_prepared_by">Formularz sporządził(a): <b><?php get_preping_user($oid);?></b></div>
        <div class="back_btn"><a href="<?php echo $linkToParent; ?><?php if($oid!=""){?>?order_id=<?php echo $oid;?><?php } ?>">Wstecz</a></div>
        <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_order_form_without.php?oid=<?php echo $oid;?>" target="_blank">Drukuj</a></div>
    </div>
    <?php
}

function get_preping_user($oid){
	global $wpdb;
	$uid="";
	$order_results = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='15' AND a_vars LIKE '{ $oid;%' ORDER BY date ASC LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$uid = $order_results->uid;
		$date = $order_results->date;
	}
	
	$user_info = get_userdata($uid);
	
	if($uid==""){
		$emp_name="...";
	}else{
		$emp_name = $user_info->last_name." ".$user_info->first_name;
	}
	echo $emp_name;
}

function order_form_with_price_KSG(){
	global $wpdb;
	global $post;
	$oid = $_GET['oid'];
	@$page_action = $_POST['action'];
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$o_no = $order_results->o_no;
		$cid = $order_results->cid;
		$rid = $order_results->rid;
		$o_type = $order_results->o_type;
		$old_pyid = $order_results->pyid;
	}
	$of_date = "";
	$ofid ="";
	$of_basic_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $of_basic_results as $of_basic_results ){
		$ofid = $of_basic_results->ofid;
		$of_date = $of_basic_results->of_date;
	}
	
	
	$old_payers_results = $wpdb->get_results("SELECT * FROM mm_payers WHERE pyid='$old_pyid' LIMIT 0, 1");
	foreach ( $old_payers_results as $old_payers_results ){
		$old_py_name = $old_payers_results->py_name;
		$old_py_address = $old_payers_results->py_address;
		$old_py_nip = $old_payers_results->py_nip;
		$old_py_per = $old_payers_results->py_per;
		$old_py_tel = $old_payers_results->py_tel;
	}
	
	
	if($of_date==""){
		$of_date = date("Y-m-d");
	}else{
		$of_date = date("Y-m-d", $of_date);
	}
	
	$c_name=".........................................";
	$c_address=".........................................";
	$c_nip=".........................................";
	$c_per=".........................................";
	$c_tel=".........................................";
	
	$client_date_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_date_results as $client_date_results ){
		$c_name = $client_date_results->c_name;
		$c_address = preg_replace( "/[\n]/", "<br/>", $client_date_results->c_address );
		$c_nip = $client_date_results->c_nip;
		$c_per = $client_date_results->c_per;
		$c_tel = $client_date_results->c_tel;
	}
	
	$recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
	foreach ( $recipient_results as $recipient_results ){
		$rid = $recipient_results->rid;
		$r_name = $recipient_results->r_name;
		$r_address= preg_replace( "/[\n]/", "<br/>", $recipient_results->r_address );
		$r_per= $recipient_results->r_per;
		$r_tel= $recipient_results->r_tel;
	}
	?>
    <form action="<?php echo get_permalink();?>?oid=<?php echo $oid;?>" method="post" name="of_form" id="of_form">
    <div>
    	<div class="pickup_header">
        	<div class="pickup_logo">
            	<img src="<?php echo get_template_directory_uri();?>/img/pickup_logo.png" />
            </div>
            <div class="pickup_date_holder">
            	<div class="location_doc">Przyrowo</div>
            	<div class="location_date_doc"><input type="date" value="<?php echo $of_date;?>" name="of_date" id="of_date" readonly="readonly"/></div>
           	</div>
        </div>
        <div class="order_no_with_price">FORMULARZ<br />
		ZAMÓWIENIA<br/><em style="font-size:14px;"><?php echo $o_no;?></em><div class="order_no_with_price_subhead">formularz proszę przesłać na adres e-mail:<br />
		<u>sklep@mentor-polska.pl</u></div>
		</div>
        <div class="order_protocol_content"><br/><br/><br/><br/>
        <div class="order_fwp_customer_table">
        <table class="order_form_with_price_order_details">
        <tbody>
        <tr>
        <td>Klient / Zamawiający</td>
        <td><?php echo $c_name;?></td>
        </tr>
        <tr>
        <td>Adres</td>
        <td><?php echo $c_address;?></td>
        </tr>
        <tr>
        <td>NIP</td>
        <td><?php echo $c_nip;?></td>
        </tr>
        <tr>
        <td>Tel.</td>
        <td><?php echo $c_tel;?></td>
        </tr>
        <tr>
        <td>os. zamawiając</td>
        <td><?php echo $c_per;?></td>
        </tr>
        </tbody>
        </table>
       	</div>
        <div class="order_fwp_main_table">
            <table>
            <tbody>
            <tr>
            <td style="width:20px;">lp.</td>
            <td style="width:400px;">Produkt</td>
            <td style="width:50px;">Symbol</td>
            <td style="width:150px;">Opcje</td>
            <td style="width:50px;">Ilość</td>
            <td style="text-align:center;width:5px;">&nbsp;</td>
            <td style="width:150px;">Cena netto</td>
            <td style="width:150px;">Wartość netto</td>
            </tr>
            <?php 
			if($oid=="") {
				for($i=1; $i<=15; $i++){
				?>
                <tr>
                <td style="text-align:right;"><?php echo $i;?>.</td>
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align:right;"></td>
                <td>x</td>
                <td style="text-align:right;"> zł.</td>
                <td style="text-align:right;"> zł.</td>
                </tr>
            	<?php
				}
            }else{
				$i=0;
				$products_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid'");
				foreach ( $products_results as $products_results ){
					$pid = $products_results->pid;
					$quant = $products_results->quant;
					$temp = $products_results->temp;	
					$i++;	
					$p_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid'");
					foreach ($p_result as $p_result){
						$p_name = $p_result->p_name;
						$p_code = $p_result->p_code;
					}
					$u_price = 0.00;
					$of_results = $wpdb->get_results("SELECT * FROM mm_order_forms WHERE oid='$oid' AND pid='$pid' AND temp='$temp' LIMIT 0, 1");
					foreach ($of_results as $of_results){
						$u_price = $of_results->u_price;
					}
				?>
				<tr>
				<td style="text-align:right;"><?php echo $i;?>.</td>
				<td><?php echo $p_name;?><input type="hidden" name="p_<?php echo $temp;?>" id="p_<?php echo $pid;?>" value="<?php echo $pid;?>" readonly="readonly"/></td>
				<td><?php echo $p_code;?></td>
				<td><?php get_product_opts($oid, $pid, $temp);?></td>
				<td style="text-align:right;"><?php echo $quant;?><input type="hidden" name="q_<?php echo $temp;?>" id="q_<?php echo $temp;?>" value="<?php echo $quant;?>" readonly="readonly"/></td>
				<td>x</td>
				<td><input type="number" placeholder="0.00" step="0.01" min="0.00" name="u_price_<?php echo $temp;?>" id="u_price_<?php echo $temp;?>" value="<?php echo $u_price;?>" onchange="calc_unit(<?php echo $temp;?>)" readonly="readonly"/> zł.</td>
				<td><input type="number" placeholder="0.00" step="0.01" min="0.00" name="sub_total_price_<?php echo $temp;?>" id="sub_total_price_<?php echo $temp;?>" value="0.00"  readonly="readonly"/> zł.</td>
				</tr>
			<?php
				}
			}
			?>
            </tbody>
            </table>
        </div>
        <div>
        	<table style="width:92%;">
            	<tbody>
                	<tr>
                    	<td style="text-align:center; width:50%;">DANE PŁATNIKA</td><td style="text-align:center; width:50%;">MIEJSCE DOSTAWY</td>
                    </tr>
                    <tr>
                    	<td style="height:100px; font-size:12px; vertical-align:top;">
                            <table class="form_no_border">
                            <tbody>
                            <tr>
                            	<td style="width:120px;">Nazwa:</td><td><?php echo @$old_py_name;?></td>
                            </tr>
                            <tr>
                                <td>Adres:</td><td><?php echo @$old_py_address;?></td>
                            </tr>
                            <tr>
                                <td>NIP:</td><td><?php echo @$old_py_nip;?></td>
                            </tr>
                            <tr>
                                <td>Osoba do kontaktu:</td><td><?php echo @$old_py_per;?></td>
                            </tr>
                            <tr>
                                <td>Tel.:</td><td><?php echo @$old_py_tel;?></td>
                            </tr>
                            </tbody>
                            </table>
                        </td>
                        <td style="height:100px; font-size:12px; vertical-align:top;">
                        	<table class="form_no_border">
                            <tbody>
                            <tr>
                            	<td style="width:120px;">Nazwa:</td><td><?php echo $r_name;?></td>
                            </tr>
                            <tr>
                                <td>Adres:</td><td><?php echo $r_address;?></td>
                            </tr>
                            <tr>
                                <td>Osoba do kontaktu:</td><td><?php echo $r_per;?></td>
                            </tr>
                            <tr>
                                <td>Tel.:</td><td><?php echo $r_tel;?></td>
                            </tr>
                            <tr>
                                <td>&nbsp;</td><td>&nbsp;</td>
                            </tr>
                            </tbody>

                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p><strong class="red">Razem wartość zamówienia</strong> netto <strong id="net_total">..................................</strong>+23% Vat = <strong id="gros_total">..................................</strong>(brutto)</p>

<p><strong>SPEŁNIENIE OBOWIĄZKU INFORMACYJNEGO:</strong><br/>
Zamawiający zaznajomił się z klauzulą informacyjną dotyczącą ochrony danych osobowych, która znajduje się w siedzibie firmy bądź jest dostępna pod adresem internetowym <a href="https://mentorsklep.pl/pl/i/Polityka-prywatnosci/18">https://mentorsklep.pl/pl/i/Polityka-prywatnosci/18</a></p>
<p><strong class="red">WAŻNE:</strong><br/>
Produkty personalizowane <u>nie podlegają</u> zwrotowi. Natomiast do momentu zapłaty całości wynagrodzenia wskazanego w formularzu zamówienia, wszystkie konstrukcje i produkty stanowią własność firmy <strong>Mentor sp.j.</strong> W przypadku braku zapłaty wymaganej kwoty po okresie 7 dni od dnia wskazania w fakturze sprzedaży jako ostateczny, towar zostanie zdeinstalowany i zabrany do siedziby firmy na koszt zamawiającego. 
Po uregulowaniu w/w należności koszty odbioru z <strong>Mentor sp.j.</strong> pokrywa Zamawiający. <u>Korekty są odpłatne</u>.
</p>
	    </div>
        <input type="hidden" name="action" value="save" />
        </form>
    <div class="back_btn"><a href="<?php echo $linkToParent; ?><?php if($oid!=""){?>?order_id=<?php echo $oid;?><?php } ?>">Wstecz</a></div>
    <div class="print_btn">
    <a href="<?php echo get_template_directory_uri();?>/print_order_form.php?oid=<?php echo $oid;?>" target="_blank">Drukuj</a></div>
    <?php if($oid!=""){?>
    <script>
	$(document).ready(function(){ start_calc_of();}) 
	</script>
    <?php
	}
}

function admin_overview(){
	global $wpdb;
	?>
        <div class="production_overview_holder">
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>produkty/">
    	<div class="task_count_holder"><i class='fas fa-cube' style='font-size:80px'></i></i><em><?php count_products();?> aktywne</em></div>
        <div class="dep_name_holder">Produkty</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>opcje-produktow/">
    	<div class="task_count_holder"><i class='fas fa-sliders-h' style='font-size:80px'></i><em><?php count_options();?> aktywne</em></div>
        <div class="dep_name_holder">Opcje Produktów</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>klienci/">
    	<div class="task_count_holder"><i class='fas fa-address-card' style='font-size:80px'></i><em><?php count_clients();?> aktywnych</em></div>
       	<div class="dep_name_holder">Klienci</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>activity-log/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>fingerprint</i><em><?php log_count();?> wpisów</em></div>
       	<div class="dep_name_holder">Activity Log</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    </div>
    <?php
}

function log_count(){
	global $wpdb;
	$log_count="0";
	$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log ORDER BY id DESC");
	foreach($a_result_count as $a_result_count){
		$log_count++;
	}
	echo $log_count;
}

function products_list_view(){
	global $wpdb;
	@$action=$_GET["action"];
	@$pid_get=$_GET["pid"];
	@$del_pid=$_POST["del_pid"];
	
	if($del_pid!=""){		
		$wpdb->query("DELETE FROM mm_products WHERE pid='$del_pid'");
		$wpdb->query("DELETE FROM mm_atts_2_products WHERE pid='$del_pid'");
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '62', '$user_ID', 'pid $del_pid removed @$ipAddress', '$current_time_log')");
		?><div class="form_msg_holder">
        Produkt został usunięty.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 100);
		</script>
		<?php
	}
	if($action=="delete" && $pid_get!=null){
		$p_del_name = "";
		$p_del_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid_get'");
		foreach ( $p_del_result as $p_del_result ){
			$p_del_name = $p_del_result->p_name;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_option" id="del_option">
        	<input type="hidden" value="<?php echo $pid_get;?>" name="del_pid" />
        </form>
		<u class="red"><strong>Usuwanie Produktu:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $p_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_option_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="p_name";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowy-produkt/"><i class='fas fa-plus-circle'></i><em>Nowy Produkt</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:10px"></th>
    
    <th style="width:350px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('p_name')" title="Sortuj według: Nazwa Produktu">Nazwa Produktu</a>
        <?php 
		if($sort_by=="p_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:75px;">
    	<a href="javascript:void(0)" onclick="sort_by('p_code')" title="Sortuj według: Kod Produktu">Kod Produktu</a>
        <?php 
		if($sort_by=="p_code"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:75px;">
    	<a href="javascript:void(0)" onclick="sort_by('p_category')" title="Sortuj według: Kategoira">Kategoira</a>
        <?php 
		if($sort_by=="p_category"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:75px;">
    	<a href="javascript:void(0)" onclick="sort_by('p_date')" title="Sortuj według: Data dodania">Data dodania</a>
        <?php 
		if($sort_by=="p_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('p_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="p_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
	
		$lp_counter = 0;
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$lp_counter=0;
		}else{
			$lp_counter=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$products_result = $wpdb->get_results("SELECT * FROM mm_products ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_products ORDER BY p_name ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
	
	foreach ( $products_result as $products_result ){
		$lp_counter ++;
		$pid = $products_result->pid;
		$p_name = $products_result->p_name;
		$p_code = $products_result->p_code;
		$p_desc = desc_short($products_result->p_desc);
		$p_category = $products_result->p_category;
		$p_date = $products_result->p_date;
		$p_date = date('d.m.y H:i:s', $p_date);
		$p_status = $products_result->p_status;
		if($p_status==1){
			$p_status = "Aktywny";
		}else{
			$p_status = "Nieaktywny";
		}
		
		$opt_result = $wpdb->get_results("SELECT * FROM mm_products_category WHERE pcat_id='$p_category' LIMIT 0, 1");
		foreach ( $opt_result as $opt_result ){
			$p_category_name=$opt_result->pcat_name;
		}
		
		
	?>
    <tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>edytuj-produkt/?pid=<?php echo $pid;?>'">
    <td><?php echo $lp_counter;?></td>
    <td><?php echo $p_name;?></td>
    <td><?php echo $p_code;?></td>
    <td><?php echo @$p_category_name;?></td>
    <td><?php echo $p_date;?></td>
    <td><?php echo $p_status;?></td>
    <td style="text-align:center;"><a href="<?php echo get_permalink();?>edytuj-produkt/?pid=<?php echo $pid;?>"><i class='fas fa-edit'></i></a> | <a href="<?php echo get_permalink();?>?action=duplicate&pid=<?php echo $pid;?>"><i class='far fa-clone'></i></a> | <a href="<?php echo get_permalink();?>?action=delete&pid=<?php echo $pid;?>"><i class='far fa-trash-alt'></i></a></td>
    </tr>
	<?php
	$p_category_name = "";
	}
    ?>  
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function edit_product_view(){
	@$page_action = $_POST["action"];
	global $wpdb;
	$pid = $_GET["pid"];
	
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$user_ID = get_current_user_id();
	$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());

	
	if($page_action=="delFile"){
		$wpdb->query("UPDATE mm_products SET p_card='', p_card_type='' WHERE pid='$pid'");
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '63', '$user_ID', 'pid $pid p_card removed @$ipAddress', '$current_time_log')");
	}
	
	if($page_action=="delImg"){
		$wpdb->query("UPDATE mm_products SET p_img='', p_img_type='' WHERE pid='$pid'");
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '63', '$user_ID', 'pid $pid p_img removed @$ipAddress', '$current_time_log')");
	}
	
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["npname"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["npname"]==""){
			?><em class="red">- Nazwa produktu nie może być pusta.</em><br/><?php
			}
			//if($_POST["nopa_1"]==""){
			//?><!--<em class="red">- Min. 1 atrybut musi być dodany.</em><br/>--><?php
			//}
		}else{
			$np_name = $_POST['npname'];
			$np_desc = $_POST['npdesc'];
			$np_pcode = $_POST['nppcode'];
			@$np_card = addslashes(file_get_contents($_FILES['npcard']['tmp_name']));
			$card_src = @file_get_contents($_FILES['npcard']['tmp_name']);
			@$np_card_type = $_FILES['npcard']['type'];
			@$np_img = addslashes(file_get_contents($_FILES['npimg']['tmp_name']));
			$img_src = @file_get_contents($_FILES['npimg']['tmp_name']);
			@$np_img_type = $_POST['npimg_type'];
			$np_category = $_POST['npcategory'];
			$np_status = $_POST['npstatus'];
			$data_log_data = "";
			
			if($np_card!="" && $np_img!=""){
			
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['basedir'];
			$full_path = $full_path."/products/";
			
			$product_code = strtoupper(str_replace(" ","", $np_pcode));
			$file_name = filter_filename($np_name);
			
			$path_img = $_FILES['npimg']['name'];
			$file_ext_img = pathinfo($path_img, PATHINFO_EXTENSION);
			
			$path_card = $_FILES['npcard']['name'];
			$file_ext_card = pathinfo($path_card, PATHINFO_EXTENSION);
			
			if($product_code==""){$product_code="MEN";}
			
			$full_file_name_img = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_img;
			$full_tile_path_img = $full_path."".$full_file_name_img;
			
			$full_file_name_card = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_card;
			$full_tile_path_card = $full_path."".$full_file_name_card;
			
			@file_put_contents($full_tile_path_img, $img_src);
			@file_put_contents($full_tile_path_card, $card_src);	
				
			$wpdb->query("UPDATE mm_products SET p_name='$np_name', p_code='$np_pcode', p_card='$full_file_name_card', p_card_type='$full_path', p_img='$full_file_name_img', p_img_type='$np_img_type', p_desc='$np_desc', p_category='$np_category', p_status='$np_status' WHERE pid='$pid'");
			}elseif($np_card!="" && $np_img==""){
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['basedir'];
			$full_path = $full_path."/products/";
			
			$product_code = strtoupper(str_replace(" ","", $np_pcode));
			$file_name = filter_filename($np_name);
						
			$path_card = $_FILES['npcard']['name'];
			$file_ext_card = pathinfo($path_card, PATHINFO_EXTENSION);
			
			if($product_code==""){$product_code="MEN";}
			
			$full_file_name_card = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_card;
			$full_tile_path_card = $full_path."".$full_file_name_card;

			@file_put_contents($full_tile_path_card, $card_src);	
				
			$wpdb->query("UPDATE mm_products SET p_name='$np_name', p_code='$np_pcode', p_card='$full_file_name_card', p_card_type='$full_path', p_desc='$np_desc',p_category='$np_category', p_status='$np_status', p_img_type='$np_img_type' WHERE pid='$pid'");
			$wpdb->query("DELETE FROM mm_atts_2_products WHERE pid='$pid'");
		}elseif($np_card=="" && $np_img!=""){
			
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['basedir'];
			$full_path = $full_path."/products/";
			
			$product_code = strtoupper(str_replace(" ","", $np_pcode));
			$file_name = filter_filename($np_name);
			
			$path_img = $_FILES['npimg']['name'];
			$file_ext_img = pathinfo($path_img, PATHINFO_EXTENSION);
						
			if($product_code==""){$product_code="MEN";}
			
			$full_file_name_img = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_img;
			$full_tile_path_img = $full_path."".$full_file_name_img;
						
			@file_put_contents($full_tile_path_img, $img_src);
			
			$wpdb->query("UPDATE mm_products SET p_name='$np_name', p_code='$np_pcode', p_img='$full_file_name_img', p_img_type='$np_img_type', p_desc='$np_desc', p_category='$np_category', p_status='$np_status' WHERE pid='$pid'");
		}elseif($np_card=="" && $np_img==""){
			$wpdb->query("UPDATE mm_products SET p_name='$np_name', p_code='$np_pcode', p_desc='$np_desc', p_category='$np_category', p_status='$np_status', p_img_type='$np_img_type' WHERE pid='$pid'");
		}
			$data_log_data.="{ ".$pid."; ".$np_name."; ".$np_desc."; ".$np_pcode."; ; ".$np_card_type."; ; ".$np_img_type."; ".$np_status."; ".$np_date."; }/n";
			
			$wpdb->query("DELETE FROM mm_atts_2_products WHERE pid='$pid'");
			foreach ($_POST as $key => $value) {
				$needle = "nopa_";
				if (strpos($key,$needle) !== false) {
					$wpdb->query("INSERT INTO mm_atts_2_products (id, pid, aid) VALUES ('', '$pid', '$value')" );
					$data_log_data.="{ ".$pid."; ".$value."; }/n";
				}	
			}			
			$data_log_data.="/n";
			$wpdb->query("DELETE FROM mm_elements_2_products WHERE pid='$pid'");
			foreach($_POST as $key => $value){
				$needle1 = "p_";
				$temp = str_replace($needle1, '', $key);
				$quantity = $_POST["q_".$temp];
				if(strpos($key,$needle1) !== false){
					if($value!="" || $quantity!="0"){
						$wpdb->query("INSERT INTO mm_elements_2_products (id, pid, eid, quant) VALUES ('', '$pid', '$value', '$quantity')" );
						$data_log_data.="{ ".$pid."; ".$value."; ".$quantity."; } /n";		
					}
				}
			}
			
			$data_log_data.="/n";
			
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '63', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
			echo "Produkt został zapisany.";
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?pid=<?php echo $pid;?>";
            }, 100);
            </script>
			<?php
		}
		?></div><?php
	}
	
	$products_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid'");
	foreach ( $products_result as $products_result ){
		$pid = $products_result->pid;
		$p_name = $products_result->p_name;
		$p_code = $products_result->p_code;
		$p_desc = $products_result->p_desc;
		$p_card = $products_result->p_card;
		$p_card_type = $products_result->p_card_type;
		$p_img = $products_result->p_img;
		$p_img_type = $products_result->p_img_type;
		$p_category = $products_result->p_category;
		$full_path = wp_get_upload_dir();
		$full_path = $full_path['baseurl'];
		$full_path = $full_path."/products/";
		$disp_img = $full_path."".$p_img;
		$disp_card = $full_path."".$p_card;
		$p_status = $products_result->p_status;
	}
	?>
    <div class="epv_holder">
    	<div class="order_no"><?php echo $p_name;?></div>
        <br/>
        <h3>Dane podstawowe:</h3>
        <form action="<?php echo get_permalink();?>?pid=<?php echo $pid;?>" method="post" id="np_form" enctype="multipart/form-data">
        Nazwa produktu: <input type="text" style="width:100%" id="np_name" name="npname" value="<?php echo $p_name;?>"/><br/><br/>
        Kod produktu: <input type="text" style="width:100%" id="np_pcode" name="nppcode" value="<?php echo $p_code;?>"/><br/><br/>
        Kategoira produktu: <select style="width:100%" style="width:100%" id="np_category" name="npcategory"/>
        <?php
			npc_dropdown($p_category);
		?>
        </select><br/><br/>
        Link do wizualizacji sklepowej: <textarea style="width:100%" id="np_desc" name="npdesc"><?php echo $p_desc;?></textarea><br/><br/>
        <table >
        <tbody>
        <tr>
            <td style="width:50%;">Wizualizacja nośników zadrukowanych: </td>
            <td style="width:50%;">Wizualizacja - Rysunek techniczny: </td>
        </tr>
        <tr>
            <td style="text-align:center;"><?php if($p_card!=''){?><a href="<?php echo $disp_card;?>" target="_blank"><?php } ?><i class='far fa-file-pdf' style='font-size:60px; <?php if($p_card!=''){?> color:#1e73c8;<?php }?>' id="fileToSwap"></i><?php if($p_card!=''){?></a><?php } ?><br/><br/><input type="file" id="np_pcard" name="npcard" accept="image/*" onchange="ValidateSizePdf(this)"><a href="#" class="remove_option" onclick="clearFileInput('np_pcard')">&#10005;</a><br/><em style="font-size:9px;">rozmiar pliku max. 2MB</em>
            <?php if($p_card!=''){?><br/><a href="javascript:void(0)" onclick="delFile()">Usuń plik</a><?php }?>
            </td>
            
            <td style="text-align:center;"><?php if($p_img!=''){?><a href="<?php echo $disp_img;?>" target="_blank"><?php } ?><img id="imageToSwap" src="<?php if($p_img!=''){ echo $disp_img;}else{ echo get_template_directory_uri()."/img/0.jpg";}?>" width="100px"><?php if($p_img!=''){?></a><?php } ?><br/><br/><input type="file" id="np_img" name="npimg" accept="image/*" onchange="ValidateSizeImg(this)" value="<?php echo $disp_img;?>"><a href="#" class="remove_option" onclick="clearImageInput('np_img')">&#10005;</a><br/><em style="font-size:9px;">rozmiar pliku max. 2MB</em>
            <?php if($p_img!=''){?><br/><a href="javascript:void(0)" onclick="delImg()">Usuń plik</a><?php }?>
            </td>
        </tr>
        </tbody>
        </table>
        Numer indeksu elementów konstrukcyjnych (NIEK): <input type="text" style="width:100%" id="np_img_type" name="npimg_type" value="<?php echo $p_img_type;?>" /><br/><br/>
        Opcje:
        <table >
        <tbody>
        <tr>
            <td style="width:50%;">Dodane: </td>
            <td style="width:50%;">Dodaj nowe: </td>
        </tr>
        <tr>
            <td style="text-align:center;" id="npo_options_added">
            	<?php
				options_display($pid);
                ?>
            </td>
            <td style="text-align:center;">
            	<select style="width:200px; padding:2px;" id="np_options">
					<?php npo_dropdown();?>
                </select>
                <a href="javascript:void(0)" onclick="populate_np_options();" class="add_option">&#10010;</a>
            </td>
        </tr>
        </tbody>
        </table>
        <br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" id="np_status" name="npstatus">
        <option value="1" <?php if($p_status==1){?> selected="selected" <?php }?>>Aktywny</option>
        <option value="0" <?php if($p_status==0){?> selected="selected" <?php }?>>Nieaktywny</option>
        </select>
        </p>
        <hr />
       	<h3>Elementy konstrukcyjne:</h3>
        <table class="tg1">
        <tbody><tr>
        <th class="tg-0lax" width="80%">Element</th>
        <th class="tg-0lax">Ilość</th>
        <th class="tg-0lax">&nbsp;</th>
        <th class="tg-0lax-action">&nbsp;</th>
        </tr>
        <tr>
        <td class="tg-0lax" width="350px">
        <!--<select style="font-size:12px; padding:2px; width:95%;" name="element_selector" id="element_selector">-->
    <input type="text" list="out_list" id="outs" style="font-size:12px; padding:2px; width:95%;" onchange="pop_out_hidden()" placeholder="szukaj lub kliknij dwa razy..." autocomplete="off" />
    <datalist id="out_list">
    <option data-value="" value="">---</option>
    <?php
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE e_status='1' ORDER BY e_name ASC");
		foreach ( $e_result as $e_result ){
			$eid = $e_result->eid;
			$e_code = $e_result->e_code;
			$e_count = $e_result->e_count;
			$e_name = $e_result->e_name;
			?><option data-value="<?php echo $eid;?>" value="<?php echo $e_name." (".$e_code.")";?>"><?php echo $e_name." (".$e_code.")";?></option><?php
		}
	?>
    </datalist>
    <!--</select>-->
    <input type="hidden" name="element_selector" id="element_selector" value="" />
    <script>
	$('#outs').on('input', function(){
		var options = $('datalist')[0].options;
		for (var i=0;i<options.length;i++){
		   if (options[i].value == $(this).val()) 
			 {document.getElementById("quantity").focus();break;}
		}
	});
	</script>
        </td>
        <td class="tg-0lax" width="75px">
        <input type="number" step="1" value="0" name="element_quantity" id="element_quantity" value="0" style="padding:2px; text-align:center;" onfocus="this.value='';"/>
        </td>
        <td class="tg-0lax" id="product_options">
        </td>
        <td class="tg-0lax"><a href="javascript:void(0)" class="add_to_order" onclick="add_in_row()">&#10010;</a></td>
        </tr>
        </tbody>
        </table>
        <hr>
        <input type="hidden" id="pcounter" value="0" />
            <table class="tg" id="order_table">
            <tbody>
            <tr>
                <th class="tg-0lax" width="80%"><strong>Elementy:</strong></th>
                <th class="tg-0lax" width="125px"><strong>Ilość:</strong></th>
                <th class="tg-0lax-action">&nbsp;</th>
            </tr>
            <!-- dynamic products here -->
			<?php
            elements_display($pid);
            ?>
            </tbody>
            </table>
        <input type="hidden" value="submit" name="action" />
        </form>  
        <form action="<?php echo get_permalink();?>?pid=<?php echo $pid;?>" method="post" id="delFile">
        <input type="hidden" name="action" value="delFile"/></form>
        <form action="<?php echo get_permalink();?>?pid=<?php echo $pid;?>" method="post" id="delImg">
        <input type="hidden" name="action" value="delImg"/></form>      
		<div class="order_footer">
        <hr />
	        <!--<div class="clear_form"><a href="#" onclick="clear_np_form();">Wyczyść</a></div>-->
    	    <div class="next_step"><a href="#" onclick="submit_np_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>    
    <?php
}

function new_product_view(){
	@$page_action = $_POST["action"];
	global $wpdb;
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["npname"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["npname"]==""){
			?><em class="red">- Nazwa produktu nie może być pusta.</em><br/><?php
			}
		}else{
			$np_name = $_POST['npname'];
			$np_desc = $_POST['npdesc'];
			$np_pcode = $_POST['nppcode'];
			$np_category = $_POST['npcategory'];
			@$np_card = addslashes(file_get_contents($_FILES['npcard']['tmp_name']));
			@$np_card_type = $_FILES['npcard']['type'];
			$card_src = @file_get_contents($_FILES['npcard']['tmp_name']);
			//$np_img = $_POST['np_img'];
			@$np_img = addslashes(file_get_contents($_FILES['npimg']['tmp_name']));
			$img_src = @file_get_contents($_FILES['npimg']['tmp_name']);
			@$np_img_type = $_POST['npimg_type'];
			@$np_img_ext = $_FILES['npimg']['type'];
			//$np_cat = $_POST['npcat'];
			$np_status = $_POST['npstatus'];
			$np_date = time();
			$in_db = "";
			$in_db = $wpdb->query("SELECT pid FROM mm_products WHERE p_name='$np_name'");
			if($in_db==""){
				$current_time_log = time();
				$current_time_log = $current_time_log+3600;
				$user_ID = get_current_user_id();
				$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
				$data_log_data = "";
				
				$full_path = wp_get_upload_dir();
				$full_path = $full_path['basedir'];
				$full_path = $full_path."/products/";
				
				$product_code = strtoupper(str_replace(" ","", $np_pcode));
				$file_name = filter_filename($np_name);
				
				$path_img = $_FILES['npimg']['name'];
				$file_ext_img = pathinfo($path_img, PATHINFO_EXTENSION);
				
				$path_card = $_FILES['npcard']['name'];
				$file_ext_card = pathinfo($path_card, PATHINFO_EXTENSION);
				
				if($product_code==""){$product_code="MEN";}
				
				$full_file_name_img = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_img;
				$full_tile_path_img = $full_path."".$full_file_name_img;
				
				$full_file_name_card = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_card;
				$full_tile_path_card = $full_path."".$full_file_name_card;
				
				@file_put_contents($full_tile_path_img, $img_src);
				@file_put_contents($full_tile_path_card, $card_src);
				
				$wpdb->query("INSERT INTO mm_products (pid, p_name, p_desc, p_code, p_card, p_card_type, p_img, p_img_type, p_category, p_status, p_date) VALUES ('', '$np_name', '$np_desc', '$np_pcode', '$full_file_name_card', '$full_path', '$full_file_name_img','$np_img_type', '$np_category', '$np_status', '$np_date')"  );
				$pid_result = $wpdb->get_results("SELECT pid FROM mm_products WHERE p_name='$np_name'");
				foreach ( $pid_result as $pid_result ){
					$pid = $pid_result->pid;
				}
				
				$data_log_data.="{ ".$pid."; ".$np_name."; ".$np_desc."; ".$np_pcode."; ".$full_file_name_card."; ".$full_path."; ".$full_file_name." ; ".$full_path."; ".$np_category."; ".$np_status."; ".$np_date."; }/n";
				
				foreach ($_POST as $key => $value) {
					$needle = "nopa_";
					if (strpos($key,$needle) !== false) {
						$wpdb->query("INSERT INTO mm_atts_2_products (id, pid, aid) VALUES ('', '$pid', '$value')" );
						$data_log_data.="{ ".$pid."; ".$value."; }/n";
					}	
				}
				$data_log_data.="/n/n";
				//tutaj napraw powielajace sie p_ w postach
				foreach($_POST as $key => $value){
					$needle1 = "p_";
					$temp = str_replace($needle1, '', $key);
					$quantity = $_POST["q_".$temp];
					if(strpos($key,$needle1) !== false){
						$wpdb->query("INSERT INTO mm_elements_2_products (id, pid, eid, quant) VALUES ('', '$pid', '$value', '$quantity')" );
						$data_log_data.="{ ".$pid."; ".$value."; ".$quantity."; } /n";		
					}
				}
				
				$data_log_data.="/n";
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '61', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
				echo "Produktu został dodany.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 100);
                </script>
				<?php
			}else{
				echo "Taki Produktu istnieje już w bazie danych.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 1000);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	?>
    <div class="epv_holder">
    	<div class="order_no">Nowy Produkt</div>
        <br/>
        <h3>Dane podstawowe:</h3>
        <form action="<?php echo get_permalink();?>" method="post" id="np_form" enctype="multipart/form-data">
        Nazwa produktu: <input type="text" style="width:100%" id="np_name" name="npname"/><br/><br/>
        Kod produktu: <input type="text" style="width:100%" id="np_pcode" name="nppcode"/><br/><br/>
        Kategoira produktu: <select style="width:100%" style="width:100%" id="np_category" name="npcategory"/>
        <?php
			npc_dropdown(0);
		?>
        </select><br/><br/>
        Link do wizualizacji sklepowej: <textarea style="width:100%" id="np_desc" name="npdesc"></textarea><br/><br/>
        <table >
        <tbody>
        <tr>
            <td style="width:50%;">Wizualizacja nośników zadrukowanych: </td>
            <td style="width:50%;">Wizualizacja - Rysunek techniczny: </td>
        </tr>
        <tr>
            <td style="text-align:center;"><i class='far fa-file-pdf' style='font-size:60px;' id="fileToSwap"></i><br/><br/><input type="file" id="np_pcard" name="npcard" accept="image/*" onchange="ValidateSizePdf(this)"><a href="#" class="remove_option" onclick="clearFileInput('np_pcard')">&#10005;</a><br/><em style="font-size:9px;">rozmiar pliku max. 2MB</em></td>
            <td style="text-align:center;"><img id="imageToSwap" src="<?php echo get_template_directory_uri();?>/img/0.jpg" width="100px"><br/><br/><input type="file" id="np_img" name="npimg" accept="image/*" onchange="ValidateSizeImg(this)"><a href="#" class="remove_option" onclick="clearImageInput('np_img')">&#10005;</a><br/><em style="font-size:9px;">rozmiar pliku max. 2MB</em></td>
        </tr>
        </tbody>
        </table>
        Numer indeksu elementów konstrukcyjnych (NIEK): <input type="text" style="width:100%" id="np_img_type" name="npimg_type" /><br/><br/>
        Opcje:
        <table >
        <tbody>
        <tr>
            <td style="width:50%;">Dodane: </td>
            <td style="width:50%;">Dodaj nowe: </td>
        </tr>
        <tr>
            <td style="text-align:center;" id="npo_options_added">
            </td>
            <td style="text-align:center;">
            	<select style="width:200px; padding:2px;" id="np_options">
					<?php npo_dropdown();?>
                </select>
                <a href="javascript:void(0)" onclick="populate_np_options();" class="add_option">&#10010;</a>
            </td>
        </tr>
        </tbody>
        </table>
        <br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" id="np_status" name="npstatus">
        <option value="1">Aktywny</option>
        <option value="0">Nieaktywny</option>
        </select>
        </p>
        <hr />
       	<h3>Elementy konstrukcyjne:</h3>
        <table class="tg1">
        <tbody><tr>
        <th class="tg-0lax" width="80%">Element</th>
        <th class="tg-0lax">Ilość</th>
        <th class="tg-0lax">&nbsp;</th>
        <th class="tg-0lax-action">&nbsp;</th>
        </tr>
        <tr>
        <td class="tg-0lax" width="350px">
        <!--<select style="font-size:12px; padding:2px; width:95%;" name="element_selector" id="element_selector">-->
    <input type="text" list="out_list" id="outs" style="font-size:12px; padding:2px; width:95%;" onchange="pop_out_hidden()" placeholder="szukaj lub kliknij dwa razy..." autocomplete="off" />
    <datalist id="out_list">
    <option data-value="" value="">---</option>
    <?php
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE e_status='1' ORDER BY e_name ASC");
		foreach ( $e_result as $e_result ){
			$eid = $e_result->eid;
			$e_code = $e_result->e_code;
			$e_count = $e_result->e_count;
			$e_name = $e_result->e_name;
			?><option data-value="<?php echo $eid;?>" value="<?php echo $e_name." (".$e_code.")";?>"><?php echo $e_name." (".$e_code.")";?></option><?php
		}
	?>
    </datalist>
    <!--</select>-->
    <input type="hidden" name="element_selector" id="element_selector" value="" />
    <script>
	$('#outs').on('input', function(){
		var options = $('datalist')[0].options;
		for (var i=0;i<options.length;i++){
		   if (options[i].value == $(this).val()) 
			 {document.getElementById("quantity").focus();break;}
		}
	});
	</script>
        </td>
        <td class="tg-0lax" width="75px">
        <input type="number" step="1" value="0" name="element_quantity" id="element_quantity" value="0" style="padding:2px; text-align:center;" onfocus="this.value='';"/>
        </td>
        <td class="tg-0lax" id="product_options">
        </td>
        <td class="tg-0lax"><a href="javascript:void(0)" class="add_to_order" onclick="add_in_row()">&#10010;</a></td>
        </tr>
        </tbody>
        </table>
        <hr>
        <input type="hidden" id="pcounter" value="0">
            <form action="<?php echo get_permalink();?>" method="post" id="new_in_process">
            <table class="tg" id="order_table">
            <tbody>
            <tr>
                <th class="tg-0lax" width="80%"><strong>Elementy:</strong></th>
                <th class="tg-0lax" width="125px"><strong>Ilość:</strong></th>
                <th class="tg-0lax-action">&nbsp;</th>
            </tr>
            <!-- dynamic products here -->
            </tbody>
            </table>
        <input type="hidden" value="submit" name="action" />
        </form>
		<div class="order_footer">
        <hr />
	        <!--<div class="clear_form"><a href="#" onclick="clear_np_form();">Wyczyść</a></div>-->
    	    <div class="next_step"><a href="#" onclick="submit_np_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>    
    <?php
}

function product_options_list_view(){
	global $wpdb;
	@$action=$_GET["action"];
	@$aid_get=$_GET["aid"];
	@$del_aid=$_POST["del_aid"];
	
	if($del_aid!=""){
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '65', '$user_ID', 'aid $del_aid removed @$ipAddress', '$current_time_log')");
		$wpdb->query("DELETE FROM mm_atts_vars WHERE aid='$del_aid'");
		$wpdb->query("DELETE FROM mm_atts WHERE aid='$del_aid'");
		?><div class="form_msg_holder">
        Opcja produktu została usunięta.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 100);
		</script>
		<?php
	}
	if($action=="delete" && $aid_get!=null){
		$att_del_name = "";
		$att_del_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$aid_get'");
		foreach ( $att_del_result as $att_del_result ){
			$att_del_name = $att_del_result->att_name;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_option" id="del_option">
        	<input type="hidden" value="<?php echo $aid_get;?>" name="del_aid" />
        </form>
		<u class="red"><strong>Usuwanie Opcji Produktu:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $att_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_option_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="att_name";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowa-opcja/"><i class='fas fa-plus-circle'></i><em>Nowa Opcja</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:10px"></th>
    <th style="width:150px; text-align:left">
        <a href="javascript:void(0)" onclick="sort_by('att_name')" title="Sortuj według: Nazwa Opcji">Nazwa Opcji</a>
        <?php 
        if($sort_by=="att_name"){
            if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
        }?>
    </th>
    
    <th style="text-align:left; width:250px;">
   		<a href="javascript:void(0)" onclick="sort_by('att_name')" title="Sortuj według: Opis">Opis</a>
        <?php 
        if($sort_by=="att_name"){
            if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
        }?>
    </th>
    
    <th style="text-align:left; width:75px;">Ilość atrybutów</th>
    
    <th style="width:75px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('att_status')" title="Sortuj według: Status">Status</a>
        <?php 
        if($sort_by=="att_status"){
            if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
        }?>
    </th>
        
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <tbody>
    <?php
	
		$lp_counter = 0;
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$lp_counter=0;
		}else{
			$lp_counter=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$atts_result = $wpdb->get_results("SELECT * FROM mm_atts ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_atts ORDER BY att_name ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
	
	foreach ( $atts_result as $atts_result ){
		$lp_counter ++;
		$aid = $atts_result->aid;
		$att_name = $atts_result->att_name;
		$att_desc = $atts_result->att_desc;
		$att_status = $atts_result->att_status;
		if($att_status==1){
			$att_status = "Aktywny";
		}else{
			$att_status = "Nieaktywny";
		}
	?>
    <tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>edytuj-opcje/?aid=<?php echo $aid;?>'">
    <td><?php echo $lp_counter;?></td>
    <td><?php echo $att_name;?></td>
    <td><?php echo $att_desc;?></td>
    <td style="text-align:center;"><?php atts_coutner($aid);?></td>
    <td><?php echo $att_status;?></td>
    <td style="text-align:center;"><a href="<?php echo get_permalink();?>edytuj-opcje/?aid=<?php echo $aid;?>"><i class='fas fa-edit'></i></a> | <a href="<?php echo get_permalink();?>?action=duplicate&aid=<?php echo $aid;?>"><i class='far fa-clone'></i></a> | <a href="<?php echo get_permalink();?>?action=delete&aid=<?php echo $aid;?>"><i class='far fa-trash-alt'></i></a></td>
    </tr>
	<?php
	}
    ?>
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function edit_product_options_view(){
	$page_action = $_POST["action"];
	global $wpdb;
	$aid = $_GET["aid"];
	
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["npo_name"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["npo_name"]==""){
			?><em class="red">- Nazwa opcji nie może być pusta.</em><br/><?php
			}
			//if($_POST["nopa_1"]==""){
			//?><!--<em class="red">- Min. 1 atrybut musi być dodany.</em><br/>--><?php
			//}
		}else{
			$npo_name = $_POST['npo_name'];
			$npo_desc = $_POST['npo_desc'];
			$npo_status = $_POST['npo_status'];
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_log_data = "";
			$wpdb->query("UPDATE mm_atts SET att_name='$npo_name', att_desc='$npo_desc', att_status='$npo_status' WHERE aid='$aid'");
			$wpdb->query("DELETE FROM mm_atts_vars WHERE aid='$aid'");
			$data_log_data.="{ ".$aid."; ".$npo_name."; ".$npo_desc."; ".$npo_status."; }/n";
			foreach ($_POST as $key => $value) {
				$needle = "nopa_";
				if (strpos($key,$needle) !== false) {
					$wpdb->query("INSERT INTO mm_atts_vars (avid, aid, att_val) VALUES ('', '$aid', '$value')" );
					$data_log_data.="{ ".$aid."; ".$value."; }/n";
				}	
			}
			$data_log_data.="/n/n";
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '66', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
			echo "Opcja Produktu została zapisane.";
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?aid=<?php echo $aid;?>";
            }, 100);
            </script>
			<?php
		}
		?></div><?php
	}
	
	$att_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$aid'");
	foreach ( $att_result as $att_result ){
		$aid = $att_result->aid;
		$att_name = $att_result->att_name;
		$att_desc = $att_result->att_desc;
		$att_status = $att_result->att_status;
	}
	?>
    <div class="epv_holder">
        <form action="<?php echo get_permalink();?>?aid=<?php echo $aid;?>" method="post" id="npo_form">
    	<div class="order_no"><?php echo $att_name;?></div>
        <br/>
        Nazwa opcji: <input type="text" style="width:100%" id="npo_name" name="npo_name" value="<?php echo $att_name;?>"/><br/><br/>
        Opis: <textarea style="width:100%" id="npo_desc" name="npo_desc"><?php echo $att_desc;?></textarea><br/><br/>
        Atrybuty:
        <table >
        <tbody>
        <tr>
            <td style="width:50%;">Dodane: </td>
            <td style="width:50%;">Dodaj nowe: </td>
        </tr>
        <tr>
            <td style="text-align:center;" id="npo_options_added">
            	<?php
				atts_display($aid);
                ?>
            </td>
            <td style="text-align:center;">
            	<input type="text" style="width:200px; padding:2px;" id="npo_option" value=""/>
                <a href="javascript:void(0)" onclick="populate_npo_options(); return false;" class="add_option">&#10010;</a>
            </td>
        </tr>
        </tbody>
        </table>
        <br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" id="npo_status" name="npo_status">
        <option value="1" <?php if($att_status==1){?> selected="selected" <?php }?>>Aktywny</option>
        <option value="0" <?php if($att_status==0){?> selected="selected" <?php }?>>Nieaktywny</option>
        </select>
        <input type="hidden" value="submit" name="action" />
        </p>
		<div class="order_footer">
        <hr />
	        <!--<div class="clear_form"><a href="#" onclick="clear_npo_form();">Wyczyść</a></div>-->
    	    <div class="next_step"><a href="#" onclick="submit_npo_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
        </form>
        </div>
    </div>
    <?php
}

function new_product_options_view(){
	@$page_action = $_POST["action"];
	global $wpdb;
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if(($_POST["npo_name"]=="")||($_POST["nopa_1"]=="")){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["npo_name"]==""){
			?><em class="red">- Nazwa opcji nie może być pusta.</em><br/><?php
			}
			if(@$_POST["nopa_1"]==""){
			?><em class="red">- Min. 1 atrybut musi być dodany.</em><br/><?php
			}
		}else{
			$npo_name = $_POST['npo_name'];
			$npo_desc = $_POST['npo_desc'];
			$npo_status = $_POST['npo_status'];
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_log_data = "";
			$in_db = "";
			$in_db = $wpdb->query("SELECT aid FROM mm_atts WHERE att_name='$npo_name'");
			if($in_db==""){
				$wpdb->query("INSERT INTO mm_atts (aid, att_name, att_desc, att_status) VALUES ('', '$npo_name', '$npo_desc', '$npo_status')"  );
				$aid_result = $wpdb->get_results("SELECT aid FROM mm_atts WHERE att_name='$npo_name'");
				foreach ( $aid_result as $aid_result ){
					$aid = $aid_result->aid;
				}
				$data_log_data.="{ ".$aid."; ".$npo_name."; ".$npo_desc."; ".$npo_status."; }/n";
				foreach ($_POST as $key => $value) {
					$needle = "nopa_";
					if (strpos($key,$needle) !== false) {
						$wpdb->query("INSERT INTO mm_atts_vars (avid, aid, att_val) VALUES ('', '$aid', '$value')" );
						$data_log_data.="{ ".$aid."; ".$value."; }/n";
						//echo $aid."<-".$key."contains".$needle."<br/>";
					}	
				}
				$data_log_data.="/n/n";
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '64', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
				echo "Opcja Produktu została dodana.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 100);
                </script>
				<?php
			}else{
				echo "Taka Opcja Produktu istnieje już w bazie danych.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 5000);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	?>
    <div class="epv_holder">
    <form action="<?php echo get_permalink();?>" method="post" id="npo_form">
    	<div class="order_no">Nowa Opcja Produktu</div>
        <br/>
        Nazwa opcji: <input type="text" style="width:100%" id="npo_name" name="npo_name" /><br/><br/>
        Opis: <textarea style="width:100%" id="npo_desc" name="npo_desc"></textarea><br/><br/>
        Atrybuty:
        <table >
        <tbody>
        <tr>
            <td style="width:50%;">Dodane: </td>
            <td style="width:50%;">Dodaj nowe: </td>
        </tr>
        <tr>
            <td style="text-align:center;" id="npo_options_added">
            </td>
            <td style="text-align:center;">
            	<input type="text" style="width:200px; padding:2px;" id="npo_option" value=""/>
                <a href="javascript:void(0)" onclick="populate_npo_options(); return false;" class="add_option">&#10010;</a>
            </td>
        </tr>
        </tbody>
        </table>
        <br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" id="npo_status" name="npo_status">
        <option value="1">Aktywny</option>
        <option value="0">Nieaktywny</option>
        </select>
        <input type="hidden" value="submit" name="action" />
        </p>
		<div class="order_footer">
        <hr />
	        <!--<div class="clear_form"><a href="#" onclick="clear_npo_form(); return false;">Wyczyść</a></div>-->
    	    <div class="next_step"><a href="#" onclick="submit_npo_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
        </form>
    </div>
    <?php
}

function client_list_view(){
	global $wpdb;
	@$action=$_GET["action"];
	@$cid_get=$_GET["cid"];
	@$del_cid=$_POST["del_cid"];
	
	if($del_cid!=""){
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '68', '$user_ID', 'cid $del_cid removed @$ipAddress', '$current_time_log')");
		$wpdb->query("DELETE FROM mm_clients WHERE cid='$del_cid'");
		?><div class="form_msg_holder">
        Klient został usunięty.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 100);
		</script>
		<?php
	}
	if($action=="delete" && $cid_get!=null){
		$c_del_name = "";
		$c_del_result = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_get'");
		foreach ( $c_del_result as $c_del_result ){
			$c_del_name = $c_del_result->c_name;
			$c_del_per = $c_del_result->c_per;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_option" id="del_option">
        	<input type="hidden" value="<?php echo $cid_get;?>" name="del_cid" />
        </form>
		<u class="red"><strong>Usuwanie Klienta:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $c_del_name." - ".$c_del_per;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_option_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="c_name";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowy-klient/"><i class='fas fa-plus-circle'></i><em>Nowy Klient</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:10px"></th>
    <th style="width:250px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('c_name')" title="Sortuj według: Klient">Klient</a>
        <?php 
		if($sort_by=="c_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:250px;">
    <a href="javascript:void(0)" onclick="sort_by('c_per')" title="Sortuj według: Osoba zamawiająca">Osoba zamawiająca</a>
        <?php 
		if($sort_by=="c_per"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px;">
    <a href="javascript:void(0)" onclick="sort_by('c_date')" title="Sortuj według: Data dodania">Data dodania</a>
        <?php 
		if($sort_by=="c_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:75px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('c_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="c_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>

    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
		$lp_counter = 0;
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$lp_counter=0;
		}else{
			$lp_counter=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$customers_result  = $wpdb->get_results("SELECT * FROM mm_clients ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_clients ORDER BY c_name ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}


	foreach ( $customers_result as $customers_result ){
		$lp_counter ++;
		$cid = $customers_result->cid;
		$c_name = $customers_result->c_name;
		$c_per = $customers_result->c_per;
		$c_date = $customers_result->c_date;
		$c_date = date('d.m.y H:i:s', $c_date);
		$c_status = $customers_result->c_status;
		if($c_status==1){
			$c_status = "Aktywny";
		}else{
			$c_status = "Nieaktywny";
		}
	?>
    <tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>edytuj-klienta/?cid=<?php echo $cid;?>'">
    <td><?php echo $lp_counter;?></td>
    <td><?php echo $c_name;?></td>
    <td><?php echo $c_per;?></td>
    <td><?php echo $c_date;?></td>
    <td><?php echo $c_status;?></td>
    <td style="text-align:center;"><a href="<?php echo get_permalink();?>edytuj-klienta/?cid=<?php echo $cid;?>"><i class='fas fa-edit'></i></a> | <a href="<?php echo get_permalink();?>?action=duplicate&cid=<?php echo $cid;?>"><i class='far fa-clone'></i></a> | <a href="<?php echo get_permalink();?>?action=delete&cid=<?php echo $cid;?>"><i class='far fa-trash-alt'></i></a></td>
    </tr>
	<?php
	}
    ?>  
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function client_list_view_KSG(){
	global $wpdb;
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="c_name";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:10px"></th>
    <th style="width:250px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('c_name')" title="Sortuj według: Klient">Klient</a>
        <?php 
		if($sort_by=="c_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:250px;">
    <a href="javascript:void(0)" onclick="sort_by('c_per')" title="Sortuj według: Osoba zamawiająca">Osoba zamawiająca</a>
        <?php 
		if($sort_by=="c_per"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px;">
    <a href="javascript:void(0)" onclick="sort_by('c_date')" title="Sortuj według: Data dodania">Data dodania</a>
        <?php 
		if($sort_by=="c_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:75px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('c_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="c_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>

    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
	$lp_counter = 0;
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$lp_counter=0;
		}else{
			$lp_counter=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$customers_result  = $wpdb->get_results("SELECT * FROM mm_clients ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_clients ORDER BY c_name ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}


	foreach ( $customers_result as $customers_result ){
		$lp_counter ++;
		$cid = $customers_result->cid;
		$c_name = $customers_result->c_name;
		$c_per = $customers_result->c_per;
		$c_date = $customers_result->c_date;
		$c_date = date('d.m.y H:i:s', $c_date);
		$c_status = $customers_result->c_status;
		if($c_status==1){
			$c_status = "Aktywny";
		}else{
			$c_status = "Nieaktywny";
		}
	?>
    <tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-klienta/?cid=<?php echo $cid;?>'">
    <td><?php echo $lp_counter;?></td>
    <td><?php echo $c_name;?></td>
    <td><?php echo $c_per;?></td>
    <td><?php echo $c_date;?></td>
    <td><?php echo $c_status;?></td>
    <td style="text-align:center;"><a href="<?php echo get_permalink();?>detale-klienta/?cid=<?php echo $cid;?>"><i class='far fa-eye'></i></a></td>
    </tr>
	<?php
	}
    ?>  
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function payer_list_view_KSG(){
	global $wpdb;
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="py_nip";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	?>
    
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:10px"></th>
    
    <th style="width:50px; text-align:left">
    <a href="javascript:void(0)" onclick="sort_by('py_nip')" title="Sortuj według: NIP">NIP</a>
        <?php 
		if($sort_by=="py_nip"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>    
    </th>

	<th style="width:200px; text-align:left">
    <a href="javascript:void(0)" onclick="sort_by('py_name')" title="Sortuj według: Płatnik">Płatnik</a>
        <?php 
		if($sort_by=="py_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:100px;">
    <a href="javascript:void(0)" onclick="sort_by('py_per')" title="Sortuj według: Osoba do kontaktu">Osoba do kontaktu</a>
        <?php 
		if($sort_by=="py_per"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:150px;">
    <a href="javascript:void(0)" onclick="sort_by('py_tel')" title="Sortuj według: Tel.">Tel.</a>
        <?php 
		if($sort_by=="py_tel"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>

    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
	
	$lp_counter = 0;
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$lp_counter=0;
		}else{
			$lp_counter=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$customers_result  = $wpdb->get_results("SELECT * FROM mm_payers ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_payers ORDER BY py_name ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
	
	foreach ( $customers_result as $customers_result ){
		$lp_counter ++;
		$pyid = $customers_result->pyid;
		$py_name = $customers_result->py_name;
		$py_per = $customers_result->py_per;
		$py_nip = $customers_result->py_nip;
		$py_tel = $customers_result->py_tel;
	?>
    <tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-platnika/?pyid=<?php echo $pyid;?>'">
    <td><?php echo $lp_counter;?></td>
    <td><?php echo $py_nip;?></td>
    <td><?php echo $py_name;?></td>
    <td><?php echo $py_per;?></td>
    <td><?php echo $py_tel;?></td>
    <td style="text-align:center;"><a href="<?php echo get_permalink();?>detale-platnika/?pyid=<?php echo $pyid;?>"><i class='far fa-eye'></i></a></td>
    </tr>
	<?php
	}
    ?>  
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function recipients_list_view_KSG(){
	global $wpdb;
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="r_name";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:10px"></th>
    
    <th style="width:200px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('r_name')" title="Sortuj według: Odbiorca">Odbiorca</a>
        <?php 
		if($sort_by=="r_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
	<th style="text-align:left; width:100px;">
    	<a href="javascript:void(0)" onclick="sort_by('r_per')" title="Sortuj według: Osoba do kontaktu">Osoba do kontaktu</a>
        <?php 
		if($sort_by=="r_per"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:left; width:150px;">
    	<a href="javascript:void(0)" onclick="sort_by('r_tel')" title="Sortuj według: Tel.">Tel.</a>
        <?php 
		if($sort_by=="r_tel"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>

    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
		$lp_counter = 0;
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$lp_counter=0;
		}else{
			$lp_counter=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$customers_result  = $wpdb->get_results("SELECT * FROM mm_recipients ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_recipients ORDER BY r_name ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
	
	foreach ( $customers_result as $customers_result ){
		$lp_counter ++;
		$rid = $customers_result->rid;
		$r_name = $customers_result->r_name;
		$r_per = $customers_result->r_per;
		$r_tel = $customers_result->r_tel;
	?>
    <tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-odbiorcy/?rid=<?php echo $rid;?>'">
    <td><?php echo $lp_counter;?></td>
    <td><?php echo $r_name;?></td>
    <td><?php echo $r_per;?></td>
    <td><?php echo $r_tel;?></td>
    <td style="text-align:center;"><a href="<?php echo get_permalink();?>detale-odbiorcy/?rid=<?php echo $rid;?>"><i class='far fa-eye'></i></a></td>
    </tr>
	<?php
	}
    ?>  
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function edit_client_view(){
	@$page_action = $_POST["action"];
	global $wpdb;
	$cid = $_GET["cid"];
	
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["nc_name"]=="" || $_POST["nc_address"]=="" || $_POST["nc_per"]=="" || $_POST["nc_tel"]=="" || $_POST["nc_email"]=="" || !filter_var($_POST["nc_email"], FILTER_VALIDATE_EMAIL)){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["nc_name"]==""){
				?><em class="red">- Klient/Zamawiający nie może być pusty.</em><br/><?php
			}
			
			if($_POST["nc_address"]==""){
				?><em class="red">- Adres nie może być pusty.</em><br/><?php
			}
			
			if($_POST["nc_per"]==""){
				?><em class="red">- Osoba zamawiająca nie może być pusta.</em><br/><?php
			}
			
			if($_POST["nc_tel"]==""){
				?><em class="red">- Tel. kontaktowy nie może być pusty.</em><br/><?php
			}
			
			if($_POST["nc_email"]==""){
				?><em class="red">- E-mail nie może być pusty.</em><br/><?php
			}
			
			if (!filter_var($_POST["nc_email"], FILTER_VALIDATE_EMAIL) && $_POST["nc_email"]!="") {
				?><em class="red">- Format e-mail nieprawidłowy.</em><br/><?php
			}
		}else{
			$nc_name = $_POST['nc_name'];
			$nc_address = $_POST['nc_address'];
			$nc_nip = $_POST['nc_nip'];
			$nc_per = $_POST['nc_per'];
			$nc_tel = $_POST['nc_tel'];
			$nc_email = $_POST['nc_email'];
			$nc_status = $_POST['nc_status'];
			
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_log_data = "";

			$wpdb->query("UPDATE mm_clients SET c_name='$nc_name', c_address='$nc_address', c_nip='$nc_nip',  c_per='$nc_per', c_tel='$nc_tel', c_email='$nc_email', c_status='$nc_status' WHERE cid='$cid'");	
			
			$data_log_data.="{ ".$cid." ".$nc_name."; /n".$nc_address."; /n".$nc_nip."; /n".$nc_per."; /n".$nc_tel."; /n".$nc_email."; /n".$nc_status."; }/n";
			
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '67', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
			echo "Klient został zapisany.";
			?>
			<script>
            window.setTimeout(function(){
            window.location.href = "<?php echo get_permalink();?>?cid=<?php echo $cid;?>";
            }, 100);
            </script>
			<?php
		}
		?></div><?php
	}
	
	$c_result = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid'");
	foreach ( $c_result as $c_result ){
		$cid = $c_result->cid;
		$c_name = $c_result->c_name;
		$c_address = $c_result->c_address;
		$c_nip = $c_result->c_nip;
		$c_per = $c_result->c_per;
		$c_tel = $c_result->c_tel;
		$c_email = $c_result->c_email;
		$c_status = $c_result->c_status;
	}
	?>
    <div class="epv_holder">
    	<div class="order_no"><?php echo $c_name;?></div>
        <br/>
        <form action="<?php echo get_permalink();?>?cid=<?php echo $cid;?>" method="post" id="nc_form">
        Klient/Zamawiający: <input type="text" style="width:100%"/ name="nc_name" id="nc_name" value="<?php echo $c_name;?>"><br/><br/>
        Adres: <textarea style="width:100%" name="nc_address" id="nc_address"><?php echo $c_address;?></textarea><br/><br/>
        Nr NIP: <input type="text" style="width:100%" name="nc_nip" id="nc_nip" value="<?php echo $c_nip;?>"/>
        Osoba zamawiająca: <input type="text" style="width:100%" name="nc_per" id="nc_per" value="<?php echo $c_per;?>"/>
       	Tel. kontaktowy: <input type="text" style="width:100%" name="nc_tel" id="nc_tel" value="<?php echo $c_tel;?>"/>
        E-mail: <input type="email" style="width:100%" name="nc_email" id="nc_email" value="<?php echo $c_email;?>"/>
        <br/>
        <br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" name="nc_status" id="nc_status">
            <option value="1" <?php if($c_status==1){?> selected="selected" <?php }?>>Aktywny</option>
            <option value="0" <?php if($c_status==0){?> selected="selected" <?php }?>>Nieaktywny</option>
        </select>
        <input type="hidden" value="submit" name="action" />
        </form>
        </p>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="#" onclick="clear_nc_form();">Wyczyść</a></div>
    	    <div class="next_step"><a href="#" onclick="submit_nc_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function detail_client_view(){
	global $wpdb;
	global $post;
	$cid = $_GET["cid"];	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	if($cid==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
		
	$c_result = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid'");
	foreach ( $c_result as $c_result ){
		$cid = $c_result->cid;
		$c_name = $c_result->c_name;
		$c_address = $c_result->c_address;
		$c_nip = $c_result->c_nip;
		$c_per = $c_result->c_per;
		$c_tel = $c_result->c_tel;
		$c_email = $c_result->c_email;
		$c_status = $c_result->c_status;
	}
	?>
    <div class="order_no"><?php echo $c_name;?></div><br />
    <div class="epv_holder">
    	<table>
        	<tbody>
            	<tr>
                	<td style="width:150px;">Klient/Zamawiający:</td><td><?php echo $c_name;?></td>
                </tr>
                <tr>
                    <td>Adres:</td><td><?php echo $c_address;?></td>
                </tr>
                <tr>
                    <td>Nr NIP:</td><td><?php echo $c_nip;?></td>
                </tr>
                <tr>
                    <td>Osoba zamawiająca:</td><td><?php echo $c_per;?></td>
                </tr>
                <tr>
                    <td>Tel. kontaktowy:</td><td><?php echo $c_tel;?></td>
                </tr>
                <tr>
                    <td>E-mail:</td><td><?php echo $c_email;?></td>
                </tr>
                <tr>
                    <td>Status:</td><td><?php if($c_status==1){?>Aktywny<?php }?>
           			<?php if($c_status==0){?>Nieaktywny<?php }?></td>
                </tr>
            </tbody>
        </table>
		<div class="order_footer">
        <hr />
        <p style="text-align:left;">Zamówienia klienta:</p>
        <?php get_clients_orders($cid);?>
        </div>
    </div>
    <?php
}


function detail_payer_view(){
	global $wpdb;
	global $post;
	$pyid = $_GET["pyid"];	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	if($pyid==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
		
	$c_result = $wpdb->get_results("SELECT * FROM mm_payers WHERE pyid='$pyid'");
	foreach ( $c_result as $c_result ){
		$pyid = $c_result->pyid;
		$py_name = $c_result->py_name;
		$py_address = $c_result->py_address;
		$py_nip = $c_result->py_nip;
		$py_per = $c_result->py_per;
		$py_tel = $c_result->py_tel;
	}
	?>
    <div class="order_no"><?php echo $py_name;?></div><br />
    <div class="epv_holder">
    	<table>
        	<tbody>
            	<tr>
                	<td style="width:150px;">Płatnik:</td><td><?php echo $py_name;?></td>
                </tr>
                <tr>
                    <td>Adres:</td><td><?php echo $py_address;?></td>
                </tr>
                <tr>
                    <td>Nr NIP:</td><td><?php echo $py_nip;?></td>
                </tr>
                <tr>
                    <td>Osoba do kontaktu:</td><td><?php echo $py_per;?></td>
                </tr>
                <tr>
                    <td>Tel. kontaktowy:</td><td><?php echo $py_tel;?></td>
                </tr>
            </tbody>
        </table>
		<div class="order_footer">
        <hr />
        <p style="text-align:left;">Zamówienia płatnika:</p>
        <?php get_payers_orders($pyid);?>
        </div>
    </div>
    <?php
}

function detail_recipient_view(){
	global $wpdb;
	global $post;
	$rid = $_GET["rid"];	
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	if($rid==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
		
	$c_result = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid'");
	foreach ( $c_result as $c_result ){
		$rid = $c_result->rid;
		$r_name = $c_result->r_name;
		$r_address = $c_result->r_address;
		$r_per = $c_result->r_per;
		$r_tel = $c_result->r_tel;
	}
	?>
    <div class="order_no"><?php echo $r_name;?></div><br />
    <div class="epv_holder">
    	<table>
        	<tbody>
            	<tr>
                	<td style="width:150px;">Odbiorca:</td><td><?php echo $r_name;?></td>
                </tr>
                <tr>
                    <td>Adres:</td><td><?php echo $r_address;?></td>
                </tr>
                <tr>
                    <td>Osoba do kontaktu:</td><td><?php echo $r_per;?></td>
                </tr>
                <tr>
                    <td>Tel. kontaktowy:</td><td><?php echo $r_tel;?></td>
                </tr>
            </tbody>
        </table>
		<div class="order_footer">
        <hr />
        <p style="text-align:left;">Zamówienia powiązane z odbiorcą:</p>
        <?php get_recipient_orders($rid);?>
        </div>
    </div>
    <?php
}

function new_client_view(){
	@$page_action = $_POST["action"];
	global $wpdb;
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["nc_name"]=="" || $_POST["nc_address"]=="" || $_POST["nc_per"]=="" || $_POST["nc_tel"]=="" || $_POST["nc_email"]=="" || !filter_var($_POST["nc_email"], FILTER_VALIDATE_EMAIL)){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["nc_name"]==""){
				?><em class="red">- Klient/Zamawiający nie może być pusty.</em><br/><?php
			}
			
			if($_POST["nc_address"]==""){
				?><em class="red">- Adres nie może być pusty.</em><br/><?php
			}
			
			if($_POST["nc_per"]==""){
				?><em class="red">- Osoba zamawiająca nie może być pusta.</em><br/><?php
			}
			
			if($_POST["nc_tel"]==""){
				?><em class="red">- Tel. kontaktowy nie może być pusty.</em><br/><?php
			}
			
			if($_POST["nc_email"]==""){
				?><em class="red">- E-mail nie może być pusty.</em><br/><?php
			}
			
			if (!filter_var($_POST["nc_email"], FILTER_VALIDATE_EMAIL) && $_POST["nc_email"]!="") {
				?><em class="red">- Format e-mail nieprawidłowy.</em><br/><?php
			}
		}else{
			$nc_name = $_POST['nc_name'];
			$nc_address = $_POST['nc_address'];
			$nc_nip = $_POST['nc_nip'];
			$nc_per = $_POST['nc_per'];
			$nc_tel = $_POST['nc_tel'];
			$nc_email = $_POST['nc_email'];
			$nc_status = $_POST['nc_status'];
			$nc_date = time();
			$in_db = "";
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_log_data = "";
			$in_db = $wpdb->query("SELECT cid FROM mm_clients WHERE c_name='$nc_name' AND c_address='$nc_address' AND c_nip='$nc_nip'");
			if($in_db==""){
				$wpdb->query("INSERT INTO mm_clients (cid, c_name, c_address, c_nip, c_per, c_tel, c_email, c_status, c_date) VALUES ('', '$nc_name', '$nc_address', '$nc_nip', '$nc_per', '$nc_tel', '$nc_email', '$nc_status', '$nc_date')"  );
				$data_log_data.="{ ".$nc_name."; /n".$nc_address."; /n".$nc_nip."; /n".$nc_per."; /n".$nc_tel."; /n".$nc_email."; /n".$nc_status."; /n".$nc_date."; }/n";
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '12', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
				echo "Klient został dodany.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 100);
                </script>
				<?php
			}else{
				echo "Taki klient istnieje już w bazie danych.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 5000);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	?>
    <div class="epv_holder">
    	<div class="order_no">Nowy Klient</div>
        <br/>
        <form action="<?php echo get_permalink();?>" method="post" id="nc_form">
        Klient/Zamawiający: <input type="text" style="width:100%"/ name="nc_name" id="nc_name"><br/><br/>
        Adres: <textarea style="width:100%" name="nc_address" id="nc_address"></textarea><br/><br/>
        Nr NIP: <input type="text" style="width:100%" name="nc_nip" id="nc_nip"/>
        Osoba zamawiająca: <input type="text" style="width:100%" name="nc_per" id="nc_per"/>
       	Tel. kontaktowy: <input type="text" style="width:100%" name="nc_tel" id="nc_tel"/>
        E-mail: <input type="email" style="width:100%" name="nc_email" id="nc_email"/>
        <br/>
        <br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" name="nc_status" id="nc_status">
        	<option value="1">Aktywny</option>
        	<option value="0">Nieaktywny</option>
        </select>
        <input type="hidden" value="submit" name="action" />
        </form>
        </p>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="#" onclick="clear_nc_form();">Wyczyść</a></div>
    	    <div class="next_step"><a href="#" onclick="submit_nc_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function storage_overview(){
	global $wpdb;
	?>
        <div class="production_overview_holder">
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>zamowienia/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>dvr</i></i><em><?php count_mag_orders();?> zew. / <?php count_mag_internal_orders();?> zew.</em></div>
        <div class="dep_name_holder">Magazyn</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>   
        
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>elementy/">
    	<div class="task_count_holder"><i class='fas fa-cube' style='font-size:80px'></i></i><em><?php count_elements();?> aktywne</em></div>
        <div class="dep_name_holder">Elementy</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>narzedzia/">
    	<div class="task_count_holder"><i class='fas fa-screwdriver' style='font-size:80px'></i></i><em><?php count_tools();?> aktywne</em></div>
        <div class="dep_name_holder">Narzędzia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    <br/>    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>przyjecia/">
    	<div class="task_count_holder"><i class='fas fa-sign-in-alt' style='font-size:80px'></i><em><?php count_ins();?> elementów przyjętych</em></div>
       	<div class="dep_name_holder">Przyjęcia</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>wydania/">
    	<div class="task_count_holder"><i class='fas fa-sign-out-alt' style='font-size:80px'></i><em><?php count_outs();?> elementów wydanych</em></div>
        <div class="dep_name_holder">Wydania</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    </div>
    <?php
}


function home_storage_overview(){
	global $wpdb;
	?>
        <div class="production_overview_holder">
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>magazyn/zamowienia/">
    	<div class="task_count_holder"><i class='material-icons' style='font-size:80px'>folder</i></i><em><?php count_mag_orders();?> obsługiwanych</em></div>
        <div class="dep_name_holder">Zamówienia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>   
        
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>magazyn/elementy/">
    	<div class="task_count_holder"><i class='fas fa-cube' style='font-size:80px'></i></i><em><?php count_elements();?> aktywne</em></div>
        <div class="dep_name_holder">Elementy</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    <div class="home_overview_holder">
    	<a href="<?php echo get_permalink();?>magazyn/narzedzia/">
    	<div class="task_count_holder"><i class='fas fa-screwdriver' style='font-size:80px'></i></i><em><?php count_tools();?> aktywne</em></div>
        <div class="dep_name_holder">Narzędzia</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    <br/> 
        
    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>magazyn/przyjecia/">
    	<div class="task_count_holder"><i class='fas fa-sign-in-alt' style='font-size:80px'></i><em><?php count_ins();?> elementów przyjętych</em></div>
       	<div class="dep_name_holder">Przyjęcia</div>
       	<div class="view_holder">&#10140;</div>
        </a>
    </div>

    <div class="home_overview_holder">
	    <a href="<?php echo get_permalink();?>magazyn/wydania/">
    	<div class="task_count_holder"><i class='fas fa-sign-out-alt' style='font-size:80px'></i><em><?php count_outs();?> elementów wydanych</em></div>
        <div class="dep_name_holder">Wydania</div>
        <div class="view_holder">&#10140;</div>
        </a>
    </div>
    
    </div>
    <?php
}

function storage_elements_list(){
	global $wpdb;
	@$action=$_GET["action"];
	@$eid_get=$_GET["eid"];
	@$del_eid=$_POST["del_eid"];
	@$action_print=$_POST["action"];
	@$print_elements=$_POST["print_elements"];
	
	if($del_eid!=""){		
		$wpdb->query("DELETE FROM mm_storage_elements WHERE eid='$del_eid'");
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '48', '$user_ID', 'eid $del_eid @$ipAddress', '$current_time_log')");
		?><div class="form_msg_holder">
        Element został usunięty.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 5000);
		</script>
		<?php
	}
	if($action=="delete" && $eid_get!=null){
		$e_del_name = "";
		$e_del_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_get'");
		foreach ( $e_del_result as $e_del_result ){
			$e_del_code = $e_del_result->e_code;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_order" id="del_order">
        	<input type="hidden" value="<?php echo $eid_get;?>" name="del_eid" />
        </form>
		<u class="red"><strong>Usuwanie Elementu:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $e_del_code;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_order_form()" class="del_confrim">Tak</a>
		</div><?php
	}
		
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="eid";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowy-element"><i class='fas fa-plus-circle'></i><em>Nowy Element</em></a></div>    
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:20px"></th>    
    <th style="width:50px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('eid')" title="Sortuj według: Kod">Kod</a>
        <?php 
		if($sort_by=="eid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:400px; text-align:left">
     <a href="javascript:void(0)" onclick="sort_by('e_name')" title="Sortuj według: Nazwa">Nazwa</a>
        <?php 
		if($sort_by=="e_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px; text-align:left">
     <a href="javascript:void(0)" onclick="sort_by('e_cat')" title="Sortuj według: Kategoria">Kategoria</a>
        <?php 
		if($sort_by=="e_cat"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="text-align:center; width:200px;">
    <a href="javascript:void(0)" onclick="sort_by('e_count')" title="Sortuj według: Stan magazynowy">Stan magazynowy</a>
        <?php 
		if($sort_by=="e_count"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:75px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('e_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="e_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:50px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    <th>
    </form>
    <form action="<?php echo get_template_directory_uri();?>/print_storage_elements.php" id="print_out_selected" method="post" target="_blank">
   	<input type="checkbox" onclick="toggle_print(this)" />
    </th>
    </tr>
    </thead>  
    <tbody>
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_storage_elements ORDER BY eid ASC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
	
			
		$count_style = 'font-weight:bold; color:';
		
		foreach ( $e_result as $e_result ){
			$eid = $e_result->eid;
			$e_code = $e_result->e_code;
			$e_name = $e_result->e_name;
			$e_cat = $e_result->e_cat;
			$e_count = $e_result->e_count;
			$e_limit = $e_result->e_limit;
			$e_status = $e_result->e_status;
			if($e_status=="1"){
				$e_status="Aktywny";
			}else{
				$e_status="Nieaktywny";
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_id = $ecats_result->ecat_id;
				$ecat_name = $ecats_result->ecat_name;
			}
			
			if($e_count<=$e_limit && $e_count>0){
				$count_style = $count_style." orange;";
			}elseif($e_count<=0){
				$count_style = $count_style." red;";
			}else{
				$count_style = $count_style." green;";
			}
			$o_count++;
			?>
			<tr> 
                <td style="text-align:right;" style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-elementu/?eid=<?php echo $eid;?>'"><?php echo $o_count;?>.</td>
                <td style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-elementu/?eid=<?php echo $eid;?>'"><?php echo $e_code;?></td>
                <td style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-elementu/?eid=<?php echo $eid;?>'"><?php echo $e_name?></td>
                <td style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-elementu/?eid=<?php echo $eid;?>'"><?php echo $ecat_name;?></td>
                <td style="text-align:center;<?php echo $count_style;?>"><?php echo $e_count;?></td>
                <td style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-elementu/?eid=<?php echo $eid;?>'"><?php echo $e_status;?></td>
                <td><a href="<?php echo get_permalink();?>detale-elementu/?eid=<?php echo $eid;?>"><i class="far fa-eye"></i></a>&nbsp;<a href="<?php echo get_permalink();?>edytuj-element/?eid=<?php echo $eid;?>"><i class='fas fa-edit'></i></a>&nbsp;<a href="<?php echo get_permalink();?>?action=delete&eid=<?php echo $eid;?>"><i class="far fa-trash-alt"></i></a></td>
            <td>
            <input type="checkbox" name="print_elements[]" value="<?php echo $eid;?>" id="print_element" />
            </td>
			</tr>  
			<?php
			$count_style = 'font-weight:bold; color:';
		}
		?>
        <input type="hidden" name="action" value="print_selected" />
    </form>    
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    <!-- <?php echo get_template_directory_uri();?>/print_storage_elements.php-->
    <div class="print_elem_btn"><a href="javascript:void(0)" onclick="submit_print_slected_form()">Drukuj zaznaczone</a></div>
    <?php
}

function storage_ins_list(){
	global $wpdb;
	@$action=$_GET["action"];
	@$inid_get=$_GET["in_id"];
	@$del_eid=$_POST["del_in_id"];
	$log_data="";
	if($del_eid!=""){		
		$wpdb->query("DELETE FROM mm_storage_ins WHERE in_id='$del_eid'");
		$e_counts_result = $wpdb->get_results("SELECT * FROM mm_elements_2_ins WHERE in_id='$del_eid' ORDER BY id DESC");
		foreach ( $e_counts_result as $e_counts_result ){
			$eid=$e_counts_result->eid;	
			$delta=$e_counts_result->delta;		
			$wpdb->query("UPDATE mm_storage_elements SET e_count=e_count-'$delta' WHERE eid='$eid'");
			$log_data.="{ ".$eid."; ".$delta."; }/n";
		}
		
		$wpdb->query("DELETE FROM mm_elements_2_ins WHERE in_id='$del_eid'");
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$data_final_log="";
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '42', '$user_ID', 'in_id $del_eid /n/n $log_data @$ipAddress', '$current_time_log')");
		?><div class="form_msg_holder">
        Zamówienie zostało usunięte.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 1000);
		</script>
		<?php
	}
	if($action=="delete" && $inid_get!=null){
		$e_del_name = "";
		$e_del_result = $wpdb->get_results("SELECT * FROM mm_storage_ins WHERE in_id='$inid_get'");
		foreach ( $e_del_result as $e_del_result ){
			$in_del_name = $e_del_result->in_name;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_order" id="del_order">
        	<input type="hidden" value="<?php echo $inid_get;?>" name="del_in_id" />
        </form>
		<u class="red"><strong>Usuwanie Elementu:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $in_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_order_form()" class="del_confrim">Tak</a>
		</div><?php
	}
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="in_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?> 
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowe-przyjecie"><i class='fas fa-plus-circle'></i><em>Nowe Przyjęcie</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('in_name')" title="Sortuj według: Identyfikator Przyjęcia">Identyfikator Przyjęcia</a>
        <?php 
		if($sort_by=="in_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:300px; text-align:left">
    <a href="javascript:void(0)" onclick="sort_by('in_note')" title="Sortuj według: Opis">Opis</a>
        <?php 
		if($sort_by=="in_note"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px;">Ilość</th>
    <th style="width:200px;">
    <a href="javascript:void(0)" onclick="sort_by('in_from')" title="Sortuj według: Od">Od</a>
        <?php 
		if($sort_by=="in_from"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data">Data</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$last_inid_result = $wpdb->get_results("SELECT * FROM mm_storage_ins ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_storage_ins ORDER BY in_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $last_inid_result as $last_inid_result ){
			$in_id = $last_inid_result->in_id;
			$in_name = $last_inid_result->in_name;
			$in_from = $last_inid_result->in_from;
			$in_note = $last_inid_result->in_note;
			@$in_date = date("d.m.Y - H:i", $last_inid_result->in_date);
			$o_count++;
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-przyjecia/?in_id=<?php echo $in_id;?>'">
                <td style="text-align:right;"><?php echo $o_count;?>.</td>
                <td><?php echo $in_name;?></td>
                <td><?php echo $in_note;?></td>
                <td><?php echo count_in_elements($in_id);?></td>
                <td><?php echo $in_from;?></td>
                <td><?php echo $in_date;?></td>
                <td><a href="<?php echo get_permalink();?>detale-przyjecia/?in_id=<?php echo $in_id;?>"><i class="far fa-eye"></i></a>&nbsp;&nbsp;&nbsp;<a href="<?php echo get_permalink();?>?action=delete&in_id=<?php echo $in_id;?>"><i class="far fa-trash-alt"></i></a></td>
			</tr>   
			<?php
		}
		?>
   
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function storage_outs_list(){
	global $wpdb;
	@$action=$_GET["action"];
	@$inid_get=$_GET["out_id"];
	@$del_eid=$_POST["del_in_id"];
	$log_data = "";
	if($del_eid!=""){	
		$wpdb->query("DELETE FROM mm_storage_outs WHERE out_id='$del_eid'");
		$e_counts_result = $wpdb->get_results("SELECT * FROM mm_elements_2_outs WHERE out_id='$del_eid' ORDER BY id DESC");
		foreach ( $e_counts_result as $e_counts_result ){
			$eid=$e_counts_result->eid;	
			$delta=$e_counts_result->delta;		
			$wpdb->query("UPDATE mm_storage_elements SET e_count=e_count+'$delta' WHERE eid='$eid'");
			$log_data.="{ ".$eid."; ".$delta."; }/n";
		}
		
		$wpdb->query("DELETE FROM mm_elements_2_outs WHERE out_id='$del_eid'");
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$data_final_log="";
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '45', '$user_ID', 'out_id $del_eid /n/n $log_data @$ipAddress', '$current_time_log')");
		?><div class="form_msg_holder">
        Wydanie zostało usunięte.
        </div>
        <script>
		window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
		}, 1000);
		</script>
		<?php
	}
	if($action=="delete" && $inid_get!=null){
		$e_del_name = "";
		$e_del_result = $wpdb->get_results("SELECT * FROM mm_storage_outs WHERE out_id='$inid_get'");
		foreach ( $e_del_result as $e_del_result ){
			$in_del_name = $e_del_result->out_name;
		}
		?><div class="form_msg_holder">
        <form action="<?php echo get_permalink();?>" method="post" name="del_order" id="del_order">
        	<input type="hidden" value="<?php echo $inid_get;?>" name="del_in_id" />
        </form>
		<u class="red"><strong>Usuwanie Elementu:</strong></u><br/>
		<em class="red">Czy napewno usunąć - <strong><?php echo $in_del_name;?></strong></em><br/>
        <a href="<?php echo get_permalink();?>" class="del_confrim">Nie</a>
        <a href="#" onclick="submit_del_order_form()" class="del_confrim">Tak</a>
		</div><?php
	}	
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	if($results_per_page==""){
		$results_per_page=50;
	}
	
	?>
    <div class="new_order_btn_holder"><a  href="<?php echo get_permalink();?>nowe-wydanie"><i class='fas fa-plus-circle'></i><em>Nowe Wydanie</em></a></div>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    
    <th style="max-width:50px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('out_name')" title="Sortuj według: Identyfikator Wydania">Identyfikator Wydania</a>
        <?php 
		if($sort_by=="out_name"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:300px; text-align:left">
    <a href="javascript:void(0)" onclick="sort_by('out_note')" title="Sortuj według: Opis">Opis</a>
        <?php 
		if($sort_by=="out_note"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px;">Ilość</th>
    <th style="width:200px;">
    <a href="javascript:void(0)" onclick="sort_by('out_for')" title="Sortuj według: Dla">Dla</a>
        <?php 
		if($sort_by=="out_for"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:100px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data">Data</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="5"){?> selected="selected"<?php } ?>>5</option>
        <option <?php if($results_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
        <option <?php if($results_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
        <option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$last_inid_result = $wpdb->get_results("SELECT * FROM mm_storage_outs ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results1 = $wpdb->get_results("SELECT * FROM mm_storage_outs ORDER BY out_date DESC");
		foreach ( $get_all_orders_results1 as $get_all_orders_results1 ){
		$all_results_count++;
		}
		
		foreach ( $last_inid_result as $last_inid_result ){
			$in_id = $last_inid_result->out_id;
			$in_name = $last_inid_result->out_name;
			$in_from = $last_inid_result->out_for;
			$in_note = $last_inid_result->out_note;
			@$in_date = date("d.m.Y - H:i", $last_inid_result->out_date);
			$o_count++;
			?>
			<tr style="cursor: pointer;" onclick="location.href='<?php echo get_permalink();?>detale-wydania/?out_id=<?php echo $in_id;?>'">
                <td style="text-align:right;"><?php echo $o_count;?>.</td>
                <td><?php echo $in_name;?></td>
                <td><?php echo $in_note;?></td>
                <td><?php echo count_out_elements($in_id);?></td>
                <td><?php echo $in_from;?></td>
                <td><?php echo $in_date;?></td>
                <td><a href="<?php echo get_permalink();?>detale-wydania/?out_id=<?php echo $in_id;?>"><i class="far fa-eye"></i></a>&nbsp;&nbsp;&nbsp;<a href="<?php echo get_permalink();?>?action=delete&out_id=<?php echo $in_id;?>"><i class="far fa-trash-alt"></i></a></td>
			</tr>   
			<?php
		}
		?>
   
    <tfoot>
    <tr>
    <td colspan="8">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <?php
}

function new_storage_element(){
	@$page_action = $_POST["action"];
	global $wpdb;
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["ne_name"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["ne_name"]==""){
				?><em class="red">- Nazwa elementu nie może być pusta.</em><br/><?php
			}
		}else{
			$ne_name = $_POST['ne_name'];
			$ne_code = $_POST['ne_code'];
			$ne_desc = $_POST['ne_desc'];
			$ne_limit = $_POST['ne_limit'];
			$ne_count = $_POST['ne_count'];
			$ne_cat = $_POST['ne_cat'];
			$ne_status = $_POST['ne_status'];
			$in_db = $wpdb->query("SELECT eid FROM mm_storage_elements WHERE e_name='$ne_name'");
			if($in_db==""){
				$wpdb->query("INSERT INTO mm_storage_elements (eid, e_name, e_code, e_desc, e_cat, e_limit, e_count, e_status) VALUES ('', '$ne_name', '$ne_code', '$ne_desc', '$ne_cat', '$ne_limit', '$ne_count', '$ne_status')" );
				$current_time_log = time();
				$user_ID = get_current_user_id();
				$current_time_log = $current_time_log+3600;
				$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
				$data_final_log='{ '.$ne_name.'; '.$ne_code.'; '.$ne_desc.'; '.$ne_cat.'; '.$ne_limit.'; '.$ne_count.'; '.$ne_status.'; }';
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '47', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
				echo "Element został dodany.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 100);
                </script>
				<?php
			}else{
				echo "Taki Element istnieje już w bazie danych.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 100);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	?>
    <div class="epv_holder">
    	<div class="order_no">Nowy Element</div>
        <br/>
        <form action="<?php echo get_permalink();?>" method="post" id="ne_form">
       	Nazwa: <input type="text" style="width:100%"/ name="ne_name" id="ne_name"><br/><br/>
        Kod: <input type="text" style="width:100%" name="ne_code" id="ne_code" readonly="readonly" value="<?php get_new_element_code();?>" />
        Opis: <textarea style="width:100%" name="ne_desc" id="ne_desc"></textarea><br/><br/>
        Stan Magazynowy: <input type="number" style="width:100%" name="ne_count" id="ne_count" value="0" step="1" min="0"/><br/><br/>
        Poziom ostrzegawczy: <input type="number" style="width:100%" name="ne_limit" id="ne_limit" value="0" step="1" min="0"/>
        <br/><br/>
        Kategoria: 
        <select style=" width:100%; padding:2px;" name="ne_cat" id="ne_cat">
        <?php
		$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_status='1' ORDER BY ecat_name ASC");
		foreach ( $ecats_result as $ecats_result ){
			$ecat_id = $ecats_result->ecat_id;
			$ecat_name = $ecats_result->ecat_name;
		?>
        	<option value="<?php echo $ecat_id;?>"><?php echo $ecat_name;?></option>
        <?php
		}
		?>
        </select>
        <br/><br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" name="ne_status" id="ne_status">
        	<option value="1">Aktywny</option>
        	<option value="0">Nieaktywny</option>
        </select>
        <input type="hidden" value="submit" name="action" />
        </form>
        </p>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="#" onclick="clear_ne_form();">Wyczyść</a></div>
    	    <div class="next_step"><a href="#" onclick="submit_ne_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function new_storage_tool(){
	@$page_action = $_POST["action"];
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["t_name"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["t_name"]==""){
				?><em class="red">- Nazwa narzędzia nie może być pusta.</em><br/><?php
			}
		}else{
			$t_name = $_POST['t_name'];
			$t_serial = $_POST['t_serial'];
			$t_desc = $_POST['t_desc'];
			$t_status = $_POST['t_status'];
			$in_date = time();
			$in_db = $wpdb->query("SELECT tid FROM mm_tools WHERE t_serial='$t_serial'");
			if($in_db==""){
				$wpdb->query("INSERT INTO mm_tools (tid, t_name, t_desc, t_serial, in_date, out_date, t_status) VALUES ('', '$t_name', '$t_desc', '$t_serial', '$in_date', '', '$t_status')" );
				$current_time_log = time();
				$current_time_log = $current_time_log+3600;
				$user_ID = get_current_user_id();
				$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
				$data_final_log='{ '.$t_name.'; '.$t_desc.'; '.$t_serial.'; '.$in_date.'; '.$t_status.'; }';
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '51', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
				echo "Narzędzie zostało dodane.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo $linkToParent;?>";
                }, 3000);
                </script>
				<?php
			}else{
				echo "Takie narzędzie istnieje już w bazie danych.<br/>Sprawdz podany numer seryjny.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>";
                }, 5000);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	?>
    <div class="epv_holder">
    	<div class="order_no">Nowe Narzędzie</div>
        <br/>
        <form action="<?php echo get_permalink();?>" method="post" id="nt_form">
       	Nazwa: <input type="text" style="width:100%"/ name="t_name" id="t_name"><br/><br/>
        Numer seryjny: <input type="text" style="width:100%"/ name="t_serial" id="t_serial"><br/><br/>
        Opis: <textarea style="width:100%" name="t_desc" id="t_desc"></textarea><br/><br/>
        <p style="text-align:center;">Status:
       	<select style=" width:200px; padding:2px;" name="t_status" id="t_status">
        	<?php			
			$ts_result = $wpdb->get_results("SELECT * FROM mm_tools_status ORDER BY ts_id ASC");
			foreach ( $ts_result as $ts_result ){
				$ts_id = $ts_result->ts_id;
				$ts_name = $ts_result->ts_name;
				?><option value="<?php echo $ts_id;?>"><?php echo $ts_name;?></option><?php
			}			
			?>
        </select>
        <input type="hidden" value="submit" name="action" />
        </form>
        </p>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="#" onclick="clear_nt_form();">Wyczyść</a></div>
    	    <div class="next_step"><a href="#" onclick="submit_nt_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function edit_storage_tool(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	$tid_get=$_GET["tid"];
	$page_action = $_POST["action"];
	if($tid_get==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["t_name"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["t_name"]==""){
				?><em class="red">- Nazwa narzędzia nie może być pusta.</em><br/><?php
			}
		}else{
			$t_name = $_POST['t_name'];
			$t_serial = $_POST['t_serial'];
			$t_desc = $_POST['t_desc'];
			$t_status = $_POST['t_status'];
			$emp_id = $_POST['emp_id'];
			
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_final_log="{ ".$ne_name."; ".$ne_code."; ".$ne_desc."; ".$ne_count."; ".$ne_status."; }/n";
			$in_db = $wpdb->query("SELECT tid FROM mm_tools WHERE t_serial='$t_serial' AND tid!='$tid_get'");
			if($in_db==""){
				$wpdb->query("INSERT INTO mm_tools_2_employes (id, tid, emp_id, date, status) VALUES ('', '$tid_get', '$emp_id', '$current_time_log', '$t_status')");
				$wpdb->query("UPDATE mm_tools SET t_name='$t_name', t_desc='$t_desc', t_serial='$t_serial', t_status='$t_status' WHERE tid='$tid_get'");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '53', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
				echo "Narzędzie zostało zapisane.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>?tid=<?php echo $tid_get;?>";
                }, 1000);
                </script>
				<?php
			}else{
				echo "Taki narzędzie istnieje już w bazie danych.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>?tid=<?php echo $tid_get;?>";
                }, 1000);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	
	
	if($page_action=="save_note" && $_POST["ksg_note"]!=""){
		?>
		<div class="form_msg_holder">
		<?php 
		$ksg_note = $_POST["ksg_note"];
		$ksg_note = str_replace("<p>&nbsp;</p>", "", $ksg_note);
		$ksg_note = str_replace("\n", "", $ksg_note);
		$current_date = time();
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$user_ID = get_current_user_id();
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_tools_notes (id, tid, uid, t_note, date) VALUES ('', '$tid_get', '$user_ID', '$ksg_note', '$current_date')" );
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '54', '$user_ID', 'MAG TOOL $ksg_note @$ipAddress', '$current_time_log')");
		echo "Notatka została zapisana.<br/>";
		?>
        </div>
		<script>
        window.setTimeout(function(){
        window.location.href = "<?php echo get_permalink();?>?tid=<?php echo $tid_get;?>";
        }, 100);
        </script>
        <?php
	}
	
	$t_result = $wpdb->get_results("SELECT * FROM mm_tools WHERE tid='$tid_get' ORDER BY tid ASC");
	foreach ( $t_result as $t_result ){
		$tid = $t_result->tid;
		$t_name = $t_result->t_name;
		$t_desc = $t_result->t_desc;
		$t_serial = $t_result->t_serial;
		$t_status = $t_result->t_status;
	}
	?>
    <div class="epv_holder">
    	<div class="order_no"><?php echo $t_name;?></div>
        <br/>
        <form action="<?php echo get_permalink();?>?tid=<?php echo $tid_get;?>" method="post" id="nt_form">
       	Nazwa: <input type="text" style="width:100%"/ name="t_name" id="t_name" value="<?php echo $t_name;?>"><br/><br/>
        Numer seryjny: <input type="text" style="width:100%"/ name="t_serial" id="t_serial" value="<?php echo $t_serial;?>"><br/><br/>
        Opis: <textarea style="width:100%" name="t_desc" id="t_desc"><?php echo $t_desc;?></textarea><br/><br/>
        <p style="text-align:center;">Status:
       	<select style=" width:200px; padding:2px;" name="t_status" id="t_status" onchange="set_emp_empty()">
        	<?php			
			$ts_result = $wpdb->get_results("SELECT * FROM mm_tools_status ORDER BY ts_id ASC");
			foreach ( $ts_result as $ts_result ){
				$ts_id = $ts_result->ts_id;
				$ts_name = $ts_result->ts_name;
				?><option value="<?php echo $ts_id;?>" <?php if($t_status==$ts_id){?> selected="selected"<?php }?>><?php echo $ts_name;?></option><?php
			}			
			?>
        </select>
     
        </p>
        <?php 
		if($t_status=="2" || $t_status=="3"){
			$emp_result = $wpdb->get_results("SELECT * FROM mm_tools_2_employes WHERE tid='$tid' ORDER BY date DESC LIMIT 0, 1");
			foreach ( $emp_result as $emp_result ){
				$emp_id = $emp_result->emp_id;
			}
		
		?>
        <hr />
        <p>Przydziel narzędzie:</p>
        <p style="text-align:center;">
        <select style=" width:325px; padding:2px;" name="emp_id" id="emp_id" onchange="set_tool_emp(<?php echo $t_status;?>)">
        	<option value="0">---</option>
            <?php
			$blogusers = get_users(array());
			// Array of WP_User objects.
			foreach ( $blogusers as $user ) {
			//$user = new WP_User( $user->ID );
				if ( ! empty( $user->roles ) && is_array( $user->roles ) && in_array( 'pracownik_hala_mentor', $user->roles ) ) {
					?>
					<option value="<?php echo $user->ID;?>" <?php if($user->ID==$emp_id){?> selected="selected"<?php }?>>
					<?php
					echo esc_html( $user->display_name);
					get_user_role($user->ID);
					?>
					</option>
					<?php
				}
			}
			?>
        </select>
        </p>
        <?php } ?>
        <input type="hidden" value="submit" name="action" />
        </form>
        <hr />
        <div style="width:49%; display:inline-block; margin-right:10px;">
        <?php get_tool_notes($tid_get);?>
        </div>
        
        <div style="width:49%; display:inline-block; float:right;">
        <?php get_tool_log($tid_get);?>
        </div>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
    	    <div class="next_step"><a href="#" onclick="submit_nt_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function edit_storage_element(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	$eid_get=$_GET["eid"];
	$page_action = $_POST["action"];
	if($eid_get==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
	if($page_action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
		if($_POST["ne_name"]==""){
			?><u class="red"><strong>BŁĄD:</strong></u><br/><?php
			if($_POST["ne_name"]==""){
				?><em class="red">- Nazwa elementu nie może być pusta.</em><br/><?php
			}
		}else{
			$ne_name = $_POST['ne_name'];
			$ne_code = $_POST['ne_code'];
			$ne_desc = $_POST['ne_desc'];
			$ne_limit = $_POST['ne_limit'];
			$ne_cat = $_POST['ne_cat'];
			$ne_count = $_POST['ne_count'];
			$old_ne_count = $_POST['old_ne_count'];
			$ne_status = $_POST['ne_status'];
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_final_log="{ ".$ne_name."; ".$ne_code."; ".$ne_desc."; ".$ne_cat."; ".$ne_limit."; ".$ne_count."; ".$ne_status."; }/n";
			$in_db = $wpdb->query("SELECT eid FROM mm_storage_elements WHERE e_name='$ne_name' AND eid!='$eid_get'");
			if($in_db==""){
				$wpdb->query("UPDATE mm_storage_elements SET e_name='$ne_name', e_desc='$ne_desc', e_cat='$ne_cat', e_limit='$ne_limit', e_count='$ne_count', e_status='$ne_status' WHERE eid='$eid_get'");
				$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '49', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
				if($old_ne_count!=$ne_count){
					$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '50', '$user_ID', '$data_final_log oldcount $old_ne_count @$ipAddress', '$current_time_log')");
				}
				echo "Element został zapisany.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>?eid=<?php echo $eid_get;?>";
                }, 1000);
                </script>
				<?php
			}else{
				echo "Taki Element istnieje już w bazie danych.";
				?>
				<script>
                window.setTimeout(function(){
                window.location.href = "<?php echo get_permalink();?>?eid=<?php echo $eid_get;?>";
                }, 1000);
                </script>
				<?php
			}
		}
		?></div><?php
	}
	
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_get' ORDER BY eid ASC");
	foreach ( $e_result as $e_result ){
		$e_code = $e_result->e_code;
		$e_name = $e_result->e_name;
		$e_count = $e_result->e_count;
		$e_limit = $e_result->e_limit;
		$e_desc = $e_result->e_desc;
		$e_cat = $e_result->e_cat;
		$e_status = $e_result->e_status;
	}
	?>
    <div class="epv_holder">
    	<div class="order_no"><?php echo $e_name;?></div>
        <br/>
        <form action="<?php echo get_permalink();?>?eid=<?php echo $eid_get;?>" method="post" id="ne_form">
       	Nazwa: <input type="text" style="width:100%" name="ne_name" id="ne_name" value="<?php echo $e_name;?>"><br/><br/>
        Kod: <input type="text" style="width:100%" name="ne_code" id="ne_code" readonly="readonly" value="<?php echo $e_code;?>" />
        Opis: <textarea style="width:100%" name="ne_desc" id="ne_desc"><?php echo $e_desc;?></textarea><br/><br/>
        Stan Magazynowy: <input type="number" style="width:100%" name="ne_count" id="ne_count" value="<?php echo $e_count;?>" step="1"/><br/><br/>
        Poziom ostrzegawczy: <input type="number" style="width:100%" name="ne_limit" id="ne_limit" value="<?php echo $e_limit;?>" step="1" min="0"/>
        <br/><br/>
        Kategoria: 
        <select style=" width:100%; padding:2px;" name="ne_cat" id="ne_cat">
        <?php
		$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_status='1' ORDER BY ecat_name ASC");
		foreach ( $ecats_result as $ecats_result ){
			$ecat_id = $ecats_result->ecat_id;
			$ecat_name = $ecats_result->ecat_name;
		?>
        	<option value="<?php echo $ecat_id;?>" <?php if($ecat_id==$e_cat){?> selected="selected"<?php }?>><?php echo $ecat_name;?></option>
        <?php
		}
		?>
        </select>
        <br/><br/>
        <p style="text-align:center;">Status:
       	<select style=" width:100px; padding:2px;" name="ne_status" id="ne_status">
        	<option value="1" <?php if($e_status==1){?> selected="selected" <?php }?>>Aktywny</option>
        	<option value="0" <?php if($e_status==0){?> selected="selected" <?php }?>>Nieaktywny</option>
        </select>
        <input type="hidden" value="<?php echo $e_count;?>" name="old_ne_count" />
        <input type="hidden" value="submit" name="action" />
        </form>
        </p>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
    	    <div class="next_step"><a href="#" onclick="submit_ne_form();">Zapisz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function view_storage_element(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	$eid_get=$_GET["eid"];
	if($eid_get==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
		
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_get' ORDER BY eid ASC");
	foreach ( $e_result as $e_result ){
		$e_code = $e_result->e_code;
		$e_name = $e_result->e_name;
		$e_count = $e_result->e_count;
		$e_limit = $e_result->e_limit;
		$e_desc = $e_result->e_desc;
		$e_cat = $e_result->e_cat;
		$e_status = $e_result->e_status;
	}
	
	$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
		foreach ( $ecats_result as $ecats_result ){
			$ecat_id = $ecats_result->ecat_id;
			$ecat_name = $ecats_result->ecat_name;
		}
	?>
    <div class="epv_holder">
    	<div class="order_no"><?php echo $e_name;?></div>
        <br/>
        <table>
        	<tbody>
            	<tr>
                	<td width="150px;">Nazwa: </td>
                    <td><?php echo $e_name;?></td>
                </tr>
                <tr>
                	<td>Kod:</td>
                    <td><?php echo $e_code;?></td>
                </tr>
                <tr>
                	<td>Opis:</td>
                    <td><?php echo $e_desc;?></td>
                </tr>
                <tr>
                	<td>Kategoria:</td>
                    <td><?php echo $ecat_name;?></td>
                </tr>
                <tr>
                	<td>Stan Magazynowy:</td>
                    <td><?php echo $e_count;?></td>
                </tr>
                <tr>
                	<td>Poziom ostrzegawczy:</td>
                    <td><?php echo $e_limit;?></td>
                </tr>
                <tr>
                	<td>Status:</td>
                    <td><?php if($e_status==1){?>Aktywny<?php }else{ ?>Nieaktywny<?php } ?></td>
                </tr>
            </tbody>
        </table>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function new_storage_in(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	@$page_action = $_POST["action"];
	
	if($page_action=="submit"){
		$posts_count=0;		
		?>
		<div class="form_msg_holder">
		<?php 
		foreach($_POST as $key => $value){
			$posts_count++;
		}
		if($posts_count<=5){
		?>
        <u class="red"><strong>BŁĄD:</strong></u><br/>
        <em class="red">- Przynajmniej jeden element musi być dodany.</em><br/>
        <?php
		}else{
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_final_log="";
			
			$in_name = $_POST["in_name"];
			$in_from = $_POST["in_from"];
			$in_note = $_POST["in_note"];
			$in_date = time();
			$in_id = $_POST["in_id"];
			$data_final_log.="{ ".$in_id."; ".$in_name."; ".$in_from."; ".$in_note."; ".$in_date."; } /n";
			$wpdb->query("INSERT INTO mm_storage_ins (in_id, in_name, in_from, in_note, in_date) VALUES ('$in_id', '$in_name', '$in_from', '$in_note', '$in_date')" );	
			foreach($_POST as $key => $value){
				$needle1 = "p_";
				$temp = str_replace($needle1, '', $key);
				$quantity = $_POST["q_".$temp];
				if(strpos($key,$needle1) !== false){
					$wpdb->query("INSERT INTO mm_elements_2_ins (id, eid, in_id, delta) VALUES ('', '$value', '$in_id', '$quantity')" );
					$wpdb->query("UPDATE mm_storage_elements SET e_count=e_count+'$quantity' WHERE eid='$value'");	
					$data_final_log.="{ ".$value."; ".$in_id."; ".$quantity."; } /n";		
				}
			}
			$data_final_log.="/n/n";
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '41', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
			echo "Elementy zostały przyjęte.";
			?>
			<script>
			window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
			}, 100);
			</script>
			<?php
		}
		?>
        </div>
        <?php
	}
	?>
    <div class="order_step_holder">
    <div class="order_no">Przyjęcie <?php get_new_in_code();?></div>
    <div class="order_add_products">
    <p>Dodaj elementy przyjmowane na magazyn:</p>
    <table class="tg1">
    <tbody><tr>
    <th class="tg-0lax" width="80%">Element</th>
    <th class="tg-0lax">Ilość</th>
    <th class="tg-0lax">&nbsp;</th>
    <th class="tg-0lax-action">&nbsp;</th>
    </tr>
    <tr>
    <td class="tg-0lax" width="350px">
    <!--<select style="font-size:12px; padding:2px; width:95%;" name="element_selector" id="element_selector">-->
    <input type="text" list="out_list" id="outs" style="font-size:12px; padding:2px; width:95%;" onchange="pop_out_hidden()" placeholder="szukaj lub kliknij dwa razy..." autocomplete="off" />
    <datalist id="out_list">
    <option data-value="" value="">---</option>
    <?php
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE e_status='1' ORDER BY e_name ASC");
		foreach ( $e_result as $e_result ){
			$eid = $e_result->eid;
			$e_code = $e_result->e_code;
			$e_count = $e_result->e_count;
			$e_name = $e_result->e_name;
			?><option data-value="<?php echo $eid;?>" value="<?php echo $e_name." (".$e_code.")";?>"><?php echo $e_name." (".$e_code.")";?></option><?php
		}
	?>
    </datalist>
    <!--</select>-->
    <input type="hidden" name="element_selector" id="element_selector" value="" />
    <script>
	$('#outs').on('input', function(){
		var options = $('datalist')[0].options;
		for (var i=0;i<options.length;i++){
		   if (options[i].value == $(this).val()) 
			 {document.getElementById("quantity").focus();break;}
		}
	});
	</script>
    </td>
    <td class="tg-0lax" width="75px">
    <input type="number" step="1" value="0" name="element_quantity" id="element_quantity" value="0" style="padding:2px; text-align:center;" onfocus="this.value='';"/>
    </td>
    <td class="tg-0lax" id="product_options">
    </td>
    <td class="tg-0lax"><a href="javascript:void(0)" class="add_to_order" onclick="add_in_row()">&#10010;</a></td>
    </tr>
    </tbody>
    </table>
    <hr>
    <input type="hidden" id="pcounter" value="0">
        <form action="<?php echo get_permalink();?>" method="post" id="new_in_process">
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        	<th class="tg-0lax" width="80%"><strong>Elementy:</strong></th>
        	<th class="tg-0lax" width="125px"><strong>Ilość:</strong></th>
        	<th class="tg-0lax-action">&nbsp;</th>
        </tr>
     	<!-- dynamic products here -->
        </tbody>
        </table>
    <div style="font-size:12px;">
    Przyjęte od:<br/>
    <input type="text" name="in_from" style="padding:2px; width:100%"/>
    <label>Uwagi:</label>
    <textarea style="width:100%; font-size:12px;" id="in_note" name="in_note"></textarea>
    <input type="hidden" name="in_name" value="<?php get_new_in_code();?>">
    <input type="hidden" name="in_id" value="<?php get_new_in_id();?>">
	<input type="hidden" name="action" value="submit">
    </form>
    </div>
    <hr>
    <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
    <div class="next_step"><a href="javascript:void(0)" onclick="submit_new_in()">Zapisz</a></div>
    <br/><br/>
    </div>
    </div>
    <?php
}

function details_storage_ins(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	$in_id_get=$_GET["in_id"];
	if($in_id_get==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
		
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_ins WHERE in_id='$in_id_get' ORDER BY in_id ASC");
	foreach ( $e_result as $e_result ){
		$in_name = $e_result->in_name;
		$in_from = $e_result->in_from ;
		$in_note = $e_result->in_note;
		@$in_date = date("d.m.Y - H:i", $e_result->in_date);
	}
	?>
    <div class="epv_holder">
    	<div id="print_content">
    	<div class="order_no" style="text-align:center; font-size:16px;"><?php echo $in_name;?></div>
        <br/>
        <table>
        	<tbody style="font-size:12px !important">
            	<tr>
                	<td>Data:</td>
                    <td><?php echo $in_date;?></td>
                </tr>
           		<tr>
                	<td>Przyjęto:</td>
                    <td><?php get_in_elements($in_id_get);?></td>
                </tr>
            	<tr>
                	<td width="150px;">Od: </td>
                    <td><?php echo $in_from;?></td>
                </tr>
                <tr>
                	<td>Uwagi:</td>
                    <td><?php echo $in_note;?></td>
                </tr>
            </tbody>
        </table>
        </div>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
            <div class="print_btn"><a href="javascript:void(0)" onclick="mag_print_in();">Drukuj</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function details_storage_outs(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	$in_id_get=$_GET["out_id"];
	if($in_id_get==""){
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo $linkToParent;?>";
		}, 0);
		</script>
		<?php
	}
		
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_outs WHERE out_id='$in_id_get' ORDER BY out_id ASC");
	foreach ( $e_result as $e_result ){
		$in_name = $e_result->out_name;
		$in_from = $e_result->out_for ;
		$in_note = $e_result->out_note;
		@$in_date = date("d.m.Y - H:i", $e_result->out_date);
	}
	?>
    <div class="epv_holder">
    	<div id="print_content">
    	<div class="order_no" style="text-align:center; font-size:16px;"><?php echo $in_name;?></div>
        <br/>
        <table>
        	<tbody style="font-size:12px !important">
            	<tr>
                	<td>Data:</td>
                    <td><?php echo $in_date;?></td>
                </tr>
           		<tr>
                	<td>Wydano:</td>
                    <td><?php get_out_elements($in_id_get);?></td>
                </tr>
            	<tr>
                	<td width="150px;">Do: </td>
                    <td><?php echo $in_from;?></td>
                </tr>
                <tr>
                	<td>Uwagi:</td>
                    <td><?php echo $in_note;?></td>
                </tr>
            </tbody>
        </table>
        </div>
		<div class="order_footer">
        <hr />
	        <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
            <div class="print_btn"><a href="javascript:void(0)" onclick="mag_print_out();">Drukuj</a></div>
        <br/><br/><br/><br/>
        </div>
    </div>
    <?php
}

function new_storage_out(){
	global $wpdb;
	global $post;
	$parentId = $post->post_parent;
	$linkToParent = get_permalink($parentId);
	
	@$page_action = $_POST["action"];
	
	if($page_action=="submit"){
		$posts_count=0;		
		?>
		<div class="form_msg_holder">
		<?php 
		foreach($_POST as $key => $value){
			$posts_count++;
		}
		if($posts_count<=5){
		?>
        <u class="red"><strong>BŁĄD:</strong></u><br/>
        <em class="red">- Przynajmniej jeden element musi być dodany.</em><br/>
        <?php
		}else{
			$in_name = $_POST["in_name"];
			$in_from = $_POST["in_from"];
			$in_note = $_POST["in_note"];
			$in_date = time();
			$in_id = $_POST["in_id"];
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_final_log="";
			$data_final_log.="{ ".$in_id."; ".$in_name."; ".$in_from."; ".$in_note."; ".$in_date."; } /n";
			$wpdb->query("INSERT INTO mm_storage_outs (out_id, out_name, out_for, out_note, out_date) VALUES ('$in_id', '$in_name', '$in_from', '$in_note', '$in_date')" );	
			foreach($_POST as $key => $value){
				$needle1 = "p_";
				$temp = str_replace($needle1, '', $key);
				$quantity = $_POST["q_".$temp];
				if(strpos($key,$needle1) !== false){
					$wpdb->query("INSERT INTO mm_elements_2_outs (id, eid, out_id, delta) VALUES ('', '$value', '$in_id', '$quantity')" );
					$wpdb->query("UPDATE mm_storage_elements SET e_count=e_count-'$quantity' WHERE eid='$value'");	
					$data_final_log.="{ ".$value."; ".$in_id."; ".$quantity."; } /n";		
				}
			}
			$data_final_log.="/n/n";
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '44', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
			echo "Elementy zostały wydane.";
			?>
			<script>
			window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
			}, 1000);
			</script>
			<?php
		}
		?>
        </div>
        <?php
	}
	?>
    <div class="order_step_holder">
    <div class="order_no">Wydanie <?php get_new_out_code();?></div>
    <div class="order_add_products">
    <p>Dodaj elementy wydawane z magazynu:</p>
    <table class="tg1">
    <tbody><tr>
    <th class="tg-0lax" width="80%">Element</th>
    <th class="tg-0lax">Ilość</th>
    <th class="tg-0lax">&nbsp;</th>
    <th class="tg-0lax-action">&nbsp;</th>
    </tr>
    <tr>
    <td class="tg-0lax" width="350px">
    <!--<select style="font-size:12px; padding:2px; width:95%;" name="element_selector" id="element_selector">-->
    <input type="text" list="out_list" id="outs" style="font-size:12px; padding:2px; width:95%;" onchange="pop_out_hidden()" placeholder="szukaj lub kliknij dwa razy..." autocomplete="off" />
    <datalist id="out_list">
    <option data-value="" value="">---</option>
    <?php
	$e_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE e_status='1' ORDER BY e_name ASC");
		foreach ( $e_result as $e_result ){
			$eid = $e_result->eid;
			$e_code = $e_result->e_code;
			$e_count = $e_result->e_count;
			$e_name = $e_result->e_name;
			?><option data-value="<?php echo $eid;?>" value="<?php echo $e_name." - ".$e_code." *(".$e_count." szt.)";?>"><?php echo $e_name." - ".$e_code." *(".$e_count." szt.)";?></option><?php
		}
	?>
    </datalist>
    <!--</select>-->
    <input type="hidden" name="element_selector" id="element_selector" value="" />
    <script>
	$('#outs').on('input', function(){
		var options = $('datalist')[0].options;
		for (var i=0;i<options.length;i++){
		   if (options[i].value == $(this).val()) 
			 {document.getElementById("quantity").focus();break;}
		}
	});
	</script>
    </td>
    <td class="tg-0lax" width="75px">
    <input type="number" step="1" value="0" name="element_quantity" id="element_quantity" value="0" style="padding:2px; text-align:center;" onfocus="this.value='';"/>
    </td>
    <td class="tg-0lax" id="product_options">
    </td>
    <td class="tg-0lax"><a href="javascript:void(0)" class="add_to_order" onclick="add_out_row()">&#10010;</a></td>
    </tr>
    </tbody>
    </table>
    <hr>
    <input type="hidden" id="p_counter" value="0">
        <form action="<?php echo get_permalink();?>" method="post" id="new_in_process">
        <table class="tg" id="order_table">
        <tbody>
        <tr>
        	<th class="tg-0lax" width="80%"><strong>Elementy:</strong></th>
        	<th class="tg-0lax" width="125px"><strong>Ilość:</strong></th>
        	<th class="tg-0lax-action">&nbsp;</th>
        </tr>
     	<!-- dynamic products here -->
        </tbody>
        </table>
    <div style="font-size:12px;">
    Wydane dla:<br/>
    <input type="text" name="in_from" style="padding:2px; width:100%"/>
    <label>Uwagi:</label>
    <textarea style="width:100%; font-size:12px;" id="in_note" name="in_note"></textarea>
    <input type="hidden" name="in_name" value="<?php get_new_out_code();?>">
    <input type="hidden" name="in_id" value="<?php get_new_out_id();?>">
	<input type="hidden" name="action" value="submit">
    </form>
    </div>
	<script>
    //CKEDITOR.replace('in_note');
    </script>
    <hr>
    <div class="clear_form"><a href="<?php echo $linkToParent;?>">Wstecz</a></div>
    <div class="next_step"><a href="javascript:void(0)" onclick="submit_new_in()">Zapisz</a></div>
    <br/><br/>
    </div>
    </div>
    <?php
}

function mm_activity_log(){
	global $wpdb;
	@$action_type = $_GET["activity_sel"];
	@$action_user = $_GET["user_sel"];
	@$action_dt = $_GET["dt"];
	@$action_per_page = $_GET["per_page_sel"];
	$action_per_page_start = "0";
	@$curretn_page = $_GET["pg"];
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	?>
    <h3>Mentor Manager - Activity Log <em style="font-size:10px;">v.1.0.0</em></h3>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter" style="display:inline-block; float:left; width:85%; font-size:12px;">
    	<input type="hidden" value="1" name="pg" />
    	<div style="display:inline-block; padding:5px 5px;">
        <label for="activity_sel" style="display:block;">Rodzaj aktywności: </label>
        <select name="activity_sel" style="font-size:12px; padding:2px; width:250px;" onChange="submit_filter_form()">
            <option value="0">---</option>
            <?php
				$new_actions_filter_result = $wpdb->get_results("SELECT * FROM mm_activities WHERE a_name!='...' ORDER BY aid ASC");
				foreach( $new_actions_filter_result as $new_actions_filter_result ){
					$act_name = $new_actions_filter_result->a_name;
					$act_aid = $new_actions_filter_result->aid;
					?><option value="<?php echo $act_aid;?>" <?php if($action_type==$act_aid){?> selected="selected" <?php } ?> ><?php echo $act_name;?></option><?php
				}
			?>
        </select>
        </div>
        <div style="display:inline-block; padding:5px 5px;">
        <label for="user_sel" style="display:block;">Użytkownik: </label>
        <select name="user_sel" style="font-size:12px; padding:2px; width:325px;" onChange="submit_filter_form()">
            <option value="0">---</option>
            <?php
			$blogusers = get_users(array());
			// Array of WP_User objects.
			foreach ($blogusers as $user){
			?>
            <option value="<?php echo $user->ID;?>" <?php if($action_user==$user->ID){?> selected="selected" <?php } ?> >
            <?php
			echo esc_html( $user->display_name);
            get_user_role($user->ID);
			?>
            </option>
			<?php
			}
			?>
        </select>
        </div>
         <div style="display:inline-block; padding:5px 5px;">
         <label for="per_page_sel" style="display:block;">Z dnia: </label>
         <input type="date" name="dt" value="<?php echo $action_dt;?>" onChange="submit_filter_form()"/>
         </div>
        <div style="display:inline-block; padding:5px 5px;">
        <label for="per_page_sel" style="display:block;">Ilośc wpisów na stronie: </label>
        <select name="per_page_sel" style="font-size:12px; padding:2px; width:125px;" onChange="submit_filter_form()">
       		<option value="0">---</option>
            <option value="10" <?php if($action_per_page=="10"){?> selected="selected"<?php } ?>>10</option>
            <option value="25" <?php if($action_per_page=="25"){?> selected="selected"<?php } ?>>25</option>
            <option value="50" <?php if($action_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
            <option value="100" <?php if($action_per_page=="100"){?> selected="selected"<?php } ?>>100</option>
        </select>
        </div>
    </form>
    <div class="act_filter"><a href="javascript:void(0)" onclick="submit_filter_form()">Filtruj</a></div>
    <div class="log_holder">
    <?php
				$i=0; 
				
				//$action_type;
				//$action_user;
				//$action_per_page;
				
				if($action_per_page=="" || $action_per_page=="0"){
					$action_per_page_start="0";
					$action_per_page = "100";
				}
				
				if($action_type==""){
					$action_type="0";
				}
				
				if($action_user==""){
					$action_user="0";
				}
				$a_result = "";
				
				$a_result_count = "";
				
				//$action_per_page_start = $action_per_page_start*$curretn_page;
				$limit_start=0;
				$limit_end=0;
				
				if($curretn_page=="1"){
					$limit_start="0";
					$limit_end=$action_per_page;
				}else{
					$limit_start=$action_per_page*($curretn_page-1);
					$limit_end=$action_per_page;
				}
				
				$start_time = 0;
				$end_time = 0;
				
				if($action_dt==""){
					$start_time = time();
					$end_time = $start_time+86399;					
				}else{
					$start_time = strtotime($action_dt);
					$end_time = $start_time+86399;
				}
				
				//echo date("d.m.y H:i:s", $start_time)." - ".date("d.m.y H:i:s", $end_time);
				
				$coutn_results=0;
				
				if($action_type=="0" && $action_user=="0" && $action_dt==""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log ORDER BY id DESC");
				}elseif($action_type!="0" && $action_user=="0" && $action_dt==""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' ORDER BY id DESC");
				}elseif($action_type=="0" && $action_user!="0" && $action_dt==""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE uid='$action_user' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE uid='$action_user' ORDER BY id DESC");
				
				}elseif($action_type=="0" && $action_user=="0" && $action_dt!=""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE date>='$start_time' AND date<='$end_time' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE date>='$start_time' AND date<='$end_time' ORDER BY id DESC");
				}elseif($action_type=="0" && $action_user!="0" && $action_dt!=""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE uid='$action_user' AND date>='$start_time' AND date<='$end_time' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE uid='$action_user' AND date>='$start_time' AND date<='$end_time' ORDER BY id DESC");				
				}elseif($action_type!="0" && $action_user=="0" && $action_dt!=""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' AND date>='$start_time' AND date<='$end_time' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' AND date>='$start_time' AND date<='$end_time' ORDER BY id DESC");					
				}elseif($action_type!="0" && $action_user!="0" && $action_dt!=""){
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' AND uid='$action_user' AND date>='$start_time' AND date<='$end_time' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' AND uid='$action_user' AND date>='$start_time' AND date<='$end_time' ORDER BY id DESC");				
				}else{
					$a_result = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' AND uid='$action_user' ORDER BY id DESC LIMIT $limit_start, $limit_end");
					$a_result_count = $wpdb->get_results("SELECT * FROM mm_activity_log WHERE aid='$action_type' AND uid='$action_user' ORDER BY id DESC");
				}
				
				foreach ($a_result_count as $a_result_count){
					$coutn_results++;
				}
				
				$total_pages_result = ceil($coutn_results/$action_per_page);
				if($total_pages_result=="0"){
					$total_pages_result++;
				}
				?>
                <p style="font-size:12px;">                
                <?php
				echo "Znaleziono: <strong>".$coutn_results."</strong> wpisów.";
				?>
                <em style="float:right; margin:0px 5px 0px 0px;">
                Strona:
				<?php 
				
				if($curretn_page>1){
					$prev_page = $curretn_page-1;
					?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&activity_sel=<?php echo $action_type;?>&user_sel=<?php echo $action_user;?>&per_page_sel=<?php echo $action_per_page;?>"><strong>&#x276E;</strong></a><?php
				}
				?>
				<strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
                <?php 
				if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
					$next_page = $curretn_page+1;
					?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&activity_sel=<?php echo $action_type;?>&user_sel=<?php echo $action_user;?>&per_page_sel=<?php echo $action_per_page;?>"><strong>&#x276F;</strong></a><?php
				}
				?>
                </em>
                </p>
    	<table class="activity_table">
        	<thead>
            	<tr>
                	<td width="5%">lp.</td>
                    <td width="45%">Akcja</td>
                    <td width="25%">Urzytkownik</td>
                    <td width="20%">Data</td>
                    <td width="5%">Detale</td>
               </tr>
            </thead>
        	<tbody>
            	<?php
	
				foreach ( $a_result as $a_result ){
				$id = $a_result->id;
				$aid = $a_result->aid;
				$uid = $a_result->uid;
				$a_vars = $a_result->a_vars;
				$a_vars = str_replace("/n","<br/>", $a_vars);
				@$log_date = date("d.m.Y - H:i:s", $a_result->date);
				$user_info = get_userdata($uid);
				$i++;
				$a_message = "";
				$a_con_result = $wpdb->get_results("SELECT * FROM mm_activities WHERE aid='$aid' ORDER BY aid DESC");
				foreach ( $a_con_result as $a_con_result ){
					$a_name = $a_con_result->a_name;
					$a_icon = $a_con_result->a_icon;
					$a_desc = $a_con_result->a_desc;
					$a_type = $a_con_result->a_type;
					$color="";
					if($a_type=="1"){
						$color = "#0ca60f";
					}elseif($a_type=="2"){
						$color = "#ff9c00";
					}elseif($a_type=="3"){
						$color = "#ff0000";
					}else{
						$color = "#00baff";
					}
				}
				?>
            	<tr>
                	<tr><td><?php echo $i;?>.</td><td><i class="material-icons" style="color:<?php echo $color;?>;"><?php echo $a_icon;?></i> <?php echo $a_name;?> - <?php echo desc_short($a_desc, 50);?></td><td><?php echo @$user_info->first_name." ".@$user_info->last_name;?></td><td><?php echo $log_date;?></td><td style="text-align:center;"><div class="tooltip"><i class="material-icons">textsms</i><span class="tooltiptext" style="cursor: pointer;"><?php echo $id;?> | <?php echo $a_desc;?><br/>------------------------------------------------------------<br/><?php echo $a_vars;?></span></div></td></tr>
                </tr>
                <?php } ?>	
            </tbody>
        </table>
    </div>
    <?php
}

function mm_clients_search($search_query){
	global $wpdb;
	
	$search_in_clients_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_name LIKE '%$search_query%' OR c_address LIKE '%$search_query%' OR c_nip LIKE '%$search_query%' OR c_per LIKE '%$search_query%' OR c_tel LIKE '%$search_query%' OR c_email LIKE '%$search_query%' ORDER BY c_name ASC");
	if(!empty($search_in_clients_results)){
		?>
		<p>Klienci:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_clients_results as $search_in_clients_results ){
				$cid = $search_in_clients_results->cid;
				$c_name = $search_in_clients_results->c_name;
				$c_address = $search_in_clients_results->c_address;
				$c_nip = $search_in_clients_results->c_nip;
				$c_tel = $search_in_clients_results->c_tel;
				$c_link = get_home_url()."/ksiegowosc/klienci/detale-klienta/?cid=".$cid;
				?>
				<tr onclick="location.href='<?php echo $c_link;?>'" style="cursor: pointer;">
					<td><?php echo $c_name;?></td><td><?php echo $c_address;?></td><td><?php echo "NIP: ".$c_nip;?></td><td><?php echo "tel.: ".$c_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $c_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_reciepients_search($search_query){
	global $wpdb;
	
	$search_in_recepients_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE r_name LIKE '%$search_query%' OR r_address LIKE '%$search_query%' OR r_per LIKE '%$search_query%' OR r_tel LIKE '%$search_query%' ORDER BY r_name ASC");
				if(!empty($search_in_recepients_results)){
					?>
                    <p>Odbiorcy:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_recepients_results as $search_in_recepients_results ){
							$rid = $search_in_recepients_results->rid;
							$r_name = $search_in_recepients_results->r_name;
							$r_address = $search_in_recepients_results->r_address;
							$r_tel = $search_in_recepients_results->r_tel;
														
							$c_link = get_home_url()."/ksiegowosc/odbiorcy/detale-odbiorcy/?rid=".$rid;
							?>
                            <tr onclick="location.href='<?php echo $c_link;?>'" style="cursor: pointer;">
                            	<td><?php echo $r_name;?></td><td><?php echo $r_address;?></td><td><?php echo "tel.: ".$r_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $c_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}

}

function mm_payers_search($search_query){
	global $wpdb;
	
	$search_in_payers_results = $wpdb->get_results("SELECT * FROM mm_payers WHERE py_name LIKE '%$search_query%' OR py_address LIKE '%$search_query%' OR py_nip LIKE '%$search_query%' OR py_per LIKE '%$search_query%' OR py_tel LIKE '%$search_query%' ORDER BY py_name ASC");
				if(!empty($search_in_payers_results)){
				?>
                    <p>Płatnicy:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_payers_results as $search_in_payers_results ){
							$pyid = $search_in_payers_results->pyid;
							$py_name = $search_in_payers_results->py_name;
							$py_address = $search_in_payers_results->py_address;
							$py_nip = $search_in_payers_results->py_nip;
							$py_tel = $search_in_payers_results->py_tel;
							
							$py_link = get_home_url()."/ksiegowosc/platnicy/detale-platnika/?pyid=".$pyid;
							?>
                            <tr onclick="location.href='<?php echo $py_link;?>'" style="cursor: pointer;">
                            	<td><?php echo $py_name;?></td><td><?php echo $py_address;?></td><td><?php echo "NIP: ".$py_nip;?></td><td><?php echo "tel.: ".$py_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $py_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_orders_search($search_query){
	global $wpdb;
	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
				?>
                    <p>Zamówienia:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_orders_results as $search_in_orders_results ){
							$oid = $search_in_orders_results->oid;
							$o_no = $search_in_orders_results->o_no;
							$o_notes = $search_in_orders_results->o_notes;
							$o_cid = $search_in_orders_results->cid;
							@$o_in_date = $search_in_orders_results->in_date;
							@$o_out_date = $search_in_orders_results->out_date;
							@$o_in_date = date("d.m.Y", $o_in_date);
							@$o_out_date = date("d.m.Y", $o_out_date);
														
							$o_link = get_home_url()."/zamowienia/detale-zamowienia/?order_id=".$oid;
							?>
                            <tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_storage_outs_search($search_query){
	global $wpdb;
	$search_in_storage_outs_results = $wpdb->get_results("SELECT * FROM mm_storage_outs WHERE out_name LIKE '%$search_query%' OR out_for LIKE '%$search_query%' OR out_note LIKE '%$search_query%' ORDER BY out_name ASC");
				if(!empty($search_in_storage_outs_results)){
					?>
                    <p>Magazyn - Wydania:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_storage_outs_results as $search_in_storage_outs_results ){
							$out_id = $search_in_storage_outs_results->out_id;
							$out_name = $search_in_storage_outs_results->out_name;
							$out_for = $search_in_storage_outs_results->out_for;
							$out_note = $search_in_storage_outs_results->out_note;
							@$out_out_date = $search_in_storage_outs_results->out_date;
							$out_out_date = date("d.m.Y - H:i:s", $out_out_date);
							
							$out_link = get_home_url()."/magazyn/wydania/detale-wydania/?out_id=".$out_id;
							?>
                            <tr onclick="location.href='<?php echo $out_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $out_name;?></td><td><?php echo "Dla: ".$out_for;?></td><td><?php echo $out_note;?></td><td width="175px;"><?php echo $out_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $out_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_storage_ins_search($search_query){
	global $wpdb;
	$search_in_storage_ins_results = $wpdb->get_results("SELECT * FROM mm_storage_ins WHERE in_name LIKE '%$search_query%' OR in_from LIKE '%$search_query%' OR in_note LIKE '%$search_query%' ORDER BY in_name ASC");
				if(!empty($search_in_storage_ins_results)){
					?>
                    <p>Magazyn - Przyjęcia:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_storage_ins_results as $search_in_storage_ins_results ){
							$in_id = $search_in_storage_ins_results->in_id;
							$in_name = $search_in_storage_ins_results->in_name;
							$in_from = $search_in_storage_ins_results->in_from;
							$in_note = $search_in_storage_ins_results->in_note;
							@$in_in_date = $search_in_storage_ins_results->in_date;
							$in_in_date = date("d.m.Y - H:i:s", $in_in_date);
							
							$in_link = get_home_url()."/magazyn/przyjecia/detale-przyjecia/?in_id=".$in_id;
							?>
                            <tr onclick="location.href='<?php echo $in_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $in_name;?></td><td><?php echo "Od: ".$in_from;?></td><td><?php echo $in_note;?></td><td width="175px;"><?php echo $in_in_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $in_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_storage_elements_search($search_query){
	global $wpdb;
	$search_in_storage_elements_results = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE e_name LIKE '%$search_query%' OR e_code LIKE '%$search_query%' OR e_desc LIKE '%$search_query%' ORDER BY e_name ASC");
				if(!empty($search_in_storage_elements_results)){
					?>
                    <p>Magazyn - Elementy:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_storage_elements_results as $search_in_storage_elements_results ){
							$eid = $search_in_storage_elements_results->eid;
							$e_name = $search_in_storage_elements_results->e_name;
							$e_code = $search_in_storage_elements_results->e_code;
							$e_desc = $search_in_storage_elements_results->e_desc;
							$e_cat = $search_in_storage_elements_results->e_cat;
							$e_count = $search_in_storage_elements_results->e_count;
							
							$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
							foreach ( $ecats_result as $ecats_result ){
								$ecat_name = $ecats_result->ecat_name;
							}
							
							$e_link = get_home_url()."/magazyn/elementy/detale-elementu/?eid=".$eid;
							?>
                            <tr onclick="location.href='<?php echo $e_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $e_code;?></td><td><?php echo $e_name;?></td><td><?php echo $e_desc;?></td><td><?php echo $ecat_name;?></td><td width="50px;"><?php echo $e_count;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $e_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_tools_search($search_query){
	global $wpdb;
	$search_in_storage_tools_results = $wpdb->get_results("SELECT * FROM mm_tools WHERE t_name LIKE '%$search_query%' OR t_desc LIKE '%$search_query%' OR t_serial LIKE '%$search_query%' ORDER BY t_name ASC");
				if(!empty($search_in_storage_tools_results)){
					?>
                    <p>Magazyn - Narzędzia:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_storage_tools_results as $search_in_storage_tools_results ){
							$tid = $search_in_storage_tools_results->tid;
							$t_name = $search_in_storage_tools_results->t_name;
							$t_desc = $search_in_storage_tools_results->t_desc;
							$t_serial = $search_in_storage_tools_results->t_serial;
							@$t_in_date = $search_in_storage_tools_results->in_date;
							$t_in_date = date("d.m.Y - H:i:s", $t_in_date);
							$t_link = get_home_url()."/magazyn/narzedzia/edytuj-narzedzie/?tid=".$tid;
							?>
                            <tr onclick="location.href='<?php echo $t_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $t_name;?></td><td><?php echo $t_desc;?></td><td><?php echo $t_serial;?></td><td width="150px;"><?php echo $t_in_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $t_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_products_search($search_query){
	global $wpdb;
	$search_in_products_results = $wpdb->get_results("SELECT * FROM mm_products WHERE p_name LIKE '%$search_query%' OR p_desc LIKE '%$search_query%' OR p_code LIKE '%$search_query%' ORDER BY p_name ASC");
				if(!empty($search_in_products_results)){
				?>
                    <p>Produkty:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_products_results as $search_in_products_results ){
							$pid = $search_in_products_results->pid;
							$p_name = $search_in_products_results->p_name;
							$p_desc = $search_in_products_results->p_desc;
							$p_code = $search_in_products_results->p_code;
							@$p_date = $search_in_products_results->p_date;
							$p_date = date("d.m.Y - H:i:s", $p_date);
							
							$p_link = get_home_url()."/administracja/produkty/edytuj-produkt/?pid=".$pid;
							?>
                            <tr onclick="location.href='<?php echo $p_link;?>'" style="cursor: pointer;">
                            	<td width="75px"><?php echo $p_code;?></td><td><?php echo $p_name;?></td><td><?php echo $p_desc;?></td><td width="150px;"><?php echo $p_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $p_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_products_atts_search($search_query){
	global $wpdb;
	$search_in_atts_results = $wpdb->get_results("SELECT * FROM mm_atts WHERE att_name LIKE '%$search_query%' OR att_desc LIKE '%$search_query%' ORDER BY att_name ASC");
				if(!empty($search_in_atts_results)){
					?>
                    <p>Opcje produktu:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_atts_results as $search_in_atts_results ){
							$aid = $search_in_atts_results->aid;
							$att_name = $search_in_atts_results->att_name;
							$att_desc = $search_in_atts_results->att_desc;
							
							$a_link = get_home_url()."/administracja/opcje-produktow/edytuj-opcje/?aid=".$aid;
							?>
                            <tr onclick="location.href='<?php echo $a_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $att_name;?></td><td><?php echo $att_desc;?></td></td><td style="text-align:center; width:35px;"><a href="<?php echo $a_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}


function mm_orders_graphical_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='3' AND o_status<'11' AND o_lead='$user_ID' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
				?>
                    <p>Zamówienia - Dział Graficzny:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_orders_results as $search_in_orders_results ){
							$oid = $search_in_orders_results->oid;
							$o_no = $search_in_orders_results->o_no;
							$o_notes = $search_in_orders_results->o_notes;
							$o_cid = $search_in_orders_results->cid;
							@$o_in_date = $search_in_orders_results->in_date;
							@$o_out_date = $search_in_orders_results->out_date;
							@$o_in_date = date("d.m.Y", $o_in_date);
							@$o_out_date = date("d.m.Y", $o_out_date);
														
							$o_link = get_home_url()."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
							?>
                            <tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_orders_own_pickup_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='30' AND o_status<'49' AND p_type='4' AND o_lead='$user_ID' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
				?>
                    <p>Zamówienia - Odbiór osobisty:</p>
                    <table>
                    <tbody>
					<?php
					foreach ( $search_in_orders_results as $search_in_orders_results ){
							$oid = $search_in_orders_results->oid;
							$o_no = $search_in_orders_results->o_no;
							$o_notes = $search_in_orders_results->o_notes;
							$o_cid = $search_in_orders_results->cid;
							@$o_in_date = $search_in_orders_results->in_date;
							@$o_out_date = $search_in_orders_results->out_date;
							@$o_in_date = date("d.m.Y", $o_in_date);
							@$o_out_date = date("d.m.Y", $o_out_date);
														
							$o_link = get_home_url()."/odbior-osobisty/detale-zamowienia/detale-zamowienia/?order_id=".$oid;
							?>
                            <tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
                            	<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
                            </tr>
							<?php
					}
					?>
                    </tbody>
                    </table>
                    <br/>
					<?php
				}
}

function mm_orders_printing_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='3' AND o_status<'30' ORDER BY o_no ASC");
	if(!empty($search_in_orders_results)){
	?>
		<p>Zamówienia - Dział Drukarski:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_orders_results as $search_in_orders_results ){
				$oid = $search_in_orders_results->oid;
				$o_no = $search_in_orders_results->o_no;
				$o_notes = $search_in_orders_results->o_notes;
				$o_cid = $search_in_orders_results->cid;
				@$o_in_date = $search_in_orders_results->in_date;
				@$o_out_date = $search_in_orders_results->out_date;
				@$o_in_date = date("d.m.Y", $o_in_date);
				@$o_out_date = date("d.m.Y", $o_out_date);
											
				$o_link = get_home_url()."/produkcja/dzial-drukarski/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}


function mm_clients_printing_search($search_query){
	global $wpdb;
	
	$search_in_clients_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_name LIKE '%$search_query%' OR c_address LIKE '%$search_query%' OR c_nip LIKE '%$search_query%' OR c_per LIKE '%$search_query%' OR c_tel LIKE '%$search_query%' OR c_email LIKE '%$search_query%' ORDER BY c_name ASC");
	if(!empty($search_in_clients_results)){
		?>
		<p>Klienci:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_clients_results as $search_in_clients_results ){
				$cid = $search_in_clients_results->cid;
				$c_name = $search_in_clients_results->c_name;
				$c_tel = $search_in_clients_results->c_tel;
				$c_per = $search_in_clients_results->c_per;
				$c_link = "#";//get_home_url()."/ksiegowosc/klienci/detale-klienta/?cid=".$cid;
				
				$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE cid='$cid' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
					foreach ( $search_in_orders_results as $search_in_orders_results ){
					$oid = $search_in_orders_results->oid;
					$o_no = $search_in_orders_results->o_no;
					$o_link = get_home_url()."/produkcja/dzial-drukarski/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td><?php echo $o_no;?></td><td><?php echo $c_name;?></td><td><?php echo $c_per;?></td><td><?php echo "tel.: ".$c_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
					}
				}
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_orders_hala_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='3' AND o_status<'30' ORDER BY o_no ASC");
	if(!empty($search_in_orders_results)){
	?>
		<p>Zamówienia - Hala Produkcyjna:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_orders_results as $search_in_orders_results ){
				$oid = $search_in_orders_results->oid;
				$o_no = $search_in_orders_results->o_no;
				$o_notes = $search_in_orders_results->o_notes;
				$o_cid = $search_in_orders_results->cid;
				@$o_in_date = $search_in_orders_results->in_date;
				@$o_out_date = $search_in_orders_results->out_date;
				@$o_in_date = date("d.m.Y", $o_in_date);
				@$o_out_date = date("d.m.Y", $o_out_date);
											
				$o_link = get_home_url()."/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}


function mm_clients_hala_search($search_query){
	global $wpdb;
	
	$search_in_clients_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_name LIKE '%$search_query%' OR c_address LIKE '%$search_query%' OR c_nip LIKE '%$search_query%' OR c_per LIKE '%$search_query%' OR c_tel LIKE '%$search_query%' OR c_email LIKE '%$search_query%' ORDER BY c_name ASC");
	if(!empty($search_in_clients_results)){
		?>
		<p>Klienci:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_clients_results as $search_in_clients_results ){
				$cid = $search_in_clients_results->cid;
				$c_name = $search_in_clients_results->c_name;
				$c_tel = $search_in_clients_results->c_tel;
				$c_per = $search_in_clients_results->c_per;
				$c_link = "#";//get_home_url()."/ksiegowosc/klienci/detale-klienta/?cid=".$cid;
				
				$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE cid='$cid' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
					foreach ( $search_in_orders_results as $search_in_orders_results ){
					$oid = $search_in_orders_results->oid;
					$o_no = $search_in_orders_results->o_no;
					$o_link = get_home_url()."/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td><?php echo $o_no;?></td><td><?php echo $c_name;?></td><td><?php echo $c_per;?></td><td><?php echo "tel.: ".$c_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
					}
				}
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_clients_graphical_search($search_query){
	global $wpdb;
	
	$search_in_clients_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_name LIKE '%$search_query%' OR c_address LIKE '%$search_query%' OR c_nip LIKE '%$search_query%' OR c_per LIKE '%$search_query%' OR c_tel LIKE '%$search_query%' OR c_email LIKE '%$search_query%' ORDER BY c_name ASC");
	if(!empty($search_in_clients_results)){
		?>
		<p>Klienci:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_clients_results as $search_in_clients_results ){
				$cid = $search_in_clients_results->cid;
				$c_name = $search_in_clients_results->c_name;
				$c_tel = $search_in_clients_results->c_tel;
				$c_per = $search_in_clients_results->c_per;
				$c_link = "#";//get_home_url()."/ksiegowosc/klienci/detale-klienta/?cid=".$cid;
				
				$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE cid='$cid' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
					foreach ( $search_in_orders_results as $search_in_orders_results ){
					$oid = $search_in_orders_results->oid;
					$o_no = $search_in_orders_results->o_no;
					$o_link = get_home_url()."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td><?php echo $o_no;?></td><td><?php echo $c_name;?></td><td><?php echo $c_per;?></td><td><?php echo "tel.: ".$c_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
					}
				}
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_orders_shipping_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='3' AND o_status<'34' AND p_type='1' ORDER BY o_no ASC");
	if(!empty($search_in_orders_results)){
	?>
		<p>Zamówienia - Wysyłka:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_orders_results as $search_in_orders_results ){
				$oid = $search_in_orders_results->oid;
				$o_no = $search_in_orders_results->o_no;
				$o_notes = $search_in_orders_results->o_notes;
				$o_cid = $search_in_orders_results->cid;
				@$o_in_date = $search_in_orders_results->in_date;
				@$o_out_date = $search_in_orders_results->out_date;
				@$o_in_date = date("d.m.Y", $o_in_date);
				@$o_out_date = date("d.m.Y", $o_out_date);
											
				$o_link = get_home_url()."/wdm/wysylka/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_clients_shipping_search($search_query){
	global $wpdb;
	
	$search_in_clients_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_name LIKE '%$search_query%' OR c_address LIKE '%$search_query%' OR c_nip LIKE '%$search_query%' OR c_per LIKE '%$search_query%' OR c_tel LIKE '%$search_query%' OR c_email LIKE '%$search_query%' ORDER BY c_name ASC");
	if(!empty($search_in_clients_results)){
		?>
		<p>Klienci:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_clients_results as $search_in_clients_results ){
				$cid = $search_in_clients_results->cid;
				$c_name = $search_in_clients_results->c_name;
				$c_tel = $search_in_clients_results->c_tel;
				$c_per = $search_in_clients_results->c_per;
				$c_link = "#";//get_home_url()."/ksiegowosc/klienci/detale-klienta/?cid=".$cid;
				
				$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE cid='$cid' ORDER BY o_no ASC");
				if(!empty($search_in_orders_results)){
					foreach ( $search_in_orders_results as $search_in_orders_results ){
					$oid = $search_in_orders_results->oid;
					$o_no = $search_in_orders_results->o_no;
					$o_link = get_home_url()."/wdm/wysylka/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td><?php echo $o_no;?></td><td><?php echo $c_name;?></td><td><?php echo $c_per;?></td><td><?php echo "tel.: ".$c_tel;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
					}
				}
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_orders_delivery_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='30' AND o_status<'40' AND p_type='2' ORDER BY o_no ASC");
	if(!empty($search_in_orders_results)){
	?>
		<p>Zamówienia - Dostawa:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_orders_results as $search_in_orders_results ){
				$oid = $search_in_orders_results->oid;
				$o_no = $search_in_orders_results->o_no;
				$o_notes = $search_in_orders_results->o_notes;
				$o_cid = $search_in_orders_results->cid;
				@$o_in_date = $search_in_orders_results->in_date;
				@$o_out_date = $search_in_orders_results->out_date;
				@$o_in_date = date("d.m.Y", $o_in_date);
				@$o_out_date = date("d.m.Y", $o_out_date);
											
				$o_link = get_home_url()."/wdm/dostawa/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_orders_asembly_search($search_query){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;

	$search_in_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE (o_no LIKE '%$search_query%' OR o_notes LIKE '%$search_query%') AND o_status>='30' AND o_status<'46' AND p_type='3' ORDER BY o_no ASC");
	if(!empty($search_in_orders_results)){
	?>
		<p>Zamówienia - Montaż:</p>
		<table>
		<tbody>
		<?php
		foreach ( $search_in_orders_results as $search_in_orders_results ){
				$oid = $search_in_orders_results->oid;
				$o_no = $search_in_orders_results->o_no;
				$o_notes = $search_in_orders_results->o_notes;
				$o_cid = $search_in_orders_results->cid;
				@$o_in_date = $search_in_orders_results->in_date;
				@$o_out_date = $search_in_orders_results->out_date;
				@$o_in_date = date("d.m.Y", $o_in_date);
				@$o_out_date = date("d.m.Y", $o_out_date);
											
				$o_link = get_home_url()."/wdm/montaz/detale-zamowienia/?order_id=".$oid;
				?>
				<tr onclick="location.href='<?php echo $o_link;?>'" style="cursor: pointer;">
					<td width="150px"><?php echo $o_no;?></td><td><?php echo get_client_by_id($o_cid);?></td><td width="175px;"><?php echo "Data przyjęcia ".$o_in_date;?></td><td width="175px;"><?php echo "Data realizaji ".$o_out_date;?></td><td style="text-align:center; width:35px;"><a href="<?php echo $o_link;?>"><i class='far fa-eye'></i></a></td>
				</tr>
				<?php
		}
		?>
		</tbody>
		</table>
		<br/>
		<?php
	}
}

function mm_map_clusters(){
	?>
	<script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.53.1/mapbox-gl.js'></script>
    <link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.53.1/mapbox-gl.css' rel='stylesheet' />
    <div id='map'></div>
    <div class="loader loader--style1" title="&nbsp;" id="loader">
        <svg version="1.1" id="loader-1" xmlns="https://www.w3.org/2000/svg" xmlns:xlink="https://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 40 40" enable-background="new 0 0 40 40" xml:space="preserve">
            <path opacity="0.2" fill="#000" d="M20.201,5.169c-8.254,0-14.946,6.692-14.946,14.946c0,8.255,6.692,14.946,14.946,14.946
    s14.946-6.691,14.946-14.946C35.146,11.861,28.455,5.169,20.201,5.169z M20.201,31.749c-6.425,0-11.634-5.208-11.634-11.634
    c0-6.425,5.209-11.634,11.634-11.634c6.425,0,11.633,5.209,11.633,11.634C31.834,26.541,26.626,31.749,20.201,31.749z" />
            <path fill="#000" d="M26.013,10.047l1.654-2.866c-2.198-1.272-4.743-2.012-7.466-2.012h0v3.312h0
    C22.32,8.481,24.301,9.057,26.013,10.047z">
                <animateTransform attributeType="xml" attributeName="transform" type="rotate" from="0 20 20" to="360 20 20" dur="0.5s" repeatCount="indefinite" />
            </path>
        </svg>
        <br/>wczytuje dane
    </div>
    <script>
	mapboxgl.accessToken = 'pk.eyJ1IjoicGlvdHJraWpvd3NraSIsImEiOiJjanQ1aXZwMW8wNmR4NGFtczlkbWRteTA1In0.LjpFFDhNIi9o7Db-RE31SA';
	var map = new mapboxgl.Map({
	container: 'map',
	style: 'mapbox://styles/piotrkijowski/cjt5jz65713ie1fpp22829gsw',
	center: [19.500000, 52.000000],
	zoom: 5.25,
	maxZoom: 20,
	minZoom: 5.25,
	});
	 
	map.on('load', function() {
	// Add a new source from our GeoJSON data and set the
	// 'cluster' option to true. GL-JS will add the point_count property to your source data.
	map.addSource("earthquakes", {
	type: "geojson",
	// Point to GeoJSON data. This example visualizes all M1.0+ earthquakes
	// from 12/22/15 to 1/21/16 as logged by USGS' Earthquake hazards program.
	data: "<?php echo get_template_directory_uri()."/orders_map.php";?>",
	cluster: true,
	clusterMaxZoom: 20, // Max zoom to cluster points on
	clusterRadius: 5 // Radius of each cluster when clustering points (defaults to 50)
	});
	 
	map.addLayer({
	id: "clusters",
	type: "circle",
	source: "earthquakes",
	filter: ["has", "point_count"],
	paint: {
	// Use step expressions (https://docs.mapbox.com/mapbox-gl-js/style-spec/#expressions-step)
	// with three steps to implement three types of circles:
	//   * Blue, 20px circles when point count is less than 100
	//   * Yellow, 30px circles when point count is between 100 and 750
	//   * Pink, 40px circles when point count is greater than or equal to 750
	"circle-color": [
	"step",
	["get", "point_count"],
	"#51bbd6",
	2,
	"#f1f075",
	5,
	"#f28cb1"
	],
	"circle-radius": [
	"step",
	["get", "point_count"],
	7,
	2,
	10,
	5,
	20
	]
	}
	});
				 
	map.addLayer({
	id: "cluster-count",
	type: "symbol",
	source: "earthquakes",
	filter: ["has", "point_count"],
	layout: {
	"text-field": "{point_count_abbreviated}",
	"text-font": ["DIN Offc Pro Medium", "Arial Unicode MS Bold"],
	"text-size": 12
	}
	});
	 
	map.addLayer({
	id: "unclustered-point",
	type: "symbol",
	source: "earthquakes",
	filter: ["!", ["has", "point_count"]],
	layout:{
    "icon-image": "{icon}",
	"icon-ignore-placement": true,
    "icon-allow-overlap": true,
	}
	});
	
	//Hide loading bar once tiles from geojson are loaded
	map.on('data', function(e) {
		if (e.dataType === 'source' && e.sourceId === 'earthquakes') {
			document.getElementById("loader").style.visibility = "hidden";
		}
	})
	 
	// inspect a cluster on click
	map.on('click', 'clusters', function (e) {
	var features = map.queryRenderedFeatures(e.point, { layers: ['clusters'] });
	var clusterId = features[0].properties.cluster_id;
	map.getSource('earthquakes').getClusterExpansionZoom(clusterId, function (err, zoom) {
	if (err)
	return;
	 
	map.easeTo({
	center: features[0].geometry.coordinates,
	zoom: zoom
	});
	});
	});
	 
	map.on('mouseenter', 'clusters', function (e) {
		map.getCanvas().style.cursor = 'pointer';
		//var coordinates = e.features[0].geometry.coordinates.slice();
		//var description =  e.features[0].toSource();
		
		//var bbox = [[e.point.x - 20, e.point.y - 20], [e.point.x + 20, e.point.y + 20]];
		//var features1 = map.queryRenderedFeatures(bbox);
		//var filter = features1.reduce(function(memo, feature) {
		//memo.push(feature.properties.short_stat);
		//return memo;
		//}, ['in', 'short_stat']);
		//map.setFilter("allpoints", filter);
		//console.log(filter);
		//description = JSON.stringify(features, null, 2);
				
		//while (Math.abs(e.lngLat.lng - coordinates[0]) > 180) {
		//	coordinates[0] += e.lngLat.lng > coordinates[0] ? 360 : -360;
		//}
		//popup.setLngLat(coordinates)
		//.setHTML(description)
		//.addTo(map);
	});
	map.on('mouseleave', 'clusters', function () {
		map.getCanvas().style.cursor = '';
		popup.remove();
	});
	
	// Create a popup, but don't add it to the map yet.
    var popup = new mapboxgl.Popup({
		closeButton: false,
		closeOnClick: false
    });
     
    map.on('mouseenter', 'unclustered-point', function(e) {
    // Change the cursor style as a UI indicator.
    map.getCanvas().style.cursor = 'pointer';
     
    var coordinates = e.features[0].geometry.coordinates.slice();
    var description = e.features[0].properties.description;
     
    // Ensure that if the map is zoomed out such that multiple
    // copies of the feature are visible, the popup appears
    // over the copy being pointed to.
    while (Math.abs(e.lngLat.lng - coordinates[0]) > 180) {
    coordinates[0] += e.lngLat.lng > coordinates[0] ? 360 : -360;
    }
     
    // Populate the popup and set its coordinates
    // based on the feature found.
    popup.setLngLat(coordinates)
    .setHTML(description)
    .addTo(map);
    });
     
    map.on('mouseleave', 'unclustered-point', function() {
    map.getCanvas().style.cursor = '';
    popup.remove();
    });
	});
	
	map.addControl(new mapboxgl.FullscreenControl());
	</script>
    <br/><br/>
    <?php
	//echo get_template_directory_uri()."/orders_map.php";
}

function mm_map_new(){
	global $wpdb;
	?>
    <script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.53.1/mapbox-gl.js'></script>
	<link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.53.1/mapbox-gl.css' rel='stylesheet' />
    <style>
	#map { width:100%; height:600px; }
	.mapboxgl-popup {
	max-width: 400px;
	font: 12px/20px 'Helvetica Neue', Arial, Helvetica, sans-serif;
	}
	</style>
    <div id='map'></div><br/><br/>
	<script>
    mapboxgl.accessToken = 'pk.eyJ1IjoicGlvdHJraWpvd3NraSIsImEiOiJjanQ1aXZwMW8wNmR4NGFtczlkbWRteTA1In0.LjpFFDhNIi9o7Db-RE31SA';
	const map = new mapboxgl.Map({
	container: 'map',
	style: 'mapbox://styles/piotrkijowski/cjt5jz65713ie1fpp22829gsw',
	center: [19.500000, 52.000000],
	zoom: 5.25,
	maxZoom: 12,
	minZoom: 5.25,
	});
     
    map.on('load', function() {
     
    // Add a layer showing the places.
    map.addLayer({
    "id": "places",
    "type": "symbol",
    "source": {
    "type": "geojson",
    "data": {
    "type": "FeatureCollection",
    "features": [	
	
	<?php
		$old_rid="";
		
		//$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_type!='7' AND p_type!='4' ORDER BY oid");
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders ORDER BY rid");
		$test="";
		$lat = "";
		$lon = "";
		$offset = "0";
		foreach ( $get_orders_results as $get_orders_results ){
			$rid = "";
			$marker_icon = "";
			$count_time ="1";
			$offset = "0";
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$rid = $get_orders_results->rid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			$out_date_in_s = $get_orders_results->out_date;
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$p_type = $get_orders_results->p_type;
			$o_status = $get_orders_results->o_status;
			
			$get_del_type_results = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$p_type' LIMIT 0, 1");
			foreach ( $get_del_type_results as $get_del_type_results ){
				$pt_name=$get_del_type_results->pt_name;
			}
			
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$r_name=$get_client_results->r_name;
				$r_per=$get_client_results->r_per;
				$r_tel=$get_client_results->r_tel;
				$r_address=$get_client_results->r_address;
			}
			
			$os_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$o_status' LIMIT 0, 1");
			foreach ( $os_results as $os_results ){
				$os_code = $os_results->os_code;
				$os_name = $os_results->os_name;
				$os_desc = $os_results->os_desc;
			}
			
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			
			switch ($p_type){
				case 1:
					$marker_icon.="shipping";
					break;
				case 2:
					$marker_icon.="delivery";
					break;
				case 3:
					$marker_icon.="asembly";
					break;
				default:
					$marker_icon.="mm_marker";
					break;
			}
			
			$marker_icon.="_";
			
			$twodays = "172800";
			$sevendays = "592200";
			$cuttent_date = time();
			
			if($cuttent_date<=($out_date_in_s-$sevendays)){
				$marker_icon.="green";
			}elseif($cuttent_date>=($out_date_in_s-$sevendays) && $cuttent_date<=($out_date_in_s-$twodays)){
				$marker_icon.="orange";		
			}else{
				$marker_icon.="red";		
			}
			
			$test = geocode($r_address);
			$lat = $test[0];
			$lon = $test[1];
			
			if($old_rid==$rid){
				$count_time++;
				$offset = $count_time * 10;				
			}else{
				$count_time="1";	
			}
			$old_rid = $rid;
			$maker =  get_template_directory_uri()."/img/mm_marker.png";
			if($lat!="" && $lon!="" && $o_status!="34" && $o_status!="40" && $o_status!="46" && $o_status!="49"){
				?>
				//--------------------------------------------------------------------------------------
				{
					"type": "Feature",
					"properties": {
						"description": "<strong><?php echo $o_no;?></strong><br/><?php echo $r_name;?><br/>Sposób realizacji: <strong><?php echo $pt_name;?></strong><br/>Termin realizacji: <strong><?php echo $out_date;?></strong><br/>Opiekun zamówienia:  <?php echo $u_name;?><br/>Status: <?php echo $os_name;?>",
						"icon": "<?php echo $marker_icon;?>",
						"name":"<?php echo $count_time;?>",
						"offset": "<?php echo $offset;?>"
					},
					"geometry": {
						"type": "Point",
						"coordinates": [<?php echo $lon;?>, <?php echo $lat;?>]
					}
				},
				//--------------------------------------------------------------------------------------
				<?php
			}
			$count_time="1";
			$offset = "0";
			//get_order_status($o_status);
		}
	?>
	]
    }
    },
    "layout": {
	"text-field": "{name}",
	"text-offset": [0.5,0.5],
    "icon-image": "{icon}",
	"icon-ignore-placement": true,
    "icon-allow-overlap": true,
	"icon-offset": [0, 0]
    }
    });
     
    // Create a popup, but don't add it to the map yet.
    var popup = new mapboxgl.Popup({
    closeButton: false,
    closeOnClick: false
    });
     
    map.on('mouseenter', 'places', function(e) {
    // Change the cursor style as a UI indicator.
    map.getCanvas().style.cursor = 'pointer';
     
    var coordinates = e.features[0].geometry.coordinates.slice();
    var description = e.features[0].properties.description;
     
    // Ensure that if the map is zoomed out such that multiple
    // copies of the feature are visible, the popup appears
    // over the copy being pointed to.
    while (Math.abs(e.lngLat.lng - coordinates[0]) > 180) {
    coordinates[0] += e.lngLat.lng > coordinates[0] ? 360 : -360;
    }
     
    // Populate the popup and set its coordinates
    // based on the feature found.
    popup.setLngLat(coordinates)
    .setHTML(description)
    .addTo(map);
    });
     
    map.on('mouseleave', 'places', function() {
    map.getCanvas().style.cursor = '';
    popup.remove();
    });
    });
    </script>
    <?php
}

function mm_map(){
	global $wpdb;
	?>
    <div id="mm_map" style="height:600px; border:1px solid #999;"><div id="popup"></div></div>
    <br/><br/>
	<script src="https://openlayers.org/en/v4.6.5/build/ol.js"></script>
    <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>-->
    <script>

		var lamarin = ol.proj.fromLonLat([20.00, 52.00]);
		var view = new ol.View({
		  center: lamarin,
		  zoom: 6.25 // 5
		});
		
		var vectorSource = new ol.source.Vector({});
		var places = [
		<?php
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' ORDER BY oid");
		$test="";
		$lat = "";
		$lon = "";
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$rid = $get_orders_results->rid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->r_name;
				$r_per=$get_client_results->r_per;
				$r_tel=$get_client_results->r_tel;
				$r_address=$get_client_results->r_address;
			}
			$test = geocode($r_address);
			$lat = $test[0];
			$lon = $test[1];

			$maker =  get_template_directory_uri()."/img/mm_marker.png";
			if($lat!="" && $lon!=""){
				echo "[".$lon.", ".$lat.", '".$maker."', '#f00', '  ".$c_name."'], \n";
			}
			//get_order_status($o_status);
		}
		?>
		];
		
		var features = [];
		for (var i = 0; i < places.length; i++) {
		  var iconFeature = new ol.Feature({
			geometry: new ol.geom.Point(ol.proj.transform([places[i][0], places[i][1]], 'EPSG:4326', 'EPSG:3857')),
		  });
		
		
		  var iconStyle = new ol.style.Style({
			image: new ol.style.Icon({
			  anchor: [0.5, 0.5],
			  anchorXUnits: 'fraction',
			  anchorYUnits: 'fraction',
			  src: places[i][2],
			  color: places[i][3],
			  crossOrigin: 'anonymous',
			}),

		  });
		     
		  iconFeature.setStyle(iconStyle);
		  vectorSource.addFeature(iconFeature);
		}
				
		var vectorLayer = new ol.layer.Vector({
		  source: vectorSource,
		  updateWhileAnimating: true,
		  updateWhileInteracting: true,
		});
		
		var map = new ol.Map({
		  target: 'mm_map',
		  view: view,
		  layers: [
			new ol.layer.Tile({
			  preload: 3,
			  source: new ol.source.OSM(),
			}),
			vectorLayer,
		  ],
		  loadTilesWhileAnimating: true,
		});
		
		map.on("click", function(e) {
			map.forEachFeatureAtPixel(e.pixel, function (feature, layer) {
				alert("clicked "+e);
			})
		});
		
    </script>
    <?php
}

function mm_product_import(){
	global $wpdb;
	@$page_action = $_POST["action"];
	?>
    <p>Import produktów do bazy danych</p>
    <?php
	if($page_action=="import_data"){
		?><div class="import_log" id="import_log" onload="scrollToBottom()"><?php
		$test = file_get_contents($_FILES['import_file']['tmp_name']);//$_POST["import_file"];
		
		$lines = explode(PHP_EOL, $test);
		$array = array();
		foreach ($lines as $line) {
			$allProducts[] = str_getcsv($line);
		}
		$i = 1;
		foreach ($allProducts as $v) {
		$product_vals = array();
		@$temp_str = implode(";", $allProducts[$i]);
		@$product_vals = explode(";", $temp_str);
		
		
		$product_code = $product_vals[0];
		$product_status = $product_vals[1];
		$product_name = $product_vals[2];
		$product_name = filter_filename_import($product_name);
		$product_desc = $product_vals[3];
		$product_desc = str_replace('\"', '', $product_desc);
		$product_url = $product_vals[4];
		$img_src1 = file_get_contents($product_url, true);
				
		$full_path = wp_get_upload_dir();
		$full_path = $full_path['basedir'];
		$full_path = $full_path."/products/";
		
		$full_path_d = wp_get_upload_dir();
		$full_path_d = $full_path_d['baseurl'];
		$full_path_d = $full_path_d."/products/";
		
		$product_code = strtoupper(str_replace(" ","", $product_code));
		$file_name = filter_filename($product_name);
		
		$path_img = $product_url;
		$file_ext_img = pathinfo($path_img, PATHINFO_EXTENSION);
		
		if($product_code==""){$product_code="MEN";}
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$full_file_name_img = $product_code."_".$file_name."_".$current_time_log.".".$file_ext_img;
		$full_tile_path_img = $full_path."".$full_file_name_img;
		
		//if($product_status!="0"){
			@file_put_contents($full_tile_path_img, $img_src1);
		//}
			
		$disp_img = $full_path_d."".$full_file_name_img;
		$np_date = time();
		?><p>
        Importuje produkt nr <?php echo $i;?>:<br/>
		<?php
		if($product_code!="" && $product_name!=""){
			//--------------------------------------------------------------------------------------------------
			//import exec		
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			$data_log_data = "";
			$data_log_data.="{ x; ".$product_name."; ".$product_desc."; ".$product_code."; ; ; ".$full_file_name_img."; ".$path_img."; ".$product_status."; ".$np_date."; }/n";
			$data_log_data.="/n";
			$wpdb->query("INSERT INTO mm_products (pid, p_name, p_desc, p_code, p_card, p_card_type, p_img, p_img_type, p_status, p_date) VALUES ('', '$product_name', '$product_desc', '$product_code', '', '', '$full_file_name_img','', '$product_status', '$np_date')"  );
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '61', '$user_ID', '$data_log_data @$ipAddress', '$current_time_log')");
			?><img src="<?php echo $disp_img;?>" alt="<?php echo $product_code;?>" class="import_log_img"/><?php
			//--------------------------------------------------------------------------------------------------
		echo $product_code." - ".$product_name." - ".$product_desc." ".$full_file_name_img;
		?>
        <a href="<?php echo $product_url;?>" target="_blank"><?php echo $product_url;?></a>
        <?php
        }else{
      	echo "Brak danych do zaimportowania dla tego produktu.";
        }
        ?>
        </p><?php
		$i++;
		}
		?></div><br/><?php
	}
	
	?>
    <form action="<?php echo get_permalink();?>" method="post" id="import_form" enctype="multipart/form-data">
    	<input type="file" id="import_file" name="import_file" accept=".csv,.txt">
        <!--<textarea id="preview" readonly="readonly" name="preview"></textarea>-->
    	<input type="hidden" name="action" value="import_data" />
    </form>
    <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
        <a href="javascript:void(0)" onclick="submit_import_form();">Importuj produkty</a>
    </div>
    <?php
}

// Non main view functions


function geocode($address){
	$opts = array('http'=>array('header'=>"User-Agent: Mentor Manager 0.0.1\r\n"));
	$context = stream_context_create($opts);
    $address = urlencode($address);
    $url = "https://nominatim.openstreetmap.org/search?q=".$address."&format=json&polygon=1&addressdetails=1";
    $resp_json = file_get_contents($url, false, $context);
    $resp = json_decode($resp_json, true);
    return array($resp[0]['lat'], $resp[0]['lon']);
}

function atts_coutner($aid){
	global $wpdb;
	$atts_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$aid'");
	$lp_counter = 0;
	foreach ( $atts_result as $atts_result ){
		$lp_counter ++;
	}
	echo $lp_counter;
}

function atts_display($aid){
	global $wpdb;
	$lp_counter = 0;
	$atts_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$aid' ORDER BY avid ASC");
	foreach ( $atts_result as $atts_result ){
		$lp_counter ++;
		$att_val=$atts_result->att_val;
		$avid=$atts_result->avid;
		?><div id="nopa_<?php echo $avid;?>"><?php echo $att_val;?> <a href="javascript:void(0)" class="remove_option" onclick="this.parentNode.remove();">&#10005;</a><input type="hidden" value="<?php echo $att_val;?>" name="nopa_<?php echo $avid;?>"/></div><?php
	}
}

function options_display($pid){
	global $wpdb;
	$lp_counter = 0;
	$opts_result = $wpdb->get_results("SELECT * FROM mm_atts_2_products WHERE pid='$pid' ORDER BY id ASC");
	foreach ( $opts_result as $opts_result ){
		$lp_counter ++;
		$aid=$opts_result->aid;
		$opts_name="";
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$aid' ORDER BY aid ASC");
		foreach ( $att_result as $att_result ){
			$opts_name=$att_result->att_name;
		}
		?><div id="nopa_<?php echo $aid;?>"><?php echo $opts_name;?> <a href="javascript:void(0)" class="remove_option" onclick="this.parentNode.remove();">&#10005;</a><input type="hidden" value="<?php echo $aid;?>" name="nopa_<?php echo $aid;?>"/></div><?php
	}
}

function elements_display($pid){
	global $wpdb;
	$lp_counter = 0;
	$opts_result = $wpdb->get_results("SELECT * FROM mm_elements_2_products WHERE pid='$pid' ORDER BY id ASC");
	foreach ( $opts_result as $opts_result ){
		$lp_counter ++;
		$eid=$opts_result->eid;
		$quant=$opts_result->quant;
		$opts_name="";
		$att_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid' ORDER BY eid ASC");
		foreach ( $att_result as $att_result ){
			$e_name=$att_result->e_name;
			$e_code=$att_result->e_code;
			$e_cat=$att_result->e_cat;
		}
		
		$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
		foreach ( $ecats_result as $ecats_result ){
			$ecat_name = $ecats_result->ecat_name;
		}
		
		if($eid!="0"){
		?><tr><td><?php echo $e_code." - ".$e_name." (".$ecat_name.")";?><input type="hidden" name="p_<?php echo $lp_counter;?>" value="<?php echo $eid;?>"></td><td><?php echo $quant;?><input type="hidden" name="q_<?php echo $lp_counter;?>" value="<?php echo $quant;?>"></td><td><a href="javascript:void(0)" onclick="delete_in_row(this)" class="remove_from_order">&#10005;</a></td></tr><?php
		}
	}
	?>
    <script>
		document.getElementById("pcounter").value="<?php echo $lp_counter;?>";
	</script>
    <?php
}

function elements_list($order_id){
	global $wpdb;
	$lp_counter = 0;
	$elements_sumup = array(); 
	?>
    <div id="const_elems_list">
    <p><strong>Według produktów : </strong></p>
	<?php
	$products_result = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
	foreach ( $products_result as $products_result ){
		$pid = $products_result->pid;
		$pquant = $products_result->quant;
		
		$product_details_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' ORDER BY pid ASC");
			foreach ( $product_details_result as $product_details_result ){
				$p_name = $product_details_result->p_name;
				$p_code = $product_details_result->p_code;
			}
		if($p_code!="KD"){
		?>
        <table>
        <tbody>
        <thead>
        <?php echo "Dla ".$pquant." szt. ".$p_name." (".$p_code.")"; ?>
        </thead>
		<?php	
		//echo "Dla ".$pquant." szt. ".$p_name." (".$p_code.") :<br/>";  	
		$opts_result = $wpdb->get_results("SELECT * FROM mm_elements_2_products WHERE pid='$pid' ORDER BY id ASC");
		foreach ( $opts_result as $opts_result ){
			$lp_counter ++;
			$eid=$opts_result->eid;
			$quant=$opts_result->quant;
			$opts_name="";
			$att_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid' ORDER BY eid ASC");
			foreach ( $att_result as $att_result ){
				$e_name=$att_result->e_name;
				$e_code=$att_result->e_code;
				$e_cat=$att_result->e_cat;
				$e_limit = $att_result->e_limit;
				$e_count=$att_result->e_count;
				$final_quant = $pquant*$quant;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			
			$elements_sumup[$eid] += $final_quant;
			
			$count_style = 'color:';
			$final_quant_style = 'color:';
			
			if($e_count<=$e_limit && $e_count>0){
				$count_style = $count_style." orange;";
			}elseif($e_count<=0){
				$count_style = $count_style." red;";
			}else{
				$count_style = $count_style." green;";
			}
			
			if($final_quant<$e_count){
				$final_quant_style = $final_quant_style." green;";
			}
			
			if($e_count==$final_quant){
				$final_quant_style = $final_quant_style." orange;";
			}
			
			if($e_count=="0" || $final_quant>$e_count){
				$final_quant_style = $final_quant_style." red;";
			}
			
			?>
            <tr>
            	<td width="20px"><?php echo $lp_counter;?>.</td>
                <td width="450px"><?php echo $e_code." - ".$e_name." (".$ecat_name.")";?></td>
                <td width="100px"><?php echo $quant." szt. x ". $pquant." konstr. =";?></td>
                <td><strong><?php echo $final_quant;?> szt.</strong></td>
            </tr>
            <?php
			
			//echo " &nbsp; ".$lp_counter.". ".$e_code." - ".$e_name.": ".$quant." szt. x ". $pquant.' konstr. = <strong style="'.$final_quant_style.'">'.$final_quant.' szt.</strong>  <em style="width:20px; display:inline-block;">&nbsp;</em>Dostępnych: <strong style="'.$count_style.'">'.$e_count." szt.</strong><br/>";
		}
		$lp_counter=0;
		//echo "<br/>";
		?>
        </tbody>
        </table>
        <?php
		}
	}
	?>
    <p><strong>Według elementów: </strong></p>
    <table>
    <tbody>
    <?php
	foreach($elements_sumup as $eid_sum => $e_sum) {
		$lp_counter++;
		$element_details_results = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_sum' ORDER BY eid ASC");
			foreach ( $element_details_results as $element_details_results ){
				$e_name=$element_details_results->e_name;
				$e_code=$element_details_results->e_code;
				$e_cat=$element_details_results->e_cat;
				$e_count=$element_details_results->e_count;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			?>
            <tr>
            	<td width="20px;"><?php echo $lp_counter;?>.</td>
            	<td width="570px"><?php echo $e_code." - ".$e_name." (".$ecat_name.")";?></td>
                <td><strong><?php echo $e_sum;?> szt.</strong></td>
            </tr>
            <?php
	}
	?>
    </tbody>
    </table>
    <div style="cursor:pointer; text-align:center;" onclick="show_const_elem_list()"> 
    	<i class="material-icons" style=" font-size:16px;">flip_to_back</i> Zwiń liste.
    </div>
    </div>
    <div id="const_elems_list_short" style="cursor:pointer; text-align:center;" onclick="show_const_elem_list()"> 
    	<i class="material-icons" style=" font-size:16px;">flip_to_front</i> Kliknij aby rozwinąć liste elementów konstrukcyjnych.
    </div>
	<?php
}

function elements_list_special($order_id){
	global $wpdb;
	$lp_counter = 0;
	$elements_sumup = array(); 
	?>
    <div id="const_elems_list">
    <p><strong>Według produktów : </strong></p>
	<?php
	$products_result = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
	foreach ( $products_result as $products_result ){
		$pid = $products_result->pid;
		$pquant = $products_result->quant;
		
		$product_details_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' ORDER BY pid ASC");
			foreach ( $product_details_result as $product_details_result ){
				$p_name = $product_details_result->p_name;
				$p_code = $product_details_result->p_code;
			}
		if($p_code!="KD"){
		?>
        <table>
        <tbody>
        <thead>
        <?php echo "Dla ".$pquant." szt. ".$p_name." (".$p_code.")"; ?>
        </thead>
		<?php	
		//echo "Dla ".$pquant." szt. ".$p_name." (".$p_code.") :<br/>";  	
		$opts_result = $wpdb->get_results("SELECT * FROM mm_elements_2_products WHERE pid='$pid' ORDER BY id ASC");
		foreach ( $opts_result as $opts_result ){
			$lp_counter ++;
			$eid=$opts_result->eid;
			$quant=$opts_result->quant;
			$opts_name="";
			$att_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid' ORDER BY eid ASC");
			foreach ( $att_result as $att_result ){
				$e_name=$att_result->e_name;
				$e_code=$att_result->e_code;
				$e_cat=$att_result->e_cat;
				$e_limit=$att_result->e_limit;
				$e_count=$att_result->e_count;
				$final_quant = $pquant*$quant;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			
			$elements_sumup[$eid] += $final_quant;
			
			$count_style = 'color:';
			$final_quant_style = 'color:';
			
			if($e_count<=$e_limit && $e_count>0){
				$count_style = $count_style." orange;";
			}elseif($e_count<=0){
				$count_style = $count_style." red;";
			}else{
				$count_style = $count_style." green;";
			}
			
			if($final_quant<$e_count){
				$final_quant_style = $final_quant_style." green;";
			}
			
			if($e_count==$final_quant){
				$final_quant_style = $final_quant_style." orange;";
			}
			
			if($e_count=="0" || $final_quant>$e_count){
				$final_quant_style = $final_quant_style." red;";
			}
			
			?>
            <tr>
            	<td width="20px"><?php echo $lp_counter;?>.</td>
                <td width="250px"><?php echo $e_code." - ".$e_name." (".$ecat_name.")";?></td>
                <td width="100px"><?php echo $quant." szt. x ". $pquant." konstr. =";?></td>
                <td><strong style=" <?php echo $final_quant_style;?>"><?php echo $final_quant;?> szt.</strong></td>
                <td>Dostępnych: <strong style=" <?php echo $count_style;?>"><?php echo $e_count;?> szt.</strong></td>
            </tr>
            <?php
			
			//echo " &nbsp; ".$lp_counter.". ".$e_code." - ".$e_name.": ".$quant." szt. x ". $pquant.' konstr. = <strong style="'.$final_quant_style.'">'.$final_quant.' szt.</strong>  <em style="width:20px; display:inline-block;">&nbsp;</em>Dostępnych: <strong style="'.$count_style.'">'.$e_count." szt.</strong><br/>";
		}
		$lp_counter=0;
		//echo "<br/>";
		?>
        </tbody>
        </table>
        <?php
		}
	}
	?>
    <p><strong>Według elementów: </strong></p>
    <table>
    <tbody>
    <?php
	foreach($elements_sumup as $eid_sum => $e_sum) {
		$lp_counter++;
		$element_details_results = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_sum' ORDER BY eid ASC");
			foreach ( $element_details_results as $element_details_results ){
				$e_name=$element_details_results->e_name;
				$e_code=$element_details_results->e_code;
				$e_cat=$element_details_results->e_cat;
				$e_limit=$element_details_results->e_limit;
				$e_count=$element_details_results->e_count;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			
			$count_style = 'color:';
			$final_quant_style = 'color:';
			
			if($e_count<=$e_limit && $e_count>0){
				$count_style = $count_style." orange;";
			}elseif($e_count<=0){
				$count_style = $count_style." red;";
			}else{
				$count_style = $count_style." green;";
			}
			
			if($e_sum<$e_count){
				$final_quant_style = $final_quant_style." green;";
			}
			
			if($e_count==$e_sum){
				$final_quant_style = $final_quant_style." orange;";
			}
			
			if($e_count=="0" || $e_sum>$e_count){
				$final_quant_style = $final_quant_style." red;";
			}
			?>
            <tr>
            	<td width="20px;"><?php echo $lp_counter;?>.</td>
            	<td width="370px"><?php echo $e_code.' - '.$e_name.' ('.$ecat_name.')';?></td>
                <td><strong style=" <?php echo $final_quant_style;?>"><?php echo $e_sum;?> szt.</strong></td>
                <td>Dostępnych: <strong style=" <?php echo $count_style;?>"><?php echo $e_count;?> szt.</strong></td>
            </tr>
            <?php
	}
	?>
    </tbody>
    </table>
    <div style="cursor:pointer; text-align:center;" onclick="show_const_elem_list()"> 
    	<i class="material-icons" style=" font-size:16px;">flip_to_back</i> Zwiń liste.
    </div>
    </div>
    <div id="const_elems_list_short" style="cursor:pointer; text-align:center;" onclick="show_const_elem_list()"> 
    	<i class="material-icons" style=" font-size:16px;">flip_to_front</i> Kliknij aby rozwinąć liste elementów konstrukcyjnych.
    </div>
	<?php
}

function elements_list_rnp($order_id){
	global $wpdb;
	$lp_counter = 0;
	$elements_sumup=array();
	$oid_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$order_id'");
	foreach ( $oid_results as $oid_results ){
		$o_no = $oid_results->o_no;
		$cid_back = $oid_results->cid;
	}
	
	$result_c_step_back = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid_back'");
	foreach ( $result_c_step_back as $result_c_step_back ){
		$c_name_back = $result_c_step_back->c_name;
	}
	?>
    <p style="border:2px solid #000; padding:15px 10px 15px 10px; border-radius:20px;"><strong>Lista elementów konstrukcyjnych dla <?php echo $o_no." - ".$c_name_back;?></strong></p>
    <div style="border:2px solid #000; padding:15px 10px 15px 10px; border-radius:20px;">
	<?php
	?>
	<p><strong>Według produktów : </strong></p>
	<?php
	$products_result = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$order_id' ORDER BY id ASC");
	foreach ( $products_result as $products_result ){
		$pid = $products_result->pid;
		$pquant = $products_result->quant;
		
		$product_details_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' ORDER BY pid ASC");
			foreach ( $product_details_result as $product_details_result ){
				$p_name = $product_details_result->p_name;
				$p_code = $product_details_result->p_code;
			}
		if($p_code!="KD"){
		?>
        <table>
        <tbody>
        <thead>
        <?php echo "Dla ".$pquant." szt. ".$p_name." (".$p_code.")"; ?>
        </thead>
		<?php	
		//echo "Dla ".$pquant." szt. ".$p_name." (".$p_code.") :<br/>";  	
		$opts_result = $wpdb->get_results("SELECT * FROM mm_elements_2_products WHERE pid='$pid' ORDER BY id ASC");
		foreach ( $opts_result as $opts_result ){
			$lp_counter ++;
			$eid=$opts_result->eid;
			$quant=$opts_result->quant;
			$opts_name="";
			$att_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid' ORDER BY eid ASC");
			foreach ( $att_result as $att_result ){
				$e_name=$att_result->e_name;
				$e_code=$att_result->e_code;
				$e_cat=$att_result->e_cat;
				$e_limit=$att_result->e_limit;
				$e_count=$att_result->e_count;
				$final_quant = $pquant*$quant;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			
			$elements_sumup[$eid] += $final_quant;
			
			$count_style = 'color:';
			$final_quant_style = 'color:';
			
			if($e_count<=$e_limit && $e_count>0){
				$count_style = $count_style." orange;";
			}elseif($e_count<=0){
				$count_style = $count_style." red;";
			}else{
				$count_style = $count_style." green;";
			}
			
			if($final_quant<$e_count){
				$final_quant_style = $final_quant_style." green;";
			}
			
			if($e_count==$final_quant){
				$final_quant_style = $final_quant_style." orange;";
			}
			
			if($e_count=="0" || $final_quant>$e_count){
				$final_quant_style = $final_quant_style." red;";
			}
			
			?>
            <tr>
            	<td width="20px"><?php echo $lp_counter;?>.</td>
                <td width="400px"><?php echo $e_code." - ".$e_name." (".$ecat_name.")";?></td>
                <td width="150px"><?php echo $quant." szt. x ". $pquant." konstr. =";?></td>
                <td><strong><?php echo $final_quant;?> szt.</strong></td>
            </tr>
            <?php
			
			//echo " &nbsp; ".$lp_counter.". ".$e_code." - ".$e_name.": ".$quant." szt. x ". $pquant.' konstr. = <strong style="'.$final_quant_style.'">'.$final_quant.' szt.</strong>  <em style="width:20px; display:inline-block;">&nbsp;</em>Dostępnych: <strong style="'.$count_style.'">'.$e_count." szt.</strong><br/>";
		}
		$lp_counter=0;
		//echo "<br/>";
		?>
        </tbody>
        </table>
        <?php
		}
	}
	?>
    <p><strong>Według elementów: </strong></p>
    <table>
    <tbody>
    <?php
	foreach($elements_sumup as $eid_sum => $e_sum) {
		$lp_counter++;
		$element_details_results = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_sum' ORDER BY eid ASC");
			foreach ( $element_details_results as $element_details_results ){
				$e_name=$element_details_results->e_name;
				$e_code=$element_details_results->e_code;
				$e_cat=$element_details_results->e_cat;
				$e_count=$element_details_results->e_count;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			?>
            <tr>
            	<td width="20px;"><?php echo $lp_counter;?>.</td>
            	<td width="570px"><?php echo $e_code.' - '.$e_name.' ('.$ecat_name.')';?></td>
                <td><strong><?php echo $e_sum;?> szt.</strong></td>
            </tr>
            <?php
	}
	?>
    </tbody>
    </table>
    <?php
	?>
    </div>
	<?php
}

function mm_mag_current_demand(){
	global $wpdb;
	$lp_counter="0";
	$elements_sumup = array();
	$elements_time_product = 0; 
	?>
    <p>Zapotrzebowanie vs. stan magazynowy elementów produkcyjnych:</p>
    <table class="ordersTable">
    <thead>
    	<tr style="font-size:14px; color:#FFF;">
            <td width="20px;" style="font-weight:bold;">lp. </td>
            <td width="450px" style="font-weight:bold;">Element</td>
            <td width="200px;" style="font-weight:bold;">Zapotrzebowanie</td>
            <td width="200px;" style="font-weight:bold;">Dostępne</td>
        </tr>
    </thead>
    <tfoot>
    	<tr style="font-size:14px; color:#FFF; font-weight:bold;">
            <td width="20px;">&nbsp;</td>
            <td width="450px">&nbsp;</td>
            <td width="200px;">&nbsp;</td>
            <td width="200px;">&nbsp;</td>
        </tr>
    </tfoot>
    <tbody>
	<?php
	
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_lead!='0' ORDER BY oid ASC");
	foreach ( $get_orders_results as $get_orders_results ){
		$oid = $get_orders_results->oid;
		$o_status = $get_orders_results->o_status;
		
		if($o_status>="3" && $o_status<"30"){
		$get_products_2_order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
		foreach ( $get_products_2_order_results as $get_products_2_order_results ){
			$pid = $get_products_2_order_results->pid;
			$p_quant = $get_products_2_order_results->quant;
			
			$get_element_2_product_results = $wpdb->get_results("SELECT * FROM mm_elements_2_products WHERE pid='$pid' ORDER BY id ASC");
			foreach ( $get_element_2_product_results as $get_element_2_product_results ){
				 $eid = $get_element_2_product_results->eid;
				 $e_quant = $get_element_2_product_results->quant;
				 $elements_time_product = $p_quant*$e_quant;
				 
				 $elements_sumup[$eid] += $elements_time_product;
			}
			
		}
		}
		
		if($o_status>="51" && $o_status<"53"){
		$get_products_2_order_results1 = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
		foreach ( $get_products_2_order_results1 as $get_products_2_order_results1 ){
			$pid1 = $get_products_2_order_results1->pid;
			$p_quant1 = $get_products_2_order_results1->quant;
			
			$get_element_2_product_results1 = $wpdb->get_results("SELECT * FROM mm_elements_2_products WHERE pid='$pid1' ORDER BY id ASC");
			foreach ( $get_element_2_product_results1 as $get_element_2_product_results1 ){
				 $eid1 = $get_element_2_product_results1->eid;
				 $e_quant1 = $get_element_2_product_results1->quant;
				 $elements_time_product1 = $p_quant1*$e_quant1;
				 
				 $elements_sumup[$eid1] += $elements_time_product1;
			}
			
		}
		}
	}
	
	foreach($elements_sumup as $eid_sum => $e_sum) {
		$lp_counter++;
		$element_details_results = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid_sum' ORDER BY eid ASC");
			foreach ( $element_details_results as $element_details_results ){
				$e_name=$element_details_results->e_name;
				$e_code=$element_details_results->e_code;
				$e_cat=$element_details_results->e_cat;
				$e_limit=$element_details_results->e_limit;
				$e_count=$element_details_results->e_count;
			}
			
			$ecats_result = $wpdb->get_results("SELECT * FROM mm_elements_category WHERE ecat_id='$e_cat' ORDER BY ecat_id ASC");
			foreach ( $ecats_result as $ecats_result ){
				$ecat_name = $ecats_result->ecat_name;
			}
			
			$count_style = "color: ";
			if($e_count<=$e_limit && $e_count>0){
				$count_style = $count_style." orange;";
			}elseif($e_count<=0){
				$count_style = $count_style." red;";
			}else{
				$count_style = $count_style." green;";
			}
			
			$final_quant_style = "color: ";
			if($e_sum<$e_count){
				$final_quant_style = $final_quant_style." green;";
			}
			
			if($e_count==$e_sum){
				$final_quant_style = $final_quant_style." orange;";
			}
			
			if($e_count=="0" || $e_sum>$e_count){
				$final_quant_style = $final_quant_style." red;";
			}
			?>
            <tr>
            	<td width="20px;"><?php echo $lp_counter;?>.</td>
            	<td width="450px"><?php echo $e_code.' - '.$e_name.' ('.$ecat_name.')';?></td>
                <td width="200px;"><strong style=" <?php echo $final_quant_style;?>"><?php echo $e_sum;?> szt.</strong></td>
                <td><strong style=" <?php echo $count_style;?>"><?php echo $e_count;?> szt.</strong></td>
            </tr>
            <?php
	}
	?>
    </tbody>
    </table>
    <?php
}

function npo_dropdown(){
	global $wpdb;
	$opt_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE att_status='1' ORDER BY att_name ASC");
	?><option value="">---</option><?php
	foreach ( $opt_result as $opt_result ){
		$att_name=$opt_result->att_name;
		$aid=$opt_result->aid;
		?><option value="<?php echo $aid;?>"><?php echo $att_name;?></option><?php
	}
}

function npc_dropdown($p_category){
	global $wpdb;
	if($p_category==NULL){
		$p_category="0";
	}
	$opt_result = $wpdb->get_results("SELECT * FROM mm_products_category WHERE pcat_status='1' ORDER BY pcat_id ASC");
	?><option value="">---</option><?php
	foreach ( $opt_result as $opt_result ){
		$att_name=$opt_result->pcat_name ;
		$aid=$opt_result->pcat_id;
		?><option value="<?php echo $aid;?>" <?php if($p_category==$aid){?>selected="selected"<?php }?> ><?php echo $att_name;?></option><?php
	}
}

function get_client_data($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$cid = $order_results->cid;
	}
	
	$client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_results as $client_results ){
		$cid = $client_results->cid;
		$c_name = $client_results->c_name;
		$c_address= preg_replace( "/[\n]/", "<br/>", $client_results->c_address );
		$c_nip= $client_results->c_nip;
		$c_per= $client_results->c_per;
		$c_tel= $client_results->c_tel;
		$c_email = $client_results->c_email;
	}
	
	$sid_saved = "";
	$s_no_saved = "";
	$s_name = "";
	$get_s_log_results = $wpdb->get_results("SELECT * FROM mm_ship_log WHERE oid='$oid' ORDER BY id DESC LIMIT 0, 1");
	foreach ( $get_s_log_results as $get_s_log_results ){
		$sid_saved = $get_s_log_results->sid;
		$s_no_saved = $get_s_log_results->s_no;
		
		$get_shippers_results = $wpdb->get_results("SELECT * FROM mm_shippers WHERE sid='$sid_saved' ORDER BY sid ASC LIMIT 0, 1");
		foreach ( $get_shippers_results as $get_shippers_results ){
			$s_name = $get_shippers_results->s_name;
		}
	}
	?>
    Dane Klienta:<br/><br/>
    <p><strong><?php echo $c_name;?></strong></p>
    <p><strong><?php echo $c_address;?></strong></p>
    <p>NIP: <strong><?php echo $c_nip;?></strong></p>
    <p>Osoba zamawiająca: <strong><?php echo $c_per;?></strong></p>
    <p>Tel.: <strong><?php echo $c_tel;?></strong></p>
    <p>E-Mail: <strong><?php echo $c_email;?></strong></p>
    <?php if($s_no_saved!=""){ ?>
    <br/><br/>
    <p>Przesyłka obsługiwana prze: <strong><?php echo $s_name;?></strong></p>
    <p>Numer przesyłki: <strong><?php echo $s_no_saved;?></strong></p>
    <?php } ?>
    <?php
}

function get_client_production_data($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$cid = $order_results->cid;
	}
	
	$client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_results as $client_results ){
		$cid = $client_results->cid;
		$c_name = $client_results->c_name;
		$c_address= preg_replace( "/[\n]/", "<br/>", $client_results->c_address );
		$c_nip= $client_results->c_nip;
		$c_per= $client_results->c_per;
		$c_tel= $client_results->c_tel;
		$c_email = $client_results->c_email;
	}
	?>
    Klient:<br/>
    <p><strong><?php echo $c_name;?></strong></p>
    <p><strong><?php echo $c_address;?></strong></p>
    <?php
}

function get_payer_data($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$pyid = $order_results->pyid;
	}
	
	$client_results = $wpdb->get_results("SELECT * FROM mm_payers WHERE pyid='$pyid' LIMIT 0, 1");
	foreach ( $client_results as $client_results ){
		$py_name = $client_results->py_name;
		$py_address= preg_replace( "/[\n]/", "<br/>", $client_results->py_address );
		$py_nip= $client_results->py_nip;
		$py_per= $client_results->py_per;
		$py_tel= $client_results->py_tel;
	}
	?>
    Dane Płatnika:<br/><br/>
    <p><strong><?php echo @$py_name;?></strong></p>
    <p><strong><?php echo @$py_address;?></strong></p>
    <p>NIP: <strong><?php echo @$py_nip;?></strong></p>
    <p>Osoba do kontaktu: <strong><?php echo @$py_per;?></strong></p>
    <p>Tel.: <strong><?php echo @$py_tel;?></strong></p>
    <?php
}

function get_delivery_data($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$rid = $order_results->rid;
	}
	
	$recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid' LIMIT 0, 1");
	foreach ( $recipient_results as $recipient_results ){
		$rid = $recipient_results->rid;
		$r_name = $recipient_results->r_name;
		$r_address= preg_replace( "/[\n]/", "<br/>", $recipient_results->r_address );
		$r_per= $recipient_results->r_per;
		$r_tel= $recipient_results->r_tel;
	}
	?>
    Dane Odbiorcy:<br/><br/>
    <p><strong><?php echo @$r_name;?></strong></p>
    <p><strong><?php echo @$r_address;?></strong></p>
    <p>Osoba do kontaktu: <strong><?php echo @$r_per;?></strong></p>
    <p>Tel.: <strong><?php echo @$r_tel;?></strong></p>
    <?php
}

function get_order_types($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$cid = $order_results->cid;
		$o_type = $order_results->o_type;
		$p_type = $order_results->p_type;
		$out_date = $order_results->out_date;
		@$out_date = date('d.m.Y',$out_date);
		$u_date = $order_results->u_date;
		if($u_date!=""){
		@$u_date = date('d.m.Y',$u_date);
		}
	}
	
	$o_type_results = $wpdb->get_results("SELECT * FROM mm_o_types WHERE id='$o_type' AND t_status='1' LIMIT 0, 1");
	foreach ( $o_type_results as $o_type_results ){
		$t_name = $o_type_results->t_name;
	}
	
	$p_type_results = $wpdb->get_results("SELECT * FROM mm_p_types WHERE id='$p_type' AND pt_status='1' LIMIT 0, 1");
	foreach ( $p_type_results as $p_type_results ){
		$pt_name = $p_type_results->pt_name;
	}
	?>
    <p>Rodzaj zamówienia: <strong><?php echo $t_name;?></strong></p>
    <p>Sposób realizacji: <strong><?php echo $pt_name;?></strong></p>
    <p>Termin realizacji: <strong><?php echo $out_date;?></strong></p>
    <p>Data podpisania zlecenia/umowy: <strong><?php echo $u_date;?></strong></p>
    <?php
}

function get_order_warr($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$o_warr = $order_results->o_warr;
	}
	?>
    <p>Okres gwarancji: <strong><?php echo $o_warr;?></strong></p>
    <?php
}

function get_order_products($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	$lp = 0;
	foreach ( $order_results as $order_results ){
		$lp++;
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
		}
		?>
		<tr>
        <td><?php echo $lp;?>.</td>
		<td><?php echo $p_code." ".$p_name;?></td>
		<td style="text-align:center;"><img src="<?php echo $disp_img;?>" width="75px"></td>
		<td><?php echo $quant;?></td>
		<td><?php get_product_opts($oid, $pid, $temp);?></td>
		<td style="font-size:10px;"><?php echo $note;?></td>
		</tr>
		<?php
	}
}

function get_order_products_with_pcards_cdr($oid){
	global $wpdb;
	$lp = 0;
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$lp++;
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$a = 0;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			
			$p_card = $product_data_results->p_card;
			$p_card_type = $product_data_results->p_card_type;
			$disp_card = $full_path."".$p_card;
			//$disp_card = 'data:'.$p_card_type.';base64,'.base64_encode($p_card).'';
		}
		?>
		<tr>
        <td><?php echo $lp;?>.</td>
		<td><?php echo $p_code." ".$p_name;?><?php if($p_card!==""){?><a href="<?php echo $disp_card;?>" download="<?php echo $p_card;?>" target="_blank" title="Otwórz kartę produktu"><i class="material-icons" style="font-size:16px">attach_file</i></a><?php } ?> &nbsp; <?php if($p_img_type!==""){?><a href="#" onclick="copyTextToClipboard('<?php echo $p_img_type;?>');" title="Skopiuj link do pliku CDR"><i class='far fa-file-image' style='font-size:16px'></i></a><?php } ?></td>
		<td style="text-align:center;"><img src="<?php echo $disp_img;?>" width="75px"></td>
		<td><?php echo $quant;?></td>
		<td><?php get_product_opts($oid, $pid, $temp);?></td>
		<td style="font-size:10px;"><?php echo $note;?></td>
		</tr>
		<?php
		$a++;
	}
}

function get_order_products_with_pcards($oid){
	global $wpdb;
	$lp = 0;
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$lp++;
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			
			$p_card = $product_data_results->p_card;
			$p_card_type = $product_data_results->p_card_type;
			$disp_card = $full_path."".$p_card;
			//$disp_card = 'data:'.$p_card_type.';base64,'.base64_encode($p_card).'';
		}
		?>
		<tr>
        <td><?php echo $lp;?>.</td>
		<td><?php echo $p_code." ".$p_name;?><?php if($p_card!==""){?><a href="<?php echo $disp_card;?>" download="<?php echo $p_card;?>" title="Otwórz kartę produktu"><i class="material-icons" style="font-size:16px">attach_file</i></a><?php } ?></td>
		<td style="text-align:center;"><img src="<?php echo $disp_img;?>" width="75px"></td>
		<td><?php echo $quant;?></td>
		<td><?php get_product_opts($oid, $pid, $temp);?></td>
		<td style="font-size:10px;"><?php echo $note;?></td>
		</tr>
		<?php
	}
}

function get_product_opts($oid, $pid, $temp){
	global $wpdb;
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		echo $att_name.": ".$att_val."<br/>";
	}
}

function get_product_opts_ret($oid, $pid, $temp){
	global $wpdb;
	$returnval="";
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		$returnval.= $att_name.": ".$att_val."<br/>";
	}
	return $returnval;
}

function get_product_opts_production($oid, $pid, $temp){
	global $wpdb;
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		echo $att_name.": ".$att_val."; ";
	}
}

function get_product_option_subjects_only($oid, $pid, $temp){
	global $wpdb;
	$subject_return = "";
	$word = "Tematyka";
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		if(strpos($att_name, $word) !== false){
			$subject_return.=$att_name.": <b>".$att_val."</b><br/>";
		}else{}
	}
	return $subject_return;
}

function get_product_option_subjects_only_vis($oid, $pid, $temp){
	global $wpdb;
	$subject_return = "";
	$word = "Tematyka";
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		if(strpos($att_name, $word) !== false){
			$subject_return.=$att_val;
		}else{}
	}
	return $subject_return;
}

function get_product_option_subjects_only_vis_v2($oid, $pid, $temp){
	global $wpdb;
	$subject_return = array();
	$word = "Tematyka";
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		if(strpos($att_name, $word) !== false){
			$subject_return[].=$att_val;
		}else{}
	}
	return $subject_return;
}

function get_product_options_without_subjects($oid, $pid, $temp){
	global $wpdb;
	$subject_return = "";
	$word = "Tematyka";
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		if(strpos($att_name, $word) !== false){
			// do nothing
		}else{
			$subject_return.='<div class="rnp_option_and_desc">';
			$subject_return.='<div class="rnp_option_desc"><em>'.$att_name.':</em></div>';
			$subject_return.='<div class="rnp_option">'.$att_val.'</div>';
			$subject_return.='</div>';
		}
	}
	return $subject_return;
}

function get_order_products_step2($oid){
	global $wpdb;
	$p_counter = 0;
	$newurl = get_template_directory_uri();
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		if($note==""){
			$edit_note='<p class="edit_empty_note">nie dodano uwag - edytuj uwagi produktu</p>';
		}else{
			$edit_note="";
		}
		$temp = $order_results->temp;
		$p_counter++;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
		}
		?>       
        <tr>
        <td style="width:20px;"><?php echo $p_counter;?>.</td>
        <td><?php echo $p_code." ".$p_name;?><input type="hidden" id="p_<?php echo $p_counter;?>" name="p_<?php echo $p_counter;?>" value="<?php echo $pid;?>"></td>
        <td><img src="<?php echo $disp_img;?>" alt="" width="75px"></td>
        <td ondblclick="quick_edit_quantity(this,<?php echo $p_counter;?>, <?php echo $quant;?>);"><?php echo $quant;?><input type="hidden" id="q_<?php echo $p_counter;?>" name="q_<?php echo $p_counter;?>" value="<?php echo $quant;?>"></td>
        <td ondblclick="quick_edit_options(this,<?php echo $p_counter;?>, <?php echo $pid;?>, '<?php echo $newurl;?>', <?php echo $oid;?>)">
        <?php get_product_opts_step2($oid, $pid, $temp, $p_counter);?>
        </td>
        <td><p style="font-size:10px;"><div ondblclick="quick_edit_notes(this,<?php echo $p_counter;?>);"><?php echo $edit_note;?><?php echo $note;?></div></p><input type="hidden" id="n_<?php echo $p_counter;?>" name="n_<?php echo $p_counter;?>" value='<?php echo $note;?>'></td>
        <td><a href="javascript:void(0)" onclick="delete_order_row(this)" class="remove_from_order">&#10005;</a></td></tr>
		<?php
	}
	?>
    <script>
		//alert(<?php echo $p_counter;?>);
		document.getElementById("pcounter_old").value="<?php echo $p_counter;?>";
	</script>
    <?php
}

function get_product_opts_step2($oid, $pid, $temp, $p_counter){
	global $wpdb;
	$opt_count = 0;
	$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' AND temp='$temp' ORDER BY id ASC");
	foreach ( $product_options_results as $product_options_results ){
		$opt = $product_options_results->opt;
		$avid = $product_options_results->avid;
		$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
		$opt_count++;
		foreach ( $option_result as $option_result ){
			$att_name = $option_result->att_name;
		}
		
		$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
		foreach ( $att_result as $att_result ){
			$att_val = $att_result->att_val;
		}
		echo $att_name.": ".$att_val.'<input type="hidden" id="p'.$p_counter.'_opt_'.$opt_count.'" name="p'.$p_counter.'_opt_'.$opt_count.'" value="'.$opt.'_'.$avid.'"><br/>';
	}
}

function generate_order_no($oid){
	global $wpdb;
	$get_o_type_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $get_o_type_results as $get_o_type_results ){
		$o_type = $get_o_type_results->o_type;
		$o_no = $get_o_type_results->o_no;
	}
	$current_year = date("Y");
	$o_type_results = $wpdb->get_results("SELECT * FROM mm_o_types WHERE id='$o_type' AND t_status='1'");
	foreach ( $o_type_results as $o_type_results ){
		$t_short = $o_type_results->t_short;
	}
	$order_no = $t_short."".sprintf("%06d", $oid)."/".$current_year;
	if($o_no==""){
		$wpdb->query("UPDATE mm_orders SET o_no='$order_no' WHERE oid='$oid'");
	}
}

function get_order_notes($oid){
	global $wpdb;
	$order_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $order_results as $order_results ){
		$o_notes = $order_results->o_notes;
	}
	echo $o_notes;
}

function get_order_no($oid){
	global $wpdb;
	$get_o_type_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $get_o_type_results as $get_o_type_results ){
		$o_no = $get_o_type_results->o_no;
	}
	echo $o_no;
}

function get_order_number_and_client_name($oid){
	global $wpdb;
	$get_o_type_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $get_o_type_results as $get_o_type_results ){
		$o_no = $get_o_type_results->o_no;
		$cid = $get_o_type_results->cid;
	}
	$client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $client_results as $client_results ){
		$c_name = $client_results->c_name;
	}
	@$o_no = $o_no." - ".$c_name."<br/>";  
	return $o_no;
}

function get_order_lead($oid){
	global $wpdb;
	$get_o_type_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' LIMIT 0, 1");
	foreach ( $get_o_type_results as $get_o_type_results ){
		$o_lead = $get_o_type_results->o_lead;
	}
	$user_info = get_userdata($o_lead);
    echo 'Opiekun zamówienia: <strong>' . @$user_info->display_name. "</strong><br/>";
}

function count_products(){
	global $wpdb;
	$count=0;
	$count_results = $wpdb->get_results("SELECT * FROM mm_products WHERE p_status='1'");
	foreach ( $count_results as $count_results ){
		$count++;
	}
	echo $count;	
}

function count_options(){
	global $wpdb;
	$count=0;
	$count_results = $wpdb->get_results("SELECT * FROM mm_atts WHERE att_status='1'");
	foreach ( $count_results as $count_results ){
		$count++;
	}
	echo $count;	
}

function count_clients(){
	global $wpdb;
	$count=0;
	$count_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE c_status='1'");
	foreach ( $count_results as $count_results ){
		$count++;
	}
	echo $count;	
}

function count_elements(){
	global $wpdb;
	$count=0;
	$count_results = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE e_status='1'");
	foreach ( $count_results as $count_results ){
		$count++;
	}
	echo $count;	
}

function get_new_element_code(){
	global $wpdb;
	$new_eid = 0;
	$last_eid_result = $wpdb->get_results("SELECT * FROM mm_storage_elements ORDER BY eid DESC LIMIT 0, 1");
	foreach ( $last_eid_result as $last_eid_result ){
		$eid = $last_eid_result->eid;
	}
	$new_eid = $eid+1;
	$new_eid = sprintf('%06d', $new_eid);
	$e_code = "M.Mag.E.".$new_eid;
	echo $e_code;
}

function get_new_in_code(){
	global $wpdb;
	$new_inid = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_storage_ins ORDER BY in_id DESC LIMIT 0, 1");
	foreach ( $last_inid_result as $last_inid_result ){
		$in_id = $last_inid_result->in_id;
	}
	$new_inid = $in_id+1;
	$new_inid = sprintf('%06d', $new_inid);
	$in_code = "M.Mag.P".$new_inid;
	echo $in_code;
}

function get_new_in_id(){
	global $wpdb;
	$new_inid = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_storage_ins ORDER BY in_id DESC LIMIT 0, 1");
	foreach ( $last_inid_result as $last_inid_result ){
		$in_id = $last_inid_result->in_id;
	}
	$new_inid = $in_id+1;
	echo $new_inid;
}

function count_in_elements($in_id){
	global $wpdb;
	$delta = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_elements_2_ins WHERE in_id='$in_id' ORDER BY in_id DESC");
	foreach ( $last_inid_result as $last_inid_result ){
		$delta += $last_inid_result->delta;
	}
	echo $delta;
}

function count_out_elements($in_id){
	global $wpdb;
	$delta = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_elements_2_outs WHERE out_id='$in_id' ORDER BY out_id DESC");
	foreach ( $last_inid_result as $last_inid_result ){
		$delta += $last_inid_result->delta;
	}
	echo $delta;
}

function get_in_elements($in_id_get){
	global $wpdb;
	$delta = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_elements_2_ins WHERE in_id='$in_id_get' ORDER BY in_id DESC");
	foreach ( $last_inid_result as $last_inid_result ){
		$eid = $last_inid_result->eid;
		$delta = $last_inid_result->delta;
		$eid_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid' ORDER BY eid DESC LIMIT 0, 1");
		foreach ( $eid_result as $eid_result ){
			$e_name = $eid_result->e_name;
			$e_code = $eid_result->e_code;
		}
		echo "<i>(".$e_code.")</i> ".$e_name." - ".$delta." szt.<br/>";
	}
}

function get_out_elements($in_id_get){
	global $wpdb;
	$delta = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_elements_2_outs WHERE out_id='$in_id_get' ORDER BY out_id DESC");
	foreach ( $last_inid_result as $last_inid_result ){
		$eid = $last_inid_result->eid;
		$delta = $last_inid_result->delta;
		$eid_result = $wpdb->get_results("SELECT * FROM mm_storage_elements WHERE eid='$eid' ORDER BY eid DESC LIMIT 0, 1");
		foreach ( $eid_result as $eid_result ){
			$e_name = $eid_result->e_name;
			$e_code = $eid_result->e_code;
		}
		echo "<i>(".$e_code.")</i> ".$e_name." - ".$delta." szt.<br/>";
	}
}

function get_new_out_code(){
	global $wpdb;
	$new_out_id = 0;
	$last_outid_result = $wpdb->get_results("SELECT * FROM mm_storage_outs ORDER BY out_id DESC LIMIT 0, 1");
	foreach ( $last_outid_result as $last_outid_result ){
		$out_id = $last_outid_result->out_id;
	}
	$new_out_id = $out_id+1;
	$new_out_id = sprintf('%06d', $new_out_id);
	$out_code = "M.Mag.W".$new_out_id;
	echo $out_code;
}

function get_new_out_id(){
	global $wpdb;
	$new_out_id = 0;
	$last_outid_result = $wpdb->get_results("SELECT * FROM mm_storage_outs ORDER BY out_id DESC LIMIT 0, 1");
	foreach ( $last_outid_result as $last_outid_result ){
		$out_id = $last_outid_result->out_id;
	}
	$new_out_id = $out_id+1;
	echo $new_out_id;
}

function count_outs(){
	global $wpdb;
	$delta = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_elements_2_outs ORDER BY out_id DESC");
	foreach ( $last_inid_result as $last_inid_result ){
		$delta += $last_inid_result->delta;
	}
	echo $delta;
}

function count_ins(){
	global $wpdb;
	$delta = 0;
	$last_inid_result = $wpdb->get_results("SELECT * FROM mm_elements_2_ins ORDER BY in_id DESC");
	foreach ( $last_inid_result as $last_inid_result ){
		$delta += $last_inid_result->delta;
	}
	echo $delta;
}

function desc_short($str, $limit=65, $strip = false) {
    $str = ($strip == true)?strip_tags($str):$str;
    if (strlen ($str) > $limit) {
        $str = substr ($str, 0, $limit - 3);
        return (substr ($str, 0, strrpos ($str, ' ')).'...');
    }
    return trim($str);
}

function get_clients_orders($cid){
	global $wpdb;
	$orders_count=0;
	
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE cid='$cid' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	if($orders_count>0){
	?>
    <form action="<?php echo get_permalink();?>?cid=<?php echo $cid;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $cid;?>" name="cid" id="cid"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
	</th>
    <th style="text-align:center; width:120px;">
    <a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
  	</th>
    <th style="text-align:center; width:120px;">
    <a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:150px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px"></th>
    </tr>
    </thead>
    <tfoot>
    </tfoot>
    <tbody>
    <?php
	$o_count=0;		
	$orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE cid='$cid' ORDER BY $sort_by $sort_az");
	foreach ( $orders_results as $orders_results ){
		$oid = $orders_results->oid;
		$o_no = $orders_results->o_no;
		$o_lead = $orders_results->o_lead;
		@$in_date = date("d.m.Y", $orders_results->in_date);
		@$out_date = date("d.m.Y", $orders_results->out_date);
		$o_status = $orders_results->o_status;
		$o_count++;
		$user_info = get_userdata($o_lead);
		$first_name = substr($user_info->first_name, 0, 1).".";
		$last_name = $user_info->last_name;
		$u_name = $first_name." ".$last_name;
		?>
		<tr style="cursor: pointer;" onclick="location.href='<?php echo get_home_url();?>/ksiegowosc/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>'">
			<td><?php echo $o_count;?></td>
			<td><?php echo $o_no;?></td>
			<td><?php echo $in_date;?></td>
			<td><?php echo $out_date;?></td>
			<td><?php echo $u_name;?></td>
			<td><?php get_order_status($o_status);?></td>
			<td><a href="<?php echo get_home_url();?>/ksiegowosc/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
		</tr>   
		<?php
	}	
	?>
    </tbody>
    </table>
    </form>
    <?php
	}
}

function get_payers_orders($pyid){
	global $wpdb;
	$orders_count=0;
	
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE pyid='$pyid' ORDER BY $sort_by $sort_az");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	if($orders_count>0){
	?>
    <form action="<?php echo get_permalink();?>?pyid=<?php echo $pyid;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $pyid;?>" name="pyid" id="pyid"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
	</th>
    <th style="text-align:center; width:120px;">
    <a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
  	</th>
    <th style="text-align:center; width:120px;">
    <a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:150px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px"></th>
    </tr>
    </thead>
    <tfoot>
    </tfoot>
    <tbody>
    <?php
	$o_count=0;
	$orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE pyid='$pyid' ORDER BY $sort_by $sort_az");
	foreach ( $orders_results as $orders_results ){
		$oid = $orders_results->oid;
		$o_no = $orders_results->o_no;
		$o_lead = $orders_results->o_lead;
		@$in_date = date("d.m.Y", $orders_results->in_date);
		@$out_date = date("d.m.Y", $orders_results->out_date);
		$o_status = $orders_results->o_status;
		$o_count++;
		$user_info = get_userdata($o_lead);
		$first_name = substr($user_info->first_name, 0, 1).".";
		$last_name = $user_info->last_name;
		$u_name = $first_name." ".$last_name;
		?>
		<tr style="cursor: pointer;" onclick="location.href='<?php echo get_home_url();?>/ksiegowosc/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>'">
			<td><?php echo $o_count;?></td>
			<td><?php echo $o_no;?></td>
			<td><?php echo $in_date;?></td>
			<td><?php echo $out_date;?></td>
			<td><?php echo $u_name;?></td>
			<td><?php get_order_status($o_status);?></td>
			<td><a href="<?php echo get_home_url();?>/ksiegowosc/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
		</tr>   
		<?php
	}	
	?>
    </tbody>
    </table>
    </form>
    <?php
	}
}

function get_recipient_orders($rid){
	global $wpdb;
	
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="DESC";
	}
	
	$orders_count=0;
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE rid='$rid' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	if($orders_count>0){
	?>
    <form action="<?php echo get_permalink();?>?rid=<?php echo $rid;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $rid;?>" name="rid" id="rid"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="max-width:20px"></th>
    <th style="max-width:50px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_no')" title="Sortuj według: Nr Z">Nr Z</a>
        <?php 
		if($sort_by=="o_no"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
	</th>
    <th style="text-align:center; width:120px;">
    <a href="javascript:void(0)" onclick="sort_by('in_date')" title="Sortuj według: Data przyjęcia">Data przyjęcia</a>
        <?php 
		if($sort_by=="in_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
  	</th>
    <th style="text-align:center; width:120px;">
    <a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Data realizaji">Data realizaji</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:150px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:75px; text-align:left;">
    <a href="javascript:void(0)" onclick="sort_by('o_status')" title="Sortuj według: Status">Status</a>
        <?php 
		if($sort_by=="o_status"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px"></th>
    </tr>
    </thead>
    <tfoot>
    </tfoot>
    <tbody>
    <?php
	$o_count=0;
	$orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE rid='$rid' ORDER BY $sort_by $sort_az");
	foreach ( $orders_results as $orders_results ){
		$oid = $orders_results->oid;
		$o_no = $orders_results->o_no;
		$o_lead = $orders_results->o_lead;
		@$in_date = date("d.m.Y", $orders_results->in_date);
		@$out_date = date("d.m.Y", $orders_results->out_date);
		$o_status = $orders_results->o_status;
		$o_count++;
		$user_info = get_userdata($o_lead);
		$first_name = substr($user_info->first_name, 0, 1).".";
		$last_name = $user_info->last_name;
		$u_name = $first_name." ".$last_name;
		?>
		<tr style="cursor: pointer;" onclick="location.href='<?php echo get_home_url();?>/ksiegowosc/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>'">
			<td><?php echo $o_count;?></td>
			<td><?php echo $o_no;?></td>
			<td><?php echo $in_date;?></td>
			<td><?php echo $out_date;?></td>
			<td><?php echo $u_name;?></td>
			<td><?php get_order_status($o_status);?></td>
			<td><a href="<?php echo get_home_url();?>/ksiegowosc/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a></td>
		</tr>   
		<?php
	}	
	?>
    </tbody>
    </table>
    </form>
    <?php
	}
}

function get_production_notes($oid){
	global $wpdb;
	$n_type="";
	$notes_count=0;
	$notes_count_results = $wpdb->get_results("SELECT * FROM o_notes WHERE oid='$oid' ORDER BY n_date DESC");
	foreach ( $notes_count_results as $notes_count_results ){
		$notes_count++;
	}
	?>
		<div id="note_title"  onclick="togle_notes();" style="display:inline-block; cursor: pointer;" title="Kliknij aby wyświetlić/ukryć wszystkie notatki."> 
        <i class='far fa-folder'></i> Notatki produkcyjne:
        </div> <div style="display:inline-block; font-weight:bold;"><?php echo $notes_count;?></div>
        <div id="note_content">
        <br/>
        <table>
        	<thead>
            	<tr>
                	<td style="width:70px;"><strong>Data</strong></td><td style="width:50px;"><strong>Dział</strong></td><td><strong>Notatka</strong></td>
                </tr>
            </thead>
            <tbody>
            	<?php
					$notes_results = $wpdb->get_results("SELECT * FROM o_notes WHERE oid='$oid' ORDER BY n_date DESC");
					foreach ( $notes_results as $notes_results ){
						$n_type = $notes_results->n_type;
						$note = $notes_results->note;
						$note = preg_replace( "/[\n]/", "<br/>", $note );
						$n_date = $notes_results->n_date;
						$date_n = date("d.m.Y",$n_date);
						$time_n = date("H:i:s",$n_date); 
						
						$uid_of_note=$n_type;
						$uid_of_note = strstr($uid_of_note, ' ');
						$username_of_note = get_userdata($uid_of_note);
						$username_of_note = $username_of_note->first_name." ".$username_of_note->last_name;
						
						$dep_of_note = $n_type;
						$dep_of_note = substr($dep_of_note, 0, strpos($dep_of_note, " "));
						
						
				?>
                <tr>
                	<td style="vertical-align:top;"><?php echo $date_n;?><br/><?php echo $time_n;?></td><td style="vertical-align:top;"><?php echo $username_of_note;?><br/><i style="font-size:9px;">(<?php  echo $dep_of_note;?>)</i></td><td style="vertical-align:top;"><?php echo $note;?></td>
                </tr>
                <?php
					}
				if($n_type==""){
				?>
                <tr>
                	<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                </tr>
                <?php
				}
				?>
            </tbody>
        </table>
        </div>
     <?php
}

function get_tool_log($tid){
	global $wpdb;
	
	$notes_count=0;
	$notes_count_results = $wpdb->get_results("SELECT * FROM mm_tools_2_employes WHERE tid='$tid' ORDER BY date DESC");
	foreach ( $notes_count_results as $notes_count_results ){
		$notes_count++;
	}
	
	
	?>
    <div id="log_title"  onclick="togle_log();" style="display:inline-block; cursor: pointer;" title="Kliknij aby wyświetlić wszystkie wpisy."> 
    <i class='far fa-folder'></i> Log przydzieleń:
    </div> <div style="display:inline-block; font-weight:bold;"><?php echo $notes_count;?></div>
    <div id="log_content">
    <br/>
    <table>
    <thead>
    <tr>
    <td style="width:70px;"><strong>Data</strong></td><td style="width:250px;"><strong>Status</strong></td><td><strong>Pracownik</strong></td>
    </tr>
    </thead>
    <tbody>
    <?php
	$log_results = $wpdb->get_results("SELECT * FROM mm_tools_2_employes WHERE tid='$tid' ORDER BY date DESC");
	
	foreach ( $log_results as $log_results ){
		$emp_id = $log_results->emp_id;
		$log_date = $log_results->date;
		$log_time = $log_results->date;
		$log_date = date("d.m.Y",$log_date);
		$log_time = date("H:i:s",$log_time);
		$log_status = $log_results->status;
		
		$get_client_results = $wpdb->get_results("SELECT * FROM mm_tools_status WHERE ts_id='$log_status' LIMIT 0, 1");
		foreach ( $get_client_results as $get_client_results ){
			$ts_name=$get_client_results->ts_name;
			$ts_desc=$get_client_results->ts_desc;
		}
		
		if($emp_id!="0"){
			$user_info = get_userdata($emp_id);
			$emp_name = $user_info->last_name." ".$user_info->first_name;
		}else{
			$emp_name="";
		}
		?>
		<tr>
		<td style="vertical-align:top;"><?php echo $log_date;?><br/><?php echo $log_time;?></td><td style="vertical-align:top;"><?php echo $ts_name;?></td><td style="vertical-align:top;"><?php echo $emp_name;?></td>
		</tr>
		<?php
	}
	?>
    <tr>
		<td style="vertical-align:top;">&nbsp;</td><td style="vertical-align:top;">&nbsp;</td><td style="vertical-align:top;">&nbsp;</td>
		</tr>
    </tbody>
    </table>
    </div>
    <br/><br/>
    <?php
}

function get_tool_notes($tid){
	global $wpdb;
	$n_type="";
	$notes_count=0;
	$notes_count_results = $wpdb->get_results("SELECT * FROM mm_tools_notes WHERE tid='$tid' ORDER BY date DESC");
	foreach ( $notes_count_results as $notes_count_results ){
		$notes_count++;
	}
	?>
		<div id="note_title"  onclick="togle_notes();" style="display:inline-block; cursor: pointer;" title="Kliknij aby wyświetlić/ukryć wszystkie notatki."> 
        <i class='far fa-folder'></i> Notatki magazynowe:
        </div> <div style="display:inline-block; font-weight:bold;"><?php echo $notes_count;?></div>
        <div id="note_content">
        <br/>
        <table>
        	<thead>
            	<tr>
                	<td style="width:70px;"><strong>Data</strong></td><td style="width:50px;"><strong>Dział</strong></td><td><strong>Notatka</strong></td>
                </tr>
            </thead>
            <tbody>
            	<?php
					$notes_results = $wpdb->get_results("SELECT * FROM mm_tools_notes WHERE tid='$tid' ORDER BY date DESC");
					foreach ( $notes_results as $notes_results ){
						$uid = $notes_results->uid;
						$note = $notes_results->t_note;
						$note = preg_replace( "/[\n]/", "<br/>", $note);
						$n_date = $notes_results->date;
						$date_n = date("d.m.Y",$n_date);
						$time_n = date("H:i:s",$n_date); 
				?>
                <tr>
                	<td style="vertical-align:top;"><?php echo $date_n;?><br/><?php echo $time_n;?></td><td style="vertical-align:top;"><?php echo "MAG ".$uid;?></td><td style="vertical-align:top;"><?php echo $note;?></td>
                </tr>
                <?php
					}
				if($n_type==""){
				?>
                <tr>
                	<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                </tr>
                <?php
				}
				?>
            </tbody>
        </table>
        <form action="<?php echo get_permalink();?>?tid=<?php echo $tid;?>" method="post" id="note_form">
       	 <textarea name="ksg_note"></textarea>
         <input type="hidden" name="action" value="save_note" />
        </form>
        <div class="edit_order_button" style="width:150px; float:right; margin:0px 20px 0px 0px;">
	        <a href="javascript:void(0)" onclick="submit_note_form();">Zapisz notatke</a>
        </div>
        </div>
       	<br/><br/>
     <?php
}

function get_order_status($o_status){
	global $wpdb;
	$os_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$o_status' LIMIT 0, 1");
	foreach ( $os_results as $os_results ){
		$os_code = $os_results->os_code;
		$os_name = $os_results->os_name;
		$os_desc = $os_results->os_desc;
	}
	//echo $o_status; ?><em title="<?php echo $os_name." - ".$os_desc;?>"><?php echo $os_code;?></em><?php
}

function get_order_status_mail($o_status){
	global $wpdb;
	$os_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$o_status' LIMIT 0, 1");
	foreach ( $os_results as $os_results ){
		$os_code = $os_results->os_code;
		$os_name = $os_results->os_name;
		$os_desc = $os_results->os_desc;
	}
	return $os_name;
}

function get_order_status_full($o_status){
	global $wpdb;
	$os_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$o_status' LIMIT 0, 1");
	foreach ( $os_results as $os_results ){
		$os_code = $os_results->os_code;
		$os_name = $os_results->os_name;
		$os_desc = $os_results->os_desc;
	}
	?><em><?php echo $os_desc;?></em><?php
}

function breadcrumbs() {
	$text['home']     = '<i class="fa fa-home"></i>'; // text for the 'Home' link
	$text['category'] = 'Archive by Category "%s"'; // text for a category page
	$text['search']   = 'Search Results for "%s" Query'; // text for a search results page
	$text['tag']      = 'Posts Tagged "%s"'; // text for a tag page
	$text['author']   = 'Articles Posted by %s'; // text for an author page
	$text['404']      = 'Error 404'; // text for the 404 page
	$text['page']     = 'Page %s'; // text 'Page N'
	$text['cpage']    = 'Comment Page %s'; // text 'Comment Page N'
	$wrap_before    = '<div class="breadcrumbs">'; // the opening wrapper tag
	$wrap_after     = '</div>'; // the closing wrapper tag
	$sep            = '<span class="breadcrumbs__separator"> › </span>'; // separator between crumbs
	$before         = '<span class="breadcrumbs__current">'; // tag before the current crumb
	$after          = '</span>'; // tag after the current crumb
	$show_on_home   = 0; // 1 - show breadcrumbs on the homepage, 0 - don't show
	$show_home_link = 1; // 1 - show the 'Home' link, 0 - don't show
	$show_current   = 1; // 1 - show current page title, 0 - don't show
	$show_last_sep  = 1; // 1 - show last separator, when current page title is not displayed, 0 - don't show
	/* === END OF OPTIONS === */
	global $post;
	$home_url       = home_url('/');
	$link           = '<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
	$link          .= '<a class="breadcrumbs__link" href="%1$s" itemprop="item"><span itemprop="name">%2$s</span></a>';
	$link          .= '<meta itemprop="position" content="%3$s" />';
	$link          .= '</span>';
	$parent_id      = ( $post ) ? $post->post_parent : '';
	$home_link      = sprintf( $link, $home_url, $text['home'], 1 );
	if ( is_home() || is_front_page() ) {
		if ( $show_on_home ) echo $wrap_before . $home_link . $wrap_after;
	} else {
		$position = 0;
		echo $wrap_before;
		if ( $show_home_link ) {
			$position += 1;
			echo $home_link;
		}
		if ( is_category() ) {
			$parents = get_ancestors( get_query_var('cat'), 'category' );
			foreach ( array_reverse( $parents ) as $cat ) {
				$position += 1;
				if ( $position > 1 ) echo $sep;
				echo sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
			}
			if ( get_query_var( 'paged' ) ) {
				$position += 1;
				$cat = get_query_var('cat');
				echo $sep . sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
				echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
			} else {
				if ( $show_current ) {
					if ( $position >= 1 ) echo $sep;
					echo $before . sprintf( $text['category'], single_cat_title( '', false ) ) . $after;
				} elseif ( $show_last_sep ) echo $sep;
			}
		} elseif ( is_search() ) {
			if ( $show_home_link && $show_current || ! $show_current && $show_last_sep ) echo $sep;
			if ( $show_current ) echo $before . sprintf( $text['search'], get_search_query() ) . $after;
		} elseif ( is_year() ) {
			if ( $show_home_link && $show_current ) echo $sep;
			if ( $show_current ) echo $before . get_the_time('Y') . $after;
			elseif ( $show_home_link && $show_last_sep ) echo $sep;
		} elseif ( is_month() ) {
			if ( $show_home_link ) echo $sep;
			$position += 1;
			echo sprintf( $link, get_year_link( get_the_time('Y') ), get_the_time('Y'), $position );
			if ( $show_current ) echo $sep . $before . get_the_time('F') . $after;
			elseif ( $show_last_sep ) echo $sep;
		} elseif ( is_day() ) {
			if ( $show_home_link ) echo $sep;
			$position += 1;
			echo sprintf( $link, get_year_link( get_the_time('Y') ), get_the_time('Y'), $position ) . $sep;
			$position += 1;
			echo sprintf( $link, get_month_link( get_the_time('Y'), get_the_time('m') ), get_the_time('F'), $position );
			if ( $show_current ) echo $sep . $before . get_the_time('d') . $after;
			elseif ( $show_last_sep ) echo $sep;
		} elseif ( is_single() && ! is_attachment() ) {
			if ( get_post_type() != 'post' ) {
				$position += 1;
				$post_type = get_post_type_object( get_post_type() );
				if ( $position > 1 ) echo $sep;
				echo sprintf( $link, get_post_type_archive_link( $post_type->name ), $post_type->labels->name, $position );
				if ( $show_current ) echo $sep . $before . get_the_title() . $after;
				elseif ( $show_last_sep ) echo $sep;
			} else {
				$cat = get_the_category(); $catID = $cat[0]->cat_ID;
				$parents = get_ancestors( $catID, 'category' );
				$parents = array_reverse( $parents );
				$parents[] = $catID;
				foreach ( $parents as $cat ) {
					$position += 1;
					if ( $position > 1 ) echo $sep;
					echo sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
				}
				if ( get_query_var( 'cpage' ) ) {
					$position += 1;
					echo $sep . sprintf( $link, get_permalink(), get_the_title(), $position );
					echo $sep . $before . sprintf( $text['cpage'], get_query_var( 'cpage' ) ) . $after;
				} else {
					if ( $show_current ) echo $sep . $before . get_the_title() . $after;
					elseif ( $show_last_sep ) echo $sep;
				}
			}
		} elseif ( is_post_type_archive() ) {
			$post_type = get_post_type_object( get_post_type() );
			if ( get_query_var( 'paged' ) ) {
				$position += 1;
				if ( $position > 1 ) echo $sep;
				echo sprintf( $link, get_post_type_archive_link( $post_type->name ), $post_type->label, $position );
				echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
			} else {
				if ( $show_home_link && $show_current ) echo $sep;
				if ( $show_current ) echo $before . $post_type->label . $after;
				elseif ( $show_home_link && $show_last_sep ) echo $sep;
			}
		} elseif ( is_attachment() ) {
			$parent = get_post( $parent_id );
			$cat = get_the_category( $parent->ID ); $catID = $cat[0]->cat_ID;
			$parents = get_ancestors( $catID, 'category' );
			$parents = array_reverse( $parents );
			$parents[] = $catID;
			foreach ( $parents as $cat ) {
				$position += 1;
				if ( $position > 1 ) echo $sep;
				echo sprintf( $link, get_category_link( $cat ), get_cat_name( $cat ), $position );
			}
			$position += 1;
			echo $sep . sprintf( $link, get_permalink( $parent ), $parent->post_title, $position );
			if ( $show_current ) echo $sep . $before . get_the_title() . $after;
			elseif ( $show_last_sep ) echo $sep;
		} elseif ( is_page() && ! $parent_id ) {
			if ( $show_home_link && $show_current ) echo $sep;
			if ( $show_current ) echo $before . get_the_title() . $after;
			elseif ( $show_home_link && $show_last_sep ) echo $sep;
		} elseif ( is_page() && $parent_id ) {
			$parents = get_post_ancestors( get_the_ID() );
			foreach ( array_reverse( $parents ) as $pageID ) {
				$position += 1;
				if ( $position > 1 ) echo $sep;
				echo sprintf( $link, get_page_link( $pageID ), get_the_title( $pageID ), $position );
			}
			if ( $show_current ) echo $sep . $before . get_the_title() . $after;
			elseif ( $show_last_sep ) echo $sep;
		} elseif ( is_tag() ) {
			if ( get_query_var( 'paged' ) ) {
				$position += 1;
				$tagID = get_query_var( 'tag_id' );
				echo $sep . sprintf( $link, get_tag_link( $tagID ), single_tag_title( '', false ), $position );
				echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
			} else {
				if ( $show_home_link && $show_current ) echo $sep;
				if ( $show_current ) echo $before . sprintf( $text['tag'], single_tag_title( '', false ) ) . $after;
				elseif ( $show_home_link && $show_last_sep ) echo $sep;
			}
		} elseif ( is_author() ) {
			$author = get_userdata( get_query_var( 'author' ) );
			if ( get_query_var( 'paged' ) ) {
				$position += 1;
				echo $sep . sprintf( $link, get_author_posts_url( $author->ID ), sprintf( $text['author'], $author->display_name ), $position );
				echo $sep . $before . sprintf( $text['page'], get_query_var( 'paged' ) ) . $after;
			} else {
				if ( $show_home_link && $show_current ) echo $sep;
				if ( $show_current ) echo $before . sprintf( $text['author'], $author->display_name ) . $after;
				elseif ( $show_home_link && $show_last_sep ) echo $sep;
			}
		} elseif ( is_404() ) {
			if ( $show_home_link && $show_current ) echo $sep;
			if ( $show_current ) echo $before . $text['404'] . $after;
			elseif ( $show_last_sep ) echo $sep;
		} elseif ( has_post_format() && ! is_singular() ) {
			if ( $show_home_link && $show_current ) echo $sep;
			echo get_post_format_string( get_post_format() );
		}
		echo $wrap_after;
	}
}

function mm_reports_main(){
	//tutaj działamy teraz 2020
	global $wpdb;
	@$action_cat = $_GET["cat_sel"];
	@$action_user = $_GET["user_sel"];
	@$action_fdate = $_GET["fdate"];
	@$action_ddate = $_GET["ddate"];
	
	if($action_fdate==NULL){
		$action_fdate=date("Y-m-d",strtotime("01.01.2019"));
	}
	if($action_ddate==NULL){
		$action_ddate=date("Y-m-d",time());
	}
	
	$start_date = strtotime($action_fdate);
	$end_date = strtotime($action_ddate);
	
	@$action_per_page = $_GET["per_page_sel"];
	$action_per_page_start = "0";
	@$curretn_page = $_GET["pg"];
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($action_cat==NULL){
		$action_cat = 0;
	}
	?>
    <h3>Mentor Manager - System Zestawień Zamówień<em style="font-size:10px;">v.0.0.1</em></h3>
    
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter" style="display:inline-block; float:left; width:85%; font-size:12px;">
    	<input type="hidden" value="1" name="pg" />
    	<div style="display:inline-block; padding:5px 5px;">
        <label for="cat_sel" style="display:block;">Wyświetl tylko wybraną kategorie produktów: </label>
        <select name="cat_sel" style="font-size:12px; padding:2px; width:600px;" onChange="submit_filter_form()">
            <option value="0">---</option>
            <?php
				$new_actions_filter_result = $wpdb->get_results("SELECT * FROM mm_products_category WHERE pcat_name!='...' ORDER BY pcat_name ASC");
				foreach( $new_actions_filter_result as $new_actions_filter_result ){
					$pcat_name = $new_actions_filter_result->pcat_name;
					$pcat_id = $new_actions_filter_result->pcat_id;
					?><option value="<?php echo $pcat_id;?>" <?php if($action_cat==$pcat_id){?> selected="selected" <?php } ?> ><?php echo $pcat_name;?></option><?php
				}
			?>
        </select>
        </div>
         <div style="display:inline-block; padding:5px 5px;">
         <label for="per_page_sel" style="display:block;">Od dnia: </label>
         <input type="date" name="fdate" value="<?php echo $action_fdate;?>" onChange="submit_filter_form()"/>
         </div>
        <div style="display:inline-block; padding:5px 5px;">
         <label for="per_page_sel" style="display:block;">Do dnia: </label>
         <input type="date" name="ddate" value="<?php echo $action_ddate;?>" onChange="submit_filter_form()"/>
         </div>
    </form>
    <div class="act_filter"><a href="javascript:void(0)" onclick="submit_filter_form()">Filtruj</a></div>
    
    <div class="log_holder">
    <?php
				$coutn_results=0;
		
				$r_result = $wpdb->get_results("SELECT * FROM mm_products_2_order ORDER BY pid ASC");
				$r_result_count = $wpdb->get_results("SELECT DISTINCT pid FROM mm_products_2_order ORDER BY pid ASC");	
					
				foreach ($r_result_count as $r_result_count){
					$coutn_results++;
				}
				
				?>
                <p style="font-size:12px;">                
                <?php
				//echo "Znaleziono: <strong>".$coutn_results."</strong> wpisów.";
				?>
                </p>
    	<table class="activity_table" id="myTable">
        	<thead>
            	<tr>
                	<th width="5%">lp.</th>
                    <th width="35%">Nazwa Produktu</th>
                    <th width="10%">Kod Produktu</th>
                    <th width="10%">Kategoria</th>
                    <th width="10%">Ilość</th>
                    <th width="5%">Detale</th>
               </tr>
            </thead>
        	<tbody>
            	<tr><td></td><td></td><td></td><td></td><td style="text-align:center;"></td>
                </tr>
            	<?php
				$pid_old="";
				$oid_old="";
				$p_cat="";
				$i="1";
				foreach ( $r_result as $r_result ){
				$pid = $r_result->pid;
				
				$product_result = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' ORDER BY pid ASC");
				foreach ( $product_result as $product_result ){
					$p_name = $product_result->p_name;
					$p_code = $product_result->p_code;
					$p_cat = $product_result->p_category;
				}
					
				if($pid!=$pid_old){
					$total_quant_per_product = 0; 
					$procuct_quant_result = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE pid='$pid' ORDER BY pid ASC");
					foreach($procuct_quant_result as $procuct_quant_result){
						$sub_quant = $procuct_quant_result->quant;
						$oid = $procuct_quant_result->oid;
						$link_name = get_order_number_and_client_name($oid);
						$oid_link = get_home_url()."/zamowienia/detale-zamowienia/?order_id=".$oid." ";
						$oid_link = '<a href="'.$oid_link.'" target="_blank">'.$link_name.'</a> ';
						//$oid_old = $oid_old." ".$oid_link;
						
						
						$order_date_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
						foreach($order_date_results as $order_date_results){
							$out_date = $order_date_results->out_date;
						}
						
						$product_catergory_results = $wpdb->get_results("SELECT * FROM mm_products_category WHERE pcat_id='$p_cat' ORDER BY pcat_id ASC");
						foreach($product_catergory_results as $product_catergory_results){
							$pcat_name = $product_catergory_results->pcat_name;
						}
						//date>='$start_time' AND date<='$end_time'
						if($out_date>=$start_date && $out_date<=$end_date){
							$total_quant_per_product = $total_quant_per_product + $sub_quant;
							$oid_old = $oid_old." ".$oid_link;
						}else{
							$total_quant_per_product = $total_quant_per_product;
							$oid_old = $oid_old;
						}
					}
					if($p_cat==$action_cat || $action_cat=="0"){	
						if($total_quant_per_product!=0){
						?>
                		<tr><td><?php echo $i;?>.</td><td><?php echo $p_name;?></td><td><?php echo $p_code;?></td><td><?php echo $pcat_name;?></td><td><?php echo $total_quant_per_product;?></td><td style="text-align:center;"><div class="tooltip"><i class="material-icons">textsms</i><span class="tooltiptext" style="cursor: pointer;"><?php echo $oid_old;?></span></div></td>
                </tr>
                		<?php
						$i++;
						}
					}
					$oid="";
					$out_date=0;
					$total_quant_per_product = 0;
					$pid_old = $pid;
					$oid_old = "";
					$pcat_name="";
					}
				} ?>	
            </tbody>
        </table>
    </div>
    <script type="application/javascript">
	const getCellValue = (tr, idx) => tr.children[idx].innerText || tr.children[idx].textContent;

	const comparer = (idx, asc) => (a, b) => ((v1, v2) => 
		v1 !== '' && v2 !== '' && !isNaN(v1) && !isNaN(v2) ? v1 - v2 : v1.toString().localeCompare(v2)
		)(getCellValue(asc ? a : b, idx), getCellValue(asc ? b : a, idx));

	document.querySelectorAll('th').forEach(th => th.addEventListener('click', (() => {
		const table = th.closest('table');
		Array.from(table.querySelectorAll('tr:nth-child(n+2)'))
			.sort(comparer(Array.from(th.parentNode.children).indexOf(th), this.asc = !this.asc))
			.forEach(tr => table.appendChild(tr) );
	})));
	</script>
    <?php
}


//tutaj nowa lista 2022
function mm_production_summary_list(){
	global $wpdb;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$user_role = ( array ) $user_data->roles;
	
	@$results_per_page = $_GET["per_page_sel"];
	@$curretn_page = $_GET["pg"];
	@$sort_by = $_GET["sort_by"];
	@$sort_az = $_GET["sort_az"];
	@$changed_date = $_GET["changed_date"];
	@$changed_status = $_GET["changed_status"];
	$total_pages_result="0";
	$all_results_count="0";
	
	if($curretn_page==""){
		$curretn_page="1";
	}
	
	if($sort_by==""){
		$sort_by="out_date";
	}
	
	if($sort_az==""){
		$sort_az="ASC";
	}
	
	if($results_per_page==""){
		$results_per_page=1000;
	}
	
	if($changed_date!=""){
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '18', '$user_ID', 'Zmiana terminu realizacji MM Admin oid $changed_date @$ipAddress', '$current_time_log')");
		edit_date_mail_notification_admin($changed_date);
		edit_date_mail_notification_lead($changed_date);
		edit_date_mail_notification_KSG($changed_date);
		edit_date_mail_notification_hala($changed_date);
		edit_date_mail_notification_druk($changed_date);
		edit_date_mail_notification_contacts_WDM($changed_date)
		?>
        <script type="text/javascript">
		window.history.replaceState(null, null, '?');
		</script>
        <?php
	}
	
	if($changed_status!=""){
		$current_time_log = time();
		$current_time_log = $current_time_log+3600;
		$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
		@$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '17', '$user_ID', 'Zmiana statusu zamówienia przez MM Admin oid $changed_status @$ipAddress', '$current_time_log')");		
		edit_status_mail_notification_admin($changed_status);
		edit_status_mail_notification_lead($changed_status);
		edit_status_mail_notification_KSG($changed_status);
		?>
        <script type="text/javascript">
		window.history.replaceState(null, null, '?');
		</script>
        <?php
	}
	
	?>
    <form action="<?php echo get_permalink();?>?pg=<?php echo $curretn_page;?>" method="get" name="activity_filter" id="activity_filter">
    <input type="hidden" value="<?php echo $curretn_page;?>" name="pg" id="pg"/>
    <input type="hidden" value="<?php echo $sort_by;?>" name="sort_by" id="sort_by"/>
    <input type="hidden" value="<?php echo $sort_az;?>" name="sort_az" id="sort_az"/>
    <table class="ordersTable">
    <thead>
    <tr>
    <th style="width:20px">Lp.</th>
    <th style="width:100px; text-align:left;">Nr Z</th>
    <th style="text-align:center; width:70px;">
    	<a href="javascript:void(0)" onclick="sort_by('out_date')" title="Sortuj według: Termin">Termin</a>
        <?php 
		if($sort_by=="out_date"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:30px; text-align:left">
    	<a href="javascript:void(0)" onclick="sort_by('p_type')" title="Sortuj według: Typ">Typ</a>
        <?php 
		if($sort_by=="cid"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
	<th style="width:300px; text-align:left">
    	Zamówione elementy
	</th>
    <th style="width:100px; text-align:left">
    	Kolor
	</th>
    <th style="width:125px; text-align:left">
    	Status
	</th>
    <th style="width:100px; text-align:left;">
    	<a href="javascript:void(0)" onclick="sort_by('o_lead')" title="Sortuj według: Opiekun">Opiekun</a>
        <?php 
		if($sort_by=="o_lead"){
			if($sort_az=="ASC"){echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_up</i>';}else{echo '<i class="material-icons" style="font-size:14px;">keyboard_arrow_down</i>';}
		}?>
    </th>
    <th style="width:25px; text-align:left;">
    	Mapa
    </th>
    <th>&nbsp;</th>
    <th style="width:25px">
    <select name="per_page_sel" style="font-size:12px; padding:2px;" onchange="submit_filter_form()">
    	<option <?php if($results_per_page=="50"){?> selected="selected"<?php } ?>>50</option>
        <option <?php if($results_per_page=="100"){?> selected="selected"<?php } ?>>100</option>
        <option <?php if($results_per_page=="250"){?> selected="selected"<?php } ?>>250</option>
        <option <?php if($results_per_page=="500"){?> selected="selected"<?php } ?>>500</option>
        <option <?php if($results_per_page=="1000"){?> selected="selected"<?php } ?>>1000</option>
    </select></th>
    </tr>
    </thead>
    <tbody>
    
    <?php
		$o_count=0;
		
		$limit_start="0";
		$limit_end="0";
		
		if($curretn_page=="1"){
			$limit_start="0";
			$limit_end=$results_per_page;
			$o_count=0;
		}else{
			$o_count=$results_per_page*($curretn_page-1);
			$limit_start=$results_per_page*($curretn_page-1);
			$limit_end=$results_per_page;
		}
		
		$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY $sort_by $sort_az LIMIT $limit_start, $limit_end");
		
		$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY out_date DESC");
		foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
		}
		
		foreach ( $get_orders_results as $get_orders_results ){
			$oid = $get_orders_results->oid;
			$o_no = $get_orders_results->o_no;
			$o_no = substr($o_no, 0, strpos($o_no, "/"));
			$cid = $get_orders_results->cid;
			$rid = $get_orders_results->rid;
			@$in_date = date("d.m.Y", $get_orders_results->in_date);
			@$out_date = date("d.m.Y", $get_orders_results->out_date);
			@$out_date_js = date("Y-m-d", $get_orders_results->out_date);
			$p_type = $get_orders_results->p_type;
			$o_lead = $get_orders_results->o_lead;
			$o_status = $get_orders_results->o_status;
			$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
			foreach ( $get_client_results as $get_client_results ){
				$c_name=$get_client_results->c_name;
				$c_per=$get_client_results->c_per;
			}
			
			$get_recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid'");
			foreach ( $get_recipient_results as $get_recipient_results ){
					$r_address = $get_recipient_results->r_address;
					$r_address = preg_replace( "/[\n]/", "<br/>", $r_address );
					$r_name = $get_recipient_results->r_name;
			}
			
			$r_date=""; 
			if($c_name!=$r_name){
				$r_date.= "<br/><b>".$r_name."</b><br/>".$r_address;
			}else{
				$r_date.= "<br/>".$r_address;
			}
			
			$datestyle = date_style($get_orders_results->out_date);
			
			$o_count++;
			$user_info = get_userdata($o_lead);
			$first_name = substr($user_info->first_name, 0, 1).".";
			$last_name = $user_info->last_name;
			$u_name = $first_name." ".$last_name;
			$newurl = get_template_directory_uri();
			
			@$notification_status="";
			$get_notification_result = $wpdb->get_results("SELECT * FROM mm_orders_notifications WHERE oid='$oid' AND uid='$user_ID' LIMIT 0, 1");
			foreach ( $get_notification_result as $get_notification_result ){
				@$notification_status=$get_notification_result->status;
			}
			$notification_style="";
			if(@$notification_status=="1"){
				$notification_style = "background-color: #b0ebff;";
			}else{
				$notification_style = "";
			}
			?>
			<tr style=" <?php echo $notification_style;?> ">
                <td style="vertical-align:top;"><?php echo $o_count;?>.</td>
                <td style="vertical-align:top;"><b><?php echo $o_no;?></b><br /><i><?php echo $c_name;?></i><br/><span class="r_data"><?php echo $r_date;?></span></td>
                <td class="<?php echo $datestyle;?>" style="vertical-align:top; text-align:center;" id="date_<?php echo $oid;?>" <?php if(in_array('administrator', $user_role, true)){ ?> ondblclick="quick_edit_date(this,<?php echo $oid;?>,'<?php echo $out_date_js;?>', '<?php echo $newurl;?>');" <?php } ?> >
				<?php echo $out_date;?>
                </td>
                <td style="vertical-align:top; text-align:center;" class="<?php get_ptype_class($p_type);?>"><?php get_ptype($p_type);?></td>
                <td style="vertical-align:top; font-size:10px;"><?php get_order_products_compact($oid);?></td>
                <td style="vertical-align:top; font-size:10px;"><?php get_order_color($oid);?></td>
                <td style="vertical-align:top; font-size:10px;" id="status_<?php echo $oid;?>" <?php if(in_array('administrator', $user_role, true)){ ?> ondblclick="quick_edit_status(this,<?php echo $oid;?>, '<?php echo $newurl;?>');" <?php } ?>><?php get_order_status_compact($o_status, $oid);?></td>
                <td><?php echo $u_name;?></td>
                <td><?php get_order_delivery_location($p_type, $oid);?></td>
                <td>
                <?php 
					if(in_array('administrator', $user_role, true)){
				?>
                	<a href="<?php echo get_home_url();?>/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                <?php 
					}
					
					if(in_array('brygadzista_hala_mentor', $user_role, true)){
					?>
                        <a href="<?php echo get_home_url();?>/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                    <?php	
					}
					
					if(in_array('pracownik_hala_mentor', $user_role, true)){
					?>
                        <a href="<?php echo get_home_url();?>/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                    <?php	
					}
					
					if(in_array('pracownik_dzial_drukarski', $user_role, true)){
					?>
                        <a href="<?php echo get_home_url();?>/produkcja/dzial-drukarski/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                    <?php	
					}
					
					if(in_array('pracownik_dzial_graficzny', $user_role, true)){
					?>
                        <a href="<?php echo get_home_url();?>/produkcja/dzial-graficzny/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                    <?php	
					}
					
					if(in_array('pracownik_ksiegowosc', $user_role, true)){
					?>
                        <a href="<?php echo get_home_url();?>/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                    <?php	
					}					
					
					if(in_array('pracownik_sekretariat', $user_role, true)){
					?>
                        <a href="<?php echo get_home_url();?>/zamowienia/detale-zamowienia/?order_id=<?php echo $oid;?>"><i class='far fa-eye'></i></a>
                    <?php	
					}
				?>
                </td>
                <td style="text-align:center;"><input type="checkbox" id="zzo_oid" name="zzo_oid" value="<?php echo $oid;?>"/></td>
			</tr>   
			<?php
		}
		?>
    <tfoot>
    <tr>
    <td colspan="11">
    <div class="links">
    Strona:
    <?php 
    @$total_pages_result = ceil($all_results_count/$results_per_page);
	if($total_pages_result=="0"){
		$total_pages_result++;
	}	
    if($curretn_page>1){
        $prev_page = $curretn_page-1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $prev_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276E;</strong></a><?php
    }
    ?>
    <strong><?php echo $curretn_page;?> / <?php echo $total_pages_result;?></strong>
    <?php 
    if($total_pages_result!="1" && $curretn_page!=$total_pages_result){
        $next_page = $curretn_page+1;
        ?> <a href="<?php echo get_permalink();?>?pg=<?php echo $next_page;?>&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>"><strong>&#x276F;</strong></a><?php
    }
    ?>
    </div>
    </td>
    </tr>
    </tfoot>
    </tbody>
    </table>
    </form>
    <div class="back_btn"><a href="<?php echo get_template_directory_uri();?>/export_current_orders_list.php?type=full&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>" target="_blank">Eksportuj pełną listę</a></div>
    <div class="back_btn"><a href="javascript:void(0)" onclick="getSelectedOrdersToPrint('<?php echo get_template_directory_uri();?>/export_current_orders_list.php?type=selected')">Eksportuj wybrane zamówienia</a></div>
    <div class="print_btn"><a href="<?php echo get_template_directory_uri();?>/print_current_orders_list.php?type=full&sort_by=<?php echo $sort_by;?>&sort_az=<?php echo $sort_az;?>&per_page_sel=<?php echo $results_per_page;?>" target="_blank">Drukuj pełną listę</a></div>
    <div class="print_btn"><a href="javascript:void(0)" onclick="getSelectedOrdersToPrint('<?php echo get_template_directory_uri();?>/print_current_orders_list.php?type=selected')">Drukuj wybrane zamówienia</a></div>
    <!-- <?php echo get_template_directory_uri();?>/print_current_orders_list.php?type=selected -->
    <?php
}

function get_ptype($p_type){
	global $wpdb;
	$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE pt_status='1' AND id='$p_type' ORDER BY pt_name ASC");
	foreach ( $p_types_result as $p_types_result ){
		$pt_name = $p_types_result->pt_name;
		?><?php echo $pt_name;?><?php
	}	

}

function CSVget_ptype($p_type){
	global $wpdb;
	$p_types_result = $wpdb->get_results("SELECT * FROM mm_p_types WHERE pt_status='1' AND id='$p_type' ORDER BY pt_name ASC");
	foreach ( $p_types_result as $p_types_result ){
		$pt_name = $p_types_result->pt_name;
		return $pt_name;
	}	

}

function get_ptype_class($p_type){
	switch ($p_type) {
		case 1:
			//Wysyłka
			echo "p_type_shipping";
			break;
		case 2:
			//Dostawa
			echo "p_type_delivery";
			break;
		case 3:
			//Montaż
			echo "p_type_mount";
			break;
		case 4:
			//Odbiór osobisty
			echo "p_type_pickup";
			break;
		default:
			echo "p_type_default";
	}
		
}

function get_order_products_compact($oid){
	global $wpdb;
	$lp = 0;
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$lp++;
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$a = 0;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_name = str_replace("OLD_", "", $p_name);
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			
			$p_card = $product_data_results->p_card;
			$p_card_type = $product_data_results->p_card_type;
			$disp_card = $full_path."".$p_card;
			//$disp_card = 'data:'.$p_card_type.';base64,'.base64_encode($p_card).'';
		}
		?>
		<?php echo $quant."x ".$p_name;?><br/>
		<?php
		$a++;
	}
}

function get_order_products_compact_csv($oid){
	global $wpdb;
	$lp = 0;
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$lp++;
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$a = 0;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_name = str_replace("OLD_", "", $p_name);
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			
			$p_card = $product_data_results->p_card;
			$p_card_type = $product_data_results->p_card_type;
			$disp_card = $full_path."".$p_card;
			//$disp_card = 'data:'.$p_card_type.';base64,'.base64_encode($p_card).'';
		}
		?>
		<?php echo $quant."x ".$p_name.", ";?>
		<?php
		$a++;
	}
}

function CSVget_order_products_compact_csv($oid){
	global $wpdb;
	$lp = 0;
	$returnval="";
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		$lp++;
		$pid = $order_results->pid;
		$quant = $order_results->quant;
		$note = $order_results->note;
		$temp = $order_results->temp;
		$a = 0;
		$product_data_results = $wpdb->get_results("SELECT * FROM mm_products WHERE pid='$pid' LIMIT 0, 1");
		foreach ( $product_data_results as $product_data_results ){
			$p_name = $product_data_results->p_name;
			$p_name = str_replace("OLD_", "", $p_name);
			$p_code = $product_data_results->p_code;
			$p_img = $product_data_results->p_img;
			$p_img_type = $product_data_results->p_img_type;
			$full_path = wp_get_upload_dir();
			$full_path = $full_path['baseurl'];
			$full_path = $full_path."/products/";
			$disp_img = $full_path."".$p_img;
			//$disp_img = 'data:'.$p_img_type.';base64,'.base64_encode($p_img).'';
			
			$p_card = $product_data_results->p_card;
			$p_card_type = $product_data_results->p_card_type;
			$disp_card = $full_path."".$p_card;
			//$disp_card = 'data:'.$p_card_type.';base64,'.base64_encode($p_card).'';
		}
		?>
		<?php $returnval.= $quant."x ".$p_name.", ";?>
		<?php
		$a++;
	}
	return $returnval;
}

function get_order_status_compact($o_status, $oid){
	global $wpdb;
	$os_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$o_status' LIMIT 0, 1");
	foreach ( $os_results as $os_results ){
		$os_code = $os_results->os_code;
		$os_name = $os_results->os_name;
		$os_desc = $os_results->os_desc;
	}
	
	$os_date_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$o_status' AND oid='$oid' LIMIT 0, 1");
	foreach ( $os_date_results as $os_date_results ){
		$os_date = date("d.m.Y", $os_date_results->log_date);
	}
	
	echo $os_desc." (".$os_date.")";
}

function CSVget_order_status_compact($o_status, $oid){
	global $wpdb;
	$rerunval="";
	$os_results = $wpdb->get_results("SELECT * FROM mm_order_status WHERE os_id='$o_status' LIMIT 0, 1");
	foreach ( $os_results as $os_results ){
		$os_code = $os_results->os_code;
		$os_name = $os_results->os_name;
		$os_desc = $os_results->os_desc;
	}
	
	$os_date_results = $wpdb->get_results("SELECT * FROM mm_os_log WHERE os_id='$o_status' AND oid='$oid' LIMIT 0, 1");
	foreach ( $os_date_results as $os_date_results ){
		$os_date = date("d.m.Y", $os_date_results->log_date);
	}
	
	$rerunval.=$os_desc." (".$os_date.")";
	return $rerunval;
}

function get_order_delivery_location($p_type, $oid){
	global $wpdb;
	$get_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid'");
	foreach ( $get_orders_results as $get_orders_results ){
			$rid = $get_orders_results->rid;
	}
	
	$get_recipient_results = $wpdb->get_results("SELECT * FROM mm_recipients WHERE rid='$rid'");
	foreach ( $get_recipient_results as $get_recipient_results ){
			$r_address = $get_recipient_results->r_address;
	}
	
	switch ($p_type) {
		case 1:
			//Wysyłka
			echo "&nbsp;";
			break;
		case 2:
			//Dostawa
			?><a href="<?php echo "https://maps.google.com/?q=".$r_address;?>" target="_blank"><i class="fa fa-truck" aria-hidden="true" style="font-size:20px;"></i></a><?php
			break;
		case 3:
			//Montaż
			?><a href="<?php echo "https://maps.google.com/?q=".$r_address;?>" target="_blank"><i class="fa fa-truck" aria-hidden="true" style="font-size:20px;"></i></a><?php
			break;
		case 4:
			//Odbiór osobisty
			echo "&nbsp;";
			break;
		default:
			echo "&nbsp;";
	}
}

function get_order_color($oid){
	global $wpdb;
	$search = 'kolor';
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		@$pid = $order_results->pid;
		@$note = $order_results->note;
			
		$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' ORDER BY id ASC");
		foreach ( $product_options_results as $product_options_results ){
			@$opt = $product_options_results->opt;
			@$avid = $product_options_results->avid;
			
			$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
			foreach ( $option_result as $option_result ){
				@$att_name = $option_result->att_name;
			}
			
			$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
			foreach ( $att_result as $att_result ){
				@$att_val = $att_result->att_val;
			}
			
			
			if(preg_match("/{$search}/i", $att_name)) {
				echo @$att_name.": ".@$att_val."<br/>";
			}else{
				//echo "<br/>";
			}
			
		}

		//echo "<br/><br/><b>PEŁNA NOTATKA:</b> ".$note."<br/>";
		// dalej praca 2022
		$pieces = explode(" ", $note);
		$len=count($pieces);
		$set=0;
		$x=0;
		for ($i=0;$i<$len;$i++){
			//echo "[".$pieces[$i]."] (".$i.")";
			if(preg_match("/{$search}/i", $pieces[$i])) {
				//echo "<b>WYBRANE:</b> ".$pieces[$i]." (".$i.") ";
				echo $pieces[$i]." ";
				for($x=$i+1;$x<$len;$x++){//-$i+1
					if (str_contains($pieces[$x], ',')) {
						//echo $pieces[$i+$x]." (".$i+$x.") ";
						echo $pieces[$x]."<br/>";
						$set=1;
						break;
					}else{
						//echo $pieces[$i+$x]." (".$i+$x.") ";
						echo $pieces[$x]." ";
					}
				}
			}else{
				//echo $i." ";
			}
			if($set==1){
				break;
			}
		}
		$i=0;
		//echo ";";
	}
	//echo "<br/><br/>";
}

function get_order_color_csv($oid){
	global $wpdb;
	$search = 'kolor';
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		@$pid = $order_results->pid;
		@$note = $order_results->note;
			
		$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' ORDER BY id ASC");
		foreach ( $product_options_results as $product_options_results ){
			@$opt = $product_options_results->opt;
			@$avid = $product_options_results->avid;
			
			$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
			foreach ( $option_result as $option_result ){
				@$att_name = $option_result->att_name;
			}
			
			$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
			foreach ( $att_result as $att_result ){
				@$att_val = $att_result->att_val;
			}
			
			
			if(preg_match("/{$search}/i", $att_name)) {
				echo @$att_name.": ".@$att_val.", ";
			}else{
				//echo "<br/>";
			}
			
		}

		//echo "<br/><br/><b>PEŁNA NOTATKA:</b> ".$note."<br/>";
		// dalej praca 2022
		$pieces = explode(" ", $note);
		$len=count($pieces);
		$set=0;
		$x=0;
		for ($i=0;$i<$len;$i++){
			//echo "[".$pieces[$i]."] (".$i.")";
			if(preg_match("/{$search}/i", $pieces[$i])) {
				//echo "<b>WYBRANE:</b> ".$pieces[$i]." (".$i.") ";
				echo $pieces[$i]." ";
				for($x=$i+1;$x<$len;$x++){//-$i+1
					if (str_contains($pieces[$x], ',')) {
						//echo $pieces[$i+$x]." (".$i+$x.") ";
						echo $pieces[$x].", ";
						$set=1;
						break;
					}else{
						//echo $pieces[$i+$x]." (".$i+$x.") ";
						echo $pieces[$x]." ";
					}
				}
			}else{
				//echo $i." ";
			}
			if($set==1){
				break;
			}
		}
		$i=0;
		//echo ";";
	}
	//echo "<br/><br/>";
}

function CSVget_order_color_csv($oid){
	global $wpdb;
	$search = 'kolor';
	$rerutnval="";
	$order_results = $wpdb->get_results("SELECT * FROM mm_products_2_order WHERE oid='$oid' ORDER BY id ASC");
	foreach ( $order_results as $order_results ){
		@$pid = $order_results->pid;
		@$note = $order_results->note;
			
		$product_options_results = $wpdb->get_results("SELECT * FROM mm_atts_2_order WHERE pid='$pid' AND oid='$oid' ORDER BY id ASC");
		foreach ( $product_options_results as $product_options_results ){
			@$opt = $product_options_results->opt;
			@$avid = $product_options_results->avid;
			
			$option_result = $wpdb->get_results("SELECT * FROM mm_atts WHERE aid='$opt' AND att_status='1' LIMIT 0, 1");
			foreach ( $option_result as $option_result ){
				@$att_name = $option_result->att_name;
			}
			
			$att_result = $wpdb->get_results("SELECT * FROM mm_atts_vars WHERE aid='$opt' AND avid='$avid' LIMIT 0, 1");
			foreach ( $att_result as $att_result ){
				@$att_val = $att_result->att_val;
			}
			
			
			if(preg_match("/{$search}/i", $att_name)) {
				$rerutnval.=@$att_name.": ".@$att_val.", ";
			}else{

			}
			
		}

		$pieces = explode(" ", $note);
		$len=count($pieces);
		$set=0;
		$x=0;
		for ($i=0;$i<$len;$i++){
			if(preg_match("/{$search}/i", $pieces[$i])) {
				$rerutnval.=$pieces[$i]." ";
				for($x=$i+1;$x<$len;$x++){//-$i+1
					if (str_contains($pieces[$x], ',')) {
						$rerutnval.=$pieces[$x].", ";
						$set=1;
						break;
					}else{
						
						$rerutnval.=$pieces[$x]." ";
					}
				}
			}else{
				
			}
			if($set==1){
				break;
			}
		}
		$i=0;
		
	}
	return $rerutnval;
}

function order_forms_defaults(){
	global $wpdb;
	
	@$action = $_GET["action"];
	
	if($action=="submit"){
		?>
        <div class="form_msg_holder"><?php		
			@$order_form_vat = $_POST["order_form_vat"];
			@$payment = $_POST["payment"];
			@$notes = $_POST["notes"];
			@$pay_notes = $_POST["pay_notes"];
			
			$current_time_log = time();
			$current_time_log = $current_time_log+3600;
			$user_ID = get_current_user_id();
			$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
			
			$data_final_log="{ ".$order_form_vat."; ".$payment."; ".$notes."; ".$pay_notes."; }/n";
			
			$wpdb->query("UPDATE mm_order_forms_default SET vat='$order_form_vat', pay='$payment', info='$notes', pay_note='$pay_notes' WHERE fzd_id='1'");
			$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '35', '$user_ID', '$data_final_log @$ipAddress', '$current_time_log')");
			echo "Dane zostały zapisane.";
			?>
			<script>
			window.setTimeout(function(){
			window.location.href = "<?php echo get_permalink();?>";
			}, 1000);
			</script>
			<?php
		?></div><?php
	}
	
	$order_fz_results = $wpdb->get_results("SELECT * FROM mm_order_forms_default WHERE fzd_id='1' ORDER BY fzd_id ASC");
	foreach ( $order_fz_results as $order_fz_results ){
		@$vat = $order_fz_results->vat;
		@$pay = $order_fz_results->pay;
		@$info = $order_fz_results->info;
		@$pay_note = $order_fz_results->pay_note;
	}
	
	?>
    <form action="<?php echo get_permalink();?>?action=submit" method="post" name="order_form_fz" id="order_form_fz">
	<p>Dane podstawowe do Formularzy Zamówień</p>
    <p style="font-size:12px">Poniższe dane są używane jako wartości podstawowe przy tworzeniu nowego Formularza Zamówienia. Wszystkie zmiany będą aktywne dla nowych Formularzy Zamówień oraz istniejących Formularzy które nie były wcześniej zapisane z danymi indywidualnymi (tj. cenami jednostkowymi, stawką vat, sposobem zapłaty, itp. itd.).</p>
    <hr style="margin:10px 10px;"/>
    <label for="order_form_vat" class="order_form_vat_label">Stawka podatku VAT: </label>
    <input type="number" name="order_form_vat" style="width:70px; font-size:12px;" value="<?php echo $vat;?>"/> <b style="font-size:12px;">%</b>
    <br/><br/>
    <div class="order_form_note_fz">
    	<label for="payment" class="order_form_note_fz_label">Notatka - Sposób Zapłaty:</label>
        <textarea style="width:100%; font-size:12px;" id="payment" name="payment">
        	<?php echo $pay;?>
        </textarea>
        <script>
		CKEDITOR.replace('payment',{
			height: 150,
			width: 1020
			});
		</script>
        <br/>
    </div>
    <div class="order_form_note_fz">
    	<label for="notes" class="order_form_note_fz_label">Notatka - Spełnienie Obowiązku Informacyjnego:</label>
        <textarea style="width:100%; font-size:12px;" id="notes" name="notes">
        	<?php echo $info;?>
        </textarea>
        <script>
		CKEDITOR.replace('notes',{
			height: 350,
			width: 1020
			});
		</script>
        <br/>
    </div>
    <div class="order_form_note_fz">
    	<label for="notes" class="order_form_note_fz_label">Notatka - Inne Uwagi:</label>
        <textarea style="width:100%; font-size:12px;" id="pay_notes" name="pay_notes">
        	<?php echo $pay_note;?>
        </textarea>
        <script>
		CKEDITOR.replace('pay_notes',{
			height: 100,
			width: 1020
			});
		</script>
        <br/>
    </div>
    </form>
    <div class="print_btn"><a href="javascript:void(0)" onclick="submit_order_form_fz();" >Zapisz</a></div>
    <?php
}


add_action( 'wp_login', 'my_front_end_login'); 
add_action( 'wp_logout', 'my_front_end_logut' ); 
add_action( 'wp_login_failed', 'my_front_end_login_fail' ); 
add_action ('admin_init', 'wpadmin_access');

is_admin() or add_filter( 'the_content', 'run_my_content', 10, 1 );

function run_my_content($content){
	if (!is_admin()) {
		breadcrumbs();
		echo $content;
		mm_content(get_the_ID());
	}else{
		echo $content;
	}
}
 
function my_front_end_login($login) {
	global $wpdb;
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$user = get_user_by('login',$login);
    $user_ID = $user->ID;
	$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
	$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '1', '$user_ID', 'Logowanie @$ipAddress', '$current_time_log')");
}
 
function my_front_end_logut( $username ) {
	global $wpdb;
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
	$current_user_id_log = get_current_user_id();
	$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '2', '$current_user_id_log', 'Wylogowanie @$ipAddress', '$current_time_log')");
} 
 
function my_front_end_login_fail($login) {
	global $wpdb;
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$user = get_user_by('login',$login);
    $user_ID = $user->ID;
	$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
	$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '3', '$user_ID', 'Nieudane @$ipAddress', '$current_time_log')");
	?>
	<script>
	window.setTimeout(function(){
	window.location.href = "<?php echo get_home_url();?>";
	},0);
	</script>
	<?php
}

function wpadmin_access() {
	global $wpdb;
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
    $user_ID = get_current_user_id();
	$ipAddress = $_SERVER['REMOTE_ADDR'];//getHostByName(getHostName());
	if($user_ID!="1" && $user_ID!="16" && $user_ID!="35" && $user_ID!="24"){ // hard security for selected admins to access wp-admin
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '4', '$user_ID', 'WP-Admin @$ipAddress', '$current_time_log')");
		?>
		<script>
		window.setTimeout(function(){
		window.location.href = "<?php echo get_home_url();?>";
		},0);
		</script>
	<?php
	}else{
		$wpdb->query("INSERT INTO mm_activity_log (id, aid, uid, a_vars, date) VALUES ('', '5', '$user_ID', 'WP-Admin @$ipAddress', '$current_time_log')");
	}
}

function get_graphica_count(){
	global $wpdb;
	$count = 0;
	$os_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'11'");
	foreach ( $os_results as $os_results ){
		$count++;
	}
	return $count;
}

function get_printing_count(){
	global $wpdb;
	$count = 0;
	$os_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30'");
	foreach ( $os_results as $os_results ){
		$count++;
	}
	return $count;
}

function get_ship_count(){
	global $wpdb;
	$count = 0;
	$os_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'34' AND p_type='1'");
	foreach ( $os_results as $os_results ){
		$count++;
	}
	return $count;
}

function get_del_count(){
	global $wpdb;
	$count = 0;
	$os_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'40' AND p_type='2'");
	foreach ( $os_results as $os_results ){
		$count++;
	}
	return $count;
}

function get_assem_count(){
	global $wpdb;
	$count = 0;
	$os_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'46' AND p_type='3'");
	foreach ( $os_results as $os_results ){
		$count++;
	}
	return $count;
}

function get_hala_count(){
	global $wpdb;
	$count = 0;
	$os_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30'");
	foreach ( $os_results as $os_results ){
		$count++;
	}
	return $count;
}

function count_orders(){
	global $wpdb;
	$orders_count=0;
	//WHERE o_status>='2' AND o_status<'30'
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders  ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	echo $orders_count;
}

function count_production_orders(){
	$orders_count="0";
	$orders_count+=get_graphica_count();
	$orders_count+=get_printing_count();
	$orders_count+=get_hala_count();
	echo $orders_count;
}

function count_wdm_orders(){
	global $wpdb;
	$orders_count="0";
	$orders_count+=get_ship_count();
	$orders_count+=get_del_count();
	$orders_count+=get_assem_count();
	echo $orders_count;
}

function count_dm_orders(){
	global $wpdb;
	$orders_count="0";
	$orders_count+=get_del_count();
	$orders_count+=get_assem_count();
	echo $orders_count;
}

function count_production_orders_personal(){
	global $wpdb;
	$orders_count=0;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'11' AND o_lead='$user_ID' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	echo $orders_count;
}

function count_oo_orders_personal(){
	global $wpdb;
	$orders_count=0;
	$user_data = wp_get_current_user();
	$user_ID = $user_data->ID;
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'49' AND p_type='4' AND o_lead='$user_ID' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	echo $orders_count;
}

function count_oo_orders(){
	global $wpdb;
	$orders_count=0;
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='30' AND o_status<'49' AND p_type='4' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	echo $orders_count;
}


function count_mag_orders(){
	global $wpdb;
	$orders_count=0;
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_status>='3' AND o_status<'30' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$orders_count++;
	}
	echo $orders_count;
}

function count_mag_internal_orders(){
	global $wpdb;
	$all_results_count=0;
	$get_all_orders_results = $wpdb->get_results("SELECT * FROM mm_orders WHERE o_type='7' AND o_status<'53' ORDER BY out_date DESC");
	foreach ( $get_all_orders_results as $get_all_orders_results ){
		$all_results_count++;
	}
	echo $all_results_count;
}

function count_tools(){
	global $wpdb;
	$tools_count=0;
	$count_orders_results = $wpdb->get_results("SELECT * FROM mm_tools WHERE t_status='2' OR t_status='3' ORDER BY in_date DESC");
	foreach ( $count_orders_results as $count_orders_results ){
		$tools_count++;
	}
	echo $tools_count;
}

function get_client_by_id($cid){
	global $wpdb;
	$results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' ORDER BY cid DESC");
	foreach ( $results as $results ){
		$c_name=$results->c_name;
	}
	return $c_name;	
}

function filter_filename($filename, $beautify=true) {
	// sanitize filename
	$filename = preg_replace(
		'~
		[<>:"/\\|?*]|            # file system reserved https://en.wikipedia.org/wiki/Filename#Reserved_characters_and_words
		[\x00-\x1F]|             # control characters https://msdn.microsoft.com/en-us/library/windows/desktop/aa365247%28v=vs.85%29.aspx
		[\x7F\xA0\xAD]|          # non-printing characters DEL, NO-BREAK SPACE, SOFT HYPHEN
		[#\[\]@!$&\'()+,;=]|     # URI reserved https://tools.ietf.org/html/rfc3986#section-2.2
		[{}^\~`]                 # URL unsafe characters https://www.ietf.org/rfc/rfc1738.txt
		~x',
		'-', $filename);
	// avoids ".", ".." or ".hiddenFiles"
	$filename = ltrim($filename, '.-');
	// optional beautification
	if ($beautify) $filename = beautify_filename($filename);
	// maximize filename length to 255 bytes https://serverfault.com/a/9548/44086
	$ext = pathinfo($filename, PATHINFO_EXTENSION);
	$filename = mb_strcut(pathinfo($filename, PATHINFO_FILENAME), 0, 255 - ($ext ? strlen($ext) + 1 : 0), mb_detect_encoding($filename)) . ($ext ? '.' . $ext : '');
	return $filename;
}
	
	
function beautify_filename($filename) {
	// reduce consecutive characters
	$filename = preg_replace(array(
		// "file   name.zip" becomes "file-name.zip"
		'/ +/',
		// "file___name.zip" becomes "file-name.zip"
		'/_+/',
		// "file---name.zip" becomes "file-name.zip"
		'/-+/'
	), '-', $filename);
	$filename = preg_replace(array(
		// "file--.--.-.--name.zip" becomes "file.name.zip"
		'/-*\.-*/',
		// "file...name..zip" becomes "file.name.zip"
		'/\.{2,}/'
	), '.', $filename);
	// lowercase for windows/unix interoperability https://support.microsoft.com/kb/100625
	$filename = mb_strtolower($filename, mb_detect_encoding($filename));
	// ".file-name.-" becomes "file-name"
	$filename = trim($filename, '.-');
	return $filename;
}

function filter_filename_import($filename, $beautify=true){
	// sanitize filename
	$filename = preg_replace(
		'~
		[<>:"/\\|?*]|            # file system reserved https://en.wikipedia.org/wiki/Filename#Reserved_characters_and_words
		[\x00-\x1F]|             # control characters https://msdn.microsoft.com/en-us/library/windows/desktop/aa365247%28v=vs.85%29.aspx
		[\x7F\xA0\xAD]|          # non-printing characters DEL, NO-BREAK SPACE, SOFT HYPHEN
		[#\[\]@!$&\'()+,;=]|     # URI reserved https://tools.ietf.org/html/rfc3986#section-2.2
		[{}^\~`]                 # URL unsafe characters https://www.ietf.org/rfc/rfc1738.txt
		~x',
		'-', $filename);
	// avoids ".", ".." or ".hiddenFiles"
	$filename = ltrim($filename, '.-');
	// optional beautification
	if ($beautify) $filename = beautify_filename_import($filename);
	// maximize filename length to 255 bytes https://serverfault.com/a/9548/44086
	$ext = pathinfo($filename, PATHINFO_EXTENSION);
	$filename = mb_strcut(pathinfo($filename, PATHINFO_FILENAME), 0, 255 - ($ext ? strlen($ext) + 1 : 0), mb_detect_encoding($filename)) . ($ext ? '.' . $ext : '');
	return $filename;
}

function beautify_filename_import($filename) {
	// reduce consecutive characters
	$filename = preg_replace(array(
		// "file   name.zip" becomes "file-name.zip"
		'/ +/',
		// "file___name.zip" becomes "file-name.zip"
		'/_+/',
		// "file---name.zip" becomes "file-name.zip"
		'/-+/'
	), ' ', $filename);
	$filename = preg_replace(array(
		// "file--.--.-.--name.zip" becomes "file.name.zip"
		'/-*\.-*/',
		// "file...name..zip" becomes "file.name.zip"
		'/\.{2,}/'
	), ' ', $filename);
	// lowercase for windows/unix interoperability https://support.microsoft.com/kb/100625
	//$filename = mb_strtolower($filename, mb_detect_encoding($filename));
	// ".file-name.-" becomes "file-name"
	$filename = trim($filename, '.-');
	return $filename;
}

function date_style($chek_me){
	$twodays = "172800";
	$sevendays = "592200";
	$cuttent_date = time();
	$return_style = "";
	if(@$cuttent_date<=($chek_me-$sevendays)){
		$return_style.="green";
	}elseif(@$cuttent_date>=($chek_me-$sevendays) && @$cuttent_date<=($chek_me-$twodays)){
		$return_style.="orange";		
	}else{
		$return_style.="red";		
	}
	return $return_style;
}

function user_notification_center(){
	$user_ID = get_current_user_id();
	$newurl = get_template_directory_uri();
	
	?>
	<div class="unc_holder" id="unc_holder">
        <div class="unc_icon_holder" onclick="toggle_unc();"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i><div class="circle" id="circle"></div></div>
        <div id="notifications_holder">
        	<?php //unc_display_notifications($user_ID);?>
        </div>
	</div>
    <script type="text/javascript">		
		unc_get_notifications('<?php echo $newurl."', '".$user_ID;?>');
		
		function unc_get_notifications(newurl, user_id){			
			var get_imgs_url = newurl+"/get_unc.php";	
		
			$.post(get_imgs_url, {uid: user_id, url: newurl},
			function(data,status){
				document.getElementById("notifications_holder").innerHTML=""+data;
			});
			
			$.post(get_imgs_url, {counter: user_id},
			function(data,status){
				if(data==0){
					$("#unc_holder").fadeOut(1000);
				}else{
					$("#unc_holder").fadeIn(1000);
				}
				document.getElementById("circle").innerHTML=""+data;
			});
			
			setTimeout(unc_get_notifications, 5000, newurl, user_id);
		}
	</script>
	<?php
}

// notes notifications functions
function note_order_mail_notification($oid, $user_ID, $ksg_note){
global $wpdb;

$user_note = get_userdata($user_ID);	
$user_note_name = $user_note->first_name.' '.$user_note->last_name;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
		$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info = get_userdata($o_lead);		
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'';

$subject = "Nowa notatka produkcyjna - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '$o_lead', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function note_order_mail_notification_admin($oid, $user_ID, $ksg_note){
global $wpdb;

$user_note = get_userdata($user_ID);	
$user_note_name = $user_note->first_name.' '.$user_note->last_name;


$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
		$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(35);
$user_info2 = get_userdata(50);
$user_info3 = get_userdata(52);
$home_url = $home_url."/produkcja/dzial-graficzny/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';	
	
$message3 = 'Dzień dobry '.$user_info3->first_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';	
	
$message_db = 'Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'';

$subject = "Nowa notatka produkcyjna - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$user_email_address3 =  $user_info3->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '35', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '50', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '52', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
wp_mail($user_email_address3, $subject, $message3, $headers);
}

function note_order_mail_notification_hala($oid, $user_ID, $ksg_note){
global $wpdb;

$user_note = get_userdata($user_ID);	
$user_note_name = $user_note->first_name.' '.$user_note->last_name;


$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(31);	
$user_info2 = get_userdata(32);	
$home_url = $home_url."/produkcja/hala-produkcyjna/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'';

$subject = "Nowa notatka produkcyjna - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '31', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '32', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}

function note_order_mail_notification_druk($oid, $user_ID, $ksg_note){
global $wpdb;

$user_note = get_userdata($user_ID);	
$user_note_name = $user_note->first_name.' '.$user_note->last_name;


$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(28);	
$user_info2 = get_userdata(44);	
$home_url = $home_url."/produkcja/dzial-drukarski/detale-zamowienia/?order_id=".$oid;
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message2 = 'Dzień dobry '.$user_info2->first_name.' '.$user_info2->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'';

$subject = "Nowa notatka produkcyjna - ".$o_no;
$user_email_address =  $user_info->user_email;
$user_email_address2 =  $user_info2->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');

//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '28', '$subject', '$message_db', '$current_time_log', '1')");
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '44', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
wp_mail($user_email_address2, $subject, $message2, $headers);
}

function note_order_mail_notification_KSG($oid, $user_ID, $ksg_note){
global $wpdb;

$user_note = get_userdata($user_ID);	
$user_note_name = $user_note->first_name.' '.$user_note->last_name;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(18);	
$home_url = $home_url."/ksiegowosc/zamowienia/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'';

$subject = "Nowa notatka produkcyjna - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
//db notification
$current_time_log = time();
$current_time_log = $current_time_log+3600;
$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '18', '$subject', '$message_db', '$current_time_log', '1')");
// Send
wp_mail($user_email_address, $subject, $message, $headers);
}

function note_order_mail_notification_WDM($oid, $user_ID, $ksg_note){
global $wpdb;

$user_note = get_userdata($user_ID);	
$user_note_name = $user_note->first_name.' '.$user_note->last_name;

$order_type_result = $wpdb->get_results("SELECT * FROM mm_orders WHERE oid='$oid' ORDER BY oid ASC");
foreach ( $order_type_result as $order_type_result ){
	$o_no = $order_type_result->o_no;
	$o_lead = $order_type_result->o_lead;
	$p_type = $order_type_result->p_type;
	
	$cid = $order_type_result->cid;

	$get_client_results = $wpdb->get_results("SELECT * FROM mm_clients WHERE cid='$cid' LIMIT 0, 1");
	foreach ( $get_client_results as $get_client_results ){
		$c_name=$get_client_results->c_name;
	}
}
$home_url = get_home_url();
$user_info_olead = get_userdata($o_lead);
$user_info = get_userdata(27);	
$home_url = $home_url."/wdm/wysylka/detale-zamowienia/?order_id=".$oid;	
$message = 'Dzień dobry '.$user_info->first_name.' '.$user_info->last_name.',<br/><br/>Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'<br/><br/>Pozdrawiam,<br><i>Mentor Manager<br/>System Zarządzania Produkcją<i/><p style="font-size:10px; color:#888888;">Ta wiadomość została wygenerowana automatycznie. Proszę na nią nie odpowiadać</p>';

$message_db = 'Do zlecenia o numerze <a href="'.$home_url.'"><b>'.$o_no.' - '.$c_name.'</b></a> została dodana nowa notatka produkcyjna.<br/><br/>'.$ksg_note.'<br/>Notakta dodana przez: '.$user_note_name.'';

$subject = "Nowa notatka produkcyjna - ".$o_no;
$user_email_address =  $user_info->user_email;
$headers = array('Content-Type: text/html; charset=UTF-8');
// Send
if($p_type=="1" || $p_type=="4"){
	//db notification
	$current_time_log = time();
	$current_time_log = $current_time_log+3600;
	$wpdb->query("INSERT INTO mm_unc (id, uid, subject, message, unc_date, status) VALUES ('', '27', '$subject', '$message_db', '$current_time_log', '1')");
	wp_mail($user_email_address, $subject, $message, $headers);	
}
}
