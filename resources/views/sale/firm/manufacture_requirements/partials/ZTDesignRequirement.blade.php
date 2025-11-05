@include('sale.firm.design_requirements.partials.ZTArchListI')
@include('sale.firm.design_requirements.partials.ZTArchListII')
<script>
    class ZTDesignRequirement {
        constructor(object) {
            this.no_set = ['created_at'];
            this.no_clear = [
                'no_set', 'no_clear', 'scope'
            ];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (object.created_at) this._created_at = object.created_at;
            }
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get created_time() {
            if (!this._created_at) return moment().format('DD/MM/YYYY');
            return moment(this._created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

         /**
         * Xóa hợp đồng nguyên tắc
         */
        removeFirmContract() {
            let self = this;
            swal({
                title: "Nếu bạn hủy yêu cầu thiết kế này, các thông tin đã nhập sẽ bị hủy!",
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

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }


        get medicals() {
            return this._medicals || [];
        }

        set medicals(value) {
            this._medicals = [...new Set(value)];
        }

        get roars() {
            return this._roars || [];
        }

        set roars(value) {
            this._roars = [...new Set(value)];
        }

        get archListI() {
            return this._archListI || [];
        }

        set archListI(value) {
            this._archListI = (value || []).map(val => new ZTArchListI(val, this))
        }

        get archListII() {
            return this._archListII || [];
        }

        set archListII(value) {
            this._archListII = (value || []).map(val => new ZTArchListII(val, this))
        }

        get submit_data() {
            let data = {
                zt_principle_order_id: this.zt_principle_order_id,
                zt_principle_order_code: this.zt_principle_order_code,
                sales_employee_id: this.sales_employee_id,
                sales_employee_name: this.sales_employee_name,
                sales_employee_ctv_id: this.sales_employee_ctv_id,
                sales_employee_ctv_name: this.sales_employee_ctv_name,
                docter_name: this.docter_name,
                docter_phone: this.docter_phone,
                clinic_name: this.clinic_name,
                clinic_address: this.clinic_address,
                patient_name: this.patient_name,
                patient_gender: this.patient_gender,
                patient_mobile: this.patient_mobile,
                patient_address: this.patient_address,
                patient_birthday: this.patient_birthday,
                patient_order_date: this.patient_order_date,
                patient_delivery_date: this.patient_delivery_date,
                medicals: this.medicals || [],
                patient_note: this.patient_note,
                tooth_color_id: this.tooth_color_id,
                color_guide: this.color_guide,
                tooth_pulp_color_id: this.tooth_pulp_color_id,
                fake_gum_color_id: this.fake_gum_color_id,
                roars: this.roars || [],
                desired_dental: this.desired_dental,
                color_id: this.color_id,
                open_biting: this.open_biting,
                info_final_products: this.info_final_products,
                archListI: this.archListI.map(val => val.submit_data),
                archListII: this.archListII.map(val => val.submit_data),
                job_application_file: this.job_application_file,
                details: this.customers.map(val => val.submit_data)
            }
            data = jsonToFormData(data);
            return data;
        }
    }
</script>
