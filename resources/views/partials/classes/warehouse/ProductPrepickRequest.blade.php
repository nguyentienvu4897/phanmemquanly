<script>
    class ProductPrepickRequest {
        constructor(form, mode = 'edit') {
			this.no_set = ['expire_date'];
			this.set_on_parent = ['products', 'customer_type', 'customer_name', 'customer_address', 'customer_mobile', 'customer_contact_name', 'contact_address', 'note', 'customer_contact_phone', 'delivery_place'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
			this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this._expire_date = form.expire_date;
            this.type = this.type || 1;
            this.parent = this.parent || {};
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

        get parent() {
            return this._parent;
        }

        set parent(value) {
            this._parent = value;
			if (!value) return;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductPrepickRequestDetail(val, this));
        }

		addProduct(product) {
			if (!this._products) this._products = [];
			let exist = this.products.find(val => product.product_id == val.product_id);
			if (!exist) {
                let new_product = new ProductPrepickRequestDetail(product, this);
                this.products.push(new_product);
            } else exist.qty += 1;
		}

        removeProduct(index) {
            this.products.splice(index, 1);
        }

        get check_all() {
            var productExports = this.products.filter(val => val.need_export);
            return productExports.length == this.products.length;
        }

        set check_all(value) {
            this.products.forEach(val => {
                val.need_export = !!value;
            });
        }

        get sum_stock() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.in_stock || 0) : 0);
            }, 0)
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.qty) : 0);
            }, 0)
        }

        get sum_contract() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.contract_qty) : 0);
            }, 0)
        }

        get sum_exported() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.exported_qty) : 0);
            }, 0)
        }

		get sum_approved() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.approved_qty || 0) : 0);
            }, 0)
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.total_amount : 0);
            }, 0)
        }

        set contractable_type (value) {
            this._contractable_type = value;
        }

        get contractable_type() {
            if (this._contractable_type) return this._contractable_type;
            if (this.type == 1 || this.type == 2) return "App\\\Contract";
            if (this.type == 3) return "App\\\Model\\\Customers\\\WrServiceContract";
            if (this.type == 4) return "App\\\Model\\\Sale\\\ProjectContract";
            if (this.type == 5) return "App\\\Model\\\Sale\\\Firm\\\Contract\\\FirmContract";
            return '';
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                type: this.type,
                warehouse_id: this.warehouse_id,
				customer_id: this.type == 99 ? this.customer_id : null,
                contractable_id: [1,2,3,4,5].includes(Number(this.type)) ? this.parent.id : null,
                contractable_type: this.contractable_type,
                // service_contract_id: (this.type == 3) ? this.parent.id : null,
                // project_contract_id: (this.type == 4) ? this.parent.id : null,
                // firm_contract_id: (this.type == 5) ? this.parent.id : null,
                // products: this.products ? this.products.filter(p => p.need_export).map(val => val.submit_data) : null,
                products: this.products.map(val => val.submit_data),

                note: this.note,
                expire_date: this._expire_date
            }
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

        syncApproveInfo(products) {
            if (!this.products || !products) return;
            this.products.forEach(product => {
                let obj = products.find(val => val.product_id == product.product_id && val.unit_id == product.unit_id);
                if (obj) product.approved_qty = obj.qty;
            })
        }
    }
</script>
