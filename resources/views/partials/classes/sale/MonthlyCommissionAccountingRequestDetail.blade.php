<script>
    class MonthlyCommissionAccountingRequestDetail extends BaseChildClass {
        before() {
            this.no_set = ['monthly_commission_balance'];
        }

        get monthly_commission_balance() {
            return this.employees.reduce((acc, cur) => {
                return acc + Number(cur.debt);
            }, 0)
        }
    }
</script>
