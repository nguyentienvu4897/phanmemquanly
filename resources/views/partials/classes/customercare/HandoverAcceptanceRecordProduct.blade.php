<script>
    class HandoverAcceptanceRecordProduct extends BaseChildClass {
        before(form) {
            this.no_set = ['row', 'guarantee_num_of_day', 'can_remove']
        }
        after(form) {
            this.total_exported_qty = this.exported_qty ? this.exported_qty : 0;
            this.contract_quantity = this.quantity ? this.quantity : 0;
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        set avatar(value) {
            this._avatar = value;
        }

        get exported_qty() {
            return this._exported_qty || 0;
        }

        set exported_qty(value) {
            this._exported_qty = Number(value);
        }

        get returned_qty() {
            return this._returned_qty || 0;
        }

        set returned_qty(value) {
            this._returned_qty = Number(value);
        }

        get guarantee_num_of_day() {
            if(this.parent.guarantee) return Number(this.parent.guarantee) * 30;
            let guarantee_type = this.guarantee_type;
            let guarantee = this.guarantee ? Number(this.guarantee) : 0;
            switch(guarantee_type) {
                case 'thang':
                    return guarantee * 30;
                    break;
                case 'nam':
                    return guarantee * 365;
                    break;
                case 'ngay':
                    return guarantee;
                    break;
                default:
                    return 0;
            }
        }

        get total_exported_qty() {
            return this._total_exported_qty || 0;
        }

        set total_exported_qty(value) {
            this._total_exported_qty = Number(value);
        }

        get contract_quantity() {
            return this._contract_quantity;
        }

        set contract_quantity(value) {
            this._contract_quantity = Number(value);
        }

        get quantity() {
            return this._quantity || 0;
        }

        set quantity(value) {
            this._quantity = Number(value);
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get serials() {
            return this._serials || [];
        }

        set serials(value) {
            this._serials = (value || []).map(val => new HandoverAcceptanceRecordProductSerial(val, this));
        }

        get row() {
            return this.serials.length > 0 ? this.serials.length : 1;
        }

        updateSerial() {
            const serials = this.serials;
            let qty = this.qty - serials.length;

            if(this.required_serial) {
                for(let i = 0; i < qty; i++) {
                    serials.push({
                        guarantee_day: this.guarantee_num_of_day,
                        root_guarantee_day: this.guarantee_num_of_day
                    });
                }
            } else {
                if(serials.length) return;

                serials.push({
                    guarantee_day: this.guarantee_num_of_day,
                    root_guarantee_day: this.guarantee_num_of_day
                });
            }

            this.serials = serials;
        }

        removeSerial(index) {
            if(this.serials.length > this.qty) {
                this.serials.splice(index, 1);
            }
            return
        }

        get can_remove() {
            return this.serials.length > this.qty;
        }

        autoFillFollowHandoverDate() {
            this.serials.forEach(serial => {
                if(!serial.handover_date) {
                    serial.handover_date = this.parent.date;
                }
            });
        }

        get submit_data() {
            return {
                qty: this.qty,
                total_exported_qty: this.total_exported_qty,
                product_id: this.product_id,
                product_name: this.product_name,
                code: this.code,
                brand_id: this.brand_id,
                group_id: this.group_id,
                brand_name: this.brand_name,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                serials: this.serials.map(val => val.submit_data)
            }
        }
    }
</script>
