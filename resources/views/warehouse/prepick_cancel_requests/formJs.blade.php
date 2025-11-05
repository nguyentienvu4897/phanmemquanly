$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.customer_id) {
        form.products.forEach(val => {
            val.prepick_qty = 0;
        })
    } else {
        sendRequest({
            type: 'POST',
            url: "{{ route('warehouseInfo.stockOfProducts') }}",
            data: {
                employee_id: form.created_by || DEFAULT_USER.id,
                customer_id: form.customer_id,
                products: form.products.map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id
                }))
            },
            success: function(response) {
                if (response.success) {
                    form.updateStock(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
}

$scope.search = {
    name: "",
    code: "",
};

var searchProductTable;

$scope.searchProduct = function() {
    $("#searchProduct").modal('show');
    $scope.resetSearchProduct();
};

$scope.submitSearch = function() {
    if (!searchProductTable) {
        searchProductTable = $('#search-product-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('prepickCancelRequest.searchProduct') !!}",
				data: function (d) {
                    d.warehouse_id = $scope.form.warehouse_id;
                    d.customer_id = $scope.form.customer_id;
					d.name = $scope.search.name;
                    d.code = $scope.search.code;
                }
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                {data: 'avatar', orderable: false, className: "text-center"},
                {data: 'product_name', className: "product-name", orderable: false},
                {
                    data: 'model',
                    orderable: false,
                    render: function(data) {
                        return data ? data.name : 'Chưa xác định';
                    }
                },
                {data: 'code', orderable: false},
                {data: 'unit', orderable: false},
                {data: 'prepick_qty', orderable: false},
            ],
        });
    } else searchProductTable.draw();
};

$scope.resetSearchProduct = function() {
    $scope.search = {
        "name": "",
        "code": "",
    };
    $scope.submitSearch();
}

$('#search-product-table tbody').on('click', '.product-name', function () {
    var product = searchProductTable.row( $(this).closest('tr') ).data();
    if (!product) return;
    $scope.addProduct(product);
});

$(document).on('focusin', '.product-fancy', function() {
    $("a.fancybox", this).fancybox();
})

let popOverSettings = {
    placement: 'right',
    container: 'body',
    html: true,
    selector: '.product_name',
    trigger: 'hover',
    content: function () {
        return $(this).next('.product-attributes').html();
    }
}

$('body').popover(popOverSettings);

$scope.addProduct = function(product) {
    if ($scope.form.products.find(val => val.product_id == product.id)) {
        toastr.warning('Hàng hóa đã được chọn');
        return;
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        data: {
            query_stock: 1,
            employee_id: {{Auth::user()->id}},
            customer_id: $scope.form.customer_id,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};
