<script>
    class ImportExportType extends BaseClass
    {
        before(form) {
            this.no_set = [];
            if (!this.status) {
                this.status = 1;
            }
        }

        after(form) {
            this.combined_declaration = !!this.combined_declaration;
        }

        set code(value) {
            this._code = value ?? '';
        }

        get code() {
            return this._code ?? '';
        }

        set type_name(value) {
            this._type_name = value ?? '';
        }

        get type_name() {
            return this._type_name ?? '';
        }

        get submit_data() {
            return {
                id: this.id,
                type_name: this._type_name,
                code: this._code,
                combined_declaration: this.combined_declaration ? 1 : 0,
                status: this.status,
                instruct_using: this.instruct_using,
                note: this.note,
            }
        }
    }
</script>
