$scope.addOption = function(g) {
    $scope.current_group = g;
    $scope.searchProductType = 'option';
}
$scope.getFileName = getFileName;

$scope.addProduct = function(product) {
    if ($scope.searchProductType == 'product') {
        if ($scope.form.checkExist(product.id)) return toastr.warning('Hàng hóa đã được chọn');
    } else {
        if ($scope.current_group.checkExist(product.id)) return toastr.warning('Hàng hóa đã được chọn');
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                if ($scope.searchProductType == 'product') $scope.form.addProduct(response.data);
                else $scope.current_group.addOption(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

$scope.tabs = {
    'thong_tin': getInfoValidate,
    'pham_vi': getScopeValidate,
}

function getInfoValidate() {
    return ['name', 'code', 'from_date', 'to_date', 'note', 'status'];
}

function getScopeValidate() {
    return ['scope', 'companies', 'customers', 'customer_groups', 'sellers', 'departments'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.arrayInclude = arrayInclude;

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
