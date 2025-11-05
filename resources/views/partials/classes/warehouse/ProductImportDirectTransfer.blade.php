<script>
    class ProductImportDirectTransfer {
        constructor(form, mode = 'edit') {
			this.no_set = ['created_at', 'products'];

            this.mode = mode;

            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.products = form.products;
                this._created_at = form.created_at;
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get userId() {
            return this.employee_create ? this.employee_create.id : DEFAULT_USER.id;
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductImportDirectTransferProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                note: this.note,
                receiver_id: this.receiver_id,
                approver_comment: this.approver_comment,
            }
        }

        addProduct(product) {
            let new_item = new ProductImportDirectTransferProduct({...product}, this);
            console.log(new_item);
            new_item.unit_id = new_item.units[0].unit_id;
            new_item.qty = product.product_qty;
            if (!this._products) this._products = [];
            this._products.push(new_item);
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }
    }
</script>
