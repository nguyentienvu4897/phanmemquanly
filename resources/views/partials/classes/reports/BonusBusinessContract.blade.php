@include('partials.classes.reports.BonusBusinessEmployee')
@include('partials.classes.reports.BonusBusinessExport')
<script>
    class BonusBusinessContract extends BaseClass{

        before(form) {

        }

        after(form) {

        }


        set employees (value) {
            this._employees = (value || []).map(val => new BonusBusinessEmployee(val, this));
        }

        get employees () {
            return this._employees || [];
        }

        set exports (value) {
            this._exports = (value || []).map(val => new BonusBusinessExport(val, this));
        }

        get exports () {
            return this._exports || [];
        }

        get sum_diff_employee()
        {
            return this.employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.diff_employee || 0);
            }, 0) + this.exports.reduce((acc, cur) => {
                return acc + parseFloat(cur.sum_diff_employee || 0);
            }, 0);
        }

        get sum_commission_month ()
        {
            return this.employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.commission_month || 0);
            }, 0) + this.exports.reduce((acc, cur) => {
                return acc + parseFloat(cur.sum_commission_month || 0);
            }, 0);
        }

        get sum_commission_quarter()
        {
            return this.employees.reduce((acc, cur) => {
                return acc + parseFloat(cur.commission_quarter || 0);
            }, 0) + this.exports.reduce((acc, cur) => {
                return acc + parseFloat(cur.sum_commission_quarter || 0);
            }, 0);
        }

    }
</script>
