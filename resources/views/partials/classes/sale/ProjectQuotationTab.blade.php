@include('partials.classes.sale.ProjectQuotationTabProduct')
<script>
    class ProjectQuotationTab extends BaseChildClass {

        before(form) {
            this.no_set = ['total_cost', 'total_extra_cost', 'cost_after_extra', 'sale_invoice', 'cost_after_sale', 'cost_before_vat', 'vat_cost', 'cost_after_vat'];
            this.extra_cost_type = 1;
        }

        after(form) {
			this.quotation_template_id = "" + (this.quotation_template_id || "");
            this.sale_invoice = form.sale_invoice;
            if (!this.name) this.name = `Nhóm ${this.parent.tabs.length + 1}`;
            this.input_id = 'tab-name-' + generateId();
            if (this.parent.warehouses.length) this.stock_query = this.parent.warehouses[0].id;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProjectQuotationTabProduct(val, this));
        }

        get price_name() {
            return this.parent.price_name;
        }

        get price_type() {
            return this.parent.price_type;
        }

        get mode() {
            return this.parent.mode;
        }

        get customer() {
            return this.parent.customer;
        }

        addProduct(product, qty = 1) {
            if (!this._products) this._products = [];
            let exist = this.products.find(val => (val.product_id && val.product_id == product.product_id) || (val.tmp_product_id && val.tmp_product_id == product.tmp_product_id));
            if (exist) exist.qty += qty;
            else this._products.push(new ProjectQuotationTabProduct(product, this));
            this.parent.calculateProducts();
        }

		addTmpProduct(product) {
			this.addProduct(product);
			this.parent.addTmpProduct(product);
        }

        removeProduct(index) {
            this._products.splice(index, 1);
            this.parent.calculateProducts();
        }

        showEditName() {
            this.edit_name = true;
            setTimeout(() => {
                $(`#${this.input_id}`).focus();
            })
        }

        hideEditName() {
            this.edit_name = false;
            if (!this.name || !this.name.trim()) this.name = "Chưa có tiêu đề";
        }

        useQuotationTemplate(data) {
			this.quotation_template = data;
            this.products = data.products;
            this.parent.calculateProducts();
        }

        updateInStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id);
                if (product) {
                    val.in_stock = product.in_stock;
                    val.prepick_qty = product.prepick_qty;
                } else {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                }
            })
        }

        updateJoinStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id && e.product_id == val.product_id);
                if (product) {
                    val.join_qty = product.join_qty;
                } else {
                    val.join_qty = 0;
                }
            })
        }

        get sum_in_stock() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.display_in_stock;
            }, 0);
        }

        get sum_prepick_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.display_prepick_qty;
            }, 0);
        }

        get sum_join_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.display_join_qty;
            }, 0);
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur._qty || 0);
            }, 0);
        }

        get total_cost() {
            return roundNumber(this.products.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0), 0);
        }

        get input_extra_cost() {
            return this._input_extra_cost ? this._input_extra_cost.toLocaleString('en') : '';
        }
        set input_extra_cost(value) {
            this._input_extra_cost = parseNumberString(value);
        }

        allocationExtraCost() {
            if (this.extra_cost_type == "1") {
                let each = (this._input_extra_cost / this.sum_qty) || 0;
                this.products.forEach((product) => {product.extra_cost = Math.round(product.qty * each / 100) * 100});
            } else {
                let each = (this._input_extra_cost / this.total_cost) || 0;
                this.products.forEach((product) => {product.extra_cost = Math.round(product.total_cost * each / 100) * 100});
            }
        }

        get total_extra_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur._extra_cost || 0);
            }, 0)
        }

        get cost_after_extra() {
            return roundNumber(this.total_cost + this.total_extra_cost, 0);
        }

        get sale_invoice() {
            return this._sale_invoice ? this._sale_invoice.toLocaleString('en') : 0;
        }

        set sale_invoice(value) {
            value = parseNumberString(value);
            if (value > this.total_cost) value = this.total_cost;
            this._sale_invoice = value;
        }

        get cost_after_sale() {
            return roundNumber(this.cost_after_extra - (this._sale_invoice || 0), 0);
        }

        get cost_before_vat() {
            return this.cost_after_sale;
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            this._vat_percent = value;
            if (this._vat_percent > 99) this._vat_percent = 99;
            this.parent.calculateProducts();
        }

        get vat_cost() {
            return roundNumber(this.cost_before_vat * this.vat_percent / 100, 0);
        }

        get cost_after_vat() {
            return this.cost_before_vat + this.vat_cost;
        }

        get invalid() {
            for (let p of this.products) {
                if (!this.parent.checkValidTabProduct(p)) return true;
            }
            return false;
        }

        get submit_data() {
            return {
                name: this.name,
				quotation_template_id: (this.quotation_template || {}).id,
                total_cost: this.total_cost,
                sale_invoice: this._sale_invoice || 0,
                cost_after_sale: this.cost_after_sale,
                total_extra_cost: this.total_extra_cost,
                cost_after_extra: this.cost_after_extra,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                cost_after_vat: this.cost_after_vat,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
