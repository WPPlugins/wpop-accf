<?php
/**
 * Plugin Name: Active Campaign & Contact Form 7 
 * Description: Add Contact Form 7 Data to Active Campiagn Contact lists.
 * Author: WPoperation
 * Plugin URI: https://wordpress.org/plugins/wpop-accf
 * Author URI: https://wpoperation.com
 * Version: 1.2.6
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpop-accf
 * Domain Path: /languages/
 **/
// Exit if accessed directly
if (!defined('ABSPATH'))
    exit;
if (!class_exists('ACCF7_Integration')) {
    class ACCF7_Integration
    {
        public function __construct(){
        
            /**
             * check for contact form 7
             */
            add_action('init', array($this,'accf7_plugin_dependencies'));
            add_action( 'admin_enqueue_scripts',array($this,'accf7_register_backend_assets') );
            add_action('init', array(&$this,'init'));
            add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), array($this,'accf7_pro_plugin_action_links') );
            add_action( 'admin_notices', array($this,'accf7_upgrade_notice') );
        }
        public function init(){
            load_plugin_textdomain('wpop-accf', false, dirname(plugin_basename(__FILE__)) . '/languages/');
        }
        public function accf7_plugin_dependencies() {
            define("ACCF7_PATH", plugin_dir_path(__FILE__));
            define("ACCF7_URL", plugin_dir_url(__FILE__));
            if (!class_exists('WPCF7')) {
                add_action('admin_notices',  array($this, 'cf7s_admin_notices'));
            } else {
                /**
                 * include settings
                 */
                require_once( ACCF7_PATH . 'includes/accf7-settings.php' );

                /**
                 * contact form 7 Subscribe class
                 */
                require_once( ACCF7_PATH . 'includes/accf7-subscribe.php' );                
            }
        }
        //Registering of backend js and css
        public function accf7_register_backend_assets() {
            wp_enqueue_script( 'accf7-admin-js', ACCF7_URL.'assets/admin.js', array( 'jquery' ), '1.0', true );
            wp_enqueue_style( 'accf7-admin-css', ACCF7_URL.'assets/admin.css');   
        }

        public function cf7s_admin_notices() {
            $class = 'notice notice-error';
            $message = esc_html__('Active Campaign & Contact Form 7  requires Contact form 7 to be installed and active.', 'wpop-accf');
            printf('<div class="%1$s"><p>%2$s</p></div>', $class, $message);
        }

        public function accf7_upgrade_notice() {
            if ( ! current_user_can( 'manage_options' ) ) {
                return;
            }
            $message   = esc_html__( 'Upgrade to premium version of ActiveCampaign & Contact Form 7 to unlock powerful features. Get up to 30% off for limited time.', 'wpop-accf' );
            $cta_url   = 'https://wpoperation.com/plugins/active-campaign-contact-form-7-pro/';
            $cta_label = esc_html__( 'View Details', 'wpop-accf' );
            ?>
            <div class="notice accf7-upgrade-notice is-dismissible">
                <div class="accf7-upgrade-notice__icon" aria-hidden="true">
                    <span class="dashicons dashicons-star-filled"></span>
                </div>
                <div class="accf7-upgrade-notice__body">
                    <p><?php echo esc_html( $message ); ?></p>
                </div>
                <a href="<?php echo esc_url( $cta_url ); ?>" target="_blank" rel="noopener noreferrer" class="accf7-upgrade-notice__cta">
                    <?php echo esc_html( $cta_label ); ?> &rarr;
                </a>
            </div>
            <?php
        }

        function accf7_pro_plugin_action_links( $links ) {
         
            $links[] = '<a href="https://wpoperation.com/plugins/active-campaign-contact-form-7-pro/" target="_blank" style="color:#05c305; font-weight:bold;">'.esc_html__('Go Pro','wpop-accf').'</a>';
            return $links;
        }
    }
    new ACCF7_Integration();
}