<script>
    class PositionTransferInventoryImport {
        constructor(form, scope) {
			this.no_set = [];
            this.scope = scope;
            if (form) {
                this.warehouse_id = form.warehouse_id;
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
            this._products = (value || []).map(val => new PositionTransferInventoryImportProduct(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new PositionTransferInventoryImportProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get submit_data() {
            return {
                inventory_detail_id: this.inventory_detail_id,
                note: this.note,
                products: this.products.map(val => val.submit_data)
            }
        }

        checkExistPosition(position_id) {
            return this.products.find(val => val.from_position && val.from_position.id == position_id)
        }
    }
</script>
