<script>
    class ProductExportRequestDetail {
        constructor(object, parent) {
            this.no_set = ['total_amount', 'need_export', 'detail_type', 'total_inland_cost', 'is_change_price'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this._need_export = object.need_export != null ? !!object.need_export : true;
        }

        set inland_cost(value) {
            this._inland_cost = Number(value);
        }

        get inland_cost() {
            return roundNumber(this._inland_cost);
        }

        get total_inland_cost() {
            return roundNumber(this._inland_cost * roundNumber(this.qty, 2), 2);
        }

        set allocated_price(value) {
            this._allocated_price = Number(value);
        }

        get allocated_price() {
            return this._allocated_price || 0;
        }


        get qty() {
            if (this.in_combo) return this.in_combo_qty;
            if (this.parent.tab_products.length > 0 && this.parent.mode !== 'show') {
                const products = this.parent.tab_products.filter(p => this.product_id == p.product_id && this.unit_id == p.unit_id && p.need_export)
                return products.reduce((accumulator, value) => {
                    return accumulator + roundNumber(value._qty, 2);
                }, 0);
            }
            // if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
            return !isUndefined(this._qty) ? roundNumber(this._qty, 2) : 0;

        }

        set qty(value) {
            if (value < 0) value = 0;
            if (value > (this.contract_qty - this.exported_qty - this.exporting_qty)) {
                value = this.contract_qty - this.exported_qty - this.exporting_qty;
            }
            // let match_dot = (value || '').toString().match(/\.0*$/);
            // this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? roundNumber(value, 2) : 0;
            this.parent.groupAccessories();
        }

        get in_combo_qty() {
            let qty = 0;
            this.parent.combo_campaigns.forEach(c => {
                c.products.forEach(p => {
                    if (p.product_id == this.product_id) qty += roundNumber(p.qty, 2);
                })
            })
            return qty;
        }

        get base_unit_qty() {
            return roundNumber(this.qty, 2) * Number(this.unit_coefficient || 1);
        }

        get exported_qty() {
            return this._exported_qty || 0;
        }

        set exported_qty(value) {
            value = Number(value);
            this._exported_qty = value;
        }

        get base_exported_qty() {
            return this._base_exported_qty || 0;
        }

        set base_exported_qty(value) {
            value = Number(value);
            this._base_exported_qty = value;
        }

        get exporting_qty() {
            return this._exporting_qty || 0;
        }

        set exporting_qty(value) {
            value = Number(value);
            this._exporting_qty = value;
        }

        get need_export() {
            if (this.in_combo) return !!this.in_combo_qty;
            //let flag = false;
            if (this.parent.tab_products.length > 0) {
                const products = this.parent.tab_products.filter(p => this.product_id == p.product_id && this.unit_id == p.unit_id && p.need_export);
                // products.forEach(product => {
                //     if (product._qty > 0) {
                //         flag = true;
                //     }
                // });
                return products.some(p => p.need_export)
                //return flag;
            } else {
                return this._need_export;
            }
        }

        set need_export(value) {
            this._need_export = !!value;
            if (this.parent.tab_products.lenght > 0) {
                this.parent.tab_products.forEach(p => {
                    if (this.product_id == p.product_id && this.unit_id == p.unit_id) {
                        p.need_export = !!value;
                    }
                })
            } else {
                this.parent.groupAccessories();
            }
        }

        get is_export() {
            return roundNumber(this.qty, 2) && this.need_export;
        }

        get detail_type() {
            return 1;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        set unit(value) {
            this._unit = value;
        }

        get price() {
            if (this.parent.type == 1 || this.parent.type == 2 || this.parent.type == 7 || this.parent.type == 11|| this.parent.type == 13 || this.parent.type == 14 || this.parent.type == 15 || this.parent.type == 16 || this.parent.type == 17 || this.parent.mode == 'show') return this._price;
            else if (this.parent.type == 4) {
                return 0;
            } else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
                return (price_type.price || 0);
            }
        }

        set price(value) {
            this._price = Number(value);
        }

        get value_extra() {
            return this._value_extra || 0;
        }

        set value_extra(value) {
            this._value_extra = Number(value);
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

        get total_amount() {
            return roundNumber(this.qty, 2) * (this.price || 0);
        }

        get discount_price() {
            if (this.parent.contract?.type == 3) {
                return Number(this.price || 0) - Number(this.allocated_price || 0)
            } else {
                return this.price_after_extra - Number(this.allocated_price || 0) - Number(this.rebate_price || 0);
            }
        }

        get price_after_extra() {
            if (this.parent.contract?.type == 3) {
                return Number(this.allocated_price || 0)
            } else {
                return Number(this.price || 0) + Number(this.extra_price || this.value_extra || 0)
            }
        }

        get total_amount_allocated() {
            return roundNumber(this.qty, 2) * (this.allocated_price || 0);
        }

        get total_amount_after_extra() {
            return roundNumber(this.qty, 2) * (this.price_after_extra || 0);
        }

        get accessories() {
            return this._accessories || [];
        }

        set accessories(value) {
            this._accessories = (value || []).map(val => new ProductExportRequestAccessory(val, this));
        }

        get rowspan() {
            return this.accessories.length + 1;
        }

        get can_export_qty() {
            let unit_coefficient = this.unit_coefficient || 1;
            if (this.parent.type == 15) return this.in_promotion_stock / unit_coefficient;
            if (this.parent.export_from_prepick) return this.prepick_qty / unit_coefficient;
            if (this.parent.can_export_prepick) return (Math.min(this.in_stock + this.prepick_qty, this.in_warehouse) - this.in_promotion_stock) / unit_coefficient;
            if (this.parent.type == 12) return this.hold_qty / unit_coefficient;
            return (this.in_stock - this.in_promotion_stock) / unit_coefficient;
        }

        get is_valid() {
            let unit_coefficient = this.unit_coefficient || 1;
            if (!this.need_export) return true;
            if (this.parent.type == 7 && !this.parent.is_export_direct) {
                return true;
            }
            if (this.parent.type == 15) {
                return roundNumber(this.qty, 2) <= (this.in_promotion_stock / unit_coefficient);
            }
            if (this.parent.can_export_prepick) {
                return roundNumber(this.qty, 2) <= ((Math.min(this.in_stock + this.prepick_qty, this.in_warehouse) - this.in_promotion_stock) / unit_coefficient);
            }
            if (this.parent.export_from_prepick) {
                return roundNumber(this.qty, 2) <= (this.prepick_qty / unit_coefficient);
            }
            if (this.parent.type == 12) {
                return roundNumber(this.qty, 2) <= (this.hold_qty / unit_coefficient);
            }
            if (this.parent.type == 18) {
                return roundNumber(this.qty, 2) <= (this.can_export_qty);
            }

            if (this.parent.is_export_direct) {
                let self = this;
                let qty = this.parent.products.reduce((acc, cur) => {
                    if (cur.product_id == self.product_id) {
                        return acc + Number(cur.qty || 0);
                    } else {
                        return acc;
                    }
                }, 0);
                return (roundNumber(qty, 2) <= ((this.in_stock - this.in_promotion_stock) / unit_coefficient))
            }
            return roundNumber(this.qty, 2) <= ((this.in_stock - this.in_promotion_stock) / unit_coefficient);
        }


        get is_change_price() {
            let self = this;
            let status = false;
            (this.parent.product_change_price || []).forEach(function (item) {
                if (item.product_id == self.product_id && item.unit_id == self.unit_id) {
                    status = true;
                    return;
                }
            });
            return status;
        }


        // add vat_cost
        get vat_cost () {
            if (this.parent.is_return) {
                return this.allocated_price * roundNumber(this.qty, 2) * (this.vat_percent || 0) / 100;
            }
            return 0;
        }

        get submit_data() {
            return {
                id: this.id || null,
                service_contract_item_product_id: this.service_contract_item_product_id,
                wr_service_contract_item_id: this.wr_service_contract_item_id,
                order_import_detail_id: this.order_import_detail_id,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                need_export: this.parent.has_parent ? this.need_export : true,
                product_id: this.product_id,
                product_name: this.product_name,
                unit_id: this.unit_id,
                qty: roundNumber(this.qty, 2),
                price: this.price,
                extra_price: this.extra_price || this.value_extra,
                allocated_price: this.allocated_price,
                rebate_price: this.rebate_price,
                allocated_discount: this.allocated_discount,
                net_price: this.net_price,
                total_amount: this.total_amount,
                total_amount_allocated: this.total_amount_allocated,
                total_amount_after_extra: this.total_amount_after_extra,
                inland_cost: this.inland_cost
            }
        }

        get in_combo() {
            return this.parent.checkInCombo(this);
        }

    }
</script>
