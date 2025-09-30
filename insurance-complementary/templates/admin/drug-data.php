<?php
$drug_data_manager = new Insurance_Complementary_Drug_Data();
$product_types = $drug_data_manager->get_product_types();
$packaging = $drug_data_manager->get_packaging();
$manufacture_types = $drug_data_manager->get_manufacture_types();
$manufacturers = $drug_data_manager->get_manufacturers();
$drug_groups = $drug_data_manager->get_drug_groups();
$drug_categories1 = $drug_data_manager->get_drug_categories1();
$drug_categories2 = $drug_data_manager->get_drug_categories2();
?>

<div class="wrap insurance-complementary-container">
    <h1 class="mb-4">اطلاعات جدول دارویی</h1>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs" id="drugDataTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="product-types-tab" data-bs-toggle="tab" data-bs-target="#product-types" type="button" role="tab">
                نوع کالا
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="packaging-tab" data-bs-toggle="tab" data-bs-target="#packaging" type="button" role="tab">
                بسته بندی
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="manufacture-types-tab" data-bs-toggle="tab" data-bs-target="#manufacture-types" type="button" role="tab">
                نوع ساخت
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="manufacturers-tab" data-bs-toggle="tab" data-bs-target="#manufacturers" type="button" role="tab">
                سازنده
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="drug-groups-tab" data-bs-toggle="tab" data-bs-target="#drug-groups" type="button" role="tab">
                گروه دارویی
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="drug-categories1-tab" data-bs-toggle="tab" data-bs-target="#drug-categories1" type="button" role="tab">
                دسته بندی دارویی 1
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="drug-categories2-tab" data-bs-toggle="tab" data-bs-target="#drug-categories2" type="button" role="tab">
                دسته بندی دارویی 2
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="drugDataTabsContent">

        <!-- Tab 1: Product Types -->
        <div class="tab-pane fade show active" id="product-types" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن نوع کالا</h5>
                        </div>
                        <div class="card-body">
                            <form id="addProductTypeForm">
                                <div class="mb-3">
                                    <label for="product_type_name" class="form-label">نام نوع کالا</label>
                                    <input type="text" class="form-control" id="product_type_name" name="type_name" required>
                                    <div class="invalid-feedback" id="product_type_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addProductTypeBtn">افزودن نوع کالا</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست انواع کالا</h5>
                        </div>
                        <div class="card-body">
                            <table id="productTypesTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام نوع کالا</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($product_types as $type): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($type->type_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($type->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-product-type" data-id="<?php echo $type->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-product-type" data-id="<?php echo $type->id; ?>">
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

        <!-- Tab 2: Packaging -->
        <div class="tab-pane fade" id="packaging" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن بسته بندی</h5>
                        </div>
                        <div class="card-body">
                            <form id="addPackagingForm">
                                <div class="mb-3">
                                    <label for="packaging_name" class="form-label">نام بسته بندی</label>
                                    <input type="text" class="form-control" id="packaging_name" name="packaging_name" required>
                                    <div class="invalid-feedback" id="packaging_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addPackagingBtn">افزودن بسته بندی</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست بسته بندی‌ها</h5>
                        </div>
                        <div class="card-body">
                            <table id="packagingTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام بسته بندی</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($packaging as $package): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($package->packaging_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($package->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-packaging" data-id="<?php echo $package->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-packaging" data-id="<?php echo $package->id; ?>">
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

        <!-- بقیه تب‌ها به همین صورت ادامه دارند -->
        <!-- Tab 3: Manufacture Types -->
        <div class="tab-pane fade" id="manufacture-types" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن نوع ساخت</h5>
                        </div>
                        <div class="card-body">
                            <form id="addManufactureTypeForm">
                                <div class="mb-3">
                                    <label for="manufacture_type_name" class="form-label">نام نوع ساخت</label>
                                    <input type="text" class="form-control" id="manufacture_type_name" name="manufacture_type_name" required>
                                    <div class="invalid-feedback" id="manufacture_type_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addManufactureTypeBtn">افزودن نوع ساخت</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست انواع ساخت</h5>
                        </div>
                        <div class="card-body">
                            <table id="manufactureTypesTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام نوع ساخت</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($manufacture_types as $type): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($type->manufacture_type_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($type->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-manufacture-type" data-id="<?php echo $type->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-manufacture-type" data-id="<?php echo $type->id; ?>">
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

        <!-- Tab 4: Manufacturers -->
        <div class="tab-pane fade" id="manufacturers" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن سازنده</h5>
                        </div>
                        <div class="card-body">
                            <form id="addManufacturerForm">
                                <div class="mb-3">
                                    <label for="manufacturer_name" class="form-label">نام سازنده</label>
                                    <input type="text" class="form-control" id="manufacturer_name" name="manufacturer_name" required>
                                    <div class="invalid-feedback" id="manufacturer_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addManufacturerBtn">افزودن سازنده</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست سازندگان</h5>
                        </div>
                        <div class="card-body">
                            <table id="manufacturersTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام سازنده</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($manufacturers as $manufacturer): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($manufacturer->manufacturer_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($manufacturer->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-manufacturer" data-id="<?php echo $manufacturer->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-manufacturer" data-id="<?php echo $manufacturer->id; ?>">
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

        <!-- Tab 5: Drug Groups -->
        <div class="tab-pane fade" id="drug-groups" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن گروه دارویی</h5>
                        </div>
                        <div class="card-body">
                            <form id="addDrugGroupForm">
                                <div class="mb-3">
                                    <label for="drug_group_name" class="form-label">نام گروه دارویی</label>
                                    <input type="text" class="form-control" id="drug_group_name" name="group_name" required>
                                    <div class="invalid-feedback" id="drug_group_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addDrugGroupBtn">افزودن گروه دارویی</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست گروه‌های دارویی</h5>
                        </div>
                        <div class="card-body">
                            <table id="drugGroupsTable" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام گروه دارویی</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($drug_groups as $group): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($group->group_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($group->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-drug-group" data-id="<?php echo $group->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-drug-group" data-id="<?php echo $group->id; ?>">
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

        <!-- Tab 6: Drug Categories 1 -->
        <div class="tab-pane fade" id="drug-categories1" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن دسته بندی دارویی 1</h5>
                        </div>
                        <div class="card-body">
                            <form id="addDrugCategory1Form">
                                <div class="mb-3">
                                    <label for="drug_category1_name" class="form-label">نام دسته بندی دارویی 1</label>
                                    <input type="text" class="form-control" id="drug_category1_name" name="category_name" required>
                                    <div class="invalid-feedback" id="drug_category1_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addDrugCategory1Btn">افزودن دسته بندی</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست دسته بندی‌های دارویی 1</h5>
                        </div>
                        <div class="card-body">
                            <table id="drugCategories1Table" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام دسته بندی</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($drug_categories1 as $category): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($category->category_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($category->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-drug-category1" data-id="<?php echo $category->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-drug-category1" data-id="<?php echo $category->id; ?>">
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

        <!-- Tab 7: Drug Categories 2 -->
        <div class="tab-pane fade" id="drug-categories2" role="tabpanel">
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">افزودن دسته بندی دارویی 2</h5>
                        </div>
                        <div class="card-body">
                            <form id="addDrugCategory2Form">
                                <div class="mb-3">
                                    <label for="drug_category2_name" class="form-label">نام دسته بندی دارویی 2</label>
                                    <input type="text" class="form-control" id="drug_category2_name" name="category_name" required>
                                    <div class="invalid-feedback" id="drug_category2_nameError"></div>
                                </div>
                                <button type="submit" class="btn btn-primary" id="addDrugCategory2Btn">افزودن دسته بندی</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="container-fluid">
                        <div class="card-header">
                            <h5 class="card-title mb-0">لیست دسته بندی‌های دارویی 2</h5>
                        </div>
                        <div class="card-body">
                            <table id="drugCategories2Table" class="table table-striped table-bordered w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ردیف</th>
                                        <th>نام دسته بندی</th>
                                        <th>تاریخ ایجاد</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $counter = 1; ?>
                                    <?php foreach($drug_categories2 as $category): ?>
                                    <tr>
                                        <td class="text-center"><?php echo $counter++; ?></td>
                                        <td class="text-center"><?php echo esc_html($category->category_name); ?></td>
                                        <td class="text-center"><?php echo jdate('Y/m/d', strtotime($category->created_at)); ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning edit-drug-category2" data-id="<?php echo $category->id; ?>">
                                                ویرایش
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-drug-category2" data-id="<?php echo $category->id; ?>">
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
    </div>
</div>

<!-- Modals برای ویرایش هر بخش -->
<!-- Modal ویرایش نوع کالا -->
<div class="modal fade" id="editProductTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش نوع کالا</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editProductTypeForm">
                <input type="hidden" id="edit_product_type_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_product_type_name" class="form-label">نام نوع کالا</label>
                        <input type="text" class="form-control" id="edit_product_type_name" name="type_name" required>
                        <div class="invalid-feedback" id="edit_product_type_nameError"></div>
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
<!-- Modal ویرایش بسته بندی -->
<div class="modal fade" id="editPackagingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش بسته بندی</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPackagingForm">
                <input type="hidden" id="edit_packaging_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_packaging_name" class="form-label">نام بسته بندی</label>
                        <input type="text" class="form-control" id="edit_packaging_name" name="packaging_name" required>
                        <div class="invalid-feedback" id="edit_packaging_nameError"></div>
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

<!-- Modal ویرایش نوع ساخت -->
<div class="modal fade" id="editManufactureTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش نوع ساخت</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editManufactureTypeForm">
                <input type="hidden" id="edit_manufacture_type_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_manufacture_type_name" class="form-label">نام نوع ساخت</label>
                        <input type="text" class="form-control" id="edit_manufacture_type_name" name="manufacture_type_name" required>
                        <div class="invalid-feedback" id="edit_manufacture_type_nameError"></div>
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

<!-- Modal ویرایش سازنده -->
<div class="modal fade" id="editManufacturerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش سازنده</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editManufacturerForm">
                <input type="hidden" id="edit_manufacturer_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_manufacturer_name" class="form-label">نام سازنده</label>
                        <input type="text" class="form-control" id="edit_manufacturer_name" name="manufacturer_name" required>
                        <div class="invalid-feedback" id="edit_manufacturer_nameError"></div>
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

<!-- Modal ویرایش گروه دارویی -->
<div class="modal fade" id="editDrugGroupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش گروه دارویی</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDrugGroupForm">
                <input type="hidden" id="edit_drug_group_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_drug_group_name" class="form-label">نام گروه دارویی</label>
                        <input type="text" class="form-control" id="edit_drug_group_name" name="group_name" required>
                        <div class="invalid-feedback" id="edit_drug_group_nameError"></div>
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

<!-- Modal ویرایش دسته بندی دارویی 1 -->
<div class="modal fade" id="editDrugCategory1Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش دسته بندی دارویی 1</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDrugCategory1Form">
                <input type="hidden" id="edit_drug_category1_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_drug_category1_name" class="form-label">نام دسته بندی</label>
                        <input type="text" class="form-control" id="edit_drug_category1_name" name="category_name" required>
                        <div class="invalid-feedback" id="edit_drug_category1_nameError"></div>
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

<!-- Modal ویرایش دسته بندی دارویی 2 -->
<div class="modal fade" id="editDrugCategory2Modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش دسته بندی دارویی 2</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDrugCategory2Form">
                <input type="hidden" id="edit_drug_category2_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_drug_category2_name" class="form-label">نام دسته بندی</label>
                        <input type="text" class="form-control" id="edit_drug_category2_name" name="category_name" required>
                        <div class="invalid-feedback" id="edit_drug_category2_nameError"></div>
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
<!-- Modal‌های دیگر به همین صورت -->

<script>
jQuery(document).ready(function($) {
    // Initialize DataTables for all tables
    if ($.fn.DataTable) {
        $('table').DataTable({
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

    // Save active tab
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        localStorage.setItem('activeDrugDataTab', e.target.getAttribute('data-bs-target'));
    });

    // Retrieve active tab
    var activeTab = localStorage.getItem('activeDrugDataTab');
    if (activeTab) {
        var tabTrigger = document.querySelector(`[data-bs-target="${activeTab}"]`);
        if (tabTrigger) {
            new bootstrap.Tab(tabTrigger).show();
        }
    }

    // Generic function for handling add forms
    function setupFormHandlers(formId, submitBtnId, actionType, tabName) {
        $('#' + formId).on('submit', function(e) {
            e.preventDefault();

            var formData = $(this).serialize();
            var originalText = $('#' + submitBtnId).text();
            $('#' + submitBtnId).prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=insurance_complementary_drug_data_actions&action_type=' + actionType + '&tab=' + tabName + '&nonce=' + insurance_ajax.nonce,
                success: function(response) {
                    $('#' + submitBtnId).prop('disabled', false).text(originalText);

                    if (response.success) {
                        alert(response.data);
                        $('#' + formId)[0].reset();
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        if (typeof response.data === 'object') {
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
                    $('#' + submitBtnId).prop('disabled', false).text(originalText);
                    alert('خطا در ارتباط با سرور: ' + error);
                }
            });
        });
    }

    // Setup all add forms
    setupFormHandlers('addProductTypeForm', 'addProductTypeBtn', 'add_item', 'product_types');
    setupFormHandlers('addPackagingForm', 'addPackagingBtn', 'add_item', 'packaging');
    setupFormHandlers('addManufactureTypeForm', 'addManufactureTypeBtn', 'add_item', 'manufacture_types');
    setupFormHandlers('addManufacturerForm', 'addManufacturerBtn', 'add_item', 'manufacturers');
    setupFormHandlers('addDrugGroupForm', 'addDrugGroupBtn', 'add_item', 'drug_groups');
    setupFormHandlers('addDrugCategory1Form', 'addDrugCategory1Btn', 'add_item', 'drug_categories1');
    setupFormHandlers('addDrugCategory2Form', 'addDrugCategory2Btn', 'add_item', 'drug_categories2');

    // === ویرایش و حذف برای نوع کالا ===
    $(document).on('click', '.edit-product-type', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'product_types',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_product_type_id').val(response.data.id);
                    $('#edit_product_type_name').val(response.data.type_name);
                    $('#editProductTypeModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $('#editProductTypeForm').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var submitBtn = $(this).find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> در حال پردازش...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_drug_data_actions&action_type=edit_item&tab=product_types&nonce=' + insurance_ajax.nonce,
            success: function(response) {
                submitBtn.prop('disabled', false).text('ویرایش');

                if (response.success) {
                    $('#editProductTypeModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-product-type', function() {
        if (confirm('آیا از حذف این نوع کالا اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'product_types',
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

    // === ویرایش و حذف برای بسته بندی ===
    $(document).on('click', '.edit-packaging', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'packaging',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_packaging_id').val(response.data.id);
                    $('#edit_packaging_name').val(response.data.packaging_name);
                    $('#editPackagingModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-packaging', function() {
        if (confirm('آیا از حذف این بسته بندی اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'packaging',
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

    // === ویرایش و حذف برای نوع ساخت ===
    $(document).on('click', '.edit-manufacture-type', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'manufacture_types',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_manufacture_type_id').val(response.data.id);
                    $('#edit_manufacture_type_name').val(response.data.manufacture_type_name);
                    $('#editManufactureTypeModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-manufacture-type', function() {
        if (confirm('آیا از حذف این نوع ساخت اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'manufacture_types',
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

    // === ویرایش و حذف برای سازنده ===
    $(document).on('click', '.edit-manufacturer', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'manufacturers',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_manufacturer_id').val(response.data.id);
                    $('#edit_manufacturer_name').val(response.data.manufacturer_name);
                    $('#editManufacturerModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-manufacturer', function() {
        if (confirm('آیا از حذف این سازنده اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'manufacturers',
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

    // === ویرایش و حذف برای گروه دارویی ===
    $(document).on('click', '.edit-drug-group', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'drug_groups',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_drug_group_id').val(response.data.id);
                    $('#edit_drug_group_name').val(response.data.group_name);
                    $('#editDrugGroupModal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-drug-group', function() {
        if (confirm('آیا از حذف این گروه دارویی اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'drug_groups',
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

    // === ویرایش و حذف برای دسته بندی دارویی 1 ===
    $(document).on('click', '.edit-drug-category1', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'drug_categories1',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_drug_category1_id').val(response.data.id);
                    $('#edit_drug_category1_name').val(response.data.category_name);
                    $('#editDrugCategory1Modal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-drug-category1', function() {
        if (confirm('آیا از حذف این دسته بندی اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'drug_categories1',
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

    // === ویرایش و حذف برای دسته بندی دارویی 2 ===
    $(document).on('click', '.edit-drug-category2', function() {
        var itemId = $(this).data('id');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'insurance_complementary_drug_data_actions',
                action_type: 'get_item',
                id: itemId,
                tab: 'drug_categories2',
                nonce: insurance_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('#edit_drug_category2_id').val(response.data.id);
                    $('#edit_drug_category2_name').val(response.data.category_name);
                    $('#editDrugCategory2Modal').modal('show');
                } else {
                    alert('خطا: ' + response.data);
                }
            }
        });
    });

    $(document).on('click', '.delete-drug-category2', function() {
        if (confirm('آیا از حذف این دسته بندی اطمینان دارید؟')) {
            var itemId = $(this).data('id');

            $.ajax({
                url: insurance_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'insurance_complementary_drug_data_actions',
                    action_type: 'delete_item',
                    id: itemId,
                    tab: 'drug_categories2',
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