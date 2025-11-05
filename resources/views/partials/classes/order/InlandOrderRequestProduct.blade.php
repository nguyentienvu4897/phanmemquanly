<script>
    class InlandOrderRequestProduct {
        constructor(product, parent) {
            this.parent = parent;
            this.no_set = ['unit_coefficient'];
            if (product) {
                for (let key in product) {
                    if (this.parent.mode == 'pre' && key == 'supplier_price') {
                        this[key] = product['suggest_price'];
                    } else {
                        if (!this.no_set.includes(key)) this[key] = product[key];
                    }
                }
                if (!this.unit_id) this.unit_id = this.units[0].unit_id;
                this.buyers = product.buyers || [new InlandOrderRequestProductBuyer({qty: this.qty}, this)];
            }
            if (!this._customers) this._customers = [new InlandOrderRequestProductDetail({}, this)];
            if (!this._root_customers) this._root_customers = [new InlandOrderRequestProductDetail({}, this)];
        }

        addCustomer() {
            if (!this._customers) this._customers = [];
            this._customers.push(new InlandOrderRequestProductDetail({}, this));
        }

        set customers(value) {
            this._customers = (value || []).map(val => new InlandOrderRequestProductDetail(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        set root_customers(value) {
            this._root_customers = (value || []).map(val => new InlandOrderRequestProductDetail(val, this));
        }

        get root_customers() {
            return this._root_customers || [];
        }

        set buyers(value) {
            this._buyers = (value || []).map(val => new InlandOrderRequestProductBuyer(val, this));
        }

        get buyers() {
            return this._buyers || [];
        }

        get sum_qty() {
            if (!this.customers.length) return 0;
            return this.customers.reduce((acc, cur) => {
                return acc + (cur.qty || 0);
            }, 0);
        }

        get sum_request_qty() {
            return this.customers.reduce((acc, cur) => {
                return acc + (cur.request_qty || 0);
            }, 0) + (this.order_company_request_qty || 0);
        }

        get in_stock() {
            return this._in_stock;
        }

        set in_stock(value) {
            this._in_stock = Number(value);
        }

        get in_warehouse() {
            return this._in_warehouse;
        }

        set in_warehouse(value) {
            this._in_warehouse = Number(value);
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
        }

        get display_in_warehouse() {
            return roundDown((this.in_warehouse || 0) / this.unit_coefficient);
        }

        set price(value) {
            this._price = Number(value);
        }

        get price() {
            if (this.parent.mode == 'show') return this._price;
            if (!this.unit || !this.unit.prices) return 0;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            return (price_type.price || 0);
        }

        get suggest_price() {
            return this._suggest_price ? this._suggest_price.toLocaleString('en') : '';
        }

        set suggest_price(value) {
            this._suggest_price = roundNumber(parseNumberString(value), 2);
        }

        get supplier_id() {
            return this._supplier_id || '';
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get total_suggest_price() {
            return this.sum_qty * (this._suggest_price || 0);
        }

        get total_cost() {
            return (this.parent.department_approver_id) ? this.total_supplier_price : this.total_suggest_price;
        }

        get pre_total_cost() {
            return this.total_suggest_price;
        }

        get supplier_price() {
            return this._supplier_price ? this._supplier_price.toLocaleString('en') : '';
        }

        set supplier_price(value) {
            this._supplier_price = roundNumber(parseNumberString(value), 2);
        }

        get total_supplier_price() {
            return this.sum_qty * (this._supplier_price || 0);
        }

        get diff_price() {
            return (this._suggest_price || 0) - (this._supplier_price || 0);
        }

        get total_diff_price() {
            return  this.total_suggest_price - this.total_supplier_price;
        }

        get rowspan() {
            if ((this.parent.status != 4 && this.parent.mode == 'show') || this.parent.mode != 'show') {
                return this.customers.length + 2;
            }
            return this.customers.length + 1 + (this.order_company_request_qty != 0 ? 1 : 0);
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }

        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99)
                this._vat_percent = 99;
        }

        get total_amount_vat() {
            return roundNumber(this.total_suggest_price * this.vat_percent / 100, 0);
        }

        get root_rowspan() {
            if ((this.parent.status != 4 && this.parent.mode == 'show') || this.parent.mode != 'show') {
                return this.customers.length + 2;
            }
            return this.root_customers.length + 1 + (this.order_company_request_qty != 0 ? 1 : 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this.price,
                vat_percent: this.vat_percent,
                suggest_price: this._suggest_price,
                note: this.note,
                details: this.customers.map(val => val.submit_data)
            }
        }

        get approve_submit_data() {
            return {
                product_id: this.product_id,
                suggest_price: this._suggest_price,
                supplier_price: this._supplier_price,
                supplier_id: this.supplier_id,
                buyers: this.buyers.map(val => val.submit_data)
            }
        }

        removeCustomer(index) {
            this.customers.splice(index, 1);
        }

        get remain_qty() {
            let picked = (this.buyers || []).reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0);
            return this.qty - picked;
        }

        checkQty() {
            if (this.remain_qty > 0) {
                this.buyers.push(new InlandOrderRequestProductBuyer({qty: this.remain_qty}, this));
            } else {
                let temp = [];
                for (let i = 0; i < this.buyers.length; i++) {
                    let buyer = this.buyers[i];
                    let remain = this.getRemainQty(buyer);
                    if (remain < buyer.qty) {
                        if (remain > 0) {
                            buyer.qty = remain;
                            temp.push(buyer);
                        }
                        break;
                    } else temp.push(buyer);
                }
                this._buyers = temp;
            }
        }

        getRemainQty(current_buyer) {
            let picked = 0;
            if (!this.buyers) return this.qty;
            for (let i = 0; i < this.buyers.length; i++) {
                if (this.buyers[i] == current_buyer) break;
                picked += this.buyers[i].qty;
            }
            return this.qty - picked;
        }

        get sum_root_request_qty() {
            return this.root_customers.reduce((acc, cur) => {
                return acc + (cur.root_request_qty || 0);
            }, 0) + (this.root_order_company_request_qty || 0);
        }

        get is_first() {
            return this.parent.products[0] == this;
        }
    }
</script>
