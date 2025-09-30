<?php
class Insurance_Complementary_Admin_Menu {

    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menus'));
    }

    public function add_admin_menus() {
        add_menu_page(
            'بیمه تکمیلی',
            'بیمه تکمیلی',
            'manage_options',
            'insurance-complementary',
            array($this, 'dashboard_page'),
            'dashicons-shield-alt',
            30
        );

        add_submenu_page(
            'insurance-complementary',
            'تعریف کاربر',
            'تعریف کاربر',
            'manage_options',
            'insurance-complementary-user',
            array($this, 'user_management_page')
        );

        add_submenu_page(
            'insurance-complementary',
            'تنظیمات',
            'تنظیمات',
            'manage_options',
            'insurance-complementary-settings',
            array($this, 'settings_page')
        );

        add_submenu_page(
            'insurance-complementary',
            'اطلاعات جدول دارویی',
            'اطلاعات جدول دارویی',
            'manage_options',
            'insurance-complementary-drug-data',
            array($this, 'drug_data_page')
        );

        add_submenu_page(
            'insurance-complementary',
            'جدول دارویی',
            'جدول دارویی',
            'manage_options',
            'insurance-complementary-drug-table',
            array($this, 'drug_table_page')
        );

        add_submenu_page(
            'insurance-complementary',
            'گزارشات',
            'گزارشات',
            'manage_options',
            'insurance-complementary-reports',
            array($this, 'reports_page')
        );
    }

    public function dashboard_page() {
        include INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'templates/admin/dashboard.php';
    }

    public function user_management_page() {
        include INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'templates/admin/user-management.php';
    }

    public function settings_page() {
        include INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'templates/admin/settings.php';
    }

    public function drug_data_page() {
        include INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'templates/admin/drug-data.php';
    }

    public function drug_table_page() {
        include INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'templates/admin/drug-table.php';
    }

    public function reports_page() {
        include INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'templates/admin/reports.php';
    }
}

new Insurance_Complementary_Admin_Menu();
?>