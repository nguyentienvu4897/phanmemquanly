$scope.loading = {};
$scope.errors = {};
$scope.employees = EMPLOYEES;

$scope.current = {page: 1, detail: {page: 1}, quotation: {page: 1}};
$scope.total_items = 0;
$scope.per_page = 20;
let draw = 0;

$scope.getIndex = function(index) {
	return ($scope.current.page - 1) * $scope.per_page + index + 1;
}
