<script>
class HandOverWorkDetail extends BaseChildClass {
    before(form) {
        this.no_set = [];
        this._employees = [];
    }

    after(form) {
        if (this._employees.length == 0) {
            this._employees.push(new HandOverWorkDetailEmployee({}, this));
        }
    }

    addDetail = (obj) => {
        this.contractable_id = obj.contractable_id;
        this.contractable_type = obj.contractable_type
        this.contractable_code = obj.code
        this.objectable_id = obj.objectable_id
        this.objectable_type = obj.objectable_type
        this.objectable_code = obj.objectable_code
        this.objectable_name = obj.objectable_name
        this.parent.scope.$applyAsync();
    }

    showModalChooseContract = (type = 1) => {
        let self = this;

        let search_columns = [
            {data: 'code', search_type: "text", placeholder: "Số đơn hàng/Hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'}
        ];

        let columns = [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số đơn hàng/Hợp đồng"},
            {data: 'customer', title: "Khách hàng"},
            {data: 'created_at', title: "Ngày lập"},
        ];

        new BaseSearchModal({
            title: "Đơn hàng/Hợp đồng",
            ajax: {
                url: "{!! route('searchAllContract') !!}",
                data: function (d, context) {
                    DatatableSearchModal.mergeSearch(d, context);
                    d.type = type == 1 ? 'hd_ban' : 'hd_mua';
                }
            },
            language: i18nDataTable,
            columns: columns,
            search_columns: search_columns
        }, function(obj) {
            let status = true;
            self.parent._details.forEach(function (detail) {
                if (detail.contractable_id == obj.contractable_id && detail.contractable_type == obj.contractable_type) {
                    status = false;
                }
            });
            if (!status) {
                toastr.warning('Hợp đồng đã tồn tại!')
                return false;
            }

            self.addDetail(obj);
        }).open();
    };


    set employees(value) {
        this._employees = (value || []).map(obj => new HandOverWorkDetailEmployee(obj, this));
    }

    get employees() {
        return this._employees || [];
    }

    get rowspan () {
        return this.employees.length + 2;
    }

    addEmployee () {
        this._employees.push(new HandOverWorkDetailEmployee({}, this));
    }

    removeEmployee (index) {
        this._employees.splice(index, 1)
    }

    autoFillMethod = (type, index) => {
        let self = this;
        if (index == 0) {
            self.parent.details.filter(val => val.type == type).forEach(function (detail) {
                detail.method = self.method;
            })
        }
    }

    get submit_data() {
        return {
            contractable_id: this.contractable_id,
            contractable_type: this.contractable_type,
            contractable_code: this.contractable_code,

            objectable_id: this.objectable_id,
            objectable_type: this.objectable_type,
            objectable_code: this.objectable_code,
            objectable_name: this.objectable_name,
            type: this.type,
            method: this.method,
            employees: this._employees.map(val => val.submit_data)
        }
    }



}
</script>
