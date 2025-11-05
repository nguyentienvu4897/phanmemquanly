<script>
    class InlandBuyContractProduct {
        constructor(item, parent) {
			this.no_set = ['qty_in_contract', 'arrived_qty'];
			this.set_on_product = ['product_id', 'unit_id', 'product_name','vat_percent1', 'code', 'model_name', 'unit_name', 'supplier_price', 'total_amount_vat'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this.need_contract = !!this.need_contract;
            }
            // this.vat_percent1 = this.vat_percent1;
        }

        get contract_qty() {
            if (this.parent.mode == 'show') return this.qty;
            return this.details.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0)
        }

        set product(value) {
            this._product = value;
            for (let key in value) {
                if (this.set_on_product.includes(key)) this[key] = value[key];
            }
        }

        get product() {
            return this._product || {};
        }

        get rowspan() {
            return this.details.length + 1;
        }

        get vat_percent1() {
            return this._vat_percent1 ? this._vat_percent1.toLocaleString('en') : 0;
        }

        set vat_percent1(value) {
            this._vat_percent1 = parseNumberString(value);
            if (this._vat_percent1 > 99)
                this._vat_percent1 = 99;
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new InlandBuyContractProductDetail(val, this));
        }

        get total_amount() {
            return Number(this.supplier_price || 0) * Number(this.contract_qty);
        }

        get total_amount_vat() {
            return roundNumber(this.total_amount * this.vat_percent1 / 100, 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                need_contract: this.need_contract,
                vat_percent: this.vat_percent1,
                vat_cost: this.total_amount_vat,
                details: this.details.map(val => val.submit_data)
            }
        }

        isSameWith(product) {
            return this.product_id == product.product_id && this.product_id != null && this.supplier_price == product.supplier_price && this.unit_id == product.unit_id;
        }

        isConflictWith(product) {
            return this.product.product_id == product.product.product_id && this.product.product_id != null && (this.product.supplier_price != product.product.supplier_price && this.product.unit_id == product.product.unit_id);
        }
    }
</script>
