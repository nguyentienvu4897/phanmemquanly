$scope.convertToRoman = convertToRoman;
$scope.loading = {};
$scope.price_types = price_types;
$scope.searchQuotation = {
    'code': '',
    'customer_name': '',
    'status': 1
};
$scope.departments = @json(\App\Model\Common\Department::getForSelect());

$scope.tabs = {
    'tab1ThanhToan': getPaymentValidate,
    'template': getTemplateValidate,
    'chi_phi': getCostValidate
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'payments.' + i + '.amount');
    return [...percent, ...amount];
}

function getCostValidate() {
    let value = $scope.form.costs.map((e, i) => 'costs.' + i + '.value');
    return [...value];
}

function getTemplateValidate() {
    return ['contract_type', 'template'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá dịch vụ",
    ajax: {
        url: "{!! route('serviceQuotation.searchData') !!}",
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
        {data: 'code', search_type: "text", placeholder: "Số báo giá"}
    ]
}, function(obj) {
    $scope.chooseQuotation(obj.id);
});

$scope.chooseQuotation = function(quotation_id) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/service_quotations/${quotation_id}/getDataForContract`,
        success: function(response) {
            let quotation = response.data;

            $scope.form.addQuotation(quotation);

            $('.select2').trigger('change');
        },
    });
};

$scope.provinces = @json(\App\Model\Common\Province::getForSelect());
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

$scope.getPrice = function(product) {
    return parseNumberString(product.prices[$scope.form.price_type - 1].price);
}

$scope.submitDataToServer = function (status, url, action = 'POST') {
    $scope.loading.submit = true;
    $scope.errors = {};

    let contract = $scope.form.submit_data;

    contract.status = status;

    contract._token = CSRF_TOKEN;
    $.ajax({
        url: url,
        type: action,
        data: contract,
        success: function(response) {
            if (response.success) {
                window.location.href = "{{ route('serviceContract.index') }}";
                toastr.success(response.message);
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

$scope.openDiscountPercent = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.confirmDiscountPercent = function () {
	if ($scope.modalDiscountPercent._value_discount_percent != null) {
		let value_discount = Math.round(($scope.modalDiscountPercent.value_after_extra || 0) * ($scope.modalDiscountPercent._value_discount_percent || 0) / 100);
        console.log(value_discount)
    	$scope.modalDiscountPercent.value_discount = value_discount;
	}
    $("#showModalDiscountPercent").modal('hide');
};
