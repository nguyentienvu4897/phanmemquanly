@include('partials.classes.sale.ProjectContractTabProduct')
<script>
    class ProjectContractTab extends BaseChildClass {
        before(form) {
            this.no_set = [];
            this.number = [
                'total_cost', 'total_extra_cost', 'cost_after_extra', 'sale_invoice', 'cost_after_sale',
                'cost_before_vat', 'vat_percent', 'vat_cost', 'cost_after_vat'
            ]
        }

        after(form) {}

        set products(value) {
            this._products = (value || []).map(val => new ProjectContractTabProduct(val, this))
        }

        get products() {
            return this._products || [];
        }

        get total_cost_after_extra () {
            return this._total_cost + this._total_extra_cost;
        }
    }
</script>
