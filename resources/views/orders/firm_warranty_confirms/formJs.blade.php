{{-- <script> --}}
$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.ignoreCustomerRegister = true;
$scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.getFileName = getFileName;
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
$scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.addProduct = function (product) {
    if ($scope.form.type_add == 'item') {
        let exist = $scope.current_product.items.find(val => val.product_id == product.id);
        if (exist) toastr.warning('Hàng hóa đã được chọn!');
        else if (product.brand_id != $scope.form.brand_id) toastr.warning('Hàng hóa không cùng thương hiệu!');
        else {
            sendRequest({
                type: 'GET',
                url: `/admin/products/${product.id}/getData`,
                success: function(response) {
                    if (response.success) {
                        $scope.current_product.addItem(response.data);
                        toastr.success('Thêm thành công');
                    }
                }
            }, $scope);
        }
    } else if ($scope.form.type_add == 'product') {
        if (product.brand_id != $scope.form.brand_id) toastr.warning('Hàng hóa không cùng thương hiệu!');
        else {
            sendRequest({
                type: 'GET',
                url: `/admin/products/${product.id}/getData`,
                success: function(response) {
                    if (response.success) {
                        $scope.form.addProduct(response.data);
                        toastr.success('Thêm thành công');
                    }
                }
            }, $scope);
        }
    }

}



$scope.setCurrent = function(product) {
    $scope.current_product = product;
}

$scope.setCustomer = function(customer) {
    $scope.current_product.customer_name = customer.fullname;
    $scope.current_product.customer_code = customer.code;
    $scope.current_product.customer_id = customer.id;
}


$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}

$(document).on('change', '.product_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.products[index]._file_name = filename;
    $scope.$apply();
})


$scope.getDeputy = function() {
    if (!$scope.form.manufacture_id) return;

    sendRequest({
        type: "GET",
        url: "/admin/manufactures/" + $scope.form.manufacture_id + "/getDeputy",
        data: {
            company_id: DEFAULT_USER.company_id
        },
        success: function(response) {
            if (response.success) {
                $scope.form.approver = response.data;
            }
        }
    }, $scope)
}

$scope.getParentInfo = function () {

    if ($scope.firm_warranty_id) {
        if (!$scope.firm_warranty_id) return;
        $scope.isDisabled = true;
        sendRequest({
            type: 'GET',
            url: "/admin/orders/firm_warrantys/" + $scope.firm_warranty_id + "/getForFirmWarrantyConfirm",
            success: function(response) {
                if (response.success) {
                    $scope.form = new FirmWarrantyConfirm(response.data, {mode: 'create', scope: $scope});

                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);

    }
}
$scope.getParentInfo();

$scope.openFirmWarranty = () => {
    let self = this;
    new BaseSearchModal({
        title: "Thư yêu cầu bảo hành",
        ajax: {
            url: "{!! route('firmWarranty.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.status = 2;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số phiếu"},
            {data: 'created_at', title: "Ngày lập"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số phiếu"},
        ]
    }, function(obj) {
        $scope.firm_warranty_id = obj.id;
        $scope.getParentInfo();
        $scope.$apply();
        toastr.success('Thêm thành công');
    }).open();
}

$scope.statuses = [
    {{-- {id: 0, html: '<span class="bg-warning status-span">Chưa duyệt</span>', name: 'Chưa duyệt'}, --}}
    {id: 0, html: '<span class="bg-warning status-span">Chờ xử lý</span>', name: 'Chờ xử lý'},
    {id: 1, html: '<span class="bg-warning status-span">Đang xử lý</span>',  name: 'Đang xử lý'},
    {id: 2, html: '<span class="bg-success status-span">Đã xử lý</span>',  name: 'Đã xử lý'},
    {id: 3, html: '<span class="bg-danger status-span">Từ chối bảo hành</span>',  name: 'Từ chối bảo hành'},
    {id: 4, html: '<span class="bg-warning status-span">Chờ hạch toán bổ sung</span>',  name: 'Chờ hạch toán bổ sung'},
];

$scope.getStatus = function (status) {
    let s = $scope.statuses.find(s => s.id == status);
    return s.html;
}

@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchCustomerJs')

