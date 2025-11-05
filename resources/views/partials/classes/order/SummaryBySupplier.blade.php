<script>
    class SummaryBySupplier {
        suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
        constructor(form) {
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set items(value) {
            this._items = (value || []).map(val => new OrderSummary2(val));
        }

        get items() {
            return this._items || [];
        }
    }
</script>
