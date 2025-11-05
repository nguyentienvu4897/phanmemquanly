<script>
    class InlandOrderRequest {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'total_cost', 'vat_cost', 'cost_after_vat'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup());
            this.mode = options.mode;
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

        get creator_id() {
            return this.employee_create ? this.employee_create.id : DEFAULT_USER.id;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set products(value) {
            this._products = (value || []).map(val => new InlandOrderRequestProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        set buyers(value) {
            this._buyers = (value || []).map(val => new InlandOrderRequestBuyer(val, this));
        }

        get buyers() {
            return this._buyers || [];
        }

        set suppliers(value) {
            this._suppliers = (value || []).map(val => new InlandOrderRequestSupplier(val));
        }

        get suppliers() {
            return this._suppliers || [];
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.sum_qty;
            }, 0);
        }

        get total_suggest_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_suggest_price;
            }, 0);
        }

        get total_supplier_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_supplier_price;
            }, 0);
        }

        get total_diff_price() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_diff_price;
            }, 0);
        }

        get total_cost() {
            if (this.mode == 'show' && (this.status == 3 || this.status == 6 || this.status == 2)) {
                return this.products.reduce((acc,cur)=>{
                    return acc + cur.pre_total_cost;
                }, 0)
            } else {
                return this.products.reduce((acc,cur)=>{
                    return acc + cur.total_cost;
                }, 0)
            }
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            this._vat_percent = value;
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return this.products.reduce((acc,cur)=>{
                    return acc + cur.total_amount_vat;
             }, 0);
        }

        get cost_after_vat() {
            return this.total_cost + this.vat_cost;
        }

        get buyer_sum_qty() {
            return this.buyers.reduce((acc, cur) => {
                return acc + cur.sum_qty;
            }, 0);
        }

        get buyer_total_suggest_price() {
            return this.buyers.reduce((acc, cur) => {
                return acc + cur.total_suggest_price;
            }, 0);
        }

        get buyer_total_supplier_price() {
            return this.buyers.reduce((acc, cur) => {
                return acc + cur.total_supplier_price;
            }, 0);
        }

        get buyer_total_diff_price() {
            return this.buyers.reduce((acc, cur) => {
                return acc + cur.total_diff_price;
            }, 0);
        }

        get submit_data() {
            return {
                products: this.products.map(val => val.submit_data),
                note: this.note,
                total_cost: this.total_cost || 0,
                vat_cost: this.vat_cost || 0,
                cost_after_vat: this.cost_after_vat || 0,
                vat_percent: this.vat_percent || 0,
                department_approver_id: this.department_approver ? this.department_approver.id : null,
            }
        }

        get approve_submit_data() {
            return {
                products: this.products.map(val => val.approve_submit_data),
                approver_comment: this.approver_comment,
                person_buyer: this.creator_id
            }
        }

        addProduct(product) {
            let new_item = new InlandOrderRequestProduct({
                ...product
            }, this);
            if (new_item.units.length > 1) {
                new_item.unit_id = '';
            } else {
                new_item.unit_id = new_item.units[0].unit_id;
            }
            if (!this._products) this._products = [];
            this._products.push(new_item);
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }

        updateBuyer(value) {
            this.products.forEach(p => {
                p.buyers.forEach(b => {
                    if (!b.buyer_id) b.buyer_id = value;
                })
            })
            triggerSelect2();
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
