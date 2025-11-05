@include('partials.classes.IncomeExpenditure.BillAdjustDeptDetail');
<script>

    class BillAdjustDept extends BaseClass {

		before(form) {
            this._details = [];
            this.type_money_id = 1;
            if (!this.date_accounting) {
                this.date_accounting = moment(new Date()).format('DD/MM/YYYY');
            }
		}

		after(form) {
            this.adjust_depts = [];
            this.check_adjust_odd_balance = false;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return this.created_at;
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        changeAdjustDept() {
            let self = this;
            this.details = this.tmp_details;
            let length = this.details.length;
            let record = this.details[length - 1].group_record;
            this.adjust_depts.forEach(function (item, index) {
                let group_record = record + (index + 1);
                if (item.need_adjust_dept) {
                    item.data.forEach (function (item_detail){
                        self._details.push(new BillAdjustDeptDetail({...item_detail, group_record: group_record}, self));
                    })
                }
            })
        }


        get type_money_name () {
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            return TYPE_MONEYS[objectIndex].name;
        }

        get is_foreign () {
            return this.type_money_id && this.type_money_id != 1;
        }

        set type_money_id(value) {
            this._type_money_id = value;
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            this._exchange_rate = TYPE_MONEYS[objectIndex].exchange_rate;
            this._currency_name = TYPE_MONEYS[objectIndex].name;
        }

        get type_money_id() {
            return this._type_money_id;
        }


        set exchange_rate(value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate() {
            return this._exchange_rate ? roundNumber(this._exchange_rate, 0).toLocaleString('en') : 0;
        }

        set type(value) {
            this._type = value ? parseNumberString(value) : 0;
        }

        get type() {
            return this._type ? roundNumber(this._type, 0) : 0;
        }

        set currency_name(value) {
            this._currency_name = value;
        }

        get currency_name() {
            return this._currency_name ? this._currency_name : 'VNĐ';
        }

        set details(value) {
            this._details = (value || []).map(val => new BillAdjustDeptDetail(val, this));
        }

        get details() {
            return this._details;
        }

        set tmp_details(value) {
            this._tmp_details = value;
        }

        get tmp_details() {
            return this._tmp_details;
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

        addDetail() {
            let diff = parseFloat(this.sum_money_value_dept) - parseFloat(this.sum_money_value_has);
            if (diff > 0) {
                this.details.push(new BillAdjustDeptDetail({money_value_has: Math.abs(diff)}, this))
            } else {
                this.details.push(new BillAdjustDeptDetail({money_value_dept: Math.abs(diff)}, this))
            }
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        get sum_money_value_dept() {
            return this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_value_dept || 0);
            }, 0);
        }

        get sum_money_value_dept_exchange() {
            return this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_value_dept_exchange || 0);
            }, 0);
        }

        get sum_money_value_has() {
            return this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_value_has || 0);
            }, 0);
        }

        get sum_money_value_has_exchange() {
            return this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_value_has_exchange || 0);
            }, 0);
        }

        get validateBeginMoney()
        {
            let status = true;
            let message = '';
            this._details.forEach(item => {
                [status, message] = item.validateBeginMoney;
                if (!status) {
                    status = false;
                    return;
                }
            })
            return [status, message];
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                status: this.status,
                check_adjust_odd_balance: this.check_adjust_odd_balance,
                bill_adjust_dept_request_id: this.bill_adjust_dept_request_id,
                bill_adjust_dept_request_code: this.bill_adjust_dept_request_code,
                monthly_commission_accounting_request_id: this.monthly_commission_accounting_request_id,
                monthly_commission_accounting_request_code: this.monthly_commission_accounting_request_code,
                addition_accounting_request_id: this.addition_accounting_request_id,
                addition_accounting_request_code: this.addition_accounting_request_code,
                type_money_id: this._type_money_id,
                exchange_rate: this._exchange_rate,
                note: this.note,
                date_accounting: this.date_accounting ? this.date_accounting : moment(new Date()).format('DD/MM/YYYY'),
                type: this.type,
                details: this._details.map(val => val.submit_data)
            }
        }
    }
</script>
