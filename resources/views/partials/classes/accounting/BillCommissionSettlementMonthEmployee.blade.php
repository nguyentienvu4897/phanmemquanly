@include('partials.classes.accounting.BillCommissionSettlementMonthContract');

<script>
    class BillCommissionSettlementMonthEmployee extends BaseChildClass {

        before(form) {
            this.no_set = ['sum_commission_month'];

        }

        after(form) {

        }

        set contracts (value) {
            this._contracts = (value || []).map(val => new BillCommissionSettlementMonthContract(val, this));
        }

        get contracts () {
            return (this._contracts || []);
        }

        get sum_commission_month () {
            return this._contracts.reduce((acc, cur) => {
                return acc + (cur.commission_month ?  parseFloat(cur.commission_month) : 0)
            }, 0);
        }



        get rowSpan () {
            return this.contracts.length + 1;
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                sum_commission_month: this.sum_commission_month,
                contracts: (this.contracts || []).map(val => val.submit_data),
            }
        }
    }
</script>
