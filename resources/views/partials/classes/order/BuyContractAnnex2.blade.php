
<script>
    class BuyContractAnnex2 {
        constructor(form, scope = null) {
			this.no_set = ['created_at', 'total_decrease', 'contract_value_after_annex'];
            this.scope = scope;
            if (form) {
                this.supplier = form.supplier;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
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

        set products(value) {
            this._products = (value || []).map((val, index) => new BuyContractAnnexProduct2({...val, index: index}, this));
        }

        get products() {
            return this._products || [];
        }

        get total_decrease () {
            return (this._products || []).reduce((acc, cur) => {
                return acc + (cur.total_decrease || 0);
            }, 0);
        }

        get contract_value_after_annex() {
            return (this.contract_value_before_annex || 0) - (this.total_decrease || 0);
        }

        get submit_data() {
            return {
                code: this.code,
                buy_contract2_id: this.buy_contract2_id || null,
                buy_contract2_code: this.buy_contract2_code || null,
                total_decrease: this.total_decrease,
                contract_value_before_annex: this.contract_value_before_annex,
                contract_value_after_annex: this.contract_value_after_annex,
                products: this.products.map(val => val.submit_data),
            };
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            let item = this._products.find(val => val.product_id == product.product_id);
            if (!item) this._products.push(new BuyContractAnnexProduct2(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        buyContract2Search = () => {
            let self = this;
            new BaseSearchModal({
                title: "Hợp đồng mua hàng",
                ajax: {
                    url: "{!! route('buyContract2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = 1;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng"},
                    {data: 'created_at', title: "Ngày tạo"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                ]
            },
            function(obj) {
                self.addBuyContract2(obj);
            }).open();
        }

        addBuyContract2 = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/buy_contract2/${obj.id}/getData`,
                success: function(response) {
                    if (response.success) {
                        console.log(response.data);
                        self.buy_contract2_id = response.data.id;
                        self.buy_contract2_code = response.data.code;
                        self.contract = response.data;
                        self.code = self.buy_contract2_code + '-' + 'PL';
                        self.vat_percent = response.data.vat_percent;
                        self.contract_value_before_annex = response.data.payed_cost;
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.scope);
        }


    }
</script>
