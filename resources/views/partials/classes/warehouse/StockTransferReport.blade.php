<script>
    class StockTransferReport {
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

        get submit_data() {
            return {
                from_date: this._from_date,
                to_date: this._to_date,
                product_name: this.product_name,
                product_code: this.product_code,
                model: this.model,
                product_id: this.product ? this.product.id : null,
                company_id: this.company_id,
                brand_ids: this.brand_ids,
                group_ids: this.group_ids,
                manufacture_ids: this.manufacture_ids,
                product_types: this.product_types,
                product_cates: this.product_cates,
                year_stock: this.year_stock,
                check_in_stock: this.check_in_stock,
                brand_employee_id : this.brand_employee_id,
                buy_employee_id : this.buy_employee_id,
            }
        }
    }
</script>
