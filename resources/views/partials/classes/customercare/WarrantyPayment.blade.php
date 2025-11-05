@include('partials.classes.customercare.WarrantyPaymentDetail')
<script>
    class WarrantyPayment extends BaseClass {

        before(form) {
            this.details = [];
            this.employee_ids = {};
            if (!this.type_money_id) {
                this.type_money_id = 1;
            }
        }

        after(form) {
            if (form.exchange_rate) {
                this._exchange_rate = form.exchange_rate;
            }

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

        set warranty_payment_request_id(value) {
            this._warranty_payment_request_id = value;
        }

        get warranty_payment_request_id() {
            return this._warranty_payment_request_id;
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

        set exchange_rate(value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate() {
            return this._exchange_rate ? roundNumber(this._exchange_rate).toLocaleString('en') : 0;
        }


        set details(value) {
            this._details = (value || []).map(obj => new WarrantyPaymentDetail(obj, this));
        }

        get details() {
            return this._details;
        }

        get total_payment_money_request() {
            let total = this._details.reduce((acc, cur) => {
                return acc + cur._payment_money_request;
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_money_request_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + cur._payment_money_request_exchange;
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_money_approve() {
            let total = this._details.reduce((acc, cur) => {
                return acc + cur._payment_money_approve;
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get total_payment_money_approve_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + cur._payment_money_approve_exchange;
            }, 0);
            return total ? roundNumber(total).toLocaleString('en') : 0;
        }

        get submit_data() {
          console.log(this);
            return {
                warranty_payment_request_id: this.warranty_payment_request_id,
                account_has: this.account_has,
                receiver_id: this.receiver_id,
                status: this.status,
                exchange_rate: this.exchange_rate,
                type: this.type,
                type_payment: this.type_payment,
                type_money_id: this.type_money_id,
                reason: this.reason,
                details: this._details.map(val => val.submit_data),
                sum_payment_money_request_exchange: this.total_payment_money_request_exchange,
                sum_payment_money_approve_exchange: this.total_payment_money_approve_exchange
            }
        }
    }
</script>
