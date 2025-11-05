$scope.loading = {};
$scope.languages = languages;
$scope.provinces = @json($provinces);
$scope.accounts = @json($accounts);
$scope.form.parents = @json($parents);

$scope.tabs = {
    'template': getTemplateValidate,
    'tab1ThanhToan': getPaymentValidate,
}

function getTemplateValidate() {
    return ['lang', 'template'];
}

function getPaymentValidate() {
    let percent = $scope.form.payments.map((e, i) => 'payments.' + i + '.percent');
    let amount = $scope.form.payments.map((e, i) => 'payments.' + i + '.amount');
    let payment_method = $scope.form.payments.map((e, i) => 'payments.' + i + '.payment_method');
    let note = $scope.form.payments.map((e, i) => 'payments.' + i + '.note');
    return [...percent, ...amount, ...payment_method, ...note];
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
