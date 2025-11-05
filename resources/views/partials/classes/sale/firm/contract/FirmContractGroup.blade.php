@include('partials.classes.sale.firm.contract.FirmContractGroupProduct')
<script>
    class FirmContractGroup extends BaseChildClass {

        before(form) {
            this.no_set = ['name', 'vat_cost', 'total_extra', 'total_before_vat', 'vat_cost', 'total_after_vat', 'total_discount']
            this.number = [
                'vat_percent',
                'total_cost'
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
            this._products = (value || []).map(val => new FirmContractGroupProduct(val, this));
        }

        get tabs() {
            if(this.parent?.isPrincipleContract || this.parent?.isPrincipleOrder) {
                return this._tabs || [];
            } else {
                return this.parent.tabs.filter(t => t.vat_percent === this.vat_percent)
            }
        }

        set tabs(value) {
            this._tabs = (value || []);
            if(this.parent?.isPrincipleContract || this.parent?.isPrincipleOrder) {
                let products = [];
                this.tabs.forEach(tab => {
                    tab.products.forEach(p => {
                        let exist = products.find(val => p.isSameWith(val));
                        if (exist) exist.tab_products.push(p);
                        else products.push({
                            product_id: p.product_id,
                            product_name: p.product_name,
                            code: p.code,
                            unit_id: p.unit_id,
                            unit_name: p.unit_name,
                            tab_products: [p],
                            price: p._price || 0,
                            allocated_price: p._allocated_price || 0,
                            quantity: p._quantity || 0,
                        })
                    })
                })
                this.products = products;
            }
        }

        get total_extra() {
            return (this.tabs || []).reduce((acc, cur) => {
                return acc + cur.total_extra;
            }, 0);
        }

        get total_after_extra() {
            return this._total_cost + this.total_extra;
        }

        get total_discount() {
            return (this.tabs || []).reduce((acc, cur) => {
                return acc + (cur._total_discount || 0);
            }, 0);
        }

        get total_before_vat() {
            return this.total_after_extra - this.total_discount;
        }

        get vat_cost () {
            return Math.round(this.total_before_vat * this.vat_percent / 100);
        }

        get total_after_vat() {
            return this.total_before_vat + this.vat_cost
        }

        get submit_data() {
            return {
                firm_quotation_group_id: this.firm_quotation_group_id,
                total_discount: this.total_discount || 0,
                products: this.products.map(val => val.submit_data),
                vat_percent: this.vat_percent || 0
            }
        }
    }
</script>
