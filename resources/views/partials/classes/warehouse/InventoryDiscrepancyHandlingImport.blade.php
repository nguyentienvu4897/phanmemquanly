<script>
    class InventoryDiscrepancyHandlingImport {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = [];
            this.no_clear = [
                'no_set', 'no_clear', 'scope', 'mode'
            ];
            // this.templates = {
			// 	en: @json(\App\Model\Common\ReportTemplate::find(20)).template,
			// 	vi: @json(\App\Model\Common\ReportTemplate::find(19)).template,
			// 	autorpo_en: @json(\App\Model\Common\ReportTemplate::find(88)).template
			// };
           this.templates2 = @json(\App\Model\Common\ReportTemplate::getSupplierTemplates());

           this.templates3 = @json(\App\Model\Common\ReportTemplate::getInsuranceTemplates());

            // this.templates2 = [];

            // this.templates3 = [];
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get lang2() {
            return this._lang2;
        }

        set lang2(value) {
            this._lang2 = value;
            if (this.templates2) {
                this.template_supplier = this.templates2.find(val => val.code == value)?.template;
                if (this.scope) this.scope.$applyAsync();
            }
        }

        get lang3() {
            return this._lang3;
        }

        set lang3(value) {
            this._lang3 = value;
            if (this.templates2) {
                this.template_insurance = this.templates3.find(val => val.code == value)?.template;
                if (this.scope) this.scope.$applyAsync();
            }
        }

        get note() {
            if (this._note == null && this.warehouse_import_request) return this.warehouse_import_request.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get product_import_request() {
            return this._product_import_request;
        }

        set product_import_request(value) {
            this._product_import_request = value;
            if (value.transition_type) this.transition_type = value.transition_type;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = value ? value.map(val => new InventoryDiscrepancyHandlingImportProduct(val, this)) : null;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get supplier_id() {
            return this._supplier_id || '';
        }

        get submit_data() {
            return {
                exc_shortage_warehouse_import_id: this.exc_shortage_warehouse_import_id,
                warehouse_import_id: this.warehouse_import_id,
                supplier_id: this.supplier_id,
                warehouse_import_code: this.warehouse_import_code,
                warehouse_import_request_id: this.warehouse_import_request_id,
                product_import_request_id: this.product_import_request_id,
                product_import_request_code: this.product_import_request_code,
                inland_buy_contract_new_id: this.inland_buy_contract_new_id ? this.inland_buy_contract_new_id : this.inland_buy_contract_new_id1,
                inland_buy_contract_new_code: this.inland_buy_contract_new_code ? this.inland_buy_contract_new_code : (this.inland_buy_contract_new_code1 || null),
                invoice2_id: this.invoice2_id,
                invoice2_code: this.invoice2_code,
                type: this.inland_buy_contract_new_id1 ? 1 : 0,
                note: this.note,
                template_supplier: this.template_supplier,
                template_supplier_id: this.lang2,
                lang2: this.lang2,
                template_insurance: this.template_insurance,
                template_insurance_id: this.lang3,
                lang3: this.lang3,
                insurance_company: this.insurance_company || null,
                insurance: this.insurance,
                products: this.products.map(val => val.submit_data),
            }
        }

        removeQuotation() {
            let self = this;
            swal({
                title: "Nếu bạn hủy phiếu nhập kho này, các thông tin đã nhập sẽ bị hủy!",
                text: "Bạn có chắc chắn muốn thực hiện?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    self.reset();
                }
            })
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').val('').trigger('change');
        }
    }
</script>
