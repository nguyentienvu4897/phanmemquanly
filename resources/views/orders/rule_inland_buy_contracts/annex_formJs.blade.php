$scope.loading = {};
$scope.provinces = @json($provinces);
$scope.accounts = @json($accounts);
$scope.contracts = @json($contracts);
$scope.brands = @json(\App\Model\Product\Brand::getForSelect());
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

$scope.getContract = function() {
    let parent_contract_id = $scope.form.parent_contract_id;
    if (!parent_contract_id) return $scope.form = new RuleInlandBuyContract({}, $scope);
    sendRequest({
        type: 'GET',
        url: "/admin/orders/rule_inland_buy_contracts/" + parent_contract_id + "/getDataForAnnex",
        success: function(response) {
            if (response.success) {
                $scope.form = new RuleInlandBuyContract(response.data, $scope);
                $scope.form.id = null;
                $scope.form.created_at = null;
                $scope.form.contract_type = '';
                $scope.form.products = [];
                $scope.form.attachments = '';
                $scope.form.parent_contract_id = parent_contract_id;
                $scope.form.template = $scope.form.annex_template;
            }
        }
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

@include('partials.modals.js.searchProductJs')

$scope.addProduct = function(product) {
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
};

$scope.openBrandModal = function() {
    $('#brandModal').modal('show');
}
