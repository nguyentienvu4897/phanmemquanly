<script>
    class WarehouseExportSummary {
        constructor(object) {
			this.no_set = ['export_quantity'];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (!this.details.length) this.details = [{}];
        }

        get export_quantity() {
            return (this.details || []).reduce((acc, cur) => {
                return acc + (cur.quantity || 0);
            }, 0);
        }

        get quantity() {
            return this._quantity;
        }

        set quantity(value) {
            this._quantity = Number(value);
        }

        get details() {
            return (this._details || []);
        }

        set details(value) {
            this._details = value ? value.map(val => new WarehouseExportDetail(val)) : null;
        }

        get row_span() {
            return this.details.length + 2;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

        addDetail() {
            if (!this._details) this._details = [];
            this._details.push(new WarehouseExportDetail());
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        get submit_data() {
            return {
                id: this.id || null,
                need_export: this.need_export,
                product_id: this.product_id,
                unit_id: this.unit_id,
                brand_id: this.brand_id,
                quantity: this.quantity,
                max_qty: this.max_qty,
                avatar: this._avatar,
                name: this.name,
                model: this.model,
                code: this.code,
            }
        }
    }
</script>
