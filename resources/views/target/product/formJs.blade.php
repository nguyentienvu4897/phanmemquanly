{{-- <script> --}}
$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.ignoreCustomerRegister = false;
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.years = @json(App\Model\Common\Company::getNowYears());
$scope.departments = @json(App\Model\Common\Department::getForSelect());
$scope.getFileName = getFileName;
$scope.getProductChecked = function () {
    return JSON.stringify($scope.form._details.map(val => val.product_id));
}
$scope.addProduct = function (product) {
    if ($scope.form._details.find(val => val.product_id == product.id)) {
        toastr.warning('Hàng hóa đã tồn tại!');
        return false;
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                let data = response.data;
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    product_code: data.code,
                    unit_id: data.base_unit.id,
                    unit_name: data.base_unit.name,
                    units: data.units,
                };
                $scope.form.addDetail(productData);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
}
$scope.removeProduct = function (product) {
    let index = $scope.form._details.findIndex(val => val.product_id == product.id);
    $scope.form.removeDetail(index);
}

@include('partials.modals.js.searchProductJs')
$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}


$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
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

$(document).on('change', '#attachments-chooser', function(e) {
    Array.from(this.files).forEach(file => {
        let item = $scope.addFile();
		let index = $scope.addition_attachments.length - 1;
        setTimeout(() => {
            let e = document.getElementById(`document${index}`);
            let dataTransfer = new DataTransfer()
            dataTransfer.items.add(file)
            e.files = dataTransfer.files
            $(e).trigger('change');
        })
    });
    $scope.$apply();
})
