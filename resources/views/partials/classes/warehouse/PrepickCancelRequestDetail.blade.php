<script>
    class PrepickCancelRequestDetail {
        constructor(object) {
			this.no_set = [];
            console.log(object);
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.unit_id) this.unit_id = this.units[0].unit_id;
            if (!this._qty) this._qty = 0;
            this.need_cancel = this.need_cancel != null ? !!this.need_cancel : true;
        }

        get qty() {
            return this._qty ? this._qty.toLocaleString('en') : 0;
        }

        set qty(value) {
            this._qty = parseNumberString(value);
            if (this._qty < 0) this._qty = 0;
        }

        get is_valid() {
            return (this._qty || 0) <= this.prepick_qty;
        }

        get submit_data() {
            return {
                id: this.id || null,
                need_cancel: this.need_cancel,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this._qty || 0,
            }
        }
    }
</script>
