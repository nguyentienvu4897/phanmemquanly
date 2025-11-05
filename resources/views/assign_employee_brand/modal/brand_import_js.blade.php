{{--<script>--}}
var searchProductTable;
let current_quotation;


$('#search-product-table').on('click', '.product-name', function () {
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

var searchCustomerExtendProduct;

$scope.searchExtendBrand = function() {
    if (!searchCustomerExtendProduct) {
        let columns;
        searchCustomerExtendProduct = $('#search-extend-product-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('customerManager.getListExtendProductsOfCustomer') !!}",
				data: function (d) {
					d.customer_id = $scope.form.customer_id;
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
                {data: 'name',orderable: false, className: "product-name", title: "Tên thiết bị"},
                {data: 'product_code',orderable: false, title: "Mã hàng hóa"},
                {data: 'model_name',orderable: false, title: "Model"},
                {data: 'brand', orderable: false, title: "Thương hiệu"},
                {data: 'supplier_name',orderable: false, title: "Nhà cung cấp"},
                {data: 'quantity', title: "Số lượng"},
                {data: 'serial_names',orderable: false, title: "Serial"},
                {data: 'type_text',orderable: false, title: "Loại trang thiết bị"},
            ],
        });
    } else {
        searchCustomerExtendProduct.draw();
    }
}
$scope.addListBrand = function() {
    $("#searchExtendBrand").modal('show');
};

// chọn tất cả bản ghi trên danh sách hồ sơ hàng hóa muốn đồng bộ
$scope.$watch('form_detail.checkAllProduct', function () {
    if($scope.form_detail.brands) {
        if($scope.form_detail.checkAllProduct) {
            $scope.form_detail.brands = $scope.form_detail.brands.map(val => {
                return {...val, checked: true}
            });
        } else {
            $scope.form_detail.brands = $scope.form_detail.brands.map(val => {
                return {...val, checked: false}
            });
        }
    }
})

$scope.chooseExtendBrand = function() {
    $scope.product_ids  = [];

    rows_selected = searchCustomerExtendProduct.column(0).checkboxes.selected();

    $.each(rows_selected, function (index, rowId) {
        sendRequest({
            type: 'GET',
            url: "{!! route('customerManager.getListExtendProductsOfCustomer') !!}",
            data: {
                customer_id : $scope.form.customer_id,
                product_id : rowId,
                type : 'response'
            },
            success: function(response) {
                if (response.success) {
                    let product = response.data;
                    let exist_products = $scope.form.extend_products.filter(val=> val.product_id == product.product_id);
                    if (product.qty > exist_products.length && product.qty >= product.serials.length) {
                        $scope.form.addExtendProduct(product);
                        toastr.success('Thêm thiết bị thành công');
                    }
                    else if (product.serials.length > product.qty) {
                        toastr.warning('Thêm số lượng cho thiết bị');
                    } else {
                        toastr.warning('Thiết bị đã chọn quá số lượng');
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
    $("#searchExtendBrand").modal('hide');
}
