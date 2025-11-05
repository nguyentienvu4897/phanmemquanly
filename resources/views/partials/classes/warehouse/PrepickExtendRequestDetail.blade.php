<script>
    class PrepickExtendRequestDetail {
        constructor(object, parent) {
			this.no_set = ['new_expire_date'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (this.parent.mode == "edit") {
                    this.qty = this.detail.qty;
                    this.expire_date = this.detail.expire_date;
                }
            }
            if (object.new_expire_date) this._new_expire_date = object.new_expire_date;
            this.need_extend = this.need_extend != null ? !!this.need_extend : false;
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
            if (!this._extend_qty) this._extend_qty = this.qty / this.unit_coefficient;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            this._qty = value;
        }

        get extend_qty() {
            return this._extend_qty || 0;
        }

        set extend_qty(value) {
            value = Number(value);
            this._extend_qty = value;
        }

        get new_expire_date() {
            if (!this._new_expire_date) return '';
            return moment(this._new_expire_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set new_expire_date(value) {
            if (!value) return this._new_expire_date = null;
            this._new_expire_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        set unit(value) {
            this._unit = value;
        }

        get unit_coefficient() {
            if (this.unit) return this.unit.unit_coefficient;
            return this._unit_coefficient || 1;
        }

        set unit_coefficient(value) {
            this._unit_coefficient = value;
        }

        get prepick_qty() {
            return this.qty / this.unit_coefficient;
        }

        get is_valid() {
            return !this.need_extend || this.extend_qty <= this.prepick_qty;
        }

        chooseDate = function(value){
            let products = this.parent.products;
            for (let index = 0; index < products.length; index++) {
                const item = products[index];
                if (!item._new_expire_date) {
                    item._new_expire_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
                }
            }
        }

        chooseDateForApprove = function(value, index){
            if (index == 0) {
                let products = this.parent.products;
                for (let index = 0; index < products.length; index++) {
                    const item = products[index];
                    item._new_expire_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
                }
            }
        }

        searchContractAll = function () {

            let self = this;
            new BaseSearchModal({
                title: "Đơn hàng/Hợp đồng",
                ajax: {
                    url: "{!! route('searchAllContract') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.product_id = self.product_id;
                        d.customer_id = self.customer_id;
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
                // self.checkContract(obj);
                self.contractable_id = obj.contractable_id;
                self.contractable_code = obj.code;
                self.contractable_type = obj.contractable_type;
                self.parent.scope.$apply();
                toastr.success('Thêm thành công');
            }).open();
        }

        // checkContract = (obj) => {
        //     let self = this, url;
        //     url = `/admin/sale/firm-contracts/${obj.id}/checkDataPrepick?product_id=${self.product_id}&contractable_type=${self.contractable_type}`;
        //     sendRequest({
        //         type: 'GET',
        //         url,
        //         success: function(response) {
        //             if (response.success) {
        //                 self.contractable_id = obj.contractable_id;
        //                 self.contractable_code = obj.code;
        //                 self.contractable_type = obj.contractable_type;
        //                 toastr.success('Thêm thành công');
        //             } else {
        //                 toastr.warning(response.message);
        //             }
        //         }
        //     }, self.parent.scope);
        // };


        clearContract = function () {
            this.contractable_id = '';
            this.contractable_code = '';
            this.contractable_type = '';
        }

        get submit_data() {
            return {
                need_extend: this.need_extend,
                prepick_detail_id: this.prepick_detail_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                extend_qty: this.extend_qty,
                new_expire_date: this._new_expire_date,
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contractable_code: this.contractable_code
            }
        }
    }
</script>
