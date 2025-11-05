
@include('partials.classes.order.Invoice2')
@include('partials.classes.order.ProductArrivedNotifyProduct2')
<script>
    class ProductArrivedNotify2 {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at', 'expected_time'];
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.contracts = @json(\App\Model\Order\BuyContract2::getContractForSelect());
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
			this.warehouse_alls = @json(\App\Model\Warehouse\Warehouse::getForSelect());
            this.mode = options.mode;
            this.scope = options.scope;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            if (form.created_at) this._created_at = form.created_at;
            if (form.expected_time) this._expected_time = form.expected_time;
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get invoice2() {
            return this._invoice2;
        }

        set invoice2(value) {
            this._invoice2 = new Invoice2(value, {mode: 'show'});
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new ProductArrivedNotifyProduct2(val, this));
        }

        get products() {
            return this._products || [];
        }

        get qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0)
        }

        get submit_data() {
            return {
                is_import_direct: this.is_import_direct ? 1 : 0,
                warehouse_id: this.warehouse_id,
                invoice2_id: this.invoice2.id,
                invoice2_code: this.invoice2.code,
                expected_time: this._expected_time,
                buy_contract2_code: this.invoice2.buy_contract2_code,
                note: this.note,
                products: this.products.map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
                product_guarantees: this.product_guarantees.map(val => val.submit_data),
                product_discrepancies: this.product_discrepancies.map(val => val.submit_data)
            };
        }

        calculateProducts () {
            let self = this;
            let products = [];
            this.invoice2.products.forEach(function (product) {
                product.details.forEach(function (detail) {
                    let item_detail = {
                        customer_id: detail.customer_id,
                        customer: detail.customer,
                        customer_name: detail.customer_name,
                        order_request: detail.order_request,
                        order_request2_id: detail.order_request?.id,
                        request_note: detail.request_note,
                        date_needed: detail._date_needed,
                        type: detail.type,
                        qty: detail.qty,
                        invoice_detail2_id: detail.id
                    }
                    let exist = products.find(val => val.product_id == product.product_id && val.pi_number == product.pi_number);
                    if (exist) {
                        exist.details.push(item_detail);
                    } else {
                        products.push({
                            product_id: product.product_id,
                            product_name: product.product_name,
                            product: product.product,
                            unit_id: product.unit_id,
                            unit_name: product.unit_name,
                            pi_number: product.pi_number,
                            pi_date: product._pi_date,
                            model_id: product.model_id,
                            model_name: product.model_name,
                            all_barcodes: product.all_barcodes,
                            qty: product.qty,
                            invoice_product2_id: product.id,
                            details: [item_detail]
                        });
                    }
                })
            })
            self.products = products;
        }

        invoice2Modal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Phiếu báo hàng về",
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
                self.addInvoice2(obj);
            }).open();
        }

        addInvoice2 = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/invoice2/${obj.id}/getDataForArrivedNotify2`,
                success: function(response) {
                    if (response.success) {
                        self.invoice2 = response.data;

                        self.calculateProducts();
                        self.promotions = self.invoice2.promotions;
                        self.product_guarantees = self.invoice2.product_guarantees;
                        self.product_discrepancies = self.invoice2.product_discrepancies;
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
