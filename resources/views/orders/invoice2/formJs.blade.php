{{--<script>--}}
$scope.loading = {};
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.nations = @json(\App\Model\Common\Nation::getForSelect());
$scope.getFileName = getFileName;
$scope.ports = @json(App\Model\Order\Port::getForSelect());
$scope.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
$scope.shipping_methods = SHIPPING_METHODS;
$scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);

$scope.tabs = {
    'invoice': ['products', 'promotions', 'product_guarantees', 'costs', 'payments'],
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


$(document).on('change', '.cost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.costs[index]._file_name = filename;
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
