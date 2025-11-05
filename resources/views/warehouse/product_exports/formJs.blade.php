{{--<script>--}}
$scope.getFileName = getFileName;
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
                $scope.form.work = response.data.id;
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

$scope.changeRentType = function () {
    if($scope.form.arrange_delivery.rent_type) {
        // mặc định tài khoản nợ = 6428
        $scope.form.arrange_delivery.account = 6428;
        setTimeout(() => {
            $('.arrange-delivery-account').val($scope.form.arrange_delivery.account).trigger('change');
        })
    }else {
        $scope.form.arrange_delivery.account = null;
        $('.arrange-delivery-account').val($scope.form.arrange_delivery.account).trigger('change');
    }
};

$scope.tabs = {
    'chung': ['warehouse_export_id', 'product_export_request_id', 'branch_transfer_coefficient', 'note'],
    'boc_xep': ['arrange_delivery', 'executors'],
    'hang_hoa': ['lots'],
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

