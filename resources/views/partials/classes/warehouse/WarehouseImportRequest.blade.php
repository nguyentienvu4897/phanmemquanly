<script>
    class WarehouseImportRequest {
        constructor(form) {
			this.no_set = ['warehouses', 'product_import_request']
			this.set_on_parent = ['products', 'warehouse_id', 'type', 'tabs'];
            if (form) {
                this.warehouses = form.warehouses;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.product_import_request = form.product_import_request || {};
            }
        }

        get product_import_request() {
            return this._product_import_request;
        }

        set product_import_request(value) {
            this._product_import_request = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
            setTimeout(() => {
                $('.select2').trigger('change')
            })
        }

        get note() {
            if (this._note == null && this.product_import_request) return this.product_import_request.note;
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
            return this._products;
        }

        set products(value) {
            this._products = value ? value.map(val => new WarehouseImportRequestDetail(val)) : null;
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new WarehouseImportRequestTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            this._warehouse_id = value;
            if (!this.warehouses) return;
            let warehouse = this.warehouses.find(val => val.id == this._warehouse_id);
            if (warehouse) this.approver = warehouse.stocker;
            else this.approver = {};
        }

        get submit_data() {
            return {
                product_import_request_id: this. product_import_request.id,
                note: this.note,
                warehouse_id: this.warehouse_id,
                products: this.products.map(val => val.submit_data)
            }
        }

        clearParent() {
            this.product_import_request = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        get type_name() {
            let type = findType(ALL_IMPORT_TYPES, this.type);
            return type ? type.name : 'Thông tin chung';
        }

        get can_change_warehouse() {
            // return !arrayInclude([5, 6, 8, 10], this.type);
            return arrayInclude([11, 7], this.type);
            // return this.type == 7;
        }
    }
</script>
