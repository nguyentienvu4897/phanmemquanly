{{-- <script> --}}
$scope.loading = {};
$scope.data_loading = {};
$scope.hideCreateCustomer = true;
$scope.ignoreCustomerRegister = false;
$scope.error_modal = {};
var searchProductTable;

$scope.tabs = {
    'tab0': ['department_group.0.'],
    'tab1': ['department_group.1.'],
    'tab2': ['department_group.2.'],
    'tab3': ['department_group.3.'],
    'tab4': ['department_group.4.'],
    'tab5': ['department_group.5.'],
    'tab6': ['department_group.6.'],
    'tab7': ['department_group.7.'],
}

$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        const pattern = /department_group\.\d+\./;
        const result = key.match(pattern);
        console.log(result);
        if ($scope.tabs[tab].includes(result[0])) return true;
    }
    return false;
}

$scope.openPlanDetail = function(sale_employee_plan_customer_id) {
    $scope.errors = {};
    $('#modal-detail').modal('show');
    $scope.sale_employee_plan_customer_id = sale_employee_plan_customer_id;
    $scope.getPlanDetail();
    $scope.$applyAsync();
}

$scope.getPlanDetail = function (page = 1) {
    $scope.loading.detail = true;
    $.ajax({
        type: 'POST',
        url: "{{ route('plan_sale_company.getPlanDetail') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            ... $scope.sale_employee_plan_customer_id
        },
        success: function(response) {
            if (response.success) {
                $scope.detail = new SalesEmployeePlan(response, {scope: $scope});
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
        url: "{{ route('plan_sale_company.getDataCompany') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            year: $scope.form.year,
            department_id: $scope.form.department_id,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.departments = response.data.map(val => new SalesCompanyEmployeePlan(val));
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

$scope.filterYears = function() {
            console.log($scope.form.department_id, $scope.form.year);
            $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('plan_sale_company.getDataCompany') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            department_id: $scope.form.department_id,
            year: $scope.form.year,
        },
        success: function(response) {
            if (response.success) {
                $scope.form.months = response.months;
                $scope.form.departments = response.data.map(val => new SalesCompanyDepartmentPlan(val));
                console.log($scope.form.departments);
                setTimeout(function() {
                    $('.year_id').trigger('change');
                }, 0);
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
@include('partials.modals.js.searchCustomerModalProvinceJs')
@include('partials.modals.js.searchEmployeeJs')

$scope.setCurrent = function(customer) {
    $scope.current_customer = customer;
}

$scope.filterDepartment = function() {
    let year = $scope.form.year;
    $scope.form = new BusinessTargetCompany({'year' : year}, {mode: 'create', scope: $scope});
    setTimeout(function() {
            // $('.year_id').val($scope.form.year).trigger('change');
            $('.departmentGroup').val(null).trigger('change');
        }, 0);
    $scope.$applyAsync();
}

$scope.setCustomer = function(customer) {
    // check xem khách hàng tồn tại chưa
    let status = true;
    $scope.current_customer.parent.department_detail.forEach(function (object) {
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

$scope.onInputBlurChange = function (p, c) {
    let exist = p.department_detail.filter(val=> (val.customer_fullname == c.customer_fullname));
    if (exist && exist.length > 1) {
        c.customer_fullname = '';
        toastr.warning('Khách hàng đã tồn tại trong tỉnh thành đã chọn');
        return;
    }
    c.customer_fullname;
    return;
}

$scope.trustAsHtml = function(html) {
    return $sce.trustAsHtml(html);
}
