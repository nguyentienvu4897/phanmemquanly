@include('partials.classes.order.InlandPurchaseInvoiceProductDeliveryCustomer')
<script>
    class InlandPurchaseInvoiceProductDelivery {
        constructor(form, parent) {
        	this.no_set = ['qty', 'amount', 'amount_after_discount', 'vat_cost', 'amount_after_vat',
            'amount_suggest', 'amount_after_discount_suggest', 'vat_cost_suggest', 'amount_after_vat_suggest'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }

            if (this.parent.parent.mode != 'show') {
                this.vat_percent = this.parent?.product?.vat_percent || 0;
            }
        }

        get rowspan() {
            return this.customers.length;
            // return 3;
        }

        set customers(value) {
            this._customers = (value || []).map(val => new InlandPurchaseInvoiceProductDeliveryCustomer(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get qty () {
            return (this._customers || []).reduce((acc, cur) => {
                return acc + (cur.qty || 0);
            }, 0);
        }

        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this.price_dot : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : '';
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 4);
            if (this._price < 0) this._price = -this._price;
            this._price_after_discount = this._price;
            if (this.parent.parent.status != 2) {
                this.price_suggest = this._price;
                this.price_after_discount_suggest = this._price;
            }
        }

        set price_after_discount (value) {
            if (value > this._price) value = this._price;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_after_discount_dot = match_dot ? match_dot[0] : null;
            this._price_after_discount = roundNumber(parseNumberString(value), 4);
            if (this._price_after_discount < 0) this._price_after_discount = -this._price_after_discount;
            if (this._price_after_discount > this._price) this._price_after_discount = this._price;

            if (this.parent.parent.status != 2) {
                this.price_after_discount_suggest = this._price_after_discount;
            }
        }

        get price_after_discount () {
            if (this.price_after_discount_dot) return !isUndefined(this._price_after_discount) ? this._price_after_discount.toLocaleString('en') + this.price_after_discount_dot : '';
            return !isUndefined(this._price_after_discount) ? numberWithCommas(roundNumber(this._price_after_discount, 4)) : '';
        }

        get amount() {
            return roundNumber((this.qty || 0) * (this._price || 0), 2);
        }

        get amount_after_discount() {
            return roundNumber((this.qty || 0) * (this._price_after_discount || 0), 2);
        }

        get vat_cost () {
            return this.amount_after_discount * this.vat_percent / 100;
        }

        get amount_after_vat () {
            return this.amount_after_discount + this.vat_cost;
        }

        get amount_suggest() {
            return roundNumber((this.qty || 0) * (this.price_suggest || 0), 2);
        }

        get amount_after_discount_suggest() {
            return roundNumber((this.qty || 0) * (this.price_after_discount_suggest || 0), 2);
        }

        get vat_cost_suggest () {
            return this.amount_after_discount_suggest * this.vat_percent / 100;
        }

        get amount_after_vat_suggest () {
            return this.amount_after_discount_suggest + this.vat_cost_suggest;
        }

        get contract_qty () {
            return this.customers.reduce((acc, cur) => {
                return acc + (cur.contract_qty || 0)
            }, 0);
        }

        get submit_data() {
            return {
                qty: this.qty,
                price: this._price,
                price_after_discount: this._price_after_discount,
                amount: this.amount,
                amount_after_discount: this.amount_after_discount,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                amount_after_vat: this.amount_after_vat,

                price_suggest: this.price_suggest || 0,
                price_after_discount_suggest: this.price_after_discount_suggest || 0,
                amount_suggest: this.amount_suggest,
                amount_after_discount_suggest: this.amount_after_discount_suggest,
                vat_cost_suggest: this.vat_cost_suggest,
                amount_after_vat_suggest: this.amount_after_vat_suggest,
                customers: this.customers.map(val => val.submit_data)
            }
        }
    }
</script>
