<script>
    class ProductPrepickRequestDetail {
        constructor(object, parent) {
			this.no_set = ['total_amount', 'unit'];
            this.parent = parent;
			this.qty = 1;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (this.parent.type != 99) this.need_export = this.need_export != null ? !!this.need_export : false;
			else this.need_export = true;
			if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

		get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

		get price() {
            if (this.parent.mode == 'show' || this.parent.type != 99) return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
                return (price_type.price || 0);
            }
        }

		set price(value) {
			this._price = Number(value);
		}

        get total_amount() {
            return this.qty * this.price;
        }

        get is_valid() {
            return (this.parent.type == 99 || this.parent.parent.type == 3 || this.parent.parent.type == 4) || this.contract_qty - this.exported_qty >= this.qty;
        }

        get submit_data() {
            return {
                id: this.id || null,
                need_export: this.parent.type != 99 ? (this.need_export ? 1 : 0) : 1,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                price: this.price,
                total_amount: this.total_amount
            }
        }
    }
</script>
