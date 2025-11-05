const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 4)->get());
$scope.type_moneys = TYPE_MONEYS;
$scope.types = @json(\App\Model\Customers\WarrantyPaymentRequest::type_for_select());
$scope.type_payments = @json(\App\Model\Customers\WarrantyPaymentRequest::type_payment_for_select());
$scope.device_errors = [];
$scope.addCost = function() {
    let used = [];
    $scope.form.costs.forEach(val => {
        if (val.cost_id) used.push(val.cost_id);
    })
    const available_types = $scope.all_costs.filter(val => !arrayInclude(used, val.id));
    $scope.form.costs.push(new WarrantyReportCost({
        quantity: 1,
        price: 0,
        available_types
    }, $scope))
}

$scope.removeCost = function (index) {
    this.form.costs.splice(index, 1);
}

$scope.totalCost = function () {
    return $scope.form.costs.reduce((a, b) => a + b.total_amount, 0);
}

$scope.setExchangeRate = function () {
    const type_money_id = $scope.form.type_money_id;
    
    let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == type_money_id);
    if (objectIndex === -1) return '';
    $scope.form.exchange_rate = TYPE_MONEYS[objectIndex].exchange_rate;
}

$scope.selectEmployee = function (employee) {
    $scope.form.employee_request = employee;
    $scope.form.warranty_reports = [];
    $scope.$apply();
    $scope.searchEmployee.close();
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Nhân viên bảo hành', 'title' => 'Nhân viên bảo hành', 'callback' => '$scope.selectEmployee(obj)'])

$scope.addWarrantyReport = function(id) {
    sendRequest({
        type: 'GET',
        url: "/admin/customer-care/warranty_reports/" + id + "/getDataForPaymentRequest",
        success: function(response) {
            if (response.success) {
                const e = $scope.form.warranty_report_lists.find(e=> e.id === response.data.id);
                if (!e) {
                    for(let i = 0; i < response.data.items.length; i++) {
                        const item = new WarrantyPaymentRequestDetail(response.data.items[i]);
                        $scope.form.warranty_reports.push(item);
                    }
                    $scope.form.warranty_report_lists.push(response.data);
                    console.log($scope.form);
                    toastr.success('Thêm thành công.');
                } else {
                    toastr.error('Biên bản đã tồn tại.');
                }
                $scope.$apply();
            }
        },
    }, $scope)
}

$scope.removeWarrantyReport = function (obj) {
    $scope.form.warranty_report_lists = $scope.form.warranty_report_lists.filter(wr => wr.id !== obj.id);
    $scope.form.warranty_reports = $scope.form.warranty_reports.filter(wr => wr.warranty_report_id !== obj.id);
}

$scope.totalExternalProducts = function (warranty_report) {
    return warranty_report.external_products.reduce((a, b) => a + (b.quantity * b.price ), 0);
}

$scope.formatCurrency = function(value) {
    return Number(value).toLocaleString('en');
}

$scope.searchWarrantyReport = new BaseSearchModal({
    title: "Biên bản sửa chữa bảo hành",
    ajax: {
        url: "{!! route('warrantyReport.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 3;
            d.employee_id = $scope.form.employee_request.id;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'created_at', title: "Ngày tạo"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
    ]
}, function(obj) {
    $scope.addWarrantyReport(obj.id);
})

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
    let inputId = `#document${$scope.addition_attachments.length-1}`;
    $timeout(function () {
        $(inputId).trigger('click')
    }, 100)
}

$scope.removeFile = function(index) {
    $scope.addition_attachments.splice(index, 1);
}

$(document).on('change', '.valid_approve_document', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[index].name = filename;
    $scope.$apply();
})

$scope.getSubmitData = function (status) {
    let data = {
        type: $scope.form.type,
        type_payment: $scope.form.type_payment,
        type_money_id: $scope.form.type_money_id,
        exchange_rate: $scope.form.exchange_rate,
        reason: $scope.form.reason,
        employee_request_id: $scope.form.employee_request.id,
        note: $scope.form.note,
        status,
        warranty_report_ids: $scope.form.warranty_report_lists.map(wr => wr.id),
        warranty_payment_request_details: $scope.form.warranty_reports.map(val => val.submit_data),
        costs: $scope.form.costs.map(val => val.submit_data)
    }
    data = jsonToFormData(data);

    $scope.form.costs.forEach((val, ic) => {
        if (val.addition_attachments) {
            val.addition_attachments.forEach((a, ia) => {
                if (a.submit_data) data.append(`costs[${ic}][attachments][${ia}]`, a.submit_data);
            })
        }
    })

    $scope.addition_attachments.forEach((val, index) => {
        data.append('attachments[]', $('#document' + index).get(0).files[0]);
    });
    return data;
}
