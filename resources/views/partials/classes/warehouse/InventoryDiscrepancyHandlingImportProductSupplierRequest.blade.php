<script>
    class InventoryDiscrepancyHandlingImportProductSupplierRequest {
        constructor(object, lot) {
			this.no_set = [];
            this.lot = lot;
            this.flag = false;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            } else {
                let shrtg_qty = this.lot.shrtg_qty;
                this.flag = true;
                if (shrtg_qty == 1) {
                    this.insurance_qty = 1;
                    this.flag = true;
                }
            }
        }

        set insurance_plan_id(value) {
            let exist = this.lot.supplier_request.find(val=>val.insurance_plan_id == value);
            if (!exist) {
                this._insurance_plan_id = value || '';
            } else {
                this._insurance_plan_id = '';
            }
        }

        get insurance_plan_id() {
           return this._insurance_plan_id || '';
        }

        set insurance_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.max_qty) {
                value = this.max_qty;
            }
            this._insurance_qty = value;
        }

        get insurance_qty() {
           return this._insurance_qty || 0;
        }

        get max_qty() {
            let picked = this.lot.supplier_request.reduce((acc, cur) => {
                if (this.$$hashKey != cur.$$hashKey) {
                    acc += Number(cur.insurance_qty);
                }
                return acc;
            }, 0)
            return this.lot.shrtg_qty - picked;
        }

        // get rowspan() {
        //     let supplier_request = this.lot.supplier_request.length;
        //     let insurance_request = this.lot.insurance_request.length;
        //     if (supplier_request < insurance_request) {
        //         let quotient = Math.floor(insurance_request / supplier_request);
        //         let remainder = insurance_request % supplier_request;
        //         return quotient + remainder;
        //     }
        //     return 1;
        // }

        get submit_data() {
            return {
                insurance_plan_id: this.insurance_plan_id,
                insurance_qty: this.insurance_qty,
            }
        }
    }
</script>
