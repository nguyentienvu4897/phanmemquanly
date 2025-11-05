{{--<script>--}}
$scope.types = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_for_select([3,4,10]));
$scope.type_alls = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_for_select());
$scope.type_payments = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_payment_for_select());
$scope.costs = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::cost_for_select());
$scope.type_contract_imports = @json(\App\Model\IncomeExpenditure\BillPaymentRequest::type_contract_import_for_select());
$scope.type_moneys = TYPE_MONEYS;
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
$scope.works = @json(\App\Model\Accounting\Work::getForPayment());
$scope.getFileName = getFileName;
$scope.addDetail = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/contracts/${obj.id}/getDataForBillIncomeRequest`,
        success: function(response) {
            if (response.success) {
                $scope.form.addDetail(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};
$scope.addInfoCustomer = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/customers/${obj.id}/getDataCustomer`,
            success: function(response) {
            if (response.success) {
                $scope.form.customer_id = response.data.id;
                $scope.form.customer_name = response.data.fullname;
                $scope.form.customer_code = response.data.code;
                $scope.form.customer_accounts = response.data.customer_accounts;
                if ($scope.form.customer_accounts.length == 1) {
                    $scope.form.account_number = response.data.customer_accounts[0].account_number;
                    $scope.form.account_name = response.data.customer_accounts[0].account_name;
                    $scope.form.bank_name = response.data.customer_accounts[0].bank_name;
                    $scope.form.bank_branch = response.data.customer_accounts[0].bank_branch;
                    $scope.form.bank_province_name = response.data.customer_accounts[0].bank_province ? response.data.customer_accounts[0].bank_province.name : '';
                    $scope.form.bank_province_id = response.data.customer_accounts[0].bank_province_id;
                }
                toastr.success('Thêm thành công');
            } else {
                toastr.warning('Thêm khách hàng thất bại');
            }
        }
    }, $scope);
}

$scope.showDeliveryTrip = function (deliveryTrip) {
    $.ajax({
        type: 'GET',
        url: "{{route('bill_payment_request.getDeliveryTripDetail')}}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            delivery_trip_id: deliveryTrip.delivery_trip_id,
            other_delivery_trip_id: deliveryTrip.other_delivery_trip_id,
        },
        success: function (response) {
            if (response.success) {
                $scope.delivery_trip = response.data;
                $scope.detail = deliveryTrip;
            } else {
                toastr.warning(response.message);
            }
        },
        error: function () {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function () {
            $scope.loadingAll = false;
            $scope.$applyAsync();

            console.log($scope.detail)
            $("#detailDeliveryTrip").modal('show');
        }
    });

}

$scope.addInfoEmployee = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/employees/${obj.id}/getDataEmployee`,
        success: function(response) {
            if (response.success) {
                $scope.form.employee_id = response.data.id;
                $scope.form.employee_name = response.data.info.fullname;
                $scope.form.employee_code = response.data.info.code;
                $scope.form.account_number = response.data.info.account_number;
                $scope.form.account_name = response.data.info.account_name;
                $scope.form.bank_name = response.data.info.bank_name;
                $scope.form.bank_branch = response.data.info.bank_branch;
                $scope.form.bank_province_name = response.data.info.bank_province ? response.data.info.bank_province.name : '';
                $scope.form.bank_province_id = response.data.info.bank_province ? response.data.info.bank_province.id : '';
                toastr.success('Thêm thành công');
            } else {
                toastr.warning('Thêm nhân viên thất bại');
            }
        }
    }, $scope);
}
$scope.addInfoSupplier = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/suppliers/${obj.id}/getDataSupplier`,
            success: function(response) {
            if (response.success) {
                $scope.form.clearInfoBank();
                $scope.form.supplier_id = response.data.id;
                $scope.form.supplier_name = response.data.fullname;
                $scope.form.supplier_code = response.data.code;
                $scope.form.supplier_type = response.data.type;
                if ($scope.form.supplier_type == 3) {
                    $scope.form.banks = response.data.supplier_banks.filter(val => val.is_main == 1);
                    $scope.form.mid_banks = response.data.supplier_banks.filter(val => val.is_main == 0);
                } else {
                    $scope.form.account_number = response.data.account_number;
                    $scope.form.account_name = response.data.account_name;
                    $scope.form.bank_name = response.data.bank_name;
                    $scope.form.bank_branch = response.data.bank_branch;
                    $scope.form.bank_province_name = response.data.bank_province ? response.data.bank_province.name : '';
                    $scope.form.bank_province_id = response.data.bank_province ? response.data.bank_province.id : '';
                }

                if (!$scope.form.type_delivery) {
                    if ($scope.form.has_contract == 0) {
                        if (response.data.payment_money <= 0) {
                            toastr.warning('Không có nợ cần phải thanh toán');
                        } else {
                            $scope.form.details[0].payment_money = response.data.payment_money;
                        }
                    }
                }

                toastr.success('Thêm thành công');

            } else {
                toastr.warning('Thêm nhà cung cấp thất bại');
            }
        }
    }, $scope);
}

$scope.getDetails = function() {
    $scope.loading.search = true;
    if (!$scope.form.to_date) {
        toastr.warning('Chưa chọn đến ngày!');
        return false;
    }
    if (!$scope.form.supplier_id) {
        toastr.warning('Chưa chọn nhà cung cấp!');
        return false;
    }
    $.ajax({
        type: 'GET',
        url: "{{ route('bill_payment_request.getDeliveryTripAccountingDetails') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: {
            to_date: $scope.form.to_date,
            supplier_id: $scope.form.supplier_id
        },
        success: function(response) {
            if (response.success) {
                if (response.data.length == 0) {
                    toastr.warning('Không có dữ liệu!');
                    return false;
                }

                $scope.form.details = response.data;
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


$scope.openModalSearchContract = () => {
    if (!$scope.form.customer_id) {
        toastr.warning('Chưa chọn khách hàng');
        return false;
    }
    $scope.showModalChooseContract.open();

}
$scope.showModalChooseContract = new BaseSearchModal({
    title: "Đơn hàng/Hợp đồng",
    ajax: {
        url: "{!! route('contract.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.customer = $scope.form.customer_id;
            d.has_dept = 1;
            d.type = 'create_bill';
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số đơn hàng/Hợp đồng"},
        {data: 'created_at', title: "Ngày lập"},
        {data: 'payed_cost', title: "Giá trị hợp đồng"},
        {data: 'dept_after_income_money', title: "Số tiền còn nợ"}
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
    ]
}, function(obj) {
    $scope.addDetail(obj);
});

$scope.chooseCustomer = new BaseSearchModal({
    title: "Khách hàng",
    ajax: {
        url: "{!! route('searchCustomer') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'all';
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã khách hàng"},
        {data: 'fullname', title: "Tên khách hàng"},
        {data: 'customer_type', title: "Loại khách hàng"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã khách hàng"},
        {data: 'fullname', search_type: "text", placeholder: "Tên khách hàng"},
    ]
},
function(obj) {
    $scope.addInfoCustomer(obj);
    $scope.$applyAsync();
});

$scope.chooseEmployee = new BaseSearchModal({
    title: "Khách hàng",
    ajax: {
        url: "{!! route('searchAllEmployee') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã nhân viên"},
        {data: 'fullname', title: "Tên nhân viên"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
        {data: 'fullname', search_type: "text", placeholder: "Tên nhân viên"},
    ]
},
function(obj) {
    $scope.addInfoEmployee(obj);
    $scope.$applyAsync();
});

$scope.chooseSupplier = new BaseSearchModal({
    title: "Nhà cung cấp",
    ajax: {
        url: "{!! route('suppliers.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã nhà cung cấp"},
        {data: 'fullname', title: "Tên nhà cung cấp"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã nhà cung cấp"},
        {data: 'name', search_type: "text", placeholder: "Tên nhà cung cấp"},
    ]
},
function(obj) {
    $scope.addInfoSupplier(obj);
    $scope.$applyAsync();
});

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





