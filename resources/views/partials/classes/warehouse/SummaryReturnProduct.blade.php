<script>
    class SummaryReturnProduct {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get from_date() {
            if (!this._from_date) return '';
            return moment(this._from_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set from_date(value) {
            if (!value) return this._from_date = null;
            this._from_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get accounting_warehouses() {
            return this._accounting_warehousess || [];
        }

        set accounting_warehouses(value) {
            this._accounting_warehousess = [...new Set(value)];
        }

        get submit_data() {
            return {
                from_date: this._from_date,
                to_date: this._to_date,
                status: this.status,
                model: this.model,
                code: this.code,
                product_id: this.product ? this.product.id : null,
                brand_id: this.brand_id,
                manufacture_id: this.manufacture_id,
                warehouse_import_code: this.warehouse_import_code,
                model_name: this.model_name,
                inland_buy_contract_new_code: this.inland_buy_contract_new_code,
                supplier_id: this.supplier_id,
                invoice2_code: this.invoice2_code,
            }
        }
    }
</script>
