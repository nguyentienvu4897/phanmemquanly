$scope.loading = {};

$scope.chooseInstallPlan = function(id) {
    sendRequest({
        type: 'GET',
        url: "/admin/tech/install_plans/" + id + "/getDataForSummary",
        success: function(response) {
            if (response.success) {
                if ($scope.form.checkConflictPlan(response.data).result) {
                    toastr.warning($scope.form.checkConflictPlan(response.data).reason);
                } else {
                    $scope.form.addInstallPlan(response.data);
                    toastr.success('Chọn thành công');
                    $scope.$applyAsync();
                }
            } else toastr.warning(response.message);
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        }
    });
}

$scope.searchInstallPlan = new BaseSearchModal({
    title: "Chọn lịch lắp đặt",
    ajax: {
        url: "{!! route('InstallPlan.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'install_summary';
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã"},
        {data: 'contract_code', orderable: false, title: "Hợp đồng"},
        {data: 'customer', orderable: false, title: "Khách hàng"},
        {data: 'created_by', title: "Người lập"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã"},
        {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        {data: 'contract', search_type: "text", placeholder: "Hợp đồng"},
        {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
    ],
    in_modal:true
},
function(obj) {
    $scope.chooseInstallPlan(obj.id);
});

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'nhan_su': getEmployeeValidate,
}

function getEmployeeValidate() {
    let employee_id = $scope.form.employees.map((e, i) => 'employees.' + i + '.employee_id');
    return [...employee_id, 'employees'];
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

$scope.openChecksheetModal = function() {
    $scope.addChecksheet = {};
    $('#addChecksheet').modal('show');
}

$scope.calculateAddChecksheet = function() {
    if (!$scope.addChecksheet || !$scope.addChecksheet.product_id) return $scope.addChecksheet = {};
    $scope.addChecksheet.product = $scope.form.products.find(val => val.product_id == $scope.addChecksheet.product_id);
    $scope.addChecksheet.index = new InstallSummaryProductChecksheetIndex({
        details: $scope.addChecksheet.product.checksheet_details
    }, $scope.addChecksheet.product);
}

$scope.addChecksheetToForm = function() {
    if (!$scope.addChecksheet || !$scope.addChecksheet.product || !$scope.addChecksheet.index) {

    } else {
        $scope.addChecksheet.product.addChecksheetIndex($scope.addChecksheet.index);
    }
    $scope.addChecksheet = {};
    $('#addChecksheet').modal('hide');
}

$scope.getDetail = function(road) {
    if (road.manual_input || !road.road_id || !road.transport_type_id) return;
    sendRequest({
        type: "GET",
        url: "{{ route('MovingNorm.getDetail') }}",
        data: {
            road_id: road.road_id,
            transport_type_id: road.transport_type_id
        },
        success: function(response) {
            if (response.success) {
                road.ticket_price = response.data.ticket_price;
                road.hour = response.data.hour;
                if (!road.real_price) road.real_price = road.norm_price;
            } else toastr.warning(response.message);
        }
    }, $scope)
}

@include('partials.modals.searchEmployee_v2', ['permission' => 'Quản lý lắp đặt', 'callback' => '$scope.chooseManager(obj)'])

$scope.chooseManager = function(obj) {
    if (($scope.form.managers || []).find(val => val.id == obj.id)) return toastr.warning('Đã được chọn');
    $scope.form.addManager(obj);
    $scope.$applyAsync();
}

$scope.getMovingNorm = function() {
    sendRequest({
        type: "GET",
        url: "{{ route('MovingNorm.getData') }}",
        success: function(response) {
            if (response.success) {
               $scope.form.moving_norm = response.data;
            } else toastr.warning(response.message);
        }
    }, $scope)
}

$scope.getMovingNorm();
