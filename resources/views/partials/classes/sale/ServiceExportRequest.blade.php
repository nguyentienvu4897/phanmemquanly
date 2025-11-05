<script>
    class ServiceExportRequest extends BaseClass{
        before() {
            this.set_on_contract = [
                'products', 'customer_type', 'customer_name', 'customer_address',
                'customer_mobile', 'customer_contact_name', 'contact_address', 'note',
                'customer_contact_phone', 'delivery_place', 'customer_short_name', 'identity_card_number',
                'customer_id', 'vat_percent', 'warehouse_id'
            ];
            this.no_set = ['total_price']
            this.items = [];
            this.revenue_costs = [];
            this.costs = [];
        }

        get contractable() {
            return this._contractable;
        }

        set contractable(value) {
            this._contractable = value || {};
            this.set_on_contract.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        set items(value) {
            this._items = (value || []).map(val => new ServiceExportRequestItem(val, this));
        }

        get items() {
            return this._items;
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ServiceExportRequestCost(val, this));
        }

        get revenue_costs() {
            return this._revenue_costs;
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ServiceExportRequestCost(val, this));
        }

        get costs() {
            return this._costs;
        }

        get total_qty () {
            return this.items.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0)
        }

        get total_price () {
            return this.items.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + (Number(cur.qty) * (Number(cur.price) - Number(cur.value_discount)));
            }, 0)
        }

        get total_discount () {
            return this.items.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + (Number(cur.value_discount) * cur.qty);
            }, 0)
        }

        get total_price_vat () {
            return roundNumber(this.total_price * parseFloat(this.vat_percent) / 100, 0)
        }

        get total_price_after_vat () {
            return this.total_price + this.total_price_vat;
        }

        get total_revenue_cost_price () {
            return this.revenue_costs.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + Number(cur._price);
            }, 0)
        }

        get total_revenue_cost_discount () {
            return this.revenue_costs.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + Number(cur._value_discount);
            }, 0)
        }

        get total_revenue_cost_price_vat () {
            return roundNumber(this.total_revenue_cost_price * parseFloat(this.vat_percent) / 100, 0)
        }

        get total_revenue_cost_price_after_vat () {
            return this.total_revenue_cost_price + this.total_revenue_cost_price_vat;
        }

        get total_cost_price () {
            return this.costs.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + Number(cur._total_price);
            }, 0)
        }

        get total_cost_discount () {
            return this.costs.filter(c => c.need_export).reduce((acc, cur) => {
                return acc + Number(cur._value_discount);
            }, 0)
        }

        get total_cost_price_vat () {
            return this.total_cost_price * parseFloat(this.vat_percent) / 100
        }

        get total_cost_price_after_vat () {
            return this.total_cost_price + this.total_cost_price_vat;
        }

        get check_all_items() {
            const serviceExports = (this.items || []).filter(val => val.need_export);
            return serviceExports.length === this.items.length;
        }

        set check_all_items(value) {
            this.items.forEach(val => {
                val.need_export = !!value;
            });
        }

        get check_all_revenue_costs() {
            const revenue_costs_checked = (this.revenue_costs || []).filter(val => val.need_export);
            return revenue_costs_checked.length === this.revenue_costs.length;
        }

        set check_all_revenue_costs(value) {
            this.revenue_costs.forEach(val => {
                val.need_export = !!value;
            });
        }

        get check_all_costs() {
            const costs_checked = (this.costs || []).filter(val => val.need_export);
            return costs_checked.length === this.costs.length;
        }

        set check_all_costs(value) {
            this.costs.forEach(val => {
                val.need_export = !!value;
            });
        }
    }
</script>
