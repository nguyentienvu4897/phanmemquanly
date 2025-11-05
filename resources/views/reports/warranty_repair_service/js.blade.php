$scope.loading = {};
$scope.errors = {};

$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.employees = EMPLOYEES;
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.cates = cates;
$scope.customer_groups = @json(App\Model\Sale\CustomerGroup::getForSelect());
$scope.provinces = @json(App\Model\Common\Province::select('id','name')->where('status',1)->get());

$scope.arrayInclude = arrayInclude;

$scope.current = {page: 1, detail: {page: 1}, quotation: {page: 1}};
$scope.total_items = 0;
$scope.per_page = 20;
let draw = 0;

$scope.getIndex = function(index) {
	return ($scope.current.page - 1) * $scope.per_page + index + 1;
}
