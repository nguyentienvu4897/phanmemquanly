<script>
    class PrepickCancel {
        constructor(form) {
			this.no_set = [];
			this.set_on_parent = ['products', 'warehouse_id', 'customer_id'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new PrepickCancelDetail(val));
        }

        get parent() {
            return this._parent;
        }

        set parent(value) {
            this._parent = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
            this.syncQty();
        }

        get submit_data() {
            return {
                prepick_cancel_request_id: this.prepick_cancel_request_id,
                products: this.products.map(val => val.submit_data),
                note: this.note
            }
        }

        updateStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id);
                if (product) {
                    val.prepick_qty = product.prepick_qty;
                } else {
                    val.prepick_qty = 0;
                }
            })
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid);
        }

        get can_submit() {
            return this.products.find(val => val._qty > 0 && val.need_cancel) && this.is_valid;
        }

        syncQty() {
            if (!this.parent || !this.parent.products) return;
            this.products.forEach(product => {
                let obj = this.parent.products.find(val => val.product_id == product.product_id && val.unit_id == product.unit_id);
                if (obj) {
                    product.request_qty = obj.qty;
                }
            })
        }
    }
</script>
