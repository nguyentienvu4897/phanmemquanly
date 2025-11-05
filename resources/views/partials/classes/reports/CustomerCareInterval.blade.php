@include('partials.classes.reports.CustomerCareIntervalEmployee')
@include('partials.classes.reports.CustomerCareIntervalProvince')
@include('partials.classes.reports.CustomerCareIntervalCustomer')
<script>
    class CustomerCareInterval {

        constructor(object, configIntervalCustomerCare) {
            this.configIntervalCustomerCare = configIntervalCustomerCare;
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        set employees(value) {
            this._employees = (value || []).map(val => new CustomerCareIntervalEmployee(val, this));
        }

        get employees() {
            return this._employees;
        }

        get months()
        {
            let month_arr = [];

            this._employees.forEach(p => {
                month_arr.push(p.months);
            })

            return this.sum(month_arr);
        }

        get totalMoth()
        {
            let total_moth = 0;
            total_moth = this.months.reduce((accumulator, currentValue) => accumulator + currentValue, 0);
            return total_moth;
        }

        sum(arrays) {
            return arrays.reduce((acc, array) => acc.map((sum, i) => sum + array[i]), new Array(arrays[0].length).fill(0));
        }

    }
</script>
