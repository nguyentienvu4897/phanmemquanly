<script>
    class BillCommissionSettlementQuarterEmployeeCreateContract extends BaseChildClass {

        before(form) {
            this.no_set = ['sum_actual_sale', 'sum_diff_employee_amount', 'sum_commission_month_contract', 'sum_commission_cost',
                'sum_commission_month_employee', 'sum_commission_quarter_employee', 'sum_commission_quarter_contract', 'sum_commission_contract', 'sum_commission_employee',
                'sum_commission_bonus_employee', 'sum_commission_bonus_contract', 'sum_income_quarter'];
        }

        after(form) {
        }

        get type_object () {
            return this.parent.type_object;
        }


        get status (){
            return this.parent.status;
        }

        get progressive_offer_percent (){
            return this.parent.progressive_offer_percent;
        }

        set progressive_approval_percent(value) {
            this._progressive_approval_percent = value;
        }

        get progressive_approval_percent () {
            if (this.parent.type_object == 1) return this.parent.progressive_approval_percent;
            return this._progressive_approval_percent;
        }

        set contracts (value) {
            this._contracts = (value || []).map(val => new BillCommissionSettlementQuarterContract(val, this));
        }

        get contracts () {
            return (this._contracts || []).filter(val => val.sum_commission_employee > 0);
        }

        get sum_actual_sale () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.actual_sale ?  parseFloat(cur.actual_sale) : 0)
            }, 0);
        }

        get sum_diff_employee_amount () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.diff_employee_amount ? parseFloat(cur.diff_employee_amount) : 0)
            }, 0);
        }

        get sum_commission_month_contract () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_month_contract ? parseFloat(cur.commission_month_contract) : 0)
            }, 0);
        }

        get sum_commission_month_employee () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_month_employee ? parseFloat(cur.commission_month_employee) : 0)
            }, 0);
        }

        get sum_commission_quarter_contract () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_quarter_contract ? parseFloat(cur.commission_quarter_contract) : 0)
            }, 0);
        }

        get sum_commission_quarter_employee () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_quarter_employee ? parseFloat(cur.commission_quarter_employee) : 0)
            }, 0);
        }

        get sum_commission_contract () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.sum_commission_contract ? parseFloat(cur.sum_commission_contract) : 0);
            }, 0);
        }

        get sum_commission_employee () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.sum_commission_employee ? parseFloat(cur.sum_commission_employee) : 0);
            }, 0);
        }

        get sum_commission_bonus_employee () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_bonus_employee ? parseFloat(cur.commission_bonus_employee) : 0);
            }, 0);
        }

        get sum_commission_bonus_contract () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_bonus_contract ? parseFloat(cur.commission_bonus_contract) : 0);
            }, 0);
        }

        get sum_commission_cost () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_cost ? parseFloat(cur.commission_cost) : 0);
            }, 0);
        }

        get sum_income_quarter () {
            return parseFloat(this.sum_commission_employee) + parseFloat(this.sum_commission_bonus_employee) +  parseFloat(this.sum_commission_cost);
        }


        get submit_data() {
            return {
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                progressive_approval_percent: this.progressive_approval_percent,
                sum_diff_employee_amount: this.sum_diff_employee_amount,
                sum_commission_cost: this.sum_commission_cost,
                sum_commission_month_contract: this.sum_commission_month_contract,
                sum_commission_month_employee: this.sum_commission_month_employee,
                sum_commission_quarter_contract: this.sum_commission_quarter_contract,
                sum_commission_quarter_employee: this.sum_commission_quarter_employee,
                sum_commission_contract: this.sum_commission_contract,
                sum_commission_employee: this.sum_commission_employee,
                sum_commission_bonus_employee: this.sum_commission_bonus_employee,
                sum_commission_bonus_contract: this.sum_commission_bonus_contract,
                sum_income_quarter: this.sum_income_quarter,
                contracts: (this.contracts || []).map(val => val.submit_data)
            }
        }
    }
</script>
