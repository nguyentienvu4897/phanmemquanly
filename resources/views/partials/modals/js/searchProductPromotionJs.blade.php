$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.cates = cates;

$scope.searchProductQuery = {
    "name": "",
    "model": "",
    "product_type": "",
    "brand_id": "",
    "group_id": "",
    "origin_id": "",
    "manufacture_id": "",
    "product_cate": "",
};

var searchProductTable;

$scope.searchProduct = function() {
    $("#searchProduct").modal('show');
        $scope.searchProductQuery = {
        "name": "",
        "model": "",
        "product_type": "",
        "brand_id": "",
        "group_id": "",
        "origin_id": "",
        "manufacture_id": "",
        "product_cate": "",
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
        $('.select2-model-in-modal').val('').trigger('change');
    })
    $scope.submitSearch();
};

$scope.submitSearch = function() {
    if (!searchProductTable) {
        searchProductTable = $('#search-product-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('searchProduct') !!}",
				data: function (d) {
					d.name = $scope.searchProductQuery.name;
                    d.code = $scope.searchProductQuery.code;
                    d.model = $scope.searchProductQuery.model;
                    d.product_type = $scope.searchProductQuery.product_type;
                    d.brand_id = $scope.searchProductQuery.brand_id;
                    d.group_id = $scope.searchProductQuery.group_id;
                    d.origin_id = $scope.searchProductQuery.origin_id;
                    d.manufacture_id = $scope.searchProductQuery.manufacture_id;
                    d.product_cate = $scope.searchProductQuery.product_cate;
                    d.promotion = 1;
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                {data: 'avatar', orderable: false, className: "text-center product-fancy"},
                {data: 'product_name', className: "product-name"},
                {
                    data: 'model',
                    render: function(data) {
                        return data ? data.name : 'Chưa xác định';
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
                {data: 'product_cate'},
            ],
        });
    } else searchProductTable.draw();
};

$('#search-product-table tbody').on('click', '.product-name', function () {
    var product = searchProductTable.row( $(this).closest('tr') ).data();
    if (!product) return;
    $scope.selectRowProduct(product);
});

$scope.selectRowProduct = function(product) {
    $scope.addPromotion(product);
    $scope.$applyAsync();
};

$scope.resetSearchProduct = function() {
    $scope.searchProductQuery = {
        "name": "",
        "model": "",
        "product_type": "",
        "product_cate": "",
        "brand_id": "",
        "category_id": "",
        "group_id": "",
        "origin_id": "",
        "manufacture_id": "",
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
        $('.select2-model-in-modal').val('').trigger('change');
    })
    $scope.submitSearch();
}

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
