$scope.loading = {};
$scope.errors = {};
$scope.houses = @json(App\Model\Warehouse\House::getForSelect());
$scope.rows = @json(App\Model\Warehouse\Row::getForSelect());
$scope.spaces = @json(App\Model\Warehouse\Space::getForSelect());
$scope.positions = @json(App\Model\Warehouse\Position::getForSelect());

$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.employees = EMPLOYEES;
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.cates = cates;

$scope.arrayInclude = arrayInclude;

$scope.total_items = 0;
$scope.per_page = 20;
let draw = 0;
$scope.current = {page: 1, detail: {page: 1}};

$scope.getIndex = function(index) {
	return ($scope.current.page - 1) * $scope.per_page + index + 1;
}

$scope.openWarningWarehouse = function(id, root, ponk, potn) {
	$('#modal-warning-warehouse').modal('show');
	$scope.warning = {};
	$scope.warning.product_id = id;
	$scope.warning.root = root;
	$scope.warning.ponk = ponk;
	$scope.warning.potn = potn;
	$scope.filterWarningWarehouse(1, true);
}

$scope.openWarningArriving = function(id,  order_request2, inland_order_request_new, product_import_request, warehouse_import_request, warehouse_import, order_summary2, inland_order_summary_new) {
	$('#modal-warning-arriving').modal('show');
	$scope.warning = {};
	$scope.warning.product_id = id;
	$scope.warning.order_request2 = order_request2;
	$scope.warning.inland_order_request_new = inland_order_request_new;
	$scope.warning.product_import_request = product_import_request;
	$scope.warning.warehouse_import_request = warehouse_import_request;
	$scope.warning.warehouse_import = warehouse_import;
	$scope.warning.order_summary2 = order_summary2;
	$scope.warning.inland_order_summary_new = inland_order_summary_new;
	$scope.warning.from_date = $scope.form._from_date;
	$scope.warning.to_date = $scope.form._to_date;
	$scope.filterWarningArriving(1, true);
}


$scope.filterWarningWarehouse = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
		url: "{{ route('warehouse_warning_report.getWarningWarehouse') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.warning,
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

$scope.filterWarningArriving = function (page = 1) {
	$scope.loading.detail = true;
	$.ajax({
		type: 'POST',
		dataType: 'json',
		contentType: 'application/json',
		url: "{{ route('stock_transfer_report.getStockTranfer') }}",
		headers: {
			'X-CSRF-TOKEN': CSRF_TOKEN
		},
		data: JSON.stringify({
			... $scope.warning,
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

$scope.pageChangeWarningWarehouse = function() {
	$scope.filterWarningWarehouse($scope.current.detail.page);
};
