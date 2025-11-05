{{-- <script> --}}
$scope.searchAllContract = new BaseSearchModal({
    title: "Hợp đồng/Đơn hàng",
    ajax: {
        url: "{!! route('contract.listContractWaitingSettlementData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'contractable_code', title: "Đơn hàng/Hợp đồng", orderable: false},
        {data: 'valid_date', title: "Ngày hiệu lực"},
        {data: 'product_export_code', title: "Phiếu xuất hàng", orderable: false},
        {data: 'customer_name', title: "Khách hàng", orderable: false}
    ],
    search_columns: [
        {data: 'contractable_code', search_type: "text", placeholder: "Số hợp đồng"},
        {data: 'product_export_request_code', search_type: "text", placeholder: "Số PYCXH"},
        {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
    ],
    in_modal: true
}, function(obj) {
    $scope.chooseContract(obj);
})

$scope.chooseContract = function(parent) {
    swal({
        title: "Nếu bạn thay đổi hợp đồng các thông tin hiện có sẽ bị thay thế!",
        text: "Bạn có chắc chắn muốn thay đổi?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            $scope.form.contractable_id = parent.contractable_id;
            $scope.form.contractable_type = parent.contractable_type;
            $scope.form.product_export_request_code = parent.product_export_request_code;
            $scope.form.product_export_request_id = parent.product_export_request_id;
            getData($scope.form.product_export_request_id);
            $scope.searchAllContract.close();
            $scope.$applyAsync();
        }
    })
};

function getData (product_export_request_id, borrow_sell_request_id) {
    if ($scope.form.contractable_type == '{{ addslashes(\App\Model\Sale\Firm\Contract\FirmContract::class) }}') {
        sendRequest({
            type: 'GET',
            url: `/admin/sale/settlement_contracts/${$scope.form.contractable_id}/checkPromotion`,
            success: function (response) {
                if (!response.success) {
                    swal({
                        title: "Xác nhận!",
                        text: `${response.message}. Nếu tiếp tục sẽ không thể xuất khuyến mại tiếp. Bạn có muốn tiếp tục quyết toán? `,
                        html: true,
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: true,
                        // showLoaderOnConfirm: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                    }, function(isConfirm) {
                        if (isConfirm === false) return false;
                        getParentInfo(product_export_request_id, borrow_sell_request_id);
                    })
                } else {
                    getParentInfo(product_export_request_id, borrow_sell_request_id);
                }
            }
        }, $scope);
    } else {
        getParentInfo(product_export_request_id, borrow_sell_request_id);
    }
}

function getParentInfo(product_export_request_id = null, borrow_sell_request_id = null) {
    if (product_export_request_id || borrow_sell_request_id) {
        $scope.form.showSearchProductExportRequest = true;
        $scope.form.product_export_request_id = product_export_request_id;
        $scope.form.borrow_sell_request_id = borrow_sell_request_id;
    } else {
        $scope.form.showSearchProductExportRequest = false;
    }
    if (!$scope.form.contractable_id) return;
    let url = '{{ route('settlementContract.getDataForSettlementContract') }}'
    let data = {contractable_id: $scope.form.contractable_id, contractable_type: $scope.form.contractable_type, product_export_request_id, borrow_sell_request_id }
    sendRequest({
        type: 'GET',
        url,
        data,
        success: function (response) {
            if (response.success) {
                $scope.form.contractable = response.data;
                console.log($scope.form);
            } else {
                toastr.warning(response.message);
            }
        }
    }, $scope);
}

$scope.str2Number = function (str) {
    return Number(str);
}

$scope.updateDepartmentInfo = function (department, receive_percent = 100, month_percent = null, after_commission_percent = null, index = null) {
    if ($scope.form.isFirmContract || $scope.form.isWrServiceContract) {
        if (month_percent === null) month_percent = Number($scope.form.settlement_info.department_main.month_percent);
        if (after_commission_percent === null) after_commission_percent = Number($scope.form.settlement_info.department_main.after_commission_percent);
        // theo xuất hàng
        let department_export = index === null ? $scope.form.export_info.department_main : $scope.form.export_info.departments_support[index];
        const export_month_amount = Number(department_export.commission_sale) * month_percent / 100;
        department_export.month_amount = export_month_amount;
        department_export.month_employee_amount = export_month_amount * department_export.month_employee_percent / 100;
        department_export.month_part_lead_amount = export_month_amount * department_export.month_part_lead_percent / 100;
        department_export.month_department_lead_amount = export_month_amount * department_export.month_department_lead_percent / 100;

        const export_after_commission_amount = Number(department_export.commission_sale) * after_commission_percent / 100;
        department_export.after_commission_amount = export_after_commission_amount
        department_export.after_settlement_employee_amount = export_after_commission_amount * department_export.month_employee_percent / 100;
        department_export.after_settlement_part_lead_amount = export_after_commission_amount * department_export.month_part_lead_percent / 100;
        department_export.after_settlement_department_lead_amount = export_after_commission_amount * department_export.month_department_lead_percent / 100;

        department_export.commission_get = export_month_amount + export_after_commission_amount;
        department_export.total_commission_get_diff = department_export.commission_get + Number(department_export.diff)
        if (index === null) {
            $scope.form.export_info.department_main = department_export;
        } else {
            $scope.form.export_info.departments_support[index] = department_export;
        }

        // theo quyết toán thực tế
        department.settlement_commission_get_percent = month_percent + after_commission_percent * receive_percent / 100;
        department.settlement_month_percent = month_percent;
        department.settlement_after_commission_percent = after_commission_percent * receive_percent / 100;
        let department_settlement = index === null ? $scope.form.settlement_info.department_main : $scope.form.settlement_info.departments_support[index];
        const settlement_month_amount= department_settlement.commission_sale * month_percent / 100;
        department_settlement.month_amount = settlement_month_amount;
        department_settlement.month_employee_amount = settlement_month_amount * department_settlement.month_employee_percent / 100;
        department_settlement.month_part_lead_amount = settlement_month_amount * department_settlement.month_part_lead_percent / 100;
        department_settlement.month_department_lead_amount = settlement_month_amount * department_settlement.month_department_lead_percent / 100;

        const settlement_after_commission_amount = department_settlement.commission_sale * after_commission_percent / 100 * receive_percent / 100;
        department_settlement.after_commission_amount = settlement_after_commission_amount;
        department_settlement.after_settlement_employee_amount = settlement_after_commission_amount * department_settlement.month_employee_percent / 100;
        department_settlement.after_settlement_part_lead_amount = settlement_after_commission_amount * department_settlement.month_part_lead_percent / 100;
        department_settlement.after_settlement_department_lead_amount = settlement_after_commission_amount * department_settlement.month_department_lead_percent / 100;

        department_settlement.commission_get = settlement_month_amount + settlement_after_commission_amount;
        department_settlement.total_commission_get_diff = department_settlement.commission_get + Number(department_settlement.diff)
        if (index === null) {
            $scope.form.settlement_info.department_main = department_settlement;
        } else {
            $scope.form.settlement_info.departments_support[index] = department_settlement;
        }

        // theo phụ lục giảm - chỉ set giá trị duy nhất 1 lần theo quyết toán
        let department_annex = index === null ? $scope.form.annex_info.department_main : $scope.form.annex_info.departments_support[index];
        if (department_annex.month_amount === undefined) {
            const annex_month_amount = Number(department_annex.commission_sale) * department_annex.month_percent / 100;
            department_annex.month_amount = annex_month_amount;
            department_annex.month_employee_amount = annex_month_amount * department_annex.month_employee_percent / 100;
            department_annex.month_part_lead_amount = annex_month_amount * department_annex.month_part_lead_percent / 100;
            department_annex.month_department_lead_amount = annex_month_amount * department_annex.month_department_lead_percent / 100;

            const annex_after_commission_amount = Number(department_annex.commission_sale) * department_annex.after_commission_percent / 100;
            department_annex.after_commission_amount = annex_after_commission_amount
            department_annex.after_settlement_employee_amount = annex_after_commission_amount * department_annex.month_employee_percent / 100;
            department_annex.after_settlement_part_lead_amount = annex_after_commission_amount * department_annex.month_part_lead_percent / 100;
            department_annex.after_settlement_department_lead_amount = annex_after_commission_amount * department_annex.month_department_lead_percent / 100;

            department_annex.commission_get = annex_month_amount + annex_after_commission_amount;
            department_annex.total_commission_get_diff = department_annex.commission_get + Number(department_annex.diff)
            if (index === null) {
                $scope.form.annex_info.department_main = department_annex;
            } else {
                $scope.form.annex_info.departments_support[index] = department_annex;
            }
        }

        // chênh lệch

        let department_diff = index === null ? $scope.form.diff_info.department_main : $scope.form.diff_info.departments_support[index];
        department_diff.month_amount = department_export.month_amount - department.month_amount + department_annex.month_amount;
        department_diff.month_employee_amount = department_export.month_employee_amount - department.month_employee_amount + department_annex.month_employee_amount;
        department_diff.month_part_lead_amount = department_export.month_part_lead_amount - department.month_part_lead_amount + department_annex.month_part_lead_amount;
        department_diff.month_department_lead_amount = department_export.month_department_lead_amount - department.month_department_lead_amount + department_annex.month_department_lead_amount;
        department_diff.after_commission_amount = department_export.after_commission_amount - department.after_commission_amount + department_annex.after_commission_amount;
        department_diff.after_settlement_employee_amount = department_export.after_settlement_employee_amount - department.after_settlement_employee_amount + department_annex.after_settlement_employee_amount;
        department_diff.after_settlement_part_lead_amount = department_export.after_settlement_part_lead_amount - department.after_settlement_part_lead_amount + department_annex.after_settlement_part_lead_amount;
        department_diff.after_settlement_department_lead_amount = department_export.after_settlement_department_lead_amount - department.after_settlement_department_lead_amount + department_annex.after_settlement_department_lead_amount;
        department_diff.commission_get = department_export.commission_get - department.commission_get + department_annex.commission_get;
        department_diff.total_commission_get_diff = department_export.total_commission_get_diff - department.total_commission_get_diff + department_annex.total_commission_get_diff;
        if (index === null) {
            $scope.form.diff_info.department_main = department_diff;
        } else {
            $scope.form.diff_info.departments_support[index] = department_diff;
        }

        return department
    } else {
        if (month_percent === null) month_percent = Number(department.settlement.month_percent);
        if (after_commission_percent === null) after_commission_percent = Number(department.settlement.after_commission_percent);
        // theo xuất hàng
        const export_month_amount = Number(department.export.commission_sale) * month_percent / 100;
        department.export_month_amount = export_month_amount;
        department.export_month_employee_amount = export_month_amount * department.month_employee_percent / 100;
        department.export_month_part_lead_amount = export_month_amount * department.month_part_lead_percent / 100;
        department.export_month_department_lead_amount = export_month_amount * department.month_department_lead_percent / 100;

        const export_after_commission_amount = Number(department.export.commission_sale) * after_commission_percent / 100;
        department.export_after_commission_amount = export_after_commission_amount
        department.export_after_settlement_employee_amount = export_after_commission_amount * department.month_employee_percent / 100;
        department.export_after_settlement_part_lead_amount = export_after_commission_amount * department.month_part_lead_percent / 100;
        department.export_after_settlement_department_lead_amount = export_after_commission_amount * department.month_department_lead_percent / 100;

        department.export_commission_get = export_month_amount + export_after_commission_amount;
        department.export_total_commission_get_diff = department.export_commission_get + Number(department.export.diff)

        // theo quyết toán thực tế
        department.settlement_commission_get_percent = month_percent + after_commission_percent * receive_percent / 100;

        department.settlement_month_percent = month_percent;
        const settlement_month_amount= department.settlement.commission_sale * month_percent / 100;
        department.settlement_month_amount = settlement_month_amount;
        department.settlement_month_employee_amount = settlement_month_amount * department.month_employee_percent / 100;
        department.settlement_month_part_lead_amount = settlement_month_amount * department.month_part_lead_percent / 100;
        department.settlement_month_department_lead_amount = settlement_month_amount * department.month_department_lead_percent / 100;

        department.settlement_after_commission_percent = after_commission_percent * receive_percent / 100;
        const settlement_after_commission_amount = department.settlement.commission_sale * after_commission_percent / 100 * receive_percent / 100;
        department.settlement_after_commission_amount = settlement_after_commission_amount;
        department.settlement_after_settlement_employee_amount = settlement_after_commission_amount * department.month_employee_percent / 100;
        department.settlement_after_settlement_part_lead_amount = settlement_after_commission_amount * department.month_part_lead_percent / 100;
        department.settlement_after_settlement_department_lead_amount = settlement_after_commission_amount * department.month_department_lead_percent / 100;

        department.settlement_commission_get = settlement_month_amount + settlement_after_commission_amount;
        department.settlement_total_commission_get_diff = department.settlement_commission_get + Number(department.settlement.diff)

        // theo phụ lục giảm - chỉ set giá trị duy nhất 1 lần theo quyết toán
        if (department.annex_month_amount === undefined && department.annex) {
            const annex_month_amount = Number(department.annex.commission_sale) * department.annex.month_percent / 100;
            department.annex_month_amount = annex_month_amount;
            department.annex_month_employee_amount = annex_month_amount * department.month_employee_percent / 100;
            department.annex_month_part_lead_amount = annex_month_amount * department.month_part_lead_percent / 100;
            department.annex_month_department_lead_amount = annex_month_amount * department.month_department_lead_percent / 100;

            const annex_after_commission_amount = Number(department.annex.commission_sale) * department.annex.after_commission_percent / 100;
            department.annex_after_commission_amount = annex_after_commission_amount
            department.annex_after_settlement_employee_amount = annex_after_commission_amount * department.month_employee_percent / 100;
            department.annex_after_settlement_part_lead_amount = annex_after_commission_amount * department.month_part_lead_percent / 100;
            department.annex_after_settlement_department_lead_amount = annex_after_commission_amount * department.month_department_lead_percent / 100;

            department.annex_commission_get = annex_month_amount + annex_after_commission_amount;
            department.annex_total_commission_get_diff = department.annex_commission_get + Number(department.annex.diff)
        }
        return department;
    }
}

$scope.$watch('[form.settlement_month_percent, form.settlement_after_commission_percent]', function () {
    const department = $scope.form.support_accounting?.department_main;
    if (department && (Number($scope.form.settlement_month_percent) || Number($scope.form.settlement_after_commission_percent))) {
        $scope.form.receive_percent = 100;
        $scope.form.support_accounting.department_main = $scope.updateDepartmentInfo(department, 100, Number($scope.form.settlement_month_percent), Number($scope.form.settlement_after_commission_percent));
        for (let i = 0; i < $scope.form.support_accounting.departments_support.length; i++) {
            let d = $scope.form.support_accounting.departments_support[i];
            $scope.form.support_accounting.departments_support[i] = $scope.updateDepartmentInfo(d, 100, Number($scope.form.settlement_month_percent), Number($scope.form.settlement_after_commission_percent), i);
        }
    }

})

$scope.$watch('form.receive_percent', function (value) {
    let month_percent = after_commission_percent  = null;
    const department = $scope.form.support_accounting?.department_main;
    if ($scope.form.status == 5) {
        value = 100;
        if ($scope.form.isFirmContract || $scope.form.isWrServiceContract) {
            const settlement_department_main = $scope.form.settlement_info.department_main;
            if (settlement_department_main.receive_percent != 100) {
                month_percent = Number(settlement_department_main.month_percent);
                after_commission_percent = Number(settlement_department_main.after_commission_percent);
            }
        } else {
            if (department.settlement.receive_percent != 100) {
                month_percent = Number(department.settlement.month_percent);
                after_commission_percent = Number(department.after_commission_percent) * department.settlement.receive_percent / 100;
            }
        }
    }
    const receive_percent = value || 0;

    if (department) {
        $scope.form.support_accounting.department_main = $scope.updateDepartmentInfo(department, receive_percent, month_percent, after_commission_percent);
        for (let i = 0; i < $scope.form.support_accounting.departments_support.length; i++) {
            let d = $scope.form.support_accounting.departments_support[i];
            $scope.form.support_accounting.departments_support[i] = $scope.updateDepartmentInfo(d, receive_percent, month_percent, after_commission_percent, i);
        }
    }

})
