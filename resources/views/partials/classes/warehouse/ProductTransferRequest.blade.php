<script>
    class ProductTransferRequest {
        constructor(form, mode = 'edit') {
			this.no_set = ['created_at', 'products'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroupAll());
            this.warehouseGroupDefault = @json(\App\Model\Warehouse\WarehouseGroup::getGroupDefault());

            this.mode = mode;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (this.warehouseGroupDefault) this.stock_query = this.warehouseGroupDefault.id;

            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.products = form.products;
                this._created_at = form.created_at;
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

        set products(value) {
            this._products = (value || []).map(val => new ProductTransferRequestProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.sum_qty;
            }, 0);
        }

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                note: this.note,
            }
        }

        addProduct(product) {
            let new_item = new ProductTransferRequestProduct({...product, customers: []}, this);
            new_item.unit_id = new_item.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new_item);
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }

        updateInStock(products) {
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
        }

        updatePrice(data) {
            if (!this.products || !this.products.length) return;
            this.products.forEach(product => {
                let price = data.find(val => val && val.product_id == product.product_id && val.unit_id == product.unit_id);
                if (price) product.price = price.price;
            })
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
