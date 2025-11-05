$scope.loading = {};

$scope.hideCreateCustomer = true;
$scope.ignoreCustomerRegister = true;
@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchCustomerJs')

$scope.setCustomer = function(customer) {
	if ($scope.form.checkCustomerExist(customer)) return toastr.warning('Khách hàng đã được chọn');
    $scope.currentCustomer.customer = customer;
	$scope.currentCustomer.customer_id = customer.id;
}

$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.origins = @json(\App\Model\Product\Origin::getForSelect());
$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
$scope.barcodes =  @json(\App\Model\Product\Barcode::getForSelect());

$scope.cates = cates;
$scope.search = {
    name: "",
    code: "",
    model: "",
    product_type: "",
    product_cate: "",
    brand_id: "",
    group_id: "",
    origin_id: "",
    scope_id: "",
    chapter_id: "",
    job_group_id: "",
    job_cluster_id: "",
    barcode: ""
};

var searchProductTable;

$scope.searchProduct = function() {
    if (!$scope.form.manufacture_id) return;
    $("#searchProduct").modal('show');
    $scope.resetSearchProduct();
};

$scope.submitSearch = function() {
    if (!searchProductTable) {
        searchProductTable = $('#search-product-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "{!! route('searchProduct') !!}",
                data: function (d) {
                    d.name = $scope.search.name;
                    d.code = $scope.search.code;
                    d.model = $scope.search.model;
                    d.product_type = $scope.search.product_type;
                    d.brand_id = $scope.search.brand_id;
                    d.group_id = $scope.search.group_id;
                    d.origin_id = $scope.search.origin_id;
                    d.manufacture_id = $scope.form.manufacture_id;
                    d.product_cate = $scope.search.product_cate;
                    d.scope_id = $scope.search.scope_id;
                    d.chapter_id = $scope.search.chapter_id;
                    d.job_group_id = $scope.search.job_group_id;
                    d.job_cluster_id = $scope.search.job_cluster_id;
                    d.barcode = $scope.search.barcode;
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                {data: 'name', className: "product-name"},
                {
                    data: 'manufacture',
                    orderable: false,
                    render: function(data) {
                        return data.name;
                    }
                },
                {
                    data: 'model',
                    orderable: false,
                    render: function(data) {
                        return data.name;
                    }
                },
                {data: 'code'},
                {
                    data: 'all_barcodes',
                    orderable: false,
                },
                {
                    data: 'group',
                    orderable: false,
                    render: function(data) {
                        return data.name;
                    }
                },
                {data: 'note'},
                {
                    data: 'product_cate',
                    orderable: false,
                },
            ],
        });
    } else searchProductTable.draw();
};

$scope.resetSearchProduct = function() {
    $scope.search = {
        name: "",
        code: "",
        model: "",
        product_type: "",
        product_cate: "",
        brand_id: "",
        group_id: "",
        origin_id: "",
        scope_id: "",
        chapter_id: "",
        job_group_id: "",
        job_cluster_id: "",
        barcode: ""
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
        $('.select2-model-in-modal').val('').trigger('change');
    })
    $scope.submitSearch();
}

$('#search-product-table tbody').on('click', 'tr', function () {
    var product = searchProductTable.row($(this)).data();
    if (!product) return;
    $scope.addProduct(product);
});

$(document).on('focusin', '.product-fancy', function() {
    $("a.fancybox", this).fancybox();
})

let groupClassify =  @json(\App\Model\Product\ProductGroupClassify::getForSelect());
$scope.availableGroup = function(obj) {
    if (!obj.scope_id && !obj.chapter_id && !obj.job_group_id && !obj.job_cluster_id) return $scope.groups;
    let classify = groupClassify;
    if (obj.scope_id) {
        classify = classify.filter(val => val.scope_id == obj.scope_id);
    }
    if (obj.chapter_id) {
        classify = classify.filter(val => val.chapter_id == obj.chapter_id);
    }
    if (obj.job_group_id) {
        classify = classify.filter(val => val.job_group_id == obj.job_group_id);
    }
    if (obj.job_cluster_id) {
        classify = classify.filter(val => val.job_cluster_id == obj.job_cluster_id);
    }
    let group_ids = classify.map(val => val.group_id);
    return $scope.groups.filter(val => arrayInclude(group_ids, val.id));
}

@include('products.productClassifyJs')

$scope.setCurrentCustomer = function(c) {
	$scope.currentCustomer = c;
}

$scope.addProduct = function(product) {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                $scope.currentCustomer.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};
