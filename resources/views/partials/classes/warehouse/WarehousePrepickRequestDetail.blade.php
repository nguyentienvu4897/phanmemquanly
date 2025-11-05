<script>
    class WarehousePrepickRequestDetail {
        constructor(object) {
        	this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.need_export = this.need_export != null ? !!this.need_export : true;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get valid() {
            if (!this.qty || !this.need_export) return true;
            return this.in_stock && this.in_stock >= this.qty;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

        get submit_data() {
            return {
                id: this.id || null,
                need_export: this.need_export,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
            }
        }
    }
</script>
