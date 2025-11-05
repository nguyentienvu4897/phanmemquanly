@include('partials.classes.sale.ProjectQuotationGroupProduct')
<script>
    class ProjectQuotationGroup extends BaseChildClass {

        before(form) {
            this.no_set = ['total_cost', 'total_extra_cost', 'cost_after_extra', 'sale_invoice', 'cost_after_sale',
                'cost_before_vat', 'vat_percent', 'vat_cost', 'cost_after_vat']
        }

        after(form) {}

        get name() {
            if (!this.tabs || !this.tabs.length) return '';
            return `VAT ${this.vat_percent}%`;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProjectQuotationGroupProduct(val, this));
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []);
            let products = [];
            this.tabs.forEach(tab => {
                tab.products.forEach(p => {
                    let exist = products.find(val => p.isSameWith(val));
                    if (exist) exist.tab_products.push(p);
                    else products.push({
                        tmp_product_id: p.tmp_product_id,
                        product_id: p.product_id,
                        product_name: p.product_name,
                        code: p.code,
                        unit_id: p.unit_id,
                        unit_name: p.unit_name,
                        tab_products: [p]
                    })
                })
            })
            this.products = products;
        }

        get price_name() {
            return this.parent.price_name;
        }

        get price_type() {
            return this.parent.price_type;
        }

        get mode() {
            return this.parent.mode;
        }

        get customer() {
            return this.parent.customer;
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0)
        }

        get total_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0);
        }

        get total_extra_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.extra_cost || 0;
            }, 0)
        }

        get cost_after_extra() {
            return this.total_cost + this.total_extra_cost;
        }

        get sale_invoice() {
            return (this.tabs || []).reduce((acc, cur) => {
                return acc + (cur._sale_invoice || 0);
            }, 0);
        }

        get cost_after_sale() {
            return this.cost_after_extra - this.sale_invoice;
        }

        get cost_before_vat() {
            return this.cost_after_sale;
        }

        get vat_percent() {
            if (!this.tabs || !this.tabs.length) return 0;
            return this.tabs[0].vat_percent;
        }

        get vat_cost() {
            return this.cost_before_vat * this.vat_percent / 100;
        }

        get cost_after_vat() {
            return this.cost_after_sale + this.vat_cost;
        }

        get submit_data() {
            return {
                total_cost: this.total_cost,
                sale_invoice: this.sale_invoice || 0,
                cost_after_sale: this.cost_after_sale,
                total_extra_cost: this.total_extra_cost,
                cost_after_extra: this.cost_after_extra,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                cost_after_vat: this.cost_after_vat,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
