<script>
    class ContractStateDelivery extends BaseChildClass {

		before(form) {
            this.products = [];
		}

        after(form) {

        }

        set products(value) {
            this._products = (value || []).map(val => new ContractStateDeliveryProduct(val, this));
        }

        get products() {
            return this._products;
        }

        get all_products() {
            if (!this.parent.state_delivery) return [];
            let used = [];
            this.parent.state_delivery.forEach(state => {
                if (state != this) {
                    (state.products || []).forEach(val => {
                        if (!used[val.product_id]) {
                            used[val.product_id] = val.quantity;
                        } else {
                            used[val.product_id] += val.quantity;
                        }
                    })
                }
            })

            return this.parent.products.filter(val => !used[val.product_id] || val.quantity > used[val.product_id])
        }

        get paymentAvailable() {
            let used = [];
            this.parent.state_delivery.forEach(state => {
                if (state != this) {
                    used.push(state.contract_payment_index);
                }
            })
            return this.parent.payments.filter(val => !arrayInclude(used, val.index))
        }

        addProduct() {
            this._products.push(new ContractStateDeliveryProduct({}, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                contract_payment_index: this.contract_payment_index,
            }
        }
    }
</script>
