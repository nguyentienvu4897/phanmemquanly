{{-- <script> --}}
$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = false;
$scope.ignoreCustomerRegister = true;
var searchProductTable;

$scope.tabs = {
    'employees': ['employees'],
    'market_month' : [],
    'market': [],
}

$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab].includes(key)) return true;
    }
    return false;
}

$scope.openPlanDetail = function(market_employee_plan_customer_id) {
    $scope.errors = {};
    $('#modal-detail').modal('show');
    $scope.market_employee_plan_customer_id = market_employee_plan_customer_id;
    $scope.getPlanDetail();
    $scope.$applyAsync();
}

$scope.getPlanDetail = function (page = 1) {
    $scope.loading.detail = true;
    $.ajax({
        type: 'POST',
        url: "{{ route('plan_market_company.getPlanDetail') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            ... $scope.market_employee_plan_customer_id
        },
        success: function(response) {
            if (response.success) {
                $scope.detail = new MarketEmployeePlan(response, {scope: $scope});
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.detail = false;
            $scope.$applyAsync();
        }
    });
}

$scope.filterDepartment = function() {
    $scope.filter();
    $scope.$applyAsync();
}

$scope.filter = function() {
    $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('plan_market_company.getDataCompany') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            year: $scope.form.year,
            department_id: $scope.form.department_id,
        },
        success: function(response) {
            if (response.success) {
                if (response.data) {
                    $scope.form.departments = response.data.map(val => new MarketCompanyEmployeePlan(val));
                } else {
                    $scope.form.departments = [];
                }
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading.search = false;
            $scope.$applyAsync();
        }
    });
}

$scope.resetSearchProduct = function() {
    $scope.search = {
        name: "",
        code: "",
        model: "",
        product_type: "",
        product_cate: "",
        brand_id: "",
        group_id: "",
        origin_id: "",
        scope_id: "",
        chapter_id: "",
        job_group_id: "",
        job_cluster_id: "",
        barcode: ""
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
        $('.select2-model-in-modal').val('').trigger('change');
    })
    $scope.submitSearch();
}


$(document).on('focusin', '.product-fancy', function() {
    $("a.fancybox", this).fancybox();
})

@include('partials.modals.js.searchContactJs')
@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.searchEmployeeJs')

$scope.setCurrent = function(customer) {
    $scope.current_customer = customer;
}

$scope.setCustomer = function(customer) {
    // check xem khách hàng tồn tại chưa
    let status = true;
    $scope.current_customer.parent.customers.forEach(function (object) {
        if (object == $scope.current_customer) {
            return;
        };
        if (customer.id == object.customer_id) {
            status = false;
        }
    });
    if (!status) {
        toastr.warning('Khách hàng đã tồn tại trong tỉnh thành đã chọn');
        return false;
    }
    $scope.current_customer.customer_name = customer.fullname;
    $scope.current_customer.customer_code = customer.code;
    $scope.current_customer.customer_id = customer.id;
}

$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}
