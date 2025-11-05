<script>
    class ProjectAnalysisTabProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['total_cost', 'import_cost', 'import_vat_cost', 'import_cost_after_vat'];
        }

        after(form) {

        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get total_cost() {
            return this.price_with_extra * this.qty;
        }

        get vat_cost() {
            return Math.round(this.total_cost * this.parent.vat_percent / 100);
        }

        get cost_after_vat() {
            return this.total_cost + this.vat_cost;
        }

        get import_price() {
            return this._import_price ? this._import_price.toLocaleString('en') : 0;
        }

        set import_price(value) {
            this._import_price = Math.round(parseNumberString(value));
        }

        get import_cost() {
            return (this._import_price || 0) * this.qty;
        }

        get import_vat_cost() {
            return Math.round(this.import_cost * this.parent.vat_percent / 100);
        }

        get import_cost_after_vat() {
            return this.import_cost + this.import_vat_cost;
        }

        get submit_data() {
            return {

            }
        }
    }
</script>
