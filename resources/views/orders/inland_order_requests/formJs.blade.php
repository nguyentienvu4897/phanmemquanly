$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.suppliers = @json($suppliers);
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.getFileName = getFileName;

$scope.brands =  @json($brands);
$scope.manufactures = @json($manufactures);
$scope.origins =  @json($origins);
$scope.groups =  @json($groups);
$scope.models =  @json($models);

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
    supplier: ""
};

var searchProductTable;

$scope.searchProduct = function() {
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
                    d.manufacture_id = $scope.search.manufacture_id;
                    d.product_cate = $scope.search.product_cate;
                    d.scope_id = $scope.search.scope_id;
                    d.chapter_id = $scope.search.chapter_id;
                    d.job_group_id = $scope.search.job_group_id;
                    d.job_cluster_id = $scope.search.job_cluster_id;
                    d.supplier = $scope.search.supplier;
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
                    data: 'group',
                    orderable: false,
                    render: function(data) {
                        return data.name;
                    }
                },
                {data: 'note'},
            ],
        });
    } else searchProductTable.draw();
};

$scope.addProduct = function (product) {
    let exist = $scope.form.products.find(val => val.product_id == product.id);
    if (exist) toastr.warning('Hàng hóa đã được chọn!');
    else {
        let data = {
            query_stock: 1,
            employee_id: {{Auth::user()->id}},
        };
        if ($scope.form.stock_query) {
            let query = $scope.form.stock_query.split("-");
            data[query[0]] = query[1];
        }
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            data: data,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProduct(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }
}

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
        supplier: ""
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
@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.searchEmployeeJs')

$scope.setCurrent = function(customer) {
    $scope.current_customer = customer;
}

$scope.setCustomer = function(customer) {
    $scope.current_customer.customer_name = customer.fullname;
    $scope.current_customer.customer_id = customer.id;
    $scope.current_customer.customer_code = customer.code;
}

$scope.$on('employeeApprove', function(event, data) {
    if (data.type == 'Duyệt yêu cầu đặt hàng ngoài') $scope.form.department_approver = data;
    else $scope.form.approver = data;
});

var searchEmployeeType = 'Kiểm soát yêu cầu đặt hàng ngoài';
var searchEmployeeLevel = 1;

$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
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
