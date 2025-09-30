<?php
class Insurance_Complementary_Drug_Data {

    private $table_product_types;
    private $table_packaging;
    private $table_manufacture_types;
    private $table_manufacturers;
    private $table_drug_groups;
    private $table_drug_categories1;
    private $table_drug_categories2;

    public function __construct() {
        global $wpdb;
        $this->table_product_types = $wpdb->prefix . 'btak_product_types';
        $this->table_packaging = $wpdb->prefix . 'btak_packaging';
        $this->table_manufacture_types = $wpdb->prefix . 'btak_manufacture_types';
        $this->table_manufacturers = $wpdb->prefix . 'btak_manufacturers';
        $this->table_drug_groups = $wpdb->prefix . 'btak_drug_groups';
        $this->table_drug_categories1 = $wpdb->prefix . 'btak_drug_categories1';
        $this->table_drug_categories2 = $wpdb->prefix . 'btak_drug_categories2';

        add_action('wp_ajax_insurance_complementary_drug_data_actions', array($this, 'handle_ajax_requests'));
    }

    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // جدول نوع کالا
        $table_product_types = $wpdb->prefix . 'btak_product_types';
        $sql1 = "CREATE TABLE $table_product_types (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            type_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY type_name (type_name)
        ) $charset_collate;";

        // جدول بسته بندی
        $table_packaging = $wpdb->prefix . 'btak_packaging';
        $sql2 = "CREATE TABLE $table_packaging (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            packaging_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY packaging_name (packaging_name)
        ) $charset_collate;";

        // جدول نوع ساخت
        $table_manufacture_types = $wpdb->prefix . 'btak_manufacture_types';
        $sql3 = "CREATE TABLE $table_manufacture_types (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            manufacture_type_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY manufacture_type_name (manufacture_type_name)
        ) $charset_collate;";

        // جدول سازنده
        $table_manufacturers = $wpdb->prefix . 'btak_manufacturers';
        $sql4 = "CREATE TABLE $table_manufacturers (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            manufacturer_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY manufacturer_name (manufacturer_name)
        ) $charset_collate;";

        // جدول گروه دارویی
        $table_drug_groups = $wpdb->prefix . 'btak_drug_groups';
        $sql5 = "CREATE TABLE $table_drug_groups (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            group_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY group_name (group_name)
        ) $charset_collate;";

        // جدول دسته بندی دارویی 1
        $table_drug_categories1 = $wpdb->prefix . 'btak_drug_categories1';
        $sql6 = "CREATE TABLE $table_drug_categories1 (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            category_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY category_name (category_name)
        ) $charset_collate;";

        // جدول دسته بندی دارویی 2
        $table_drug_categories2 = $wpdb->prefix . 'btak_drug_categories2';
        $sql7 = "CREATE TABLE $table_drug_categories2 (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            category_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY category_name (category_name)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql1);
        dbDelta($sql2);
        dbDelta($sql3);
        dbDelta($sql4);
        dbDelta($sql5);
        dbDelta($sql6);
        dbDelta($sql7);
    }

    public function handle_ajax_requests() {
        check_ajax_referer('insurance_complementary_nonce', 'nonce');

        $action = sanitize_text_field($_POST['action_type']);
        $tab = sanitize_text_field($_POST['tab']);

        switch($tab) {
            case 'product_types':
                $this->handle_product_types_ajax($action);
                break;
            case 'packaging':
                $this->handle_packaging_ajax($action);
                break;
            case 'manufacture_types':
                $this->handle_manufacture_types_ajax($action);
                break;
            case 'manufacturers':
                $this->handle_manufacturers_ajax($action);
                break;
            case 'drug_groups':
                $this->handle_drug_groups_ajax($action);
                break;
            case 'drug_categories1':
                $this->handle_drug_categories1_ajax($action);
                break;
            case 'drug_categories2':
                $this->handle_drug_categories2_ajax($action);
                break;
        }

        wp_die();
    }

    private function handle_generic_ajax($action, $table_name, $field_name) {
        global $wpdb;

        switch($action) {
            case 'add_item':
                if (!isset($_POST[$field_name])) {
                    wp_send_json_error('داده‌های لازم ارسال نشده است.');
                }

                $item_name = sanitize_text_field($_POST[$field_name]);
                if (empty($item_name)) {
                    wp_send_json_error('نام نمی‌تواند خالی باشد.');
                }

                // بررسی تکراری نبودن
                $existing = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$table_name} WHERE {$field_name} = %s",
                    $item_name
                ));

                if ($existing > 0) {
                    wp_send_json_error('این نام قبلاً ثبت شده است.');
                }

                $result = $wpdb->insert(
                    $table_name,
                    array($field_name => $item_name),
                    array('%s')
                );

                if ($result) {
                    wp_send_json_success('اطلاعات با موفقیت اضافه شد.');
                } else {
                    wp_send_json_error('خطا در اضافه کردن اطلاعات.');
                }
                break;

            case 'edit_item':
                $id = intval($_POST['id']);
                $item_name = sanitize_text_field($_POST[$field_name]);

                $result = $wpdb->update(
                    $table_name,
                    array($field_name => $item_name),
                    array('id' => $id),
                    array('%s'),
                    array('%d')
                );

                if ($result !== false) {
                    wp_send_json_success('اطلاعات با موفقیت ویرایش شد.');
                } else {
                    wp_send_json_error('خطا در ویرایش اطلاعات.');
                }
                break;

            case 'delete_item':
                $id = intval($_POST['id']);
                $result = $wpdb->delete($table_name, array('id' => $id), array('%d'));

                if ($result) {
                    wp_send_json_success('اطلاعات با موفقیت حذف شد.');
                } else {
                    wp_send_json_error('خطا در حذف اطلاعات.');
                }
                break;

            case 'get_item':
                $id = intval($_POST['id']);
                $item = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table_name} WHERE id = %d", $id));

                if ($item) {
                    wp_send_json_success($item);
                } else {
                    wp_send_json_error('اطلاعات یافت نشد.');
                }
                break;
        }
    }

    private function handle_product_types_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_product_types, 'type_name');
    }

    private function handle_packaging_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_packaging, 'packaging_name');
    }

    private function handle_manufacture_types_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_manufacture_types, 'manufacture_type_name');
    }

    private function handle_manufacturers_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_manufacturers, 'manufacturer_name');
    }

    private function handle_drug_groups_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_drug_groups, 'group_name');
    }

    private function handle_drug_categories1_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_drug_categories1, 'category_name');
    }

    private function handle_drug_categories2_ajax($action) {
        $this->handle_generic_ajax($action, $this->table_drug_categories2, 'category_name');
    }

    // توابع get برای دریافت داده‌ها
    public function get_product_types() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_product_types} ORDER BY created_at DESC");
    }

    public function get_packaging() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_packaging} ORDER BY created_at DESC");
    }

    public function get_manufacture_types() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_manufacture_types} ORDER BY created_at DESC");
    }

    public function get_manufacturers() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_manufacturers} ORDER BY created_at DESC");
    }

    public function get_drug_groups() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_drug_groups} ORDER BY created_at DESC");
    }

    public function get_drug_categories1() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_drug_categories1} ORDER BY created_at DESC");
    }

    public function get_drug_categories2() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_drug_categories2} ORDER BY created_at DESC");
    }
}

new Insurance_Complementary_Drug_Data();
?>