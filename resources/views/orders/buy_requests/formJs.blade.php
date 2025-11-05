$scope.loading = {};
$scope.getFileName = getFileName;

var searchEmployeeType = 'Duyệt đề xuất đặt hàng';
var searchEmployeeLevel = 1;

$scope.suppliers = @json($suppliers);
$scope.currencies = currencies;
$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'chi_phi': getCostValidate,
}

function getCostValidate() {
    let cost_id = $scope.form.costs.map((e, i) => 'costs.' + i + '.cost_id');
    let value = $scope.form.costs.map((e, i) => 'costs.' + i + '.value');
    let attachment = $scope.form.costs.map((e, i) => 'costs.' + i + '.attachment');
    return [...cost_id, ...value, ...attachment];
}

function getProductValidate() {
    let expected_time = $scope.form.products.map((e, i) => 'products.' + i + '.expected_time');
    let supplier_price = $scope.form.products.map((e, i) => 'products.' + i + '.supplier_price');
    return [...expected_time, ...supplier_price];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$(document).on('change', '.cost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.costs[index]._file_name = filename;
    $scope.$apply();
})

$scope.updateHSCode = function(product) {
    if (!product.update_hs_code) return product.updating_hs_code = false;
    swal({
        title: "Bạn chắc chắn muốn lưu HS Code này?",
        text: "Bạn có chắc chắn muốn thực hiện?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true,
        closeOnCancel: true
    }, function (isConfirm) {
        if (isConfirm) {
            sendRequest({
                type: 'POST',
                url: "/admin/products/" + product.product_id + "/updateHSCode",
                data: {
                    hs_code: product.update_hs_code
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        product.product = response.data;
                        product.updating_hs_code = false;
                    } else {
                        toastr.warning(response.message);
                    }
                },
            }, $scope);
        } else {
            product.updating_hs_code = false;
            $scope.$applyAsync();
        }
    })
}
