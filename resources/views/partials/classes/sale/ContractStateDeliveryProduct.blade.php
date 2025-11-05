<script>
    class ContractStateDeliveryProduct extends BaseChildClass {

		before(form) {

		}

        after() {
            let indexObject = this.parent.parent.products.findIndex(obj => obj.product_id == this.product_id);
            this._total_quantity = indexObject != -1 ? this.parent.parent.products[indexObject].quantity : '';
        }

        get productsAvailable() {
            let used = [];
            this.parent.products.forEach(val => {
                if (val != this) {
                    used.push(val.product_id);
                }
            })
            return this.parent.all_products.filter(product => !arrayInclude(used, product.product_id))
        }

        onChangeProduct() {
            let indexObject = this.parent.all_products.findIndex(obj => obj.product_id == this.product_id);
            this._total_quantity = indexObject != -1 ? this.parent.all_products[indexObject].quantity : '';
            if (!this.product_id) {
                this._quantity = ''
            }
        }

        get total_quantity() {
            this.onChangeProduct();
            return this._total_quantity || '';
        }

        get quantityAvailable () {
            let indexProduct = this.parent.parent.products.findIndex(product_contract => product_contract.product_id == this.product_id);
            let product = this.parent.parent.products[indexProduct];
            let quantityUsed = 0;
            let self = this;
            (this.parent.parent.state_delivery || []).forEach(state => {
                state.products.forEach(product_state_delivery => {
                    if (product_state_delivery != self && product_state_delivery.product_id == self.product_id) {
                        quantityUsed += Number(product_state_delivery.quantity);
                    }
                })
            })
            return product.quantity - quantityUsed
        }

        set quantity(value) {
            let quantityAvailable = this.quantityAvailable;
            if (value > quantityAvailable) {
                this._quantity = Number(quantityAvailable)
            } else {
                this._quantity = value;
            }
        }

        get quantity() {
            return this._quantity;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
				quantity: this._quantity,
            }
        }
    }
</script>
