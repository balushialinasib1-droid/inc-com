<?php
class Insurance_Complementary_User_Management {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'btak_insurance_users';
    }

    public static function create_tables() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'btak_insurance_users';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            username varchar(100) NOT NULL,
            password varchar(255) NOT NULL,
            full_name varchar(200) NOT NULL,
            mobile varchar(11) NOT NULL,
            expiry_date date NOT NULL,
            pharmacy_name varchar(200) NOT NULL,
            status tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY username (username),
            UNIQUE KEY mobile (mobile)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public static function create_insurance_role() {
        remove_role('insurance_operator');
        add_role('insurance_operator', 'بیمه زن تکمیلی', array(
            'read' => true,
        ));
    }

    public function ajax_add_user() {
        global $wpdb;

        // بررسی وجود داده‌های لازم
        if (!isset($_POST['username']) || !isset($_POST['password'])) {
            wp_send_json_error('داده‌های لازم ارسال نشده است.');
        }

        $data = $this->validate_user_data($_POST);
        if (is_wp_error($data)) {
            wp_send_json_error($data->get_error_message());
        }

        $result = $wpdb->insert(
            $this->table_name,
            $data,
            array('%s', '%s', '%s', '%s', '%s', '%s')
        );

        if ($result) {
            // ایجاد کاربر وردپرس
            $user_id = username_exists($data['username']);
            if (!$user_id) {
                $user_id = wp_create_user($data['username'], $data['password'], $data['username'] . '@insurance.com');

                if (!is_wp_error($user_id)) {
                    $user = new WP_User($user_id);
                    $user->set_role('insurance_operator');

                    // آپدیت متاهای کاربر
                    update_user_meta($user_id, 'full_name', $data['full_name']);
                    update_user_meta($user_id, 'mobile', $data['mobile']);
                    update_user_meta($user_id, 'pharmacy_name', $data['pharmacy_name']);
                    update_user_meta($user_id, 'expiry_date', $data['expiry_date']);
                }
            }

            wp_send_json_success('کاربر با موفقیت ایجاد شد.');
        } else {
            wp_send_json_error('خطا در ایجاد کاربر: ' . $wpdb->last_error);
        }
    }

    public function ajax_edit_user() {
        global $wpdb;

        $user_id = intval($_POST['user_id']);
        $data = $this->validate_user_data($_POST, $user_id);

        if (is_wp_error($data)) {
            wp_send_json_error($data->get_error_message());
        }

        // اگر رمز عبور جدید وارد نشده، آن را حذف کن
        if (empty($_POST['password'])) {
            unset($data['password']);
        }

        // اضافه کردن وضعیت
        $data['status'] = intval($_POST['status']);

        $result = $wpdb->update(
            $this->table_name,
            $data,
            array('id' => $user_id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%d'),
            array('%d')
        );

        if ($result !== false) {
            // آپدیت کاربر وردپرس
            $user = get_user_by('login', $data['username']);
            if ($user) {
                if (!empty($_POST['password'])) {
                    wp_set_password($_POST['password'], $user->ID);
                }

                update_user_meta($user->ID, 'full_name', $data['full_name']);
                update_user_meta($user->ID, 'mobile', $data['mobile']);
                update_user_meta($user->ID, 'pharmacy_name', $data['pharmacy_name']);
                update_user_meta($user->ID, 'expiry_date', $data['expiry_date']);
            }

            wp_send_json_success('کاربر با موفقیت ویرایش شد.');
        } else {
            wp_send_json_error('خطا در ویرایش کاربر: ' . $wpdb->last_error);
        }
    }

    public function ajax_delete_user() {
        global $wpdb;

        $user_id = intval($_POST['user_id']);
        $result = $wpdb->delete($this->table_name, array('id' => $user_id), array('%d'));

        if ($result) {
            wp_send_json_success('کاربر با موفقیت حذف شد.');
        } else {
            wp_send_json_error('خطا در حذف کاربر.');
        }
    }

    public function ajax_get_user() {
        global $wpdb;

        $user_id = intval($_POST['user_id']);
        $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $user_id));

        if ($user) {
            wp_send_json_success($user);
        } else {
            wp_send_json_error('کاربر یافت نشد.');
        }
    }

    private function validate_user_data($post_data, $exclude_user_id = 0) {
        global $wpdb;

        $username = sanitize_user($post_data['username']);
        $password = sanitize_text_field($post_data['password']);
        $full_name = sanitize_text_field($post_data['full_name']);
        $mobile = sanitize_text_field($post_data['mobile']);
        $expiry_date = sanitize_text_field($post_data['expiry_date']);
        $pharmacy_name = sanitize_text_field($post_data['pharmacy_name']);

        // Validate required fields (به جز رمز عبور در حالت ویرایش)
        $required_fields = array('username', 'full_name', 'mobile', 'expiry_date', 'pharmacy_name');
        foreach ($required_fields as $field) {
            if (empty($$field)) {
                return new WP_Error('empty_fields', 'تمامی فیلدهای ضروری باید پر شوند.');
            }
        }

        // Validate mobile format
        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {
            return new WP_Error('invalid_mobile', 'شماره موبایل معتبر نیست.');
        }

        // Check unique username
        $username_query = $wpdb->prepare("SELECT id FROM {$this->table_name} WHERE username = %s", $username);
        if ($exclude_user_id > 0) {
            $username_query .= $wpdb->prepare(" AND id != %d", $exclude_user_id);
        }
        if ($wpdb->get_var($username_query)) {
            return new WP_Error('duplicate_username', 'نام کاربری قبلاً استفاده شده است.');
        }

        // Check unique mobile
        $mobile_query = $wpdb->prepare("SELECT id FROM {$this->table_name} WHERE mobile = %s", $mobile);
        if ($exclude_user_id > 0) {
            $mobile_query .= $wpdb->prepare(" AND id != %d", $exclude_user_id);
        }
        if ($wpdb->get_var($mobile_query)) {
            return new WP_Error('duplicate_mobile', 'شماره موبایل قبلاً استفاده شده است.');
        }

        $data = array(
            'username' => $username,
            'full_name' => $full_name,
            'mobile' => $mobile,
            'expiry_date' => $expiry_date,
            'pharmacy_name' => $pharmacy_name
        );

        // فقط اگر رمز عبور وارد شده باشد، آن را اضافه کن
        if (!empty($password)) {
            $data['password'] = wp_hash_password($password);
        }

        return $data;
    }

    public function get_users_count() {
        global $wpdb;

        $active = $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name} WHERE expiry_date >= CURDATE() AND status = 1");
        $expired = $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name} WHERE expiry_date < CURDATE() OR status = 0");

        return array('active' => $active, 'expired' => $expired);
    }

    public function get_all_users() {
        global $wpdb;
        return $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY created_at DESC");
    }
}

new Insurance_Complementary_User_Management();
?>