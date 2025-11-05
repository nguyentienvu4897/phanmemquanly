
@include('partials.classes.order.Invoice2')
<script>
    class CustomDeclaration extends BaseClass {
        before (form) {
            this.no_set = ['created_at', 'date', 'sum_supplier_cost', 'sum_foreign_cost_with_tax',
                'exchange_rate', 'total'
            ];
            this.config_environment_tax = @json(App\Model\Common\Config::getConfig('environment_tax'));
            this._foreign_costs = [];
            this.company = @json(auth()->user()->info->company);
        }

        after (form) {
            this._exchange_rate = form.exchange_rate || 0;
            if (form.created_at) this._created_at = form.created_at;
            this._date = form.date;
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get date() {
            if (!this._date) return '';
            return moment(this._date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date(value) {
            if (!value) return this._date = null;
            this._date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set invoice2(value) {
            this._invoice2 =  new Invoice2(value, {mode: 'show'});
            this.currency = this.invoice2.currency;
            this.currency_id = this.invoice2.currency_id;
            this.invoice2_id = this.invoice2.id;
            this.invoice2_code = this.invoice2.code;
            this.invoice2_date = this.invoice2._invoice_date;
            this.supplier_id = this.invoice2.supplier_id;
            this.supplier_name = this.invoice2.supplier_name;
            this.buy_contract2_id = this.invoice2.buy_contract2_id;
            this.buy_contract2_code = this.invoice2.buy_contract2_code;
            if (this.mode != 'edit') {
                this.calculateProducts();
                this.products.forEach(function (product) {
                    product.calculateTax();
                })
            }
        }

        get invoice2() {
            return this._invoice2 || [];
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new CustomDeclarationProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        get exchange_rate() {
            if (this.exchange_rate_dot) return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') + this.exchange_rate_dot : 0;
            return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') : 0;
        }

        set exchange_rate(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.exchange_rate_dot = match_dot ? match_dot[0] : null;
            this._exchange_rate = value ? parseNumberString(value) : 0;
            this.products.forEach(function (product) {
                product._amount_for_tax = product.amount_for_tax_tmp;
                product.calculateTax();
                product.calculateEnviroment();
            })
        }

        set foreign_costs (value) {
            this._foreign_costs = (value || []).map(val => new CustomDeclarationCost(val, this));
        }

        get foreign_costs () {
            return this._foreign_costs || [];
        }


        addForeignCost() {
            if (!this._foreign_costs) this._foreign_costs = [];
            this._foreign_costs.push(new CustomDeclarationCost({}, this));
        }

        removeForeignCost(index) {
            this._foreign_costs.splice(index, 1);
        }

        get sum_supplier_cost() {
            return this.invoice2?.sum_cost * this._exchange_rate;
        }

        get sum_foreign_cost_with_tax() {
            return this.foreign_costs.reduce((acc, cur) => {
                return acc + (cur.amount_exchange || 0);
            }, 0)
        }


        get total () {
            let amount = this.products.reduce((acc, cur) => {
                return acc + (Number(cur.amount) || 0);
            }, 0);

            let amount_exchange = this.products.reduce((acc, cur) => {
                return acc + (Number(cur.amount_exchange) || 0);
            }, 0);

            let qty = this.products.reduce((acc, cur) => {
                return acc + (Number(cur.qty) || 0);
            }, 0);

            let cost_supplier = this.products.reduce((acc, cur) => {
                return acc + (Number(cur.cost_supplier) || 0);
            }, 0);

            let cost_foreign = this.products.reduce((acc, cur) => {
                return acc + (Number(cur.cost_foreign) || 0);
            }, 0);

            let amount_for_tax_tmp = this.products.reduce((acc, cur) => {
                return acc + (Number(cur.amount_for_tax_tmp) || 0);
            }, 0);

            let amount_for_tax = this.products.reduce((acc, cur) => {
                return acc + (Number(cur._amount_for_tax) || 0);
            }, 0);

            let amount_for_tax_string = amount_for_tax.toString();

            var decimalIndex = amount_for_tax_string.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = amount_for_tax_string.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                amount_for_tax = numberWithCommas(amount_for_tax.toFixed(4));
            } else {
                amount_for_tax = numberWithCommas(amount_for_tax);
            }

            let amount_import_tax = this.products.reduce((acc, cur) => {
                return acc + (Number(cur._amount_import_tax) || 0);
            }, 0);
            let amount_import_tax_string = amount_import_tax.toString();

            var decimalIndex = amount_import_tax_string.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = amount_import_tax_string.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                amount_import_tax = numberWithCommas(amount_import_tax.toFixed(4));
            } else {
                amount_import_tax = numberWithCommas(amount_import_tax);
            }

            let amount_environment_tax = this.products.reduce((acc, cur) => {
                return acc + (Number(cur._amount_environment_tax) || 0);
            }, 0);
            let amount_environment_tax_string = amount_environment_tax.toString();

            var decimalIndex = amount_environment_tax_string.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = amount_environment_tax_string.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                amount_environment_tax = numberWithCommas(amount_environment_tax.toFixed(4));
            } else {
                amount_environment_tax = numberWithCommas(amount_environment_tax);
            }

            let amount_anti_dumping_duty = this.products.reduce((acc, cur) => {
                return acc + (Number(cur._amount_anti_dumping_duty) || 0);
            }, 0);
            let amount_anti_dumping_duty_string = amount_anti_dumping_duty.toString();

            var decimalIndex = amount_anti_dumping_duty_string.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = amount_anti_dumping_duty_string.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                amount_anti_dumping_duty = numberWithCommas(amount_anti_dumping_duty.toFixed(4));
            } else {
                amount_anti_dumping_duty = numberWithCommas(amount_anti_dumping_duty);
            }

            let amount_after_vat = this.products.reduce((acc, cur) => {
                return acc + (Number(cur._amount_for_tax || 0) + Number(cur._amount_environment_tax || 0) + Number(cur._amount_import_tax || 0) + Number(cur._amount_anti_dumping_duty || 0));
            }, 0);
            let numString = amount_after_vat.toString();

            var decimalIndex = numString.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = numString.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                amount_after_vat = numberWithCommas(amount_after_vat.toFixed(4));
            } else {
                amount_after_vat = numberWithCommas(amount_after_vat);
            }

            let vat_cost = this.products.reduce((acc, cur) => {
                return acc + (Number(cur._vat_cost) || 0);
            }, 0);
            let vat_cost_string = vat_cost.toString();

            var decimalIndex = vat_cost_string.indexOf('.');
            if (decimalIndex === -1) {
                var decimalPartLength = 0;
            } else {
                var decimalPartLength = vat_cost_string.length - decimalIndex - 1;
            }

            if (decimalPartLength > 4) {
                vat_cost = numberWithCommas(vat_cost.toFixed(4));
            } else {
                vat_cost = numberWithCommas(vat_cost);
            }

            return {
                qty: qty,
                amount: amount,
                amount_exchange: amount_exchange,
                cost_supplier: cost_supplier,
                cost_foreign: cost_foreign,
                amount_for_tax_tmp: amount_for_tax_tmp,
                amount_for_tax: amount_for_tax,
                amount_import_tax: amount_import_tax,
                amount_environment_tax: amount_environment_tax,
                amount_anti_dumping_duty: amount_anti_dumping_duty,
                amount_after_vat: amount_after_vat,
                vat_cost: vat_cost
            }
        }



        get submit_data() {
            return {
                invoice2_id: this.invoice2.id,
                invoice2_date: this.invoice2_date,
                date: this._date,
                revenue_unit_id: this.revenue_unit_id,
                treasury_id: this.treasury_id,
                import_export_type_id: this.import_export_type_id,
                CO: this.CO,
                number_first: this.number_first,
                tmp_number: this.tmp_number,
                buy_contract2_id: this.buy_contract2_id,
                buy_contract2_code: this.buy_contract2_code,
                supplier_id: this.supplier_id,
                currency_id: this.currency_id,
                exchange_rate: this._exchange_rate,
                note: this.note,
                numbers: this.numbers,

                sum_supplier_cost: this.sum_supplier_cost,
                sum_foreign_cost_with_tax: this.sum_foreign_cost_with_tax,

                copy_id: this.copy_id,

                total: this.total,
                foreign_costs: this.foreign_costs.map(val => val.submit_data),
                products: JSON.stringify(this.products.map(val => val.submit_data)),
            }
        }



        calculateProducts() {
            let products = [];
            let self = this;
            this.invoice2.products.forEach(function(product) {
                product.details.forEach(function (detail) {
                    let exist = products.find(val => val.product_id == product.product_id && val.pi_number == product.pi_number);
                    let invoice_detail = {
                        customer_id: detail.customer_id,
                        customer_name: detail.customer_name,
                        customer: detail.customer,
                        order_request2_id: detail.order_request2_id,
                        order_request: detail.order_request,
                        contract_detail2_id: detail.buy_contract_detail2_id,
                        invoice_detail2_id: detail.id,
                        qty: detail.qty,
                        date_needed: detail._date_needed,
                        request_note: detail.request_note,
                        buy_contract2_id: self.invoice2.buy_contract2_id
                    }
                    if (exist) {
                        exist.details.push(invoice_detail);
                    } else {
                        products.push({
                            invoice_product2_id: product.id,
                            contract_product2_id: product.buy_contract_product2_id,
                            pi_number: product.pi_number,
                            pi_date: product._pi_date,
                            product_id: product.product_id,
                            product_name: product.product.name,
                            product: product.product,
                            unit_id: product.unit_id,
                            unit_name: product.unit_name,
                            qty: product.qty,
                            price: detail._price,
                            all_barcodes: product.all_barcodes,
                            model_name: product.model_name,
                            model_id: product.model_id,
                            details: [invoice_detail]
                        });
                    }
                })
            });
            this.invoice2.promotions.forEach(function(cur) {
                if (cur.customs_declaration) {
                    products.push({
                        pi_number: cur.pi_number,
                        pi_date: cur.pi_date,
                        invoice_promotion2_id: cur.id,
                        product_id: cur.product_id,
                        product_name: cur.product.name,
                        product: cur.product,
                        unit_id: cur.unit_id,
                        unit_name: cur.unit_name,
                        qty: cur.qty,
                        price: cur._price,
                        all_barcodes: cur.all_barcodes,
                        model_name: cur.model_name,
                        model_id: cur.model_id,
                        details: [{
                            qty: cur.qty,
                            price: cur._price,
                        }]
                    });
                }

            });
            this.invoice2.product_guarantees.forEach(function(cur) {
                if (cur.customs_declaration) {
                    products.push({
                        invoice_product_guarantee_id: cur.id,
                        product_id: cur.product_id,
                        product_name: cur.product.name,
                        product: cur.product,
                        unit_id: cur.unit_id,
                        unit_name: cur.unit_name,
                        price: cur._price,
                        qty: cur.qty,
                        all_barcodes: cur.all_barcodes,
                        model_name: cur.model_name,
                        model_id: cur.model_id,
                        details: [{
                            qty: cur.qty,
                            price: cur._price,
                        }]
                    });
                }
            });
            this.invoice2.product_discrepancies.forEach(function(cur) {
                if (cur.customs_declaration) {
                    products.push({
                        invoice_product_discrepancy_id: cur.id,
                        product_id: cur.product_id,
                        product_name: cur.product.name,
                        product: cur.product,
                        unit_id: cur.unit_id,
                        unit_name: cur.unit_name,
                        price: cur._price,
                        qty: cur.qty,
                        all_barcodes: cur.all_barcodes,
                        model_name: cur.model_name,
                        model_id: cur.model_id,
                        details: [{
                            qty: cur.qty,
                            price: cur._price,
                        }]
                    });
                }
            });
            this.products = products;
        }

        calculateTax = () => {
            this.products.forEach(function (product) {
                product.calculateTax();
            })
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get need_split () {
            let number_product_custom_declaration = this.company.number_product_custom_declaration;
            return this.products.length > number_product_custom_declaration && !this.is_splited;
        }


    }
</script>
