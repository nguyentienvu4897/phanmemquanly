<script>
    class FirmSupportAccountingDepartment extends BaseChildClass {
        before(form) {
            this.no_set = [
                'commission_sale', 'month_amount', 'after_settlement_amount',
                'diff', 'diff_employee_amount', 'diff_part_amount', 'diff_department_amount', 'risk_fund_amount',
                'month_employee_amount', 'month_part_amount', 'month_part_amount', 'commission_get_percent'
            ];
            this.number = ['amount'];
            this.decimal = [
                'commission_sale_percent', 'month_percent', 'after_commission_percent',
                'diff_employee_percent', 'diff_part_lead_percent', 'diff_department_lead_percent',
                'month_employee_percent', 'month_part_lead_percent', 'month_department_lead_percent',
                'risk_fund', 'risk_fund_percent'
            ];
        }

        after(form) {
            this.regulation = (this.details || []).find(d => d.type === 1) || this.regulation;
            console.log(this.regulation);
            this.request = (this.details || []).find(d => d.type === 2);
            this.approved = (this.details || []).find(d => d.type === 3);
            this.commission_sale_percent = this.approved?.commission_sale_percent || this.request?.commission_sale_percent || this.regulation?.commission_sale_percent;
            this.month_percent = this.approved?.month_percent || this.request?.month_percent || this.regulation.month_percent;
            this.after_commission_percent = this.approved?.after_commission_percent || this.request?.after_commission_percent || this.regulation.after_commission_percent;
            // Thưởng thực hiện hợp đồng
            this.diff_employee_percent = this.approved?.diff_employee_percent || this.request?.diff_employee_percent || this.regulation.diff_employee_percent || this.regulation.employee_bonus_contract_percent;
            this.diff_part_lead_percent = this.approved?.diff_part_lead_percent || this.request?.diff_part_lead_percent || this.regulation.diff_part_lead_percent || this.regulation.part_bonus_contract_percent;
            this.diff_department_lead_percent = this.approved?.diff_department_lead_percent || this.request?.diff_department_lead_percent || this.regulation.diff_department_lead_percent || this.regulation.department_bonus_contract_percent;
            // Thưởng năng suất theo tháng
            this.month_employee_percent = this.approved?.month_employee_percent || this.request?.month_employee_percent || this.regulation.month_employee_percent || this.regulation.employee_percent;
            this.month_part_lead_percent = this.approved?.month_part_lead_percent || this.request?.month_part_lead_percent || this.regulation.month_part_lead_percent || this.regulation.part_percent;
            this.month_department_lead_percent = this.approved?.month_department_lead_percent || this.request?.month_department_lead_percent || this.regulation.month_department_lead_percent || this.regulation.department_percent;
        }


        get contract_commission_sale() {
            return this.parent.commission_sale;
        }

        get commission_sale()
        {
            return Math.round((this._commission_sale_percent || 0) * this.contract_commission_sale / 100);
        }

        get month_amount()
        {
            return Math.round((this._month_percent || 0) * this.commission_sale / 100);
        }

        get month_employee_amount()
        {
            return Math.round((this._month_employee_percent || 0) * this.month_amount / 100);
        }

        get month_part_amount()
        {
            return Math.round((this._month_part_lead_percent || 0) * this.month_amount / 100);
        }

        get month_department_amount()
        {
            return Math.round((this._month_department_lead_percent || 0) * this.month_amount / 100);
        }

        get after_settlement_amount()
        {
            return Math.round((this._after_commission_percent || 0) * this.commission_sale / 100);
        }

        get commission_get_percent()
        {
            return (this._month_percent || 0) + (this._after_commission_percent || 0)
        }

        get commission_get_percent_regulation()
        {
            return Number(this.regulation.month_percent || 0) + Number(this.regulation.after_commission_percent || 0)
        }

        get commission_get_percent_request()
        {
            if (this.request) {
                return Number(this.request.month_percent || 0) + Number(this.request.after_commission_percent || 0)
            } else {
                return (this._month_percent || 0) + (this._after_commission_percent || 0)
            }
        }

        get commission_get_percent_approve()
        {
            if (this.approved) {
                return Number(this.approved.month_percent || 0) + Number(this.approved.after_commission_percent || 0)
            } else if (this.request) {
                return (this._month_percent || 0) + (this._after_commission_percent || 0)
            } else {
                return ''
            }
        }

        get commission_get()
        {
            return this.month_amount + this.after_settlement_amount
        }

        get bonus_contract_after_vat()
        {
            return Math.max(this.parent.bonus_contract - this.parent.tndn_vat, 0);
        }

        get diff_employee_amount()
        {
            return Math.round((this._diff_employee_percent || 0) * this.bonus_contract_after_vat / 100);
        }

        get diff_part_amount()
        {
            return Math.round((this._diff_part_lead_percent || 0) * this.bonus_contract_after_vat / 100);
        }

        get diff_department_amount()
        {
            return Math.round((this._diff_department_lead_percent || 0) * this.bonus_contract_after_vat / 100);
        }

        get diff()
        {
            return this.diff_employee_amount + this.diff_part_amount + this.diff_department_amount
        }

        get risk_fund_amount ()
        {
            return Math.round((this._risk_fund || this._risk_fund_percent || 0) * this.commission_sale / 100)
        }

        isDiffValue(obj1, obj2, key) {
            return obj1[key] && Number(obj1[key]) !== Number(obj2[key]);
        }

        get totalDiffIs100() {
            const total = (this._diff_employee_percent || 0) + (this._diff_part_lead_percent || 0) + (this._diff_department_lead_percent || 0)
            return total === 100;
        }

        get totalMonthIs100() {
            const total = (this._month_employee_percent || 0) + (this._month_part_lead_percent || 0) + (this._month_department_lead_percent || 0)
            return total === 100;
        }

        get getKeysChanged()
        {
            let prepares = {
                'month_percent': 'month_percent',
                'after_commission_percent': 'after_commission_percent',
                'month_employee_percent': 'employee_percent',
                'month_part_lead_percent': 'part_percent',
                'month_department_lead_percent': 'department_percent'
            };
            let self = this;
            let status = false;
            Object.keys(prepares).forEach (key => {
                let value = prepares[key];
                if (Number(self[key]) != Number(self.regulation[value])) {
                    status = true;
                }
            })

            return status;
        }

        get validateBeforeSubmit()
        {
            let errors = {};
            if (!this.totalDiffIs100) {
                errors = {
                    diff_employee_percent: true,
                    diff_part_lead_percent: true,
                    diff_department_lead_percent: true,
                    totalDiff100: true
                }
            } else if(!this.totalMonthIs100) {
                errors = {
                    month_employee_percent: true,
                    month_part_lead_percent: true,
                    month_department_lead_percent: true,
                    totalMonthIs100: true
                }
            } else {
                if (!Number(this._month_percent || 0)) errors.month_percent_empty = true;
                if (!Number(this._after_commission_percent || 0)) errors.after_commission_percent_empty = true;
                errors.keyChanged = this.getKeysChanged;
            }
            return errors;
        }

        get submit_data() {
            return {
                regulation: this.regulation,
                commission_sale_percent: this._commission_sale_percent || 0,
                month_percent: this._month_percent || 0,
                after_commission_percent: this._after_commission_percent || 0,
                diff_employee_percent: this._diff_employee_percent || 0,
                diff_part_percent: this._diff_part_lead_percent || 0,
                diff_department_percent: this._diff_department_lead_percent || 0,
                month_employee_percent: this._month_employee_percent || 0,
                month_part_percent: this._month_part_lead_percent || 0,
                month_department_percent: this._month_department_lead_percent || 0,
                errors: this.validateBeforeSubmit
            }
        }
    }
</script>
