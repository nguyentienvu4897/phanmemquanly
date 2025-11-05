<script>
    class PrepickTransfer {
        constructor(object) {
			this.no_set = [];
			this.from_employee_id = {{ Auth::user()->id }};
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get prepick_detail_name() {
            if (!this.prepick_stock_detail || !this.prepick_stock_detail.id) return '';
            return Number(this.prepick_stock_detail.qty) + " - " +
                this.prepick_stock_detail.customer.fullname + " - " +
                moment(this.prepick_stock_detail.expire_date, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get unit_name() {
            return this.product.units[0].name;
        }

        get expire_date() {
            if (!this._expire_date) return '';
            return moment(this._expire_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expire_date(value) {
            if (!value) return this._expire_date = null;
            this._expire_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            this._qty = value;
        }

        get from_employee_id() {
            return this._from_employee_id;
        }

        set from_employee_id(value) {
            this._from_employee_id = value;
            this.prepick_stock_detail = {};
        }

        get product() {
            return this._product;
        }

        set product(value) {
            this._product = value;
            this.prepick_stock_detail = {};
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            this._warehouse_id = value;
            this.prepick_stock_detail = {};
        }

        get prepick_stock_detail() {
            return this._prepick_stock_detail;
        }

        set prepick_stock_detail(value) {
            this._prepick_stock_detail = value;
            this.qty = '';
        }

        get can_choose_prepick() {
            return this.product && this.from_employee_id && this.warehouse_id;
        }

        get same_transfer() {
            return this.prepick_stock_detail && this.prepick_stock_detail.customer && this.prepick_stock_detail.customer.id == this.to_customer_id && this.from_employee_id == this.to_employee_id;
        }

        get submit_data() {
            return {
                product_id: this.product ? this.product.id : null,
                qty: this._qty,
                warehouse_id: this.warehouse_id,
                from_employee_id: this.from_employee_id,
                from_prepick_stock_detail_id: this.prepick_stock_detail ? this.prepick_stock_detail.id : null,
                to_employee_id: this.to_employee_id,
                to_customer_id: this.to_customer_id,
                expire_date: this._expire_date,
                note: this.note
            }
        }
    }
</script>
