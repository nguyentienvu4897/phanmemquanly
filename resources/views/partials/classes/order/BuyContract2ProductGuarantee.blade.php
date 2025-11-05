<script>
    class BuyContract2ProductGuarantee {
        constructor(product, parent) {
        	this.no_set = ['amount', 'amount_after_discount'];
            this.parent = parent;
            this.kpi_orders = @json(App\Model\Product\ManufactureKpiOrder::getData());
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
            this._expected_time = product.expected_time;
            this._expected_port = product.expected_port;
            this._delivery_expected_time = product.delivery_expected_time;
        }

        get delivery_expected_time() {
            if (!this._delivery_expected_time) return null;
            return moment(this._delivery_expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set delivery_expected_time(value) {
            if (!value) return this._delivery_expected_time = null;
            this._delivery_expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            this.calculateExpectedPort();
            this.calculateExpectedTime();
        }

        get expected_port() {
            if (!this._expected_port) return null;
            return moment(this._expected_port, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_port(value) {
            if (!value) return this._expected_port = null;
            this._expected_port = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            this.calculateExpectedTime();
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set method (value) {
            let self = this;
            this._method = value;
            let form = this.parent;
            if (value) {
                this.kpi_order = this.kpi_orders.find(val => val.manufacture_id == this.manufacture_id && val.method == self.method);
                console.log(this.kpi_order);
            }
        }

        get method () {
            return this._method;
        }

        calculateExpectedPort() {
            let form = this.parent;
            if (this.kpi_order && this._delivery_expected_time) {
                let number_date_add = (this.kpi_order.date_contract || 0) + (this.kpi_order.date_delivery_inland || 0) + (this.kpi_order.date_delivery_foreign || 0);
                this._expected_port = moment(this._delivery_expected_time, "YYYY-MM-DD").add(number_date_add, 'days').format('YYYY-MM-DD');
            }
        }

        calculateExpectedTime() {
            let form = this.parent;
            if (this.kpi_order && this._expected_port) {
                let number_date_add = (this.kpi_order.date_expected_time || 0);
                this._expected_time = moment(this._expected_port, "YYYY-MM-DD").add(number_date_add, 'days').format('YYYY-MM-DD');
            }
        }

        autoFillExpectedPort = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.product_guarantees.forEach(function (product) {
                    product.expected_port = self.expected_port;
                })
            }
        }

        autoFillExpectedTime = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.product_guarantees.forEach(function (product) {
                    product.expected_time = self.expected_time;
                })
            }
        }

        autoFillDelivery = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.product_guarantees.forEach(function (product) {
                    product.delivery_expected_time = self.delivery_expected_time;
                })
            }
        }

        autoFillShippingMethod = (index) => {
            let self = this;
            if (index == 0) {
                self.parent.product_guarantees.forEach(function (promotion) {
                    promotion.method = self.method;
                    promotion.calculateExpectedPort();
                    promotion.calculateExpectedTime();
                })
            }
        }

        autoFillGroupEndPort = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.product_guarantees.forEach(function (product) {
                    product.group_end_port_id = self.group_end_port_id;
                    product.calculateExpectedPort();
                    product.calculateExpectedTime();
                })
            }
        }

        autoFillGuarantee = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.product_guarantees.forEach(function (product) {
                    product.guarantee = self.guarantee;
                })
            }
        }



        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? numberWithCommas(this._price) : 0;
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
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundDown(parseNumberString(value), 0) + this.price_dot;
        }

        get price_after_discount() {
            if (this.price_after_discount_dot) return !isUndefined(this._price_after_discount) ? numberWithCommas(this._price_after_discount) : 0;
            return !isUndefined(this._price_after_discount) ? numberWithCommas(roundNumber(this._price_after_discount, 4)) : 0;
        }

        set price_after_discount(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this.price_after_discount_dot = match_dot ? match_dot[0] : null;
            this._price_after_discount = roundDown(parseNumberString(value), 0) + this.price_after_discount_dot;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            if (value > this.available_qty) value = this.available_qty;
            this._qty = Number(value);
        }

        get amount () {
            return roundNumber((this._qty || 0) * (this._price || 0), 2);
        }

        get amount_after_discount() {
            return roundNumber((this._qty || 0) * (this._price_after_discount || 0), 2);
        }



        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this._price || 0,
                price_after_discount: this._price_after_discount || 0,
                amount: this.amount,
                amount_after_discount: this.amount_after_discount,
                qty: this._qty,
                firm_warranty_confirm_item_id: this.firm_warranty_confirm_item_id,
                firm_warranty_confirm_id: this.firm_warranty_confirm_id,
                firm_warranty_confirm_code: this.firm_warranty_confirm_code,
                delivery_expected_time: this._delivery_expected_time,
                expected_time: this._expected_time,
                expected_port: this._expected_port,
                method: this.method,
                guarantee: this.guarantee,
                group_end_port_id: this.group_end_port_id,

                customs_declaration: this.customs_declaration ? 1 : 0
            }
        }
    }
</script>
