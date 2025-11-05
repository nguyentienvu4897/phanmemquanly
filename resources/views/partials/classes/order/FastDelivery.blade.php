@include('partials.classes.order.FastDeliveryCustomer')
<script>
    class FastDelivery {
        constructor(product, parent) {
        	this.no_set = ['amount'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (this.parent.mode == 'create' || this.parent.mode == 'edit' ||  (this.parent.mode == 'show' && this.parent.status == 2)) {
                this.available_employees = [];
                this.getAvailableEmployees();
            }
        }

        get amount () {
            return this.customers.reduce((acc, cur) => {
                return acc + (cur._amount || 0);
            }, 0);
        }

        set customers(value) {
            this._customers = (value || []).map(val => new FastDeliveryCustomer(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get rowspan() {
            return (this.customers.length + 1) + this.customers.reduce((acc, cur) => {
                return acc + (cur.products.length + 1);
            }, 0) + 1;
        }

        addCustomer(value) {
            if (!this._customers) this._customers = [];
            this._customers.push(new FastDeliveryCustomer(value, this));

        }

        removeCustomer(index) {
            this._customers.splice(index, 1);
        }

        getAvailableEmployees() {
            let self = this;
            this.parent.products.forEach(function (product) {
                product.deliveries.forEach(function (delivery) {
                    delivery.customers.forEach(function (customer) {
                        if (customer.type == 2) return;
                        if (self.available_employees.findIndex(val => val.employee_id == customer.order_request.employee_create.id) != -1) return;
                        let employee = customer.order_request.employee_create;
                        self.available_employees.push({employee_name: employee.info.fullname, employee_code: employee.info.code, employee_id: employee.id});
                    });
                })
            })
        }

        changeEmployee() {
            if (!this.employee_id) {
                this.employee_id = '';
                this.employee_code = '';
                this.employee_name = '';
                this.customers.forEach(function (customer) {
                    customer.customer_id = '';
                    customer.customer_code = '';
                    customer.customer_name = '';
                    customer.products.forEach(function (product) {
                        product.product_id = '';
                        product.product_code = '';
                        product.product_name = '';
                    })
                })
            } else {
                let objIndex = this.available_employees.findIndex(val => val.employee_id == this.employee_id);
                this.employee_code = this.available_employees[objIndex].employee_code;
                this.employee_name = this.available_employees[objIndex].employee_name;
            }
            this.customers.forEach(function (customer) {
                customer.getAvailableCustomers();
            });
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                amount: this.amount,
                customers: this.customers.map(val => val.submit_data)
            }
        }
    }
</script>
