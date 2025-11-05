<script>
    class ServiceAccountingRequest extends BaseClassWithFile {
        before() {
            this.set_on_contract = [
                'products', 'customer_type', 'customer_name', 'customer_address',
                'customer_mobile', 'customer_contact_name', 'contact_address', 'note',
                'customer_contact_phone', 'delivery_place', 'customer_short_name', 'identity_card_number',
                'customer_id', 'vat_percent', 'warehouse_id', 'delivery_vat_percent'
            ];
            this.no_set = ['total_price', 'payed_cost', 'vat_percent']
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
            this._items = (value || []).map(val => new ServiceAccountingRequestItem(val, this));
        }

        get items() {
            return this._items;
        }

        set revenue_costs(value) {
            this._revenue_costs = (value || []).map(val => new ServiceAccountingRequestCost(val, this));
        }

        get revenue_costs() {
            return this._revenue_costs;
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ServiceAccountingRequestCost(val, this));
        }

        get costs() {
            return this._costs;
        }

        get isAccountingDeliveryCostProjectContract()
        {
            return this._costs.length === 1 && this._costs[0]?.name?.includes('Chi phí vận chuyển') && this.contractable_type?.includes('ProjectContract')
        }

        get vat_percent() {
            if (this.isAccountingDeliveryCostProjectContract) {
                return this.delivery_vat_percent;
            } else {
                return this._vat_percent;
            }
        }

        set vat_percent(value) {
            this._vat_percent = value;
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
                return acc + Number(cur._total_price);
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
            return roundNumber(this.total_cost_price * parseFloat(this.vat_percent) / 100, 0);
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

        get payed_cost() {
            return this.total_price_after_vat + this.total_revenue_cost_price_after_vat + this.total_cost_price_after_vat
        }

        get submit_data() {
            let data = {
                type: this.type,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                service_export_request_id: this.service_export_request_id,
                note: this.note,
                items: this.items.filter(i => i.need_export).map(i => i.submit_data),
                revenue_costs: this.revenue_costs.filter(i => i.need_export).map(i => i.submit_data),
                costs: this.costs.filter(i => i.need_export).map(i => i.submit_data),
                payed_cost: this.payed_cost
            }
            data = jsonToFormData(data);
            if (this.addition_attachments) {
                this.addition_attachments.forEach((a, ia) => {
                    if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                })
            }
            return data;
        }
    }
</script>
