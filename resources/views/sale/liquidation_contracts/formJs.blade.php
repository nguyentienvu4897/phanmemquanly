$scope.quotations = @json($quotations);
$scope.products = [];
$scope.loading = {};
$scope.price_types = price_types;

$scope.tabs = {
    'tab1KhuyenMai': getPromotionValidate,
    'tab1ThanhToan': getPaymentValidate,
    'template': getTemplateValidate,
    'dich_vu_sua_chua': getRevenueCostValidate,
    'chi_phi': getCostValidate,
}

function getPromotionValidate() {
    let unit_id = $scope.form.promotions.map((e, i) => 'contract_promotions.' + i + '.unit_id');
    let quantity = $scope.form.promotions.map((e, i) => 'contract_promotions.' + i + '.quantity');
    return [...quantity, ...unit_id];
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'contract_process_payments.' + i + '.amount');
    return [...percent, ...amount];
}

function getTemplateValidate() {
    return ['contract_type', 'template'];
}

function getCostValidate() {
    return ['costs'];
}

function getRevenueCostValidate() {
    return ['revenue_costs'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
        if ($scope.tabs[tab]().some(i => key.includes(i))) return true;
    }
    return false;
}

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('quotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.quotation_type = 2;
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
        url: `/admin/sale/liquidation_quotations/${quotationData.id}/getDataForContract`,
        success: function(response) {
            let quotation = response.data;

            $scope.form.addQuotation(quotation);

            $('.select2').trigger('change');
        },
    });
};

$scope.provinces = @json($provinces);
$scope.parseNumberString = parseNumberString;
$scope.accounts = @json($accounts);

// Tìm kiếm sản phẩm khuyến mại
$scope.openSearchProductPromotionModal = function () {
    $scope.openSearchProduct();
};

$scope.addPromotion = function(product) {
    let used = $scope.products.find(val => val.id == product.id);
    if (used) {
        $scope.form.addPromotion(used);
        toastr.success('Thêm thành công');
        $scope.$applyAsync();
    } else {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addPromotion(response.data);
                    $scope.products.push(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }

}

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
                window.location.href = "{{ route('liquidationContractIndex') }}";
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

$scope.openDiscountPercent = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.confirmDiscountPercent = function () {
	if ($scope.modalDiscountPercent._value_discount_percent != null) {
		let value_discount = Math.round(($scope.modalDiscountPercent.value_after_extra || 0) * ($scope.modalDiscountPercent._value_discount_percent || 0) / 100);
    	$scope.modalDiscountPercent.value_discount = value_discount;
	}
    $("#showModalDiscountPercent").modal('hide');
};
