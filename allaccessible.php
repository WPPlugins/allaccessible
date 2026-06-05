<?php
/**
Plugin Name: AllAccessible
Plugin URI: https://www.allaccessible.org/platform/wordpress/
Description: AllAccessible Accessibility Plugin
Version: 1.2.6
Author: AllAccessible Team
Author URI: https://www.allaccessible.org/
Text Domain: allaccessible
Domain Path: /languages
 */

/**
 * Copyright (C) 2023 AllAccessible.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

/**
 * @package     AllAccessible
 * @version     1.2.6
 * @since       1.0
 * @author      AllAccessible Team
 * @copyright   Copyright (c) 2022 AllAccessible
 * @link        https://www.allaccessible.org/
 * @license     http://www.gnu.org/licenses/gpl.html
 */

if(!defined('ABSPATH')) {
    die('You are not allowed to call this page directly.');
}
function aacb_load_textdomain() {
    load_plugin_textdomain( 'allaccessible', false, basename( dirname( __FILE__ ) ) . '/languages/' );
}
add_action( 'init', 'aacb_load_textdomain' );
// =============================================
// Define Global Constants
// =============================================
if ( !defined('AACB_NAME') ) {
    if (isset($GLOBALS['aacb_siteOptions']->isWhitelabel) && $GLOBALS['aacb_siteOptions']->isWhitelabel) {
        define('AACB_NAME', _e( "Accessibility", 'allaccessible' ));
    } else {
        define('AACB_NAME', 'AllAccessible');
    }
}
//Set Current Plugin Version
if ( !defined('AACB_VERSION') ) {
    define('AACB_VERSION','1.2.6');
}
//Set Minimum WordPress version for compatibility
if( !defined('AACB_WP_MIN_VERSION') ){
    define('AACB_WP_MIN_VERSION','5.0');
}

if ( !defined('AACB_TEXT') ) {
    define('AACB_TEXT','allaccessible');
}

if ( !defined('AACB_DIR') ) {
    define('AACB_DIR', dirname( plugin_basename( __FILE__ ) ) );
}

// Set constant URI to the plugin URL.
if ( !defined('AACB_URL') ) {
    define('AACB_URL', plugin_dir_url( __FILE__ ) );
}

// Set constant path to the plugin directory.
if ( !defined('AACB_PATH') ) {
    define('AACB_PATH', plugin_dir_path( __FILE__ ) );
}

// Set the constant path to the plugin's javascript directory.
if( !defined('AACB_JS') ) {
    define('AACB_JS', AACB_URL . trailingslashit('assets') );
}

// Set the constant path to the plugin's CSS directory.
if( !defined('AACB_CSS') ) {
    define('AACB_CSS', AACB_URL . trailingslashit('assets') );
}

// Set the constant path to the plugin's images directory.
if( !defined('AACB_IMG') ) {
    define('AACB_IMG', AACB_URL . trailingslashit('assets') );
}

// Set the constant path to the plugin's includes directory.
if( !defined('AACB_INC') ) {
    define('AACB_INC', AACB_PATH . trailingslashit('inc') );
}

// Set the constant path to the plugin's includes directory.
if( !defined('AACB_SUPPORT') ) {
    define('AACB_SUPPORT','https://support.allaccessible.org/');
}

/**
 *  Load AllAccessible options
 */
function AllAccessible_getSiteOptions() {
    $apiUrl      ='https://app.allaccessible.org/api/get-site-options/';
    $apiResponse = wp_remote_post( $apiUrl,
        [
            'method'   =>'POST',
            'sslverify'=> false,
            'headers'  => [
                'content-type'=>'application/json',
            ],
            'body'       => json_encode(array('siteId'=> get_option('aacb_siteID')))
        ]
    );

    return json_decode( wp_remote_retrieve_body( $apiResponse ) );

}

/**
 *  Load AllAccessible Settings Page
 */
function AllAccessible_settings() {

    //TODO - improve
    $GLOBALS['aacb_accountID'] = get_option('aacb_accountID');

    if(!get_option('aacb_siteID') && get_option('aacb_accountID')){
        $apiUrl      ='https://app.allaccessible.org/api/get-site-id/';
        $apiResponse = wp_remote_post( $apiUrl,
            [
                'method'   =>'POST',
                'sslverify'=> false,
                'headers'  => [
                    'content-type'=>'application/json',
                ],
                'body'       => json_encode(array('pageUrl'=> get_bloginfo('wpurl'),'accountID'=> get_option('aacb_accountID')))
            ]
        );
        $apiBody     = json_decode( wp_remote_retrieve_body( $apiResponse ) );

        update_option('aacb_siteID', $apiBody );
    }

    $GLOBALS['aacb_accountID'] = get_option('aacb_siteID');

    if(get_option('aacb_siteID')){
        $GLOBALS['aacb_siteOptions'] = AllAccessible_getSiteOptions();
    }

    include AACB_INC .'AllAccessibleSettings.php';
}

//=========================
//Notification Request
//=========================
//function aacb_feedback_notification() {
//    $notification_text = __( 'Are you enjoying the AllAccessible Accessibility Plugin for WordPress?', 'allaccessible' );
//    $dismissed = get_user_meta(get_current_user_id(), 'aacb_feedback_dismissed');
//    $aacb_feedback = get_user_meta(get_current_user_id(), 'aacb_feedback');
//
//    if (!$aacb_feedback && !$dismissed) {
//        add_action('admin_notices', function () use ($notification_text) {
//            echo '<div data-dismissible="disable-done-notice-forever" class="notice aacb-feedback-notice notice-info is-dismissible">
//                <div class"aacb-feedback-content">
//                    <p>'.$notification_text.'</p>
//                    <p><a href="#" class="aacb-feedback" data-value="yes">'._e( 'Yes', 'allaccessible' ).'</a> |
//                    <a href="#" class="aacb-feedback" data-value="no">'._e( 'No', 'allaccessible' ).'</a></p>
//                </div>
//                <button type="button" class="notice-dismiss">
//                    <span class="screen-reader-text">'._e( 'Dismiss this notice', 'allaccessible' ).'.</span>
//                </button>
//            </div>';
//        });
//
//        add_action('admin_print_footer_scripts', function() {
//            echo '<script>
//                jQuery(".notice-info").on("click",".notice-dismiss, .aacb-closeout",function() {
//                    console.log(this);
//                    jQuery(".aacb-feedback-notice ").hide();
//                    jQuery.post(ajaxurl, {
//                        action: "dismiss_aacb_feedback_notification"
//                    });
//                });
//
//                jQuery(".notice-info").on("click",".aacb-feedback",function(e) {
//                    e.preventDefault();
//                    var feedback = jQuery(this).data("value");
//                    jQuery.post(ajaxurl, {
//                        action: "update_aacb_feedback",
//                        aacb_feedback: feedback
//                    }, function(response) {
//                        console.log(feedback);
//                        if(feedback == "no"){
//                            jQuery(".notice-info").html("<p>'._e( 'Would you like to provide more feedback about our plugin?', 'allaccessible' ).'</p><p><a class=\"aacb-closeout\" href=\"https://www.allaccessible.org/feedback?utm_source=wordpress&utm_medium=plugin&utm_id=wp-plugin-feedback\" target=\"_blank\">'._e( 'Yes, I would like to provide feedback', 'allaccessible' ).'</a><button type=\"button\" class=\"notice-dismiss\"><span class=\"screen-reader-text\">'._e( 'Dismiss this notice', 'allaccessible' ).'.</span></button></p>");
//                        } else {
//                            console.log(jQuery(".notice-info").html("<p>'._e( 'Glad to hear you are enjoying it. Would you consider leaving a positive review?', 'allaccessible' ).'</p><p>'._e( 'It really helps to support the plugin and help others to discover it too!', 'allaccessible' ).'</p><p><a class=\"aacb-closeout\" href=\"https://wordpress.org/support/plugin/allaccessible/reviews/#new-post\" target=\"_blank\">'._e( 'Yes, I will write a positive review.', 'allaccessible' ).'</a><button type=\"button\" class=\"notice-dismiss\"><span class=\"screen-reader-text\">'._e( 'Dismiss this notice', 'allaccessible' ).'.</span></button></p>"));
//                        }
//                });
//            });
//            </script>';
//        });
//    }
//}
//add_action('admin_enqueue_scripts', 'aacb_feedback_notification', 10);

add_action('wp_ajax_dismiss_aacb_feedback_notification', function () {
    update_user_meta(get_current_user_id(), 'aacb_feedback_dismissed', time());
    wp_die();
});

add_action('wp_ajax_update_aacb_feedback', function() {
    update_user_meta(get_current_user_id(), 'aacb_feedback', $_POST['aacb_feedback']);
    wp_die();
});

//=========================
// Add Script to Header
//=========================

if(get_option('aacb_accountID')){
    function AllAccessible_loadWidget() {
        if(!is_admin() && empty($_GET['et_fb'])){
            ?>
            <script data-accessible-account-id="<?php echo esc_attr(get_option('aacb_accountID')); ?>" id="allAccessibleWidget" src="https://app.allaccessible.org/api/<?php echo esc_attr(get_option('aacb_accountID')); ?>.js" defer></script>
            <?php
        }
    }
    add_action('wp_head','AllAccessible_loadWidget');
}

register_activation_hook( __FILE__ ,'AllAccessible_Activation');
register_deactivation_hook( __FILE__ ,'AllAccessible_Deactivation');


// =============================================
// Load JS and CSS
// =============================================

/**
 * Add admin scripts
 */
function AllAccessible_LoadScript($hook){

    if ('toplevel_page_allaccessible'!= $hook ) {
        wp_enqueue_style('allaccessible-style', AACB_CSS .'allaccessible-style.css',array(),AACB_VERSION);
        return;
    } else {
        wp_enqueue_style('allaccessible-spectrum-style', 'https://app.allaccessible.org/assets/plugins/custom/spectrum-2.0.8/dist/spectrum.min.css',array(),AACB_VERSION);
        wp_enqueue_script('allaccessible-spectrum', 'https://app.allaccessible.org/assets/plugins/custom/spectrum-2.0.8/dist/spectrum.js',array(),AACB_VERSION);
        wp_enqueue_style('allaccessible-select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',array(),AACB_VERSION);
        wp_enqueue_script('allaccessible-select2-script', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',array(),AACB_VERSION);
        wp_enqueue_style('allaccessible-admin-style', AACB_CSS .'allaccessible-style.css',array(),AACB_VERSION);
        wp_enqueue_script('allaccessible-custom', AACB_JS .'allaccessible-custom.js',array(),AACB_VERSION);

    }
}
add_action('admin_enqueue_scripts','AllAccessible_LoadScript');


// ===================================================
// Setup Core AllAccessible Admin Options and Settings
// ===================================================

/**
 *  Admin dashboard menu bar
 */
add_action('admin_menu','AllAccessible_integration');

function AllAccessible_integration() {
    add_menu_page(
        AACB_NAME,
        AACB_NAME,
        'manage_options',
        'allaccessible',
        'allaccessible_settings',
        'data:image/svg+xml;base64,PHN2ZyBpZD0iTGF5ZXJfMSIgZGF0YS1uYW1lPSJMYXllciAxIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIiB2aWV3Qm94PSIwIDAgMzE3LjkgMzE3Ljg5Ij48ZGVmcz48bGluZWFyR3JhZGllbnQgaWQ9ImxpbmVhci1ncmFkaWVudCIgeDE9IjE4My4yOSIgeTE9IjIxOC4yMiIgeDI9IjE4My4yOSIgeTI9IjQxLjI0IiBncmFkaWVudFVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHN0b3Agb2Zmc2V0PSIwIiBzdG9wLWNvbG9yPSIjMGY4Y2ZhIi8+PHN0b3Agb2Zmc2V0PSIxIiBzdG9wLWNvbG9yPSIjNTRiOGZmIi8+PC9saW5lYXJHcmFkaWVudD48bGluZWFyR3JhZGllbnQgaWQ9ImxpbmVhci1ncmFkaWVudC0yIiB4MT0iMTU4Ljk0IiB5MT0iMzA5LjQ3IiB4Mj0iMTU4Ljk2IiB5Mj0iMjMuMDgiIGdyYWRpZW50VW5pdHM9InVzZXJTcGFjZU9uVXNlIj48c3RvcCBvZmZzZXQ9IjAiIHN0b3AtY29sb3I9IiMwOTU3YjAiLz48c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiMyMTc5ZWIiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48cGF0aCBkPSJNMjU2LjYyLDU3Ljg4bC05Ny45LDk3LjlMMTEwLDEwN2MtMTcuOTMtMTcuOTMtNDUsOS4xOC0yNy4xMSwyNy4xMWw2Mi4yLDYyLjJhMTkuMDgsMTkuMDgsMCwwLDAsMTMuMzUsNS41OWguNjdhMTkuMTQsMTkuMTQsMCwwLDAsMTMuMzUtNS41OUwyODMuNzMsODVDMzAxLjY3LDY3LjA2LDI3NC41NSw0MCwyNTYuNjIsNTcuODhaIiBzdHlsZT0iZmlsbC1ydWxlOmV2ZW5vZGQ7ZmlsbDp1cmwoI2xpbmVhci1ncmFkaWVudCkiLz48cGF0aCBkPSJNMTU5LDYwLjMxYTI3Ljg2LDI3Ljg2LDAsMSwxLTI3Ljg2LDI3Ljg1QTI3Ljg1LDI3Ljg1LDAsMCwxLDE1OSw2MC4zMVpNMTU5LDBhMTU4Ljg4LDE1OC44OCwwLDEsMCwxMzguOSw4MS42MiwzMC40OCwzMC40OCwwLDAsMS03LDEwLjU0TDI3OC4yNiwxMDQuOGExMzEuMTEsMTMxLjExLDAsMCwxLTI1Ljc1LDE0NS44MmwtNDcuMzUtNDcuMzVjLTE3LjkzLTE3LjkzLTQ1LDkuMTgtMjcuMTEsMjcuMTFMMjIxLjY2LDI3NEExMzEuMjEsMTMxLjIxLDAsMCwxLDk2LDI3My44M2w0My42LTQzLjZjMTcuOTQtMTcuOTQtOS4xOS00NS0yNy4xMS0yNy4xMUw2NS4xNiwyNTAuNEExMzEsMTMxLDAsMCwxLDI0Mi4yOSw1Ny44OGw3LjE3LTcuMTZhMjkuMzMsMjkuMzMsMCwwLDEsMTcuMTktOC42N0ExNTguNDEsMTU4LjQxLDAsMCwwLDE1OSwwWiIgc3R5bGU9ImZpbGwtcnVsZTpldmVub2RkO2ZpbGw6dXJsKCNsaW5lYXItZ3JhZGllbnQtMikiLz48L3N2Zz4=',
        25
    );
}

/**
 * AllAccessible Initial Activation
 */
function AllAccessible_activation() {
    global $wpdb;
    $options = get_option('aacb_options');

    if ( ( $options['aacb_installed'] != 1 ) || ( ! is_array( $options ) ) ) {
        $opt = array(
            'aacb_installed'          => 1,
        );
        update_option('aacb_options', $opt );
    }

//    wp_redirect(admin_url('options-general.php?page=allaccessible'));
//    exit;

}

/**
 * AllAccessible Setting Saver
 */
function AllAccessible_save_settings() {

    $opt_name = isset($_POST['opt_name']) ? sanitize_text_field($_POST['opt_name']) : null;
    $opt_value = isset($_POST['opt_value']) ? sanitize_text_field($_POST['opt_value']) : null;
    $update = update_option($opt_name, $opt_value);

}
add_action('wp_ajax_AllAccessible_save_settings','AllAccessible_save_settings');

/**
 * AllAccessible Deactivation
 */
function AllAccessible_Deactivation() {
    delete_option( 'aacb_options' );
    delete_option( 'aacb_installed' );
    delete_option( 'aacb_siteID' );
    delete_option( 'aacb_accountID');
}

/**
 * Logs a debug statement to /wp-content/debug.log
 *
 * @param   string
 */
function AllAccessible_log_debug( $message ) {
    if ( WP_DEBUG === true ) {
        if ( is_array( $message ) || is_object( $message ) ) {
            error_log( print_r( $message, true ) );
        } else {
            error_log( esc_attr($message) );
        }
    }
}
