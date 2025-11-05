@include('partials.classes.order.FastDeliveryCustomerProduct')
<script>
    class FastDeliveryCustomer {
        constructor(product, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (this.parent.parent.mode == 'create' || this.parent.parent.mode == 'edit' || (this.parent.parent.mode == 'show' && this.parent.parent.status == 2)) {
                this.available_customers = [];
                this.getAvailableCustomers();
            }
        }

        set products(value) {
            this._products = (value || []).map(val => new FastDeliveryCustomerProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        get rowspan() {
            return this.products.length + 2;
        }

        addProduct(value) {
            if (!this._products) this._products = [];
            this._products.push(new FastDeliveryCustomerProduct(value, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        set amount(value) {
            this._amount = value ? parseNumberString(value) : 0;
        }

        get amount () {
            return this._amount ? this._amount.toLocaleString('en') : '';
        }

        getAvailableCustomers () {
            let self = this;
            if (!this.parent.employee_id) {
                this.available_customers = [];
            }
            // tìm tất cả khách hàng được nhân viên này đặt
            this.parent.parent.products.forEach(function (product) {
                product.deliveries.forEach(function (delivery) {
                    delivery.customers.forEach(function (customer) {
                        if (customer.type == 2) return;
                        if (customer.order_request.employee_create.id != self.parent.employee_id) return;
                        if (self.available_customers.findIndex(val => val.customer_id == customer.customer.id) != -1) return;
                        self.available_customers.push({customer_code: customer.customer.code, customer_name: customer.customer.fullname, customer_id: customer.customer.id});
                    })
                })
            })
        }

        changeCustomer() {
            if (!this.customer_id) {
                this.customer_code = '';
                this.customer_name = '';
                this.products.forEach(function (product) {
                    product.product_id = '';
                    product.product_code = '';
                    product.product_name = '';
                })
            } else {
                let objIndex = this.available_customers.findIndex(val => val.customer_id == this.customer_id);
                this.customer_code = this.available_customers[objIndex].customer_code;
                this.customer_name = this.available_customers[objIndex].customer_name;
            }
            this.products.forEach(function (product) {
                product.getAvailableProducts();
            })
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                amount: this._amount,
                attachment: this.attachment,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
