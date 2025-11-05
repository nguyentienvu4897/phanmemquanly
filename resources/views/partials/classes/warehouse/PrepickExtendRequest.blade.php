<script>
    class PrepickExtendRequest {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = [];
            this.scope = options.scope;
            this.mode = options.mode
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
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
            this._products = (value || []).map(val => new PrepickExtendRequestDetail(val, this));
        }

        get check_all() {
            var productExports = this.products.filter(val => val.need_extend);
            return productExports.length == this.products.length;
        }

        set check_all(value) {
            this.products.forEach(val => {
                val.need_extend = !!value;
            });
        }

        get sum_qty() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + (cur.need_extend ? Number(cur.extend_qty) : 0);
            }, 0)
        }

        get sum_prepick() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + (cur.need_extend ? Number(cur.prepick_qty) : 0);
            }, 0)
        }

        get submit_data() {
            return {
                products: this.products ? JSON.stringify(this.products.map(val => val.submit_data)) : null,
                note: this.note,
            }
        }

        updateProducts(products) {
            let old = this.products;
            this.products = products;
            this.products.forEach(p => {
                let exist = old.find(val => val.prepick_detail_id == p.prepick_detail_id);
                if (exist) {
                    p.need_extend = exist.need_extend;
                    p.extend_qty = exist.extend_qty;
                    p.new_expire_date = exist.new_expire_date;
                    p.unit_id = exist.unit_id;
                    p.detail = exist.detail;
                }
            })
        }

        updateQty(products) {
            this.products.forEach(p => {
                let exist = products.find(val => val.prepick_detail_id == p.prepick_detail_id);
                if (exist) {
                    p.qty = exist.qty;
                }
            })
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
