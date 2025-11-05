$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.accounts = @json(\App\Model\Accounting\Account::getForSelect());
$scope.getFileName = getFileName;

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'chi_phi_quoc_te': getForeignCostValidate,
    'chi_phi_quoc_te_khong_tinh_thue': getForeignCostNotTaxValidate,
    'phan_bo': getForeignAllocationValidate,
    'chi_phi_noi_dia': getInlandCostValidate,
}

function getForeignCostNotTaxValidate() {
    let cost_id = $scope.form.foreign_costs_not_tax.map((e, i) => 'foreign_costs_not_tax.' + i + '.cost_id');
    let value_before_vat = $scope.form.foreign_costs_not_tax.map((e, i) => 'foreign_costs_not_tax.' + i + '.value_before_vat');
    let currency_id = $scope.form.foreign_costs_not_tax.map((e, i) => 'foreign_costs_not_tax.' + i + '.currency_id');
    let exchange_rate = $scope.form.foreign_costs_not_tax.map((e, i) => 'foreign_costs_not_tax.' + i + '.exchange_rate');
    let attachment = $scope.form.foreign_costs_not_tax.map((e, i) => 'foreign_costs_not_tax.' + i + '.attachment');
    let supplier_id = $scope.form.foreign_costs_not_tax.map((e, i) => 'foreign_costs_not_tax.' + i + '.supplier_id');
    return [...cost_id, ...value_before_vat, ...attachment, ...exchange_rate, ...currency_id, ...supplier_id];
}

function getForeignCostValidate() {
    let cost_id = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.cost_id');
    let value = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.value');
    let currency_id = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.currency_id');
    let exchange_rate = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.exchange_rate');
    let attachment = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.attachment');
    let supplier_id = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.supplier_id');
    return [...cost_id, ...value, ...attachment, ...exchange_rate, ...currency_id, ...supplier_id];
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
    return [];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$(document).on('change', '.foreign_not_tax_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.foreign_costs_not_tax[index]._file_name = filename;
    $scope.$apply();
})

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
	return $scope.addition_attachments[$scope.addition_attachments.length - 1];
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

$(document).on('change', '#attachments-chooser', function(e) {
    Array.from(this.files).forEach(file => {
        let item = $scope.addFile();
		let index = $scope.addition_attachments.length - 1;
        setTimeout(() => {
            let e = document.getElementById(`document${index}`);
            let dataTransfer = new DataTransfer()
            dataTransfer.items.add(file)
            e.files = dataTransfer.files
            $(e).trigger('change');
        })
    });
    $scope.$apply();
})
