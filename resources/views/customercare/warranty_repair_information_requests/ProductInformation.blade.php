@include('customercare.warranty_repair_information_requests.ProductInformationProduct')
@include('customercare.warranty_repair_information_requests.ProductInformationService')

<script>
    class ProductInformation extends BaseChildClass {
        before(form) {
            this.no_set = ['total_sell_engineering_work', 'tp_discount', 'total_cost_after_discount', 'total_cost',
                'type_dos',
                'price_after_extra',
                'price_after_discount', 'amount_after_extra',
                'amount_after_discount', 'amount_discount'
            ];
            this.company = @json(auth()->user()->info->company);
            this.type = form.type;
            this.choose_product_items = [];
        }

        after(form) {
            if((this.parent.mode == 'create' || this.parent.mode == 'edit') && isUndefined(this.sale_percent)) {
                if(this.type != 'ncck' && this.type != 'new') {
                    this.sale_percent = this.company.old_customer_discount_percent;
                } else {
                    this.sale_percent = 0;
                }
            }
            if (this.parent.mode == 'create' && this.product_device_errors) {
                if(!this.discount_rate) this.discount_rate = this.product_device_errors.find(val => val.device_error_id == this.device_error_id).device_error.discount_rate;
            }
        }

        changeSerial () {
            let serial = this.serials.find(val => val.id == this.serial_id);
            this.serial = serial.serial;
        }


        set product_id(value) {
            this._product_id = value;
        }

        get product_id() {
            return this._product_id;
        }

        set product_name(value) {
            this._product_name = value;
        }

        get product_name() {
            return this._product_name;
        }

        set type(value) {
            this._type = value;
        }

        get type() {
            return this._type;
        }

        get type_text() {
            const TYPES = {
                'tp': 'Tân Phát',
                'tpc': 'Tân Phát CC',
                'ncck': 'Nhà cung cấp khác',
                'new': 'Nhà cung cấp khác'
            }
            return TYPES[this.type]
        }

        set device_error_name(value) {
            this._device_error_name = value;
        }

        get device_error_name() {
            return this._device_error_name;
        }

        set device_error_id(value) {
            this._device_error_id = value;
        }

        get device_error_id() {
            return this._device_error_id;
        }

        set serial(value) {
            this._serial = !isUndefined(value) ? value : '';
        }

        get serial() {
            return this._serial || '';
        }

        set serial_id(value) {
            this._serial_id = !isUndefined(value) ? value : '';
        }

        get serial_id() {
            return this._serial_id || '';
        }

        set add_serial(value) {
            this._add_serial = value;
        }

        get add_serial() {
            return this._add_serial || null;
        }

        set handover_acceptance_record_code(value) {
            this._handover_acceptance_record_code = value;
        }

        get handover_acceptance_record_code() {
            return this._handover_acceptance_record_code;
        }
        // giá vốn công
        set engineering_work(value) {
            this._engineering_work = value;
        }
        get engineering_work() {
            return this._engineering_work;
        }

        // giá bán công
        set sell_engineering_work(value) {
            this._sell_engineering_work = value;
        }
        get sell_engineering_work() {
            return this._sell_engineering_work;
        }

        set type_do(value) {
            this._type_do = value;
        }

        get type_do() {
            return this._type_do;
        }


        get engineering_work_qty() {
            return this._engineering_work_qty || 1;
        }

        set engineering_work_qty(value) {
            if (value < 1) value = 1;
            this._engineering_work_qty = value;
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get total_sell_engineering_work() {
            return this.engineering_work_qty * this.sell_engineering_work;
        }
        // chi phí được bảo hành
        get discount_cost() {
            return this._discount_cost ? this._discount_cost.toLocaleString('en') : 0;
        }
        set discount_cost(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._discount_cost = value;
        }
        // khách phải trả sau chi phí được bảo hành
        get total_cost() {
            return this.total_sell_engineering_work - (this._discount_cost || 0);
        }

        // tiền chiết khấu
        get tp_discount() {
            return this.sale_percent * this.amount_after_extra / 100;
        }
        // thành tiền sau gửi sau chiết khấu
        get total_cost_after_discount() {
            return this.amount_after_extra - (this.tp_discount || 0);
        }

        set product_items(value) {
            this._product_items = (Object.values(value) || []).map(val => new ProductInformationProduct(val, this));
        }

        get product_items() {
            return this._product_items || [];
        }

        set services(value) {
            this._services = (value || []).map(val => new ProductInformationService(val, this));
        }

        get services() {
            return this._services || [];
        }

        set choose_product_items(value) {
            this._choose_product_items = (value || []).map(val => new ProductInformationProduct(val, this));
        }

        get choose_product_items() {
            return this._choose_product_items || [];
        }

        set choose_services(value) {
            this._choose_services = (value || []).map(val => new ProductInformationService(val, this));
        }

        get choose_services() {
            return this._choose_services || [];
        }

        get total_service_cost() {
            return this.choose_services.reduce((acc, cur) => {
                return acc + (cur.total_sell_price || 0);
            }, 0);
        }

        get total_service_discount() {
            return this.choose_services.reduce((acc, cur) => {
                return acc + (cur.type_do == 'repair' || this._type_do == 'repair' ? cur.tp_discount : (cur._discount_cost || 0));
            }, 0);
        }

        get total_service_after_discount() {
            return this.choose_services.reduce((acc, cur) => {
                return acc + (cur.type_do == 'repair' || this._type_do == 'repair' ? cur.total_cost_after_discount : cur.total_cost);
            }, 0);
        }

        get total_product_cost() {
            return this.choose_product_items.reduce((acc, cur) => {
                return acc + (cur.total_sell_price || 0)
            }, 0);
        }

        get total_product_discount() {
            return this.choose_product_items.reduce((acc, cur) => {
                return acc + (cur.type_do == 'repair' || this._type_do == 'repair' ? cur.tp_discount : (cur._discount_cost || 0));
            }, 0);
        }

        get total_product_after_discount() {
            return this.choose_product_items.reduce((acc, cur) => {
                return acc + (cur.type_do == 'repair' || this._type_do == 'repair' ? cur.total_cost_after_discount : cur.total_cost);
            }, 0);
        }

        // chọn service
        chooseServices = () => {
            let self = this;
            new BaseSearchModal({
            title: "Dịch vụ sửa chữa",
            ajax: {
                url: "{!! route('cost.searchData') !!}",
                data: function (d, context) {
                    DatatableSearchModal.mergeSearch(d, context);
                    d.status = 1;
                    d.kind_of = 2;
                    d.revenue_calculation = 1;
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT", width: '50px', class: 'text-center'},
                {data: 'name', title: "Tên dịch vụ"},
                {data: 'discount', title: "% Định mức giảm giá"},
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên dịch vụ"},
            ]
        }, function(obj) {
            self.addService(obj);
            self.scope.$applyAsync();
        }).open();
        }


        addService = function(obj) {
            let self = this;
            let used = self.choose_services.find(val => val.id == obj.id);
            if (used) {
                toastr.warning('Đã tồn tại');
                self.scope.$applyAsync();
            } else {
                if (!this._choose_services) this._choose_services = [];
                obj.type = 2;
                this._choose_services.push(new ProductInformationService(obj, this));
                toastr.success('Thêm dịch vụ thành công');
            }
        };
        //end chọn service

        removeService = (index) => {
            this._choose_services.splice(index, 1);
        }

        removeProduct = (index) => {
            this.choose_product_items.splice(index, 1);
        }


        // phần này trên hợp đồng

        // Doanh số vượt trội
        set price_extra(value) {
            this._price_extra = value ? parseNumberString(value) : 0;
        }

        get price_extra() {
            return this._price_extra ? this._price_extra.toLocaleString('en') : 0;
        }

        // đơn giá sau gửi
        get price_after_extra() {
            return Number(this.sell_engineering_work) +
                (this.engineering_work_qty ? (Number(this._price_extra || 0) / this.engineering_work_qty) : 0);
        }

        // đơn giá sau gửi sau giảm
        get price_after_discount() {
            if(this.type_do == 'repair') {
                return this.price_after_extra - (this.price_after_extra * this.sale_percent / 100);
            } else {
                return this.price_after_extra - (Number(this._discount_cost || 0) / this.engineering_work_qty);
            }
        }

        // tổng thành tiền sau gui
        get amount_after_extra() {
            return this.price_after_extra * this.engineering_work_qty;
        }

        // tổng thành tiền sau chiêt khấu
        get amount_after_discount() {
            return this.price_after_discount * this.engineering_work_qty;
        }

        // tổng chiết khấu
        get amount_discount() {
            return (this.amount_after_extra || 0) - (this.amount_after_discount || 0);
        }
        // tổng thành tiền chi phí dịch vụ sau gửi
        get total_service_cost_after_extra() {
            return this.choose_services.reduce((acc, cur) => {
                return acc + (cur.amount_after_extra || 0);
            }, 0);
        }

        // tổng thành tiền chi phí dịch vụ sau chiết khấu
        get total_service_cost_after_discount() {
            return this.choose_services.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0);
        }
        // tổng thành tiền chiết khấu dịch vụ
        get total_service_cost_discount() {
            return (this.total_service_cost_after_extra || 0) - (this.total_service_cost_after_discount || 0)
        }

        // tổng thành tiền chi phí dịch vụ sau gửi
        get total_product_cost_after_extra() {
            return this.choose_product_items.reduce((acc, cur) => {
                return acc + (cur.amount_after_extra || 0);
            }, 0);
        }

        // tổng thành tiền chi phí dịch vụ sau chiết khấu
        get total_product_cost_after_discount() {
            return this.choose_product_items.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0);
        }
        // tổng thành tiền chiết khấu dịch vụ
        get total_product_cost_discount() {
            return (this.total_product_cost_after_extra || 0) - (this.total_product_cost_after_discount || 0)
        }

        // tổng Doanh số vượt trội
        get price_extra_amount() {
            return this.choose_services.reduce((acc, cur) => {
                return acc + (cur._price_extra || 0);
            }, 0) + this.choose_product_items.reduce((acc, cur) => {
                return acc + (cur._price_extra || 0);
            }, 0);
        }

        get submit_data() {
            return {
                product_name: this.product_name,
                product_no_sale_name: this.product_no_sale_name,
                product_id: this.product_id,
                type: this.type,
                device_error_name: this.device_error_name,
                device_error_id: this.device_error_id,
                serial: this.serial,
                serial_old: this.serial,
                serials: this.serials,
                serial_id: this.serial_id,
                add_serial: this.add_serial,
                supplier_id: this.supplier_id,
                handover_acceptance_record_code: this.handover_acceptance_record_code,
                sell_engineering_work: this.sell_engineering_work,
                engineering_work: this.engineering_work,
                engineering_work_qty: this.engineering_work_qty,
                total_sell_engineering_work: this.total_sell_engineering_work,
                discount_cost: this.type_do == 'repair' ? this.tp_discount : (this._discount_cost || 0),
                total_cost: this.type_do == 'repair' ? this.total_cost_after_discount : this.total_cost,

                // phân này trên hợp đồng
                price_extra: this._price_extra || 0,
                price_after_extra: this.price_after_extra,
                price_after_discount: this.price_after_discount,
                amount_after_extra: this.amount_after_extra,
                amount_after_discount: this.amount_after_discount,
                discount_rate: this.discount_rate,

                amount_discount: this.amount_discount,
                sale_percent: this.type_do == 'repair' ? this.sale_percent : 0,
                device_error_old: this.device_error_old,

                services: this.type_do == 'repair' ? this.choose_services.map(choose_service => choose_service
                    .submit_data_repair) : this.choose_services.map(choose_service => choose_service
                    .submit_data),
                products: this.type_do == 'repair' ? this.choose_product_items.map(choose_product_item =>
                    choose_product_item.submit_data_repair) : this.choose_product_items.map(
                    choose_product_item => choose_product_item.submit_data),


            }
        }
    }
</script>
