<?php
/**
 * Plugin Name: Insurance Complementary
 * Description: افزونه محاسبه بیمه تکمیلی برای داروخانه
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: insurance-complementary
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('INSURANCE_COMPLEMENTARY_VERSION', '1.0.0');
define('INSURANCE_COMPLEMENTARY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('INSURANCE_COMPLEMENTARY_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('INSURANCE_COMPLEMENTARY_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Include required files
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-core.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-admin-menu.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-user-management.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-settings.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-drug-data.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-drug-table.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-reports.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/class-frontend.php';
require_once INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/jdate.php';

// Initialize the plugin
function insurance_complementary_init() {
    new Insurance_Complementary_Core();
}
add_action('plugins_loaded', 'insurance_complementary_init');

// Activation hook
register_activation_hook(__FILE__, 'insurance_complementary_activate');
function insurance_complementary_activate() {
    Insurance_Complementary_User_Management::create_tables();
    Insurance_Complementary_User_Management::create_insurance_role();
    Insurance_Complementary_Settings::create_tables();
    Insurance_Complementary_Drug_Data::create_tables();
    Insurance_Complementary_Drug_Table::create_tables();
    Insurance_Complementary_Frontend::create_prescriptions_table();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'insurance_complementary_deactivate');
function insurance_complementary_deactivate() {
    // Deactivation code here
}

// ثبت shortcode - روش صحیح

add_shortcode('insurance_complementary_page', 'insurance_complementary_shortcode');

// یا روش جایگزین - مستقیم از کلاس
// add_shortcode('insurance_complementary_page', array('Insurance_Complementary_Frontend', 'insurance_complementary_page_shortcode'));
?>