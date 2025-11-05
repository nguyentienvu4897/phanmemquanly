<script>
    class AccountingPrepickCancel {
        constructor(form) {
            this.no_set = [];
            this.set_on_parent = ['products'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new AccountingPrepickCancelDetail(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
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
            this._products = (value || []).map(val => new AccountingPrepickCancelDetail(val));
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid);

        }

        get can_submit() {
            return this.products.find(val => val.can_submit) && this.is_valid;
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                products: this.products.map(val => val.submit_data),
                note: this.note
            }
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
