$scope.searchCustomer = {
    nation_id: VN_ID,
    province_id: "",
    keyword: "",
    short_name: "",
    tax_code: ""
};

$scope.searchCustomerPersonal = {
    phone: ""
};

var searchCustomerTable;

$scope.submitSearchCustomer = function () {
    if (!searchCustomerTable) {
        searchCustomerTable = $('#search-customer-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('searchCustomer') !!}",
				data: function (d) {
					d.nation_id = $scope.searchCustomer.nation_id;
                    d.province_id = $scope.searchCustomer.province_id;
                    d.customer_type = 2;
                    d.keyword = $scope.searchCustomer.keyword;
                    d.short_name = $scope.searchCustomer.short_name;
                    d.tax_code = $scope.searchCustomer.tax_code;
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
				{data: 'code'},
                {data: 'fullname'},
                {data: 'short_name'},
                {data: 'tax_code'},
                {data: 'address', orderable: false},
            ],
        });
    } else searchCustomerTable.draw();
};

$scope.resetSearchCustomer = function() {
    $scope.searchCustomer = {
        nation_id: VN_ID,
        province_id: "",
        keyword: "",
        short_name: "",
        tax_code: ""
    };
    setTimeout(() => {
        $('.select2-modal-search-customer').trigger('change');
    })
    $scope.submitSearchCustomer();
}

$('#search-customer-table tbody').on('click', 'tr', function () {
    var customer = searchCustomerTable.row( this ).data();
    if (!customer) return;
    $scope.setCustomer(jsonCopy(customer));
    $("#searchCustomer").modal('hide');
});

$scope.addCustomers = function() {
    console.log($scope.searchCustomer.nation_id);
    $scope.getProvinces($scope.searchCustomer.nation_id, $scope.searchCustomer, '#search_province');
    $("#searchCustomer").modal('show');
    $scope.searchCustomer = {
        nation_id: VN_ID,
        province_id: "",
        keyword: "",
        short_name: "",
        tax_code: ""
    };
    if ($scope.current_customer && $scope.current_customer.parent && $scope.current_customer.parent.province_id) {
        $scope.searchCustomer.province_id = $scope.current_customer.parent.province_id;
        console.log($scope.searchCustomer.province_id);
        $scope.searchCustomer.disabled = 1;
    }
    $scope.searchCustomerPersonal = {
        phone: ""
    };

    $('[href="#to_chuc"]').tab('show');
    $('#ca_nhan').removeClass('active');
    setTimeout(() => {
        $('.select2-modal-search-customer').trigger('change');
    })
    $scope.submitSearchCustomer();
}

$(document).on('focus', 'select.select2-modal-search-customer', function() {
    $(this).select2({
        dropdownParent: $('#searchCustomer .modal-content')
    }).select2('open');
})

$(document).on('focus', 'select.select2-modal-create-customer', function() {
    $(this).select2({
        dropdownParent: $('#createCustomer .modal-content')
    }).select2('open');
})

$('#createCustomer').on('show.bs.modal', function() {
    $('select.select2-modal-create-customer-multiple').select2({
        dropdownParent: $('#createCustomer .modal-content')
    });
})

var searchCustomerTablePersonal;

$scope.submitSearchCustomerPersonal = function () {
    if (!searchCustomerTablePersonal) {
        searchCustomerTablePersonal = $('#search-customer-table-personal').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('searchCustomer') !!}",
				data: function (d) {
                    d.customer_type = 1;
                    d.phone = $scope.searchCustomerPersonal.phone;
                    d.province_id = $scope.searchCustomer.province_id || '';
                    d.disabled = $scope.searchCustomer.disabled || '';
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, className: "text-center"},
				{data: 'code'},
                {
                    data: 'fullname',
                    render: function(data, type, row) {
                        let result = `<div>${data}</div>`;
                        if (row.registers && row.registers.length) {
                            result = result + `<small class="text-danger"><i>Đã được đăng ký</i></small>`
                        }
                        return result;
                    }
                },
                {data: 'mobile'},
                {data: 'address', orderable: false},
            ],
        });
    } else searchCustomerTablePersonal.draw();
};

$('#search-customer-table-personal tbody').on('click', 'tr', function () {
    var customer = searchCustomerTablePersonal.row( this ).data();
    if (!customer) return;
    if (!$scope.ignoreCustomerRegister && customer.registers && customer.registers.length) return toastr.warning('Đã có người đăng ký');
    $scope.setCustomer(jsonCopy(customer));
    $("#searchCustomer").modal('hide');
});

$scope.showCustomerForm = function() {

    $scope.customer = new Customer({
        _token: CSRF_TOKEN,
        customer_type: 2,
        deputies: [{name: "", role: ""}],
        groups: [],
        nation_id: VN_ID,
        is_modal: true
    });
    $scope.getProvinces($scope.customer.nation_id, $scope.customer);
    setTimeout(() => {
        $('.select2-modal-create-customer-multiple').trigger('change');
        $('.select2-modal-create-customer').trigger('change');
    })
    $scope.customer_errors = null;
    $('#createCustomer').modal('show');
    console.log($scope.nations, 123);
}

@include('partials.customers.customerFormJs')

$scope.createCustomer = function() {
    var url = "{{ route('customerStore') }}";
    $scope.loadingCreateCustomer = true;

    $.ajax({
        type: 'POST',
        url: url,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.customer.submit_data,
        success: function(response) {
            if(response.success) {
                $scope.setCustomer(response.data);
                toastr.success(response.message);
                $('#createCustomer').modal('hide');
                $("#searchCustomer").modal('hide');
            } else {
                toastr.warning(response.message);
                $scope.customer_errors = response.errors;
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingCreateCustomer = false;
            $scope.$applyAsync();
        }
    });
}

$('.customer-tab').on('show.bs.tab', function() {
    let self = this;
    $('.customer-tab').each(function() {
        if (this != self) {
            let target = $(this).attr('href');
            $(target).removeClass('active');
        }
    })
})
