<script>
    class BuyRequest {
        constructor(form, mode = 'edit') {
			this.no_set = ['created_at', 'total_cost', 'total_product_cost', 'vat_cost', 'payed_cost'];
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 3)->get());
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

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new BuyRequestProduct({...val, index: index}, this));
        }

        get products() {
            return this._products;
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new BuyRequestCost(val, this));
        }

        get qty() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0)
        }

        get sum_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + (cur._value || 0);
            }, 0)
        }

        get total_product_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get total_cost() {
            return this.total_product_cost + this.sum_cost;
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return roundNumber(this.total_cost * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.total_cost + this.vat_cost, 0);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                approver_id: this.approver ? this.approver.id : null,
                supplier_id: this.supplier_id,
                products: (this.products || []).map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                note: this.note,
                total_product_cost: this.total_product_cost,
                total_cost: this.total_cost,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                currency: this.currency,
                documents: this.documents
            };
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new BuyRequestCost({}, this));
        }

        removeCost(index) {
            this._costs.splice(index, 1);
        }

        syncPreviousPrices(products) {
            if (!products || !products.length) return;
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) val._supplier_price = Number(product.supplier_price);
            })
        }
    }
</script>
