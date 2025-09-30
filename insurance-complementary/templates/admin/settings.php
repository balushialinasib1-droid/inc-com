<?php
$settings_manager = new Insurance_Complementary_Settings();
$technical_fee = $settings_manager->get_technical_fee();
$specialties = $settings_manager->get_specialties();
$insurances = $settings_manager->get_insurances();
$organizations = $settings_manager->get_organizations();
?>

<div class="wrap insurance-complementary-container">
    <h1 class="mb-4">تنظیمات بیمه تکمیلی</h1>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">
                تنظیمات پایه
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="insurances-tab" data-bs-toggle="tab" data-bs-target="#insurances" type="button" role="tab">
                نام بیمه تکمیلی
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="organizations-tab" data-bs-toggle="tab" data-bs-target="#organizations" type="button" role="tab">
                سازمان قرارداد با بیمه تکمیلی
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contracts-tab" data-bs-toggle="tab" data-bs-target="#contracts" type="button" role="tab">
                قراردادهای سازمان با بیمه تکمیلی
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="settingsTabsContent">

        <!-- Tab 1: Basic Settings -->
        <div class="tab-pane fade show active" id="basic" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">حق فنی نسخه</h5>
                        </div>
                        <div class="card-body">
                            <form id="technicalFeeForm">
                                <div class="mb-3">
                                    <label for="fee_amount" class="form-label">مبلغ حق فنی (ریال)</label>
                                    <input type="number" class="form-control" id="fee_amount" name="fee_amount"
                                           value="<?php echo esc_attr($technical_fee); ?>" min="0" required>
                                </div>
                                <button type="submit" class="btn btn-primary" id="saveFeeBtn">ذخیره حق فنی</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">تخصص‌های پزشکی</h5>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addSpecialtyModal">
                                افزودن تخصص
                            </button>
                        </div>
                        <div class="card-body">
                            <table id="specialtiesTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام تخصص</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($specialties as $specialty): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($specialty->specialty_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($specialty->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-specialty" data-id="<?php echo $specialty->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-specialty" data-id="<?php echo $specialty->id; ?>">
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
            </div>
        </div>

        <!-- Tab 2: Insurances -->
        <div class="tab-pane fade" id="insurances" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن بیمه تکمیلی</h5>
                        </div>
                        <div class="card-body">
                            <form id="addInsuranceForm">
                                <div class="mb-3">
                                    <label for="insurance_name" class="form-label">نام بیمه تکمیلی</label>
                                    <input type="text" class="form-control" id="insurance_name" name="insurance_name" required>
                                    <div class="invalid-feedback" id="insurance_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addInsuranceBtn">افزودن بیمه</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست بیمه‌های تکمیلی</h5>
                        </div>
                        <div class="card-body">
                            <table id="insurancesTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام بیمه</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($insurances as $insurance): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($insurance->insurance_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($insurance->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-insurance" data-id="<?php echo $insurance->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-insurance" data-id="<?php echo $insurance->id; ?>">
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
            </div>
        </div>

        <!-- Tab 3: Organizations -->
        <div class="tab-pane fade" id="organizations" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن سازمان</h5>
                        </div>
                        <div class="card-body">
                            <form id="addOrganizationForm">
                                <div class="mb-3">
                                    <label for="organization_name" class="form-label">نام سازمان</label>
                                    <input type="text" class="form-control" id="organization_name" name="organization_name" required>
                                    <div class="invalid-feedback" id="organization_nameError"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="insurance_id" class="form-label">بیمه تکمیلی مرتبط</label>
                                    <select class="form-control" id="insurance_id" name="insurance_id" required>
                                        <option value="">-- انتخاب بیمه --</option>
                                        <?php foreach($insurances as $insurance): ?>
                                        <option value="<?php echo $insurance->id; ?>"><?php echo esc_html($insurance->insurance_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback" id="insurance_idError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addOrganizationBtn">افزودن سازمان</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست سازمان‌ها</h5>
                        </div>
                        <div class="card-body">
                            <table id="organizationsTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام سازمان</th>
                                        <th>بیمه مرتبط</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($organizations as $organization): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($organization->organization_name); ?></td>
                                        <td class="text-center"><?php echo esc_html($organization->insurance_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($organization->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-organization" data-id="<?php echo $organization->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-organization" data-id="<?php echo $organization->id; ?>">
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
            </div>
        </div>

        <!-- Tab 4: Contracts -->
        <div class="tab-pane fade" id="contracts" role="tabpanel">
            <div class="row mt-4">
                <div class="col-12">
                    <div class="container-fluid">
                        <div class="card-body text-center">
                            <h5>این بخش به زودی فعال خواهد شد</h5>
                            <p class="text-muted">قراردادهای سازمان با بیمه تکمیلی</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals for Specialty -->
<div class="modal fade" id="addSpecialtyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">افزودن تخصص پزشکی</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addSpecialtyForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="specialty_name" class="form-label">نام تخصص</label>
                        <input type="text" class="form-control" id="specialty_name" name="specialty_name" required>
                        <div class="invalid-feedback" id="specialty_nameError"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary">ذخیره</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editSpecialtyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش تخصص پزشکی</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSpecialtyForm">
                <input type="hidden" id="edit_specialty_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_specialty_name" class="form-label">نام تخصص</label>
                        <input type="text" class="form-control" id="edit_specialty_name" name="specialty_name" required>
                        <div class="invalid-feedback" id="edit_specialty_nameError"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary">ویرایش</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals for Insurance -->
<div class="modal fade" id="editInsuranceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش بیمه تکمیلی</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editInsuranceForm">
                <input type="hidden" id="edit_insurance_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_insurance_name" class="form-label">نام بیمه</label>
                        <input type="text" class="form-control" id="edit_insurance_name" name="insurance_name" required>
                        <div class="invalid-feedback" id="edit_insurance_nameError"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary">ویرایش</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals for Organization -->
<div class="modal fade" id="editOrganizationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش سازمان</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editOrganizationForm">
                <input type="hidden" id="edit_organization_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_organization_name" class="form-label">نام سازمان</label>
                        <input type="text" class="form-control" id="edit_organization_name" name="organization_name" required>
                        <div class="invalid-feedback" id="edit_organization_nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_organization_insurance_id" class="form-label">بیمه تکمیلی مرتبط</label>
                        <select class="form-control" id="edit_organization_insurance_id" name="insurance_id" required>
                            <option value="">-- انتخاب بیمه --</option>
                            <?php foreach($insurances as $insurance): ?>
                            <option value="<?php echo $insurance->id; ?>"><?php echo esc_html($insurance->insurance_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback" id="edit_insurance_idError"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary">ویرایش</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Initialize DataTables
    if ($.fn.DataTable) {
        $('#specialtiesTable, #insurancesTable, #organizationsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fa.json'
            },
            responsive: true,
            columnDefs: [
                { targets: '_all', className: 'text-center' }
            ],
            order: [[0, 'asc']]
        });
    }

    // Save active tab in session storage
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        localStorage.setItem('activeSettingsTab', e.target.getAttribute('data-bs-target'));
    });

    // Retrieve active tab from session storage
    var activeTab = localStorage.getItem('activeSettingsTab');
    if (activeTab) {
        var tabTrigger = document.querySelector(`[data-bs-target="${activeTab}"]`);
        if (tabTrigger) {
            new bootstrap.Tab(tabTrigger).show();
        }
    }

    // Technical Fee Form
    $('#technicalFeeForm').on('submit', function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        $('#saveFeeBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال ذخیره...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_settings_actions&action_type=save_technical_fee&tab=basic&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                $('#saveFeeBtn').prop('disabled', false).text('ذخیره حق فنی');

                if (response.success) {
                    alert(response.data);
                } else {
                    alert('خطا: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                $('#saveFeeBtn').prop('disabled', false).text('ذخیره حق فنی');
                alert('خطا در ارتباط با سرور: ' + error);
            }
        });
    });

    // Specialty Functions
    $('#addSpecialtyForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var submitBtn = $(this).find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_settings_actions&action_type=add_specialty&tab=basic&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                submitBtn.prop('disabled', false).text('ذخیره');

                if (response.success) {
                    $('#addSpecialtyModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $('.edit-specialty').on('click', function() {
        var specialtyId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_settings_actions',
                action_type: 'get_specialty',
                id: specialtyId,
                tab: 'basic',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_specialty_id').val(response.data.id);
                    $('#edit_specialty_name').val(response.data.specialty_name);
                    $('#editSpecialtyModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $('#editSpecialtyForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var submitBtn = $(this).find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_settings_actions&action_type=edit_specialty&tab=basic&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                submitBtn.prop('disabled', false).text('ویرایش');

                if (response.success) {
                    $('#editSpecialtyModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $('.delete-specialty').on('click', function() {
        if (confirm('آیا از حذف این تخصص اطمینان دارید؟')) {
            var specialtyId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_settings_actions',
                    action_type: 'delete_specialty',
                    id: specialtyId,
                    tab: 'basic',
                    nonce: insurance_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.data);
                        location.reload();
                    } else {
                        alert('خطا: ' + response.data);
                    }
                }
            });
        }
    });

    // Insurance Functions (similar pattern for other tabs)
    $('#addInsuranceForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $('#addInsuranceBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_settings_actions&action_type=add_insurance&tab=insurances&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                $('#addInsuranceBtn').prop('disabled', false).text('افزودن بیمه');

                if (response.success) {
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $('#addOrganizationForm').on('submit', function(e) {
        e.preventDefault(); // این خط مهم است که مانع submit معمولی شود

        var formData = $(this).serialize();
        $('#addOrganizationBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_settings_actions&action_type=add_organization&tab=organizations&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                $('#addOrganizationBtn').prop('disabled', false).text('افزودن سازمان');

                if (response.success) {
                    alert(response.data);
                    // ریست فرم
                    $('#addOrganizationForm')[0].reset();
                    // ریلود صفحه برای نمایش داده جدید
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    if (typeof response.data === 'object') {
                        // نمایش خطاهای validation
                        $('.invalid-feedback').hide();
                        $('.form-control').removeClass('is-invalid');

                        $.each(response.data, function(field, message) {
                            $('#' + field + 'Error').text(message).show();
                            $('#' + field).addClass('is-invalid');
                        });
                    } else {
                        alert('خطا: ' + response.data);
                    }
                }
            },
            error: function(xhr, status, error) {
                $('#addOrganizationBtn').prop('disabled', false).text('افزودن سازمان');
                alert('خطا در ارتباط با سرور: ' + error);
            }
        });
    });

    // Edit Organization
    $(document).on('click', '.edit-organization', function() {
        var organizationId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_settings_actions',
                action_type: 'get_organization',
                id: organizationId,
                tab: 'organizations',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_organization_id').val(response.data.id);
                    $('#edit_organization_name').val(response.data.organization_name);
                    $('#edit_organization_insurance_id').val(response.data.insurance_id);
                    $('#editOrganizationModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    // Edit Organization Form Submit
    $('#editOrganizationForm').on('submit', function(e) {
        e.preventDefault(); // جلوگیری از submit معمولی

        var formData = $(this).serialize();
        var submitBtn = $(this).find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_settings_actions&action_type=edit_organization&tab=organizations&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                submitBtn.prop('disabled', false).text('ویرایش');

                if (response.success) {
                    $('#editOrganizationModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    if (typeof response.data === 'object') {
                        $('.invalid-feedback').hide();
                        $('.form-control').removeClass('is-invalid');

                        $.each(response.data, function(field, message) {
                            $('#edit_' + field + 'Error').text(message).show();
                            $('#edit_' + field).addClass('is-invalid');
                        });
                    } else {
                        alert('خطا: ' + response.data);
                    }
                }
            },
            error: function(xhr, status, error) {
                submitBtn.prop('disabled', false).text('ویرایش');
                alert('خطا در ارتباط با سرور: ' + error);
            }
        });
    });

    // Delete Organization
    $(document).on('click', '.delete-organization', function() {
        if (confirm('آیا از حذف این سازمان اطمینان دارید؟')) {
            var organizationId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_settings_actions',
                    action_type: 'delete_organization',
                    id: organizationId,
                    tab: 'organizations',
                    nonce: insurance_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.data);
                        location.reload();
                    } else {
                        alert('خطا: ' + response.data);
                    }
                },
                error: function(xhr, status, error) {
                    alert('خطا در ارتباط با سرور: ' + error);
                }
            });
        }
    });

    // Similar functions for insurance and organization edit/delete
    // ... (کدهای مشابه برای بیمه و سازمان)

    // Clear validation on input
    $('.form-control').on('input', function() {
        $(this).removeClass('is-invalid');
        var errorId = this.id + 'Error';
        if ($('#' + errorId).length) {
            $('#' + errorId).hide();
        }
    });
});
</script>