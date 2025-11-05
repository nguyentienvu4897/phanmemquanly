<script>
    class ProductAllocationProductRequestDetail {
        constructor(obj, parent) {
        	this.no_set = ['expire_date'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
                this._expire_date = obj.expire_date;
                if (!this.expire_date) this._expire_date = moment().add(10, 'days').format("YYYY-MM-DD");
            }
        }

        get mode() {
            return this.parent.parent.parent.mode;
        }

        get adjusted_qty() {
            return this._adjusted_qty;
        }

        set adjusted_qty(value) {
            value = Number(value);
            this._adjusted_qty = value;
        }

        get allocated_qty() {
            return this._allocated_qty;
        }

        set allocated_qty(value) {
            value = Number(value);
            this._allocated_qty = value;
        }

        get allocate_qty() {
            return this._allocate_qty || 0;
        }

        set allocate_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.max_qty && this.mode != 'show') value = this.max_qty;
            this._allocate_qty = value;
        }

        get is_complete() {
            return this.allocated_qty == this.adjusted_qty;
        }

        get allocated_complete() {
            return this.allocated_qty + this.allocate_qty == this.adjusted_qty;
        }

        get remain_qty() {
            let allocated = this.parent.customers.reduce((acc, cur) => {
                if (cur != this) acc += Number(cur.allocate_qty || 0);
                return acc;
            }, 0);
            return this.parent.remain_qty - allocated;
        }

        get max_qty() {
            return Math.min(this.remain_qty, this.adjusted_qty - this.allocated_qty);
        }

        get expire_date() {
            if (!this._expire_date) return null;
            return moment(this._expire_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expire_date(value) {
            if (!value) return this._expire_date = null;
            this._expire_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                expire_date: this.allocate_qty > 0 ? this._expire_date : moment().add(10, 'days').format("YYYY-MM-DD"),
                allocate_qty: this.is_complete ? 0 : this.allocate_qty,
                detail_id: this.id
            }
        }
    }
</script>
