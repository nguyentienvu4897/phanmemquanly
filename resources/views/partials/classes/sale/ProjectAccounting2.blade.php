<script>

    class ProjectAnalysisMarketCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
            this.number = ['amount'];
        }

        get submit_data() {
            return {
                amount: this._amount || 0
            }
        }
    }

    class ProjectAccounting2 extends SupportAccounting {

		before(form) {
            this.no_set = [
                'effective_performance_of_contract', 'expected_effect', 'total_month_amount',
                'total_after_settlement_amount', 'commission_cost', 'commission_cost_percent', 'customer_cost',
                'pre_deposit_fund_before_export_depart_main', 'total_pre_deposit_fund_before_export',
                'profit_after_regulation_department_amount'
            ];
            this.decimal = [
                'cptt_tax', 'after_commission_percent_request', 'month_percent_request',
                'month_percent_approved', 'after_commission_percent_approved', 'department_main_commission_sale_percent_request',
                'expected_effect_percent', 'maximum_market_cost_percent', 'pre_deposit_fund_before_export',
                'profit_after_regulation_department_percent_regulation',
                'profit_after_regulation_department_percent_requested', 'profit_after_regulation_department_percent_approved'
            ];
            this.contract_execution_costs = [
                'employee_commission', 'delivery_cost', 'loading_cost', 'install_cost', 'transfer_cost',
                'money_transfer_cost', 'stock_interest_cost', 'receiving_guests', 'other_cost'
            ];
            this.number = [...this.contract_execution_costs, 'extra_profit'];
            this.currentInputType = '';

            this.type2Operator = {
                1: '>',
                2: '>=',
                3: '',
                4: '<=',
                5: '<',
            }

			this.config = @json(App\Model\Common\Config::getConfig());
			this.tndn_tax = this.config.tndn;
			this.cptt_tax = this.config.tndn;
			this.products = form.products;
		}

		after(form) {
            this.market_development_percent = this.market_development_percent || 0;
            this.source_of_capitals = @json(\App\Model\Accounting\SourceCapital::getForSelect());
            if(this.market_costs.length === 0) {
                this.market_costs = [{amount: 0}, {amount: 0}]
            }
            if (this.status === 0) {
                if(!this.department_request)
                    this.department_request = {}
            } else {
                if (!this.department_request) {
                    this.department_request = {}
                }
                if (!this.department_approved) {
                    this.department_approved = Object.assign({}, this.department_request)
                }
            }

            if (!this.expected_effect_percent) this.expected_effect_percent = 5;
            if(this.status === 0) {
                this.delivery_cost = 0;
            }
		}

        /**
         * Thưởng NVKD
         */

        set market_costs(value) {
            this._market_costs = (value || []).map(val => new ProjectAnalysisMarketCost(val, this))
        }

        get market_costs() {
            return this._market_costs || [];
        }

        get commission_cost() {
            return this.market_costs.reduce((acc, cur) => {
                return acc + (cur._amount || 0);
            }, 0);
        }

        get commission_cost_percent() {
            return (this.commission_cost / (this.before_vat.product + this.before_vat.repair_service)) * 100;
        }

        get customer_cost() {
            return this.customer_extra_cost + this.commission_cost;
        }

        get pre_deposit_fund_before_export_depart_main()
        {
            return this.department_main_value.commission_sale * this._pre_deposit_fund_before_export / 100;
        }

        /**
         * Phòng hỗ trợ
         */
        set departments_support(value) {
            this._departments_support = value;
        }

        get departments_support() {
            let rows = [];
            const commissions_percent = (100 - this.department_main_value.commission_sale_percent) / this._departments_support.length
            const project_department_percent = (100 - this.department_main_value.project_department_percent) / this._departments_support.length
            const profit_after_regulation_percent = (100 - this.department_main_value.profit_after_regulation_percent) / this._departments_support.length
            for (let ds of this._departments_support) {
                let regulation = this.get_department_regulation(ds.regulations)
                if (regulation) {
                    regulation.objectable_name = ds.department_name;
                    regulation.employees = ds.employees
                    regulation.commission_get_percent = Number(regulation.month_percent) + Number(regulation.after_commission_percent);
                    regulation.commission_get = Number(regulation.month_amount) + Number(regulation.after_settlement_amount);
                    regulation.risk_fund_percent = ds.risk_fund
                    regulation.risk_fund_amount = ds.risk_fund * regulation.commission_sale / 100;
                    regulation.regulation_id = regulation.id
                    regulation.diff_employee_percent = regulation.employee_percent;
                    regulation.diff_part_lead_percent = regulation.part_percent;
                    regulation.diff_department_lead_percent = regulation.department_percent;
                    regulation.pre_deposit_fund_before_export_percent = ds.pre_deposit_fund_before_export_percent;
                    regulation.pre_deposit_fund_before_export_amount = ds.pre_deposit_fund_before_export_amount;
                    ds = regulation;
                } else {
                    ds.risk_fund_percent = ds.risk_fund;
                    ds.risk_fund_amount = null;
                    ds.month_percent = 0;
                    ds.after_commission_percent = 0;
                }

                ds.commission_sale_percent = commissions_percent;
                ds.commission_sale = commissions_percent * this.sale_commission / 100;
                ds.project_department_percent = project_department_percent;
                ds.project_department_commission = project_department_percent * this.profit_after_regulation_department_amount / 100;
                ds.profit_after_regulation_percent = profit_after_regulation_percent;
                ds.profit_after_regulation_amount = profit_after_regulation_percent * this.profit_after_regulation_department_amount / 100;

                if (this.status === 0) {
                    ds.month_amount = Number(ds.month_percent_request || 0) * Number(ds.commission_sale) / 100
                    ds.after_settlement_amount = Number(ds.after_commission_percent_request || 0) * Number(ds.commission_sale) / 100
                } else if (this.status === 1) {
                    ds.month_amount = Number(ds.month_percent_approved || 0) * Number(ds.commission_sale) / 100
                    ds.after_settlement_amount = Number(ds.after_commission_percent_approved || 0) * Number(ds.commission_sale) / 100
                } else if (this.status === 2) {
                    ds.month_amount = Number(ds.month_percent_approved || 0) * Number(ds.commission_sale) / 100
                    ds.after_settlement_amount = Number(ds.after_commission_percent_approved || 0) * Number(ds.commission_sale) / 100
                }
                if (ds.pre_deposit_fund_before_export_percent == undefined) {
                    ds.pre_deposit_fund_before_export_percent = this._pre_deposit_fund_before_export || 0;
                    ds.pre_deposit_fund_before_export_amount = Number(ds.commission_sale) * Number(this._pre_deposit_fund_before_export) / 100
                }
                rows.push(ds)
            }
            return rows
        }

        get total_month_amount() {
            return this.departments_support.reduce((acc, cur) => {
                return acc + (cur.month_amount || 0);
            }, 0) + (this.department_main_value.month_amount || 0)
        }

        get total_after_settlement_amount() {
            return this.departments_support.reduce((acc, cur) => {
                return acc + (cur.after_settlement_amount || 0);
            }, 0) + (this.department_main_value.after_settlement_amount || 0)
        }

        get total_pre_deposit_fund_before_export()
        {
            return this.departments_support.reduce((acc, cur) => {
                return acc + Number(cur.pre_deposit_fund_before_export_amount || 0);
            }, 0) + Number(this.department_main_value.pre_deposit_fund_before_export_amount || 0)
        }

        // Doanh số tính thưởng năng suất
        get sale_commission() {
            return this.before_vat.total - this.customer_cost - parseNumberString(this.market_development_cost);
        }

        // Số tiền = % * Giá net công ty
        get expected_effect() {
            return Math.round(this.net_price.total * this.expected_effect_percent / 100);
        }

        get cost_price_after_vat() {
            return (this.cost_price || 0) + (this.vat_cost_price || 0);
        }
        // Lợi nhuận gộp XĐKQKD
        get gross_profit() {
            return this.before_vat.total - this.cost_price - this.total_contract_execution_costs;
        }

        // Thuế TNCN tạm tính dự kiến
        get contract_tndn() {
            return Math.round(this.gross_profit * this.tndn_tax / 100);
        }

        // Lợi nhuận gộp XĐKQKD sau thuế
        get gross_profit_after_tax() {
            return this.gross_profit - this.contract_tndn;
        }

        // Lãi sau thuế XĐKQKD
        get gross_profit_final() {
            return Math.round(this.gross_profit_after_tax - this.customer_cost - parseNumberString(this.market_development_cost));
        }

        // Tỷ lệ phân chia lợi nhuận sau quy chế: công ty
        get profit_after_regulation_department_percent()
        {
            if (this.status == 0) {
                return this.profit_after_regulation_department_percent_requested;
            } else if (this.status == 1) {
                return this.profit_after_regulation_department_percent_approved;
            } else {
                return this.profit_after_regulation_department_percent_approved;
            }
        }

        get profit_after_regulation_department_amount ()
        {
            return Math.round(this.gross_profit_final * this.profit_after_regulation_department_percent / 100);
        }

        get project_company_percent() {
            return 100 - (this.profit_after_regulation_department_percent || 0);
        }

        get project_company_commission() {
            return this.gross_profit_final - this.profit_after_regulation_department_amount;
        }

        // Hiệu quả thực hiện hợp đồng
        get effective_performance_of_contract() {
            return this.gross_profit_final / this.cost_price * 100;
        }

        validateBeforeSubmit(data, isBigBoss) {
            if (!this.checkHasRegulation(data)) {
                return false;
            }

            let errors = {};
            const request = data.department_request, regulation = data.department_regulation;
            if (this.status === 0) {

                if (this.effective_performance_of_contract < this.expected_effect_percent) {
                    errors.effective_performance_of_contract = this.effective_performance_of_contract;
                    toastr.warning('Hiệu quả thực hiện hợp đồng dự kiến < Hiệu quả quy định tối thiểu của HĐ. Vui lòng chuyển duyệt để được phê duyệt.');
                }

                const marketCost = Number(this.extra.total) + Number(this.commission_cost) + Number(parseNumberString(this.market_development_cost))
                if (Math.round((marketCost / this.cost_price * 100)) > Number(this.maximum_market_cost_percent)) {
                    errors.marketCost = marketCost / this.cost_price;
                    toastr.warning('Tổng Thưởng NVKD / Giá vốn trước thuế đang lớn hơn % Thưởng NVKD tối đa. Vui lòng chuyển duyệt để được phê duyệt.');
                }

                if (!isBigBoss) {
                    let department_request = {}
                    if (this.isDiffValue(request, regulation, 'month_percent')) {
                        department_request.month_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'after_commission_percent')) {
                        department_request.after_commission_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'diff_employee_percent')) {
                        department_request.diff_employee_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'diff_part_lead_percent')) {
                        department_request.diff_part_lead_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'diff_department_lead_percent')) {
                        department_request.diff_department_lead_percent = true;
                    }

                    if (Object.keys(department_request).length !== 0) {
                        errors.department_request = department_request;
                        toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn.');
                    }

                } else {
                    if (data.department_regulation.change_approver) {
                        errors = this.checkCommissionPercent(data, errors)
                    }
                }

                if (data.department_request.month_percent || data.department_request.after_commission_percent) {
                    errors = this.checkCommissionPercent(data, errors)
                }

                this.checkTotal100(data, errors);
            }

            return errors
        }

        get submit_data() {
            return {
                source_of_capital: this.source_of_capital,
                expected_effect_percent: this._expected_effect_percent || 0,
                maximum_market_cost_percent: this._maximum_market_cost_percent || 0,
                expected_effect: this.expected_effect || 0,
                market_development_percent: this._market_development_percent || 0,
                market_development_cost: parseNumberString(this.market_development_cost),
                extra_profit: this._extra_profit || 0,
                commission_get_percent: this.commission_get_percent || 0,
                commission_get: this.commission_get || 0,
                total_commission_get: this.total_commission_get || 0,
                tndn_tax: this.tndn_tax,
                cptt_tax: this.cptt_tax,
                total_contract_execution_costs: this.total_contract_execution_costs,
                contract_execution_costs: {
                    employee_commission: this._employee_commission,
                    delivery_cost: this._delivery_cost,
                    loading_cost: this._loading_cost,
                    install_cost: this._install_cost,
                    transfer_cost: this._transfer_cost,
                    money_transfer_cost: this._money_transfer_cost,
                    stock_interest_cost: this._stock_interest_cost,
                    receiving_guests: this._receiving_guests,
                    other_cost: this.other_cost
                },
                market_costs: this.market_costs.map(val => val.submit_data),
                commission_cost: this.commission_cost,
                commission_cost_percent: this.commission_cost_percent,
                valid_comment: this.valid_comment,
                department_regulation: this.department_main_regulation,
                department_request: this.department_request,
                department_main: this.department_main_value,
                departments_support: this.departments_support,
                project_department_percent: this.project_department_percent || 0,
                project_department_commission: this.project_department_commission || 0,
                project_company_percent: this.project_company_percent || 0,
                project_company_commission: this.project_company_commission || 0,
                profit_after_regulation_department_percent_regulation: this._profit_after_regulation_department_percent_regulation,
                profit_after_regulation_department_percent_requested: this._profit_after_regulation_department_percent_requested,
                profit_after_regulation_department_percent_approved: this._profit_after_regulation_department_percent_approved,
                profit_after_regulation_department_amount: this.profit_after_regulation_department_amount
            }
        }
    }
</script>
