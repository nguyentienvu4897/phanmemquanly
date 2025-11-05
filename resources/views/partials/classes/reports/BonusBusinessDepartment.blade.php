@include('partials.classes.reports.BonusBusinessEmployee')
<script>
    class BonusBusinessDepartment extends BaseChildClass{

        before(form) {

        }

        after(form) {

        }

        set employees(value) {
            this._employees = (value || []).map(val => new BonusBusinessEmployee(val, this));
        }

        get employees() {
            return this._employees;
        }

        get sum_commission_cost()
        {
            return this._employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.commission_cost || 0);
            }, 0);
        }

        get sum_cost_sale ()
        {
            return this._employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.cost_sale || 0);
            }, 0);
        }

        get sum_extra()
        {
            return this._employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.extra || 0);
            }, 0);
        }

        get sum_diff_employee()
        {
            return this._employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.diff_employee || 0);
            }, 0);
        }

        get sum_commission_month ()
        {
            return this._employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.commission_month || 0);
            }, 0);
        }

        get sum_commission_quarter()
        {
            return this._employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.commission_quarter || 0);
            }, 0);
        }
    }
</script>
