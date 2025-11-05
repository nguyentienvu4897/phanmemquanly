$scope.loading = {};
$scope.shipping_methods = SHIPPING_METHODS;
$scope.employees = @json(\App\Employee::getAll());
