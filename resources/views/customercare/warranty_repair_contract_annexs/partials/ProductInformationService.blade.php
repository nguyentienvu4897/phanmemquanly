<script>
    class ProductInformationService extends BaseChildClass {
        before(form) {
            this.no_set = ['total_cost', 'total_price', 'total_sell_price', 'price_after_extra',
                'price_after_discount', 'amount_after_extra',
                'amount_after_discount', 'amount_discount', 'quantity'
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
                    this.sale_percent = this.company.old_customer_discount_percent;
                } else {
                    this.sale_percent = 0;
                }
            }
        }

        set cost_id(value) {
            this._cost_id = value;
        }

        get cost_id() {
            return this._cost_id || this.id;
        }

        set cost_name(value) {
            this._cost_name = value;
        }

        get cost_name() {
            return this._cost_name || this.name;
        }
        // giá vốn
        set price(value) {
            this._price = value ? parseNumberString(value) : 0;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }
        // giá bán
        set sell_price(value) {
            return this._sell_price = value ? parseNumberString(value) : 0;
        }

        get sell_price() {
            return this._sell_price ? this._sell_price.toLocaleString('en') : 0;
        }

        set quantity(value) {
            if (value > this.contract_qty) value = Math.max(this.contract_qty, 0);
            this._quantity = value;
            this.calculatePriceExtra();
            this.parent.parent.calculateDiscount();
        }

        get quantity() {
            return this._quantity || 0;
        }

        calculatePriceExtra = () => {
            let product_repair = this.parent.parent.wr_service_contract?.product_repairs.find(val => val.product_id == this.parent.product_id);
            if (!product_repair) return;
            let service = product_repair.services.find(val => val.cost_name == this.cost_name);
            let rate = (this._quantity || 0) / service.quantity;
            this._price_extra = rate * (service.price_extra || 0);
        }
        // thành tiền giá vốn
        get total_price() {
            return this.quantity * (this._price || 0);;
        }
        // thành tiền giá bán trước gửi giá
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

        // Khách phải trả
        get total_cost() {
            return this.total_sell_price - (this._discount_cost || 0);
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
            return Number(this._sell_price || 0) +  (this.quantity ? (Number(this._price_extra || 0) / this.quantity) : 0)
        }
        // đơn giá chiết khấu
        get price_after_discount() {
            return this.price_after_extra - (this.price_after_extra * this.sale_percent / 100);
        }

        // thành tiền sau Doanh số vượt trội
        get amount_after_extra() {
            return this.price_after_extra * this.quantity;
        }

        // thành tiền sau gửi sau chiết khấu
        get amount_after_discount() {
            return this.price_after_discount * this.quantity;
        }

        // thành tiền sau gửi sau chiết khấu
        get total_cost_after_discount() {
            return this.amount_after_extra - (this.tp_discount || 0);
        }

        // thành tiền chiết khấu
        get amount_discount() {
            return (this.amount_after_extra || 0) - (this.amount_after_discount || 0);
        }

        // tiền chiết khấu
        get tp_discount() {
            return this.sale_percent * this.amount_after_extra / 100
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                price: this._price,
                sell_price: this._sell_price,
                quantity: this.quantity,
                total_sell_price: this.total_sell_price,
                discount_cost: this._discount_cost,
                total_cost: this.total_cost,
                time_to_has: this.time_to_has,
                note: this.note,
                type: this.type,
            }
        }

        get submit_data_repair() {
            return {
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                price: this._price || 0,
                sell_price: this._sell_price || 0,
                quantity: this.quantity,
                total_sell_price: this.total_sell_price,
                discount_cost: this.tp_discount,
                total_cost: this.total_cost_after_discount,
                time_to_has: this.time_to_has,
                note: this.note,
                type: this.type,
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
