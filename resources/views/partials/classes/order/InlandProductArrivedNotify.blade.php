<script>
    class InlandProductArrivedNotify {
        constructor(form, mode = 'edit') {
			this.no_set = ['created_at'];
			this.set_on_contract = ['products', 'supplier_id'];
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

        get contract() {
            return this._contract;
        }

        set contract(value) {
            this._contract = value;
            if (value) {
                this.set_on_contract.forEach(key => {
                    if (value[key]) this[key] = value[key];
                })
            }
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new InlandProductArrivedNotifyProduct(val, this));
        }

        get products() {
            return this._products || [];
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

        get submit_data() {
            return {
                inland_buy_contract2_id: this.inland_buy_contract2_id,
                warehouse_id: this.warehouse_id,
                note: this.note,
                products: this.products.map(val => val.submit_data)
            };
        }
    }
</script>
