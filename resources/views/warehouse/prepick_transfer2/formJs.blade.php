$scope.loading = {};
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());

@include('partials.modals.js.searchProductJs')

$scope.getOptions = function() {
    return {
        type: 'has_prepick'
    }
}

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

@include('partials.modals.js.searchPrepickDetailJs')

$scope.choosePrepickDetail = function(product) {
	$scope.current_product = product;
	searchPrepickDetailCustomQuery = {
		employee_id: "{{ Auth::user()->id }}",
		product_id: product.product.id,
	}
	$scope.searchPrepickDetail();
}

$scope.selectPrepickDetail = function(detail) {
	$('#searchPrepickDetail').modal('hide');
	$scope.current_product.prepick_detail = detail;
	$scope.$applyAsync();
}

$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
    $scope.errors['attachments.' + index] = null;
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})
