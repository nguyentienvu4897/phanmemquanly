{{--<script>--}}
    $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
    $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
    $scope.origins = @json(\App\Model\Product\Origin::getForSelect());
    $scope.groups = @json(\App\Model\Product\Group::getForSelect());
    $scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
    $scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::getForSelect());
    $scope.vehicleBrands = @json(\App\Model\Common\VehicleBrand::getForSelect());
    $scope.vehicleModels = @json(\App\Model\Common\VehicleModel::getForSelect());
    $scope.vehicleLifes = @json(\App\Model\Common\VehicleLife::getForSelect());

    $scope.cates = cates;
    $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

    $scope.search = {
        name: "",
        model: "",
        product_type: "",
        product_cate: "",
        product_cates: [],
        brand_id: "",
        group_id: "",
        origin_id: "",
        manufacture_id: "",
        scope_id: "",
        chapter_id: "",
        job_group_id: "",
        job_cluster_id: "",
        group_id_use: "",
        product_id_use: "",
        vehicle_manufact_id: "",
        vehicle_brand_id: "",
        vehicle_model_id: "",
        vehicle_life_id: "",
    };

    var searchProductTable;

    $scope.searchProduct = function(options = {}, searchDisabled = {}) {

        $("#searchProduct").modal('show');
        $scope.searchProductOptions = options;
        $scope.searchDisabled = searchDisabled;
        $scope.resetSearchProduct();
        if (Object.keys($scope.searchProductOptions).length > 0) {
            $scope.submitSearch();
        }
    };

    $scope.submitSearch = function() {
        if (!searchProductTable) {
            let columns = [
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
                    render: function(data) {
                        return `<span class="text-danger">${data || ''}</span>`;
                    }
                }
            ];
            if ($scope.has_checkbox_all) {
                columns.splice(0, 0, {data: 'checkbox-id', orderable: false, className: 'text-center'})
            }
            searchProductTable = $('#search-product-table').DataTable({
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
                        d.check_in_stock = $scope.search.check_in_stock;
                        if ($scope.has_checkbox_all) {
                            d.product_checked_ids = $scope.getProductChecked();
                        }
                        Object.keys($scope.searchProductOptions).forEach((key) => {
                            d[key] = $scope.searchProductOptions[key];
                        })
                    }
                },
                language: i18nDataTable,
                columns: columns
            });
        } else {
            searchProductTable.draw();
        }
    };

    $scope.resetSearchProduct = function() {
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

    $('#search-product-table tbody').on('click', '.pick_id', function () {
        let id = $(this).data('id');
        let product = searchProductTable.row( $("#pick_" + id).closest('tr') ).data();
        if (!product) return;
        if ($("#pick_" + id).is(':checked')) {
            $scope.addProduct(product);
        } else {
            $scope.removeProduct(product);
        }
    });

    $scope.pickAllRows = () => {
        $('.pick_id').each (function () {
            let id = $(this).data('id');
            let product = searchProductTable.row( $("#pick_" + id).closest('tr') ).data();
            if (!product) return;
            $("#pick_" + id).prop('checked', true)
            $scope.addProduct(product);
        })
    }

    $scope.removeAllRows = () => {
        $('.pick_id').each(function () {
            let id = $(this).data('id');
            let product = searchProductTable.row( $("#pick_" + id).closest('tr') ).data();
            if (!product) return false;
            $("#pick_" + id).prop('checked', false);
            $scope.removeProduct(product);
        })
    }

@include('products.productClassifyJs')
