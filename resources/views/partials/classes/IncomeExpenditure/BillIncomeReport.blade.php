@include('partials.classes.IncomeExpenditure.BillIncomeReportDetail');
<script>

    class BillIncomeReport extends BaseClass {

		before(form) {
            this._details = [];
            this.type_money_id = 1;
            this.date_accounting = moment(new Date()).format('DD/MM/YYYY');

		}

		after(form) {
            if (!this.account_dept) {
                this.account_dept = 6;
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get is_foreign () {
            return this.type_money_id && this.type_money_id != 1
        }

        get type_other () {
            return this.type == 3;
        }

        get type_customer () {
            return this.type == 1;
        }

        get type_customer_has_contract () {
            return this.type == 1;
        }

        get type_supplier () {
            return this.type == 2;
        }

        changeType () {
            this.details = [new BillIncomeReportDetail({}, this)];
        }

        changeBank () {
            this.bank_branch_id = '';
            this.bank_branch = '';
            this.account_number = '';
            this.account_name = '';
        }

        changeCompanyAccount () {
            let data = COMPANY_ACCOUNTS.filter(val => val.bank_id == this.bank_id && val.account_number == this.account_number);
            if (data[0]) {
                this.bank_branch = data[0].bank_branch;
                this.bank_branch_id = data[0].bank_branch_id;
            }
        }

        get company_accounts()
        {
            if (this.bank_id) {
                return COMPANY_ACCOUNTS.filter(val => val.bank_id == this.bank_id);
            }
            return [];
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
            this._details = (value || []).map(obj => new BillIncomeReportDetail(obj, this));
        }

        get details() {
            return this._details;
        }

        set exchange_rate(value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate() {
            return this._exchange_rate ? roundNumber(this._exchange_rate, 0).toLocaleString('en') : 0;
        }

        addDetail(object = {}) {
            let objIndex = this._details.findIndex(val => val.object_id && object.object_id === val.object_id);
            if (objIndex === -1) {
                this._details.push(new BillIncomeReportDetail(object, this));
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

        get total_money() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_money_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_money_adjusted() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_adjusted || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_money_adjusted_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_adjusted_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 0).toLocaleString('en') : 0;
        }

        get total_money_remain() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur.money_remain || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_money_remain_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur.money_remain_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 0).toLocaleString('en') : 0;
        }

        get detail_ids_need_adjust_dept() {
            let ids = [];
            this._details.map(val => {
                if (val._need_adjust_dept) {
                    ids.push(val.id);
                }
            })
            return ids;
        }

        get allowAdjustDept() {
            let status = false;
            this._details.map(val => {
                if (val._need_adjust_dept) {
                    status = true;
                    return;
                }
            });
            return status;
        }

        set check_all(bool) {
            this._details.map(val => val.need_adjust_dept = (val.allow_checked ? bool : false));
        }

        get check_all() {
            let status = true;
            this._details.map(val => {
                if (!val._need_adjust_dept) {
                    status = false;
                    return;
                }
            })
            return status;
        }

        get validateDebtMoney()
        {
            let status = true;
            this._details.map(val => {
                if (!val.validateDebtMoney) {
                    status = false;
                    return;
                }
            })
            return status;
        }

        get submit_data() {
            return {
                bank_id: this.bank_id,
                account_number: this.account_number,
                bank_branch: this.bank_branch,
                bank_branch_id: this.bank_branch_id,
                status: this.status,
                type: this.type,
				reason: this.reason,
                note: this.note,
                account_dept: this.account_dept,
                date_accounting: this.date_accounting,
                type_money_id: this.type_money_id,
                exchange_rate: this._exchange_rate,
                details: this._details.map(val => val.submit_data)
            }
        }
    }
</script>
