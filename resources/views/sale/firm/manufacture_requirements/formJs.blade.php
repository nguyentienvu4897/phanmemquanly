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

$('.select2-supplier-all').select2({
    placeholder: "Chọn nhà cung cấp",
    allowClear: true,
    ajax: {
        delay: 350,
        url: '{{ route('searchSupplier') }}',
        data: function (params) {
            return {
                keywords: params.term
            };
        },
        dataType: 'json',
        processResults: function (data) {
            let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
            $scope.form.customer = data.data;
            return {
                results: customers
            };
        }
    }
});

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
        url: "{!! route('zt.designRequirement.searchData') !!}",
        data: function (d, context) {
            d.status = 5;
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số yêu cầu thiết kế"},
        {data: 'zt_principle_order_id', title: "Số đơn hàng nguyên tắc"},
        {data: 'patient_name', title: "Tên bệnh nhân"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'patient_name', search_type: "text", placeholder: "Tên bệnh nhân"},
        {data: 'code', search_type: "text", placeholder: "Số yêu cầu thiết kế"},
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
        url: `/admin/sale/zt-design-requirements/${firmContract.id}/getDataForPrincipleOrder`,
        success: function(response) {
            if (response.success) {
                const parent_contract = response.data;
                $scope.design = new ZTDesignRequirement(parent_contract, {mode: 'create', scope: $scope});
                $scope.form.products = parent_contract.info_final_products;
                $scope.form.design_requirement_id = parent_contract.id;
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

$scope.submitDataToServer = function (status, url, action = 'POST', redirect = "{{ route('zt.manufactureRequirement.index') }}") {
    $scope.errors = {};
    let contract = $scope.form.submit_data;
    $scope.loading.submit = true;
    contract.append('status', status)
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
