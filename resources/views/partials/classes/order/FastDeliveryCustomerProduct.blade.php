<script>
    class FastDeliveryCustomerProduct {
        constructor(form, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            if (this.parent.parent.parent.mode == 'create' || this.parent.parent.parent.mode == 'edit' ||  (this.parent.parent.parent.mode == 'show' && this.parent.parent.parent.status == 2)) {
                this.available_products = [];
                this.getAvailableProducts();
            }
        }

        getAvailableProducts () {
            let self = this;
            if (!this.parent.customer_id) {
                this.available_products = [];
            };
            this.parent.parent.parent.products.forEach(function (product) {
                product.deliveries.forEach(function (delivery) {
                    delivery.customers.forEach(function (customer) {
                        if (customer.type == 2) return;
                        if (customer.customer.id != self.parent.customer_id) return;
                        if (self.available_products.findIndex(val => val.product_id == product.product_id) != -1) return;
                        self.available_products.push({product_code: product.product_code, product_name: product.product_name, product_id: product.product.id})
                    })
                })
            })
        }

        changeProduct() {
            if (!this.product_id){
                this.product_code = '';
                this.product_name = '';
            } else {
                let objIndex = this.available_products.findIndex(val => val.product_id == this.product_id);
                this.product_code = this.available_products[objIndex].product_code;
                this.product_name = this.available_products[objIndex].product_name;
            }
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_code: this.product_code,
                product_name: this.product_name,
                method: this.method
            }
        }
    }
</script>
