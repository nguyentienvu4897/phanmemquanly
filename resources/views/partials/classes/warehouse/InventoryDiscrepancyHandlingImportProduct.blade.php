<script>
    class InventoryDiscrepancyHandlingImportProduct {
        constructor(object, lot) {
			this.no_set = ['exc_qty', 'shrtg_qty', 'amount'];
            this.lot = lot;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (this._insurance_process && !this._insurance_process.length) {
                this.insurance_process = [{}];
            }
            if (this._supplier_process && !this._supplier_process.length) {
                this.supplier_process = [{}];
            }
        }

        get exc_qty() {
            let qty = roundNumber(this.qty);
            let request_qty = roundNumber(this.request_qty);
            if (qty > request_qty) {
                return roundNumber(qty - request_qty).toLocaleString('en');
            }
            return '-';
        }

        get shrtg_qty() {
            let qty = roundNumber(this.qty);
            let request_qty = roundNumber(this.request_qty);
            if (request_qty > qty) {
                let shrtg_qty = roundNumber(request_qty - qty);
                return shrtg_qty.toLocaleString('en');
            }
            return '-';
        }

        set price(value) {
            this._price = value ? parseNumberString(value) : '';
        }

        get price() {
            return this._price ?  roundNumber(this._price).toLocaleString('en') : 0;
        }

        get amount() {
            let amount = roundNumber(this.shrtg_qty) ? roundNumber(this.shrtg_qty) * roundNumber(this.price) : 0;
            return amount.toLocaleString('en');
        }

        get supplier_request() {
            return this._supplier_request || [];
        }

        set supplier_request(value) {
            this._supplier_request = value ? value.map(val => new InventoryDiscrepancyHandlingImportProductSupplierRequest(val, this)) : null;
        }

        get insurance_request() {
            return this._insurance_request || [];
        }

        set insurance_request(value) {
            this._insurance_request = value ? value.map(val => new InventoryDiscrepancyHandlingImportProductInsuranceRequest(val, this)) : null;
        }

        get insurance_process() {
            return this._insurance_process || [];
        }

        set insurance_process(value) {
            this._insurance_process = value ? value.map(val => new InventoryDiscrepancyHandlingImportProductInsuranceProcess(val, this)) : null;
        }

        get supplier_process() {
            return this._supplier_process || [];
        }

        set supplier_process(value) {
            this._supplier_process = value ? value.map(val => new InventoryDiscrepancyHandlingImportProductSupplierProcess(val, this)) : null;
        }

        checkQty() {
            if (this.remain_quantity  > 0) {
                this._supplier_request.push(new InventoryDiscrepancyHandlingImportProductSupplierRequest({qty: this.remain_quantity }, this));
            }
        }

        removeSupplierRequest(index) {
            this._supplier_request.splice(index, 1);
        }

        get remain_quantity () {
            let picked = this.supplier_request.reduce((acc, cur) => {
                if (cur.insurance_qty == 0) {
                    return 0;
                } else {
                    return acc + Number(cur.insurance_qty);
                }
            }, 0);
            if (picked == 0) {
                return 0;
            }
            return this.shrtg_qty - picked;
        }

        checkInsuranceQty() {
            if (this.remain_quantity_insurance  > 0) {
                this._insurance_request.push(new InventoryDiscrepancyHandlingImportProductInsuranceRequest({qty: this.remain_quantity }, this));
            }
        }

        get remain_quantity_insurance () {
            let picked = this.insurance_request.reduce((acc, cur) => {
                if (cur.insurance_qty == 0) {
                    return 0;
                } else {
                    return acc + Number(cur.insurance_qty);
                }
            }, 0);
            if (picked == 0) {
                return 0;
            }
            return this.shrtg_qty - picked;
        }

        removeInsuranceRequest(index) {
            this._insurance_request.splice(index, 1);
        }

        checkIPQty() {
            if (this.remain_quantity_insurance_ip  > 0) {
                this._insurance_process.push(new InventoryDiscrepancyHandlingImportProductInsuranceProcess({qty: this.remain_quantity }, this));
            }
        }

        get remain_quantity_insurance_ip () {
            let picked = this.insurance_process.reduce((acc, cur) => {
                if (cur.insurance_qty == 0) {
                    return 0;
                } else {
                    return acc + Number(cur.insurance_qty);
                }
            }, 0);
            if (picked == 0) {
                return 0;
            }
            return this.shrtg_qty - picked;
        }

        removeIP(index) {
            this._insurance_process.splice(index, 1);
        }

        checkSPQty() {
            if (this.remain_quantity_insurance_sp  > 0) {
                this._supplier_process.push(new InventoryDiscrepancyHandlingImportProductSupplierProcess({qty: this.remain_quantity }, this));
            }
        }

        get remain_quantity_insurance_sp () {
            let picked = this.supplier_process.reduce((acc, cur) => {
                if (cur.insurance_qty == 0) {
                    return 0;
                } else {
                    return acc + Number(cur.insurance_qty);
                }
            }, 0);
            if (picked == 0) {
                return 0;
            }
            return this.shrtg_qty - picked;
        }

        removeSP(index) {
            this._supplier_process.splice(index, 1);
        }


        // get rowspan() {
        //     let supplier_request = this.supplier_request.length;
        //     let insurance_request = this.insurance_request.length;
        //     if (supplier_request > insurance_request) {
        //         return supplier_request + 1;
        //     }
        //     return insurance_request + 1;
        // }

        get rowspan_sr() {
            let supplier_request = this.supplier_request.length;
            return supplier_request + 1;
        }

        get rowspan_ir() {
            let insurance_request = this.insurance_request.length;
            return insurance_request + 1;
        }

        get rowspan_ip() {
            let insurance_process = this.insurance_process.length;
            return insurance_process + 1;
        }

        get rowspan_sp() {
            let supplier_process = this.supplier_process.length;
            return supplier_process + 1;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                code: this.code,
                request_qty: this.request_qty,
                qty: this.qty,
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                model_id: this.model_id,
                model_name: this.model_name,
                product_name: this.product_name,
                product_code: this.product_code,
                unit_name: this.unit_name,
                shrtg_qty: roundNumber(this.shrtg_qty),
                exc_qty: roundNumber(this.exc_qty),
                price: roundNumber(this.price),
                amount: roundNumber(this.amount),
                currency: this.currency,
                note1: this.note1,
                note2: this.note2,
                note3: this.note3,
                note4: this.note4,
                supplier_request: this.supplier_request.map(val => val.submit_data),
                insurance_request: this.insurance_request.map(val => val.submit_data),
                insurance_process: this.insurance_process.map(val => val.submit_data),
                supplier_process: this.supplier_process.map(val => val.submit_data),
            }
        }
    }
</script>
