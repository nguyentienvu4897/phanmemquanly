<script>
    class TargetDevelopProductDetail extends BaseChildClass {
        before (form) {
            this.can_cancel = false;
        }

        after (form) {
            this.quarter_1 = !!form.quarter_1;
            this.quarter_2 = !!form.quarter_2;
            this.quarter_3 = !!form.quarter_3;
            this.quarter_4 = !!form.quarter_4;
        }

        get min_revenue() {
            if (this._min_revenue_dot) return !isUndefined(this._min_revenue) ? this._min_revenue.toLocaleString('en') + this._min_revenue_dot : '';
            return !isUndefined(this._min_revenue) ? numberWithCommas(roundNumber(this._min_revenue, 2)) : 0;
        }

        set min_revenue(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._min_revenue_dot = match_dot ? match_dot[0] : null;
            this._min_revenue = roundNumber(parseNumberString(value), 2);
        }

        get qty() {
            if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
            return !isUndefined(this._qty) ? this._qty : 0;
        }

        set qty(value) {
            if (value < 0) value = 0;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.qty_dot = match_dot ? match_dot[0] : null;
            this._qty = value ? roundNumber(parseNumberString(value), 2) : 0;
        }

        get coefficient() {
            if (this.coefficient_dot) return !isUndefined(this._coefficient) ? this._coefficient + this.coefficient_dot : 0;
            return !isUndefined(this._coefficient) ? this._coefficient : 0;
        }

        set coefficient(value) {
            if (value < 0) value = 0;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.coefficient_dot = match_dot ? match_dot[0] : null;
            this._coefficient = value ? roundNumber(parseNumberString(value), 2) : 0;
        }

        cancel = (detail_id, quarter) => {
            let self = this;
            swal({
                title: "Hủy quý áp dụng",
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
                    sendRequest({
                        type: 'POST',
                        url: "/admin/target/product/" + detail_id + "/cancel",
                        data: {
                            quarter: quarter
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                self[`quarter_${quarter}`] = 0;
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                    }, self.parent.scope);
                }
            })
        }

        autoFill = (quarter, index) => {
            let self = this;
            if (index == 0) {
                this.parent.details.forEach(val => {
                    val[quarter] = self[quarter];
                });
            }
        }

        autoFillDepartment = (index) => {
            let self = this;
            if (index == 0) {
                this.parent.details.forEach(val => {
                    val.department_id = self.department_id;
                });
            }
        }

        autoFillCoefficient = (index) => {
            let self = this;
            if (index == 0) {
                this.parent.details.forEach(val => {
                    val.coefficient = self.coefficient;
                });
            }
        }


        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                min_revenue: this._min_revenue || 0,
                qty: this._qty || 0,
                coefficient: this._coefficient || 0,
                department_id: this.department_id,
                quarter_1: this.quarter_1 ? 1 : 0,
                quarter_2: this.quarter_2 ? 1 : 0,
                quarter_3: this.quarter_3 ? 1 : 0,
                quarter_4: this.quarter_4 ? 1 : 0,
            }
        }
    }
</script>
