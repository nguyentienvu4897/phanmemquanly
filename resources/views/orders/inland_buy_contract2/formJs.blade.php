$scope.loading = {};
$scope.languages = languages;
$scope.provinces = @json($provinces);
$scope.accounts = @json($accounts);
$scope.currencies = currencies;
$scope.getFileName = getFileName;

$scope.tabs = {
    'template': getTemplateValidate,
    'tab1ThanhToan': getPaymentValidate,
    'hang_hoa': getProductValidate
}

function getTemplateValidate() {
    return ['contract_type', 'template'];
}

function getProductValidate() {
    let supplier_price = $scope.form.products.map((e, i) => 'products.' + i + '.supplier_price');
    let expected_time = $scope.form.products.map((e, i) => 'products.' + i + '.expected_time');
    return ['products', ...supplier_price, ...expected_time];
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'payments.' + i + '.amount');
    let note = $scope.form.payments.map((e, i) => 'payments.' + i + '.note');
    return [...percent, ...amount, ...note];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

var searchEmployeeType = 'Duyệt hợp đồng đặt hàng';
var searchEmployeeLevel = 1;
@include('partials.modals.js.searchEmployeeJs')

$scope.$on('employeeApprove', function(event, data) {
    $scope.form.approver = data;
    $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
});

$scope.getSupplier = function() {
    $scope.form.supplier = {};
    $scope.form.deputy_id = '';
    $scope.form.deputy_name = '';
    $scope.form.deputy_role = '';
    if (!$scope.form.supplier_id) return;
    sendRequest({
        type: 'GET',
        url: "/admin/suppliers/" + $scope.form.supplier_id + "/getData",
        success: function(response) {
            if (response.success) {
                $scope.form.supplier = response.data;
            }
        },
    }, $scope);
}

$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$scope.checkRuleContract = function() {
    console.log(123456)
    if (!$scope.form.supplier_id) return;
    sendRequest({
        type: 'GET',
        url: "{{ route('ruleInlandBuyContract.checkSupplier') }}",
        data: {
            supplier_id: $scope.form.supplier_id
        },
        success: function(response) {
            if (response.result) swal('Đã tồn tại hợp đồng nguyên tắc cho nhà cung cấp này');
        },
    }, $scope);
}

$scope.updatePrice = function(form) {
    if (!form.products || !form.products.length) return;
    sendRequest({
        type: 'POST',
        url: "{{ route('product.getPriceOfProducts') }}",
        data: {
            products: form.products.map(val => ({
                product_id: val.product_id,
                unit_id: val.unit_id,
            }))
        },
        success: function(response) {
            if (response.success) {
                form.updatePrice(response.data);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}
