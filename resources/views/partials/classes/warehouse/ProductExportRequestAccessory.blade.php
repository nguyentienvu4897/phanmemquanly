<script>
    class ProductExportRequestAccessory extends ProductExportRequestDetail {
        no_set = ['total_amount', 'price'];
        constructor(object, parent) {
            super(object, parent);
        }

        get qty() {
            if (!this.parent.is_export) return 0;
            if (this.parent.parent.mode == 'show') return this._qty;
            return this.parent.qty * this.parent.unit_coefficient * this.base_qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get detail_type() {
            return 2;
        }

        get unit_id() {
            return this._unit_id || this._unit.id;
        }

        set unit_id(value) {
            this._unit_id = value;
        }

        get unit_name() {
            return this._unit_name || this._unit.name;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get price() {
            return 0;
        }

        set price(value) {

        }

        get submit_data() {
            return {
                id: this.id,
                detail_type: this.detail_type,
                product_name: this.product_name || this.product.name,
                code: this.code || this.product.code,
                unit_name: this.unit_name,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                price: this.price,
                in_stock: this.in_stock,
                prepick_qty: this.prepick_qty,
                total_amount: this.total_amount
            }
        }
    }
</script>
