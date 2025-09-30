<?php
$user_manager = new Insurance_Complementary_User_Management();
$users_count = $user_manager->get_users_count();
$all_users = $user_manager->get_all_users();
?>

<div class="wrap insurance-complementary-container">
    <h1 class="mb-4">تعریف کاربر</h1>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">کاربران فعال</h5>
                    <h2 class="card-text"><?php echo $users_count['active']; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">کاربران منقضی شده</h5>
                    <h2 class="card-text"><?php echo $users_count['expired']; ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add User Button -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            افزودن کاربر جدید
        </button>
    </div>
    
    <!-- Users Table -->
    <div class="container-fluid">
        <div class="card-body">
            <table id="usersTable" class="table table-striped table-bordered w-100">
                <thead class="table-dark">
                    <tr>
                        <th>ردیف</th>
                        <th>نام کاربری</th>
                        <th>نام و نام خانوادگی</th>
                        <th>شماره موبایل</th>
                        <th>نام داروخانه</th>
                        <th>تاریخ انقضا</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; ?>
                    <?php foreach($all_users as $user): ?>
                    <tr class="<?php echo (strtotime($user->expiry_date) < time() || $user->status == 0) ? 'table-danger' : ''; ?>">
                        <td class="text-center"><?php echo $counter++; ?></td>
                        <td class="text-center"><?php echo esc_html($user->username); ?></td>
                        <td class="text-center"><?php echo esc_html($user->full_name); ?></td>
                        <td class="text-center"><?php echo esc_html($user->mobile); ?></td>
                        <td class="text-center"><?php echo esc_html($user->pharmacy_name); ?></td>
                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($user->expiry_date)); ?></td>
                        <td class="text-center">
                            <?php if (strtotime($user->expiry_date) < time() || $user->status == 0): ?>
                                <span class="badge bg-danger">منقضی شده</span>
                            <?php else: ?>
                                <span class="badge bg-success">فعال</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning edit-user" data-id="<?php echo $user->id; ?>" data-bs-toggle="modal" data-bs-target="#editUserModal">
                                ویرایش
                            </button>
                            <button class="btn btn-sm btn-danger delete-user" data-id="<?php echo $user->id; ?>">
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

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">افزودن کاربر جدید</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addUserForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_username" class="form-label">نام کاربری</label>
                        <input type="text" class="form-control" id="add_username" name="username" required>
                        <div class="invalid-feedback" id="add_usernameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="add_password" class="form-label">رمز عبور</label>
                        <input type="password" class="form-control" id="add_password" name="password" required>
                        <div class="invalid-feedback" id="add_passwordError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="add_full_name" class="form-label">نام و نام خانوادگی</label>
                        <input type="text" class="form-control" id="add_full_name" name="full_name" required>
                        <div class="invalid-feedback" id="add_full_nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="add_mobile" class="form-label">شماره موبایل</label>
                        <input type="text" class="form-control" id="add_mobile" name="mobile" required>
                        <div class="invalid-feedback" id="add_mobileError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="add_pharmacy_name" class="form-label">نام داروخانه</label>
                        <input type="text" class="form-control" id="add_pharmacy_name" name="pharmacy_name" required>
                        <div class="invalid-feedback" id="add_pharmacy_nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="add_expiry_date" class="form-label">تاریخ انقضا</label>
                        <input type="date" class="form-control" id="add_expiry_date" name="expiry_date" required>
                        <div class="invalid-feedback" id="add_expiry_dateError"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="addSubmitBtn">ذخیره</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش کاربر</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUserForm">
                <div class="modal-body">
                    <input type="hidden" id="edit_user_id" name="user_id" value="">
                    <div class="mb-3">
                        <label for="edit_username" class="form-label">نام کاربری</label>
                        <input type="text" class="form-control" id="edit_username" name="username" readonly>
                        <small class="text-muted">نام کاربری قابل تغییر نیست</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">رمز عبور جدید (اختیاری)</label>
                        <input type="password" class="form-control" id="edit_password" name="password" placeholder="در صورت عدم تغییر خالی بگذارید">
                        <div class="invalid-feedback" id="edit_passwordError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_full_name" class="form-label">نام و نام خانوادگی</label>
                        <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                        <div class="invalid-feedback" id="edit_full_nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_mobile" class="form-label">شماره موبایل</label>
                        <input type="text" class="form-control" id="edit_mobile" name="mobile" required>
                        <div class="invalid-feedback" id="edit_mobileError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_pharmacy_name" class="form-label">نام داروخانه</label>
                        <input type="text" class="form-control" id="edit_pharmacy_name" name="pharmacy_name" required>
                        <div class="invalid-feedback" id="edit_pharmacy_nameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_expiry_date" class="form-label">تاریخ انقضا</label>
                        <input type="date" class="form-control" id="edit_expiry_date" name="expiry_date" required>
                        <div class="invalid-feedback" id="edit_expiry_dateError"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">وضعیت حساب</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="status_active" value="1" checked>
                                <label class="form-check-label" for="status_active">فعال</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0">
                                <label class="form-check-label" for="status_inactive">غیرفعال</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="editSubmitBtn">ویرایش</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Initialize DataTable
    if ($.fn.DataTable) {
        $('#usersTable').DataTable({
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
    
    // Add User Modal Events
    $('#addUserModal').on('show.bs.modal', function() {
        $('#addUserForm')[0].reset();
        $('.invalid-feedback').hide();
        $('.form-control').removeClass('is-invalid');
    });
    
    // Edit User Modal Events
    $('#editUserModal').on('show.bs.modal', function() {
        $('#editUserForm')[0].reset();
        $('.invalid-feedback').hide();
        $('.form-control').removeClass('is-invalid');
    });
    
    // Edit User Button Click
    $(document).on('click', '.edit-user', function() {
        var userId = $(this).data('id');
        
        // نمایش loading
        $('#editSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status"></span> در حال بارگذاری...');
        
        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_user_actions',
                action_type: 'get_user',
                user_id: userId,
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                $('#editSubmitBtn').prop('disabled', false).text('ویرایش');
                
                if (response.success) {
                    var user = response.data;
                    
                    // پر کردن فرم ویرایش
                    $('#edit_user_id').val(user.id);
                    $('#edit_username').val(user.username);
                    $('#edit_full_name').val(user.full_name);
                    $('#edit_mobile').val(user.mobile);
                    $('#edit_pharmacy_name').val(user.pharmacy_name);
                    $('#edit_expiry_date').val(user.expiry_date);
                    
                    // تنظیم وضعیت
                    if (user.status == 1) {
                        $('#status_active').prop('checked', true);
                    } else {
                        $('#status_inactive').prop('checked', true);
                    }
                    
                    // نمایش مودال ویرایش
                    $('#editUserModal').modal('show');
                    
                } else {
                    alert('خطا در دریافت اطلاعات کاربر: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                $('#editSubmitBtn').prop('disabled', false).text('ویرایش');
                alert('خطا در ارتباط با سرور: ' + error);
            }
        });
    });
    
    // Delete User
    $(document).on('click', '.delete-user', function() {
        if (confirm('آیا از حذف این کاربر اطمینان دارید؟')) {
            var userId = $(this).data('id');
            var row = $(this).closest('tr');
            
            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_user_actions',
                    action_type: 'delete_user',
                    user_id: userId,
                    nonce: insurance_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        row.fadeOut(300, function() {
                            $(this).remove();
                            location.reload();
                        });
                    } else {
                        alert('خطا در حذف کاربر: ' + response.data);
                    }
                },
                error: function(xhr, status, error) {
                    alert('خطا در ارتباط با سرور: ' + error);
                }
            });
        }
    });
    
    // Add User Form Submit
    $('#addUserForm').on('submit', function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        
        // نمایش loading
        $('#addSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status"></span> در حال پردازش...');
        
        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_user_actions&action_type=add_user&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                $('#addSubmitBtn').prop('disabled', false).text('ذخیره');
                
                if (response.success) {
                    $('#addUserModal').modal('hide');
                    alert(response.data);
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    if (typeof response.data === 'object') {
                        $('.invalid-feedback').hide();
                        $('.form-control').removeClass('is-invalid');
                        
                        $.each(response.data, function(field, message) {
                            $('#add_' + field + 'Error').text(message).show();
                            $('#add_' + field).addClass('is-invalid');
                        });
                    } else {
                        alert('خطا: ' + response.data);
                    }
                }
            },
            error: function(xhr, status, error) {
                $('#addSubmitBtn').prop('disabled', false).text('ذخیره');
                alert('خطا در ارتباط با سرور: ' + error);
            }
        });
    });
    
    // Edit User Form Submit
    $('#editUserForm').on('submit', function(e) {
        e.preventDefault();
        
        var formData = $(this).serialize();
        
        // نمایش loading
        $('#editSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status"></span> در حال پردازش...');
        
        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_user_actions&action_type=edit_user&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                $('#editSubmitBtn').prop('disabled', false).text('ویرایش');
                
                if (response.success) {
                    $('#editUserModal').modal('hide');
                    alert(response.data);
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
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
                $('#editSubmitBtn').prop('disabled', false).text('ویرایش');
                alert('خطا در ارتباط با سرور: ' + error);
            }
        });
    });
    
    // Clear validation on input
    $('.form-control').on('input', function() {
        $(this).removeClass('is-invalid');
        var fieldId = this.id.replace('add_', '').replace('edit_', '');
        $('#' + fieldId + 'Error').hide();
    });
    
    // Validate mobile number format
    $('#add_mobile, #edit_mobile').on('blur', function() {
        var mobile = $(this).val();
        if (mobile && !/^09[0-9]{9}$/.test(mobile)) {
            var prefix = this.id.startsWith('add_') ? 'add_' : 'edit_';
            $('#' + prefix + 'mobileError').text('شماره موبایل باید 11 رقمی و با 09 شروع شود').show();
            $(this).addClass('is-invalid');
        }
    });
});
</script>