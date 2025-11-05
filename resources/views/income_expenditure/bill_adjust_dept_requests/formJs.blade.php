{{--<script>--}}
    $scope.customers = @json(\App\Model\Sale\Customer::getForSelect());

    $scope.addBillIncomeReportDetail = function(obj) {
        sendRequest({
            type: 'POST',
            url: `/admin/income-expenditure/bill_income_report/getDataBillIncomeReportDetail`,
            data: obj,
            success: function(response) {
                if (response.success) {
                    $scope.form.bill_income_report_id = response.data.bill_income_report_id;
                    $scope.form.bill_income_report_code = response.data.bill_income_report_code;
                    $scope.form.details =  response.data.details;
                    toastr.success('Thêm thành công!');
                    $scope.$applyAsync();
                } else {
                    toastr.success('Có lỗi xảy ra!');
                }
            }
        }, $scope);
    };

    $scope.search = {
        customer_id: '',
        contract_code: ''
    }

    $scope.detailIndex = '';

    $scope.filter = function () {
        if (!$scope.search.customer_id) {
            toastr.warning('Chưa chọn khách hàng');
            return false;
        }
        sendRequest({
            type: 'GET',
            url: "{{ route('bill_adjust_dept_request.getContractAdjustFrom') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                ...$scope.search,
                request_type: $scope.form.bill_income_report_id ? 'ignore_promotion' : ""
            },
            success: function (response) {
                if (response.success) {
                    $scope.contracts = response.data;
                } else toastr.warning(response.message);
            }
        }, $scope);
    }

    $scope.pageChanged = function() {
        $scope.filter($scope.current.page);
    };

    $scope.apply = function () {
        let [message, type] = $scope.validateInput();
        if (type == 'error') {
            toastr.warning(message);
            return false;
        } else if (type == 'warning') {
            swal({
                title: "Xác nhận!",
                text: message,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-success",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $scope.handleAdjustTo();
                }
            })
        } else {
            $scope.handleAdjustTo();
        }

    }

    $scope.handleAdjustTo = function () {
        let adjust_to = [];
        $scope.contracts.forEach(function (item) {
            if (parseNumberString(item.money_adjusted) > 0) {
                adjust_to.push({
                    customer_new_id: item.customer_id,
                    customer_new_name: item.customer_code+ '-' +item.customer_name,
                    contract_new_id: item.contract_id,
                    contract_new_code: item.contract_code,
                    contract_new_name: item.contract_name,
                    contract_new_created_by: item.contract_created_by,
                    contract_new_type: item.type,
                    contractable_id: item.contract_id,
                    contractable_type: item.contractable_type,
                    money_new: parseNumberString(item.money_adjusted),
                    is_begin: item.is_begin || false,
                    debt_begin: item.debt_begin
                })
            }

            item.product_exports.forEach(function (p) {
                if (parseNumberString(p.money_adjusted) > 0) {
                    adjust_to.push({
                        customer_new_id: item.customer_id,
                        customer_new_name: item.customer_code+ '-' +item.customer_name,
                        contract_new_id: item.contract_id,
                        contract_new_code: item.contract_code,
                        contract_new_name: item.contract_name,
                        contract_new_created_by: item.contract_created_by,
                        contract_new_type: item.type,
                        contractable_id: item.contract_id,
                        contractable_type: item.contractable_type,
                        exportable_id: p.exportable_id,
                        exportable_code: p.exportable_code,
                        exportable_type: p.exportable_type,
                        money_new: parseNumberString(p.money_adjusted),
                    })
                }
            })
        });
        $scope.form.details[$scope.detailIndex].items = $scope.form.details[$scope.detailIndex].items.filter(val => val.customer_new_id != $scope.search.customer_id);
        $scope.form.details[$scope.detailIndex].items = $scope.form.details[$scope.detailIndex].items.concat(adjust_to);
        $scope.$applyAsync();
    }


    $scope.validateInput = function () {
        let message = '';
        let type = '';
        let sum_amount_adjust = 0;
        $scope.contracts.forEach(function (item) {
            item.error = null;
            sum_amount_adjust += parseNumberString(item.money_adjusted);
            if (!item.is_rule_contract && parseNumberString(item.money_adjusted) > 0 && parseNumberString(item.money_adjusted) > parseFloat(item.remain_debt)) {
                message = 'Số tiền điều chỉnh vào hợp đồng không có nợ!';
                type = 'warning';
            }
            if (item.is_rule_contract && item.is_begin && parseNumberString(item.money_adjusted) > 0 && parseNumberString(item.money_adjusted) > parseFloat(item.debt_begin)) {
                message = 'Số tiền điều chỉnh vào hợp đồng không có nợ!';
                type = 'warning';
            }
            item.product_exports.forEach(function (p) {
                p.error = null;
                sum_amount_adjust += parseNumberString(p.money_adjusted);
            })
        });
        if (sum_amount_adjust > parseNumberString($scope.form.details[$scope.detailIndex].money_old)) {
            message = 'Tổng số tiền điều chỉnh đến không được lớn hơn số tiền điều chỉnh từ';
            type = 'error';
        }
        return [message, type];
    }










