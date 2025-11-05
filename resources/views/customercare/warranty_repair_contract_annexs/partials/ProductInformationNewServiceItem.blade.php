<script>
    class ProductInformationNewServiceItem extends BaseChildClass {
        before(form) {
            this.no_set = ['avatar', 'full_avatar', 'price', 'warning_price_launch_date', 'total_price', 'unit',
                'unit_coefficient',
                'price_after_extra',
                'price_after_discount', 'amount_after_extra',
                'amount_after_discount', 'amount_discount',
                'qty'
            ];
            this.company = @json(auth()->user()->info->company);
        }

        after(form) {
            this._avatar = form.avatar;
            this._full_avatar = form.full_avatar;
            this._price = form.price;
            // this._origin_price = form.origin_price;
            this._warning_price_launch_date = form.warning_price_launch_date;
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
            if (this.parent.parent.parent.mode == 'create') {
                this._qty = 0;
                this._price_extra = 0;
            } else {
                this._qty = form.qty;
                this._price_extra = form.price_extra;
            }
            if((this.parent.parent.parent.mode == 'create' || this.parent.parent.parent.mode == 'edit') && isUndefined(this.sale_percent)) {
                if(this.parent.parent.type != 'ncck') {
                    this.sale_percent = this.company.old_customer_discount_supplies_percent;
                } else {
                    this.sale_percent = 0;
                }
            }
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            if (value > this.contract_qty) value = Math.max(this.contract_qty, 0);
            this._qty = Number(value);
            this.calculatePriceExtra();
        }

        calculatePriceExtra = () => {
            let extend = this.parent.parent.parent.wr_service_contract?.extend_products.find(val => val.product_id == this.parent.parent.product_id);
            if (!extend) return;
            let service = extend.services.find(val => val.service_id == this.parent.service_id);
            if (!service) return;
            let item = service.products.find(val => val.product_id == this.product_id);
            let rate = (this._qty || 0) / item.qty;
            this._price_extra = rate * (item.price_extra || 0);
        }

        get in_stock() {
            return this._in_stock;
        }

        set in_stock(value) {
            this._in_stock = Number(value);
        }

        get prepick_qty() {
            return this._prepick_qty;
        }

        set prepick_qty(value) {
            this._prepick_qty = Number(value);
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_name() {
            return this.unit ? this.unit.name : this._unit_name;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get base_unit_qty() {
            return (this._quantity || 0) * Number(this.unit_coefficient || 1);
        }

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
        }

        get price() {
            if (!this.unit || !this.unit.prices) return 0;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            return (price_type.price || 0);
        }

        // get origin_price() {
        //     if (!this.unit || !this.unit.prices) return 0;
        //     let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
        //     return (price_type.price || 0);
        // }


        get warning_price_date() {
            if (!this.unit || !this.unit.prices) return null;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            if (!price_type.expected_prices || !price_type.expected_prices.length) return null;
            return price_type.expected_prices[0].effect_date;
        }

        get total_price_origin() {
            return (this.price || 0) * this.qty;
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        // Doanh số vượt trội
        set price_extra(value) {
            this._price_extra = value ? parseNumberString(value) : 0;
        }

        get price_extra() {
            return this._price_extra ? this._price_extra.toLocaleString('en') : 0;
        }

        // đơn giá sau gửi
        get price_after_extra() {
            return Number(this.price) + (this.qty ? (Number(this._price_extra || 0) / this.qty) : 0)
        }
        // đơn giá chiết khấu
        get price_after_discount() {
            return this.price_after_extra - (this.price_after_extra * this.sale_percent / 100);
        }

        // thành tiền sau Doanh số vượt trội
        get amount_after_extra() {
            return this.price_after_extra * this.qty;
        }

        // tiền chiết khấu
        get discount() {
            return this.sale_percent / 100 * this.amount_after_extra;
        }

        // thành tiền sau gửi sau chiết khấu
        get amount_after_discount() {
            return this.price_after_discount * this.qty;
        }

        // thành tiền sau gửi sau chiết khấu
        get total_price() {
            return this.amount_after_extra - this.discount;
        }

        // thành tiền chiết khấu
        get amount_discount() {
            return (this.amount_after_extra || 0) - (this.amount_after_discount || 0);
        }


        get submit_data() {
            // let price = this.qty ? this.total_price / this.qty : 0;
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this._qty,
                discount_cost: this.discount,
                price: this.price,
                total_price: this.total_price,

                sale_percent: this.sale_percent,
                price_extra: this._price_extra || 0,
                price_after_extra: this.price_after_extra,
                price_after_discount: this.price_after_discount,
                amount_after_extra: this.amount_after_extra,
                amount_after_discount: this.amount_after_discount,
                amount_discount: this.amount_discount,
                sale_max_percent: this.sale_max_percent || 0,
                contract_qty: this.contract_qty || 0,

                note: this.note,
            }
        }
    }
</script>
