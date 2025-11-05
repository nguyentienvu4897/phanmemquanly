@include('partials.classes.tech.Norm')
<script>
    class ProductWithNorm {
        constructor(form) {
			this.no_set = [];
			this.job_types = @json(\App\Model\Tech\JobType::getForSelect());
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get base_unit() {
            if (!this.units || !this.units.length) return '';
            return this.units[0].name;
        }

        get rowspan() {
            return this.norms.length + 2;
        }

        get norms() {
            return this._norms || [];
        }

        set norms(value) {
            this._norms = (value || []).map(val => new Norm(val, this));
        }

        addNorm() {
            if (!this._norms) this._norms = [];
            this._norms.push(new Norm({}, this));
        }

        removeNorm(index) {
            this._norms.splice(index, 1);
        }
    }
</script>
