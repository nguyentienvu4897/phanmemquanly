$scope.loading = {};

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.stock_query) {
        form.products.forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
            val.in_warehouse = 0;
        })
    } else {
        let data = {
            employee_id: {{Auth::user()->id}},
            products: form.products.map(val => ({
                product_id: val.product_id,
                unit_id: val.unit_id
            }))
        };
        let query = $scope.form.stock_query.split("-");
        data[query[0]] = query[1];
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    form.updateInStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}

var searchEmployeeType = 'Duyệt đơn hàng hãng';
var searchEmployeeLevel = 1;
@include('partials.modals.js.searchEmployeeJs')

$scope.$on('employeeApprove', function(event, data) {
	if (data.type == 'Duyệt đơn hỏi hàng - PO') $scope.form.first_approver = data;
	else $scope.form.approver = data;
});
