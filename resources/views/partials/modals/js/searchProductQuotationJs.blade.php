{{--<script>--}}
$scope.cates = cates;
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.origins = @json(\App\Model\Product\Origin::getForSelect());
$scope.groups = @json(\App\Model\Product\Group::getForSelect());
$scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
$scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::getForSelect());
$scope.vehicleBrands = @json(\App\Model\Common\VehicleBrand::getForSelect());
$scope.vehicleModels = @json(\App\Model\Common\VehicleModel::getForSelect());
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
@php
$company = App\Model\Common\Company::where('id', Auth::user()->info->company_id)->select('code')->first();
@endphp

$scope.search = {
    name: "",
    model: "",
    product_type: "",
    product_id: "",
    product_cates: [],
    product_cate: "",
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
let current_quotation;

$scope.searchProduct = function(quotation, options = null) {

    current_quotation = quotation;
	$scope.searchProductOptions = options;

    $scope.resetSearchProduct();

    if ($scope.searchProductOptions && $scope.searchProductOptions.has_product_id) {
        $scope.search.product_id = $scope.searchProductOptions.has_product_id;
    }

    if ($scope.searchProductOptions && $scope.searchProductOptions.name) {
        $scope.search.name = $scope.searchProductOptions.name;
    }

    if ($scope.searchProductOptions && $scope.searchProductOptions.is_service_quotation) {
        $scope.search.is_service_quotation = $scope.searchProductOptions.is_service_quotation;
    }

    $scope.submitSearch();

    $("#searchProduct").modal('show');
};

$scope.submitSearch = function() {
    if (!searchProductTable) {
        let columns;
        if (current_quotation.is_liquidation) {
            columns = [
                {data: 'price', orderable: false, title: "Giá niêm yết"},
                {data: 'time_guarantee', orderable: false, title: "Bảo hành"},
                {data: 'liquidation_sale_max_percent', orderable: false, title: "Định mức đàm phán giá hàng thúc đẩy"},
                {data: 'rate_liquidation', orderable: false, title: "% giảm giá thanh lý"}
            ];
        } else {
            columns = [
                {data: 'price', orderable: false, title: "Giá niêm yết"},
                {data: 'time_guarantee', orderable: false, title: "Bảo hành"},
                {data: 'vat_percent', orderable: false, title: "VAT(%)"},
                {data: 'sale_max_percent', orderable: false, title: "Định mức đàm phán giá (%)"}
            ];
        }
        searchProductTable = $('#search-product-table').DataTable({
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
                    d.price_type = current_quotation.price_type;
                    d.group_id_use = $scope.search.group_id_use;
                    d.product_id_use = $scope.search.product_id_use;
                    d.vehicle_manufact_id = $scope.search.vehicle_manufact_id;
                    d.vehicle_brand_id = $scope.search.vehicle_brand_id;
                    d.vehicle_model_id = $scope.search.vehicle_model_id;
                    d.vehicle_life_id = $scope.search.vehicle_life_id;
                    d.check_in_stock = $scope.search.check_in_stock;

                    d.is_liquidation_product = current_quotation.is_liquidation ? true : false;
					if ($scope.searchProductOptions) {
                        d.repair_for = $scope.searchProductOptions.repair_for;
                    }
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
        searchProductTable.draw();
    }
};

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
}

$scope.chooseProducts = function () {
    $scope.product_ids  = [];

    rows_selected = searchProductTable.column(0).checkboxes.selected();

    $.each(rows_selected, function (index, rowId) {
        if ($scope.form.type_add_product == 'merchandise' || $scope.form.type_add_product == 'extend_product' || $scope.form.type_add_product == 'wr_product') {
            sendRequest({
                type: 'GET',
                url: `/admin/products/${rowId}/getData`,
                success: function(response) {
                    if (response.success) {
                        let data = response.data;
                        if ($scope.form.type_add_product == 'merchandise') {
                            if (data.product_type == 'product') {
                                toastr.warning('Hàng hóa không được chọn loại Thiết bị');
                                return false;
                            }
                            let productData = {
                                product_id: data.product_id,
                                product_name: data.name,
                                product_code: data.code,
                                brand_id: data.brand.id,
                                brand_name: data.brand.name,
                                model_id: data.model.id,
                                model_name: data.model.name,
                                unit_id: data.units[0].unit_id,
                                unit_name: data.units[0].name,
                                units: data.units,
                                origin_name: data.origin.name,
                                origin_id: data.origin.id,
                                fancy_gallery: data.fancy_gallery,
                                qty: 0
                            };
                            $scope.form.addMerchandise(productData);
                        } else if ($scope.form.type_add_product == 'extend_product') {
                            $scope.form.extend_products[$scope.extend_product_index].services[$scope.service_index].addProduct(response.data);
                        } else if ($scope.form.type_add_product == 'wr_product') {
                            let productData = {
                                product_id: data.product_id,
                                product_name: data.name,
                                unit_id: data.units[0].unit_id,
                                unit_name: data.units[0].name,
                                units: data.units,
                                sell_price: data.units[0].prices[0].price,
                                price: 0
                            };
                            let exist = false;
                            for (let i = 0; i < $scope.object.choose_product_items.length; i++) {
                                if ($scope.object.choose_product_items[i].product_id == productData.product_id) {
                                    exist = true;
                                    break;
                                }
                            }
                            if(!exist) {
                                $scope.object.choose_product_items.push(new ProductInformationProduct(productData, $scope.object));
                                toastr.success('Thêm thành công');
                            }else{
                                toastr.warning('Đã tồn tại vật tư');
                            }
                        }
                    }
                }
            }, $scope);
        } else {
            $scope.addProduct({id: rowId});
        }

        $scope.product_ids.push(rowId);
    });
    if(! $scope.product_ids.length) {
        toastr.warning('Chưa chọn hàng hoá');
        return;
    }
    $("#searchProduct").modal('hide');
    searchProductTable.column(0).checkboxes.deselectAll();
}

$('#search-product-table').on('click', '.product-name', function () {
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

var searchCustomerExtendProduct;

$scope.searchExtendProduct = function() {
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
$scope.addCustomerExtendProduct = function() {
    $scope.searchExtendProduct();
    $("#searchExtendProduct").modal('show');
};

$('#search-extend-product-table').on('click', '.product-name', function () {
    var product = searchCustomerExtendProduct.row( $(this).closest('tr') ).data();
    if (!product) return;
    let exist_products = $scope.form.extend_products.filter(val=> val.product_id == product.product_id && val.product_name == product.product_name);
    console.log(exist_products);
    if (product.qty > exist_products.length && product.qty >= product.serials.length){
        $scope.form.addExtendProduct(product);
        toastr.success('Thêm thiết bị thành công');
    } else if (product.serials.length > product.qty) {
        toastr.warning('Thêm số lượng cho thiết bị');
    } else {
        toastr.warning('Thiết bị đã chọn quá số lượng');
    }
    $scope.$applyAsync();
});

$('#search-extend-product-table').on('click', '.add-quantity', function () {
    var product = searchCustomerExtendProduct.row( $(this).closest('tr') ).data();
    if (!product) return;
    $scope.addQuantityExtend(product);
});

$scope.removeExtendProduct = function(index) {
    $scope.form.extend_products.splice(index, 1)
}

$scope.addQuantityExtend = function(product) {
    console.log(product);
    $scope.product_customer = product;
    $scope.status_add_quantity = 2;
    $scope.add_quantity = '';
    $scope.errors = '';
    $scope.$applyAsync();
    $("#addQuantity").modal('show');
}
$scope.addQuantity = function(product) {
    $scope.product_customer = product;
    $scope.status_add_quantity = 1;
    $scope.add_quantity = '';
    $scope.errors = '';
    $scope.$applyAsync();
    $("#addQuantity").modal('show');
}

$scope.updateQuantityProductCustomer = function(status) {
    $scope.loadingAll = true;
    let data = $scope.product_customer;
    delete data.device_errors;
    {{-- delete data.device_error_product; --}}
    data.add_quantity = $scope.add_quantity;
    let url = "{{ route('customerManager.updateProductCustomer', ['id' => 'customerId']) }}";
    url = url.replace('customerId', $scope.form.customer.id);

    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: data,
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#addQuantity').modal('hide')
                if (status == 1) {
                    $scope.getListCustomerProducts();
                }
                else {
                    $scope.searchExtendProduct()
                }
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
                if(response.data) {
                    $('#addQuantity').modal('hide');
                    $scope.selectedProduct = response.data;
                    $scope.form2.product_id = response.data.id;
                    $scope.form2.qty = Number(response.add_quantity);
                    $scope.title_update_product = true;
                    if (response.product_type == 'tpc' || response.product_type == 'tp') $scope.form.customer_service = 1;
                    $('#oldEquipment').modal('show')
                }
            }
        },
        error: function () {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function () {
            $scope.loadingAll = false;
            $scope.$applyAsync();
        }
    });
}

$scope.chooseExtendProducts = function() {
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
    $("#searchExtendProduct").modal('hide');
}
