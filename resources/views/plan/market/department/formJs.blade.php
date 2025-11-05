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

$scope.filterDepartment = function() {
    swal({
        title: "Nếu bạn thay đổi phòng ban, các thông tin sẽ thay đổi theo!",
        text: "Bạn có chắc chắn muốn thay đổi?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: false
    }, function(isConfirm) {
        if (isConfirm) {
            $scope.filter();
            swal.close();
            $scope.$applyAsync();
            $scope.department_id = $scope.form.department_id;
        } else {
            $scope.form.department_id = $scope.department_id;
            setTimeout(function() {
                $('.department_id').val($scope.department_id).trigger('change');
            }, 0);
            swal.close();
            $scope.$applyAsync();
        }
    })
}

$scope.filterYears = function() {
    $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('plan_market_department.getDataYears') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            year: $scope.form.year,
            department_id: $scope.form.department_id,
        },
        success: function(response) {
            if (response.success) {
                if (response.data.length) {
                    $scope.form.departments = response.data.map(val => new MarketDepartmentEmployeePlan(val));
                } else {
                    $scope.form.departments = [];
                }
                $scope.form.months = response.months;
                $scope.form.count_departments = response.count_departments;
                setTimeout(function() {
                    $('.year_id').trigger('change');
                }, 0);
                // $scope.form.count_departments = response.count_departments;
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

$scope.filter = function() {
    $scope.loading.search = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('plan_market_department.getDataDepartment') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            year: $scope.form.year,
            department_id: $scope.form.department_id,
        },
        success: function(response) {
            if (response.success) {
                if (response.data.length) {
                    $scope.form.departments = response.data.map(val => new MarketDepartmentEmployeePlan(val));
                } else {
                    $scope.form.departments = [];
                }
                $scope.form.count_departments = response.count_departments;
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
