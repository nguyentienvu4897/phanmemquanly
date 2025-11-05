$scope.products = [];
$scope.loading = {};
$scope.price_types = price_types;

$scope.tabs = {
    'tab1ThanhToan': getPaymentValidate,
    'template': getTemplateValidate
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.amount');
    return [...percent, ...amount];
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

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('ProjectQuotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'contract';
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
        url: `/admin/sale/project_quotations/${quotationData.id}/getDataForContract`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;
                $scope.form.selectQuotation(quotation);
                $('.select2').trigger('change');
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

$scope.selectValidApprover = function(data) {
    $scope.form.approver = data;
    $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hợp đồng', 'callback' => '$scope.selectValidApprover(obj)'])

$scope.submitDataToServer = function (status, url, action = 'POST') {
    $scope.errors = {};
    let contract = $scope.form.submit_data;
    if (status == 7 && (!$scope.form.addition_attachments || !$scope.form.addition_attachments.length)) {
        $scope.errors.attachments = ['Vui lòng chọn file đính kèm'];
        $scope.$applyAsync();
        return false;
    }
    $scope.loading.submit = true;
    contract.append(`status`, status)
    contract._token = CSRF_TOKEN;
    $.ajax({
        url: url,
        type: action,
        processData: false,
        contentType: false,
        data: contract,
        success: function(response) {
            if (response.success) {
                window.location.href = "{{ route('projectContracts.index', ['contract_type' => $contract_type]) }}";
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
