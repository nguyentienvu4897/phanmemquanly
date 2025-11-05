@include('partials.classes.sale.firm.contract.FirmContractTabProduct')
<script>
    class FirmContractTab extends BaseChildClass {
        before(form) {
            this.no_set = [
                'vat_cost', 'total_after_vat', 'total_extra', 'total_before_vat', 'vat_cost',
                'total_after_vat', 'option_products'
            ];
            this.number = [
                'input_extra_cost', 'total_cost'
            ]
            this.extra_cost_type = 1;
        }

        after(form) {}

        get combo_campaign_id() {
            return this._combo_campaign_id;
        }

        set combo_campaign_id(value) {
            this._combo_campaign_id = value;
        }

        get option_products() {
            const combos = this.parent.combo_campaigns
            const combo_gifts = this.parent.gifts

            let combo = combos.find(val => val.id == this.combo_campaign_id)
            if(!combo) {
                combo = combo_gifts.find(val => val.id == this.combo_campaign_id)
            }
            let products = [];
            const calculated_combo = combo.calculated_combo
            for(let i = 0; i < calculated_combo.length; i++) {
                products = products.concat(calculated_combo[i].list_products)
            }
            return products
        }

        get tab_combo_product() {
            return this._tab_combo_product ? 1 : 0;
        }

        set tab_combo_product(value) {
            this._tab_combo_product = value;
        }

        set products(value) {
            this._products = (value || []).map(val => new FirmContractTabProduct(val, this))
        }

        get products() {
            return this._products || [];
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur._quantity || 0);
            }, 0);
        }

        allocationExtraCost() {
            const extra_cost = this._input_extra_cost;
            if (this.extra_cost_type === 1) {
                let each = (extra_cost / this.sum_qty) || 0;
                this.products.forEach((product) => {
                    const total_extra_cost = Math.round(product._quantity * each);
                    product.total_extra_cost = total_extra_cost
                    product.price_extra = (total_extra_cost / product._quantity);
                });
            } else {
                let each = (extra_cost / this._total_cost) || 0;
                this.products.forEach((product) => {
                    const total_extra_cost = Math.round(product._total_cost * each)
                    product.total_extra_cost = total_extra_cost
                    product.price_extra = (total_extra_cost / product._quantity);
                });
            }
            // th sau hạch phân bổ bị lệch thì sẽ phân bổ lại sản phẩm gần nhất
            if (this.total_extra != extra_cost) {
                const diff = extra_cost - this.total_extra;
                for (let i = this.products.length - 1; i >= 0; i--) {
                    if (this.products[i]._quantity === 1) {
                        this.products[i]._price_extra += diff;
                        this.products[i]._total_extra_cost += diff;
                        return;
                    }
                }
            }
        }

        get total_extra() {
            return this.products.reduce((acc, cur) => {
                return acc + ((cur._quantity || 0) * (cur._price_extra || 0));
            }, 0);
        }

        get total_after_extra() {
            return this._total_cost + this.total_extra;
        }

        get total_discount() {
            if (this.parent.mode === 'show') {
                return this._total_discount || 0;
            } else {
                const percent = Number(this.parent.total_product_discount) / (Number(this.parent._total_product_cost) + Number(this.parent.total_product_extra))
                return Math.round(percent * this.total_after_extra);
            }
        }

        set total_discount(value) {
            this._total_discount = Number(value)
        }

        get total_before_vat() {
            if(this.parent?.isPrincipleContract || this.parent?.isPrincipleOrder) {
                return this.products.reduce((acc, cur) => {
                    return acc + (cur.total_cost_after_extra || 0);
                }, 0);
            } else {
                return this.total_after_extra - Math.round(this.total_discount || 0);
            }
        }

        get vat_cost () {
            this.products.forEach(p => p.vat_percent = this.vat_percent)
            return Math.round(this.total_before_vat * this.vat_percent / 100);
        }

        get vat_cost_decimal () {
            this.products.forEach(p => p.vat_percent = this.vat_percent)
            return roundNumber(this.total_before_vat * this.vat_percent / 100, 2);
        }

        get total_after_vat() {
            return this.total_before_vat + this.vat_cost
        }

        updateInStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id);
                if (product) {
                    val.in_stock = product.in_stock;
                    val.prepick_qty = product.prepick_qty;
                } else {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                }
            })
        }

        updateJoinStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id);
                if (product) {
                    val.join_qty = product.join_qty;
                } else {
                    val.join_qty = 0;
                }
            })
        }

        get submit_data() {
            return {
                name: this.name,
                firm_quotation_tab_id: this.firm_quotation_tab_id,
                total_discount: this.total_discount || 0,
                products: this.products.map(val => val.submit_data),
                combo_campaign_id: this.combo_campaign_id,
                tab_combo_product: this.tab_combo_product,
                vat_percent: this.vat_percent
            }
        }
    }
</script>
