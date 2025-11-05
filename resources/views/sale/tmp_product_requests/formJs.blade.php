$scope.loading = {};
$scope.arrayInclude = arrayInclude;
$scope.addNewProduct = function(tab) {
    $("#addNewProduct").modal("show");
};

@include('partials.tmpProduct.createTmpProductJs')

tmpProductCallback = (response) => {
	$scope.form.addProduct(response.data);
}
