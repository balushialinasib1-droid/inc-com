<?php
class Insurance_Complementary_Settings {

    private $table_technical_fee;
    private $table_specialties;
    private $table_insurances;
    private $table_organizations;

    public function __construct() {
        global $wpdb;
        $this->table_technical_fee = $wpdb->prefix . 'btak_technical_fee';
        $this->table_specialties = $wpdb->prefix . 'btak_specialties';
        $this->table_insurances = $wpdb->prefix . 'btak_insurances';
        $this->table_organizations = $wpdb->prefix . 'btak_organizations';

        add_action('wp_ajax_insurance_complementary_settings_actions', array($this, 'handle_ajax_requests'));
    }

    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // جدول حق فنی
        $table_technical_fee = $wpdb->prefix . 'btak_technical_fee';
        $sql1 = "CREATE TABLE $table_technical_fee (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            fee_amount bigint(20) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // جدول تخصص‌های پزشکی
        $table_specialties = $wpdb->prefix . 'btak_specialties';
        $sql2 = "CREATE TABLE $table_specialties (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            specialty_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY specialty_name (specialty_name)
        ) $charset_collate;";

        // جدول بیمه‌های تکمیلی
        $table_insurances = $wpdb->prefix . 'btak_insurances';
        $sql3 = "CREATE TABLE $table_insurances (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            insurance_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY insurance_name (insurance_name)
        ) $charset_collate;";

        // جدول سازمان‌ها
        $table_organizations = $wpdb->prefix . 'btak_organizations';
        $sql4 = "CREATE TABLE $table_organizations (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            organization_name varchar(200) NOT NULL,
            insurance_id mediumint(9) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY organization_name (organization_name)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql1);
        dbDelta($sql2);
        dbDelta($sql3);
        dbDelta($sql4);
    }

    public function handle_ajax_requests() {
        check_ajax_referer('insurance_complementary_nonce', 'nonce');

        $action = sanitize_text_field($_POST['action_type']);
        $tab = sanitize_text_field($_POST['tab']);

        switch($tab) {
            case 'basic':
                $this->handle_basic_settings_ajax($action);
                break;
            case 'insurances':
                $this->handle_insurances_ajax($action);
                break;
            case 'organizations':
                $this->handle_organizations_ajax($action);
                break;
        }

        wp_die();
    }

    private function handle_basic_settings_ajax($action) {
        global $wpdb;

        switch($action) {
            case 'save_technical_fee':
                $fee_amount = intval($_POST['fee_amount']);
                if ($fee_amount <= 0) {
                    wp_send_json_error('مبلغ حق فنی باید بزرگتر از صفر باشد.');
                }

                // حذف رکوردهای قبلی و ذخیره جدید
                $wpdb->query("DELETE FROM {$this->table_technical_fee}");
                $result = $wpdb->insert(
                    $this->table_technical_fee,
                    array('fee_amount' => $fee_amount),
                    array('%d')
                );

                if ($result) {
                    wp_send_json_success('حق فنی با موفقیت ذخیره شد.');
                } else {
                    wp_send_json_error('خطا در ذخیره حق فنی.');
                }
                break;

            case 'add_specialty':
                $specialty_name = sanitize_text_field($_POST['specialty_name']);
                if (empty($specialty_name)) {
                    wp_send_json_error('نام تخصص نمی‌تواند خالی باشد.');
                }

                $result = $wpdb->insert(
                    $this->table_specialties,
                    array('specialty_name' => $specialty_name),
                    array('%s')
                );

                if ($result) {
                    wp_send_json_success('تخصص با موفقیت اضافه شد.');
                } else {
                    wp_send_json_error('خطا در اضافه کردن تخصص.');
                }
                break;

            case 'edit_specialty':
                $id = intval($_POST['id']);
                $specialty_name = sanitize_text_field($_POST['specialty_name']);

                $result = $wpdb->update(
                    $this->table_specialties,
                    array('specialty_name' => $specialty_name),
                    array('id' => $id),
                    array('%s'),
                    array('%d')
                );

                if ($result !== false) {
                    wp_send_json_success('تخصص با موفقیت ویرایش شد.');
                } else {
                    wp_send_json_error('خطا در ویرایش تخصص.');
                }
                break;

            case 'delete_specialty':
                $id = intval($_POST['id']);
                $result = $wpdb->delete($this->table_specialties, array('id' => $id), array('%d'));

                if ($result) {
                    wp_send_json_success('تخصص با موفقیت حذف شد.');
                } else {
                    wp_send_json_error('خطا در حذف تخصص.');
                }
                break;

            case 'get_specialty':
                $id = intval($_POST['id']);
                $specialty = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_specialties} WHERE id = %d", $id));

                if ($specialty) {
                    wp_send_json_success($specialty);
                } else {
                    wp_send_json_error('تخصص یافت نشد.');
                }
                break;
        }
    }

    private function handle_insurances_ajax($action) {
        global $wpdb;

        switch($action) {
            case 'add_insurance':
                $insurance_name = sanitize_text_field($_POST['insurance_name']);
                if (empty($insurance_name)) {
                    wp_send_json_error('نام بیمه نمی‌تواند خالی باشد.');
                }

                $result = $wpdb->insert(
                    $this->table_insurances,
                    array('insurance_name' => $insurance_name),
                    array('%s')
                );

                if ($result) {
                    wp_send_json_success('بیمه با موفقیت اضافه شد.');
                } else {
                    wp_send_json_error('خطا در اضافه کردن بیمه.');
                }
                break;

            case 'edit_insurance':
                $id = intval($_POST['id']);
                $insurance_name = sanitize_text_field($_POST['insurance_name']);

                $result = $wpdb->update(
                    $this->table_insurances,
                    array('insurance_name' => $insurance_name),
                    array('id' => $id),
                    array('%s'),
                    array('%d')
                );

                if ($result !== false) {
                    wp_send_json_success('بیمه با موفقیت ویرایش شد.');
                } else {
                    wp_send_json_error('خطا در ویرایش بیمه.');
                }
                break;

            case 'delete_insurance':
                $id = intval($_POST['id']);
                $result = $wpdb->delete($this->table_insurances, array('id' => $id), array('%d'));

                if ($result) {
                    wp_send_json_success('بیمه با موفقیت حذف شد.');
                } else {
                    wp_send_json_error('خطا در حذف بیمه.');
                }
                break;

            case 'get_insurance':
                $id = intval($_POST['id']);
                $insurance = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_insurances} WHERE id = %d", $id));

                if ($insurance) {
                    wp_send_json_success($insurance);
                } else {
                    wp_send_json_error('بیمه یافت نشد.');
                }
                break;
        }
    }

    private function handle_organizations_ajax($action) {
        global $wpdb;

        switch($action) {
            case 'add_organization':
                $organization_name = sanitize_text_field($_POST['organization_name']);
                $insurance_id = intval($_POST['insurance_id']);

                if (empty($organization_name)) {
                    wp_send_json_error('نام سازمان نمی‌تواند خالی باشد.');
                }

                if ($insurance_id <= 0) {
                    wp_send_json_error('بیمه مرتبط باید انتخاب شود.');
                }

                $result = $wpdb->insert(
                    $this->table_organizations,
                    array(
                        'organization_name' => $organization_name,
                        'insurance_id' => $insurance_id
                    ),
                    array('%s', '%d')
                );

                if ($result) {
                    wp_send_json_success('سازمان با موفقیت اضافه شد.');
                } else {
                    wp_send_json_error('خطا در اضافه کردن سازمان.');
                }
                break;

            case 'edit_organization':
                $id = intval($_POST['id']);
                $organization_name = sanitize_text_field($_POST['organization_name']);
                $insurance_id = intval($_POST['insurance_id']);

                $result = $wpdb->update(
                    $this->table_organizations,
                    array(
                        'organization_name' => $organization_name,
                        'insurance_id' => $insurance_id
                    ),
                    array('id' => $id),
                    array('%s', '%d'),
                    array('%d')
                );

                if ($result !== false) {
                    wp_send_json_success('سازمان با موفقیت ویرایش شد.');
                } else {
                    wp_send_json_error('خطا در ویرایش سازمان.');
                }
                break;

            case 'delete_organization':
                $id = intval($_POST['id']);
                $result = $wpdb->delete($this->table_organizations, array('id' => $id), array('%d'));

                if ($result) {
                    wp_send_json_success('سازمان با موفقیت حذف شد.');
                } else {
                    wp_send_json_error('خطا در حذف سازمان.');
                }
                break;

            case 'get_organization':
                $id = intval($_POST['id']);
                $organization = $wpdb->get_row($wpdb->prepare("
                    SELECT o.*, i.insurance_name
                    FROM {$this->table_organizations} o
                    LEFT JOIN {$this->table_insurances} i ON o.insurance_id = i.id
                    WHERE o.id = %d
                ", $id));

                if ($organization) {
                    wp_send_json_success($organization);
                } else {
                    wp_send_json_error('سازمان یافت نشد.');
                }
                break;
        }
    }

    public function get_technical_fee() {
        global $wpdb;
        return $wpdb->get_var("SELECT fee_amount FROM {$this->table_technical_fee} ORDER BY id DESC LIMIT 1");
    }

    public function get_specialties() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_specialties} ORDER BY created_at DESC");
    }

    public function get_insurances() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_insurances} ORDER BY created_at DESC");
    }

    public function get_organizations() {
        global $wpdb;
        return $wpdb->get_results("
            SELECT o.*, i.insurance_name
            FROM {$this->table_organizations} o
            LEFT JOIN {$this->table_insurances} i ON o.insurance_id = i.id
            ORDER BY o.created_at DESC
        ");
    }
}

new Insurance_Complementary_Settings();
?>