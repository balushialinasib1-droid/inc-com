jQuery(document).ready(function ($) {
    // Initialize DataTable
    console.log('Initializing DataTable...');

    var drugsTable = $('#drugsTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fa.json'
        },
        responsive: true,
        columnDefs: [
            { targets: '_all', className: 'text-center' }
        ],
        order: [[0, 'asc']],
        pageLength: 25,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
    });

    console.log('DataTable initialized:', drugsTable);

    // Ã” ÃÊ
    $('#searchInput').on('keyup', function () {
        drugsTable.search(this.value).draw();
    });

    // »——”Ì òœ ò«·«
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
                        $('#product_codeError').text('«Ì‰ òœ ò«·« ﬁ»·« À»  ‘œÂ «” .').show();
                        $('#product_code').addClass('is-invalid');
                    } else {
                        $('#product_codeError').hide();
                        $('#product_code').removeClass('is-invalid');
                    }
                },
                error: function() {
                    console.error('Error checking product code');
                }
            });
        }
    });

    // »——”Ì òœ „⁄«œ· «Ì—«‰Ì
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
                        $('#iranian_equivalent_codeError').text('òœ „⁄«œ· «Ì—«‰Ì œ— ”Ì” „ ÊÃÊœ ‰œ«—œ.').show();
                        $('#iranian_equivalent_code').addClass('is-invalid');
                    } else {
                        $('#iranian_equivalent_codeError').hide();
                        $('#iranian_equivalent_code').removeClass('is-invalid');
                    }
                },
                error: function() {
                    console.error('Error checking iranian code');
                }
            });
        }
    });

    // «›“Êœ‰ œ«—Ê
    $('#addDrugForm').on('submit', function (e) {
        e.preventDefault();
        console.log('Adding drug...');

        var formData = $(this).serialize();
        $('#addDrugBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> œ— Õ«· Å—œ«“‘...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_drug_table_actions&action_type=add_drug&nonce=' + insurance_ajax.nonce,
            success: function (response) {
                $('#addDrugBtn').prop('disabled', false).text('«›“Êœ‰ œ«—Ê');

                if (response.success) {
                    $('#addDrugModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('Œÿ«: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                $('#addDrugBtn').prop('disabled', false).text('«›“Êœ‰ œ«—Ê');
                alert('Œÿ« œ— «— »«ÿ »« ”—Ê—: ' + error);
                console.error('Add drug error:', error);
            }
        });
    });

    // ¬Å·Êœ ›«Ì· «ò”·
    $('#uploadExcelForm').on('submit', function(e) {
        e.preventDefault();
        console.log('Uploading Excel...');

        var formData = new FormData(this);
        formData.append('action', 'insurance_complementary_drug_table_actions');
        formData.append('action_type', 'upload_excel');
        formData.append('nonce', insurance_ajax.nonce);

        $('#uploadExcelBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> œ— Õ«· ¬Å·Êœ...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#uploadExcelBtn').prop('disabled', false).text('¬Å·Êœ ›«Ì·');

                if (response.success) {
                    $('#uploadExcelModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('Œÿ«: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                $('#uploadExcelBtn').prop('disabled', false).text('¬Å·Êœ ›«Ì·');
                alert('Œÿ« œ— ¬Å·Êœ ›«Ì·: ' + error);
                console.error('Upload error:', error);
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

    // ÊÌ—«Ì‘ œ«—Ê
    $(document).on('click', '.edit-drug', function () {
        var drugId = $(this).data('id');
        console.log('Editing drug ID:', drugId);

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
                console.log('Edit response:', response);
                if (response.success) {
                    var drug = response.data;

                    // Å— ò—œ‰ ›—„ ÊÌ—«Ì‘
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
                    alert('Œÿ«: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('Get drug error:', error);
                alert('Œÿ« œ— œ—Ì«›  «ÿ·«⁄«  œ«—Ê');
            }
        });
    });

    // Õ–› œ«—Ê
    $(document).on('click', '.delete-drug', function () {
        var drugId = $(this).data('id');
        console.log('Deleting drug ID:', drugId);

        if (confirm('¬Ì« «“ Õ–› «Ì‰ œ«—Ê «ÿ„Ì‰«‰ œ«—Ìœø')) {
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
                        alert('Œÿ«: ' + response.data);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Delete drug error:', error);
                    alert('Œÿ« œ— Õ–› œ«—Ê');
                }
            });
        }
    });

    // ›—„ ÊÌ—«Ì‘ œ«—Ê
    $('#editDrugForm').on('submit', function (e) {
        e.preventDefault();
        console.log('Updating drug...');

        var formData = $(this).serialize();
        $('#editDrugBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> œ— Õ«· ÊÌ—«Ì‘...');

        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',
            data: formData + '&action=insurance_complementary_drug_table_actions&action_type=edit_drug&nonce=' + insurance_ajax.nonce,
            success: function (response) {
                $('#editDrugBtn').prop('disabled', false).text('ÊÌ—«Ì‘ œ«—Ê');

                if (response.success) {
                    $('#editDrugModal').modal('hide');
                    alert(response.data);
                    location.reload();
                } else {
                    alert('Œÿ«: ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                $('#editDrugBtn').prop('disabled', false).text('ÊÌ—«Ì‘ œ«—Ê');
                alert('Œÿ« œ— ÊÌ—«Ì‘ œ«—Ê: ' + error);
                console.error('Edit drug error:', error);
            }
        });
    });

    // ‰„«Ì‘ «ÿ·«⁄«  ò«—»—
    $(document).on('click', '.user-info', function () {
        var drugId = $(this).data('drug-id');
        console.log('Getting user info for drug ID:', drugId);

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
                        userInfoHtml += '<strong>«ÿ·«⁄«  ò«—»—:</strong><br>';
                        userInfoHtml += '<span>‰«„ ò«—»—Ì: ' + (drug.username || '‰«„‘Œ’') + '</span><br>';
                        userInfoHtml += '<span>‰«„ ò«„·: ' + (drug.full_name || '‰«„‘Œ’') + '</span><br>';
                        userInfoHtml += '<span>„Ê»«Ì·: ' + (drug.mobile || '‰«„‘Œ’') + '</span><br>';
                        userInfoHtml += '<span>œ«—ÊŒ«‰Â: ' + (drug.pharmacy_name || '‰«„‘Œ’') + '</span>';
                        userInfoHtml += '</div>';
                    } else {
                        userInfoHtml += '<div class="alert alert-warning">«ÿ·«⁄«  ò«—»— Ì«›  ‰‘œ</div>';
                    }

                    // «ÿ·«⁄«  «›“Êœ‰ œ«—Ê
                    userInfoHtml += '<div class="mb-3">';
                    userInfoHtml += '<strong>«ÿ·«⁄«  «›“Êœ‰ œ«—Ê:</strong><br>';
                    userInfoHtml += '<span> «—ÌŒ «›“Êœ‰: ' + (drug.created_at ? new Date(drug.created_at).toLocaleString('fa-IR') : '‰«„‘Œ’') + '</span><br>';
                    userInfoHtml += '<span>‘„«—Â ‰”ŒÂ: ' + (drug.prescription_number || 'À»  ‰‘œÂ') + '</span>';
                    userInfoHtml += '</div>';

                    $('#userInfoContent').html(userInfoHtml);
                    $('#userInfoModal').modal('show');
                } else {
                    alert('Œÿ« œ— œ—Ì«›  «ÿ·«⁄« : ' + response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('Get user info error:', error);
                alert('Œÿ« œ— œ—Ì«›  «ÿ·«⁄«  ò«—»—');
            }
        });
    });

    // Reset form when modal is closed
    $('#addDrugModal').on('hidden.bs.modal', function () {
        $('#addDrugForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();
    });

    $('#editDrugModal').on('hidden.bs.modal', function () {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();
    });
});