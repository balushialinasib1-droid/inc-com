<?php
$drug_table_manager = new Insurance_Complementary_Drug_Table();
$drug_data_manager = new Insurance_Complementary_Drug_Data();

$drugs_count = $drug_table_manager->get_drugs_count();
$all_drugs = $drug_table_manager->get_all_drugs();

// دریافت داده‌های مورد نیاز برای dropdownها
$product_types = $drug_data_manager->get_product_types();
$packaging = $drug_data_manager->get_packaging();
$manufacture_types = $drug_data_manager->get_manufacture_types();
$manufacturers = $drug_data_manager->get_manufacturers();
$drug_groups = $drug_data_manager->get_drug_groups();
$drug_categories1 = $drug_data_manager->get_drug_categories1();
$drug_categories2 = $drug_data_manager->get_drug_categories2();
?>

<div class="wrap insurance-complementary-container">
    <h1 class="mb-4">جدول دارویی</h1>

    <!-- آمار و اطلاعات -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">تعداد کل داروها</h5>

                    <h2 class="card-text"><?php echo number_format($drugs_count); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- دکمه‌های action -->
    <div class="row mb-4">
        <div class="col-md-6">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addDrugModal">
                <i class="fas fa-plus"></i> افزودن کالای جدید
            </button>
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#uploadExcelModal">
                <i class="fas fa-file-excel"></i> آپلود فایل اکسل
            </button>
        </div>
        <div class="col-md-6 text-left">
            <div class="form-group">
                <input type="text" class="form-control" id="searchInput" placeholder="جستجو در نام کالا یا کد کالا...">
            </div>
        </div>
    </div>

    <!-- جدول داروها -->
    <div class="container-fluid">
        <div class="card-body">
            <table id="drugsTable" class="table table-striped table-bordered w-100" style="font-size: 12px;">
                <thead class="table-dark">
                <tr>
                    <th>ردیف</th>
                    <th>کد کالا</th>
                    <th>نام کالا</th>
                    <th>کد ژنریک</th>
                    <th>نوع کالا</th>
                    <th>بسته بندی</th>
                    <th>نوع ساخت</th>
                    <th>سازنده</th>
                    <th>گروه</th>
                    <th>دسته بندی 1</th>
                    <th>دسته بندی 2</th>
                    <th>کد معادل ایرانی</th>
                    <th>مبلغ تعهد (ریال)</th>
                    <th>مبلغ واحد (ریال)</th>
                    <th>شرط سن</th>
                    <th>فارماکوپه</th>
                    <th>کاربر</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php $counter = 1; ?>
                <?php foreach ($all_drugs as $drug): ?>
                    <tr>
                        <td class="text-center"><?php echo $counter++; ?></td>
                        <td class="text-center"><?php echo esc_html($drug->product_code); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->product_name); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->generic_code); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->product_type_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->packaging_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->manufacture_type_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->manufacturer_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->drug_group_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->category1_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->category2_name ?: '-'); ?></td>
                        <td class="text-center"><?php echo esc_html($drug->iranian_equivalent_code ?: '-'); ?></td>
                        <td class="text-center"><?php echo number_format($drug->commitment_amount); ?></td>
                        <td class="text-center"><?php echo number_format($drug->unit_price); ?></td>
                        <td class="text-center"><?php echo $drug->age_condition ?: '-'; ?></td>
                        <td class="text-center">
                            <?php if ($drug->pharmacopoeia): ?>
                                <span class="badge bg-success">✓</span>
                            <?php else: ?>
                                <span class="badge bg-danger">✗</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info user-info" data-drug-id="<?php echo $drug->id; ?>"
                                    title="نمایش اطلاعات کاربر">
                                <?php
                                // نمایش نام کاربری یا 'سیستم' اگر کاربر حذف شده
                                if ($drug->added_by_username) {
                                    echo esc_html($drug->added_by_username);
                                } else {
                                    echo 'سیستم';
                                }
                                ?>
                            </button>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning edit-drug" data-id="<?php echo $drug->id; ?>">
                                ویرایش
                            </button>
                            <button class="btn btn-sm btn-danger delete-drug" data-id="<?php echo $drug->id; ?>">
                                حذف
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal افزودن دارو -->
<div class="modal fade" id="addDrugModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">افزودن کالای جدید</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addDrugForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_code" class="form-label">کد کالا *</label>
                                <input type="text" class="form-control" id="product_code" name="product_code" required>

                                <div class="invalid-feedback" id="product_codeError"></div>
                            </div>
                            <div class="mb-3">
                                <label for="product_name" class="form-label">نام کالا *</label>
                                <input type="text" class="form-control" id="product_name" name="product_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="generic_code" class="form-label">کد ژنریک *</label>
                                <input type="text" class="form-control" id="generic_code" name="generic_code" required>
                            </div>
                            <div class="mb-3">
                                <label for="product_type_id" class="form-label">نوع کالا</label>
                                <select class="form-control" id="product_type_id" name="product_type_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($product_types as $type): ?>
                                        <option
                                            value="<?php echo $type->id; ?>"><?php echo esc_html($type->type_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="packaging_id" class="form-label">بسته بندی</label>
                                <select class="form-control" id="packaging_id" name="packaging_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($packaging as $package): ?>
                                        <option
                                            value="<?php echo $package->id; ?>"><?php echo esc_html($package->packaging_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="manufacture_type_id" class="form-label">نوع ساخت</label>
                                <select class="form-control" id="manufacture_type_id" name="manufacture_type_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($manufacture_types as $type): ?>
                                        <option
                                            value="<?php echo $type->id; ?>"><?php echo esc_html($type->manufacture_type_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="manufacturer_id" class="form-label">سازنده</label>
                                <select class="form-control" id="manufacturer_id" name="manufacturer_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($manufacturers as $manufacturer): ?>
                                        <option
                                            value="<?php echo $manufacturer->id; ?>"><?php echo esc_html($manufacturer->manufacturer_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="drug_group_id" class="form-label">گروه دارویی</label>
                                <select class="form-control" id="drug_group_id" name="drug_group_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($drug_groups as $group): ?>
                                        <option
                                            value="<?php echo $group->id; ?>"><?php echo esc_html($group->group_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="drug_category1_id" class="form-label">دسته بندی 1</label>
                                <select class="form-control" id="drug_category1_id" name="drug_category1_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($drug_categories1 as $category): ?>
                                        <option
                                            value="<?php echo $category->id; ?>"><?php echo esc_html($category->category_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="drug_category2_id" class="form-label">دسته بندی 2</label>
                                <select class="form-control" id="drug_category2_id" name="drug_category2_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($drug_categories2 as $category): ?>
                                        <option
                                            value="<?php echo $category->id; ?>"><?php echo esc_html($category->category_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="iranian_equivalent_code" class="form-label">کد معادل ایرانی</label>
                                <input type="text" class="form-control" id="iranian_equivalent_code"
                                       name="iranian_equivalent_code">

                                <div class="invalid-feedback" id="iranian_equivalent_codeError"></div>
                            </div>
                            <div class="mb-3">
                                <label for="commitment_amount" class="form-label">مبلغ تعهد (ریال)</label>
                                <input type="number" class="form-control" id="commitment_amount"
                                       name="commitment_amount" min="0">
                            </div>
                            <div class="mb-3">
                                <label for="unit_price" class="form-label">مبلغ هر کالا (ریال)</label>
                                <input type="number" class="form-control" id="unit_price" name="unit_price" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="age_condition" class="form-label">شرط سن</label>
                                <input type="number" class="form-control" id="age_condition" name="age_condition"
                                       min="0" max="99">
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="pharmacopoeia"
                                           name="pharmacopoeia" checked>
                                    <label class="form-check-label" for="pharmacopoeia">
                                        فارماکوپه
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="prescription_number" class="form-label">شماره نسخه</label>
                                <input type="text" class="form-control" id="prescription_number"
                                       name="prescription_number">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="addDrugBtn">افزودن دارو</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal ویرایش دارو -->
<div class="modal fade" id="editDrugModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش دارو</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDrugForm">
                <input type="hidden" id="edit_drug_id" name="drug_id">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_product_code" class="form-label">کد کالا *</label>
                                <input type="text" class="form-control" id="edit_product_code" name="product_code"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_product_name" class="form-label">نام کالا *</label>
                                <input type="text" class="form-control" id="edit_product_name" name="product_name"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_generic_code" class="form-label">کد ژنریک *</label>
                                <input type="text" class="form-control" id="edit_generic_code" name="generic_code"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_product_type_id" class="form-label">نوع کالا</label>
                                <select class="form-control" id="edit_product_type_id" name="product_type_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($product_types as $type): ?>
                                        <option
                                            value="<?php echo $type->id; ?>"><?php echo esc_html($type->type_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_packaging_id" class="form-label">بسته بندی</label>
                                <select class="form-control" id="edit_packaging_id" name="packaging_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($packaging as $package): ?>
                                        <option
                                            value="<?php echo $package->id; ?>"><?php echo esc_html($package->packaging_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_manufacture_type_id" class="form-label">نوع ساخت</label>
                                <select class="form-control" id="edit_manufacture_type_id" name="manufacture_type_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($manufacture_types as $type): ?>
                                        <option
                                            value="<?php echo $type->id; ?>"><?php echo esc_html($type->manufacture_type_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_manufacturer_id" class="form-label">سازنده</label>
                                <select class="form-control" id="edit_manufacturer_id" name="manufacturer_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($manufacturers as $manufacturer): ?>
                                        <option
                                            value="<?php echo $manufacturer->id; ?>"><?php echo esc_html($manufacturer->manufacturer_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_drug_group_id" class="form-label">گروه دارویی</label>
                                <select class="form-control" id="edit_drug_group_id" name="drug_group_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($drug_groups as $group): ?>
                                        <option
                                            value="<?php echo $group->id; ?>"><?php echo esc_html($group->group_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_drug_category1_id" class="form-label">دسته بندی 1</label>
                                <select class="form-control" id="edit_drug_category1_id" name="drug_category1_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($drug_categories1 as $category): ?>
                                        <option
                                            value="<?php echo $category->id; ?>"><?php echo esc_html($category->category_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_drug_category2_id" class="form-label">دسته بندی 2</label>
                                <select class="form-control" id="edit_drug_category2_id" name="drug_category2_id">
                                    <option value="">-- انتخاب کنید --</option>
                                    <?php foreach ($drug_categories2 as $category): ?>
                                        <option
                                            value="<?php echo $category->id; ?>"><?php echo esc_html($category->category_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_iranian_equivalent_code" class="form-label">کد معادل ایرانی</label>
                                <input type="text" class="form-control" id="edit_iranian_equivalent_code"
                                       name="iranian_equivalent_code">
                            </div>
                            <div class="mb-3">
                                <label for="edit_commitment_amount" class="form-label">مبلغ تعهد (ریال)</label>
                                <input type="number" class="form-control" id="edit_commitment_amount"
                                       name="commitment_amount" min="0">
                            </div>
                            <div class="mb-3">
                                <label for="edit_unit_price" class="form-label">مبلغ هر کالا (ریال)</label>
                                <input type="number" class="form-control" id="edit_unit_price" name="unit_price"
                                       min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_age_condition" class="form-label">شرط سن</label>
                                <input type="number" class="form-control" id="edit_age_condition" name="age_condition"
                                       min="0" max="99">
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="edit_pharmacopoeia"
                                           name="pharmacopoeia">
                                    <label class="form-check-label" for="edit_pharmacopoeia">
                                        فارماکوپه
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="edit_prescription_number" class="form-label">شماره نسخه</label>
                                <input type="text" class="form-control" id="edit_prescription_number"
                                       name="prescription_number">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="editDrugBtn">ویرایش دارو</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal آپلود اکسل -->
<div class="modal fade" id="uploadExcelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">آپلود فایل اکسل</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="uploadExcelForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="excel_file" class="form-label">انتخاب فایل اکسل</label>
                        <input type="file" class="form-control" id="excel_file" name="excel_file" accept=".xlsx,.xls"
                               required>
                    </div>

                    <div class="alert alert-info">
                        <h6>راهنمای فرمت فایل اکسل:</h6>
                        <small>
                            <strong>ستون‌های ضروری:</strong><br>
                            1. کد کالا (ستون A)<br>
                            2. نام کالا (ستون B)<br>
                            3. کد ژنریک (ستون C)<br><br>

                            <strong>ستون‌های اختیاری:</strong><br>
                            4. نوع کالا (ID) - ستون D<br>
                            5. بسته بندی (ID) - ستون E<br>
                            6. نوع ساخت (ID) - ستون F<br>
                            7. سازنده (ID) - ستون G<br>
                            8. گروه دارویی (ID) - ستون H<br>
                            9. دسته بندی 1 (ID) - ستون I<br>
                            10. دسته بندی 2 (ID) - ستون J<br>
                            11. کد معادل ایرانی - ستون K<br>
                            12. مبلغ تعهد - ستون L<br>
                            13. مبلغ واحد - ستون M<br>
                            14. شرط سن - ستون N<br>
                            15. فارماکوپه (1=بله, 0=خیر) - ستون O<br>
                            16. شماره نسخه - ستون P<br>
                        </small>
                    </div>

                    <div class="alert alert-warning">
                        <small>
                            ❗ فایل باید حتماً دارای سطر عنوان (header) باشد<br>
                            ❗ کدهای کالای تکراری وارد نخواهند شد<br>
                            ❗ حداکثر حجم فایل: 10MB
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="uploadExcelBtn">آپلود فایل</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal اطلاعات کاربر -->
<div class="modal fade" id="userInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">اطلاعات کاربر افزودن کننده</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="userInfoContent">
                    <!-- اطلاعات کاربر اینجا نمایش داده می‌شود -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function ($) {
    // Initialize DataTable
    var drugsTable = $('#drugsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fa.json'
        },
        responsive: true,
        columnDefs: [
            {targets: '_all', className: 'text-center'}
        ],
        order: [[0, 'asc']],
        pageLength: 25
    });

    // جستجو - اصلاح شده
    $('#searchInput').on('keyup', function () {
        drugsTable.search(this.value).draw();
    });

    // بررسی کد کالا
    $('#product_code').on('blur', function () {
        var productCode = $(this).val();
        if (productCode) {
            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_table_actions',
                    action_type: 'check_product_code',
                    product_code: productCode,
                    nonce: insurance_ajax.nonce
                },
                success: function (response) {
                    if (response.success && response.data.exists) {
                        $('#product_codeError').text('این کد کالا قبلاً ثبت شده است.').show();
                        $('#product_code').addClass('is-invalid');
                    } else {
                        $('#product_codeError').hide();
                        $('#product_code').removeClass('is-invalid');
                    }
                },
                error: function() {
                    alert('خطا در بررسی کد کالا');
                }
            });
        }
    });

    // بررسی کد معادل ایرانی
    $('#iranian_equivalent_code').on('blur', function () {
        var iranianCode = $(this).val();
        if (iranianCode) {
            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_table_actions',
                    action_type: 'check_iranian_code',
                    iranian_code: iranianCode,
                    nonce: insurance_ajax.nonce
                },
                success: function (response) {
                    if (response.success && !response.data.exists) {
                        $('#iranian_equivalent_codeError').text('کد معادل ایرانی در سیستم وجود ندارد.').show();
                        $('#iranian_equivalent_code').addClass('is-invalid');
                    } else {
                        $('#iranian_equivalent_codeError').hide();
                        $('#iranian_equivalent_code').removeClass('is-invalid');
                    }
                },
                error: function() {
                    alert('خطا در بررسی کد معادل ایرانی');
                }
            });
        }
    });

    // افزودن دارو
    $('#addDrugForm').on('submit', function (e) {
        e.preventDefault();

        var formData = $(this).serialize();
        $('#addDrugBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_drug_table_actions&action_type=add_drug&nonce=' + insurance_ajax.nonce,
            success: function (response) {
                $('#addDrugBtn').prop('disabled', false).text('افزودن دارو');

                if (response.success) {
                    $('#addDrugModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            },
            error: function() {
                $('#addDrugBtn').prop('disabled', false).text('افزودن دارو');
                alert('خطا در ارتباط با سرور');
            }
        });
    });

    // آپلود فایل اکسل
    $('#uploadExcelForm').on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append('action', 'insurance_complementary_drug_table_actions');
        formData.append('action_type', 'upload_excel');
        formData.append('nonce', insurance_ajax.nonce);

        $('#uploadExcelBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال آپلود...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#uploadExcelBtn').prop('disabled', false).text('آپلود فایل');

                if (response.success) {
                    $('#uploadExcelModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                $('#uploadExcelBtn').prop('disabled', false).text('آپلود فایل');
                alert('خطا در آپلود فایل: ' + error);
            }
        });
    });

    // Clear validation on input
    $('.form-control').on('input', function() {
        $(this).removeClass('is-invalid');
        var errorId = this.id + 'Error';
        if ($('#' + errorId).length) {
            $('#' + errorId).hide();
        }
    });

    // ویرایش دارو - اصلاح شده
    $(document).on('click', '.edit-drug', function () {
        var drugId = $(this).data('id');
        console.log('Editing drug ID:', drugId); // برای دیباگ

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_table_actions',
                action_type: 'get_drug',
                drug_id: drugId,
                nonce: insurance_ajax.nonce
            },
            success: function (response) {
                console.log('Response:', response); // برای دیباگ
                if (response.success) {
                    var drug = response.data;

                    // پر کردن فرم ویرایش
                    $('#edit_drug_id').val(drug.id);
                    $('#edit_product_code').val(drug.product_code);
                    $('#edit_product_name').val(drug.product_name);
                    $('#edit_generic_code').val(drug.generic_code);
                    $('#edit_product_type_id').val(drug.product_type_id);
                    $('#edit_packaging_id').val(drug.packaging_id);
                    $('#edit_manufacture_type_id').val(drug.manufacture_type_id);
                    $('#edit_manufacturer_id').val(drug.manufacturer_id);
                    $('#edit_drug_group_id').val(drug.drug_group_id);
                    $('#edit_drug_category1_id').val(drug.drug_category1_id);
                    $('#edit_drug_category2_id').val(drug.drug_category2_id);
                    $('#edit_iranian_equivalent_code').val(drug.iranian_equivalent_code);
                    $('#edit_commitment_amount').val(drug.commitment_amount);
                    $('#edit_unit_price').val(drug.unit_price);
                    $('#edit_age_condition').val(drug.age_condition);
                    $('#edit_pharmacopoeia').prop('checked', drug.pharmacopoeia == 1);
                    $('#edit_prescription_number').val(drug.prescription_number);

                    $('#editDrugModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', error);
                alert('خطا در دریافت اطلاعات دارو');
            }
        });
    });

    // حذف دارو - اصلاح شده
    $(document).on('click', '.delete-drug', function () {
        if (confirm('آیا از حذف این دارو اطمینان دارید؟')) {
            var drugId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_table_actions',
                    action_type: 'delete_drug',
                    drug_id: drugId,
                    nonce: insurance_ajax.nonce
                },
                success: function (response) {
                    if (response.success) {
                        alert(response.data);
                        location.reload();
                    } else {
                        alert('خطا: ' + response.data);
                    }
                },
                error: function() {
                    alert('خطا در حذف دارو');
                }
            });
        }
    });

    // فرم ویرایش دارو - اصلاح شده
    $('#editDrugForm').on('submit', function (e) {
        e.preventDefault();

        var formData = $(this).serialize();
        $('#editDrugBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال ویرایش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_drug_table_actions&action_type=edit_drug&nonce=' + insurance_ajax.nonce,
            success: function (response) {
                $('#editDrugBtn').prop('disabled', false).text('ویرایش دارو');

                if (response.success) {
                    $('#editDrugModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            },
            error: function() {
                $('#editDrugBtn').prop('disabled', false).text('ویرایش دارو');
                alert('خطا در ویرایش دارو');
            }
        });
    });

    // نمایش اطلاعات کاربر - اصلاح شده
    $(document).on('click', '.user-info', function () {
        var drugId = $(this).data('drug-id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_table_actions',
                action_type: 'get_drug',
                drug_id: drugId,
                nonce: insurance_ajax.nonce
            },
            success: function (response) {
                if (response.success) {
                    var drug = response.data;
                    var userInfoHtml = '';

                    if (drug.full_name || drug.username) {
                        userInfoHtml += '<div class="mb-3">';
                        userInfoHtml += '<strong>اطلاعات کاربر:</strong><br>';
                        userInfoHtml += '<span>نام کاربری: ' + (drug.username || 'نامشخص') + '</span><br>';
                        userInfoHtml += '<span>نام کامل: ' + (drug.full_name || 'نامشخص') + '</span><br>';
                        userInfoHtml += '<span>موبایل: ' + (drug.mobile || 'نامشخص') + '</span><br>';
                        userInfoHtml += '<span>داروخانه: ' + (drug.pharmacy_name || 'نامشخص') + '</span>';
                        userInfoHtml += '</div>';
                    } else {
                        userInfoHtml += '<div class="alert alert-warning">اطلاعات کاربر یافت نشد</div>';
                    }

                    // اطلاعات افزودن دارو
                    userInfoHtml += '<div class="mb-3">';
                    userInfoHtml += '<strong>اطلاعات افزودن دارو:</strong><br>';
                    userInfoHtml += '<span>تاریخ افزودن: ' + (drug.created_at ? new Date(drug.created_at).toLocaleString('fa-IR') : 'نامشخص') + '</span><br>';
                    userInfoHtml += '<span>شماره نسخه: ' + (drug.prescription_number || 'ثبت نشده') + '</span>';
                    userInfoHtml += '</div>';

                    $('#userInfoContent').html(userInfoHtml);
                    $('#userInfoModal').modal('show');
                } else {
                    alert('خطا در دریافت اطلاعات: ' + response.data);
                }
            },
            error: function() {
                alert('خطا در دریافت اطلاعات کاربر');
            }
        });
    });
});
</script>