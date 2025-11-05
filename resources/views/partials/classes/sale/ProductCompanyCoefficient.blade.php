<script>
    class ProductCompanyCoefficient extends BaseChildClass {

		before(form) {
			this.raw_number = ['coefficient'];
			this.companies = @json(App\Model\Common\Company::getForSelect());
		}

        get submit_data() {
            return {
				id: this.id,
                company_id: this.company_id,
				coefficient: this._coefficient
            }
        }
    }
</script>
