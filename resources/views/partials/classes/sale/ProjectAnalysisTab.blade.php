@include('partials.classes.sale.ProjectAnalysisTabProduct')
<script>
    class ProjectAnalysisTab extends BaseChildClass {

        before(form) {
            this.no_set = ['total_cost', 'vat_cost', 'cost_after_vat', 'import_cost', 'import_vat_cost', 'import_cost_after_vat'];
        }

        after(form) {

        }

        set products(value) {
            this._products = (value || []).map(val => new ProjectAnalysisTabProduct(val, this))
        }

        get products() {
            return this._products || [];
        }

        get total_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0)
        }

        get total_extra_cost() {
            return this._total_extra_cost || 0;
        }

        set total_extra_cost(value) {
            this._total_extra_cost = Number(value);
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value);
        }

        get vat_cost() {
            return Math.round(this.total_cost * this.vat_percent / 100);
        }

        get cost_after_vat() {
            return this.total_cost + this.vat_cost;
        }

        get import_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.import_cost;
            }, 0)
        }

        get import_vat_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.import_vat_cost;
            }, 0)
        }

        get import_cost_after_vat() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.import_cost_after_vat;
            }, 0)
        }

        get submit_data() {
            return {

            }
        }
    }
</script>
