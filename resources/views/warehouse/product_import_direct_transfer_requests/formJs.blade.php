{{-- $scope.employees = EMPLOYEES;
console.log($scope.employees, DEFAULT_USER); --}}
$scope.employees = @json(\App\Employee::getAll()).filter(val => (val.company_id == ($scope.form.employee_create ? $scope.form.employee_create.info.company_id : DEFAULT_USER.company_id)) && (val.id != $scope.form.userId));
$scope.departments = @json(\App\Model\Common\Department::getForSelect(false));

$scope.chooseEmployee = function(item) {
    $scope.employee = $scope.employees.filter(val => val.id == item);
    $scope.department = $scope.departments.filter(val => val.id == $scope.employee[0].department_id);

    $scope.form.department_name = $scope.department[0].code +' - '+$scope.department[0].name
}

if ($scope.form.receiver_id) {
    $scope.chooseEmployee($scope.form.receiver_id);
}

var searchEmployeeProduct;

$scope.searchEmployeeProduct = function() {
    if (!searchEmployeeProduct) {
        let columns;
        searchEmployeeProduct = $('#search-employee-product-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('productImportDirectTransfers.getEmployeeProductImportDirect') !!}",
				data: function (d) {
                    d.type = 'datatable';
                }
			},
            columnDefs: [
                {
                    'targets': 0,
                    'checkboxes': {
                        'selectAllPages': true
                    }
                }
            ],
            select: {
                'style': 'multi'
            },
            language: i18nDataTable,
            columns: [
                {data: 'product_id', orderable: false, title: "STT"},
                {data: 'name', orderable: false, className: "product-name", title: "Tên hàng hóa"},
                {data: 'product_code',orderable: false, title: "Mã hàng hóa"},
                {data: 'unit_name',orderable: false, title: "ĐVT"},
                {data: 'qty', title: "Số lượng tồn", className: "text-center"},
            ],
        });
    } else {
        searchEmployeeProduct.draw();
    }
}
$scope.searchProduct = function() {
    $scope.searchEmployeeProduct();
    $("#searchEmployeeProduct").modal('show');
};

$('#search-employee-product-table').on('click', '.product-name', function () {
    var product = searchEmployeeProduct.row( $(this).closest('tr') ).data();
    if (!product) return;
    let exist_products = $scope.form.products.filter(val=> val.product_id == product.product_id && val.product_name == product.product_name);
    console.log(exist_products);
    if (exist_products.length > 0){
        toastr.warning('Hàng hóa đã được chọn');
    } else {
        $scope.form.addProduct(product);
        toastr.success('Hàng hóa được chọn thành công');
    }
    $scope.$applyAsync();
});

$scope.chooseProducts = function() {
    $scope.product_ids  = [];

    rows_selected = searchEmployeeProduct.column(0).checkboxes.selected();

    $.each(rows_selected, function (index, rowId) {
        sendRequest({
            type: 'GET',
            url: "{!! route('productImportDirectTransfers.getEmployeeProductImportDirect') !!}",
            data: {
                customer_id : $scope.form.customer_id,
                product_id : rowId,
                type : 'response'
            },
            success: function(response) {
                if (response.success) {
                    let product = response.data;
                    let exist_products = $scope.form.products.filter(val=> val.product_id == product.product_id && val.product_name == product.product_name);
                    if (exist_products.length > 0){
                        toastr.warning('Hàng hóa đã được chọn');
                    } else {
                        $scope.form.addProduct(product);
                        toastr.success('Hàng hóa được chọn thành công');
                    }
                }
            }
        }, $scope);
        $scope.product_ids.push(rowId);
    });

    if(!$scope.product_ids.length) {
        toastr.warning('Chưa chọn thiết bị');
        return;
    }
    $("#searchExtendProduct").modal('hide');
}
