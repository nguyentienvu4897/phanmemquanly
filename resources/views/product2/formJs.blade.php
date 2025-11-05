{{--<script>--}}
    $scope.brands = @json($brands);
    $scope.origins = @json($origins);
    $scope.manufactures = @json($manufactures);

    $scope.product_info_sync_id = null;

    $scope.chooseProductInfo = new BaseSearchModal({
        title: "HÀNG HÓA MẪU",
        ajax: {
            url: "{!! route('product-info.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'name', title: "Tên hàng hóa"},
            {data: 'model', title: "Model"},
            {data: 'code', title: "Mã hàng hóa"},
            {data: 'updated_at', title: "Ngày sửa"},
        ],
        search_columns: [
            {data: 'model', search_type: "text", placeholder: "Tên hàng hóa"},
        ]
    }, function (obj) {
        $scope.addProductInfo(obj);
    });

    $scope.addProductInfo = function(productInfo) {
        $scope.data_exists = null;
        // check thông tin product info với thông tin model brand ... cũ

        sendRequest({
            type: "GET",
            url: `/admin/product-infos/${productInfo.id}/getData`,
            success: function(response) {

                if(! response.exists) {
                    $scope.data_exists = response.data;
                    $scope.product_info_sync_id = productInfo.id;

                    $('#invalidRows').modal('show');
                    console.log($scope.data_exists);
                    $scope.$applyAsync();
                }

                else {
                    let product = response.data;


                    $scope.product = new Product(product);
                    $scope.product.suppliers = $scope.product.suppliers.map(val => val.id);
                    $scope.product.barcodes = $scope.product.barcodes.map(val => val.id);
                    $scope.product.choose_all_manufact = false;
                    $scope.product.choose_all_brand = false;
                    $scope.product.choose_all_model = false;
                    $scope.product.choose_all_life = false;

                    $scope.check_continue_step1 = true;

                    $('select[name="model_id"]').append('<option value="' + product.model.id + '">' + product.model.name + '</option>');
                    $('select[name="model_id"] option:last').attr("selected", "selected");
                    $('select[name="model_id"]').trigger('change');

                    $scope.units = $scope.units_map;
                    $scope.attributes = $scope.attributes_map;

                    $scope.$applyAsync();

                    setTimeout(() => {
                        $('.select2').trigger('change');
                    });
                }

            }
        })
    }

    $scope.removeProduct = function () {
        $scope.product = {};
        $scope.check_continue_step1 = false;
    }

    $scope.sync = function () {
        $.ajax({
            type: 'GET',
            url: `/admin/product-infos/` + $scope.product_info_sync_id + `/syncInfo`,
            success: function(response) {
                if (response.success) {
                    let product = response.data.product;

                    $scope.product = new Product(product);
                    $scope.product.suppliers = $scope.product.suppliers.map(val => val.id);
                    $scope.product.barcodes = $scope.product.barcodes.map(val => val.id);
                    $scope.product.choose_all_manufact = false;
                    $scope.product.choose_all_brand = false;
                    $scope.product.choose_all_model = false;
                    $scope.product.choose_all_life = false;

                    $scope.check_continue_step1 = true;

                    $('select[name="model_id"]').append('<option value="' + product.model.id + '">' + product.model.name + '</option>');
                    $('select[name="model_id"] option:last').attr("selected", "selected");
                    $('select[name="model_id"]').trigger('change');

                    $scope.$applyAsync();

                    $scope.brands = response.data.brands;
                    $scope.origins = response.data.origins;
                    $scope.manufactures = response.data.manufactures;


                    setTimeout(() => {
                        $('.select2').trigger('change');
                    });

                    console.log($scope.product);
                    $('#invalidRows').modal('hide');
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {

                $scope.$applyAsync();
            }
        });

    }

    $scope.changeGroup_2 = function(init) {
        if($scope.product.group_id != "") {
            sendRequest({
                type: 'GET',
                url: `/admin/attributes/byGroup/${$scope.product.group_id}`,
                success: function(response) {
                    if (init) {
                        let tmp = $scope.product.attributes;
                        $scope.product.attributes = response.attributes
                        for (let i = 0; i < $scope.product.attributes.length; i ++) {
                            for (let j = 0; j < tmp.length; j ++) {
                                if ($scope.product.attributes[i].id == tmp[j].attribute_id) {
                                    $scope.product.attributes[i]['value'] = tmp[j].value;
                                    $scope.product.attributes[i]['unittech_id'] = tmp[j].unittech_id;
                                    $scope.product.attributes[i].require = true;
                                    $scope.product.attributes[i].need_print = !!tmp[j].need_print;
                                }
                            }
                        }
                    } else {
                        response.attributes.forEach(val => {
                            val.require = true;
                        })
                        $scope.product.attributes = response.attributes;
                    }
                }
            }, $scope);
        }
    };
