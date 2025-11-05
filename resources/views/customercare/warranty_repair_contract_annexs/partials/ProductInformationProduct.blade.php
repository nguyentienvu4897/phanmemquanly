<script>
    class ProductInformationProduct extends BaseChildClass {
        before(form) {
            this.no_set = ['total_cost', 'total_price', 'total_sell_price', 'warranty_discount',
                'price_after_extra',
                'price_after_discount', 'amount_after_extra',
                'amount_after_discount', 'amount_discount',
                'quantity'
            ];
            this.company = @json(auth()->user()->info->company);
        }

        after(form) {
            if (this.parent.parent.mode == 'create') {
                this._quantity = 0;
                this._price_extra = 0;
            } else {
                this._quantity = form.quantity;
                this._price_extra = form.price_extra;
            }
            if((this.parent.parent.mode == 'create' || this.parent.parent.mode == 'edit') && isUndefined(this.sale_percent)) {
                if(this.parent.type != 'ncck') {
                    this.sale_percent = this.company.old_customer_discount_supplies_percent;
                } else {
                    this.sale_percent = 0;
                }
            }

            if (this.units) {
                let unit = this.units.find(val => val.unit_id == this.unit_id);
                if (!this._sell_price) this.sell_price = unit ? unit.prices[0].price : 0;
            }
        }

        changeUnit() {
            let unit = this.units.find(val => val.unit_id == this.unit_id);
            this.unit_name = unit ? unit.name : '';
            this.sell_price = unit ? unit.prices[0].price : 0;
        }

        get unit() {
            return this.units ? this.units.find(val => val.unit_id == this.unit_id) : null;
        }

        get warning_price_date() {
            if (!this.unit || !this.unit.prices) return null;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            if (!price_type.expected_prices || !price_type.expected_prices.length) return null;
            return price_type.expected_prices[0].effect_date;
        }

        set product_id(value) {
            this._product_id = value;
        }

        get product_id() {
            return this._product_id;
        }

        set unit_id(value) {
            this._unit_id = value;
        }

        get unit_id() {
            return this._unit_id;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get unit_name() {
            return this._unit_name;
        }

        set product_name(value) {
            this._product_name = value;
        }

        get product_name() {
            return this._product_name;
        }

        set price(value) {
            this._price = value;
        }

        set sell_price(value) {
            return this._sell_price = value;
        }

        get price() {
            return this._price;
        }

        get sell_price() {
            return this._sell_price;
        }

        set quantity(value) {
            if (value > this.contract_qty) value = Math.max(this.contract_qty, 0);
            this._quantity = value;
            this.calculatePriceExtra();
        }

        get quantity() {
            return this._quantity || 0;
        }

        calculatePriceExtra = () => {
            let product_repair = this.parent.parent.wr_service_contract?.product_repairs.find(val => val.product_id == this.parent.product_id);
            if (!product_repair) return;
            let item = product_repair.items.find(val => val.product_id == this.product_id);
            let rate = (this._quantity || 0) / item.quantity;
            this._price_extra = rate * (item.price_extra || 0);
        }

        get total_price() {
            return this.quantity * (this._price || 0);;
        }

        get total_sell_price() {
            return this.quantity * (this._sell_price || 0);
        }
        // chi phí được bảo hành
        get discount_cost() {
            return this._discount_cost ? this._discount_cost.toLocaleString('en') : 0;
        }
        set discount_cost(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._discount_cost = value;
        }
        // khách phải trả sau bảo hành
        get total_cost() {
            return this.total_sell_price - (this._discount_cost || 0);
        }
        // tiền chiết khấu
        get tp_discount() {
            return this.sale_percent * this.amount_after_extra / 100
        }
        // thành tiền sau gửi sau chiết khấu
        get total_cost_after_discount() {
            return this.amount_after_extra - (this.tp_discount || 0);
        }

        set time_to_has(value) {
            this._time_to_has = value;
        }

        get time_to_has() {
            return this._time_to_has;
        }

        set note(value) {
            this._note = value;
        }

        get note() {
            return this._note;
        }

        // phần này trên hợp đồng

        // Doanh số vượt trội
        set price_extra(value) {
            this._price_extra = value ? parseNumberString(value) : 0;
        }

        get price_extra() {
            return this._price_extra ? this._price_extra.toLocaleString('en') : 0;
        }

        // đơn giá sau gửi
        get price_after_extra() {
            return Number(this.sell_price) + (this.quantity ? ( Number(this._price_extra || 0) / this.quantity) : 0)
        }
        // đơn giá chiết khấu
        get price_after_discount() {
            return this.price_after_extra - (this.price_after_extra * this.sale_percent / 100);
        }

        // thành tiền sau Doanh số vượt trội
        get amount_after_extra() {
            return this.price_after_extra * this.quantity;
        }

        // thành tiền sau chiết khấu
        get amount_after_discount() {
            return this.price_after_discount * this.quantity;
        }
        // thành tiền chiết khấu
        get amount_discount() {
            return (this.amount_after_extra || 0) - (this.amount_after_discount || 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                price: this.price,
                sell_price: this.sell_price,
                quantity: this.quantity,
                total_sell_price: this.total_sell_price,
                discount_cost: this._discount_cost,
                total_cost: this.total_cost,
                time_to_has: this.time_to_has,
                note: this.note,
            }
        }

        get submit_data_repair() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                price: this.price,
                sell_price: this.sell_price,
                quantity: this.quantity,
                total_sell_price: this.total_sell_price,
                discount_cost: this.tp_discount,
                total_cost: this.total_cost_after_discount,
                time_to_has: this.time_to_has,
                note: this.note,
                contract_qty: this.contract_qty || 0,

                sale_percent: this.sale_percent,
                price_extra: this._price_extra || 0,
                price_after_extra: this.price_after_extra,
                price_after_discount: this.price_after_discount,
                amount_after_extra: this.amount_after_extra,
                amount_after_discount: this.amount_after_discount,
                amount_discount: this.amount_discount,
                sale_max_percent: this.sale_max_percent || 0,
            }
        }
    }
</script>
