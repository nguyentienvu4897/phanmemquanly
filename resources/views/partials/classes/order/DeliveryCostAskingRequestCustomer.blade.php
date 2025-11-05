@include('partials.classes.order.DeliveryCostAskingRequestCustomerProduct')
<script>
    class DeliveryCostAskingRequestCustomer extends BaseChildClass {

		before(form) {
			this.shipping_methods = SHIPPING_METHODS;
			this.number = ['cost'];
		}

		get rowspan() {
			return this.products.length + 2;
		}

		get reply_rowspan() {
			return this.products.length + 1;
		}

		get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new DeliveryCostAskingRequestCustomerProduct(val, this));
        }

		addProduct(product) {
			let exist = this.products.find(val => val.product_id == product.product_id);
			if (exist) exist.qty++;
			else {
				let new_item = new DeliveryCostAskingRequestCustomerProduct({product, units: product.units, product_id: product.product_id}, this);
				new_item.unit_id = new_item.units[0].unit_id;
				if (!this._products) this._products = [];
				this._products.push(new_item);
			}
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

		clearProducts() {
			this._products = [];
		}

        get submit_data() {
            return {
                customer_id: this.customer_id,
                shipping_method: this.shipping_method,
				products: this.products.map(val => val.submit_data)
            }
        }

		get reply_data() {
            return {
                customer_id: this.customer_id,
				cost: this._cost
            }
        }
    }
</script>
