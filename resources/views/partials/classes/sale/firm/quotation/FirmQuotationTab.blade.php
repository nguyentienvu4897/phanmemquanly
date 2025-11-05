@include('partials.classes.sale.firm.quotation.FirmQuotationTabProduct')
<script>
    class FirmQuotationTab extends BaseChildClass {

        before(form) {
            this.no_set = ['total_cost', 'vat_cost', 'cost_after_vat', 'attachments', 'option_products'];
        }

        after(form) {
			this.quotation_template_id = "" + (this.quotation_template_id || "");
            if (!this.name) this.name = `Nhóm ${this.parent.tabs.length + 1}`;
            this.input_id = 'tab-name-' + generateId();
            if (this.parent.warehouses.length) this.stock_query = "company_id-"+{{auth()->user()->info->company_id}};

            this._attachments = [];
        }

        get combo_campaign_id() {
            return this._combo_campaign_id;
        }

        set combo_campaign_id(value) {
            this._combo_campaign_id = value;
        }

        get option_products() {
            const combos = this.parent.combo_campaigns
            const combo_gifts = this.parent.gifts
            let combo = combos.find(val => val.id == this.combo_campaign_id)
            if(!combo) {
                combo = combo_gifts.find(val => val.id == this.combo_campaign_id)
            }
            let products = [];
            const calculated_combo = combo.calculated_combo
            for(let i = 0; i < calculated_combo.length; i++) {
                products = products.concat(calculated_combo[i].list_products)
            }
            return products
        }

        get tab_combo_product() {
            return this._tab_combo_product ? 1 : 0;
        }

        set tab_combo_product(value) {
            this._tab_combo_product = value;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new FirmQuotationTabProduct(val, this));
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

        get attachments() {
            if(this.quotation_template) return this.quotation_template.attachments;
            return this._attachments || [];
        }

        get customer() {
            return this.parent.customer;
        }

        addProduct(product, qty = 1) {
            if (!this._products) this._products = [];
            let exist = this.products.find(val => (val.product_id && val.product_id == product.product_id) || (val.tmp_product_id && val.tmp_product_id == product.tmp_product_id));
            if (exist) exist._quantity += qty;
            else this._products.push(new FirmQuotationTabProduct(product, this));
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
            this._attachments = data.attachments;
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
                return acc + (cur._quantity || 0);
            }, 0);
        }

        get total_cost() {
            return roundNumber(this.products.reduce((acc, cur) => {
                return acc + cur.total_cost;
            }, 0), 0);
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
            return Math.round(this.total_cost * this.vat_percent / 100);
        }

        get cost_after_vat() {
            return this.total_cost + this.vat_cost;
        }

        get invalid() {
            for (let p of this.products) {
                if (!this.parent.checkValidTabProduct(p)) return true;
            }
            return false;
        }

        get submit_data() {
            let data = {
                name: this.name,
				quotation_template_id: (this.quotation_template || {}).id,
                total_cost: this.total_cost,
                combo_campaign_id: this.combo_campaign_id,
                tab_combo_product: this.tab_combo_product,
                vat_percent: this.vat_percent,
            }
            if (!this.tab_combo_product) {
                data.products = this.products.map(val => val.submit_data)
            }
            return data;
        }
    }
</script>
