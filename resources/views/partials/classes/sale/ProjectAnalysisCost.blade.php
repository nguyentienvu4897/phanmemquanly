<script>
    class ProjectAnalysisCost extends BaseChildClass {

        before(form) {
            this.no_set = [];
            this.active_tab = 0;
        }

        get import_cost() {
            return this.cost ? parseFloat(this.value_before_vat) * this.cost.rate_value_capital / 100 : 0;
        }

        get import_vat_cost() {
            return this.import_cost * parseFloat(this.vat_percent) / 100;
        }

        get import_cost_after_vat() {
            return this.import_cost + this.import_vat_cost;
        }

        get value_after_extra() {
            return Number(this.price || 0) + Number(this.value_extra || 0);
        }

        get submit_data() {
            return {

            }
        }
    }
</script>
