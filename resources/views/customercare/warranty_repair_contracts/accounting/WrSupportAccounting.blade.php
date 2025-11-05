@include('customercare.warranty_repair_contracts.accounting.WrSupportAccountingDepartment')
<script>

    class WrSupportAccounting extends BaseClass {
        before() {
            this.decimal = [''];

            this.contract_execution_costs = [
                'delivery_cost', 'loading_cost', 'install_cost', 'transfer_cost',
                'money_transfer_cost', 'stock_interest_cost', 'receiving_guests', 'other_cost'
            ];
            this.number = ['market_cost_extra', ...this.contract_execution_costs];
            this.currentInputType = '';
            this.no_set = [
                'total_contract_execution_costs', 'employee_commission'
            ];
            this.company = @json(auth()->user()->info->company);
            this.isBigBoss = @json(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc'));
            this.department = @json(auth()->user()->info->department);
        }

        after() {
            this.errors = {}
            this.source_of_capitals = @json(\App\Model\Accounting\SourceCapital::getForSelect());

            let max_percent = Number(this.company.contract_performance_bonus_percent || 0);

            if (isUndefined(this._contract_performance_bonus_before_vat)) {

                const percent = this.condition_value / (  this.price.repair.total  + Number(this.price.product) ) * 100;
                let a = Number(this.extra.total || 0) - Number(this.extra.delivery_cost || 0) + Number(this.market_cost || 0);
                if (percent > max_percent && a != 0) {
                    this._contract_performance_bonus_before_vat = max_percent * (this.price.repair.total  + Number(this.price.product)) / 100;
                } else {
                    this._contract_performance_bonus_before_vat = this.condition_value;
                }

            }

        }

        // check nếu số Thưởng thực hiện hợp đồng trước thuế > giá công bố -> cảnh báo
        //Tiền thưởng thực hiện hợp đồng vượt quy chế, bạn có đồng ý duyệt không?
        checkBonusContractApprove() {
            if(this._contract_performance_bonus_before_vat > (this.company.contract_performance_bonus_percent * (this.net_price.repair.total  + Number(this.net_price.product)) / 100)) {
                return true;
            }
            return false;
        }

        /**
         * Thưởng thực hiện hợp đồng trước thuế
         */
        get contract_performance_bonus_before_vat()
        {
            return this._contract_performance_bonus_before_vat ? this._contract_performance_bonus_before_vat.toLocaleString('en') : 0;
        }

        set contract_performance_bonus_before_vat(value)
        {
            value = value ? parseNumberString(value) : 0;
            let condition_value = Number(this.extra.total || 0) - Number(this.extra.delivery_cost || 0) + Number(this.market_cost || 0);

            if(this.remaining_quota > 0) {
                condition_value += Number(this.remaining_quota || 0);
            }

            if(value > condition_value) value = condition_value;

            this._contract_performance_bonus_before_vat = value ? parseNumberString(value) : 0;
        }

        get isDisabled() {
            return this.scope.isPreview;
        }

        setInputType(type) {
            this.currentInputType = type;
        }

        get department_main() {
            return this._department_main;
        }

        set department_main(value) {
            this._department_main = new WrSupportAccountingDepartment(value, this);
        }

        get departments_support() {
            return this._costs || [];
        }

        set departments_support(value) {
            this._costs = (value || []).map(val => new WrSupportAccountingDepartment(val, this));
        }

        onChangeCommissionSalePercent() {
            const commission_sale_percent = (100 - (this.department_main.commission_sale_percent || 0)) / (this.departments_support.length)
            this.departments_support.forEach(d => d.commission_sale_percent = commission_sale_percent)
        }

        onChangeMonthPercent(value) {

            this.departments_support.forEach(d => d.month_percent = value)
        }

        onChangeAfterCommissionPercent(value) {
            this.departments_support.forEach(d => d.after_commission_percent = value)
        }

        set contingency_expense_percent (value) {
            this._contingency_expense_percent  = Number(value);
        }

        get contingency_expense_percent () {
            return this._contingency_expense_percent || 0;
        }

        /**
         * Chi phí dự phòng
         */
        get contingency_expense()
        {
            return (this._contingency_expense_percent || 0) / 100 * (this.before_vat.repair + this.before_vat.product);
        }


        /**
         * thưởng thực hiện hợp đồng
         *
         */
        get contract_performance_bonus()
        {
            let personal_income_tax = (this.tndn_percent_config || 0) / 100 * this._contract_performance_bonus_before_vat;

            return {
                personal_income_tax: personal_income_tax,
                before_vat: this._contract_performance_bonus_before_vat || 0,
                after_vat: (this._contract_performance_bonus_before_vat || 0) - (personal_income_tax || 0)
            }
        }

        get condition_value () {
            let value = Number(this.extra.total || 0) - Number(this.extra.delivery_cost || 0) + Number(this.market_cost || 0);
            if(this.remaining_quota > 0) value += Number(this.remaining_quota || 0);

            return value;
        }
        /**
         *
         * chi phí phát sinh thực hiện hợp đồng (chi phí công tác)
         */
        get business_expense () {
            if(this.remaining_quota > 0) {
                return (this.extra.total || 0) - Number(this.extra.delivery_cost || 0)
                    + (this.market_cost || 0) + (this.remaining_quota || 0) - this._contract_performance_bonus_before_vat;
            } else {
                return (this.extra.total || 0) - Number(this.extra.delivery_cost || 0)
                    + (this.market_cost || 0) - this._contract_performance_bonus_before_vat;
            }

        }

        /**
         * Doanh số tính thưởng năng suất
         - Nếu 13 >=0 và 13 - 16 >=0 thì 18 = 11.1 + 11.2
         - Nếu 13 >=0 và 13 - 16 < 0 thì 18 = 11.1 + 11.2 + 13 - 16
         - Nếu 13 < 0 thì 18 = 11.1 + 11.2 + 13 - 16"
         -
         - Doanh số tiêu chuẩn
         */
        get commission_sale() {
            if (this.created_at <= '2023-07-01') {
                let condition_value = (this.remaining_quota || 0) - (this.contingency_expense || 0);
                if (this.remaining_quota >= 0 && condition_value >= 0) {
                    return Number(this.net_price.repair.total || 0) + Number(this.net_price.product || 0);

                } else {
                    return Number(this.net_price.repair.total || 0) + Number(this.net_price.product || 0) + Number(this.remaining_quota || 0) - Number(this.contingency_expense || 0);
                }
            }
            return this.base_commission_sale - this.contingency_expense + (this.remaining_quota < 0 ? this.remaining_quota : 0);
        }

        /**
         * Tổng hợp đồng thu về
         - Nếu 13 <= 0: thì 17 = (7.1 + 7.2 + 7.3) - 2 - 12 - 16
         - Nếu 13 > 0: Thì 17  =(7.1 + 7.2 + 7.3) - 14 - 15 - 16
         */
        get total_contract_received()
        {
            const value = Number(this.before_vat.product) + Number(this.before_vat.repair)
                + Number(this.before_vat.other_cost) - Number(this.extra.total || 0) - Number(this.market_cost || 0) - Number(this.contingency_expense || 0);

            const value1 = Number(this.before_vat.product) + Number(this.before_vat.repair)
                + Number(this.before_vat.other_cost) - (this._contract_performance_bonus_before_vat || 0) - Number(this.business_expense || 0)
                - Number(this.contingency_expense || 0);


            return this.remaining_quota <= 0 ? value : value1;
        }



        /**
         * Chi phí thực hiện HD: chi phí hoa hồng nhân viên = Thưởng năng suất phòng thực hiện + Thưởng năng suất phòng tham gia
         * @returns {*}
         */
        get employee_commission() {
            return this.department_main.commission_get;
        }

        /**
         *
         * @returns {number}
         */
        get total_contract_execution_costs() {
            let total = this.employee_commission;
            this.contract_execution_costs.forEach(key => {
                total += parseNumberString(this[key]);
            })
            return total;
        }

        /**
         * Lợi nhuận gộp XĐKQKD
         * = Giá trị hợp đồng trước thuế (hàng hoá + dịch vụ sửa chữa + chi phí khác) - Hạch toán giá thành
         * @returns {*}
         */
        get gross_profit() {
            return Number(this.before_vat.product) + Number(this.before_vat.repair) + Number(this.before_vat.other_cost)
                - (this.cost_price || 0) - this.total_contract_execution_costs - this._contract_performance_bonus_before_vat
                - this.business_expense - this.contingency_expense;

        }

        // Thuế TNCN tạm tính dự kiến
        get contract_tndn() {
            return Math.round(this.gross_profit * this.tndn_percent_config / 100);
        }

        // Lãi sau thuế XĐKQKD
        get gross_profit_final() {
            return Math.round(this.gross_profit - this.contract_tndn);
        }

        // Hiệu quả thực hiện hợp đồng
        get effective_performance_of_contract() {
            return this.gross_profit_final / this.net_price.total * 100;
        }

        // % còn lại sau đàm phán theo định mức
        get remaining_quota_percent() {
            return roundNumber((this.remaining_quota / this.net_price.total * 100), 2);
        }

        checkHasRegulation(data) {
            if (!data.department_main.regulation.id || data.departments_support.find(d => !d.regulation.id)) {
                toastr.warning('Không tìm được quy chế phù hợp, vui lòng kiểm tra lại cài đặt quy chế phòng ban, bộ phận.');
                return false;
            }
            return true
        }

        isInvalidData(data, isBigBoss, allowEmpty = false) {
            if (data.approver_id || data.status) {
                if (!this.checkHasRegulation(data)) {
                    return true;
                }
                this.errors = data.department_main.errors;
                if (this.errors.totalDiff100) {
                    toastr.warning('Tổng % phân chia tỷ lệ thưởng phải là 100%.');
                    return true;
                } else if (!isBigBoss && !data.approver_id && this.errors.keyChanged) {
                    toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn.');
                    return true;
                } else if (!isBigBoss && !data.approver_id && this.business_expense > 0) {
                    toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn.');
                    return true;
                } else if (!isBigBoss && !data.approver_id && this.extra_over_department_approve) {
                    toastr.warning('Doanh số vượt trội vượt quá định mức duyệt của bạn. Vui lòng chuyển BGD duyệt!');
                    return true;
                }
            }
            return false;
        }

        get extra_over_department_approve () {
            let max_percent = Number(this.department?.max_extra_price_percent || 0);
            let max_extra = Number(this.price?.total * max_percent / 100);
            if (Number(this.extra?.total || 0) > max_extra) return true;
            return false;
        }

        get submit_data() {
            return {
                price: this.price,
                extra: this.extra,
                after_extra: this.after_extra,
                discount: this.discount,
                discount_by_price: this.discount_by_price,
                after_discount: this.after_discount,
                after_discount_price: this.after_discount_price,
                quota_discount: this.quota_discount,
                discount_on_contract: this.discount_on_contract,
                before_vat: this.before_vat,
                total_vat: this.total_vat,
                total_after_vat: this.total_after_vat,
                net_price: this.net_price,
                cost_for_market_cost: this.cost_for_market_cost,
                market_cost: this.market_cost || 0,
                market_cost_percent: this.market_cost_percent || 0,
                discount_rate_before_vat: this.discount_rate_before_vat,
                discount_rate_before_vat_percent: this.discount_rate_before_vat_percent,
                contract_tndn: this.contract_tndn,
                tndn_percent_config: this.tndn_percent_config,
                cost_price: this.cost_price || 0,
                cost_price_vat: this.cost_price_vat,
                cost_price_after_vat: this.cost_price_after_vat,
                remaining_quota: this.remaining_quota,
                commission_sale: this.commission_sale,
                contingency_expense_percent: this.contingency_expense_percent,
                contingency_expense: this.contingency_expense,
                total_contract_received: this.total_contract_received,
                gross_profit: this.gross_profit,
                gross_profit_final: this.gross_profit_final,
                business_expense: this.business_expense,
                effective_performance_of_contract: this.effective_performance_of_contract,

                source_of_capital: this.source_of_capital,
                department_main: this.department_main.submit_data,
                departments_support: this.departments_support.map(val => val.submit_data),
                total_contract_execution_costs: this.total_contract_execution_costs,
                contract_performance_bonus_before_vat: this._contract_performance_bonus_before_vat || 0,
                over_date: this.over_date || 0,

                contract_performance_bonus: this.contract_performance_bonus,
                contract_execution_costs: {
                    employee_commission: this.employee_commission,
                    delivery_cost: this._delivery_cost || 0,
                    loading_cost: this._loading_cost || 0,
                    install_cost: this._install_cost || 0,
                    transfer_cost: this._transfer_cost || 0,
                    money_transfer_cost: this._money_transfer_cost || 0,
                    stock_interest_cost: this._stock_interest_cost || 0,
                    receiving_guests: this._receiving_guests || 0,
                    other_cost: this._other_cost || 0
                }
            }
        }
    }
</script>
