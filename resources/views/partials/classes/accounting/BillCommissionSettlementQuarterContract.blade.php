<script>
    class BillCommissionSettlementQuarterContract extends BaseChildClass {

        before(form) {
            this.no_set = ['sum_commission_contract',
                'sum_commission_employee', 'commission_bonus_contract', 'commission_bonus_employee']
        }

        after(form) {

        }

        set date_accounting(value) {
            this._date_accounting = value;
        }

        get date_accounting(){
            return this._date_accounting ? moment(this._date_accounting).format('DD/MM/YYYY') : null;
        }

        get sum_commission_contract () {
            return parseFloat(this.commission_month_contract) + parseFloat(this.commission_quarter_contract);
        }

        get sum_commission_employee () {
            return parseFloat(this.commission_month_employee) + parseFloat(this.commission_quarter_employee);
        }

        get commission_bonus_contract () {
            let percent = this.parent.progressive_offer_percent;
            if (this.parent.status == 2 || this.parent.status == 3 || this.parent.type_object == 2) {
                percent = this.parent.progressive_approval_percent;
            }
            return this.sum_commission_contract * percent / 100;
        }

        get commission_bonus_employee () {
            let percent = this.parent.progressive_offer_percent;
            if (this.parent.status == 2 || this.parent.status == 3 || this.parent.type_object == 2) {
                percent = this.parent.progressive_approval_percent;
            }
            return this.sum_commission_employee * percent / 100;
        }


        get submit_data() {
            return {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                actual_sale: this.actual_sale,
                diff_employee_amount: this.diff_employee_amount,
                commission_cost: this.commission_cost,
                commission_month_contract: this.commission_month_contract,
                commission_month_employee: this.commission_month_employee,
                commission_quarter_contract: this.commission_quarter_contract,
                commission_quarter_employee: this.commission_quarter_employee,
                sum_commission_contract: this.sum_commission_contract,
                sum_commission_employee: this.sum_commission_employee,
                commission_bonus_contract: this.commission_bonus_contract,
                commission_bonus_employee: this.commission_bonus_employee,
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                exportable_id: this.exportable_id,
                exportable_type: this.exportable_type,
                exportable_code: this.exportable_code,
                date_accounting: this._date_accounting
            }
        }
    }
</script>
