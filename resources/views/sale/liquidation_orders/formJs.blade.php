$scope.quotations = @json($quotations);
$scope.products = [];
$scope.loading = {};
$scope.tabs = {}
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
        url: `/admin/sale/liquidation_quotations/${quotationData.id}/getDataForLiquidationOrder`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;
                $scope.form.quotation = quotation;
                $('.select2').trigger('change');
                $('#searchQuotation').modal("hide");
                $scope.updateStock($scope.form);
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
                window.location.href = "{{ route('liquidationOrder.index') }}";
                toastr.success(response.message);
                $scope.loading.submited = true;
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.submit = false;
            $scope.$applyAsync();
        }
    });
}

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.warehouse_liquidation_id) {
        form.products.forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
        })
    } else {
        let products = form.products.map(val => ({
            product_id: val.product_id,
            unit_id: val.unit_id,
        }))

        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: {
                warehouse_id: form.warehouse_liquidation_id,
                products: products,
                customer_id: form.customer_id
            },
            success: (response) => {
                if (response.success) {
                    form.updateInStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}

$scope.openDiscountPercent = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.confirmDiscountPercent = function () {
	if ($scope.modalDiscountPercent._value_discount_percent != null) {
		let value_discount = Math.round(($scope.modalDiscountPercent._price || 0) * ($scope.modalDiscountPercent._value_discount_percent || 0) / 100);
    	$scope.modalDiscountPercent.value_discount = value_discount;
	}
    $("#showModalDiscountPercent").modal('hide');
};
