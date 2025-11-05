<script>
    class OtherDeliveryTripAccountingActivity {
        constructor(form, parent) {
            this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.object_pay = '';
        }

        get activity() {
            return this.warehouse_export || this.warehouse_import;
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                warehouse_export_id: this.warehouse_export_id,
                warehouse_import_id: this.warehouse_import_id,
                total_cost_transition: this._total_cost_transition || 0,
                object_pay: this.object_pay,
                is_company_sp: this.is_company_sp ? 1 : 0,
                is_bulky: this.is_bulky ? 1 : 0,
                delivery_tax: this.delivery_tax,
                cost_debt_id: this.cost_debt_id,
                work_id: this.work_id,
            }
        }

        get total_cost_transition() {
            return !isUndefined(this._total_cost_transition) ? this._total_cost_transition.toLocaleString('en') : 0;
        }

        set total_cost_transition(value) {
            this._total_cost_transition = parseNumberString(value);
        }

        get is_company_sp() {
            return this._is_company_sp;
        }

        set is_company_sp(value) {
            this._is_company_sp = !!value;
        }

        get is_bulky() {
            return this._is_bulky;
        }

        set is_bulky(value) {
            this._is_bulky = !!value;
        }

        // changeBulky = function (isBulky) {
        //     // nếu đi 2 chiều
        //     if (this.is_two_way) {
        //         // Khoảng cách 1 chiều <=30 km (Hoặc khoảng cách 2 chiều <=60 km)
        //         if ( ((this.parent.total_km_actual * 2) <= (this.parent.config.company_pay_km * 2))) {
        //             // phiếu xuất kho tích vào ô cồng kềnh hàng hóa và giá trị hợp đồng nhỏ hơn < config theo cty
        //             if(isBulky && this.cost_contract <= this.parent.config.pay_value_order) {
        //                 this._is_company_sp = true;
        //             } else {
        //                 this._is_company_sp = false;
        //             }
        //
        //         }
        //     } else {
        //         if ( ((this.parent.total_km_actual) <= (this.parent.config.company_pay_km))) {
        //             // phiếu xuất kho tích vào ô cồng kềnh hàng hóa và giá trị hợp đồng nhỏ hơn < config theo cty
        //             if(isBulky && this.cost_contract <= this.parent.config.pay_value_order) {
        //                 this._is_company_sp = true;
        //             } else {
        //                 this._is_company_sp = false;
        //             }
        //
        //         }
        //     }
        // }

        changeBulky = function (isBulky, $index) {
            if(isBulky) {
                setTimeout(() => {
                    $('.select-work-'+$index).val(10).trigger('change');
                });
                this.work_id = 10;
            } else {
                setTimeout(() => {
                    $('.select-work-'+$index).val('').trigger('change');
                });
            }
        }
    }
</script>
