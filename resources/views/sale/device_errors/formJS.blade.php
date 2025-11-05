{{--   <script>--}}
    $scope.chooseProductGroup = new BaseSearchModal({
        title: "Nhóm hàng hóa",
        ajax: {
            url: "{!! route('groups.searchData') !!}",
            data: function(d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.status = 1;
            }
        },
        language: i18nDataTable,
        columns: [{
                data: 'DT_RowIndex',
                orderable: false,
                title: "STT",
                width: '50px',
                class: 'text-center'
            },
            {
                data: 'name',
                title: "Tên nhóm"
            },
        ],
        search_columns: [{
            data: 'name',
            search_type: "text",
            placeholder: "Tên nhóm"
        }, ]
    }, function(obj) {
        $scope.addProductGroup(obj);
    });

    $scope.addProductGroup = function(group) {
        $scope.loading.submit = true;
        sendRequest({
            type: "GET",
            url: '{!! route('searchProduct') !!}',
            data: {
                group_id: group.id
            },
            success: function(response) {
                $scope.form.addGroupProducts(group, response.data)
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        })
    }

    /// 17/09
            $scope.types = @json(\App\Model\Sale\DeviceError::TYPES);

            // chọn cost
            $scope.chooseCosts = new BaseSearchModal({
                title: "Dịch vụ sửa chữa",
                ajax: {
                    url: "{!! route('cost.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.status = 1;
                        d.kind_of = 2;
                        d.revenue_calculation = 1;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT", width: '50px', class: 'text-center'},
                    {data: 'name', title: "Tên dịch vụ"},
                ],
                search_columns: [
                    {data: 'name', search_type: "text", placeholder: "Tên dịch vụ"},
                ]
            }, function(obj) {
                // $scope.addProductGroup(obj);
                $scope.addCost(obj);
            });


            $scope.addCost = function(cost) {
                console.log( $scope.form.costs);
                let used = $scope.form.costs.find(val => val.id == cost.id);
                if (used) {
                    toastr.warning('Đã tồn tại');
                    $scope.$applyAsync();
                } else {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/accounting/costs/${cost.id}/getData`,
                        success: function(response) {
                            if (response.success) {
                                $scope.form.addCost(response.data);
                                toastr.success('Thêm thành công');

                                console.log( $scope.form.costs);
                            }
                            $scope.$apply();
                        }
                    });
                }
            };
            // end chọn cost

            // chọn product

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
                    name: "",
                    code: "",
                    model: "",
                    product_types: [],
                    product_cates: [],
                    brand_ids: [],
                    group_ids: [],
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


            var searchProductTable1;

            var searchProductTable2;

            $scope.chooseProduct = function(type) {
                if(type == 2) {
                    $("#searchProduct2").modal('show');
                } else {
                    $("#searchProduct1").modal('show');
                }
                $scope.resetSearchProduct();
            };

            $scope.chooseProducts = function () {
                $scope.product_ids  = [];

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

                toastr.success('Thêm thành công');

                $("#searchProduct1").modal('hide');
            }

            $scope.chooseProductReplacements = function () {
                $scope.product_replacement_ids  = [];

                var rows_selected = searchProductTable2.column(0).checkboxes.selected();

                $.each(rows_selected, function (index, rowId) {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/products/${rowId}/getData`,
                        success: function(response) {
                            if (response.success) {
                                $scope.form.addProductReplacements(response.data);
                            }
                        }
                    }, $scope);

                    $scope.product_replacement_ids.push(rowId);
                });

                if(! $scope.product_replacement_ids.length) {
                    toastr.warning('Chưa chọn vật tư');

                    return;
                }

                toastr.success('Thêm thành công');

                $("#searchProduct2").modal('hide');
            }

            $scope.submitSearch = function() {
                if (!searchProductTable1) {
                    searchProductTable1 = $('#search-product-table1').DataTable({
                        processing: true,
                        serverSide: true,
                        order: [],
                        ajax: {
                            url: '{!! route('searchProduct') !!}',
                            data: function (d) {
                                d.for_update_list_products = true;
                                d.name = $scope.search.name;
                                d.is_service_quotation = $scope.search.is_service_quotation;
                                d.code = $scope.search.code;
                                d.model = $scope.search.model;
                                d.product_type = $scope.search.product_type;
                                d.product_types = $scope.search.product_types;
                                d.brand_id = $scope.search.brand_id;
                                d.brand_ids = $scope.search.brand_ids;
                                d.group_id = $scope.search.group_id;
                                d.group_ids = $scope.search.group_ids;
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
                                d.check_in_stock = $scope.search.check_in_stock;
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
                            {data: 'DT_RowIndex', orderable: false, className: "text-center", title: "STT"},
                            {data: 'avatar', orderable: false, className: "text-center product-fancy", title: "Ảnh"},
                            {data: 'name', className: "product-name", orderable: false, title: "Tên hàng hóa"},
                            {data: 'model_name', title: "Model"},
                            {data: 'code', orderable: false, title: "Mã"},
                            {data: 'product_type', orderable: false, title: "Tính chất hàng hóa"},
                            {data: 'in_stock', orderable: false, title: "Tồn"},
                            {
                                data: 'note',
                                title: "Lưu ý",
                                orderable: false,
                                render: function(data) {
                                    return `<span class="text-danger">${data || ''}</span>`;
                                }
                            },
                        ],
                    });

                    {{--searchProductTable1 = $('#search-product-table1').DataTable({--}}
                    {{--    processing: true,--}}
                    {{--    serverSide: true,--}}
                    {{--    order: [],--}}
                    {{--    ajax: {--}}
                    {{--        url: "{!! route('searchProduct') !!}",--}}
                    {{--        data: function (d) {--}}
                    {{--            d.name = $scope.search.name;--}}
                    {{--            d.code = $scope.search.code;--}}
                    {{--            d.model = $scope.search.model;--}}
                    {{--            d.product_type = $scope.search.product_type;--}}
                    {{--            d.brand_id = $scope.form.brand_id;--}}
                    {{--            d.group_id = $scope.search.group_id;--}}
                    {{--            d.origin_id = $scope.search.origin_id;--}}
                    {{--            d.manufacture_id = $scope.search.manufacture_id;--}}
                    {{--            d.product_cate = $scope.search.product_cate;--}}
                    {{--            d.scope_id = $scope.search.scope_id;--}}
                    {{--            d.chapter_id = $scope.search.chapter_id;--}}
                    {{--            d.job_group_id = $scope.search.job_group_id;--}}
                    {{--            d.job_cluster_id = $scope.search.job_cluster_id;--}}
                    {{--            d.barcode = $scope.search.barcode;--}}
                    {{--        }--}}
                    {{--    },--}}
                    {{--    columnDefs: [--}}
                    {{--        {--}}
                    {{--            'targets': 0,--}}
                    {{--            'checkboxes': {--}}
                    {{--                'selectAllPages': true--}}
                    {{--            }--}}
                    {{--        }--}}
                    {{--    ],--}}
                    {{--    select: {--}}
                    {{--        'style': 'multi'--}}
                    {{--    },--}}
                    {{--    language: i18nDataTable,--}}
                    {{--    columns: [--}}
                    {{--        {data: 'id', orderable: false},--}}
                    {{--        {data: 'DT_RowIndex', orderable: false, className: "text-center"},--}}
                    {{--        {data: 'name', className: "product-name"},--}}
                    {{--        {--}}
                    {{--            data: 'manufacture',--}}
                    {{--            orderable: false,--}}
                    {{--            render: function(data) {--}}
                    {{--                return data.name;--}}
                    {{--            }--}}
                    {{--        },--}}
                    {{--        {--}}
                    {{--            data: 'model',--}}
                    {{--            orderable: false,--}}
                    {{--            render: function(data) {--}}
                    {{--                return data.name;--}}
                    {{--            }--}}
                    {{--        },--}}
                    {{--        {data: 'code'},--}}
                    {{--        {--}}
                    {{--            data: 'all_barcodes',--}}
                    {{--            orderable: false,--}}
                    {{--        },--}}
                    {{--        {--}}
                    {{--            data: 'group',--}}
                    {{--            orderable: false,--}}
                    {{--            render: function(data) {--}}
                    {{--                return data.name;--}}
                    {{--            }--}}
                    {{--        },--}}
                    {{--        {data: 'note'},--}}
                    {{--        {--}}
                    {{--            data: 'product_cate',--}}
                    {{--            orderable: false,--}}
                    {{--        },--}}
                    {{--    ],--}}
                    {{--});--}}
                } else {
                    searchProductTable1.draw();
                }

                if (!searchProductTable2) {
                    searchProductTable2 = $('#search-product-table2').DataTable({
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
                                d.product_types = $scope.search.product_types;
                                d.brand_id = $scope.search.brand_id;
                                d.brand_ids = $scope.search.brand_ids;
                                d.group_id = $scope.search.group_id;
                                d.group_ids = $scope.search.group_ids;
                                d.origin_id = $scope.search.origin_id;
                                d.manufacture_id = $scope.search.manufacture_id;
                                d.product_cate = $scope.search.product_cate;
                                d.product_cates = $scope.search.product_cates;
                                d.scope_id = $scope.search.scope_id;
                                d.chapter_id = $scope.search.chapter_id;
                                d.job_group_id = $scope.search.job_group_id;
                                d.job_cluster_id = $scope.search.job_cluster_id;
                                d.barcode = $scope.search.barcode;
                                d.is_service_quotation = true;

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
                } else {
                    searchProductTable2.draw();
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

            // chọn product
            $scope.changeType = function (form) {
                {{-- if($scope.form.type == 2) {
                    $scope.form.name = 'Chưa xác định rõ nguyên nhân';
                } else {
                    $scope.form.name = $scope.deviceErrorName;
                } --}}

                let productIds = $scope.form.products.map(a => a.id);
                let productType2Ids = $scope.form.productType2.map(b => b.id);

                let difference = productIds.filter(x => productType2Ids.includes(x));

                console.log(difference);
                difference.forEach(function (item, index) {
                    if(productType2Ids.find(val => val == item)) {
                        let objectIndex = $scope.form.products.findIndex(e => e.product_id == item);
                        $scope.form.products.splice(objectIndex, 1);
                    }
                });

                $scope.$applyAsync();
            }

            // 17/09

    //add device-errors
    $scope.submit = function (status) {
        $scope.loading = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('deviceErrors.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deviceErrors.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading = false;
                }
            },
            error: function () {
                $scope.loading = false;
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function () {
                $scope.$applyAsync();
            }
        });
    }

    //Copy device errors
    $scope.addCopyInfo = (copy) => {
        $.ajax({
            type: 'GET',
            url: "/admin/sale/device-errors/"+copy+"/getDataForCopy",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    console.log(response.success);
                    $scope.form = new DeviceError(response.data, {scope: $scope, mode: 'create'});
                    toastr.success('Lấy dữ liệu thành công!');
                } else {
                    $scope.errors = response.errors;
                    $scope.hasErr = true;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });
    }

    let copy = getParam('copy');
    if (copy) {
        $scope.addCopyInfo(copy);
    }
