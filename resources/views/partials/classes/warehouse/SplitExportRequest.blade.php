<script>
    class SplitExportRequest {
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
            this._products = (value || []).map(val => new SplitExportRequestProduct(val, this));
        }

        addProduct(product) {
            product.unit_id = product.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new SplitExportRequestProduct(product, this));
            this.groupRecipe();
        }

        removeProduct(index) {
            this._products.splice(index, 1);
            this.groupRecipe();
        }

        get submit_data() {
            return {
                warehouse_id: this.warehouse_id,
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
            this.products.forEach(p => {
                let product = products.find(e => e && e.product_id == p.product_id && e.unit_id == p.unit_id);
                if (product) {
                    p.in_stock = product.in_stock;
                } else {
                    p.in_stock = 0;
                }
            })
        }

        get can_submit() {
            return !this.products.find(val => val.is_invalid);
        }
    }
</script>
