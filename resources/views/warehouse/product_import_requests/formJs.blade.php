$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.getFileName = getFileName;
$scope.transition_types = TRANSITION_TYPES;

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'chi_phi_ncc': getSupplierCostValidate,
    'chi_phi_quoc_te': getForeignCostValidate,
    'phan_bo': getForeignAllocationValidate,
    'chi_phi_noi_dia': getInlandCostValidate,
}

function getForeignCostValidate() {
    let cost_id = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.cost_id');
    let value = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.value');
    let currency = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.currency');
    let exchange_rate = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.exchange_rate');
    let attachment = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.attachment');
    return [...cost_id, ...value, ...attachment, ...exchange_rate, ...currency];
}

function getSupplierCostValidate() {
    let cost_id = $scope.form.supplier_costs.map((e, i) => 'supplier_costs.' + i + '.cost_id');
    let value = $scope.form.supplier_costs.map((e, i) => 'supplier_costs.' + i + '.value');
    return [...cost_id, ...value];
}

function getForeignAllocationValidate() {
    return [];
}

function getInlandCostValidate() {
    let cost_id = $scope.form.inland_costs.map((e, i) => 'inland_costs.' + i + '.cost_id');
    let value = $scope.form.inland_costs.map((e, i) => 'inland_costs.' + i + '.value');
    let attachment = $scope.form.inland_costs.map((e, i) => 'inland_costs.' + i + '.attachment');
    return [...cost_id, ...value, ...attachment];
}

function getProductValidate() {
    let qty = $scope.form.products.map((e, i) => 'products.' + i + '.qty');
    return [...qty];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$(document).on('change', '.foreign_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.foreign_costs[index]._file_name = filename;
    $scope.$apply();
})

$(document).on('change', '.inland_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.inland_costs[index]._file_name = filename;
    $scope.$apply();
})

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

@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchCustomerJs')

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
	$scope.form.customer_id = customer.id;
}
