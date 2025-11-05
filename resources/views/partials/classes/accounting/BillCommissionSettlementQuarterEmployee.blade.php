@include('partials.classes.accounting.BillCommissionSettlementQuarterContract');
@include('partials.classes.accounting.BillCommissionSettlementQuarterEmployeeCreateContract');

<script>
    class BillCommissionSettlementQuarterEmployee extends BaseChildClass {

        before(form) {
            this.no_set = ['sum_actual_sale', 'sum_diff_employee_amount', 'sum_commission_month_contract',
                'sum_commission_cost',
                'sum_commission_month_employee', 'sum_commission_quarter_employee', 'sum_commission_quarter_contract', 'sum_commission_contract', 'sum_commission_employee',
                'sum_commission_bonus_employee', 'sum_commission_bonus_contract', 'sum_income_quarter'];

        }

        after(form) {
            if (this.mode != 'show') {
                this.progressive_rule_percent = this.calculate_percent;
                if(!this.progressive_offer_percent) this.progressive_offer_percent = this.progressive_rule_percent;
            }

            if (this.parent.mode == 'show' && this.parent.status == 2) {
                this.progressive_approval_percent = this.progressive_offer_percent;
            }
            if (!this.need_settlement) {
                this.need_settlement = true;
            }

        }

        get isSendApprove() {
            if (this.progressive_rule_percent != this.progressive_offer_percent) {
                return true;
            }
            return false;
        }

        get type_object () {
            return this.parent.type_object;
        }

        get status (){
            return this.parent.status;
        }

        set contracts (value) {
            this._contracts = (value || []).map(val => new BillCommissionSettlementQuarterContract(val, this));
        }

        get contracts () {
            return (this._contracts || []).filter(val => val.sum_commission_employee > 0);
        }

        set employee_create_contracts(value) {
            this._employee_create_contracts = (value || []).map(val => new BillCommissionSettlementQuarterEmployeeCreateContract(val, this));
        }

        get employee_create_contracts() {
            return (this._employee_create_contracts || []).filter(val => val.sum_commission_employee > 0);
        }

        get sum_actual_sale () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.actual_sale ?  parseFloat(cur.actual_sale) : 0)
                }
                return acc + (cur.sum_actual_sale ?  parseFloat(cur.sum_actual_sale) : 0)
            }, 0);
        }

        get sum_diff_employee_amount () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.diff_employee_amount ? parseFloat(cur.diff_employee_amount) : 0)
                }
                return acc + (cur.sum_diff_employee_amount ? parseFloat(cur.sum_diff_employee_amount) : 0)
            }, 0);
        }

        get sum_commission_cost () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_cost ? parseFloat(cur.commission_cost) : 0)
                }
                return acc + (cur.sum_commission_cost ? parseFloat(cur.sum_commission_cost) : 0)
            }, 0);
        }

        get sum_commission_month_contract () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_month_contract ? parseFloat(cur.commission_month_contract) : 0)
                }
                return acc + (cur.sum_commission_month_contract ? parseFloat(cur.sum_commission_month_contract) : 0)
            }, 0);
        }

        get sum_commission_month_employee () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_month_employee ? parseFloat(cur.commission_month_employee) : 0)
                }
                return acc + (cur.sum_commission_month_employee ? parseFloat(cur.sum_commission_month_employee) : 0)
            }, 0);
        }

        get sum_commission_quarter_contract () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_quarter_contract ? parseFloat(cur.commission_quarter_contract) : 0)
                }
                return acc + (cur.sum_commission_quarter_contract ? parseFloat(cur.sum_commission_quarter_contract) : 0)
            }, 0);
        }

        get sum_commission_quarter_employee () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_quarter_employee ? parseFloat(cur.commission_quarter_employee) : 0)
                }
                return acc + (cur.sum_commission_quarter_employee ? parseFloat(cur.sum_commission_quarter_employee) : 0)
            }, 0);
        }

        get sum_commission_contract () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                return acc + (cur.sum_commission_contract ? parseFloat(cur.sum_commission_contract) : 0);
            }, 0);
        }

        get sum_commission_employee () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                return acc + (cur.sum_commission_employee ? parseFloat(cur.sum_commission_employee) : 0);
            }, 0);
        }

        get sum_commission_bonus_employee () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_bonus_employee ? parseFloat(cur.commission_bonus_employee) : 0);
                }
                return acc + (cur.sum_commission_bonus_employee ? parseFloat(cur.sum_commission_bonus_employee) : 0);
            }, 0);
        }

        get sum_commission_bonus_contract () {
            let data = this.type_object == 1 ? this.contracts : this.employee_create_contracts;
            return data.reduce((acc, cur) => {
                if (this.type_object == 1) {
                    return acc + (cur.commission_bonus_contract ? parseFloat(cur.commission_bonus_contract) : 0);
                }
                return acc + (cur.sum_commission_bonus_contract ? parseFloat(cur.sum_commission_bonus_contract) : 0);

            }, 0);
        }

        // lấy % quy chế
        get calculate_percent () {
            let result = 0;
            let self = this;
            (this.condition_quarter_bonus || []).forEach((item) => {
                if (item.money_from && ( (item.type_condition_from == 1 && self.sum_commission_employee <= parseNumberString(item.money_from)) || (item.type_condition_from == 2 && self.sum_commission_employee < parseNumberString(item.money_from)) )) {
                    return;
                }
                if (item.money_to && ((item.type_condition_to == 1 && self.sum_commission_employee >= parseNumberString(item.money_to)) || (item.type_condition_to == 2 && self.sum_commission_employee > parseNumberString(item.money_to))) ) {
                    return;
                }
                result = item.percent;
            })
            return result;
        }

        get sum_income_quarter () {
            return parseFloat(this.sum_commission_cost) + parseFloat(this.sum_commission_employee) + parseFloat(this.sum_commission_bonus_employee);
        }

        get rowSpan () {
            return this.contracts.length + 1;
        }

        get rowSpan_ () {
            let rowspan = this.employee_create_contracts.reduce((acc, cur) => {
                return acc + (cur.contracts.length);
            }, 0);

            return this.employee_create_contracts.length + rowspan + 2;
        }


        get submit_data() {
            return {
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                sum_actual_sale: this.sum_actual_sale,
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
                progressive_rule_percent: this.progressive_rule_percent,
                progressive_offer_percent: this.progressive_offer_percent,
                progressive_approval_percent: this.progressive_approval_percent,
                sum_income_quarter: this.sum_income_quarter,
                contracts: (this.contracts || []).map(val => val.submit_data),
                employee_create_contracts: (this.employee_create_contracts || []).map(val => val.submit_data)
            }
        }
    }
</script>
