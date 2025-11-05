<script>
    class BenefitRate extends BaseClass
    {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        set name(value) {
            this._name = value ?? '';
        }

        get name() {
            return this._name ?? '';
        }

        set coefficient(value) {
            this._coefficient = value ?? 0;
        }

        get coefficient() {
            return this._coefficient || 0;
        }

        get submit_data() {
            return {
                id: this.id,
                name: this._name,
                coefficient: this._coefficient,
                product_groups: this.product_groups || [],
            }
        }
    }
</script>
