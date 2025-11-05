<script>
    class InlandProductAllocation {
        constructor(form, mode = 'edit') {
        	this.no_set = ['created_at'];
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._created_at = form.created_at;
                this.syncProducts();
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
            this._products = (value || []);
        }

        get products() {
            return this._products || [];
        }

        set buyer_products(value) {
            this._buyer_products = (value || []);
        }

        get buyer_products() {
            return this._buyer_products || [];
        }

        set details(value) {
            this._details = (value || []);
        }

        get details() {
            return this._details || [];
        }

        set sync_products(value) {
            this._sync_products = (value || []).map(val => new InlandProductAllocationProduct(val, this));
        }

        get sync_products() {
            return this._sync_products || [];
        }

        get can_submit() {
            return !this.sync_products.find(val => !val.can_submit)
        }

        get submit_data() {
            return {
                note: this.note,
                products: this.sync_products.map(val => val.submit_data),
            }
        }

        syncProducts() {
            let products = this.products.map(val => ({...val}));
            products.forEach(p => {
                let buyer_products = this.buyer_products.filter(val => val.product.product_id == p.product_id && val.product.unit_id == p.unit_id);
                let group = buyer_products.reduce((acc, cur) => {
                    if (!acc[cur.buyer_group.parent.id]) {
                        acc[cur.buyer_group.parent.id] = {
                            name: `${cur.buyer_group.parent.code} - ${cur.buyer_group.parent.employee_create.info.fullname}`,
                            employee_id: cur.buyer_group.parent.created_by,
                            id: cur.buyer_group.parent.id,
                            qty: cur.qty,
                            arrived_qty: cur.arrived_qty,
                            customers: []
                        }
                    }
                    acc[cur.buyer_group.parent.id].customers = [...acc[cur.buyer_group.parent.id].customers, ...cur.product.customers];
                    return acc;
                }, {});
                p.requests = Object.keys(group).map(key => group[key]);
                p.requests.forEach(d => {
                    d.customers.forEach(c => {
                        let detail = this.details.find(val => val.product_id == p.product_id && val.employee_id == d.employee_id && val.customer_id == c.customer_id && val.detail_id == c.id);
                        if (detail) {
                            c.allocate_qty = detail.allocate_qty;
                            c.expire_date = detail.expire_date;
                        }
                    })
                })
            })
            this.sync_products = products;
        }
    }
</script>
