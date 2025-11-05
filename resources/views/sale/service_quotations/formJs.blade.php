$scope.price_types = price_types;
$scope.products = [];
$scope.quotation_products = [];

$scope.errors = {};
$scope.errors2 = {};
$scope.service_product_types = SERVICE_PRODUCT_TYPES;

$scope.form2 = {
 'service_product_type': 'old_product'
}

$scope.selectedProduct = {};

$scope.nations = @json(\App\Model\Common\Nation::getForSelect());

$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));

$scope.addProduct = function(product) {
    console.log($scope.add_to_service);
    if($scope.add_to_service) {
        $scope.selectedProduct = product;
        toastr.success('Chọn thành công');
        $('#searchProduct').modal('hide');
    } else {
        let used
        if ($scope.addToQuotationProducts) {
            used = $scope.quotation_products.find(val => val.id == product.id);
        } else {
            used = $scope.products.find(val => val.id == product.id);
        }

        if (used) {
            if ($scope.addToQuotationProducts) {
                $scope.form.addProduct(used);
            } else {
                $scope.current_item.addProduct(used);
            }
            toastr.success('Thêm thành công');
            $scope.$applyAsync();
        } else {
            let data = {
                query_stock: 1,
                employee_id: {{Auth::user()->id}},
                customer_id: $scope.form.customer ? $scope.form.customer.id : null,
                check_promo: 1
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
                        if ($scope.addToQuotationProducts) {
                            $scope.form.addProduct(response.data);
                            $scope.quotation_products.push(response.data);
                        } else {
                            $scope.current_item.addProduct(response.data);
                            $scope.products.push(response.data);
                        }
                        toastr.success('Thêm thành công');
                    }
                }
            }, $scope);
        }
    }
};

$scope.searchServiceProduct = function() {
    $scope.add_to_service = true;
    console.log('kaka');
    $scope.searchProduct($scope.form, {is_service_quotation: true});
}

$scope.sortableOptions = {
    update: function(e, ui) {
    },
    axis: 'x'
};

$scope.parseNumberString = parseNumberString;

$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}

$(document).on('click', '.add-delivery-place', function() {
    $scope.createDeliveryPlaceModal($scope.form.customer, $scope.form);
})

$(document).on('click', '.choose-place', function() {
    let index = $(this).data('index');
    $scope.form.chooseDeliveryPlace($scope.form.customer.delivery_places[index]);
    $scope.$applyAsync();
})

$(document).on('click', '.edit-place', function() {
    let index = $(this).data('index');
    $scope.editDeliveryPlaceModal($scope.form.customer, $scope.form.customer.delivery_places[index], $scope.form);
    $scope.$applyAsync();
})

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    $scope.form.updateRelatedProductItem();
    $scope.updateStock($scope.form);
}

$scope.updateStock = function(form) {
    if (!form.products || !form.products.length) return;
    if (!form.stock_query) {
        form.products.forEach(val => {
            val.in_stock = 0;
            val.prepick_qty = 0;
        })
    } else {
        let data = {
            employee_id: {{Auth::user()->id}},
            customer_id: form.customer ? form.customer.id : null,
            products: form.products.map(val => ({
                product_id: val.product_id,
            }))
        };
        let query = form.stock_query.split("-");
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

$scope.convertToRoman = convertToRoman;

@include('partials.modals.js.searchContactJs')

@include('partials.modals.js.searchProductQuotationJs')

@include('partials.modals.js.DeliveryPlace')

@include('partials.modals.js.searchCustomerJs')

@include('partials.modals.js.createHamletJs')

@include('products.productClassifyJs')

@include('partials.serviceProduct.createServiceProductJs')


$scope.addNewServiceProduct = function(serviceObj) {
    $scope.addToQuotationProducts = false;
    $scope.current_item = serviceObj;
    if(!$scope.form.customer.id) {
        toastr.warning('Vui lòng chọn khách hàng');
    } else {
        $("#equipment").modal("show");
    }
};

$scope.openNewProductForm = function() {
    $("#addNewServiceProduct").modal("show");
}

$scope.submitOldEquipment = function() {
    console.log('hehe');
    var url = "{{ route('productAddEquipment') }}";
    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {...$scope.form2, product_id: $scope.selectedProduct.id, service_id: $scope.current_item.id, customer_id: $scope.form.customer.id},
        success: function(response) {
            if (response.success) {

                $("#addNewServiceProduct").modal("hide");
                toastr.success(response.message);
                $scope.errors2 = null;
                $scope.form.updateToRelatedProductItem($scope.current_item.id, response.data.service.related_products, $scope.selectedProduct.id);
                $("#equipment").modal("hide");
            } else {
                $scope.errors2 = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function(error) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingTmpProduct = false;
            $scope.$applyAsync();
        }
    });
}

$scope.searchService = new BaseSearchModal({
    title: "Dịch vụ",
    ajax: {
        url: "{!! route('service.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context)
            d.status = 1;
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã dịch vụ"},
        {data: 'name', title: "Tên dịch vụ"},
    ],
    search_columns: [
        {data: "code", search_type: "text", placeholder: "Mã"},
        {data: "name", search_type: "text", placeholder: "Tên"},
        {data: "product", search_type: "text", placeholder: "Hàng hóa"},
    ]
}, function(obj) {
    $scope.addService(obj);
})

$scope.addService = function(service) {
    let customer_id = $scope.form.customer.id;
    let params = {
        customer_id: customer_id
    }
    sendRequest({
        type: 'GET',
        url: `/admin/sale/services/${service.id}/getData${buildQueryString(params)}`,
        success: function(response) {
            if (response.success) {
                $scope.form.addItem(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

tmpProductServiceCallback = (response) => {
    $scope.selectedProduct = response.data.product;
	<!-- $scope.form.updateToRelatedProductItem(response.data.service.id, response.data.service.related_products, response.data.product.id); -->
}

$scope.setCurrentItem = function(service) {
    $scope.addToQuotationProducts = false;
    $scope.add_to_service = false;
    $scope.current_item = service;
}

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá dịch vụ",
    ajax: {
        url: "{!! route('serviceQuotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'index';
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số báo giá"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số báo giá"}
    ]
}, function(obj) {
    $scope.chooseQuotation(obj.id);
});

$scope.chooseQuotation = function(quotation_id, copy = false) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/service_quotations/${quotation_id}/getDataForEdit`,
        success: function(response) {
            let quotation = response.data;
            if(copy) {
                quotation.status = 0;
                for(let i = 0; i < quotation.items.length; i++) {
                    quotation.items[i].origin_price = null;
                    quotation.items[i].price = null;
                    quotation.items[i].cost_price = null;
                }
            }


            $scope.form = new ServiceQuotation(quotation);

            $('.select2').trigger('change');
        },
    });
};


{{--$scope.handleSelectRoad = function () {--}}
{{--    $.ajax({--}}
{{--        type: 'GET',--}}
{{--        url: '{!! route('deliveryContract.calculateDeliveryCost') !!}',--}}
{{--        headers: {--}}
{{--            'X-CSRF-TOKEN': CSRF_TOKEN--}}
{{--        },--}}
{{--        data: {road_id: $scope.shippingCost.road_id},--}}
{{--        success: function(response) {--}}
{{--            $scope.shippingCost.results = response.data;--}}
{{--            $scope.shippingCost.selectedRoad = {}--}}
{{--        if (response.data.length) {--}}
{{--            $scope.shippingCost.selectedRoad = response.data[0];--}}
{{--            const key = 'id';--}}
{{--            let vehicleCategories = response.data.map(item => { return {id: item.vehicle_category_id, name: item.c_name}})--}}
{{--            $scope.shippingCost.vehicleCategories = [...new Map(vehicleCategories.map(item => [item[key], item])).values()];--}}

{{--            let vehiclePayloads = response.data.map(item => { return {id: item.vehicle_payload_id, name: item.p_name}})--}}
{{--            $scope.shippingCost.vehiclePayloads = [...new Map(vehiclePayloads.map(item => [item[key], item])).values()];--}}
{{--        }--}}
{{--        $scope.$applyAsync();--}}
{{--    },--}}
{{--    });--}}
{{--}--}}

{{--$scope.handleSelectVehicle = function () {--}}
{{--    let rsp = $scope.shippingCost.results.filter(r => r.road_id == $scope.shippingCost.road_id && r.vehicle_category_id == $scope.shippingCost.vehicle_category_id)--}}
{{--    $scope.shippingCost.selectedRoad = rsp[0]--}}
{{--    $scope.$applyAsync();--}}
{{--}--}}

{{--$scope.handleSelectPayload = function () {--}}
{{--    let rsp = $scope.shippingCost.results.find(r => r.road_id == $scope.shippingCost.road_id && r.vehicle_category_id == $scope.shippingCost.vehicle_category_id && r.vehicle_payload_id == $scope.shippingCost.vehicle_payload_id)--}}
{{--    $scope.shippingCost.selectedRoad = rsp--}}
{{--    $scope.$applyAsync();--}}
{{--}--}}

{{--$scope.useDeliveryCostTmp = function () {--}}
{{--    if ($scope.shippingCost.selectedRoad?.cost)--}}
{{--    $scope.form.delivery_cost = $scope.shippingCost.selectedRoad.cost;--}}
{{--    $('#modalCalculateDeliveryCost').modal('hide');--}}
{{--console.log($scope.form.delivery_cost);--}}
{{--}--}}


{{--$scope.shippingCost = {--}}
{{--    road_id: '',--}}
{{--    vehicle_brand_id: '',--}}
{{--    roads: [],--}}
{{--    vehicleCategories: [],--}}
{{--    results: [],--}}
{{--    selectedRoad: {}--}}
{{--}--}}

{{--$scope.showModalCalculateDeliveryCost = function () {--}}
{{--    let data = {--}}
{{--        province_id: $scope.form.province_id,--}}
{{--        district_id: $scope.form.district_id,--}}
{{--    }--}}

{{--    if (data.province_id) {--}}
{{--        $('#modalCalculateDeliveryCost').modal('show');--}}
{{--        $.ajax({--}}
{{--            type: 'GET',--}}
{{--            url: '{!! route('road.searchData') !!}',--}}
{{--            headers: {--}}
{{--                'X-CSRF-TOKEN': CSRF_TOKEN--}}
{{--            },--}}
{{--            data,--}}
{{--            success: function(response) {--}}
{{--                $scope.shippingCost.roads = response.data;--}}
{{--                $scope.shippingCost.vehicleCategories = [];--}}
{{--                $scope.shippingCost.road_id = '';--}}
{{--                $scope.shippingCost.vehicle_brand_id = '';--}}
{{--                $scope.$applyAsync();--}}
{{--                },--}}
{{--            });--}}
{{--        } else {--}}
{{--            toastr.warning('Vui lòng chọn địa chỉ giao hàng để sử dụng tính năng này.');--}}
{{--        }--}}
{{--}--}}
