@include('partials.classes.tech.InstallSummaryProductChecksheetIndex')
<script>
    class InstallSummaryProduct extends BaseChildClass {
        constructor(form, parent) {
            super(form, parent);
        }

        before(form) {
            this.no_set = ['checksheet_indexes'];
            this.checksheet_indexes = form.checksheet_indexes;
            this.completed_qty = 0;
            this.real_work = 0;
        }

        after(form) {
            if (this._installed_qty == null) this.installed_qty = this.exported_qty;
        }

        get installed_qty() {
            return this._installed_qty || 0;
        }

        set installed_qty(value) {
            this._installed_qty = Number(value);
        }

        get completed_qty() {
            return this._completed_qty || 0;
        }

        set completed_qty(value) {
            this._completed_qty = Number(value);
        }

        get base_installed_qty() {
            return (this._installed_qty || 0) * this.unit_coefficient;
        }

        get base_recipe_work_norm() {
            if (this.product) return Number(this.product.norm);
            return 0;
        }

        get recipe_work_norm() {
            return this.base_recipe_work_norm * Number(this.unit_coefficient);
        }

        get recipe_total_work_norm() {
            return this.recipe_work_norm * this.installed_qty;
        }

        get real_work_norm() {
            if (this._real_work_norm == null) return this.recipe_work_norm || 0;
            return this._real_work_norm || 0;
        }

        get real_total_work_norm() {
            return this.real_work_norm * this.installed_qty;
        }

        set real_work_norm(value) {
            this._real_work_norm = Number(value);
        }

        get real_work() {
            return this._real_work || 0;
        }

        set real_work(value) {
            this._real_work = Number(value);
        }

        get effect() {
            return this._real_work ? Math.round( (this.real_total_work_norm || 0) / (this._real_work || 0) * 100) : '-';
        }

        get checksheet_indexes() {
            return this._checksheet_indexes || [];
        }

        set checksheet_indexes(value) {
            this._checksheet_indexes = (value || []).map(val => new InstallSummaryProductChecksheetIndex(val, this));
        }

        addChecksheetIndex(obj) {
            if (!this._checksheet_indexes) this._checksheet_indexes = [];
            this._checksheet_indexes.push(obj);
        }

        removeChecksheetIndex(index) {
            this._checksheet_indexes.splice(index, 1);
        }

        get has_checksheet() {
            if (this.parent.mode == 'show') return this.checksheet_indexes.length;
            return this.product && this.product.group && this.product.group.checksheet;
        }

        get checksheet_details() {
            if (!this.has_checksheet) return [];
            if (this.parent.mode == 'show') return this.checksheet_indexes[0].details;
            return this.product.group.checksheet.details;
        }

        calculateChecksheet() {
            if (this.parent.mode == 'show') return;
            if (!this.has_checksheet) return;
            let old = this.checksheet_indexes;
            this.checksheet_indexes = [...Array(this.base_installed_qty || 0).keys()].map(val => ({...this.product.group.checksheet}));
            this.checksheet_indexes.forEach((val, i) => {
                let exist_index = old[i];
                if (exist_index) {
                    val.product_attributes = exist_index.product_attributes;
                    val.seri = exist_index.seri;
                    val.checked_date = exist_index.checked_date;
                    val._details = exist_index._details;
                }
            })
        }

        get empty_count() {
            return this.parent.max_checksheet_index - this.checksheet_indexes.length;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                model_id: this.model_id,
                product_name: this.product_name,
                code: this.code,
                model_name: this.model_name,
                unit_name: this.unit_name,
                code: this.code,
                unit_coefficient: this.unit_coefficient,
                exported_qty: this.exported_qty,
                installed_qty: this.installed_qty,
                completed_qty: this.completed_qty,
                real_work_norm: this.real_work_norm,
                real_work: this.real_work,
                checksheet_indexes: this.checksheet_indexes.map(val => val.submit_data)
            }
        }
    }
</script>
