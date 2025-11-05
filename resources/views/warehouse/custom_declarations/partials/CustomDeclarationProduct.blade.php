<script>
    class CustomDeclarationProduct {
        constructor(item, parent) {
			this.no_set = ['no_set', 'parent', 'pi_date', 'amount', 'amount_exchange',
                'cost_supplier', 'cost_foreign',
                'amount_for_tax_tmp', 'exchanged_price', 'amount_after_vat', 'amount_for_tax'
            ];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }

            this._pi_date = item.pi_date;

            this.caculate_enviroment_tax = false;
            if (Number(this.product?.need_environment_tax) != Number(this._need_environment_tax) && this.parent.mode != 'show') {
                this._need_environment_tax = this.product?.need_environment_tax;
                this.caculate_enviroment_tax = true;
            }
            if (this.product?.environment_tax_coefficient != this._environment_tax_coefficient && this.parent.mode != 'show') {
                this._environment_tax_coefficient = this.product?.environment_tax_coefficient;
                this.caculate_enviroment_tax = false;
            }
            if (this.parent.mode != 'show' && this.caculate_enviroment_tax) {
                if (this.need_environment_tax) {
                    this._amount_environment_tax = this.environment_tax_coefficient * this.qty * (this.parent.config_environment_tax || 0);
                } else {
                    this._amount_environment_tax = 0;
                }
            }

            // if (this.parent.mode == 'create') {
            //     this._amount_for_tax = (Number(this.amount_exchange) + Number(this.cost_supplier) + Number(this.cost_foreign)) || 0;
            // } else {
                this._amount_for_tax = item.amount_for_tax;
            // }
            if (this.parent.mode == 'show') {
                this._cost_supplier = item.cost_supplier;
                this._cost_foreign = item.cost_foreign;
            }
        }

        get pi_date() {
            if (!this._pi_date) return null;
            return moment(this._pi_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set pi_date(value) {
            if (!value) return this._pi_date = null;
            this._pi_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get amount () {
            return this.price * this.qty;
        }

        get exchanged_price() {
            return this.price * this.parent._exchange_rate;
        }

        get amount_exchange() {
            return Number(this.exchanged_price) * this.qty;
        }

        set cost_supplier(value) {
            this._cost_supplier = value;
        }

        get cost_supplier() {
            if (this.parent.mode != 'show') {
                let amount_exchange = this.parent.products.reduce((acc, cur) => {
                    return acc + (Number(cur.amount_exchange) || 0);
                }, 0);
                return (this.parent.sum_supplier_cost / amount_exchange) * this.amount_exchange;
            }
            return this._cost_supplier;
        }

        set cost_foreign(value) {
            this._cost_foreign = value;
        }

        get cost_foreign() {
            if (this.parent.mode != 'show') {
                let amount_exchange = this.parent.products.reduce((acc, cur) => {
                    return acc + (Number(cur.amount_exchange) || 0);
                }, 0);
                return (this.parent.sum_foreign_cost_with_tax / amount_exchange) * this.amount_exchange;
            }
            return this._cost_foreign;
        }

        get amount_for_tax_tmp() {
            return (Number(this.amount_exchange) + Number(this.cost_supplier) + Number(this.cost_foreign)) || 0;
        }

        set amount_for_tax(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._amount_for_tax_dot = match_dot ? match_dot[0] : null;
            this._amount_for_tax = roundDown(parseNumberString(value), 0) + this._amount_for_tax_dot;
            this.calculateTax();
        }

        get amount_for_tax() {
            if (this._amount_for_tax_dot) return !isUndefined(this._amount_for_tax) ? numberWithCommas(this._amount_for_tax) : '';
            return !isUndefined(this._amount_for_tax) ? numberWithCommas(roundNumber(this._amount_for_tax, 4)) : 0;
        }

        set import_tax(value) {
            this._import_tax = value ? Number(value) : 0;
        }

        get import_tax() {
            return Number(this._import_tax);
        }

        set amount_import_tax(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._amount_import_tax_dot = match_dot ? match_dot[0] : null;
            this._amount_import_tax = roundDown(parseNumberString(value), 0) + this._amount_import_tax_dot;
            this.calculateVAT();
        }

        get amount_import_tax() {
            if (this._amount_import_tax_dot) return !isUndefined(this._amount_import_tax) ? numberWithCommas(this._amount_import_tax) : '';
            return !isUndefined(this._amount_import_tax) ? numberWithCommas(roundNumber(this._amount_import_tax, 4)) : 0;
        }

        set anti_dumping_duty(value) {
            this._anti_dumping_duty = value ? Number(value) : 0;
        }

        get anti_dumping_duty() {
            return this._anti_dumping_duty;
        }

        set amount_anti_dumping_duty(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._amount_anti_dumping_duty_dot = match_dot ? match_dot[0] : null;
            this._amount_anti_dumping_duty = roundDown(parseNumberString(value), 0) + this._amount_anti_dumping_duty_dot;
            this.calculateVAT();
        }

        get amount_anti_dumping_duty() {
            if (this._amount_anti_dumping_duty_dot) return !isUndefined(this._amount_anti_dumping_duty) ? numberWithCommas(this._amount_anti_dumping_duty) : '';
            return !isUndefined(this._amount_anti_dumping_duty) ? numberWithCommas(roundNumber(this._amount_anti_dumping_duty, 4)) : 0;
        }

        set need_environment_tax(value) {
            this._need_environment_tax = value ? Number(value) : 0;
        }

        get need_environment_tax() {
            return Number(this._need_environment_tax);
        }

        set environment_tax_coefficient(value) {
            this._environment_tax_coefficient = value ? Number(value) : 0;
        }

        get environment_tax_coefficient() {
            return this._environment_tax_coefficient || 0;
        }

        set amount_environment_tax(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._amount_environment_tax_dot = match_dot ? match_dot[0] : null;
            this._amount_environment_tax = roundDown(parseNumberString(value), 0) + this._amount_environment_tax_dot;
            this.calculateVAT();
        }

        get amount_environment_tax() {
            if (this._amount_environment_tax_dot) return !isUndefined(this._amount_environment_tax) ? numberWithCommas(this._amount_environment_tax) : '';
            return !isUndefined(this._amount_environment_tax) ? numberWithCommas(roundNumber(this._amount_environment_tax, 4)) : 0;
        }


        set vat_percent (value) {
            this._vat_percent = value ? Number(value) : 0;
        }

        get vat_percent() {
            return this._vat_percent;
        }

        set vat_cost(value) {
            var decimalIndex = value.toString().indexOf('.');
            if (decimalIndex == -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = value.toString().length - decimalIndex - 1;
            }
            if (decimalPartLength > 4) value = roundNumber(value, 4);
            let match_dot = (value || '').toString().match(/\.\d{0,4}$/);
            this._vat_cost_dot = match_dot ? match_dot[0] : null;
            this._vat_cost = roundDown(parseNumberString(value), 0) + this._vat_cost_dot;
        }

        get vat_cost() {
            if (this._vat_cost_dot) return !isUndefined(this._vat_cost) ? numberWithCommas(this._vat_cost) : '';
            return !isUndefined(this._vat_cost) ? numberWithCommas(roundNumber(this._vat_cost, 4)) : 0;
        }

        get amount_after_vat () {
            let number = Number(this._amount_for_tax || 0) + Number(this._amount_environment_tax || 0) + Number(this._amount_import_tax || 0) + Number(this._amount_anti_dumping_duty || 0);
            let numString = number.toString();

            var decimalIndex = numString.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = numString.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                return numberWithCommas(number.toFixed(4));
            } else {
                return numberWithCommas(number);
            }
        }

        get rowspan() {
            return this.details.length + 2;
        }

        calculateTax = () => {
            let import_tax = 0;
            if (this.parent.CO == 1) {
                import_tax = this.product?.import_tax_has_co;
            } else if (this.parent.CO == 3) {
                import_tax = this.product?.import_tax;
            }
            // this._amount_for_tax = this.amount_for_tax_tmp;
            this._import_tax = import_tax;
            this._amount_import_tax = (this.import_tax * this._amount_for_tax) / 100;
            this._anti_dumping_duty = this.product?.antidump_duty;
            this._amount_anti_dumping_duty = (this._anti_dumping_duty || 0) * this._amount_for_tax / 100;
            this._vat_percent = Number(this.product?.vat_percent);
            let vat_cost = (this.vat_percent * (Number(this._amount_for_tax || 0) + Number(this._amount_environment_tax || 0) + Number(this._amount_import_tax || 0) + Number(this._amount_anti_dumping_duty || 0))) / 100;
            let numString = vat_cost.toString();

            var decimalIndex = numString.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = numString.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                this._vat_cost = (vat_cost.toFixed(4));
            } else {
                this._vat_cost = (vat_cost);
            }
        }

        calculateEnviroment = () => {
            if (this.need_environment_tax) {
                this._amount_environment_tax = this.environment_tax_coefficient * this.qty * (this.parent.config_environment_tax || 0);
            } else {
                this._amount_environment_tax = 0;
            }
        }

        calculateVAT = () => {
            let vat_cost = (this.vat_percent * (Number(this._amount_for_tax || 0) + Number(this._amount_environment_tax || 0) + Number(this._amount_import_tax || 0) + Number(this._amount_anti_dumping_duty || 0))) / 100;
            let numString = vat_cost.toString();

            var decimalIndex = numString.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = numString.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                this._vat_cost = (vat_cost.toFixed(4));
            } else {
                this._vat_cost = (vat_cost);
            }
        }


        get submit_data() {
            return {
                invoice_product2_id: this.invoice_product2_id,
                contract_product2_id: this.contract_product2_id,
                invoice_promotion2_id: this.invoice_promotion2_id,
                invoice_product_guarantee_id: this.invoice_product_guarantee_id,
                invoice_product_discrepancy_id: this.invoice_product_discrepancy_id,
                pi_number: this.pi_number,
                pi_date: this._pi_date,
                product_id: this.product_id,
                product_name: this.product_name,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                qty: this.qty,
                all_barcodes: this.all_barcodes,
                price: this.price,
                exchanged_price: this.exchanged_price,
                amount: this.amount,
                amount_exchange: this.amount_exchange,
                cost_supplier: this.cost_supplier,
                cost_foreign: this.cost_foreign,
                amount_for_tax: this._amount_for_tax || 0,
                amount_for_tax_tmp: this.amount_for_tax_tmp || 0,
                import_tax: this.import_tax,
                amount_import_tax: this._amount_import_tax || 0,
                environment_tax_coefficient: this.environment_tax_coefficient,
                need_environment_tax: this.need_environment_tax,
                amount_environment_tax: this._amount_environment_tax,
                anti_dumping_duty: this._anti_dumping_duty || 0,
                amount_anti_dumping_duty: this._amount_anti_dumping_duty || 0,
                vat_percent: this.vat_percent,
                vat_cost: this._vat_cost,
                // amount_after_vat: this.amount_after_vat,
                details: this.details
            }
        }
    }
</script>
