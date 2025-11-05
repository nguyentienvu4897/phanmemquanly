<script>
    class WarehousePrepickRequest {
        constructor(form, options) {
			this.no_set = ['expire_date', 'attachments'];
			this.set_on_parent = ['products', 'customer_type', 'customer_name', 'customer_address', 'customer_mobile', 'customer_contact_name', 'contact_address', 'note', 'customer_contact_phone', 'delivery_place', 'warehouse_id', 'type', 'attachments'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.type = this.type || 1;
            this.parent = this.parent || {};
            this._expire_date = form.expire_date;
            if (options.mode != 'create') {
                this.attachments = form.attachments;
            }
        }

        get parent() {
            return this._parent;
        }

        set parent(value) {
            this._parent = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
            triggerSelect2();
            this._expire_date = value.expire_date;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get expire_date() {
            if (!this._expire_date) return '';
            return moment(this._expire_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expire_date(value) {
            if (!value) return this._expire_date = null;
            this._expire_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WarehousePrepickRequestDetail(val));
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                type: this.type,
                warehouse_id: this.warehouse_id,
                product_prepick_request_id: this.parent.id,
                products: this.products.map(val => val.submit_data),
                note: this.note,
                expire_date: this._expire_date
            }
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.qty) : 0);
            }, 0)
        }

        get sum_stock() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.in_stock || 0) : 0);
            }, 0)
        }

        clearParent() {
            this.parent = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            this._warehouse_id = value;
            if (!this.warehouses) return;
            let warehouse = this.warehouses.find(val => val.id == this._warehouse_id);
            if (warehouse) this.warehouse = warehouse;
            else this.warehouse = {};
        }

        updateInStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id);
                if (product) {
                    val.in_stock = (product.in_stock - product.in_promotion_stock) / product.unit_coefficient;
                    val.prepick_qty = product.prepick_qty / product.unit_coefficient;
                } else {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                }
            })
        }
    }
</script>
