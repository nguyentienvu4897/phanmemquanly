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

$scope.searchRevenueCost = new BaseSearchModal({
    title: "Dịch vụ đính kèm",
    ajax: {
        url: "{!! route('searchCost') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context)
            d.status = 1;
            d.firm_contract_id = $scope.form.parent_contract.id;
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
            d.firm_contract_id = $scope.form.parent_contract.id;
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

$scope.submitDataToServer = (data, url) => {
    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        success: function(response) {
            if (response.success) {
                window.location.href = "{{ route('zt.firmContractAnnexes.index', ['contract_type' => $contract_type, 'type' => 'all']) }}";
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
