$scope.products = [];
$scope.loading = {};
$scope.price_types = price_types;
$scope.departments = @json(\App\Model\Common\Department::getForSelect());
$scope.getFileName = getFileName;
$scope.addition_attachments = [];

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

$scope.tabs = {
    'tab1ThanhToan': getPaymentValidate,
    'template': getTemplateValidate,
    'thanh_toan': getPrinciplePaymentValidate,
    'cong_tac_vien': getPrincipleCollaboratorValidate,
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

function getPrincipleCollaboratorValidate() {
    return ['collaborator_employee_id'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('firmQuotation.searchData') !!}",
        data: function (d, context) {
            d.type = 'contract';
            d.quotation_type = '{{ $quotation_type ?? '' }}';
            @if(isset($parent_contract))
                d.price_type = '{{$parent_contract['price_type']}}';
                d.customer_id = {{ $parent_contract['customer_id'] }}
            @endif
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số báo giá"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số báo giá"},
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
    ]
}, function(obj) {
    $scope.addQuotationParent(obj);
});

$scope.addQuotationParent = function(quotationData) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/firm-quotations/${quotationData.id}/getDataForContract?quotation_type=4`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;
                $scope.form.selectQuotation(quotation);
                $('.select2').trigger('change');
                $scope.$applyAsync();
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
    });
};

$scope.provinces = @json($provinces);
$scope.parseNumberString = parseNumberString;
$scope.accounts = @json($accounts);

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

$scope.submitDataToServer = function (status, url, action = 'POST', redirect = "{{ route('zt.firmContract.index', ['contract_type' => $contract_type, 'type' => 'all']) }}") {
    $scope.errors = {};
    let contract = $scope.form.submit_data;
    $scope.loading.submit = true;
    contract.append(`status`, status)
    contract._token = CSRF_TOKEN;
    <!-- contract = jsonToFormData(contract); -->
    $scope.addition_attachments.forEach((val, index) => {
        contract.append('attachments[]', $('#document' + index).get(0).files[0]);
    });
    $.ajax({
        url: url,
        type: action,
        processData: false,
        contentType: false,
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
$scope.modalDiscountPercent = {};
$scope.open = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.confirmDiscountPercent = function () {
    let value_discount =  Math.round($scope.modalDiscountPercent.value_after_extra * $scope.modalDiscountPercent._discount_percent / 100);
    $scope.modalDiscountPercent.value_discount = value_discount;
    $("#showModalDiscountPercent").modal('hide');
};
