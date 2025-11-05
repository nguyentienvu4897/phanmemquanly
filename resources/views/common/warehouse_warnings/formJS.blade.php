{{--   <script>--}}

$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.origins = @json(\App\Model\Product\Origin::getForSelect());
$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
$scope.barcodes =  @json(\App\Model\Product\Barcode::getForSelect());
$scope.cates = cates;

$scope.availableGroup = function(obj) {
    if (!obj) return false;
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

$('#search-product-table1 tbody').on('click', 'tr', function () {
    var product = searchProductTable1.row($(this)).data();
    if (!product) return;
    $scope.addProduct(product);
});

$('#search-product-table2 tbody').on('click', 'tr', function () {
    var product = searchProductTable2.row($(this)).data();
    if (!product) return;
    $scope.addProductReplacements(product);
});

$scope.resetSearchProduct = function() {
    $scope.search = {
        "name": "",
        "model": "",
        "product_type": "",
        "product_id": "",
        "product_cate": "",
        "product_cates": [],
        "brand_id": "",
        "group_id": "",
        "origin_id": "",
        "manufacture_id": "",
        scope_id: "",
        chapter_id: "",
        job_group_id: "",
        job_cluster_id: "",
        is_liquidation_product: "",
        is_service_quotation: false
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
        $('.select2-model-in-modal').val('').trigger('change');
    })
    $scope.submitSearch();
}

var searchProductTable1;

var searchProductTable2;

$scope.chooseProduct = function(type) {
    $("#searchProduct1").modal('show');
    $scope.resetSearchProduct();
};

$scope.chooseProducts = function () {
    $scope.product_ids  = [];
    console.log(123);

    var rows_selected = searchProductTable1.column(0).checkboxes.selected();

    $.each(rows_selected, function (index, rowId) {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${rowId}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProducts(response.data);
                }
            }
        }, $scope);

        $scope.product_ids.push(rowId);
    });

    if(! $scope.product_ids.length) {
        toastr.warning('Chưa chọn hàng hoá');

        return;
    }
    $("#searchProduct1").modal('hide');
    searchProductTable1.column(0).checkboxes.deselectAll();

    toastr.success('Thêm thành công');

    $("#searchProduct1").modal('hide');
}



$scope.submitSearch = function() {
    if (!searchProductTable1) {
        let columns;
        columns = [
            {data: 'price', orderable: false, title: "Giá niêm yết"},
            {data: 'time_guarantee', orderable: false, title: "Bảo hành"},
            {data: 'vat_percent', orderable: false, title: "VAT(%)"},
            {data: 'sale_max_percent', orderable: false, title: "Định mức đàm phán giá (%)"}
        ];
        searchProductTable1 = $('#search-product-table1').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('searchProductStockBuyer') !!}",
				data: function (d) {
					d.name = $scope.search.name;
					d.is_service_quotation = $scope.search.is_service_quotation;
                    d.code = $scope.search.code;
                    d.model = $scope.search.model;
                    d.product_id = $scope.search.product_id;
                    d.product_type = $scope.search.product_type;
                    d.product_types = $scope.search.product_types;
                    d.brand_id = $scope.search.brand_id;
                    d.brand_ids = $scope.search.brand_ids;
                    d.group_id = $scope.search.group_id;
                    d.origin_id = $scope.search.origin_id;
                    d.manufacture_id = $scope.search.manufacture_id;
                    d.manufacture_ids = $scope.search.manufacture_ids;
                    d.product_cate = $scope.search.product_cate;
                    d.product_cates = $scope.search.product_cates;
                    d.scope_id = $scope.search.scope_id;
                    d.chapter_id = $scope.search.chapter_id;
                    d.job_group_id = $scope.search.job_group_id;
                    d.job_cluster_id = $scope.search.job_cluster_id;
                    d.price_type = 1;
                    d.group_id_use = $scope.search.group_id_use;
                    d.product_id_use = $scope.search.product_id_use;
                    d.vehicle_manufact_id = $scope.search.vehicle_manufact_id;
                    d.vehicle_brand_id = $scope.search.vehicle_brand_id;
                    d.vehicle_model_id = $scope.search.vehicle_model_id;
                    d.vehicle_life_id = $scope.search.vehicle_life_id;
                    d.check_in_stock = $scope.search.check_in_stock;
                    d.productIds = $scope.productIds;

                    d.is_liquidation_product = false;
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
                {data: 'id', orderable: false},
                {data: 'avatar', orderable: false, className: "text-center product-fancy", title: "Ảnh"},
                {data: 'product_cate', orderable: false, title: "Loại hàng hóa"},
                {data: 'product_name', className: "product-name", orderable: false, title: "Tên hàng hóa"},
                {data: 'model_name', title: "Model"},
                {data: 'code', orderable: false, title: "Mã hàng"},
                ...columns,
				{data: 'in_stock', orderable: false, className: "col-stock", title: "SL tồn có thể bán"},
                {data: 'in_stock_km', orderable: false,className: "col-stock", title: "SL KM có thể xuất"},
                {
                    data: 'note',
					title: "Ghi chú",
                    orderable: false,
                    render: function(data) {
                        return `<span class="text-danger">${data || ''}</span>`;
                    }
                },
                {data: 'product_type', orderable: false, title: "Tính chất hàng hóa"},
            ],
        });
    } else {
        searchProductTable1.draw();
    }
};

$scope.addProductReplacements = function (product) {
    let exist = $scope.form.productReplacements.find(val => val.product_id == product.id);
    if (exist) toastr.warning('Vật tư thay thế đã được chọn!');
    else {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProductReplacements(response.data);
                    console.log(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }
}

$scope.addProduct = function (product) {
    let exist = $scope.form.products.find(val => val.product_id == product.id);

    if($scope.form.type == 2) {
        let check = $scope.form.productType2.find(val => val.id == product.id);
        if(check) {
            toastr.warning('Thiết bị này đã có trong lỗi chưa rõ nguyên nhân!');
            return;
        }
    }

    if (exist) toastr.warning('Thiết bị đã được chọn!');
    else {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProducts(response.data);
                    console.log(response.data);
                    toastr.success('Thêm thành công');
                    $scope.$apply();
                    console.log( $scope.form.products);
                    console.log( $scope.form.productReplacements);
                }
            }
        }, $scope);
    }
}
