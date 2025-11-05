@include('partials.classes.IncomeExpenditure.BillIncomeDetail');
@include('partials.classes.IncomeExpenditure.BillIncomeRequest');
<script>
    class BillIncome extends BaseClass {

		before(form) {
            this.details = [];
            this.bill_income_request = {};
		}

		after(form) {
            if (form.exchange_rate) {
                this._exchange_rate = form.exchange_rate;
            }

            if (!form.account_dept) {
                this.account_dept = 2; // tài khoản tiền Việt Nam
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set exchange_rate (value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate () {
            return this._exchange_rate ? roundNumber(this._exchange_rate).toLocaleString('en') : 0;
        }


        set bill_income_request (value) {
            this._bill_income_request = new BillIncomeRequest(value);
            this._exchange_rate = this._bill_income_request._exchange_rate;
        }

        get bill_income_request () {
            return this._bill_income_request;
        }

        set details(value) {
            this._details = (value || []).map(obj => new BillIncomeDetail(obj, this));
        }

        get details() {
            return this._details;
        }


        get total_income_money_request() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_request || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_income_money_request_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_request_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_income_money_approve() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_approve || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_income_money_approve_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_approve_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_income_money_real() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_real || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_income_money_real_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_real_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        set allocation_money(value) {
            this._allocation_money = value ? parseNumberStringWithDecimal(value) : 0;
        }

        get allocation_money() {
            return this._allocation_money ? numberWithDecimal(this._allocation_money) : 0;
        }

        allocated() {
            let allocate_money = this._allocation_money;
            this._details.forEach((detail) => {
                if (allocate_money === 0) return;
                if (detail._income_money_approve > allocate_money) {
                    detail.income_money_real = allocate_money;
                } else {
                    detail.income_money_real = detail._income_money_approve;
                }
                allocate_money -= detail._income_money_real;

            })
        }

        get is_valid_money() {
            let status = true;
            this._details.forEach((val) => {
                if (!val.is_valid_money) {
                    status = false;
                    return;
                }
            })
            return status;
        }

        get submit_data() {
            return {
                exchange_rate: this._exchange_rate,
                status: this.status,
                note: this.note,
                bill_income_request_id: this.bill_income_request_id,
                account_dept: this.account_dept,
                payer: this.payer,
                details: this._details.map(val => val.submit_data)
            }
        }
    }
</script>
