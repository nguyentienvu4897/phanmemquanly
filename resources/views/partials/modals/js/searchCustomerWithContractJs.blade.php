$scope.searchCustomer = {
    name: "",
    code: "",
    tax_code: "",
};

var searchCustomerTable;

$scope.submitSearchCustomer = function () {
    if (!searchCustomerTable) {
        searchCustomerTable = $('#search-customer-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('searchCustomerWithContract') !!}",
				data: function (d) {
                    d.name = $scope.searchCustomer.name;
                    d.code = $scope.searchCustomer.code;
                    d.tax_code = $scope.searchCustomer.tax_code;
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                {data: 'code'},
                {data: 'fullname'},
                {data: 'tax_code'},
            ],
        });
    } else searchCustomerTable.draw();
};

$scope.resetSearchCustomer = function() {
    $scope.searchCustomer = {
        name: "",
        code: "",
        tax_code: "",
    };
    $scope.submitSearchCustomer();
}

$('#search-customer-table tbody').on('click', 'tr', function () {
    var customer = searchCustomerTable.row( this ).data();
    if (!customer) return;
    $scope.setCustomer(jsonCopy(customer));
    $("#searchCustomer").modal('hide');
});

$scope.addCustomer = function() {
    $("#searchCustomer").modal('show');
    $scope.resetSearchCustomer();
}
