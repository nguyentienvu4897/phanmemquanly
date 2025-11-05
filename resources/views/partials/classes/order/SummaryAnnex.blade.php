<script>
    class SummaryAnnex {
        constructor(form) {
        	this.no_set = ['created_at'];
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
            if (value) this._products = value.map(val => new SummaryAnnexProduct(val, this));
            else this._products = [];
        }

        get products() {
            return this._products || [];
        }

        get is_valid() {
            return !this.products.find(val => val.total_qty < 0 || !val.is_valid);
        }

        get is_adjusted() {
            return this.products.find(val => val.is_adjusted);
        }

        get submit_data() {
            return {
                first_approver_id: this.first_approver ? this.first_approver.id : null,
                approver_id: this.approver ? this.approver.id : null,
                products: this.products.map(val => val.submit_data),
            }
        }

        syncProducts() {
            if (!this.contract || !this.contract.products) return;
            this.products.forEach(p => {
                let product = this.contract.products.find(val => val.product_id == p.product_id) || {};
                p.contract_qty = product.qty || 0;
                p.contract_price = product.supplier_price;
            })
        }
    }
</script>
