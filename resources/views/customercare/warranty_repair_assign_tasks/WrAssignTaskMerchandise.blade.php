<script>
    class WrAssignTaskMerchandise extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
            if (this.parent.mode == 'create') {
                this.qty = 0;
            }
        }


        set qty (value) {
            this._qty = Number(value);
            this.parent.calculateAllItems();
        }

        get qty () {
            return this._qty || 0;
        }

        get product_code () {
            return this._product_code || this.product.code;
        }

        set product_code (value) {
            this._product_code = value;
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                qty: this.qty || 0,
                model_id: this.model_id,
                model_name: this.model_name,
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                origin_id: this.origin_id,
                origin_name: this.origin_name,
                unit_id: this.unit_id,
            }
        }
    }
</script>
