@include('partials.classes.reports.BonusBusinessEmployeeReport')
<script>
    class BonusBusinessContractReport extends BaseClass{

        before(form) {

        }

        after(form) {

        }


        set employee_dt (value) {
            this._employee_dt = (value || []).map(val => new BonusBusinessEmployeeReport(val, this));
        }

        get employee_dt () {
            return this._employee_dt || [];
        }


        get rowspan() {
            return this.employee_dt.length + 1;
        }

    }
</script>
