@include('partials.classes.IncomeExpenditure.BillIncomeDetailProductExportRequest');
<script>
    class BillIncomeDetail extends BaseChildClass {

        before(form) {
            this.no_set = ['income_money_real'];
        }

        after(form) {
            this.object_code = form.objectable ? form.objectable.code : null;
            if (!form.account_has) {
                if(this.parent.bill_income_request.type == 1) this.account_has = 22; // thu bán hàng
                if(this.parent.bill_income_request.type == 2) this.account_has = 99; // thu nhà cung cấp
            }
            if (this.mode == 'show' && this.parent.status != 3) {
                this.income_money_real = form.income_money_approve;
            } else {
                this._income_money_real = form.income_money_real;
            }
        }

        get account_name () {
            let indexObj = ACCOUNTS.findIndex(val => val.id == this.account_has);
            if (indexObj != -1) {
                return ACCOUNTS[indexObj].account_name;
            }
            return null;
        }

        set income_money_request(value) {
            this._income_money_request = value ? parseNumberStringWithDecimal(value) : 0;
            this.income_money_approve = this._income_money_request;
        }

        get income_money_request() {
            return this._income_money_request ? numberWithDecimal(this._income_money_request) : 0;
        }

        set income_money_request_exchange(value) {
            this._income_money_request_exchange = value ? parseNumberStringWithDecimal(value) : 0;
        }

        get income_money_request_exchange() {
            return this._income_money_request_exchange ? numberWithDecimal(this._income_money_request_exchange) : 0;
        }

        set income_money_approve (value) {
            this._income_money_approve = value ? parseNumberStringWithDecimal(value) : 0;
            this._income_money_approve_exchange = this._income_money_approve * this.parent._exchange_rate;
        }

        get income_money_approve() {
            return this._income_money_approve ? numberWithDecimal(this._income_money_approve) : 0;
        }

        set income_money_approve_exchange (value) {
            this._income_money_approve_exchange = value ? parseNumberStringWithDecimal(value) : 0;
        }

        get income_money_approve_exchange() {
            this._income_money_approve_exchange = this._income_money_approve * this.parent._exchange_rate;
            return this._income_money_approve_exchange ? numberWithDecimal(this._income_money_approve_exchange) : 0;
        }


        set income_money_real (value) {
            this._income_money_real = value ? parseNumberStringWithDecimal(value) : 0;
            if (this._income_money_real > this._income_money_approve) {
                this._income_money_real = this._income_money_approve;
            }
            this._income_money_real_exchange = this._income_money_real * this.parent._exchange_rate;
        }

        get income_money_real() {
            return this._income_money_real ? numberWithDecimal(this._income_money_real) : 0;
        }

        set income_money_real_exchange (value) {
            this._income_money_real_exchange = value ? parseNumberStringWithDecimal(value) : 0;
        }

        get income_money_real_exchange() {
            this._income_money_real_exchange = this._income_money_real * this.parent._exchange_rate;
            return this._income_money_real_exchange ? numberWithDecimal(this._income_money_real_exchange) : 0;
        }

        set product_export_requests(value) {
            this._product_export_requests = (value || []).map(val => new BillIncomeDetailProductExportRequest(val, this));
        }

        get product_export_requests() {
            return this._product_export_requests;
        }

        set contract_type(value) {
            this._contract_type = value;
        }

        get contract_type() {
            return this._contract_type;
        }

        handAllocatedReal() {
            let income_money_real = this._income_money_real;
            this._product_export_requests.forEach((detail, index) => {
                if (income_money_real === 0) return;
                if (this._product_export_requests.length - 1 == index) {
                    detail.allocated_value = income_money_real;
                } else {
                    if (detail.can_income_money > income_money_real) {
                        detail.allocated_value = income_money_real;
                    } else {
                        detail.allocated_value = detail.can_income_money;
                    }
                }
                income_money_real -= detail._allocated_value;
            })
        }

        get can_income_money() {
            return this._product_export_requests.reduce((acc, cur) => {
                return acc + parseFloat(cur._allocated_value || 0);
            }, 0);
        }

        get is_valid_money() {
            if (this._contract_type == 3 && !this.is_income_begin) {
                return parseFloat(this._income_money_real) == parseFloat(this.can_income_money);
            }
            return true;
        }


        get submit_data() {
            return {
                account_has: this.account_has,
                customer_name: this.customer_name,
                customer_id: this.customer_id,
                supplier_id: this.supplier_id,
                employee_id: this.employee_id,
                objectable_id: this.objectable_id,
                objectable_type: this.objectable_type,
                object_code: this.object_code,
                                income_money_request: this._income_money_request,
                income_money_request_exchange: this._income_money_request_exchange,
                income_money_approve: this._income_money_approve,
                income_money_approve_exchange: this._income_money_approve_exchange,
                income_money_real: this._income_money_real,
                income_money_real_exchange: this._income_money_real_exchange,
                is_income_begin: this.is_income_begin ? 1 : 0,
                note: this.note,
                product_export_requests: this._product_export_requests.map(val => val.submit_data)
            }
        }
    }
</script>
