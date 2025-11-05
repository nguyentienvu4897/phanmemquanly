<script>
    class RootOrderRequestProduct {
        constructor(product, parent) {
            this.parent = parent;
            this.no_set = ['unit_coefficient'];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                if (!this.unit_id) this.unit_id = this.units[0].unit_id;
            }
            if (!this.type_order_request) {
                this.type_order_request = '';
            }
            if (!this.notification_orderable_id) {
                this.notification_orderable_id = '';
            }
            if (!this._customers) this._customers = [new RootOrderRequestProductDetail({}, this)];
            if (!this._root_customers) this._root_customers = [new RootOrderRequestProductDetail({}, this)];
            if (this.parent.status == 3) this.order_company_qty = this.order_company_request_qty;
            this.order_company = !!product.order_company;
        }

        addCustomer() {
            if (!this._customers) this._customers = [];
            this._customers.push(new RootOrderRequestProductDetail({}, this));
        }

        set customers(value) {
            this._customers = (value || []).map(val => new RootOrderRequestProductDetail(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        set root_customers(value) {
            this._root_customers = (value || []).map(val => new RootOrderRequestProductDetail(val, this));
        }

        get root_customers() {
            return this._root_customers || [];
        }

        get sum_request_qty() {
            return this.customers.reduce((acc, cur) => {
                return acc + Number(cur.request_qty || 0);
            }, 0) + (this.order_company_request_qty || 0);
        }

        get sum_qty() {
            return this.customers.reduce((acc, cur) => {
                return acc + Number(cur.qty || 0);
            }, 0) + (this.order_company_qty || 0);
        }

        get sum_root_request_qty() {
            return this.root_customers.reduce((acc, cur) => {
                return acc + Number(cur.root_request_qty || 0);
            }, 0) + (this.root_order_company_request_qty || 0);
        }

        get order_company_qty() {
            return this._order_company_qty || 0;
        }

        set order_company_qty(value) {
            if (value > this._order_company_request_qty) value = this._order_company_request_qty;
            this._order_company_qty = Number(value);
        }

        set order_company_request_qty(value) {
            this._order_company_request_qty = Number(value);
        }

        get order_company_request_qty() {
            return this._order_company_request_qty || 0;
        }

        get in_stock() {
            return this._in_stock;
        }

        set in_stock(value) {
            this._in_stock = Number(value);
        }

        get in_warehouse() {
            return this._in_warehouse;
        }

        set in_warehouse(value) {
            this._in_warehouse = Number(value);
        }

        get min_buy_qty() {
            return this._min_buy_qty;
        }

        set min_buy_qty(value) {
            this._min_buy_qty = Number(value || 0);
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get display_in_stock() {
            return roundDown((this.in_stock || 0) / this.unit_coefficient);
        }

        get display_in_warehouse() {
            return roundDown((this.in_warehouse || 0) / this.unit_coefficient);
        }

        get display_min_buy_qty() {
            return roundDown((this.min_buy_qty || 0) / this.unit_coefficient);
        }

        get display_stock_incoming() {
            return roundDown(this.stock_incoming_pi + this.stock_incoming_contract + this.stock_incoming_invoice + this.stock_incoming_product_arrived_notify + this.stock_incoming_warehouse);
        }

        set price(value) {
            this._price = Number(value);
        }

        get price() {
            if (this.parent.mode == 'show') return this._price;
            if (!this.unit || !this.unit.prices) return 0;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            return (price_type.price || 0);
        }

        get rowspan() {
            if ((this.parent.status != 4 && this.parent.mode == 'show') || this.parent.mode != 'show') {
                return this.customers.length + 2;
            }
            return this.customers.length + 1 + (this.order_company_request_qty != 0 ? 1 : 0);
        }

        get root_rowspan() {
            if ((this.parent.status != 4 && this.parent.mode == 'show') || this.parent.mode != 'show') {
                return this.customers.length + 2;
            }
            return this.root_customers.length + 1 + (this.order_company_request_qty != 0 ? 1 : 0);
        }

        get is_same_manufacture() {
            return this.manufacture_id == this.parent.manufacture_id;
        }

        clearOrderNotification = () => {
            this.notification_orderable_id = '';
        }

        autoFillTypeRequest = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.products.forEach(function (product, index) {
                    if (index == productIndex) return;
                    product.type_order_request = self.type_order_request;
                })
            }
        }

        autoFillNotification = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.products.forEach(function (product, index) {
                    if (index == productIndex) return;
                    if (self.type_order_request != product.type_order_request) return;
                    product.notification_orderable_id = self.notification_orderable_id;
                    console.log(index);
                    $('.select-order-notify'+index).val(self.notification_orderable_id).select2();

                })
            }
        }



        get submit_data() {
            return {
                order_company: this.order_company ? 1 : 0,
                order_company_request_qty: this.order_company ? this.order_company_request_qty : 0,
                product_id: this.product_id,
                unit_id: this.unit_id,
                price: this.price,
                note: this.note,
                details: this.customers.map(val => val.submit_data)
            }
        }

        get approve_submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                type_order_request: this.type_order_request,
                notification_orderable_id: this.notification_orderable_id,
                comment: this.comment,
                is_split: this.is_split,
                splited: JSON.stringify(this.splited || null),
                order_company: this.order_company ? 1 : 0,
                order_company_qty: this.order_company_qty || 0,
                order_company_request_qty: this.order_company_request_qty || 0,
                stock_entry_flowable_id: this.stock_entry_flowable_id,
                stock_entry_flowable_type: this.stock_entry_flowable_type,
                stock_entry_flowable_code: this.stock_entry_flowable_code,
                type_object: this.type_object,
                sum_qty: this.sum_qty || 0,
                details: this.customers.map(val => val.submit_data)
            }
        }

        removeCustomer(index) {
            let self = this;
            if (this.customers[index].apply_all) {
                this.parent.products.forEach(function (product) {
                    if (product != self) {
                        product.customers.forEach(function (customer, indexC) {
                            if (customer.customer_id != self.customers[index].customer_id) {
                                product.customers.splice(indexC, 1);
                            }
                        });
                    }
                })
            } else {
                if (this.customers[index].customer_copy_id) {
                    // tìm khách hàng gốc để bỏ check
                    let objIndex = this.parent.products[0]?.customers.findIndex(val => val.customer_id == this.customers[index].customer_copy_id);
                    let customer = objIndex != -1 ? this.parent.products[0]?.customers[objIndex] : null;
                    if (customer && customer.apply_all) {
                        customer.apply_all = false;
                    }
                }
            }
            this.customers.splice(index, 1);
        }

        showOrderCompany = () => {
            let self = this;
            new BaseSearchModal({
                title: "Danh sách luồng nhập tồn",
                ajax: {
                    url: "{!! route('rootOrderRequest.getListOrderCompany') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.product_id = self.product_id;
                        d.qty = self.sum_qty;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code_link', orderable: false, title: "Mã phiếu"},
                    {data: 'type_object_name', orderable: false, title: "Loại"},
                    {data: 'created_at', title: "Ngày tạo"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                ]
            },
            function(obj) {
                if (obj.type_object == 'buy_contract2' && obj.status == 3) {
                    toastr.error('Bạn không thể chọn hợp đồng ở trạng thái "Đang tạo"!');
                    return;
                }
                self.stock_entry_flowable_type = obj.type_object;
                self.stock_entry_flowable_type_name = obj.type_object_name;
                self.stock_entry_flowable_id = obj.id;
                self.stock_entry_flowable_code_link = obj.code_link;
                self.stock_entry_flowable_code = obj.code;
                self.parent.scope.$applyAsync();
                toastr.success('Thêm thành công!');
            }).open();
        }

    }
</script>
