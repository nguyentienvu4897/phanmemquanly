<script>
    class RootOrderRequest {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at'];
			{{--this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroupAll());--}}

            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByAllCompany());

            this.warehouseGroupDefault = @json(\App\Model\Warehouse\WarehouseGroup::getGroupDefault());

            this.mode = options.mode;
            this.scope = options.scope;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (this.warehouseGroupDefault) this.stock_query = this.warehouseGroupDefault.id;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._created_at = form.created_at;
                this.send_company_id = this.send_company_id ?? DEFAULT_USER.company_id;
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get department_creator() {
            return this.employee_create ? this.employee_create.info.department.name : DEFAULT_USER.department_name;
        }

        set products(value) {
            if (value) this._products = value.map(val => new RootOrderRequestProduct(val, this));
            else this._products = [];
        }

        get products() {
            return this._products;
        }

        set root_products(value) {
            if (value) this._root_products = value.map(val => new RootOrderRequestProduct(val, this));
            else this._root_products = [];
        }

        get root_products() {
            return this._root_products;
        }

        get sum_qty() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + cur.sum_qty;
            }, 0);
        }

        set brand_id(value) {
            this._brand_id = value;
            this.products = [];
        }

        get brand_id() {
            return this._brand_id;
        }

        changeBrand () {
            this.manufacture_id = '';
            this.manufacture_name = '';
            this.approver = null;
            this.buyer = null;
        }


        get status_value() {
            switch(this.status) {
                case 1: return "Đã duyệt";
                case 2: return "Chờ duyệt";
                case 3: return "Đang tạo";
                case 4: return "Đã tổng hợp";
                case 5: return "Được duyệt mua";
                case 6: return "Chờ TP duyệt";
            }
        }

        get submit_data() {
            return {
                approver_id: this.approver ? this.approver.id : null,
                brand_id: this.notification ? this.notification.brand_id : this.brand_id,
                products: this.products.map(val => val.submit_data),
                note: this.note,
                manufacture_id: this.manufacture_id,
                send_company_id: this.send_company_id,
                department_approver_id: this.department_approver ? this.department_approver.id : null,
            }
        }

        get approve_submit_data() {
            return {
                approver_comment: this.approver_comment,
                products: this.products.map(val => val.approve_submit_data),
            }
        }

        addProduct(product) {
            let new_item = new RootOrderRequestProduct({
                ...product,
            }, this);
            new_item.unit_id = new_item.units[0].unit_id;
            new_item.unit_name = new_item.units[0].name;
            if (!this._products) this._products = [];
            this._products.push(new_item);
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }

        updateInStock(products) {
            if(this.products) {
                this.products.forEach(val => {
                    let product = products.find(e => e && e.product_id && e.product_id == val.product_id && e.unit_id == val.unit_id);
                    if (product) {
                        val.in_stock = product.in_stock;
                        val.prepick_qty = product.prepick_qty;
                        val.in_warehouse = product.in_warehouse;
                    } else {
                        val.in_stock = 0;
                        val.prepick_qty = 0;
                        val.in_warehouse = 0;
                    }
                })
            } else if(this.root_products) {
                this.root_products.forEach(val => {
                    let product = products.find(e => e && e.product_id && e.product_id == val.product_id && e.unit_id == val.unit_id);
                    if (product) {
                        val.in_stock = product.in_stock;
                        val.prepick_qty = product.prepick_qty;
                        val.in_warehouse = product.in_warehouse;
                    } else {
                        val.in_stock = 0;
                        val.prepick_qty = 0;
                        val.in_warehouse = 0;
                    }
                })
            }
        }

        // updatePrice(data) {
        //     if (!this.products || !this.products.length) return;
        //     this.products.forEach(product => {
        //         let price = data.find(val => val && val.product_id == product.product_id && val.unit_id == product.unit_id);
        //         if (price) product.price = price.price;
        //     })
        // }
    }
</script>
