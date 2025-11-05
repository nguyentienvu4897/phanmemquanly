<script>
    class PrepickTransfer2Detail extends BaseChildClass {
        before (form) {
            this.no_set = ['approve'];
        }
		after(form) {
            this.approve = form.approve;
		}

        get prepick_detail_name() {
            if (!this.prepick_detail || !this.prepick_detail.id) return '';
            return Number(this.prepick_detail.qty) + " - " +
                this.prepick_detail.customer.fullname + " - " +
                dateGetter(this.prepick_detail.expire_date);
        }

        get unit_name() {
			if (this.parent.mode == 'show' || this.parent.mode == 'edit') return this._unit_name;
            return this.product.units[0].name;
        }

		set unit_name(value) {
			this._unit_name = value;
		}

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            this._qty = value;
        }

		get approve() {
            return this._approve;
        }

        set approve(value) {
            this._approve = !!Number(value);
        }

        get prepick_detail() {
            return this._prepick_detail;
        }

        set prepick_detail(value) {
            this._prepick_detail = value;
        }

        get can_choose_prepick() {
            return this.product;
        }

        searchContractAll = function () {
            let self = this;
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.customer = self.parent.to_customer_id;
                        d.created_by = self.parent.to_employee_id;
                        d.product_id = self.product ? self.product.id : null || self.product_id;
                        d.type = 'can_prepick_product';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số đơn hàng/Hợp đồng"},
                    {data: 'created_at', title: "Ngày lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
                ]
            }, function(obj) {
                console.log(obj);
                self.contractable_id = obj.contractable_id;
                self.contractable_code = obj.code;
                self.contractable_type = obj.contractable_type;
                self.parent.scope.$apply();
                toastr.success('Thêm thành công!');
            }).open();
        }

        clearContract = function () {
            this.contractable_id = '';
            this.contractable_code = '';
            this.contractable_type = '';
        }

        get submit_data() {
            return {
                product_id: this.product ? this.product.id : null || this.product_id,
                qty: this._qty,
                from_prepick_detail_id: this.prepick_detail ? this.prepick_detail.id : null,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contractable_code: this.contractable_code
            }
        }

		get approve_submit_data() {
			return {
				id: this.id,
				approve: this.approve
			}
		}
    }
</script>
