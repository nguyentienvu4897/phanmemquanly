<script>
    class WarehouseExportRequest {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['parent'];
			this.set_on_parent = ['type', 'products', 'customer_type', 'customer_name', 'customer_address',
				'customer_mobile', 'customer_contact_name', 'contact_address', 'customer_contact_phone',
				'delivery_place', 'contract', 'customer_id', 'warehouse_id', 'import_warehouse_id', 'tabs'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
            this.mode = options.mode;
            this.scope = options.scope;
            this.parent = form.parent || {};
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            if (form.warehouse_id) this.warehouse_id = form.warehouse_id;
            this.type = this.type || 1;
            this.syncProductInfo();
            this.groupAccessories();
        }

        get parent() {
            return this._parent;
        }

        set parent(value) {
            this._parent = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
            this.syncProductInfo();
        }

         get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new WarehouseExportRequestTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get note() {
            if (this._note == null && this.parent) return this.parent.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            if (this.type == 9) return this.join_export_request ? this.join_export_request.all_products : [];
            if (this.type == 10) return this.split_export_request ? this.split_export_request.products : [];
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WarehouseExportRequestDetail(val, this));
            this.groupAccessories();
        }

        get need_export_products() {
            return this.products.filter(val => val.is_export);
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            this._warehouse_id = value;
            // if (!this.warehouses) return;
            // let warehouse = this.warehouses.find(val => val.id == this._warehouse_id);
            // if (warehouse) this.approver = warehouse.stocker;
            // else this.approver = {};
        }

        get import_warehouse_id() {
            return this._import_warehouse_id;
        }

        set import_warehouse_id(value) {
            this._import_warehouse_id = value;
            // if (!this.warehouses) return;
            // let warehouse = this.warehouses.find(val => val.id == this._import_warehouse_id);
            // if (warehouse) this.import_warehouse_stocker = warehouse.stocker;
            // else this.import_warehouse_stocker = {};
        }

        get bear_the_shipping() {
            return this._bear_the_shipping;
        }

        set bear_the_shipping(value) {
            this._bear_the_shipping = !!value;
        }

        get submit_data() {
            return {
                type: this.type,
                join_export_request_id: this.join_export_request_id,
                split_export_request_id: this.split_export_request_id,
                product_export_request_id: this.parent.id,
                products: this.products.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                note: this.note,
                warehouse_id: this.warehouse_id,
                bear_the_shipping: this.bear_the_shipping ? 1 : 0
            }
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? roundNumber(cur.qty, 2) : 0);
            }, 0)
        }

        get sum_prepick() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.prepick_qty) : 0);
            }, 0)
        }

        get sum_stock() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.in_stock) : 0);
            }, 0)
        }

        get sum_can_export() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? Number(cur.can_export_qty) : 0);
            }, 0)
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.need_export ? cur.total_amount : 0);
            }, 0)
        }

        get can_export() {
            if (this.type == 9) return true;
            if (this.type == 10) return !this.products.find(val => val._qty > (val.in_stock - val.in_promotion_stock));
            return ![...this.products, ...this.accessories].find(val => !val.can_export || val.invalidQty) &&
                this.products.find(val => val._qty > 0 && val.need_export);
        }

        clearParent() {
            this.parent = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        updateInStock(products) {
            let self = this;
            [...this.products, ...this.accessories].forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) {
                    val.in_stock = Number(product.in_stock);
                    val.in_promotion_stock = Number(product.in_promotion_stock);
                    val.in_warehouse = Number(product.in_warehouse);
                    val.prepick_qty = Number(product.prepick_qty);
                    val.hold_qty = Number(product.hold_qty);
                    if (self.type == 9) {
                        val.can_export_qty = val.in_stock - val.in_promotion_stock;
                    }
                    val.unit_coefficient = Number(product.unit_coefficient);
                } else {
                    val.in_warehouse = 0;
                    val.in_promotion_stock = 0;
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                    val.hold_qty = 0;
                    val.unit_coefficient = 1;
                }
            })
            this.groupAccessories();
        }

        get can_export_prepick() {
            return this.type == 11 || this.type == 14 || this.type == 17 || ((this.type == 1 || this.type == 2) && this.contract && (this.contract.type == 1 || this.contract.type == 2 || this.contract.type == 3 || this.contract.type == 6));
        }

        get export_from_prepick() {
            return (this.type == 1 && (this.contract.type == 4 || this.contract.type == 5 || this.contract.type == 6));
        }

        get has_customer() {
            return this.type == 1 || this.type == 2 || this.type == 8 || this.type == 14;
        }

        get has_contract() {
            return this.type == 1 || this.type == 2 || this.type == 8 || this.type == 14;
        }

        get is_return() {
            return this.type == 4;
        }

        get is_warehouse_transfer() {
            return arrayInclude([5, 6], this.type);
        }

        get can_change_warehouse() {
            // return !arrayInclude([5, 6], this.type) && (this.type != 1 || !this.contract || (this.contract && this.contract.type != 4 && this.contract.type != 5));
            return this.type == 7;
        }

        get type_name() {
            let type = findType(ALL_EXPORT_TYPES, this.type);
            return type ? type.name : 'Thông tin chung';
        }

        syncProductInfo() {
            if (!this.parent || !this.parent.products) return;
            this.products.forEach(product => {
                let obj = this.parent.products.find(val => compareProduct(val, product) &&
                    val.service_contract_item_product_id == product.service_contract_item_product_id &&
                    val.project_contract_tab_product_id == product.project_contract_tab_product_id &&
                    product.order_import_detail_id == val.order_import_detail_id &&
                    product.inland_notify_detail_id == val.inland_notify_detail_id &&
                    product.rule_inland_notify_detail_id == val.rule_inland_notify_detail_id
                );
                if (obj) {
                    product.price = obj.price;
                    product.unit_coefficient = obj.unit_coefficient;
                }
            })
        }

        get accessories() {
            return this.products.reduce((acc, cur) => {
                if (cur.is_export) acc = [...acc, ...cur.accessories];
                return acc;
            }, [])
        }

        get has_accessories() {
            return this.products.find(p => p.accessories.length);
        }

        groupAccessories() {
            this.all_products = [...this.need_export_products];
            return;
            let group = [];
            this.accessories.forEach(a => {
                let exist = group.find(val => val.product_id == a.product_id && val.unit_id == a.unit_id);
                if (exist) exist.qty += a.qty;
                else group.push(a.submit_data);
            })
            this.all_products = [...this.need_export_products, ...group];
        }

        get join_export_request() {
            return this._join_export_request;
        }

        set join_export_request(value) {
            this._join_export_request = new JoinExportRequest({...value}, 'show');
            this.warehouse_id = this._join_export_request.warehouse_id;
        }

        get split_export_request() {
            return this._split_export_request;
        }

        set split_export_request(value) {
            this._split_export_request = new SplitExportRequest({...value}, 'show');
            this.warehouse_id = this._split_export_request.warehouse_id;
        }
    }
</script>
