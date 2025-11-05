<script>
    class JoinExportRequest {
        constructor(form, mode = 'edit') {
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
			this.no_set = [];
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.groupRecipe();
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new JoinExportRequestProduct(val, this));
        }

        addProduct(product) {
            product.unit_id = product.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new JoinExportRequestProduct(product, this));
            this.groupRecipe();
        }

        removeProduct(index) {
            this._products.splice(index, 1);
            this.groupRecipe();
        }

        get submit_data() {
            return {
                is_export_direct: this.is_export_direct ? 1 : 0,
                warehouse_id: !this.is_export_direct ? this.warehouse_id : null,
                products: this.products.map(val => val.submit_data),
                note: this.note,
            }
        }

        groupRecipe() {
            let all = this.products.reduce((acc, cur) => {
                return [...acc, ...cur.recipe_products];
            }, []);
            let result = [];
            all.forEach(val => {
                let exist = result.find(p => p.product_id == val.product_id && p.unit_id == val.unit_id);
                if (exist) exist.qty += val.qty;
                else result.push(val.data_to_group);
            })
            this.all_products = result;
        }

        updateInStock(products) {
            let self = this;
            this.products.forEach(p => {
                p.recipe_products.forEach(val => {
                    let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                    if (product) {
                        val.in_stock = product.in_stock - product.in_promotion_stock;
                        if (self.is_export_direct) {
                            val.in_stock = product.import_direct
                        }
                    } else {
                        val.in_stock = 0;
                    }
                })
            })
            this.groupRecipe();
        }
    }
</script>
