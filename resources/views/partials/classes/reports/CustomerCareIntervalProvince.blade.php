<script>
    class CustomerCareIntervalProvince extends BaseChildClass{
        before(form) {

        }

        after(form) {
            this.configIntervalCustomerCare = this.parent.parent.configIntervalCustomerCare
        }

        set customers(value) {
            this._customers = (value || []).map(val => new CustomerCareIntervalCustomer(val, this));
        }

        get customers() {
            return this._customers;
        }

        get months()
        {
            let month_data = [];
            let customers = this.customers;
            let months = this.configIntervalCustomerCare;

            if(customers.length) {
                months.forEach(function(month, key)  {
                    let t = 0;
                    customers.forEach(c => {
                        let m = c.months.filter(val => val.month == month['month'] && val.value);
                        if(m.length) {
                            t += 1;
                        }
                    })
                    month_data[key] = t;
                });
            } else {
                months.forEach(function(month, key)  {
                    month_data[key] = 0;
                });
            }

           return month_data;
        }

        get totalProvince()
        {
            let total_province = 0;
            total_province = this.months.reduce((accumulator, currentValue) => accumulator + currentValue, 0);
            return total_province;
        }
    }
</script>
