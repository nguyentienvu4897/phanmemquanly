<script>
    class CustomerCareIntervalEmployee extends BaseChildClass{

        before(form) {

        }

        after(form) {
        }

        set provinces(value) {
            this._provinces = (value || []).map(val => new CustomerCareIntervalProvince(val, this));
        }

        get provinces() {
            return this._provinces;
        }

        get months()
        {
            let month_arr = [];

            this._provinces.forEach(p => {
                month_arr.push(p.months);
            })

            return this.sum(month_arr) ;
        }

        get totalEmp()
        {
            let total_emp = 0;
            total_emp = this.months.reduce((accumulator, currentValue) => accumulator + currentValue, 0);
            return total_emp;
        }

        sum(arrays) {
            return arrays.reduce((acc, array) => acc.map((sum, i) => sum + array[i]), new Array(arrays[0].length).fill(0));
        }
    }
</script>
