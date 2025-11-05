@include('partials.classes.order.PurchaseInvoiceProductDeliveryCustomer')
<script>
    class PurchaseInvoiceProductDelivery {
        constructor(form, parent) {
        	this.no_set = ['qty', 'amount', 'amount_after_discount'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get rowspan() {
            return this.customers.length;
            // return 3;
        }

        set customers(value) {
            this._customers = (value || []).map(val => new PurchaseInvoiceProductDeliveryCustomer(val, this));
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
            if (this._price_dot) return !isUndefined(this._price) ? numberWithCommas(this._price) : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : 0;
        }

        set price(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._price_dot = match_dot ? match_dot[0] : null;
            this._price = roundDown(parseNumberString(value), 0) + this._price_dot;
            this._price_after_discount =  this._price;
            if (this._price < 0) this._price = -this._price;
        }

        set price_after_discount (value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            if (value > this._price) value = this._price;
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this.price_after_discount_dot = match_dot ? match_dot[0] : null;
            this._price_after_discount = roundDown(parseNumberString(value), 0) + this.price_after_discount_dot;
            if (this._price_after_discount < 0) this._price_after_discount = -this._price_after_discount;
            if (this._price_after_discount > this._price) this._price_after_discount = this._price;
        }

        get price_after_discount () {
            if (this.price_after_discount_dot) return !isUndefined(this._price_after_discount) ? numberWithCommas(this._price_after_discount) : '';
            return !isUndefined(this._price_after_discount) ? numberWithCommas(roundNumber(this._price_after_discount, 4)) : 0;
        }

        get amount() {
            return roundNumber((this.qty || 0) * (this._price || 0), 2);
        }

        get amount_after_discount() {
            return roundNumber((this.qty || 0) * (this._price_after_discount || 0), 2);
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
                customers: this.customers.map(val => val.submit_data)
            }
        }
    }
</script>
