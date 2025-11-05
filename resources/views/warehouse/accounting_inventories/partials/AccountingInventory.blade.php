<script>
    class AccountingInventory {
        constructor(object) {
			this.no_set = ['created_at', 'products'];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this._created_at = object.created_at;
                this.products = object.products;
                this._inventory_date = object.inventory_date;
                if (!this._inventory_date) {
                    this._inventory_date = moment().format('YYYY-MM-DD');
                }
                console.log(this.employees);
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format('DD/MM/YYYY');
            return moment(this._created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get inventory_date() {
            return moment(this._inventory_date, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set inventory_date(value) {
            this._inventory_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }


        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new AccountingInventoryProduct(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new AccountingInventoryProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []).map(val => new AccountingInventoryEmployee(val, this));
        }

        addEmployee() {
            if (!this._employees) this._employees = [];
            this._employees.push(new AccountingInventoryEmployee({}, this));
        }

        removeEmployee(index) {
            this._employees.splice(index, 1);
        }

        checkProductExist(product) {
            return this.products.find(val => val.product_id == product.id);
        }

        get submit_data() {
            return {
                warehouse_id: this.warehouse_id,
                note: this.note,
                inventory_date: this._inventory_date,
                products: this.products.map(val => val.submit_data),
                employees: this.employees.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return this.products.map(val => val.data_to_get_stock);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get need_handle () {
            let status = false;
            this.acc_warehouses.forEach (w => {
                if (w.diff_qty != 0) {
                    status = true;
                }
            })
            return status;
        }

        // get result_documents() {
        //     return (this.result_attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        // }
    }
</script>
