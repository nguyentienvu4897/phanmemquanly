$scope.customers = @json(\App\Model\Sale\Customer::getForSelect());
$scope.type_moneys = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.accounts = ACCOUNTS;
$scope.company_accounts = COMPANY_ACCOUNTS;
$scope.banks = BANKS;
$scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
$scope.works = @json(\App\Model\Accounting\Work::getForSelect());

$scope.addBillAdjustDeptRequest = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/income-expenditure/bill_adjust_dept_requests/${obj.id}/getDataForBillAdjustDept`,
        success: function(response) {
            if (response.success) {
                $scope.form.bill_adjust_dept_request_id = response.data.id;
                $scope.form.bill_adjust_dept_request_code = response.data.code;
                $scope.form.note = response.data.note;
                $scope.form.type_money_id = 1;
                $scope.form.details =  response.data.details;
                $scope.form.tmp_details = response.data.details;
                if (response.data._date_accounting) {
                    $scope.form.date_accounting = response.data._date_accounting;
                }
                toastr.success('Thêm thành công!');
                $scope.$applyAsync();
            } else {
                toastr.success('Có lỗi xảy ra!');
            }
        }
    }, $scope);
};

$scope.addAdditionAccountingRequest = function(obj) {
    sendRequest({
        type: 'GET',
        url: `/admin/income-expenditure/addition_accounting_requests/${obj.id}/getForBillAdjustDept`,
        success: function(response) {
            if (response.success) {
                $scope.form.addition_accounting_request_id = response.data.id;
                $scope.form.addition_accounting_request_code = response.data.code;
                $scope.form.type_money_id = response.data.type_money_id;
                $scope.form.type = response.data.type;
                $scope.form.note = (response.data.type == 7) ? response.data.note : '';
                $scope.form.details =  response.data.details;
                $scope.form.tmp_details = response.data.details;
                $scope.form.date_accounting = response.data.date_accounting;
                console.log(response.data.attachments);
                $scope.form.parent_attachments = (response.data.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
                toastr.success('Thêm thành công!');
                $scope.$applyAsync();
            } else {
                toastr.success('Có lỗi xảy ra!');
            }
        }
    }, $scope);
};

$scope.chooseBillAdjustDeptRequest = new BaseSearchModal({
    title: "Yêu cầu điều chỉnh công nợ",
    ajax: {
        url: "{!! route('bill_adjust_dept_request.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 2;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Mã phiếu"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Mã phiếu yêu cầu điều chỉnh"},
    ]
},
function(obj) {
    $scope.addBillAdjustDeptRequest(obj);
    $scope.$applyAsync();
    toastr.success('Thêm phiếu thành công!');
});

$scope.addMonthlyCommissionAccountingRequest = function(id) {
    sendRequest({
        type: 'GET',
        url: `/admin/sale/monthly_commission_accounting_requests/${id}/getDataForBillAdjustDept`,
        success: function(response) {
            if (response.success) {
                $scope.form.monthly_commission_accounting_request_id = response.data.id;
                $scope.form.monthly_commission_accounting_request_code = response.data.code;
                $scope.form.note = response.data.note;
                $scope.form.type_money_id = 1;
                $scope.form.details =  response.data.details;
                $scope.form.tmp_details = response.data.details;
                toastr.success('Thêm thành công!');
                $scope.$applyAsync();
            } else {
                toastr.success('Có lỗi xảy ra!');
            }
        }
    }, $scope);
};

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
