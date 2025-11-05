
<script>
    class ProductImportLotCustomer {
        constructor(object, parent) {
			this.no_set = ['qty'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.qty = object.qty;
            if (typeof this.allocation == "undefined" && this._qty > 0) {
                this.allocation = true;
            } else {
                this.allocation = !!object.allocation;
            }

            this._expire_prepick_date = object.expire_prepick_date;
            if (!this.expire_prepick_date) this._expire_prepick_date = moment().add(10, 'days').format("YYYY-MM-DD");

        }

        get available_prepick_qty() {
            let self = this;
            let prepick_qty_other = this.parent.customers.reduce((acc, cur) => {
                return acc + (cur != self ? (Number(cur._qty || 0)) : 0)
            }, 0)

            return Number(this.parent.qty) - Number(prepick_qty_other);
        }

        get max_prepick_qty () {
            let max_value = this.order_qty;
            if (max_value > this.available_prepick_qty) max_value = this.available_prepick_qty;
            return max_value;
        }

        set qty(value) {
            if (value > this.max_prepick_qty) value = this.max_prepick_qty;
            this._qty = value ? parseNumberString(value) : 0;
        }

        get qty() {
            return this._qty ? this._qty.toLocaleString('en') : 0;
        }

        get expire_prepick_date() {
            if (!this._expire_prepick_date) return '';
            return moment(this._expire_prepick_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expire_prepick_date(value) {
            if (!value) return this._expire_prepick_date = null;
            this._expire_prepick_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                order_import_detail_id: this.order_import_detail_id,
                order_request2_id: this.order_request2_id,
                contract_detail2_id: this.contract_detail2_id,
                invoice_detail2_id: this.invoice_detail2_id,
                inland_buy_contract_new_detail_id: this.inland_buy_contract_new_detail_id,
                inland_order_request_new_id: this.inland_order_request_new_id,
                inland_product_arrived_new_detail_id: this.inland_product_arrived_new_detail_id,
                inland_contract_detail_id: this.inland_contract_detail_id,
                inland_order_request_id: this.inland_order_request_id,
                firm_warranty_confirm_item_id: this.firm_warranty_confirm_item_id,
                firm_warranty_confirm_product_id: this.firm_warranty_confirm_product_id,
                firm_warranty_request_id: this.firm_warranty_request_id,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code || this.customer?.code || '',
                order_qty: this.order_qty,
                qty: this._qty,
                allocation: this.allocation ? 1 : 0,
                expire_prepick_date: this.allocation ? this._expire_prepick_date : null,
                type: this.type
            }
        }
    }
</script>
