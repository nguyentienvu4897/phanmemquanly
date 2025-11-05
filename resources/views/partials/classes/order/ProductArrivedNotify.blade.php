<script>
    class ProductArrivedNotify {
        constructor(form, type, options = {mode: 'edit'}) {
        	this.no_set = ['created_at', 'total_cost', 'vat_cost', 'payed_cost', 'type', 'expected_time'];
            this.type = type;
            this.scope = options.scope;
            this.mode = options.mode;
            this.warehouses = form.warehouses;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._expected_time = form.expected_time;
                this.inland_buy_contract_code = form.code;
                this._warehouse_id = form.warehouse_id;
            }
            if (form.created_at) this._created_at = form.created_at;
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get is_import_direct() {
            return this._is_import_direct;
        }

        set is_import_direct(value) {
            this._warehouse_id = false;
            this._is_import_direct = !!value;
        }

        get expand() {
            return this._expand;
        }

        set expand(value) {
            this._expand = !!value;
        }

        get expected_time() {
            return dateGetter(this._expected_time);
        }

        set expected_time(value) {
            this._expected_time = dateSetter(value);
        }

        get _currency() {
            return this.type == 1 ? this.currency : 'VNĐ';
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            this._warehouse_id = value;
            if (!this.warehouses) return;
            let warehouse = this.warehouses.find(val => val.id == this._warehouse_id);
            if (warehouse) this.receiver = warehouse.stocker;
            else this.receiver = {};
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new ProductArrivedNotifyProduct({...val, index: index}, this));
        }

        get products() {
            return this._products || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new InlandProductArrivedPromotion(val, this));
        }

        get promotions() {
            return this._promotions || [];
        }

        get qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0)
        }

        get total_cost() {
            return this.products.reduce((acc, cur) => {
                if (cur.arrived) acc += cur.total_amount;
                return acc;
            }, 0);
        }

        get vat_percent() {
            return this._vat_percent;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value);
        }

        get vat_cost() {
            return roundNumber(this.total_cost * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.total_cost + this.vat_cost, 0);
        }

        inlandBuyContractModal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Hợp đồng mua hàng ngoài",
                ajax: {
                    url: "{!! route('inlandBuyContract.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.status = 1;
                        d.type = self.type == 'index';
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
                self.addInlandBuyContract(obj);
            }).open();
        }

        addInlandBuyContract = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/inland_buy_contracts/${obj.id}/getDataForProductArrived`,
                success: function(response) {
                    if (response.success) {
                        if (response.data.contract) {
                            self.type = 2;
                            self.parent = response.data.contract;
                            self.contract = response.data.contract;
                            self.inland_buy_contract_code = self.parent?.code;
                            self.calculateProducts(self.parent.products);
                            self.calculatePromotions();
                        }
                        toastr.success('Thêm thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope);
        }

        calculatePromotions () {
            let self = this;
            self.promotions = this.contract.promotions;
        }

        calculateProducts(value) {
            let self = this;
            self.products = this.contract.products;
            self.products.forEach(val => {
                val.arrived = true;
            })
        }

        calculatePromotions () {
            let self = this;
            self.promotions = this.contract.promotions;
        }

        get submit_data() {
            return {
                type: this.type,
                buy_contract_id: this.type == 1 ? (this.parent ? this.parent.id : null) : null,
                inland_buy_contract_id: this.type == 2 ? (this.parent ? this.parent.id : null) : null,
                warehouse_id: this.warehouse_id,
                receiver_id: this.receiver ? this.receiver.id : null,
                products: (this._products || []).map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
                expected_time: this._expected_time || null,
                note: this.note_arrived,
                total_cost: this.total_cost,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                is_import_direct: this.is_import_direct || false,
            };
        }
    }
</script>
