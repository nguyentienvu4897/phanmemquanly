$scope.types = @json(\App\Model\IncomeExpenditure\AdditionAccountingRequest::type_for_select());
$scope.discrepancyTypes = @json(\App\Model\IncomeExpenditure\AdditionAccountingRequest::type_for_discrepancy_select());
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
$scope.type_moneys = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.getFileName = getFileName;
$scope.chooseFirmWarrantyConfirm = new BaseSearchModal({
    title: "Phiếu xác nhận bảo hành",
    ajax: {
        url: "{!! route('firmWarrantyConfirm.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 3;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'created_by', title: "Người lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        {data: 'created_by', search_type: "select", placeholder: "Người lập",
            column_data: EMPLOYEES
        },
    ]
},
function(obj) {
    $scope.getDataFirmWarrantyConfirm(obj);
    toastr.success('Thêm thành công');
    $scope.$applyAsync();
});

$scope.getDataFirmWarrantyConfirm = function (obj) {
    $scope.loading = true;
    $.ajax({
        type: 'GET',
        url: `/admin/orders/firm_warranty_confirms/${obj.id}/getDataAdditionAccountingRequest`,
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        success: function(response) {
            if (response.success) {
                $scope.form.money = response.data.total_amount_confirm;
                $scope.form.firm_warranty_confirm_id = response.data.id;
                $scope.form.firm_warranty_confirm_code = response.data.code;
                $scope.form.supplier_id = response.data.supplier_id;
                $scope.form.supplier_code = response.data.supplier_code;
                $scope.form.supplier_name = response.data.supplier_name;
                $scope.$applyAsync();
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loading = false;
            $scope.$applyAsync();
        }
    });
}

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
    console.log(obj);
    $scope.form.customer_id = obj.id;
    $scope.form.customer_name = obj.fullname;
    $scope.form.customer_code = obj.code;
    toastr.success('Thêm thành công');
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
    $scope.form.supplier_id = obj.id;
    $scope.form.supplier_name = obj.fullname;
    $scope.form.supplier_code = obj.code;
    toastr.success('Thêm thành công');
    $scope.$applyAsync();
});

$scope.chooseEmployee = new BaseSearchModal({
    title: "Nhà cung cấp",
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
    $scope.form.employee_id = obj.id;
    $scope.form.employee_name = obj.fullname;
    $scope.form.employee_code = obj.code;
    toastr.success('Thêm thành công');
    $scope.$applyAsync();
});

$scope.changeObjectType = function () {
    $scope.form.supplier_id = '';
    $scope.form.supplier_code = '';
    $scope.form.supplier_name = '';
    $scope.form.customer_id = '';
    $scope.form.customer_code = '';
    $scope.form.customer_name = '';
    $scope.form.employee_id = '';
    $scope.form.employee_code = '';
    $scope.form.employee_name = '';
}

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

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Phiếu báo hàng thiếu nhập kho",
    ajax: {
        url: "{!! route('inventory.discrepancy.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = 'all';
            d.status = 5;
            d.accounting = 1;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: 'STT'},
        {data: 'code', title: 'Số phiếu'},
        {data: 'warehouse_import_code', title: 'Phiếu nhập kho'},
        {data: 'product_import_request_code', title: 'Yêu cầu nhập'},
        {data: 'inland_buy_contract_new_code', title: 'Số hợp đồng'},
    ],
    search_columns: [
        {data: 'warehouse_import_code', search_type: "text", placeholder: "Phiếu nhập kho"},
        {data: 'code', search_type: "text", placeholder: "Số phiếu"},
    ]
}, function(obj) {
    let id = obj.id;
    $scope.addQuotationParent(id);
});

$scope.addQuotationParent = function(id) {
    sendRequest({
        type: 'GET',
        url: `/admin/inventory/discrepancy/${id}/getInformationDiscrepancy`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;

                if (response.data.supplier.length > 1) {
                    $scope.supplier_ids = response.data.supplier;
                } else {
                    $scope.supplier_ids = [];
                    $scope.form.supplier_id = response.data.supplier[0].id;
                    $scope.form.supplier_code = response.data.supplier[0].code;
                    $scope.form.supplier_name = response.data.supplier[0].name;
                }
                $scope.form.money = response.data.amount;
                $scope.form.currency = response.data.currency;
                $scope.form.inventory_discrepancy_handling_import_id = response.data.id;
                $scope.form.inventory_discrepancy_handling_import_code = response.data.code;
                toastr.success("Thêm thành công");
                $scope.$applyAsync();
            } else {
                $scope.errors = response.errors;
                toastr.warning(response.message);
            }
        },
    });
};

$scope.ClearType = function() {
    $scope.supplier_ids = [];
    $scope.form.firm_warranty_confirm_code = null;
    $scope.form.firm_warranty_confirm_id = null;
    $scope.form.supplier_code = null;
    $scope.form.supplier_name = null;
    $scope.form.supplier_id = null;
    $scope.form.customer_code = null;
    $scope.form.customer_name = null;
    $scope.form.object_type = null;
    $scope.form.customer_id = null;
    $scope.form.money = null;
    $scope.form.currency = null;
    $scope.form.inventory_discrepancy_handling_import_code = null;
    $scope.form.inventory_discrepancy_handling_import_id = null;
    $scope.form.details = [];
    setTimeout(function() {
        $('#supplier_ids').val("").trigger('change');
        $('#object_type').val("").trigger('change');
    }, 0);
}




