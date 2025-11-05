@include('partials.classes.order.InlandProductArrivedNewProductDetail')
@include('partials.classes.order.InlandProductArrivedNewProduct')
@include('partials.classes.order.InlandProductArrivedNewPromotion')
<script>
    class InlandProductArrivedNew {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'expected_time'];
            this.scope = options.scope;
            this.mode = options.mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this._expected_time = form.expected_time;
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
            this._products = (value || []).map((val, index) => new InlandProductArrivedNewProduct({...val, index: index}, this));
        }

        get products() {
            return this._products || [];
        }


        get expected_time() {
            return dateGetter(this._expected_time);
        }

        set expected_time(value) {
            this._expected_time = dateSetter(value);
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new InlandProductArrivedNewPromotion(val, this));
        }

        get promotions() {
            return this._promotions || [];
        }

        get submit_data() {
            return {
                is_import_direct: this.is_import_direct ? 1 : 0,
                inland_buy_contract_new_id: this.inland_buy_contract_new_id,
                inland_buy_contract_new_code: this.inland_buy_contract_new_code,
                expected_time: this._expected_time,
                warehouse_id: this.warehouse_id,
                products: (this._products || []).map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
                note: this.note
            };
        }

        calculateProducts () {
            let products = [];
            this.contract.products.forEach(function (product) {
                product.details.forEach(function (detail) {
                    let exist = products.find(val => val.inland_buy_contract_new_product_id == product.id);
                    let contract_detail = {
                        inland_buy_contract_new_detail_id: detail.id,
                        order_request: detail.order_request,
                        inland_order_request_new_id: detail.order_request?.id,
                        customer_id: detail.customer_id,
                        customer_name: detail.customer_name,
                        customer: detail.customer,
                        qty: detail.qty,
                        contract_qty: detail.contract_qty,
                        price: detail.price,
                        type: detail.type,
                        request_note: detail.request_note,
                        date_needed: detail.date_needed,
                        note: detail.note,
                    }
                    if (exist) {
                        exist.details.push(contract_detail);
                    } else {
                        products.push({
                            inland_buy_contract_new_product_id: product.id,
                            product_id: product.product_id,
                            product_name: product.product_name,
                            product: product.product,
                            pi_number: product.pi_number,
                            pi_date: product.pi_date,
                            model_name: product.model_name,
                            model_id: product.model_id,
                            unit_id: product.unit_id,
                            unit_name: product.unit_name,
                            all_barcodes: product.all_barcodes,
                            details: [contract_detail]
                        })
                    }
                })
            })
            this.products = products;
        }


        calculatePromotions () {
            let self = this;
            self.promotions = this.contract.promotions;
        }



        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }


        inlandBuyContractNewModal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Hợp đồng mua hàng",
                ajax: {
                    url: "{!! route('inlandBuyContractNew.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.status = 1;
                        d.type = self.type == 'firm' ? 'arrived_firm' : 'arrived_free';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số hợp đồng/Đơn hàng NT"},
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
                self.addInlandBuyContractNew(obj);
            }).open();
        }

        addInlandBuyContractNew = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/inland_buy_contract_new/${obj.id}/getDataForProductArrived`,
                success: function(response) {
                    if (response.success) {
                        console.log(response);
                        self.contract = response.data.contract;
                        self.inland_buy_contract_new_id = self.contract?.id;
                        self.inland_buy_contract_new_code = self.contract?.code;
                        self.calculateProducts();
                        self.calculatePromotions();
                        if (!obj.alert) {
                            toastr.success('Thêm thành công');
                        }
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope);
        }

    }
</script>
