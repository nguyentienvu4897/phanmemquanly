<script>
    class RuleInlandProductArrivedNotify {
        constructor(form, mode = 'edit') {
			this.no_set = ['created_at'];
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            if (form.created_at) this._created_at = form.created_at;
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get summary() {
            return this._summary;
        }

        set summary(value) {
            this._summary = new InlandOrderSummary2(value);
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new RuleInlandProductArrivedNotifyProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        removeProduct(product) {
            let index = this.products.findIndex(val => val == product);
            if (index > -1) this._products.splice(index, 1);
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new RuleInlandProductArrivedNotifyProduct(product, this));
        }

        get qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0)
        }

        get details() {
            return this.products.reduce((acc, cur) => {
                return [...acc, ...cur.details];
            }, [])
        }

        addDetail(type, detail) {
            let product;
            let d = null;
            let parent;
            if (type == 'detail') {
                parent = detail.parent.parent;
                d = {
                    type: 1, ...detail,
                    summary_detail_id: detail.id,
                    order_qty: detail.adjusted_qty,
                    qty: detail.adjusted_qty,
                    order_request: detail.parent.order_request
                };
            } else if (type == 'product') {
                parent = detail;
                d = {
                    type: 2, ...detail,
                    summary_product_id: detail.id,
                    order_qty: detail.addition,
                    qty: detail.addition
                };
            }
            product = this.products.find(val => val.product_id == parent.product_id && val.unit_id == parent.unit_id)
            if (product) {
                product.addDetail(d);
            } else {
                let new_product = {
                    ...parent,
                    details: [d]
                }
                this.addProduct(new_product);
            }
        }

        get submit_data() {
            return {
                inland_order_summary2_id: this.inland_order_summary2_id,
                warehouse_id: this.warehouse_id,
                note: this.note,
                products: this.products.map(val => val.submit_data)
            };
        }
    }
</script>
