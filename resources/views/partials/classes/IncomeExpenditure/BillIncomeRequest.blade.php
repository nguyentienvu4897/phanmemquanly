@include('partials.classes.IncomeExpenditure.BillIncomeRequestDetail');
<script>

    class BillIncomeRequest extends BaseClass {

		before(form) {
            this._details = [];
            this.type_money_id = 1;
		}

		after(form) {

        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get is_foreign () {
            return this.type_money_id && this.type_money_id != 1;
        }

        changeType = () => {
            this.details = [new BillIncomeRequestDetail({}, this)];
            if (this.type == 3) {
                this.type_object = 1;
            }
        }

        get type_customer () {
            return this.type == 1 || (this.type == 3 && this.type_object == 1)
        }

        get type_supplier () {
            return this.type == 2;
        }

        get type_employee () {
            return this.type == 3 && this.type_object == 2;
        }

        set type_money_id(value) {
            this._type_money_id = value;
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            this._exchange_rate = TYPE_MONEYS[objectIndex].exchange_rate;
        }

        get type_money_id() {
            return this._type_money_id;
        }

        set details(value) {
            this._details = (value || []).map(obj => new BillIncomeRequestDetail(obj, this));
        }

        get details() {
            return this._details;
        }

        set exchange_rate(value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate() {
            return this._exchange_rate ? roundNumber(this._exchange_rate).toLocaleString('en') : 0;
        }

        addDetail(object = {}) {
            let objIndex = this._details.findIndex(val => val.object_id && object.object_id === val.object_id);
            if (objIndex === -1) {
                this._details.push(new BillIncomeRequestDetail(object, this));
            }
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }



        get type_money_name () {
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            return TYPE_MONEYS[objectIndex].name;
        }

        get total_income_money_request() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_request || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_dept_after_income_money() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._dept_after_income_money || 0)
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_income_money_request_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._income_money_request_exchange || 0);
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
                customer_id: this.customer_id,
                type: this.type,
				reason: this.reason,
                note: this.note,
                payer: this.payer,
                type_money_id: this.type_money_id,
                type_object: this.type_object,
                details: this._details.map(val => val.submit_data)
            }
        }
    }
</script>
