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
            console.log($scope.form.executors);
        },
    }, $scope)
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
    }
    return TYPES[type]
}

$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.addFile = function(key) {
    if (!$scope.addition_attachments[key]) $scope.addition_attachments[key] = [];
    $scope.addition_attachments[key].push({});
	return $scope.addition_attachments[key][$scope.addition_attachments[key].length - 1];
}

$scope.removeFile = function(key, index) {
    $scope.addition_attachments[key].splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let key = $(this).data('key');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[key][index].name = filename;
    $scope.$apply();
})

$(document).on('change', '.dcost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.delivery_costs[index].file_name = filename;
    $scope.$applyAsync();
})

$(document).on('change', '.ocost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.other_costs[index].file_name = filename;
    $scope.$applyAsync();
})


@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.searchEmployeeJs')
