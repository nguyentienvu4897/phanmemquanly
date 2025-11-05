{{--<script>--}}
    var searchProductCustomerTable;
    var searchProductEquivalentTable;


    $scope.searchProductEquivalent = function (options = {}) {
        $("#searchProductEquivalent").modal('show');
        $scope.searchProductEquivalentOptions = options;
        $scope.searchProductOptions = options;
        $scope.resetSearchCustomerProduct();
        if (Object.keys($scope.searchProductEquivalentOptions).length > 0) {
            $scope.submitCustomerSearch();
        }
    };


    $scope.searchProductCustomer = function (options = {}) {
        $("#searchServiceProduct").modal('show');
        $scope.searchProductOptions = options;
        $scope.searchProductEquivalentOptions = options;
        $scope.resetSearchCustomerProduct();
        if (Object.keys($scope.searchProductOptions).length > 0) {
            $scope.submitCustomerSearch();
        }
    };

    $scope.submitCustomerSearch = function () {
        if (!searchProductCustomerTable) {
            searchProductCustomerTable = $('#search-service-product-table').DataTable({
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
                        d.product_cates = $scope.search.product_cates;
                        d.scope_id = $scope.search.scope_id;
                        d.chapter_id = $scope.search.chapter_id;
                        d.job_group_id = $scope.search.job_group_id;
                        d.job_cluster_id = $scope.search.job_cluster_id;
                        d.group_id_use = $scope.search.group_id_use;
                        d.product_id_use = $scope.search.product_id_use;
                        d.vehicle_manufact_id = $scope.search.vehicle_manufact_id;
                        d.vehicle_brand_id = $scope.search.vehicle_brand_id;
                        d.vehicle_model_id = $scope.search.vehicle_model_id;
                        d.vehicle_life_id = $scope.search.vehicle_life_id;
                        d.warehouse_id = $scope.search.warehouse_id;
                        d.price_type = 1;
                        Object.keys($scope.searchProductOptions).forEach((key) => {
                            d[key] = $scope.searchProductOptions[key];
                        })
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, className: "text-center", title: 'STT'},
                    {data: 'avatar', orderable: false, className: "text-center product-fancy", title: 'Ảnh'},
                    {data: 'product_name', className: "product-name", orderable: false},
                    {data: 'model_name'},
                    {data: 'code', orderable: false},
                    {data: 'price', orderable: false},
                    {data: 'sale_max_percent', orderable: false},
                    {data: 'in_stock', orderable: false},
                    {
                        data: 'note',
                        orderable: false,
                        render: function (data) {
                            return `<span class="text-danger">${data || ''}</span>`;
                        }
                    },
                ],
            });
        }

        if (!searchProductEquivalentTable) {
            searchProductEquivalentTable = $('#search-product-equivalent-table').DataTable({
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
                        d.product_cates = $scope.search.product_cates;
                        d.scope_id = $scope.search.scope_id;
                        d.chapter_id = $scope.search.chapter_id;
                        d.job_group_id = $scope.search.job_group_id;
                        d.job_cluster_id = $scope.search.job_cluster_id;
                        d.group_id_use = $scope.search.group_id_use;
                        d.product_id_use = $scope.search.product_id_use;
                        d.vehicle_manufact_id = $scope.search.vehicle_manufact_id;
                        d.vehicle_brand_id = $scope.search.vehicle_brand_id;
                        d.vehicle_model_id = $scope.search.vehicle_model_id;
                        d.vehicle_life_id = $scope.search.vehicle_life_id;
                        d.warehouse_id = $scope.search.warehouse_id;
                        d.price_type = 1;
                        Object.keys($scope.searchProductEquivalentOptions).forEach((key) => {
                            d[key] = $scope.searchProductEquivalentOptions[key];
                        })
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, className: "text-center"},
                    {data: 'avatar', orderable: false, className: "text-center product-fancy"},
                    {data: 'product_name', className: "product-name", orderable: false},
                    {data: 'model_name'},
                    {data: 'code', orderable: false},
                    {data: 'price', orderable: false},
                    {data: 'sale_max_percent', orderable: false},
                    {data: 'in_stock', orderable: false},
                    {
                        data: 'note',
                        orderable: false,
                        render: function (data) {
                            return `<span class="text-danger">${data || ''}</span>`;
                        }
                    },
                ],
            });
        }

        if (searchProductCustomerTable) {
            searchProductCustomerTable.draw();
        }

        if (searchProductEquivalentTable) {
            searchProductEquivalentTable.draw();
        }
    };

    $scope.resetSearchCustomerProduct = function () {
        $scope.search = {
            "name": "",
            "model": "",
            "product_type": "",
            "product_cate": "",
            "product_cates": [],
            "brand_id": "",
            "group_id": "",
            "origin_id": "",
            "manufacture_id": "",
            scope_id: "",
            chapter_id: "",
            job_group_id: "",
            job_cluster_id: ""
        };
        setTimeout(() => {
            $('.select2-in-modal').trigger('change');
            $('.select2-model-in-modal').val('').trigger('change');
        })
        $scope.submitCustomerSearch();
    }


    $('#search-product-equivalent-table tbody').on('click', '.product-name', function () {
        var product = searchProductEquivalentTable.row($(this).closest('tr')).data();
        if (!product) return;
        $scope.addProductEquiValent(product);
    });

    $('#search-service-product-table tbody').on('click', '.product-name', function () {
        var product = searchProductCustomerTable.row($(this).closest('tr')).data();
        if (!product) return;
        $scope.addServiceProduct(product);
    });

    $(document).on('focusin', '.product-fancy', function () {
        $("a.fancybox", this).fancybox();
    })

    let popOverSettings1 = {
        placement: 'right',
        container: 'body',
        html: true,
        selector: '.product_name',
        trigger: 'hover',
        content: function () {
            return $(this).next('.product-attributes').html();
        }
    }

    $('body').popover(popOverSettings1);

@include('products.productClassifyJs')
