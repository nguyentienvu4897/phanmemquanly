@include('partials.classes.sale.firm.contract.FirmContract')
<script>
    class PrincipleOrder extends FirmContract {
        before(form) {
            super.before(form);
        }

        after(form) {
            super.after(form);
        }

        get isPrincipleOrder()
        {
            return true;
        }

        get productIds()
        {
            return this.tab_products.map(p => p.product_id)
        }

        get list_orders ()
        {
            return this.tabs.reduce((acc, tab) => {
                if (tab.tab_combo_product) {
                    acc = [...acc, ...tab.option_products.filter(val => val.take_qty > 0)]
                } else {
                    acc = [...acc, ...tab.products.filter(val => val.quantity > 0)]
                }
                return acc;
            }, [])
        }

        calculateProducts() {
            let groups = [];
            this.tabs.forEach(tab => {
                let exist = groups.find(val => val.vat_percent == tab.vat_percent);
                if (exist) exist.tabs.push(tab);
                else groups.push({
                    vat_percent: tab.vat_percent,
                    tabs: [tab],
                });
                let products = tab.products;
                products.forEach(p => p.vat_percent = tab.vat_percent)
            })
            this.groups = groups;
            this.active_group = 0;
        }

        onChangeRevenueCostVatPercent() {
            this.revenue_costs.forEach(c => c.vat_percent = this.revenue_cost_vat_percent)
        }

        removeRevenueCost(index) {
            this._revenue_costs.splice(index, 1);
        }

        get submit_data() {
            this.calculateProducts();
            let data = {
                code: this.code,
                parent_contract_id: (this.parent_contract || {}).id,
                note: this.note,
                has_invoice: this.has_invoice,

                delivery_cost: this._delivery_cost || 0,
                delivery_vat_percent: this.delivery_vat_percent,
                delivery_vat: this.delivery_vat || 0,
                delivery_after_vat: this.delivery_after_vat || 0,

                total_market_costs_percent: this.total_market_costs_percent || 0,
                total_market_costs: this.total_market_costs || 0,
                market_costs: this.market_costs.filter(mc => mc._amount).map(val => val.submit_data),
                department_main: this.department_main,
                tabs: this.tabs.map(val => val.submit_data),
                groups: this.groups.map(val => val.submit_data).filter(g => g.products.length),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),

                combo_categories: this.combo_categories.map(val => val.submit_data),
                firm_contract_promotions: (this.all_combos || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    quantity: val.qty
                }))
            }
            data.department_main = JSON.stringify(data.department_main);
            data.tabs = JSON.stringify(data.tabs);
            data.groups = JSON.stringify(data.groups);

            data = jsonToFormData(data);
            return data;
        }
    }
</script>
