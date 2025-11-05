{{--<script>--}}
$scope.shipping_methods = SHIPPING_METHODS;
$scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
$scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
$scope.loading = {};
$scope.getFileName = getFileName;

$scope.openRecommendPriceModal = (product) => {
    $('#recommend_price').modal('show');
    $scope.recommend_prices = product.recommend_prices;
}

$scope.tabs = {
    'hang_hoa': ['products', 'promotions', 'product_guarantees'],
    'giao_hang': ['deliveries', 'payments'],
    'giao_hang_nhanh': ['fast_deliveries'],
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key_error in $scope.errors) {
        for (let key_check in $scope.tabs[tab]) {
            if (key_error.startsWith($scope.tabs[tab][key_check])) return true;
        }
    }
    return false;
}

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

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                if (response.data.brand.id != $scope.form.inland_order_summary_new.brand_id) {
                    toastr.warning('Hàng hóa không cùng thương hiệu!');
                    return false;
                }
                $scope.form.addPromotion(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

$(document).on('change', '.fast_delivery_attachments', function (e) {
    let index = $(this).data('index');
    let parentIndex = $(this).data('parent_index');
    let filename = e.target.files[0].name;
    $scope.form.fast_deliveries[parentIndex].customers[index]._file_name = filename;
    $scope.$apply();
})

$scope.showListProducts = function(delivery) {
    $scope.delivery_list_products = delivery.products;
    $('#delivery_list_products').modal('show');
    $scope.$applyAsync();
}

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$(document).on('change', '#attachments-chooser', function(e) {
    Array.from(this.files).forEach(file => {
        let item = $scope.addFile();
		let index = $scope.addition_attachments.length - 1;
        setTimeout(() => {
            let e = document.getElementById(`document${index}`);
            let dataTransfer = new DataTransfer()
            dataTransfer.items.add(file)
            e.files = dataTransfer.files
            $(e).trigger('change');
        })
    });
    $scope.$apply();
})

{{-- $scope.changeSupplier = function(supplier_id) {
    sendRequest({
        type: 'GET',
        url: `/admin/suppliers/getBuyer`,
        data: {
            'supplier_id': $scope.form.supplier_id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.buyer = response.data;
                $scope.form.priceOfProducts();
                $scope.$apply();
            }
        }
    }, $scope);

}; --}}
