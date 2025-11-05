$scope.loading = {};
$scope.provinces = @json($provinces);
$scope.accounts = @json($accounts);
$scope.suppliers = @json($suppliers);
$scope.shipping_methods = SHIPPING_PAYMENTS;

$scope.tabs = {
    'template': getTemplateValidate,
    'tab1ThanhToan': getPaymentValidate,
}

function getTemplateValidate() {
    return ['template'];
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'payments.' + i + '.amount');
    let note = $scope.form.payments.map((e, i) => 'payments.' + i + '.note');
    let method = $scope.form.payments.map((e, i) => 'payments.' + i + '.method');
    let payment_time = $scope.form.payments.map((e, i) => 'payments.' + i + '.payment_time');
    let time = $scope.form.deliveries.map((e, i) => 'deliveries.' + i + '.time');
    let address = $scope.form.deliveries.map((e, i) => 'deliveries.' + i + '.address');
    return [...percent, ...amount, ...note, ...method, ...payment_time, ...time, ...address];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

var searchEmployeeType = 'Duyệt hợp đồng đặt hàng ngoài';
var searchEmployeeLevel = 1;
@include('partials.modals.js.searchEmployeeJs')
@include('orders.inland_order_requests.modals.searchForInlandContractJs')

$scope.chooseRequest = function(data) {
    sendRequest({
        type: 'GET',
        url: "{{ route('inlandOrderRequest.getDataForInlandContract') }}?buyer_group=" + data.id,
        success: function(response) {
            if (response.success) {
                $scope.form.addBuyerGroup(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

@include('partials.modals.js.searchProductJs')

$scope.$on('employeeApprove', function(event, data) {
    $scope.form.approver = data;
    $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
});

$scope.getSupplier = function(form) {
    if (!form.supplier_id) return form.supplier = {};
    sendRequest({
        type: 'GET',
        url: "/admin/suppliers/" + form.supplier_id + "/getData",
        success: function(response) {
            if (response.success) {
                form.supplier = response.data;
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee_v2.close();
}

$scope.addProduct = function(product) {
    let exist = $scope.form.promotions.find(val => val.product_id == product.id);
    if (exist) toastr.warning('Hàng hóa đã được chọn!');
    else {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addPromotion(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng',  'variable_name' => 'searchEmployee_v2'])
