
$scope.account_companies = @json(\App\Model\Common\CompanyAccount::getForSelect());
$scope.employees = EMPLOYEES;

$scope.getDataExecutor = () => {
    sendRequest({
        type: 'POST',
        url: "/admin/customer-care/wr_assign_tasks/getDataExecutor",
        data: {ids : $scope.form.executors.map(val => val.employee_id)},
        success: function(response) {
            if (response.success) {
                $scope.form.executors.forEach (function (item) {
                    item.bills = response.data[item.employee_id];
                });
            }
        },
    }, $scope)
}
$scope.choosePlace = function() {
    $("#openMapModal").modal('show');
    $scope.$broadcast('openMap');
    <!-- $scope.resetSearchProduct(); -->
};

$scope.test = function() {
    console.log('hhehehe')
}

$scope.addProduct = (product) => {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            let data = response.data;
            if ($scope.form.type_add_product == 'assembly') {
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    product_code: data.code,
                    model_id: data.model.id,
                    model_name: data.model.name,
                    unit_id: data.units[0].unit_id,
                    unit_name: data.units[0].name,
                    units: data.units,
                    rate_effort: data.norm || 1
                };
                $scope.form.addAssembly(productData);
            } else if ($scope.form.type_add_product == 'merchandise') {
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    unit_id: data.units[0].unit_id,
                    unit_name: data.units[0].name,
                };
                $scope.form.addMerchandise(productData);
            }
            toastr.success('Thêm thành công');
        }
    }, $scope);
}

$scope.type_text = function(type) {
    const TYPES = {
      'tp': 'Tân Phát',
      'tpc': 'Tân Phát CC',
      'ncck': 'Nhà cung cấp khác',
      'new': 'Nhà cung cấp khác'
    }
    return TYPES[type]
}


$scope.getAmountRateEffortMaintain = function () {
    let sum = 0;
    $scope.form.extend_products.forEach(function(extend_product) {
        extend_product.services.forEach(function(ex) {
            if(ex.qty) {
                sum += Number(ex.rate_effort);
            }
        });
    });
    return sum;
}

@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.searchEmployeeJs')

