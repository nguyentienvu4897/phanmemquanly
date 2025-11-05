@include('partials.classes.sale.ProjectContractGroupProduct')
<script>
    class ProjectContractGroup extends BaseChildClass {

        before(form) {
            this.no_set = ['name', 'quotation_template']
            this.number = [
                'total_cost', 'total_extra_cost', 'cost_after_extra', 'sale_invoice', 'cost_after_sale',
                'cost_before_vat', 'vat_percent', 'vat_cost', 'cost_after_vat'
            ]
        }

        after(form) {}

        get name() {
            return `VAT ${this._vat_percent}%`;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProjectContractGroupProduct(val, this));
        }
    }
</script>
