<script>
    class BorrowExport {
        constructor(obj, mode = "edit", scope = null) {
			this.no_set = [];
			this.set_on_parent = ['products', 'product_export_requests'];
            this.scope = scope;
            this.mode = mode;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
                this.products = obj.products;
                this.details = obj.details;
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get parent() {
            return this._parent;
        }

        set parent(value) {
            this._parent = value;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (value[key]) this[key] = value[key];
                })
            }
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new BorrowExportProduct(val, this));
        }

        get submit_data() {
            return {
                borrow_export_request_id: this.borrow_export_request_id,
                products: this.products.map(val => val.submit_data),
                note: this.note
            }
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid);
        }

        get has_change() {
            return this.products.find(val => val.borrow_export_qty > 0);
        }

        get can_submit() {
            return this.is_valid && this.has_change;
        }
    }
</script>
