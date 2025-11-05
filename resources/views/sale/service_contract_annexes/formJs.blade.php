{{--<script>--}}
$scope.loading = {};
$scope.price_types = price_types;

$scope.tabs = {
    'template': getTemplateValidate,
}

function getTemplateValidate() {
    return ['template', 'template_id'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        },
    }, $scope);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hợp đồng', 'callback' => '$scope.form.chooseApprover(obj);this.close();$scope.$applyAsync()']);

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

$scope.searchService = new BaseSearchModal({
    title: "Dịch vụ",
    ajax: {
        url: "{!! route('service.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context)
            d.status = 1;
            d.service_contract_id = $scope.form.contract.id;
            d.request_type = 'annex';
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã dịch vụ"},
        {data: 'name', title: "Tên dịch vụ"},
    ],
    search_columns: [
        {data: "code", search_type: "text", placeholder: "Mã"},
        {data: "name", search_type: "text", placeholder: "Tên"},
    ]
}, function(obj) {
    $scope.addService(obj);
})

$scope.addService = function(service) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/services/${service.id}/getData`,
        success: function(response) {
            if (response.success) {
                console.log(response.data);
                $scope.form.addItem(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};


$scope.searchRevenueCost = new BaseSearchModal({
    title: "Dịch vụ đính kèm",
    ajax: {
        url: "{!! route('searchCost') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context)
            d.status = 1;
            d.service_contract_id = $scope.form.contract.id;
            d.revenue_calculation = 1;
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'name', title: "Tên dịch vụ đính kèm"},
        {data: 'created_at', title: "Ngày tạo"},
    ],
    search_columns: [
        {data: "name", search_type: "text", placeholder: "Tên"},
    ]
}, function(obj) {
    $scope.form.addRevenueCost({...obj, cost_id: obj.id});
    toastr.success('Thêm thành công');
    $scope.$applyAsync();
})

$scope.searchCost = new BaseSearchModal({
    title: "Chi phí",
    ajax: {
        url: "{!! route('searchCost') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context)
            d.status = 1;
            d.service_contract_id = $scope.form.contract.id;
            d.revenue_calculation = 0;
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'name', title: "Tên chi phí"},
        {data: 'created_at', title: "Ngày tạo"},
    ],
    search_columns: [
        {data: "name", search_type: "text", placeholder: "Tên"},
    ]
}, function(obj) {
    $scope.form.addCost({...obj, cost_id: obj.id});
    toastr.success('Thêm thành công');
    $scope.$applyAsync();
})


