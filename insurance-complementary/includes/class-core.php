<?php

class Insurance_Complementary_Core {

    public function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        add_action('init', array($this, 'load_textdomain'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('wp_ajax_insurance_complementary_user_actions', array($this, 'handle_ajax_requests'));
    }

    public function load_textdomain() {
        load_plugin_textdomain('insurance-complementary', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'insurance-complementary') === false) {
            return;
        }

        // Bootstrap CSS
        wp_enqueue_style('insurance-complementary-bootstrap', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/css/bootstrap.min.css', array(), '5.3.0');

        // DataTables CSS
        wp_enqueue_style('insurance-complementary-datatables', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/css/dataTables.bootstrap5.min.css', array(), '1.13.4');

        // Admin custom CSS
        wp_enqueue_style('insurance-complementary-admin', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/css/admin-style.css', array(), INSURANCE_COMPLEMENTARY_VERSION);

        // jQuery (ЗТ жСПЃСУ ЗУКЭЗПе гнќднг)
        wp_enqueue_script('jquery');

        // Bootstrap JS
        wp_enqueue_script('insurance-complementary-bootstrap', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/js/bootstrap.bundle.min.js', array('jquery'), '5.3.0', true);

        // DataTables JS
        wp_enqueue_script('insurance-complementary-datatables', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/js/jquery.dataTables.min.js', array('jquery'), '1.13.4', true);
        wp_enqueue_script('insurance-complementary-datatables-bootstrap', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/js/dataTables.bootstrap5.min.js', array('insurance-complementary-datatables'), '1.13.4', true);

        // Admin custom JS
        wp_enqueue_script('insurance-complementary-admin', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/js/admin-script.js', array('jquery', 'insurance-complementary-datatables'), INSURANCE_COMPLEMENTARY_VERSION, true);

        wp_localize_script('insurance-complementary-admin', 'insurance_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('insurance_complementary_nonce')
        ));
    }

    public function enqueue_frontend_assets() {
        if (is_page() && has_shortcode(get_post()->post_content, 'insurance_complementary_page')) {
            wp_enqueue_style('insurance-complementary-bootstrap', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/css/bootstrap.min.css', array(), '5.3.0');
            wp_enqueue_style('insurance-complementary-frontend', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/css/frontend.css', array(), INSURANCE_COMPLEMENTARY_VERSION);

            wp_enqueue_script('jquery');
            wp_enqueue_script('insurance-complementary-bootstrap', INSURANCE_COMPLEMENTARY_PLUGIN_URL . 'assets/js/bootstrap.bundle.min.js', array('jquery'), '5.3.0', true);

            wp_localize_script('jquery', 'insurance_frontend_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('insurance_complementary_nonce')
            ));
        }
    }

    public function handle_ajax_requests() {
        check_ajax_referer('insurance_complementary_nonce', 'nonce');

        $action = sanitize_text_field($_POST['action_type']);
        $user_manager = new Insurance_Complementary_User_Management();

        switch($action) {
            case 'add_user':
                $user_manager->ajax_add_user();
                break;
            case 'edit_user':
                $user_manager->ajax_edit_user();
                break;
            case 'delete_user':
                $user_manager->ajax_delete_user();
                break;
            case 'get_user':
                $user_manager->ajax_get_user();
                break;
        }

        wp_die();
    }
}
?>