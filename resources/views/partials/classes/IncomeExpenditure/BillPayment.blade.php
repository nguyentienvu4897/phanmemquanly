@include('partials.classes.IncomeExpenditure.BillPaymentDetail')
@include('partials.classes.IncomeExpenditure.BillPaymentRequest')
<script>
    class BillPayment extends BaseClass {

		before(form) {
            this.no_set = ['date_accounting'];
            this.details = [];
            this.bill_payment_request = {};
            this.employee_ids = {};
            if (!this.type_money_id) {
                this.type_money_id = 1;
            }
		}

		after(form) {
            if (form.exchange_rate) {
                this._exchange_rate = form.exchange_rate;
            }
            this._date_accounting = form.date_accounting ? form.date_accounting : moment().format("YYYY-MM-DD");
            if (this.status != 3 && this.status != 4 && this.type == 4) {
                this.details.forEach (function (d) {
                    d.fetchData();
                })
            }
        }


        get date_accounting() {
            if (!this._date_accounting) return moment().format("DD/MM/YYYY");
            return moment(this._date_accounting, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_accounting(value) {
            if (!value) return this._date_accounting = null;
            this._date_accounting = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get has_bill_payment_request() {
            return !this.type || this.type == 1 || this.type == 2 || this.type == 3 || this.type == 6 || this.type == 10 || this.type == 12;
        }

        get type_payment_employee() {
            return this.type == 4;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set created_by_name(value) {
            this._created_by_name = value;
        }

        get created_by_name() {
            return this._created_by_name || DEFAULT_USER.fullname;
        }

        set department_name(value) {
            this._department_name = value;
        }

        get department_name() {
            return this._department_name || DEFAULT_USER.department_name;
        }

        // set exchange_rate (value) {
        //     this._exchange_rate = value ? parseNumberString(value) : 0;
        // }

        // get exchange_rate () {
        //     return this._exchange_rate ? roundNumber(this._exchange_rate).toLocaleString('en') : 0;
        // }
        get exchange_rate() {
            if (this.exchange_rate_dot) return !isUndefined(this._exchange_rate) ? numberWithCommas(this._exchange_rate) : 0;
            return !isUndefined(this._exchange_rate) ? numberWithCommas(roundNumber(this._exchange_rate, 2)) : 0;
        }

        set exchange_rate(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 2);
            let match_dot = (value || '').toString().match(/\.\d{0,2}$/);
            this.exchange_rate_dot = match_dot ? match_dot[0] : null;
            this._exchange_rate = roundDown(parseNumberString(value), 0) + this.exchange_rate_dot;
        }

        set bill_payment_request (value) {
            if (value) {
                this._bill_payment_request = new BillPaymentRequest(value);
                this._exchange_rate = this._bill_payment_request._exchange_rate;
            }

        }

        get bill_payment_request () {
            return this._bill_payment_request;
        }

        set details(value) {
            this._details = (value || []).map(obj => new BillPaymentDetail(obj, this));
        }

        get details() {
            return this._details;
        }

        set diff_employees(value) {
            this._diff_employees = (value || []).map(obj => new BillPaymentDetail(obj, this));
        }

        get diff_employees() {
            return this._diff_employees;
        }

        set commission_months(value) {
            this._commission_months = (value || []).map(obj => new BillPaymentDetail(obj, this));
        }

        get commission_months() {
            return this._commission_months;
        }

        set commission_quarters(value) {
            this._commission_quarters = (value || []).map(obj => new BillPaymentDetail(obj, this));
        }

        get commission_quarters() {
            return this._commission_quarters;
        }

        set commission_bonus_quarters(value) {
            this._commission_bonus_quarters = (value || []).map(obj => new BillPaymentDetail(obj, this));
        }

        get commission_bonus_quarters() {
            return this._commission_bonus_quarters;
        }

        set delivery_money(value) {
            this._delivery_money = (value || []).map(obj => new BillPaymentDetail(obj, this));
        }

        get delivery_money() {
            return this._delivery_money;
        }


        get total_payment_money_request() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_request || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_money_request_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_request_exchange || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_money_approve() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_approve || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_money_approve_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_approve_exchange || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_diff_employee() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_diff_employee || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_commission_month() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_commission_month || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_commission_quarter() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_commission_quarter || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_commission_bonus_quarter() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_commission_bonus_quarter || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_delivery_money() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_delivery_money || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_other_cost() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur._payment_other_cost || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_sum_payment() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur.sum_payment || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_diff_employee() {
            let total = this._details.reduce((acc, cur) => {
                    return acc + Number(cur.diff_employee || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_commission_month() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur.commission_month || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_commission_quarter() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur.commission_quarter || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_commission_bonus_quarter() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur.commission_bonus_quarter || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_delivery_money() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur.delivery_money || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_other_cost() {
            let total = this._details.reduce((acc, cur) => {
                return acc + Number(cur.other_cost || 0);
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment() {
            let total = parseNumberString(this.total_diff_employee || 0)
            + parseNumberString(this.total_commission_month || 0)
            + parseNumberString(this.total_commission_quarter || 0)
            + parseNumberString(this.total_commission_bonus_quarter || 0)
            + parseNumberString(this.total_delivery_money || 0)
            + parseNumberString(this.total_other_cost || 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        changeAccountFrom = () => {
            let account = ACCOUNT_FROMS.find(val => val.id == this.account_from);
            if (account) {
                this.account_from_name = account.account_name;
                this.account_from_number = account.account_number;
            }
        }

        changeBankForm = () => {
            let account = ACCOUNT_FROMS.filter(val => val.bank_id == this.bank_from);
            let bank = BANKS.find(val => val.id == this.bank_from);
            this.bank_from_name = bank.name;
            if (account.length > 0) {
                this.scope.account_froms = account;
                if (account.length == 1) {
                    this.account_from = account[0] ? account[0].id : '';
                    this.account_from_name = account[0] ? account[0].account_name : '';
                    this.account_from_number = account[0] ? account[0].account_number : '';
                }
            } else {
                this.scope.account_froms = ACCOUNT_FROMS;
                this.account_from = '';
                this.account_from_name = '';
                this.account_from_number = '';
                $('.account_from').val('').trigger('change');
            }
        }

        get is_valid_money() {
            let status = true;
            let message = '';
            this._details.forEach(val => {
                let [st, mes] = val.is_valid_money;
                if (!st) {
                    status = st;
                    message = mes;
                    return;
                }
            })
            return [status, message];
        }

        get is_foreign() {
            return this.type_money_id && this.type_money_id != 1;
        }

        get type_money_name () {
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            return TYPE_MONEYS[objectIndex].name;
        }

        changeTypeMoney = () => {
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            this._exchange_rate = TYPE_MONEYS[objectIndex].exchange_rate;
        }


        changeDepartment = () => {
            this._details = [];
        }


        fetchDataEmployee = () => {
            if (!this.payment_department_id) {
                toastr.warning('Chưa chọn phòng ban');
                return false;
            }
            let self = this;
            self.details = [];
            sendRequest({
                type: 'get',
                url: "{{ route('bill_payment.getDataPaymentEmployee') }}",
                data: {
                    department_id: self.payment_department_id,
                    get_employee: 1
                },
                success: function(response) {
                    if (response.success) {
                        self.employee_ids = response.data.employee_ids;
                        self.details = response.data.details;
                        self.details.forEach (function (d) {
                            d.fetchData();
                        })
                        if (response.data.details.length == 0) {
                            toastr.warning('Không có dữ liệu nhân viên');
                        }
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, this.scope);
        }

        set check_all(bool) {
            let self = this;
            for (let index in this.employee_ids) {
                self.employee_ids[index] = bool;
            }
        }

        get check_all() {
            let status = true;
            let self = this;
            for (let index in this.employee_ids) {
                if (!self.employee_ids[index]) {
                    status = false;
                    return;
                }
            }
            return status;
        }

        get submit_data() {
            return {
                date_accounting: this._date_accounting,
                bill_payment_request_id: this.bill_payment_request_id,
                account_has: this.account_has,
                account_dept: this.account_dept,
                receiver: this.receiver,
                note: this.note,
                status: this.status,
                exchange_rate: this._exchange_rate,
                account_from: this.account_from,
                account_from_name: this.account_from_name,
                account_from_number: this.account_from_number,
                bank_from: this.bank_from,
                bank_from_name: this.bank_from_name,
                source_money: this.source_money,
                type: this.type,
                type_payment: this.type_payment,
                type_money_id: this.type_money_id,
                reason: this.reason,
                payment_department_id: this.payment_department_id,
                details: this._details.filter(val => val.need_payment).map(val => val.submit_data),
            }
        }
    }
</script>
