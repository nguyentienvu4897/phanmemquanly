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

$scope.openQuantityCustomers = function(planFollowing, planCommon, planNew, serviceFollowing, serviceCommon, serviceNew, type) {
	$('#modal-quantity-customers').modal('show');
	$scope.customer_ids = {};
	$scope.search = {};
	$scope.customer_ids.planFollowing = planFollowing;
	$scope.customer_ids.planCommon = planCommon;
	$scope.customer_ids.planNew = planNew;
	$scope.customer_ids.serviceFollowing = serviceFollowing;
	$scope.customer_ids.serviceCommon = serviceCommon;
	$scope.customer_ids.serviceNew = serviceNew;
	$scope.customer_ids.type = type;
	$scope.filterQuantityCustomers(1, true);
}

$scope.filterQuantityCustomers = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('report.searchQuantityCustomerSales') }}",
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


$scope.openQuantityQuotations = function(firmQuotations,wrQuotations) {
	$('#modal-detail').modal('show');
	$scope.quotations_id = {};
	$scope.searchQuotation = {};
	$scope.quotations_id.firm = firmQuotations;
	$scope.quotations_id.wrs = wrQuotations;
	$scope.filterDetail(1, true);
}

$scope.filterDetail = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('report.searchQuantityContractSales') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.quotations_id,
			customer_name: $scope.form_detail.customer_name || '',
			code: $scope.form_detail.code || '',
			employee_id: $scope.form_detail.employee_id || '',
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

$scope.openSettlement = function(settlement) {
	$('#modal-settlement').modal('show');
	$scope.settlement = {};
	$scope.settlement.settlement = settlement;
	$scope.filterSettlement(1, true);
}

$scope.filterSettlement = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('report.searchSettlementSales') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.settlement,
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

$scope.openQuantityProvinces = function(provincesPlan,provincesService) {
	$('#modal-provinces').modal('show');
	$scope.provinces_id = {};
	$scope.provinces_id.plan = provincesPlan;
	$scope.provinces_id.service = provincesService;
	$scope.filterProvinces(1, true);
}

$scope.filterProvinces = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('report.searchQuantityProvinces') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.provinces_id,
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

$scope.openQuantityProvinces = function(provincesPlan) {
	$('#modal-provinces').modal('show');
	$scope.provinces_id = {};
	$scope.provinces_id.plan = provincesPlan;
	$scope.filterProvinces(1, true);
}

$scope.filterProvinces = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('report.searchProvincesSales') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.provinces_id,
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
