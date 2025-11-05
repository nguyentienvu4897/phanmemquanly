@include('partials.classes.IncomeExpenditure.BillProfitDetail');
<script>

    class BillProfit extends BaseClass {

		before(form) {
            this.no_set = ['sum_money_debt', 'sum_money_has', 'sum_money_interest']
            this.date_accounting = moment().format('DD/MM/YYYY');
            this.to_date = moment().subtract(1, "days").format('DD/MM/YYYY');
            this._details = [];
		}

		after(form) {
            if (!this.account_dept) {
                this.account_dept = 35;
            }
            if (!this.account_has) {
                this.account_has = 188;
            }
        }

        set created_by_name(value) {
            this._created_by_name = value;
        }

        get created_by_name() {
            return this._created_by_name || DEFAULT_USER.fullname;
        }

        set department_name(value) {
            this._department_name = value;
        }

        get department_name() {
            return this._department_name;
        }

        set interest_rate (value) {
            this._interest_rate = value ? value : 0;
            if (this._interest_rate > 100) {
                this._interest_rate = 100;
            }
        }

        get interest_rate () {
            return this._interest_rate;
        }

        set details(value) {
            this._details = (value || []).map(obj => new BillProfitDetail(obj, this));
        }

        get details() {
            return this._details;
        }

        get sum_money_debt() {
            return this._details.reduce((acc, cur) => {
                return acc + (cur.money_debt ? Number(cur.money_debt) : 0);
            }, 0);
        }

        get sum_money_has() {
            return this._details.reduce((acc, cur) => {
                return acc + (cur.money_has ? Number(cur.money_has) : 0);
            }, 0);

        }

        get sum_money_interest() {
            let data = this._details.reduce((acc, cur) => {
                return acc + (cur._money_interest ? Number(cur._money_interest) : 0);
            }, 0);
            return data ? roundNumber(data, 0).toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_code: this.customer_code,
                customer_name: this.customer_name,
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
				date_accounting: this.date_accounting,
                account_has: this.account_has,
                account_dept: this.account_dept,
                to_date: this.to_date,
                description: this.description,
                interest_rate: this._interest_rate,
                sum_money_debt: this.sum_money_debt,
                sum_money_has: this.sum_money_has,
                sum_money_interest: this.sum_money_interest,
                money_calculate_interest_begin: this.money_calculate_interest_begin,
                money_interest_begin: this.money_interest_begin,
                status: this.status,
                type_calculate_interest: this.type_calculate_interest,
                type_calculate_interest_name: this.type_calculate_interest_name,
                limit_interest_bearing_debt: this.limit_interest_bearing_debt,
                details: this._details.map(val => val.submit_data)
            }
        }

        get data_calculate_interest() {
            return {
                customer_id: this.customer_id,
                employee_id: this.employee_id,
                to_date: this.to_date,
                interest_rate: this.interest_rate
            }
        }

        calculateInterest = () => {
            let self = this;
            this.loading_calculate = true;
            sendRequest({
                type: 'POST',
                url: `/admin/income-expenditure/bill_profits/calculate-interest`,
                data: self.data_calculate_interest,
                success: function(response) {
                    if (response.success) {
                        self.money_calculate_interest_begin = response.data.money_calculate_interest_begin;
                        self.money_interest_begin = response.data.money_interest_begin;
                        self.scope.errors = [];
                        self.details = response.data.details;
                        toastr.success('Lấy kế quả thành công');
                    } else {
                        self.scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    self.loading_calculate = false;
                }
            }, self.scope);
        }

        chooseCustomer = () => {
            let self = this;
            new BaseSearchModal({
                title: "Khách hàng",
                ajax: {
                    url: "{!! route('searchCustomer') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'all';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã khách hàng"},
                    {data: 'fullname', title: "Tên khách hàng"},
                    {data: 'customer_type', title: "Loại khách hàng"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã khách hàng"},
                    {data: 'fullname', search_type: "text", placeholder: "Tên khách hàng"},
                ]
            },
            function(obj) {
                self.getCustomer(obj)
            }).open();
        };

        getCustomer = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: "/admin/customers/" + obj.id + "/getDataCustomer",
                success: function(response) {
                    if (response.success) {
                        if (!response.data.type_calculate_interest) {
                            toastr.warning('Khách hàng chưa cấu hình cách tính lãi!');
                            return false;
                        }
                        self.customer_id = response.data.id;
                        self.customer_code = response.data.code;
                        self.customer_name = response.data.fullname;
                        self.type_calculate_interest = response.data.type_calculate_interest;
                        self.type_calculate_interest_name = response.data.type_calculate_interest_name;
                        self.limit_interest_bearing_debt = response.data.limit_interest_bearing_debt;
                        toastr.success('Thêm khách hàng thành công!');
                        self.scope.$applyAsync();
                    }
                }
            }, self.scope);
        }

        chooseEmployee = () => {
            let self = this;
            new BaseSearchModal({
                title: "Nhân viên",
                ajax: {
                    url: "{!! route('searchAllEmployee') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'fullname', title: "Tên nhân viên"},
                    {data: 'department_name', title: "Phòng ban"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                    {data: 'fullname', search_type: "text", placeholder: "Tên nhân viên"},
                ]
            },
            function(obj) {
                self.employee_id = obj.id;
                self.employee_name = obj.fullname;
                self.employee_code = obj.code;
                self.department_name = obj.department_name;
                self.scope.$applyAsync();
                toastr.success('Thêm nhân viên thành công!');
            }).open();
        };
    }
</script>
