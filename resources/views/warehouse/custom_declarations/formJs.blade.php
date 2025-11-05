{{-- $scope.currencies = currencies; --}}
$scope.getFileName = getFileName;
$scope.revenue_units = @json(\App\Model\Order\RevenueCollectionAgency::getForSelect());
$scope.treasuries = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.shipping_methods = SHIPPING_METHODS;
$scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
$scope.foreign_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 1)->get()).map(val => ({...val, cost_id: val.id}));
$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.costs = @json(\App\Model\Accounting\Cost::getForSelect());
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.import_export_types = @json(\App\Model\Order\ImportExportType::getForSelect());
$scope.company = @json(auth()->user()->info->company);
$scope.tabs = {
    'template': ['template'],
    'chi_phi': ['promotions', 'product_guarantees', 'costs'],
    'hang_hoa': ['products'],
    'giao_hang': ['shippings', 'payments'],
    'giao_hang_nhanh': ['fast_deliveries']
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key_error in $scope.errors) {
        for (let key_check in $scope.tabs[tab]) {
            if (key_error.startsWith($scope.tabs[tab][key_check])) return true;
        }
    }
    return false;
}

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

$(document).on('change', '.foreign_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.foreign_costs[index]._file_name = filename;
    $scope.$apply();
})

$scope.changeRevenueUnit = function () {
    if (!$scope.form.revenue_unit_id) return false;
    sendRequest({
        type: 'GET',
        url: "{{ route('RevenueCollectionAgency.getTreasury') }}",
        data: {
            revenue_unit_id: $scope.form.revenue_unit_id,
        },
        success: function(response) {
            if (response.success) {
                $scope.treasuries = @json(\App\Model\Sale\Supplier::getForSelect()).filter(val => arrayInclude(response.data, val.id));
                $scope.form.treasury_id = response.data[0];
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.$watch('form.sum_foreign_cost_with_tax', function (newValue, oldValue) {
    console.log(newValue, oldValue);
    if (newValue != oldValue) {
        $scope.form.products.forEach(function (product) {
            product._amount_for_tax = product.amount_for_tax_tmp;
            product.calculateTax();
            product.calculateEnviroment();
        })
    }

})

$scope.sortableOptions = {
    handle: '.handle' // Chỉ cho phép kéo khi giữ vào phần tử có class 'handle'
};
