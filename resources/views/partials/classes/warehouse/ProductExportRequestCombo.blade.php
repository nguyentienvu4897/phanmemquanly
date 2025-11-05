<script>
    class ProductExportRequestCombo {
        constructor(object, parent) {
			this.no_set = ['calculated_combo', 'products'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.products = object.products;
                this.calculated_combo = object.calculated_combo;
                this.syncSetted();
            }
        }

        get rowspan() {
            return this.valid_products.length + 1;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductExportRequestComboProduct(val, this));
        }

        get valid_products() {
            return this.products.filter(val => val.contract_product);
        }

        get submit_data() {
            return {
                combo_campaign_id: this.combo_campaign_id,
                products: this.valid_products.map(val => val.submit_data),
                groups: this.calculated_combo.map(val => val.submit_data),
            }
        }

        get calculated_combo() {
            return this._calculated_combo || [];
        }

        set calculated_combo(value) {
            this._calculated_combo = (value || []).map(val => new ProductExportRequestComboGroup(val, this));
            this.parent.calculateCombo();
        }

        get combo_qty() {
            return this.valid_products.reduce((acc, cur) => {
                return acc + cur.combo_qty;
            }, 0)
        }

        calculateCombo() {
            if (this.parent.mode == 'show') return;
            let result = [];
            let qty = this.combo_qty;
            let checkpoints = this.checkpoints;
            checkpoints.sort((a, b) => b.qty - a.qty);
            checkpoints.forEach(checkpoint => {
                let coefficient = Math.floor(qty / checkpoint.qty);
                if (coefficient > 0) {
                    let clone_groups = clone(checkpoint.groups);
                    clone_groups.forEach(g => {
                        g.options.forEach(o => {
                            o.products.forEach(p => {
                                p.qty *= coefficient;
                            })
                        })
                    })
                    let used = checkpoint.qty * coefficient;
                    qty -= used;
                    let obj = {
                        qty: Math.floor(used),
                        groups: clone_groups
                    }
                    result = [...result, obj];
                }
            })
            return result;
        }

        setCombo() {
            if (this.parent.mode == 'show') return;
            let old = this.calculated_combo;
            let all = this.calculateCombo();
            this.calculated_combo = all.reduce((acc, cur) => {
                return [...acc, ...cur.groups];
            }, [])

            this.calculated_combo.forEach(group => {
                let exist = old.find(val => val.combo_group_id == group.combo_group_id);
                if (exist) group.selected_option = exist.selected_option;
            })
        }

        syncSetted() {
            if (this.setted_products) {
                this.products.forEach(p => {
                    let exist = this.setted_products.find(val => val.product_id == p.product_id);
                    if (exist) p._qty = Number(exist.qty);
                })
            }
        }
    }
</script>
