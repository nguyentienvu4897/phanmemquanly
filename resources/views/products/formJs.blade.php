{{--<script>--}}
    $scope.unittechs = @json(\ App\Model\Product\Unittech::select(['id', 'name'])->get());
    $scope.errors = null;
    $scope.cates = cates;
    console.log($scope.cates);
    $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
    $scope.loading = {};
    $scope.suppliers = @json($suppliers);
    $scope.arrayInclude = arrayInclude;
    $scope.getNamePrice = getNamePrice;
    $scope.productsUse = @json(isset($product) ? $product->productsUse : []);
    @include('products.productClassifyJs')
    @include('partials.sale.barcodes.createBarcodeJs')

    var galleries_options = {
        url: "{{ route('uploadProductImg') }}",
        headers: {
            'X-CSRF-TOKEN': '{!! csrf_token() !!}'
        },
        autoProcessQueue: true,
        uploadMultiple: true,
        parallelUploads: 5,
        maxFilesize: 5,
        acceptedFiles: ".jpeg,.jpg,.png",
        dictFileTooBig: 'Image is bigger than 5MB',
        addRemoveLinks: true,
        previewsContainer: null,
        hiddenInputContainer: "body",
        success: function (file, res) {
            if (res.success) {
                var url = res.data.pop();
                file.url = url;
                this.removeAllFiles();
                $scope.product.galleries.push(url);
                $scope.$apply();
            }
        }
    }
    $("div#galleries").dropzone(galleries_options);

    $(document).on('change', "#upload-avatar", function () {
        if (this.files && this.files[0]) {
            var url = "{{ route('uploadProductImg') }}";
            var data = new FormData();
            data.append('_token', "{{ csrf_token() }}");
            data.append('file[]', this.files[0]);
            $scope.image_loading = true;
            $.ajax({
                url: url,
                dataType: 'text',
                cache: false,
                contentType: false,
                processData: false,
                data: data,
                type: 'post',
                success: function (res) {
                    res = JSON.parse(res);
                    if (res.success) {
                        $scope.product.avatar = res.data.pop();
                        $scope.image_loading = false;
                        $scope.$apply();
                    }
                }
            });
        }
    })

    $scope.deleteImg = function (name) {
        $.ajax({
            type: 'POST',
            url: "{{ route('deleteImg') }}",
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            data: {
                img: name
            },
            success: function (response) {
                if (response.success) {
                    $scope.product.galleries = $scope.product.galleries.filter(function (img) {
                        return img != name
                    });
                    $scope.$apply();
                }
            }
        });
    }

    @include('partials.modals.js.searchProductJs')

        $scope.searchProductUse = function () {
        $scope.searchProductType = 'addProductsUse';
        $scope.searchProduct({group_ids: $scope.product.group_ids_use});
    }

    $scope.showModalSearchProduct = function (searchProductType) {
        $scope.searchProductType = searchProductType;
        $scope.searchProduct();
    }

    $scope.addProduct = function (product) {
        if ($scope.searchProductType == 'addAccessory' && $scope.product.accessoryExist(product)) return toastr.warning('Hàng hóa đã có trong công thức');
        if ($scope.searchProductType == 'addInstallAccessory' && $scope.product.installAccessoryExist(product)) return toastr.warning('Vật tư đã tồn tại');
        if ($scope.searchProductType == 'addRecipe' && $scope.product.recipeExist(product)) return toastr.warning('Hàng hóa đã có trong danh sách');
        if ($scope.searchProductType == 'addRepairAccessory' && $scope.product.repairAccessoryExist(product)) return toastr.warning('Vật tư đã tồn tại');
        if ($scope.product.id == product.id) return toastr.warning('Hàng hóa không thể chứa chính nó');
        if ($scope.searchProductType == 'addProductsUse' && $scope.product.productUseExist(product)) return toastr.warning('Máy đã tồn tại');
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function (response) {
                if (response.success) {
                    $scope.product[$scope.searchProductType](response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    };

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index').split('-');
        let filename = e.target.files[0].name;
        $scope.product.tech_attachments[index[0]].addition_attachments[index[1]].name = filename;
        $scope.$apply();
    })

    $scope.notShowingOptions = {
        supplies: [
            'accessories',
            'repair_accessories',
            'install_accessories',
            'recipe_products',
            'standard_accessories'
        ],
        product_tooth_and_accessories: [
            'accessories',
            'repair_accessories',
            'install_accessories',
            'recipe_products',
            'standard_accessories'
        ],
        product_dental_equipment_and_accessories: [
            'accessories',
            'repair_accessories',
            'install_accessories',
            'recipe_products',
            'standard_accessories'
        ],
        accessories: [
            'accessories',
            'repair_accessories',
            'install_accessories',
            'recipe_products',
            'standard_accessories'
        ],
        automotive_parts: [
            'accessories',
            'repair_accessories',
            'install_accessories',
            'recipe_products',
            'standard_accessories'
        ]
    };
    $scope.hideDiv = function (option) {
        let product_type = $scope.product.product_type;
        let options = $scope.notShowingOptions[product_type];
        if (options && options.indexOf(option) !== -1) {
            return true;
        } else {
            return false;
        }
    }

    $scope.groups = @json($groups);

    let vehicleManufacts =  @json(\App\Model\Common\VehicleManufact::getForSelect());
    let vehicleBrands =  @json(\App\Model\Common\VehicleBrand::getForSelect());
    let vehicleModels =  @json(\App\Model\Common\VehicleModel::getForSelect());
    let vehicleLifes =  @json(\App\Model\Common\VehicleLife::getForSelect());

    $scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::getForSelect());
    $scope.vehicleBrands = @json(\App\Model\Common\VehicleBrand::getForSelect());
    $scope.vehicleModels = @json(\App\Model\Common\VehicleModel::getForSelect());
    $scope.vehicleLifes = @json(\App\Model\Common\VehicleLife::getForSelect());

    $scope.changeVehicleManufact = function () {
        if ($scope.product.vehicle_manufact_ids && $scope.product.vehicle_manufact_ids.length) {

            $scope.vehicleBrandsAvaiable = vehicleBrands.filter(v => arrayInclude($scope.product.vehicle_manufact_ids, v.vehicle_manufact_id));

        } else {
            $scope.vehicleBrandsAvaiable = null;
        }

        $scope.$applyAsync();
    }

    $scope.changeVehicleManufact();

    $scope.changeVehicleBrand = function () {
        if ($scope.product.vehicle_brand_ids && $scope.product.vehicle_brand_ids.length) {
            $scope.vehicleModelsAvaiable = vehicleModels.filter(v => arrayInclude($scope.product.vehicle_brand_ids, v.vehicle_brand_id))
        } else {
            $scope.vehicleModelsAvaiable = vehicleModels.filter(v => !$scope.product.vehicle_manufact_ids?.length || arrayInclude($scope.product.vehicle_manufact_ids, v.vehicle_manufact_id))
        }

        $scope.$applyAsync();
    }
    $scope.changeVehicleBrand();


    // biến lấy vehicle_models product hiện tại
    $scope.vehicleModelsCurrent = $scope.product.vehicle_models;
    // event change của select model xe
    $scope.changeVehicleModel = function () {
        // mỗi lần change lấy biến này gắn lại vào $scope.product.vehicle_models
        $scope.vehicleModels2Avaiable = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_model_ids, vm.id));

        $.each($scope.vehicleModelsCurrent, function (key1, value1) {
            $.each($scope.vehicleModels2Avaiable, function (key2, value2) {
                if (value1.id == value2.id) {
                    value2.vehicle_life_ids = value1.vehicle_life_ids;
                }
            });
        });

        $scope.product.vehicle_models = $scope.vehicleModels2Avaiable;
        $scope.vehicleModelsCurrent = $scope.product.vehicle_models;

        console.log($scope.product.vehicle_models)

        $.each($scope.product.vehicle_models, function (key, value) {
            console.log(value.id);
            setTimeout(() => {
                $("#select-vehicle-life" + value.id).val(value.vehicle_life_ids).select2();
            });

        });

        $scope.$applyAsync();
    }

    // đổi group use
    $scope.changeGroupUse = function () {
        $scope.product.products_use = $scope.productsUse.length ? $scope.productsUse.filter(val => arrayInclude($scope.product.group_ids_use, val.group_id)) : [];
    }
