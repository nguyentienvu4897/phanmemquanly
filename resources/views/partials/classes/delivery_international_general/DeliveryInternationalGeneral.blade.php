<script>
    class DeliveryInternationalGeneral {

        constructor(form, options = {mode: 'edit', scope}) {
			this.no_set = ['created_at'];
            this.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
            this.ports = @json(App\Model\Order\Port::getForSelect());
            this.supliers = [];
            this.methods = SHIPPING_METHODS;
            this.scope = options.scope;
            this.mode = options.mode;
            this.no_set = [];
            this.active_tab = 0;
            this.active_group = 0;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.invoice2_id) {
                        this.addInvoice2(form.invoice2_id);
                } else if(form.buy_contract2_id) {
                    this.addBuyContract2(form.buy_contract2_id);
                }
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get date_deadline() {
            if (!this._date_deadline) return moment().format("DD/MM/YYYY");
            return moment(this._date_deadline, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_deadline(value) {
            if (!value) return this._date_deadline = null;
            this._date_deadline = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get cont() {
            return this._cont || [];
        }

        set supliers(value) {
            this._supliers = value;
        }

        get supliers() {
            return this._supliers || [];
        }

        set department_approver_comment(value) {
            this._department_approver_comment = value;
        }

        get department_approver_comment() {
            return this._department_approver_comment || '';
        }

        set approver_comment(value) {
            this._approver_comment = value;
        }

        get approver_comment() {
            return this._approver_comment || '';
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get supplier_id() {
            return this._supplier_id || '';
        }

        set cont(value) {
            this._cont = value;
        }

        get separate() {
            return this._separate || [];
        }

        set separate(value) {
            this._separate = value;
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new DeliveryInternationalGeneralTab(val, this))
        }

        addTab() {
            if (!this._tabs) this._tabs = [];
            if (!this._cont) this._cont = [];
            if (!this._separate) this._separate = [];
            this._tabs.push(new DeliveryInternationalGeneralTab({cont_nation: this.cont, cont: this.cont, separate: this.separate, separate_port: this.separate}, this));
            this.active_tab = this.tabs.length - 1;
        }

        removeTab(index) {
            this._tabs.splice(index, 1);
            this.supliers.splice(index, 1);
            if (index > 0) this.active_tab -= 1;
            else this.active_tab = 0;
        }

        addCont = () => {
            if (!this._cont) this._cont = [];
            this._cont.push(new DeliveryInternationalRequestCont({}, this));
        }

        addSeparate = () => {
            if (!this._separate) this._separate = [];
            this._separate.push(new DeliveryInternationalRequestDetail({}, this));
        }

        removeCont = (index) => {
            this._cont.splice(index, 1);
        }

        removeSeparate = (index) => {
            this._separate.splice(index, 1);
        }

        clearDataObject = () => {
            this.invoice_code = '';
            this.start_port_id = '';
            this.end_port_id = '';
            this.delivery_time = '';
            this.pickup_address = '';
            this.method = '';
            this.date_deadline = '';
            this.note = '';
        }

        invoice2Modal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Invoice",
                ajax: {
                    url: "{!! route('invoice2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d._type = 'arrived';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số Invoice"},
                    {data: 'created_by', title: "Người lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số Invoice"},
                    {data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                ]
            },
            function(obj) {
                self.addInvoice2(obj.id);
            }).open();
        }

        addInvoice2 = (id) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/invoice2/${id}/getDataForArrivedNotify3`,
                success: function(response) {
                    if (response.success) {
                        self.invoice2 = response.data;
                        self.invoice2_id = self.invoice2?.id;
                        self.invoice2_code = self.invoice2?.code;
                        self.buy_contract2_id = self.invoice2?.buy_contract2_id;
                        self.buy_contract2_code = self.invoice2?.buy_contract2_code;
                        self.start_port_id = self.invoice2?.start_port_id;
                        self.end_port_id = self.invoice2?.end_port_id;
                        self.addConditionInvoice2();
                        self.addAddressInvoice2();
                        self.start_ports = self.ports.filter(val => self.start_port_id == val.id);
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope);
        }

        addAddressInvoice2 () {
            let addresses = [];
            this.address = this.invoice2?.address;
            addresses.push({address: this.address});
            this.addresses = addresses;
        }

        addConditionInvoice2 () {
            let condition_ids = [];
            this.delivery_condition_id = this.invoice2.delivery_condition_id;
            condition_ids.push(this.invoice2.delivery_condition_id);
            this.delivery_conditions =  this.delivery_conditions = this.conditions.filter(val => arrayInclude(condition_ids, val.id));
        }

        buyContract2Modal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Hợp đồng mua hàng",
                ajax: {
                    url: "{!! route('buyContract2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.status = 1;
                        d.type = 1;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng"},
                    {data: 'created_by', title: "Người lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                ]
            },
            function(obj) {
                self.addBuyContract2(obj.id);
            }).open();
        }

        addBuyContract2 = (id) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/buy_contract2/${id}/getDataInforForInvoice`,
                async: false,
                success: function(response) {
                    if (response.success) {
                        self.contract = response.data.contract;
                        self.annex_additions = response.data.annex_additions;
                        self.buy_contract2_id = self.contract?.id;
                        self.buy_contract2_code = self.contract?.code;
                        self.calculateCosts();
                        self.calculateConditionDelivery();
                        self.calculateAddress();
                        self.calculateStartPort();
                        self.calculateMethod();
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope);
        }

        calculateMethod () {
            let shipping_methods = [];
            this.contract.shippings.forEach(function (shipping) {
                shipping_methods.push(shipping.method);
            })
            this.shipping_methods = this.methods.filter(val => arrayInclude(shipping_methods, val.id));
            if (this.shipping_methods && this.shipping_methods.length == 1) {
                this.method = this.shipping_methods[0].id;
            }
        }

        calculateCosts () {
            let costs = [];
            this.contract.costs.forEach(function (cost) {
                costs.push({
                    name: cost.name,
                    cost_id: cost.cost_id,
                    value: cost.value_after_discount,
                    annex_addition_json: []
                })
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.costs.forEach(function (cost) {
                    let exist = costs.find(val => val.cost_id == cost.cost_id);
                    let annex_addition_item = {code: annex_addition.code, value: cost.value_after_discount};
                    if (exist) {
                        exist.value += cost.value_after_discount,
                        exist.annex_addition_json.push(annex_addition_item);
                    } else {
                        costs.push({
                            ...cost, annex_addition_json: [annex_addition_item]
                        })
                    }
                })
            });
            this.costs = costs;
        }

        calculateConditionDelivery () {
            let condition_ids = [];
            this.contract.shippings.forEach(function (shipping) {
                condition_ids.push(shipping.condition_id);
            })
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.shippings.forEach(function (shipping) {
                    condition_ids.push(shipping.condition_id);
                })
            })
            this.delivery_conditions = this.conditions.filter(val => arrayInclude(condition_ids, val.id));

            if (this.delivery_conditions && this.delivery_conditions.length == 1) {
                this.delivery_condition_id = this.delivery_conditions[0].id;
            }
        }

        calculateAddress () {
            let addresses = [];
            this.contract.shippings.forEach(function (shipping) {
                let exist = addresses.find(val => val.address == shipping.address);
                if (!exist) {
                    addresses.push({
                        address: shipping.address
                    });
                }
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.shippings.forEach(function (shipping) {
                    let exist = addresses.find(val => val.address == shipping.address);
                    if (!exist) {
                        addresses.push({
                            address: shipping.address
                        });
                    }
                })
            });

            this.addresses = addresses;

            if (addresses && addresses.length == 1) {
                this.address = addresses[0].address;
            }
        }

        calculateStartPort () {
            let start_port_ids = [];
            this.contract.shippings.forEach((shipping) => {
                start_port_ids.push(shipping.start_port_id);
            });
            this.annex_additions.forEach(function (annex_addition) {
                annex_addition.shippings.forEach(function (shipping) {
                    start_port_ids.push(shipping.start_port_id);
                })
            })
            this.start_ports = this.ports.filter(val => arrayInclude(start_port_ids, val.id));
            if (this.start_ports && this.start_ports.length == 1) {
                this.start_port_id = this.start_ports[0].id;
            }
        }

        get submit_data() {
            return {
                code: this.code,
                id: this.id || '',
                shipping_quote_id: this.shipping_quote_id || '',
                summary_shipping_prices_id: this.summary_shipping_prices_id,
                summary_shipping_supplier_prices_id: this.summary_shipping_supplier_prices_id,
                supplier_id: this.supplier_id,
                currency_id: this.currency_id,
                buy_contract2_id: this.buy_contract2_id,
                invoice2_id:  this.invoice2_id,
                start_port_id:  this.start_port_id,
                end_port_id:  this.end_port_id,
                delivery_time:  this.delivery_time,
                delivery_condition_id:  this.delivery_condition_id,
                address:  this.address,
                order_shipping_id: this.method,
                order_shipping_id: this.method,
                date_deadline: moment(this.date_deadline, "DD/MM/YYYY").format("YYYY-MM-DD"),
                note: this.note,
                tabs: this.tabs.map(val => val.submit_data),
            }
        }

    }
</script>
