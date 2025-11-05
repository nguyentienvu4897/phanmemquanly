<script>
    class ServiceContractItem {
        constructor(obj, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
            if (this.parent.mode == 'show') {
                this.qty = this.root_qty;
            }
        }

        get mode () {
            return this.parent.mode;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get origin_price() {
            return this._origin_price || 0;
        }

        set origin_price(value) {
            this._origin_price = Number(value);
        }

        get price() {
            return this._price || 0;
        }

        set price(value) {
            this._price = Number(value);
        }

        get total_discount() {
            return this._total_discount ? this._total_discount.toLocaleString('en') : 0;
        }

        set total_discount(value) {
            value = parseNumberString(value);
            this._total_discount = Number(value);
        }

        get work_price() {
            return this.price * this.qty;
        }

        get total_price_before_discount() {
            return this.price * this.qty;
        }

        get total_price() {
            return (this.price * this.qty) - (this._total_discount || 0);
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ServiceContractItemProduct(val, this));
        }

        get total_extra_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_extra_cost;
            }, 0);
        }

        get payed_cost () {
            let product_total_price = 0;
            (this._products || []).forEach(function (product) {
                 product_total_price += product.total_price;
            });
            return product_total_price + this.total_price;
        }

        get submit_data() {
            return {
                quotation_item_id: this.quotation_item_id,
                service_id: this.service_id,
                product_id: this.product_id,
                qty: this._qty,
                price: this.price,
                total_discount: this._total_discount,
                total_price: this.total_price,
                workdays: this.workdays,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
