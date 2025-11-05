$scope.loading = {};
$scope.price_types = price_types;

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
                $scope.form.addProduct(response.data);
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

$scope.searchComboCampaign = new BaseSearchModal({
    title: "Chương trình khuyến mại",
    ajax: {
        url: "{!! route('comboCampaign.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'active';
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'category', orderable: false, title: "Chương trình"},
        {data: 'name', title: "Tên"},
        {data: 'code', title: "Mã"},
        {data: 'from_date', orderable: false, title: "Ngày bắt đầu"},
        {data: 'to_date', orderable: false, title: "Ngày kết thúc"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã khuyến mại"},
        {data: 'name', search_type: "text", placeholder: "Tên khuyến mại"},
        {data: 'from_date', search_type: "date", placeholder: "Ngày bắt đầu"},
        {data: 'to_date', search_type: "date", placeholder: "Ngày kết thúc"},
        {data: 'model_name', search_type: "text", placeholder: "Model"},
        {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
        {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
    ]
}, function(obj) {
    $scope.selectComboCampaign(obj);
})

$scope.selectComboCampaign = function(campaign) {
    console.log($scope.form);
    sendRequest({
        type: 'GET',
        url: "/admin/sale/combo_campaigns/" + campaign.id + "/getDataForUse",
        data: {
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.parent_contract.customer_id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addComboCampaign(response.data);
                toastr.success('Áp dụng thành công');
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}
