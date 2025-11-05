var searchEmployeeType = 'Duyệt hợp đồng nguyên tắc';
var searchEmployeeLevel = 1;
$scope.quotations = @json($quotations);
$scope.products = [];
$scope.price_types = price_types;
$scope.loading = {};

$scope.tabs = {
    'template': getTemplateValidate,
    'thanh_toan': getPaymentValidate,
    'dieu_chinh': getAdjustValidate
}

function getTemplateValidate() {
    return ['template', 'contract_type'];
}

function getPaymentValidate() {
    return ['credit_limit', 'payment_method', 'payment_slow_limit'];
}

function getAdjustValidate() {
    let adjusted_price = $scope.form.products.map((e, i) => 'products.' + i + '.adjusted_price');
    return [...adjusted_price];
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
        url: "{!! route('quotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.quotation_type = 1;
            d.status = 1;
            d.type = 'index';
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
        url: `/admin/quotations/${quotationData.id}/getDataForRuleContract`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;
                $scope.form.quotation = quotation;
                $('.select2').trigger('change');
                $('#searchQuotation').modal("hide");
            } else {
                toastr.warning(response.message);
            }
        },
    });
};

$scope.provinces = @json($provinces);
$scope.parseNumberString = parseNumberString;
$scope.accounts = @json($accounts);

$scope.$on('employeeApprove', function(event, data) {
    $scope.form.approver = data;
    $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
});

$scope.getDate = function (value) {
    return moment(value, "YYYY-MM-DD hh:mm:ss").format('DD/MM/YYYY');
};

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

$scope.submitDataToServer = function (status, url, action = 'POST') {
    $scope.loading.submit = true;
    $scope.errors = {};

    let contract = $scope.form.submit_data;

    contract.status = status;

    contract._token = CSRF_TOKEN;
    $.ajax({
        url: url,
        type: action,
        data: JSON.stringify(contract),
        contentType: "application/json; charset=utf-8",
        dataType: "json",
        success: function(response) {
            if (response.success) {
                window.location.href = "{{ route('ruleContract.index') }}";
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
