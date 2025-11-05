@include('partials.classes.order.Invoice2')
@include('partials.classes.warehouse.OrderImportRequestProduct')
<script>
    class OrderImportRequest extends BaseClass {
        before(form) {
            this.no_set = ['created_at', 'invoice2', 'product_arrived_notify2',
                'declaration_date', 'sum_supplier_cost', 'sum_foreign_cost_with_tax',
                'sum_foreign_cost_not_tax', 'sum_inland_cost',
                'exchange_rate', 'total'
            ];
            this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
            this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
            this.warehouse_alls = @json(\App\Model\Warehouse\Warehouse::getForSelect());
            this.all_foreign_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 1)->get()).map(val => ({
                ...val,
                cost_id: val.id
            }));
            this.all_inland_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 2)->get()).map(val => ({
                ...val,
                cost_id: val.id
            }));
        }

        after(form) {
            if (form.product_arrived_notify2) {
                this.product_arrived_notify2 = form.product_arrived_notify2;
            } else {
                if (form.invoice2) this.invoice2 = form.invoice2;
            }
            this.exchange_rate = form.exchange_rate || 0;
            if (form.created_at) this._created_at = form.created_at;
            this._declaration_date = form.declaration_date;
            if (!this.customs_declarations) {
                this.customs_declarations = [{}];
            }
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

        get declaration_date() {
            if (!this._declaration_date) return '';
            return moment(this._declaration_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set declaration_date(value) {
            if (!value) return this._declaration_date = null;
            this._declaration_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get product_arrived_notify() {
            return this._product_arrived_notify;
        }

        set product_arrived_notify(value) {
            this._product_arrived_notify = value;
            if (value) {
                this.is_import_direct = value.is_import_direct;
                this.invoice2 = value.invoice2;
                this.currency = this.invoice2.currency;
                this.currency_id = this.invoice2.currency_id;
                this.invoice2_id = this.invoice2.id;
                this.invoice2_code = this.invoice2.code;
                this.invoice2_date = this.invoice2._invoice_date;
                this.buy_contract2_id = this.invoice2.buy_contract2_id;
                this.buy_contract2_code = this.invoice2.buy_contract2_code;
                this.supplier_id = this.invoice2.supplier_id;
                this.supplier_name = this.invoice2.supplier_name;
                // this.calculateProducts();
                // this.products.forEach(function (product) {
                //     product.calculcateTax();
                // })
            }
        }

        set invoice2(value) {
            if (value) {
                this._invoice2 = new Invoice2(value, {
                    mode: 'show'
                });
                this.currency = this._invoice2.currency;
                this.currency_id = this._invoice2.currency_id;
                this.invoice2_id = this._invoice2.id;
                this.invoice2_code = this._invoice2.code;
                this.invoice2_date = this._invoice2._invoice_date;
                this.buy_contract2_id = this._invoice2.buy_contract2_id;
                this.buy_contract2_code = this._invoice2.buy_contract2_code;
                this.supplier_id = this.invoice2.supplier_id;
                this.supplier_name = this.invoice2.supplier_name;
                if (this.mode == 'create') {
                    this.calculateCustomDeclaration();
                    this.calculateProducts();
                }
            }

        }

        get invoice2() {
            return this._invoice2 || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new OrderImportRequestProduct(val, this));
        }

        get products() {
            return this._products || [];
        }

        get exchange_rate() {
            if (this.exchange_rate_dot) return !isUndefined(this._exchange_rate) ? this._exchange_rate
                .toLocaleString('en') + this.exchange_rate_dot : 0;
            return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') : 0;
        }

        set exchange_rate(value) {
            let match_dot = (value || '').match(/\.0*$/);
            this.exchange_rate_dot = match_dot ? match_dot[0] : null;
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        set costs(value) {
            this.foreign_costs_not_tax = (value || []).filter(val => val.type == 1 && !val.calculate_tax);
            this.foreign_costs = (value || []).filter(val => val.type == 1 && val.calculate_tax);
            this.inland_costs = (value || []).filter(val => val.type == 2);
        }

        get foreign_costs() {
            return this._foreign_costs || [];
        }

        set foreign_costs(value) {
            this._foreign_costs = (value || []).map(val => new ForeignImportCost(val, this));
        }

        set foreign_costs_not_tax(value) {
            this._foreign_costs_not_tax = (value || []).map(val => new ForeignImportCostNotTax(val, this));
        }

        get foreign_costs_not_tax() {
            return this._foreign_costs_not_tax || [];
        }


        get inland_costs() {
            return this._inland_costs || [];
        }

        set inland_costs(value) {
            this._inland_costs = (value || []).map(val => new InlandImportCost(val, this));
        }

        get sum_supplier_cost() {
            return this.invoice2?.sum_cost * (this._exchange_rate || 0);
        }

        get sum_foreign_cost_with_tax() {
            return this.foreign_costs.reduce((acc, cur) => {
                return acc + Number(cur.exchanged_value || 0);
            }, 0)
        }
        get sum_foreign_cost_not_tax() {
            return this.foreign_costs_not_tax.reduce((acc, cur) => {
                return acc + (cur.exchanged_value || 0);
            }, 0)
        }
        get sum_inland_cost() {
            return this.inland_costs.reduce((acc, cur) => {
                return acc + (cur._value_before_vat || 0);
            }, 0)
        }


        get total() {
            let amount = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount) || 0);
            }, 0);

            let amount_exchange = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_exchange) || 0);
            }, 0);

            let qty = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.qty) || 0);
            }, 0);

            let cost_supplier = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.cost_supplier) || 0);
            }, 0);

            let cost_foreign = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.cost_foreign) || 0);
            }, 0);

            let amount_for_tax_tmp = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_for_tax_tmp) || 0);
            }, 0);

            let amount_for_tax = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_for_tax) || 0);
            }, 0);

            let amount_import_tax = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_import_tax) || 0);
            }, 0);

            let amount_environment_tax = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_environment_tax) || 0);
            }, 0);

            let amount_anti_dumping_duty = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_anti_dumping_duty) || 0);
            }, 0);

            let amount_after_vat = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.amount_after_vat) || 0);
            }, 0);

            let vat_cost = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.vat_cost) || 0);
            }, 0);

            let foreign_cost_not_tax = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.foreign_cost_not_tax || 0));
            }, 0);

            let inland_cost = this.products
            .filter(product => product.val_customs_declaration === 2)
            .reduce((acc, cur) => {
                return acc + (Number(cur.inland_cost || 0));
            }, 0);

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
                vat_cost: vat_cost,
                foreign_cost_not_tax: foreign_cost_not_tax,
                inland_cost: inland_cost
            }
        }

        get submit_data() {
            return {
                is_import_direct: this.is_import_direct ? 1 : 0,
                invoice2_id: this.invoice2.id,
                declaration_date: this._declaration_date,
                warehouse_id: this.warehouse_id,
                currency_id: this.currency_id,
                note: this.note,
                exchange_rate: this._exchange_rate || 0,
                sum_supplier_cost: this.sum_supplier_cost,
                sum_inland_cost: this.sum_inland_cost,
                sum_foreign_cost_with_tax: this.sum_foreign_cost_with_tax,
                sum_foreign_cost_not_tax: this.sum_foreign_cost_not_tax,

                total: this.total,
                products: this.products.map(val => val.submit_data),
                foreign_costs: this.foreign_costs.map(val => val.submit_data),
                foreign_costs_not_tax: this.foreign_costs_not_tax.map(val => val.submit_data),
                inland_costs: this.inland_costs.map(val => val.submit_data),
                customs_declarations: (this.customs_declarations || []),
            }
        }

        calculateProducts() {
            let products = [];
            let self = this;
            if (this.invoice2.need_custom_declaration) {
                this.invoice2?.custom_declarations.forEach(function(val) {
                    let dataVal = val;
                    dataVal.products.forEach(function(p) {
                        p.val_customs_declaration = 2;
                    });
                    products = products.concat(dataVal.products);
                });

                this.invoice2.product_guarantees.forEach(function(cur) {
                    if (cur.customs_declaration === false) {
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
                            val_customs_declaration: 1,
                            details: [{
                                qty: cur.qty,
                                price: cur._price,
                            }]
                        });
                    }
                });
                this.invoice2.product_discrepancies.forEach(function(cur) {
                    if (cur.customs_declaration === false) {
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
                            val_customs_declaration: 1,
                            details: [{
                                qty: cur.qty,
                                price: cur._price,
                            }]
                        });
                    }
                });
                console.log(this.invoice2?.custom_declarations);
            } else {
                this.invoice2.promotions.forEach(function(cur) {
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
                        val_customs_declaration: 2,
                        details: [{
                            qty: cur.qty,
                            price: cur._price,
                        }]
                    });
                });
                this.invoice2.product_guarantees.forEach(function(cur) {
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
                        val_customs_declaration: 2,
                        details: [{
                            qty: cur.qty,
                            price: cur._price,
                        }]
                    });
                });
                this.invoice2.product_discrepancies.forEach(function(cur) {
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
                        val_customs_declaration: 2,
                        details: [{
                            qty: cur.qty,
                            price: cur._price,
                        }]
                    });
                });

            }
            this.products = products;
            console.log(this.products);

        }

        calculateCustomDeclaration() {
            if (this.invoice2) {
                this._declaration_date = this.invoice2?.custom_declaration_root?.date;
                this._exchange_rate = this.invoice2?.custom_declaration_root?.exchange_rate || 0;
                this.customs_declarations = this.invoice2?.custom_declarations.map(val => {
                    return {
                        declaration_number: val.numbers
                    };
                });
                this.foreign_costs = this.invoice2?.custom_declaration_root?.foreign_costs.map(val => {
                    return {
                        calculate_tax: 1,
                        cost_id: val.cost_id,
                        value: val.amount,
                        currency_id: val.currency_id,
                        currency: val.currency_name,
                        exchange_rate: val.exchange_rate,
                        supplier_id: val.supplier_id,
                        attachment: val.attachment
                    }
                });
            }
        }

        addDeclaration() {
            if (!this.customs_declarations) this.customs_declarations = [];
            this.customs_declarations.push({});
        }

        removeDeclaration(index) {
            this.customs_declarations.splice(index, 1);
        }

        addForeignCostNotTax() {
            if (!this._foreign_costs_not_tax) this._foreign_costs_not_tax = [];
            this._foreign_costs_not_tax.push(new ForeignImportCostNotTax({
                calculate_tax: 0
            }, this));

        }

        removeForeignCostNotTax(index) {
            this._foreign_costs_not_tax.splice(index, 1);
        }

        addInlandCost() {
            if (!this._inland_costs) this._inland_costs = [];
            this._inland_costs.push(new InlandImportCost({}, this));
        }

        removeInlandCost(index) {
            this._inland_costs.splice(index, 1);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }


    }
</script>
