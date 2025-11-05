<script>
    class OrderSummary {
        constructor(form, mode = 'edit') {
			this.no_set = ['created_at'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
            this.mode = mode;
            if (this.warehouses.length) this.stock_query = this.warehouses[0].id;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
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
            if (value) this._products = value.map(val => new OrderSummaryProduct(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        set data(value) {
            if (value) {
                let result = value.reduce((acc, cur) => {
                    let key = `${cur.product_id}-${cur.unit_id}`;
                    if (!acc[key]) {
                        acc[key] = {
                            model_id: cur.model_id,
                            model_name: cur.model_name,
                            all_barcodes: cur.all_barcodes,
                            price: cur.price,
                            product_id: cur.product_id,
                            product_name: cur.product.english_name || cur.product_name,
                            english_name: cur.product.english_name,
                            qty: 0,
                            addition: cur.addition,
                            details: [],
                            unit_id: cur.unit_id,
                            unit_name: cur.unit.english_name || cur.unit_name,
                            english_unit_name: cur.unit.english_name,
                            code: cur.code
                        }
                    }
                    acc[key].qty += Number(cur.qty);
                    cur.order_request.qty = cur.qty;
                    cur.order_request.order_request = {...cur.order_request};
                    cur.customers.forEach(val => {
                        val.detail_id = val.id;
                    })
                    cur.order_request.customers = cur.customers;
                    acc[key].details.push(cur.order_request);
                    return acc;
                }, {});
                this.products = Object.keys(result).map(key => result[key]);
            }
        }

        get is_valid() {
            return !this.products.find(val => val.total_qty < 0 || !val.is_valid);
        }

        get is_adjusted() {
            return this.products.find(val => val.is_adjusted)
        }

        get contacts() {
            if (!this.suppliers || !this.supplier_id) return [];
            return this.suppliers.find(val => val.id == this.supplier_id).contacts;
        }

        get submit_data() {
            return {
                first_approver_id: this.first_approver ? this.first_approver.id : null,
                approver_id: this.approver ? this.approver.id : null,
                products: this.products.map(val => val.submit_data),
                note: this.note
            }
        }

        get is_init() {
            return this.mode == 'init';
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
    }
</script>
