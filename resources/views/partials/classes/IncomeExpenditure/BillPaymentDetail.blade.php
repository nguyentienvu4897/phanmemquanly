@include('partials.classes.IncomeExpenditure.BillPaymentDetailProductExportRequest')
<script>
    class BillPaymentDetail extends BaseChildClass {

        before(form) {
            // if (this.mode == 'create') {
                this.no_set = ['product_export_requests', 'payment_money_request_exchange', 'payment_money_approve_exchange'];
            // }
        }

        after(form) {
            if (form.payment_money_chief_accountant) {
                this.payment_money_request = form.payment_money_chief_accountant;
            }
            if (!this.payment_money_approve && this.mode != 'show') {
                this.payment_money_approve = form.payment_money_request > 0 ? form.payment_money_request : 0;
            }

            if (!this.account_dept && this.parent.bill_payment_request.type_payment != 2) { // phiếu chi
                if (this.parent.bill_payment_request.type == 3) {
                    this.account_dept = 117;
                } else if (this.parent.bill_payment_request.type == 12 || this.parent.bill_payment_request.type == 1) {
                    this.account_dept = 99;
                } else if (this.parent.type == 4) {
                    this.payment_money_request = form.payment_money_request;
                    if (this.mode == 'create') {
                        this.account_dept = 116;
                    }
                } else {
                    this.account_dept = 22;
                }
            }
            if (this.parent.bill_payment_request.type == 6) {
                if (this.has_invoice) {
                    this.account_dept = 116;
                } else {
                    this.account_dept = 305;
                }
            }


            this.product_export_requests = form.product_export_requests;

        }

        autoFill = (index) => {
            let self = this;
            if (index == 0) {
                this.parent.details.forEach (function (val, i) {
                    val.account_dept = self.account_dept;
                    val.fetchData(i);
                })
                setTimeout(() => {
                    $('.select-account').trigger('change');
                }, 1);
            }
        }

        fetchData = (index = 0) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: "{{ route('bill_payment.getDataPaymentEmployee') }}",
                data: {
                    department_id: self.parent.payment_department_id,
                    employee_id: self.employee_id,
                    account_id: self.account_dept,
                },
                success: function (response) {
                    if (response.success) {
                        let data = response.data.details[0];
                        self.diff_employee = data?.diff_employee || 0;
                        self.commission_month = data?.commission_month || 0;
                        self.commission_quarter = data?.commission_quarter || 0;
                        self.commission_bonus_quarter = data?.commission_bonus_quarter || 0;
                        self.delivery_money = data?.delivery_money || 0;
                        self.other_cost = data?.other_cost || 0;
                        self.payment_money_request = data?.payment_money_request || 0;
                        if (self.mode == 'create') {
                            self.payment_money_approve = data?.payment_money_approve || 0;
                            self.payment_diff_employee = data?.payment_diff_employee || 0;
                            self.payment_commission_month = data?.payment_commission_month || 0;
                            self.payment_commission_quarter = data?.payment_commission_quarter || 0;
                            self.payment_commission_bonus_quarter = data?.payment_commission_bonus_quarter || 0;
                            self.payment_delivery_money = data?.payment_delivery_money || 0;
                            self.payment_other_cost = data?.payment_other_cost || 0;
                        }

                    } else {
                        toastr.warning(response.message);
                    }
                },
            }, self.scope);
        }


        get account_name () {
            let indexObj = ACCOUNTS.findIndex(val => val.id == this.account_dept);
            if (indexObj != -1) {
                return ACCOUNTS[indexObj].account_name;
            }
            return null;
        }

        set payment_money_request(value) {
            this._payment_money_request = value ? parseNumberString(value) : 0;
            this._payment_money_request_exchange = this._payment_money_request * this.parent._exchange_rate;
        }

        get payment_money_request() {
            return this._payment_money_request ? roundNumber(this._payment_money_request, 2).toLocaleString('en') : 0;
        }

        // set payment_money_request_exchange(value) {
        //     this._payment_money_request_exchange = value ? parseNumberString(value) : 0;
        // }

        get payment_money_request_exchange() {
            this._payment_money_request_exchange = this._payment_money_request * this.parent._exchange_rate;
            return this._payment_money_request_exchange ? roundNumber(this._payment_money_request_exchange, 0).toLocaleString('en') : 0;
        }

        set payment_money_approve (value) {
            if (this.parent.is_foreign) {
                let match_dot = (value || '').toString().match(/\.0*$/);
                this.payment_money_approve_dot = match_dot ? match_dot[0] : null;
            }
            this._payment_money_approve = roundNumber(parseNumberString(value), 2);
            if (this._payment_money_approve > this._payment_money_request) {
                this._payment_money_approve = this._payment_money_request;
            }
            if (this._payment_money_approve < 0) this._payment_money_approve = 0;
            this._payment_money_approve_exchange = this._payment_money_approve * this.parent._exchange_rate;
        }

        get payment_money_approve() {
            if (this.payment_money_approve_dot) return !isUndefined(this._payment_money_approve) ? this._payment_money_approve.toLocaleString('en') + this.payment_money_approve_dot : '';
            return !isUndefined(this._payment_money_approve) ? this._payment_money_approve.toLocaleString('en') : '';
        }

        // set payment_money_approve (value) {
        //     this._payment_money_approve = value ? parseNumberString(value) : 0;
        //     if (this._payment_money_approve > this._payment_money_request) {
        //         this._payment_money_approve = this._payment_money_request;
        //     }
        //     if (this._payment_money_approve < 0) this._payment_money_approve = 0;
        // }

        // get payment_money_approve() {
        //     return this._payment_money_approve ? roundNumber(this._payment_money_approve, 2).toLocaleString('en') : 0;
        // }

        // set payment_money_approve_exchange (value) {
        //     this._payment_money_approve_exchange = value ? parseNumberString(value) : 0;
        // }

        get payment_money_approve_exchange() {
            this._payment_money_approve_exchange = this._payment_money_approve * this.parent._exchange_rate;
            return this._payment_money_approve_exchange ? roundNumber(this._payment_money_approve_exchange, 0).toLocaleString('en') : 0;
        }

        set product_export_requests (value) {
            this._product_export_requests = (value || []).map(val => new BillPaymentDetailProductExportRequest(val, this));
        }

        get product_export_requests () {
            return this._product_export_requests;
        }

        get sum_allocated_value() {
            return this._product_export_requests.reduce((acc, cur) => {
                return acc + (cur._allocated_value || 0);
            }, 0);
        }

        get class_validate() {
            if (!this.need_payment) {
                return 'opacity-row';
            }
            let [status, message] = this.is_valid_money;
            if (!status) {
                return 'bg-valid';
            }
            return '';
        }

        get is_valid_money() {
            if (this.contract_type == 3 && !this.is_payment_begin) {
                let request_money = 0;
                if (this.parent.status == 2) {
                    request_money = this._payment_money_approve || 0;
                } else {
                    request_money = this._payment_money_request || 0;
                }
                // if (request_money != this.sum_allocated_value)
                // return [false, 'Tổng số tiền chi theo phiếu xuất hàng và số tiền chi không khớp nhau!'];
            }
            if (this.parent.type == 4) {
                if (this.sum_payment != this._payment_money_approve) {
                    return [false, 'Tổng số tiền chi theo mã vụ việc và tổng số tiền đề nghị chi khác nhau!'];
                }
                console.log(this.need_payment);
                if (this.need_payment) {
                    if ( (this._payment_diff_employee > this.diff_employee && this._payment_diff_employee != 0)
                        || (this._payment_commission_month > this.commission_month && this._payment_commission_month != 0)
                        || (this._payment_commission_quarter > this.commission_quarter && this._payment_commission_quarter != 0)
                        || (this._payment_commission_bonus_quarter > this.commission_bonus_quarter && this._payment_commission_bonus_quarter != 0)
                        || (this._payment_delivery_money > this.delivery_money && this._payment_delivery_money != 0)
                        || (this._payment_other_cost > this.other_cost && this._payment_other_cost != 0)
                    ) {
                        return [false, 'Số tiền chi theo mã vụ việc không được lớn hơn số dư!'];
                    }
                }

            }

            return [true, ''];
        }



        set need_payment (value)
        {
            this._need_payment = value;
            this.parent.employee_ids[this.employee_id] = value;
        }

        get need_payment () {
            if (this.parent.type == 4) {
                return this.parent.employee_ids[this.employee_id];
            }
            return true;
        }

        set payment_diff_employee (value) {
            this._payment_diff_employee = value ? parseNumberString(value) : 0;
        }

        get payment_diff_employee () {
            return this._payment_diff_employee ? roundNumber(this._payment_diff_employee).toLocaleString('en') : 0;
        }

        set payment_commission_month (value) {
            this._payment_commission_month = value ? parseNumberString(value) : 0;
        }

        get payment_commission_month () {
            return this._payment_commission_month ? roundNumber(this._payment_commission_month).toLocaleString('en') : 0;
        }

        set payment_commission_quarter (value) {
            this._payment_commission_quarter = value ? parseNumberString(value) : 0;
        }

        get payment_commission_quarter () {
            return this._payment_commission_quarter ? roundNumber(this._payment_commission_quarter).toLocaleString('en') : 0;
        }

        set payment_commission_bonus_quarter (value) {
            this._payment_commission_bonus_quarter = value ? parseNumberString(value) : 0;
        }

        get payment_commission_bonus_quarter () {
            return this._payment_commission_bonus_quarter ? roundNumber(this._payment_commission_bonus_quarter).toLocaleString('en') : 0;
        }

        set payment_delivery_money (value) {
            this._payment_delivery_money = value ? parseNumberString(value) : 0;
        }

        get payment_delivery_money () {
            return this._payment_delivery_money ? roundNumber(this._payment_delivery_money).toLocaleString('en') : 0;
        }

        set payment_other_cost (value) {
            this._payment_other_cost = value ? parseNumberString(value) : 0;
        }

        get payment_other_cost () {
            return this._payment_other_cost ? roundNumber(this._payment_other_cost).toLocaleString('en') : 0;
        }

        set payment_market_cost (value) {
            this._payment_market_cost = value ? parseNumberString(value) : 0;
        }

        get payment_market_cost () {
            return this._payment_market_cost ? roundNumber(this._payment_market_cost).toLocaleString('en') : 0;
        }

        set payment_extra (value) {
            this._payment_extra = value ? parseNumberString(value) : 0;
        }

        get payment_extra () {
            return this._payment_extra ? roundNumber(this._payment_extra).toLocaleString('en') : 0;
        }

        get sum_payment () {
            return (this._payment_diff_employee || 0) + (this._payment_commission_month || 0)
            + (this._payment_commission_quarter || 0)
            + (this._payment_commission_bonus_quarter || 0)
            + (this._payment_delivery_money || 0)
            + (this._payment_market_cost || 0)
            + (this._payment_extra || 0)
            + (this._payment_other_cost || 0);
        }

        get submit_data() {
            return {
                bill_payment_request_detail_id: this.bill_payment_request_detail_id,
                type_contract_import: this.type_contract_import,
                account_dept: this.account_dept,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_id: this.customer_id,
                supplier_id: this.supplier_id,
                supplier_code: this.supplier_code,
                supplier_name: this.supplier_name,
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                contractable_id: this.contractable_id,
                contract_code: this.contract_code,
                contractable_type: this.contractable_type,
                payment_money_request: this._payment_money_request,
                payment_money_request_exchange: this._payment_money_request_exchange,
                payment_money_approve: this._payment_money_approve || 0,
                payment_money_approve_exchange: this._payment_money_approve_exchange || 0,

                is_payment_begin: this.is_payment_begin ? 1 : 0,
                note: this.note,
                diff_employee: this.diff_employee,
                commission_month: this.commission_month,
                commission_quarter: this.commission_quarter,
                commission_bonus_quarter: this.commission_bonus_quarter,
                delivery_money: this.delivery_money,
                other_cost: this.other_cost,
                market_cost: this.market_cost,
                extra: this.extra,
                payment_diff_employee: this._payment_diff_employee,
                payment_commission_month: this._payment_commission_month,
                payment_commission_quarter: this._payment_commission_quarter,
                payment_commission_bonus_quarter: this._payment_commission_bonus_quarter,
                payment_delivery_money: this._payment_delivery_money,
                payment_other_cost: this._payment_other_cost,
                payment_market_cost: this._payment_market_cost,
                payment_extra: this._payment_extra,
                work_id: this.work_id,
                delivery_trip_accounting_id: this.delivery_trip_accounting_id,
                delivery_trip_accounting_code: this.delivery_trip_accounting_code,
                other_delivery_trip_accounting_id: this.other_delivery_trip_accounting_id,
                other_delivery_trip_accounting_code: this.other_delivery_trip_accounting_code,
                product_export_requests: this._product_export_requests.map(val => val.submit_data)
            }
        }
    }
</script>
