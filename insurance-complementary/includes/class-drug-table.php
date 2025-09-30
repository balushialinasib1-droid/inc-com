<?php

class Insurance_Complementary_Drug_Table
{

    private $table_name;
    private $drug_data_manager;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'btak_drug_table';
        $this->drug_data_manager = new Insurance_Complementary_Drug_Data();

        add_action('wp_ajax_insurance_complementary_drug_table_actions', array($this, 'handle_ajax_requests'));
    }

    public static function create_tables()
    {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $table_name = $wpdb->prefix . 'btak_drug_table';
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            product_code varchar(50) NOT NULL,
            product_name varchar(500) NOT NULL,
            generic_code varchar(50) NOT NULL,
            product_type_id mediumint(9),
            packaging_id mediumint(9),
            manufacture_type_id mediumint(9),
            manufacturer_id mediumint(9),
            drug_group_id mediumint(9),
            drug_category1_id mediumint(9),
            drug_category2_id mediumint(9),
            iranian_equivalent_code varchar(50),
            commitment_amount bigint(20) DEFAULT 0,
            unit_price bigint(20) DEFAULT 0,
            age_condition tinyint(2) DEFAULT 0,
            pharmacopoeia tinyint(1) DEFAULT 1,
            added_by mediumint(9),
            prescription_number varchar(100),
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY product_code (product_code),
            KEY iranian_equivalent_code (iranian_equivalent_code)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public function handle_ajax_requests()
    {
        check_ajax_referer('insurance_complementary_nonce', 'nonce');

        $action = sanitize_text_field($_POST['action_type']);

        switch ($action) {
            case 'add_drug':
                $this->ajax_add_drug();
                break;
            case 'edit_drug':
                $this->ajax_edit_drug();
                break;
            case 'delete_drug':
                $this->ajax_delete_drug();
                break;
            case 'get_drug':
                $this->ajax_get_drug();
                break;
            case 'check_product_code':
                $this->ajax_check_product_code();
                break;
            case 'check_iranian_code':
                $this->ajax_check_iranian_code();
                break;
            case 'upload_excel':
                $this->ajax_upload_excel();
                break;
        }

        wp_die();
    }

    private function ajax_add_drug()
    {
        global $wpdb;

        $data = $this->validate_drug_data($_POST);
        if (is_wp_error($data)) {
            wp_send_json_error($data->get_error_message());
        }

        $result = $wpdb->insert($this->table_name, $data, $this->get_data_formats());

        if ($result) {
            wp_send_json_success('دارو با موفقیت اضافه شد.');
        } else {
            wp_send_json_error('خطا در اضافه کردن دارو: ' . $wpdb->last_error);
        }
    }

    private function ajax_edit_drug()
    {
        global $wpdb;

        $drug_id = intval($_POST['drug_id']);
        $data = $this->validate_drug_data($_POST, $drug_id);

        if (is_wp_error($data)) {
            wp_send_json_error($data->get_error_message());
        }

        $result = $wpdb->update(
            $this->table_name,
            $data,
            array('id' => $drug_id),
            $this->get_data_formats(),
            array('%d')
        );

        if ($result !== false) {
            wp_send_json_success('دارو با موفقیت ویرایش شد.');
        } else {
            wp_send_json_error('خطا در ویرایش دارو: ' . $wpdb->last_error);
        }
    }

    private function ajax_delete_drug()
    {
        global $wpdb;

        $drug_id = intval($_POST['drug_id']);
        $result = $wpdb->delete($this->table_name, array('id' => $drug_id), array('%d'));

        if ($result) {
            wp_send_json_success('دارو با موفقیت حذف شد.');
        } else {
            wp_send_json_error('خطا در حذف دارو.');
        }
    }

    private function ajax_get_drug() {
        global $wpdb;

        $drug_id = intval($_POST['drug_id']);
        $drug = $wpdb->get_row($wpdb->prepare("
            SELECT dt.*,
                   u.user_login as username,
                   um1.meta_value as full_name,
                   um2.meta_value as mobile,
                   um3.meta_value as pharmacy_name,
                   um4.meta_value as expiry_date
            FROM {$this->table_name} dt
            LEFT JOIN {$wpdb->users} u ON dt.added_by = u.ID
            LEFT JOIN {$wpdb->usermeta} um1 ON u.ID = um1.user_id AND um1.meta_key = 'full_name'
            LEFT JOIN {$wpdb->usermeta} um2 ON u.ID = um2.user_id AND um2.meta_key = 'mobile'
            LEFT JOIN {$wpdb->usermeta} um3 ON u.ID = um3.user_id AND um3.meta_key = 'pharmacy_name'
            LEFT JOIN {$wpdb->usermeta} um4 ON u.ID = um4.user_id AND um4.meta_key = 'expiry_date'
            WHERE dt.id = %d
        ", $drug_id));

        if ($drug) {
            wp_send_json_success($drug);
        } else {
            wp_send_json_error('دارو یافت نشد.');
        }
    }

    private function ajax_check_product_code()
    {
        global $wpdb;

        $product_code = sanitize_text_field($_POST['product_code']);
        $exclude_id = isset($_POST['exclude_id']) ? intval($_POST['exclude_id']) : 0;

        $query = $wpdb->prepare("SELECT COUNT(*) FROM {$this->table_name} WHERE product_code = %s", $product_code);
        if ($exclude_id > 0) {
            $query .= $wpdb->prepare(" AND id != %d", $exclude_id);
        }

        $exists = $wpdb->get_var($query);
        wp_send_json_success(array('exists' => $exists > 0));
    }

    private function ajax_check_iranian_code()
    {
        global $wpdb;

        $iranian_code = sanitize_text_field($_POST['iranian_code']);
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name} WHERE iranian_equivalent_code = %s",
            $iranian_code
        ));

        wp_send_json_success(array('exists' => $exists > 0));
    }

    private function validate_drug_data($post_data, $exclude_id = 0)
    {
        global $wpdb;

        $required_fields = array(
            'product_code' => 'کد کالا',
            'product_name' => 'نام کالا',
            'generic_code' => 'کد ژنریک'
        );

        foreach ($required_fields as $field => $name) {
            if (empty($post_data[$field])) {
                return new WP_Error('empty_field', 'فیلد ' . $name . ' الزامی است.');
            }
        }

        // بررسی تکراری نبودن کد کالا
        $product_code = sanitize_text_field($post_data['product_code']);
        $query = $wpdb->prepare("SELECT id FROM {$this->table_name} WHERE product_code = %s", $product_code);
        if ($exclude_id > 0) {
            $query .= $wpdb->prepare(" AND id != %d", $exclude_id);
        }
        if ($wpdb->get_var($query)) {
            return new WP_Error('duplicate_code', 'کد کالا تکراری است.');
        }

        // بررسی وجود کد معادل ایرانی (اگر وارد شده)
        $iranian_code = sanitize_text_field($post_data['iranian_equivalent_code']);
        if (!empty($iranian_code)) {
            $iranian_exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$this->table_name} WHERE iranian_equivalent_code = %s",
                $iranian_code
            ));
            if ($iranian_exists == 0) {
                return new WP_Error('invalid_iranian_code', 'کد معادل ایرانی در سیستم وجود ندارد.');
            }
        }

        return array(
            'product_code' => $product_code,
            'product_name' => sanitize_text_field($post_data['product_name']),
            'generic_code' => sanitize_text_field($post_data['generic_code']),
            'product_type_id' => intval($post_data['product_type_id']),
            'packaging_id' => intval($post_data['packaging_id']),
            'manufacture_type_id' => intval($post_data['manufacture_type_id']),
            'manufacturer_id' => intval($post_data['manufacturer_id']),
            'drug_group_id' => intval($post_data['drug_group_id']),
            'drug_category1_id' => intval($post_data['drug_category1_id']),
            'drug_category2_id' => intval($post_data['drug_category2_id']),
            'iranian_equivalent_code' => $iranian_code,
            'commitment_amount' => intval($post_data['commitment_amount']),
            'unit_price' => intval($post_data['unit_price']),
            'age_condition' => intval($post_data['age_condition']),
            'pharmacopoeia' => isset($post_data['pharmacopoeia']) ? 1 : 0,
            'added_by' => get_current_user_id(),
            'prescription_number' => sanitize_text_field($post_data['prescription_number'])
        );
    }

    private function get_data_formats()
    {
        return array('%s', '%s', '%s', '%d', '%d', '%d', '%d', '%d', '%d', '%d', '%s', '%d', '%d', '%d', '%d', '%d', '%s');
    }

    public function get_drugs_count()
    {
        global $wpdb;
        return $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name}");
    }

    public function get_all_drugs()
    {
        global $wpdb;
        return $wpdb->get_results("
            SELECT dt.*,
                   pt.type_name as product_type_name,
                   p.packaging_name,
                   mt.manufacture_type_name,
                   m.manufacturer_name,
                   dg.group_name as drug_group_name,
                   dc1.category_name as category1_name,
                   dc2.category_name as category2_name,
                   u.user_login as added_by_username
            FROM {$this->table_name} dt
            LEFT JOIN {$wpdb->prefix}btak_product_types pt ON dt.product_type_id = pt.id
            LEFT JOIN {$wpdb->prefix}btak_packaging p ON dt.packaging_id = p.id
            LEFT JOIN {$wpdb->prefix}btak_manufacture_types mt ON dt.manufacture_type_id = mt.id
            LEFT JOIN {$wpdb->prefix}btak_manufacturers m ON dt.manufacturer_id = m.id
            LEFT JOIN {$wpdb->prefix}btak_drug_groups dg ON dt.drug_group_id = dg.id
            LEFT JOIN {$wpdb->prefix}btak_drug_categories1 dc1 ON dt.drug_category1_id = dc1.id
            LEFT JOIN {$wpdb->prefix}btak_drug_categories2 dc2 ON dt.drug_category2_id = dc2.id
            LEFT JOIN {$wpdb->users} u ON dt.added_by = u.ID
            ORDER BY dt.created_at DESC
        ");
    }

private function ajax_upload_excel() {
    // بررسی وجود فایل
    if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
        wp_send_json_error('خطا در آپلود فایل.');
    }

    // بررسی نوع فایل
    $file_type = wp_check_filetype($_FILES['excel_file']['name']);
    if (!in_array($file_type['ext'], array('xlsx', 'xls'))) {
        wp_send_json_error('فایل باید با فرمت اکسل (xlsx یا xls) باشد.');
    }

    // بررسی حجم فایل (حداکثر 10MB)
    if ($_FILES['excel_file']['size'] > 10 * 1024 * 1024) {
        wp_send_json_error('حجم فایل نباید بیشتر از 10 مگابایت باشد.');
    }

    // مسیر موقت فایل
    $tmp_file = $_FILES['excel_file']['tmp_name'];

    // بررسی وجود کتابخانه SimpleXLSX
    $simplexlsx_path = INSURANCE_COMPLEMENTARY_PLUGIN_PATH . 'includes/Library/SimpleXLSX.php';
    if (!file_exists($simplexlsx_path)) {
        wp_send_json_error('کتابخانه SimpleXLSX یافت نشد.');
    }

    require_once $simplexlsx_path;

    try {
        // خواندن فایل اکسل
        if ($xlsx = SimpleXLSX::parse($tmp_file)) {
            $rows = $xlsx->rows();

            // بررسی اینکه فایل دارای داده است
            if (count($rows) < 2) {
                wp_send_json_error('فایل اکسل باید حداقل دارای یک ردیف داده باشد.');
            }

            $header = array_shift($rows); // حذف سطر عنوان

            $imported = 0;
            $duplicates = 0;
            $errors = 0;
            $duplicate_codes = array();
            $error_messages = array();

            global $wpdb;

            foreach ($rows as $row_index => $row) {
                if (count($row) < 3) {
                    $errors++;
                    $error_messages[] = "ردیف " . ($row_index + 2) . ": تعداد ستون‌ها ناکافی است";
                    continue;
                }

                $product_code = isset($row[0]) ? sanitize_text_field(trim($row[0])) : '';
                $product_name = isset($row[1]) ? sanitize_text_field(trim($row[1])) : '';
                $generic_code = isset($row[2]) ? sanitize_text_field(trim($row[2])) : '';

                // بررسی فیلدهای ضروری
                if (empty($product_code) || empty($product_name) || empty($generic_code)) {
                    $errors++;
                    $error_messages[] = "ردیف " . ($row_index + 2) . ": فیلدهای ضروری خالی هستند (کد کالا، نام کالا، کد ژنریک)";
                    continue;
                }

                // بررسی تکراری نبودن کد کالا
                $existing = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM {$this->table_name} WHERE product_code = %s",
                    $product_code
                ));

                if ($existing > 0) {
                    $duplicates++;
                    $duplicate_codes[] = $product_code;
                    continue;
                }

                // وارد کردن داده
                $data = array(
                    'product_code' => $product_code,
                    'product_name' => $product_name,
                    'generic_code' => $generic_code,
                    'product_type_id' => isset($row[3]) ? intval($row[3]) : 0,
                    'packaging_id' => isset($row[4]) ? intval($row[4]) : 0,
                    'manufacture_type_id' => isset($row[5]) ? intval($row[5]) : 0,
                    'manufacturer_id' => isset($row[6]) ? intval($row[6]) : 0,
                    'drug_group_id' => isset($row[7]) ? intval($row[7]) : 0,
                    'drug_category1_id' => isset($row[8]) ? intval($row[8]) : 0,
                    'drug_category2_id' => isset($row[9]) ? intval($row[9]) : 0,
                    'iranian_equivalent_code' => isset($row[10]) ? sanitize_text_field(trim($row[10])) : '',
                    'commitment_amount' => isset($row[11]) ? intval($row[11]) : 0,
                    'unit_price' => isset($row[12]) ? intval($row[12]) : 0,
                    'age_condition' => isset($row[13]) ? intval($row[13]) : 0,
                    'pharmacopoeia' => isset($row[14]) ? (intval($row[14]) ? 1 : 0) : 1,
                    'added_by' => get_current_user_id(),
                    'prescription_number' => isset($row[15]) ? sanitize_text_field(trim($row[15])) : ''
                );

                $result = $wpdb->insert($this->table_name, $data, $this->get_data_formats());

                if ($result) {
                    $imported++;
                } else {
                    $errors++;
                    $error_messages[] = "ردیف " . ($row_index + 2) . ": " . $wpdb->last_error;
                }
            }

            // پیام نتیجه
            $message = "نتایج آپلود:\n";
            $message .= "✅ تعداد داروهای وارد شده: " . $imported . "\n";
            $message .= "❌ تعداد داروهای تکراری (وارد نشده): " . $duplicates . "\n";
            $message .= "⚠️ تعداد خطاها: " . $errors . "\n";

            if ($duplicates > 0) {
                $message .= "\nکدهای کالای تکراری:\n" . implode(', ', array_slice($duplicate_codes, 0, 10));
                if (count($duplicate_codes) > 10) {
                    $message .= " و " . (count($duplicate_codes) - 10) . " مورد دیگر";
                }
            }

            if ($errors > 0) {
                $message .= "\n\nخطاها:\n" . implode('\n', array_slice($error_messages, 0, 5));
                if (count($error_messages) > 5) {
                    $message .= "\nو " . (count($error_messages) - 5) . " خطای دیگر";
                }
            }

            wp_send_json_success($message);

        } else {
            wp_send_json_error('خطا در خواندن فایل اکسل: ' . SimpleXLSX::parseError());
        }
    } catch (Exception $e) {
        wp_send_json_error('خطا در پردازش فایل: ' . $e->getMessage());
    }
}

    // تابع جدید برای تبدیل نام به ID
    private function get_id_from_name($value, $table_name, $field_name)
    {
        global $wpdb;

        if (empty($value)) return 0;

        // اگر عدد باشد، مستقیماً بازگردان
        if (is_numeric($value)) {
            return intval($value);
        }

        // اگر رشته باشد، نام را جستجو کن
        $table = $wpdb->prefix . $table_name;
        $id = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$table} WHERE {$field_name} = %s",
            sanitize_text_field($value)
        ));

        return $id ? intval($id) : 0;
    }
}

new Insurance_Complementary_Drug_Table();
?>