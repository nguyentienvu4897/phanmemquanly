$scope.loading = {};
$scope.errors = {};
$scope.employees = EMPLOYEES;

$scope.current = {page: 1, detail: {page: 1}, quotation: {page: 1}};
$scope.total_items = 0;
$scope.per_page = 20;
$scope.total_item_details = 0;
$scope.form_detail = {
	employee_id: '',
	customer_name: '',
	code: '',
}
let draw = 0;

$scope.getIndex = function(index) {
	return ($scope.current.page - 1) * $scope.per_page + index + 1;
}

$scope.openQuantityCustomers = function(ids) {
	$('#modal-quantity-customers').modal('show');
	$scope.customer_ids = {};
	$scope.customer_ids.ids = ids;
	$scope.search = {};
	$scope.filterQuantityCustomers(1, true);
}

$scope.filterQuantityCustomers = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('report.targerSearchCustomer') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.customer_ids,
			... $scope.search,
			sortOrder: $scope.sortOrder,
			sortColumn: $scope.sortColumn,
			per_page: $scope.per_page,
			current_page: page,
		}),
		success: function(response) {
			if (response.success) {
				$scope.details = response.data.data;
				$scope.total_items_detail = response.data.total;
				$scope.current.detail.page = response.data.current_page;
			}
		},
		error: function(err) {
			toastr.error('Đã có lỗi xảy ra');
		},
		complete: function() {
			$scope.loading.detail = false;
			$scope.$applyAsync();
		}
	});
}

