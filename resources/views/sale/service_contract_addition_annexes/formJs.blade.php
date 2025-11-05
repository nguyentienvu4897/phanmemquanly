{{--<script>--}}
$scope.loading = {};
$scope.price_types = price_types;
$scope.addProductService = false;
$scope.convertToRoman = convertToRoman;
$scope.tabs = {
    'template': getTemplateValidate,
    'dich_vu_sua_chua': getRevenueCostValidate,
    'chi_phi': getCostValidate,
}

function getCostValidate() {
    return ['costs'];
}

function getRevenueCostValidate() {
    return ['revenue_costs'];
}

function getTemplateValidate() {
    return ['template', 'template_id'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
        if ($scope.tabs[tab]().some(i => key.includes(i))) return true;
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
                if ($scope.addProductService) {
                    $scope.current_item.addProduct(response.data);
                } else {
                    $scope.form.addContractProduct(response.data);
                }
                toastr.success('Thêm thành công');
            }
        },
    }, $scope);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hợp đồng', 'callback' => '$scope.form.chooseApprover(obj); this.close(); $scope.$applyAsync()']);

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

$scope.setCurrentItem = function(service) {
    $scope.addProductService = true;
    $scope.current_item = service;
}


$scope.searchService = new BaseSearchModal({
    title: "Dịch vụ",
    ajax: {
        url: "{!! route('service.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context)
            d.status = 1;
            d.request_type = 'addition_annex';
{{--            d.service_contract_id = $scope.form.parent_contract.id;--}}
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
        {data: "product", search_type: "text", placeholder: "Hàng hóa"},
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


