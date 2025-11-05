
<script>
    class CommodityMarketReport {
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
                model: this.model,
                product_id: this.product ? this.product.id : null,
                product_group: this.product_group,
                customer_id: this.customer_id,
                company_id: this.company_id,
                department_id: this.department_id,
                employee_id: this.employee_id,
                brand_id: this.brand_id,
                group_id: this.group_id,
                supplier_id: this.supplier_id,
                manufacture_id: this.manufacture_id,
                product_type: this.product_type,
                brand_ids: this.brand_ids,
                group_ids: this.group_ids,
                supplier_ids: this.supplier_ids,
                manufacture_ids: this.manufacture_ids,
                product_types: this.product_types,
                product_cates: this.product_cates,
                model: this.model,
                report_type: this.report_type,
                report_type_detail: this.report_type_detail,
                province_id: this.province_id,
            }
        }
    }
</script>
