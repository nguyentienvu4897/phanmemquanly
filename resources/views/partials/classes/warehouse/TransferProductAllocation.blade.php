<script>
    class TransferProductAllocation {
        constructor(form, mode = 'edit') {
			this.no_set = [];
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.syncProducts();
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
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

        set requests(value) {
            this._requests = (value || []);
        }

        get requests() {
            return this._requests || [];
        }

        set details(value) {
            this._details = (value || []);
        }

        get details() {
            return this._details || [];
        }

        set sync_products(value) {
            this._sync_products = (value || []).map(val => new TransferProductAllocationProduct(val, this));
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
                let requests = this.requests.filter(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
                let group = requests.reduce((acc, cur) => {
                    if (!acc[cur.product_transfer_request.id]) {
                        acc[cur.product_transfer_request.id] = {
                            name: `${cur.product_transfer_request.code} - ${cur.product_transfer_request.employee_create.info.fullname}`,
                            employee_id: cur.product_transfer_request.created_by,
                            id: cur.product_transfer_request.id,
                            qty: cur.qty,
                            allocated_qty: cur.allocated_qty,
                            customers: []
                        }
                    }
                    acc[cur.product_transfer_request.id].customers = [...acc[cur.product_transfer_request.id].customers, ...cur.customers];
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
