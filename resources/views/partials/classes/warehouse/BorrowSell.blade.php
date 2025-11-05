<script>
    class BorrowSell {
        constructor(obj, mode = "edit", scope = null) {
			this.no_set = ['vat_percent', 'vat_cost_allocated', 'sum_amount_allocated_after_vat', 'sum_amount_allocated',
                'sum_amount_after_extra', 'sum_amount_after_extra_vat', 'sum_amount_after_extra_after_vat'];
			this.set_on_parent = ['products', 'product_export_requests', 'contract', 'type', 'support_accounting', 'tabs'];
            this.scope = scope;
            this.mode = mode;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
                this.contract = obj.contract;
                this.sale_invoice_percent = obj.contract?.sale_invoice_percent || 0;
                this.cost_after_commission = obj.contract?.cost_after_commission || 0;
                this.support_accounting = obj.contract?.support_accounting;
                this.products = obj.products;
                this.sale_invoice = obj.contract?.sale_invoice || 0;
                this.details = obj.details;
                this.tabs = obj.tabs || [];
            }
        }

        set sale_invoice (value) {
            this._sale_invoice = value;
        }

        get sale_invoice () {
            if (this.has_rebate_price) {
                let _sale_invoice = 0;
                this.products.forEach (product => {
                    _sale_invoice += (Number(product.discount_price || 0)) * product.borrow_sell_qty;
                })
                this._sale_invoice = _sale_invoice;
            }
            return this._sale_invoice;
        }

        get rebate_price () {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.rebate_price * cur.borrow_sell_qty);
            }, 0);
        }

        get has_rebate_price () {
            return this.parent.contractable_type == "App\\Model\\Customers\\WrServiceContract";
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get parent() {
            return this._parent;
        }

        set parent(value) {
            this._parent = value;
            if (value) {
                this.set_on_parent.forEach((key) => {
                    if (value[key]) this[key] = value[key];
                })
                this.support_accounting = value.contract?.support_accounting;
                this.sale_invoice_percent = value.contract?.sale_invoice_percent || 0;
                this.cost_after_commission = value.contract?.cost_after_commission || 0;
                this.sale_invoice = value.contract?.sale_invoice || 0;
            }
        }

        set sale_invoice (value) {
            this._sale_invoice = value;
        }

        get sale_invoice () {
            if (this.has_rebate_price) {
                let _sale_invoice = 0;
                this.products.forEach (product => {
                    _sale_invoice += (Number(product.discount_price || 0)) * product.borrow_sell_qty;
                })
                this._sale_invoice = _sale_invoice;
            }
            return this._sale_invoice;
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new BorrowSellTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new BorrowSellProduct(val, this));
        }

        getDetails() {
            return this.products.reduce((acc, cur) => {
                return [...acc, ...cur.details];
            }, [])
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid);
        }

        get has_change() {
            return this.products.find(val => val.borrow_sell_qty > 0);
        }

        get can_submit() {
            return this.is_valid && this.has_change;
        }

        get need_contract_info() {
            return this.contract && this.contract.type != 3 && !this.has_rebate_price;
        }

        get sum_amount_allocated() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_allocated;
            }, 0);
        }

        get vat_percent () {
            if (!this.contract) return 0;
            return this.contract.vat_percent;
        }

        get vat_cost_allocated() {
            return this.vat_percent / 100 * this.sum_amount_allocated;
        }

        get sum_amount_allocated_after_vat () {
            return this.sum_amount_allocated + this.vat_cost_allocated;
        }

        get sum_amount_after_extra() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_after_extra;
            }, 0);
        }

        get sum_amount_after_extra_vat() {
            if (!this.vat_percent) return 0;
            return Math.round(this.sum_amount_after_extra * (this.vat_percent || 0) / 100);
        }

        get sum_amount_after_extra_after_vat() {
            return this.sum_amount_after_extra + this.sum_amount_after_extra_vat;
        }

        get bear_the_shipping() {
            return this._bear_the_shipping;
        }

        set bear_the_shipping(value) {
            this._bear_the_shipping = !!value;
        }

        get submit_data() {
            return {
                borrow_sell_request_id: this.borrow_sell_request_id,
                products: this.products.map(val => val.submit_data),
                note: this.note,
                sum_amount_allocated: this.sum_amount_allocated,
                sum_amount_allocated_after_vat: this.sum_amount_allocated_after_vat,
                vat_cost_allocated: this.vat_cost_allocated,
                vat_percent: this.vat_percent,
                sum_amount_after_extra: this.sum_amount_after_extra || 0,
                sum_amount_after_extra_vat: this.sum_amount_after_extra_vat || 0,
                sum_amount_after_extra_after_vat: this.sum_amount_after_extra_after_vat || 0,
                bear_the_shipping: this.bear_the_shipping ? 1 : 0,
                tabs: this.tabs.map(val => val.submit_data)
            }
        }
    }
</script>
