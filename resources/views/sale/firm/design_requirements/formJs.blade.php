{{--<script>--}}
$scope.products = [];
$scope.loading = {};
$scope.price_types = price_types;
$scope.departments = @json(\App\Model\Common\Department::getForSelect());
$scope.getFileName = getFileName;
$scope.addition_attachments = [];
$scope.tabs = {
    'tab1ThanhToan': getPaymentValidate,
    'template': getTemplateValidate,
    'thanh_toan': getPrinciplePaymentValidate,
}


$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$(document).on('change', '#attachments-chooser', function(e) {
    Array.from(this.files).forEach(file => {
        let item = $scope.addFile();
		let index = $scope.addition_attachments.length - 1;
        setTimeout(() => {
            let e = document.getElementById(`document${index}`);
            let dataTransfer = new DataTransfer()
            dataTransfer.items.add(file)
            e.files = dataTransfer.files
            $(e).trigger('change');
        })
    });
    $scope.$apply();
})

$scope.listComboCategory = [];
$scope.searchComboCategory = {
    name: null,
    product_name: null,
    product_code: null,
    product_model: null,
    firm_contract_id: null
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.amount');
    return [...percent, ...amount];
}
function getPrinciplePaymentValidate() {
    return ['credit_limit', 'payment_method', 'payment_slow_limit'];
}
function getTemplateValidate() {
    return ['contract_type', 'template_print_product', 'template_print_other', 'template'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.chooseFirmContractModal = new BaseSearchModal({
    title: "Đơn hàng nguyên tắc nha khoa",
    ajax: {
        url: "{!! route('zt.firmContract.searchData') !!}",
        data: function (d, context) {
            d.contract_type = 8;
            d.status = 3;
            d.type = 'request_design'
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số ĐHNT"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'patient_name', title: "Tên bệnh nhân"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số ĐHNT"},
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
    ]
}, function(obj) {
    $scope.addFirmContractParent(obj);
});

$scope.deleteFile = function(file) {
    swal({
        title: "Xác nhận!",
        text: `Bạn chắc chắn muốn xóa file này?`,
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            if ($scope.form.id) {
                sendRequest({
                    type: 'POST',
                    url: `/admin/sale/zt-design-requirements/${scope.form.id}/deleteFile`,
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            } else {
                $scope.form.attachments = '';
                $scope.form.job_application_file = '';
            }
        }
    })
}

$scope.addFirmContractParent = function(firmContract) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/zt-principle-orders/${firmContract.id}/getDataForPrincipleOrder`,
        success: function(response) {
            if (response.success) {
                const parent_contract = response.data;
                $scope.form.parent_contract = parent_contract;
                $scope.form.zt_principle_order_id = parent_contract.id;
                $scope.form.zt_principle_order_code = parent_contract.code;
                $scope.form.salespersonDataContract = parent_contract.salespersonDataContract;
                $scope.form.salespersonDataCTV = parent_contract.salespersonDataCTV;
                $scope.form.sales_employee_id = parent_contract.salespersonDataContract.id;
                $scope.form.sales_employee_name = parent_contract.salespersonDataContract.fullname;
                $scope.form.sales_employee_ctv_id = parent_contract.salespersonDataCTV.id;
                $scope.form.sales_employee_ctv_name =  parent_contract.salespersonDataCTV.fullname;
                $scope.form.patient_order_date = parent_contract.patient_order_date;
                $scope.form.patient_name = parent_contract.patient_name;
                $scope.form.patient_mobile = parent_contract.patient_mobile;
                $scope.form.patient_delivery_date = parent_contract.patient_delivery_date;
                $scope.form.docter_name = parent_contract.docter_name;
                $scope.form.docter_phone = parent_contract.docter_phone;
                $scope.form.clinic_name = parent_contract.clinic_name;
                $scope.form.clinic_address = parent_contract.clinic_address;
                $scope.form.medicals = parent_contract.medicals;
                $scope.form.roars = parent_contract.roars;
                $scope.form.patient_note = parent_contract.patient_note;
                $scope.form.info_final_products = parent_contract.info_final_products;
                $scope.form.attachments = parent_contract.job_application_file;
                $scope.form.patient_gender = parent_contract.patient_gender;
                $scope.form.archListI = parent_contract.archListI;
                $scope.form.archListII = parent_contract.archListII;
                $scope.selectedIds = parent_contract.selectedIds;
                $scope.form.tooth_color_id = parent_contract.tooth_color_id;
                $scope.form.color_guide = parent_contract.color_guide;
                $scope.form.tooth_pulp_color_id = parent_contract.tooth_pulp_color_id;
                $scope.form.fake_gum_color_id = parent_contract.fake_gum_color_id;
                $scope.form.desired_dental = parent_contract.desired_dental;
                $scope.form.color_id = parent_contract.color_id;
                $scope.form.open_biting = parent_contract.open_biting;
                $scope.form.patient_address = parent_contract.patient_address;
                $scope.form.job_application_file = parent_contract.job_application_file;
                setTimeout(function() {
                    $('.select2').trigger('change');
                    $('.tooth_color_id').trigger('change');
                }, 0);
                $scope.$applyAsync();
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
    });
};


$scope.parseNumberString = parseNumberString;

$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])

$scope.submitDataToServer = function (status, url, action = 'POST', redirect = "{{ route('zt.designRequirement.index') }}") {
    $scope.errors = {};
    let contract = $scope.form.submit_data;
    $scope.loading.submit = true;
    contract.append('status', status)
    //contract.selectedIds = $scope.selectedIds;
    contract.append('selectedIds', $scope.selectedIds)
    // let job_application_file = $('#job_application_file').get(0).files[0];
    // if (job_application_file) contract.append('job_application_file', job_application_file);

    $scope.addition_attachments.forEach((val, index) => {
        contract.append('attachments[]', $('#document' + index).get(0).files[0]);
    });
    $.ajax({
        url: url,
        type: action,
        processData: false,
        contentType: false,
        headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
        data: contract,
        success: function(response) {
            if (response.success) {
                window.location.href = redirect;
                toastr.success(response.message);
                $scope.loading.submited = true;
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
                $scope.loading.submit = false;

            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
            $scope.loading.submit = false;
        },
        complete: function() {
            $scope.$applyAsync();
        }
    });
}
$(document).on('click', '.nav-quotation-detail .nav-link', function () {
    let href = $(this).attr('href');
    if ($(`${href} .nav-item`).length) {
        $(`${href} .nav-link:first`).addClass('active')
        $(`${href} .tab-pane:first`).addClass('active')
    }
})

$scope.sortableOptions = {
    update: function(e, ui) {
    },
    axis: 'x'
};


$scope.openInformationOrder = function(d, data) {
    $scope.error_modal = {};
    $scope.loading.detail = false;
    $scope.detail = {'id': data.id, 'name' : data.name, 'number': data.number, 'supply': data.supply, 'product_id': data.product_id ?? '', 'products': $scope.form.info_final_products, 'jaw' : data.jaw, 'data' : data};
    setTimeout(function() {
        $('.patient-product-id').val(data.product_id).trigger('change');
    }, 0);
    $('#modal-detail').modal('show');
}

@include('partials.modals.js.calculateDeliveryCost')
