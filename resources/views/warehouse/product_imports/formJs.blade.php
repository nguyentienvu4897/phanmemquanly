{{--<script>--}}
$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.shipping_methods = SHIPPING_METHODS;
$scope.tabs = {
    'hang_hoa': getProductValidate,
    'chi_phi_quoc_te': getForeignCostValidate,
    'phan_bo': getForeignAllocationValidate,
    'chi_phi_noi_dia': getInlandCostValidate,
    'phan_bo_chi_phi': getAllocationValidate,
    'phan_bo_hang_giu': getPrepickValidate,
}

function getForeignCostValidate() {
    let cost_id = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.cost_id');
    let value = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.value');
    let currency = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.currency');
    let exchange_rate = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.exchange_rate');
    let attachment = $scope.form.foreign_costs.map((e, i) => 'foreign_costs.' + i + '.attachment');
    return [...cost_id, ...value, ...attachment];
}

function getPrepickValidate() {
    let expire_date = $scope.form.products.map((e, i) => 'lots.' + i + '.expire_prepick_date');
    return [...expire_date];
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

function getAllocationValidate() {
    return [];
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

$(document).on('change', '.inland_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.inland_costs[index]._file_name = filename;
    $scope.$apply();
})

$(document).on('change', '.pick_up_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.pick_up_costs[index]._file_name = filename;
    $scope.$apply();
})

$scope.addCostDebts = function() {
    $('#form-modal-cost-debts').modal('show');
    $scope.clearData();
}

$scope.addWorks = function() {
    $('#form-modal-works').modal('show');
    $scope.clearData();
}

$scope.editing = {
    code: '',
    name: '',
    note: '',
    status: '1',
};

$('#form-cost-debts').submit(function(e) {
    e.preventDefault();
    let url = "{{ route('cost_debts.store') }}";
    let method = 'post';
    $scope.loading = true;
    $scope.$applyAsync();
    $.ajax({
        url: url,
        type: method,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.editing,
        success: function(response) {
            if (response.success) {
                $scope.cost_debts.push(response.data);
                $scope.form.arrange_delivery.cost_debt = response.data.id;
                $('#form-modal-cost-debts').modal('hide');
                toastr.success(response.message);
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading = false;
            $scope.$applyAsync();
        }
    });
})

$('#form-works').submit(function(e) {
    e.preventDefault();
    let url = "{{ route('works.store') }}";
    let method = 'post';
    $scope.loading = true;
    $scope.$applyAsync();
    $.ajax({
        url: url,
        type: method,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.editing,
        success: function(response) {
            if (response.success) {
                $scope.works.push(response.data);
                $scope.form.arrange_delivery.work = response.data.id;
                $('#form-modal-works').modal('hide');
                toastr.success(response.message);
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading = false;
            $scope.$applyAsync();
        }
    });
})

$scope.clearData = () => {
    for(const item in $scope.editing) {
        $scope.editing[item] = '';
        $scope.editing['status'] = '1';
    }
    $scope.errors = null;
}

$scope.$watch('form.arrange_delivery.total_money', function () {
    if(parseNumberString($scope.form.arrange_delivery.total_money) > 0 && $scope.form.type != 11) {
        let cpvc = {
            cost_id: {{\App\Model\Accounting\Cost::findCostArrange() ? \App\Model\Accounting\Cost::findCostArrange()->id : null}}, // chi phí bốc xếp
            value_before_vat: parseNumberString($scope.form.arrange_delivery.total_money),
            vat_percent: ($scope.form.arrange_delivery.vat),
            value: ($scope.form.arrange_delivery.vat_price),
            supplier_id: ($scope.form.arrange_delivery.supplier_id),
        }
        if(! $scope.form._inland_costs.filter(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}).length) {
            $scope.form._inland_costs.push(new InlandImportCost(cpvc, $scope.form));
        } else {
            var index = $scope.form._inland_costs.indexOf($scope.form._inland_costs.find(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}));
            $scope.form._inland_costs.splice(index, 1);
            $scope.form._inland_costs.push(new InlandImportCost(cpvc, $scope.form));
        }

    } else {
        if($scope.form._inland_costs.filter(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}).length) {
            var index = $scope.form._inland_costs.indexOf($scope.form._inland_costs.find(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}));
            $scope.form._inland_costs.splice(index, 1);
        }

    }
    $scope.$applyAsync();

})

$scope.$watch('form.arrange_delivery.vat', function () {

    if(parseNumberString($scope.form.arrange_delivery.total_money) > 0 && $scope.form.type != 11) {
        let cpvc = {
            cost_id: {{\App\Model\Accounting\Cost::findCostArrange() ? \App\Model\Accounting\Cost::findCostArrange()->id : null}}, // chi phí bốc xếp
            value_before_vat: parseNumberString($scope.form.arrange_delivery.total_money),
            vat_percent: ($scope.form.arrange_delivery.vat),
            value: ($scope.form.arrange_delivery.vat_price),
            supplier_id: ($scope.form.arrange_delivery.supplier_id),
        }
        if(! $scope.form._inland_costs.filter(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}).length) {
            $scope.form._inland_costs.push(new InlandImportCost(cpvc, $scope.form));
        } else {
            var index = $scope.form._inland_costs.indexOf($scope.form._inland_costs.find(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}));
            $scope.form._inland_costs.splice(index, 1);
            $scope.form._inland_costs.push(new InlandImportCost(cpvc, $scope.form));
        }

    } else {
        if($scope.form._inland_costs.filter(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}).length) {
            var index = $scope.form._inland_costs.indexOf($scope.form._inland_costs.find(val => val.cost_id == {{\App\Model\Accounting\Cost::findCostArrange()->id}}));
            $scope.form._inland_costs.splice(index, 1);
        }

    }
    $scope.$applyAsync();

})

$scope.getSupplier = function (supplier_id) {
    return $scope.form.suppliers.find(val => val.id == $scope.form.arrange_delivery.supplier_id);
}

$scope.changeRentType = function () {
    if($scope.form.arrange_delivery.rent_type) {
        $scope.form.arrange_delivery.account = 1561;
        setTimeout(() => {
            $('.arrange-delivery-account').val($scope.form.arrange_delivery.account).trigger('change');
        })
    } else {
        $scope.form.arrange_delivery.account = null;
        $('.arrange-delivery-account').val($scope.form.arrange_delivery.account).trigger('change');
    }

}

$scope.$watch('form.sum_pick_up_cost', function (newValue, oldValue) {
    if (newValue != oldValue) {
        $scope.form.calculatePickUpCost();
    }

})

$scope.$watch('form.sum_inland_cost_before_vat', function (newValue, oldValue) {
    if (newValue != oldValue) {
        $scope.form.calculateInlandCost();
    }

})

$scope.getRowSpanF = function (f) {
    return (f.customers.length + 1) + f.customers.reduce((acc, cur) => {
        return acc + (cur.products.length + 1);
    }, 0) + 1;
}

$scope.getRowSpanC = function (c) {
    return c.products.length + 2;
}
