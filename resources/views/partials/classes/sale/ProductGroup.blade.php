<script>
    class ProductGroup {
        constructor(object) {
        	this.no_set = [];
            this._scopes = [];
            this._chapters = [];
            this._job_groups = [];
            this._job_clusters = [];
			this.long_stock_days = 180;
			this.vat_percent = 10;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.can_retail = !!object.can_retail;
                this.must_serial = !!object.must_serial;
            }
        }

        get scopes() {
            return this._scopes || [];
        }

        set scopes(value) {
            this._scopes = [...new Set(value)];
            let chapter_ids = this.available_chapters.filter(val => arrayInclude(this._scopes, val.scope_id)).map(val => val.id);
            this.chapters = this.chapters.filter(val => arrayInclude(chapter_ids, val));
        }

        get chapters() {
            return this._chapters || [];
        }

        set chapters(value) {
            this._chapters = [...new Set(value)];
            let group_ids = this.available_groups.filter(val => arrayInclude(this._chapters, val.chapter_id)).map(val => val.id);
            this.job_groups = this.job_groups.filter(val => arrayInclude(group_ids, val));
        }

        get job_groups() {
            return this._job_groups || [];
        }

        set job_groups(value) {
            this._job_groups = [...new Set(value)];
            let cluster_ids = this.available_clusters.filter(val => arrayInclude(this._job_groups, val.group_id)).map(val => val.id);
            this.job_clusters = this.job_clusters.filter(val => arrayInclude(cluster_ids, val));
        }

        get job_clusters() {
            return this._job_clusters || [];
        }

        set job_clusters(value) {
            this._job_clusters = [...new Set(value)];
        }

        get vat_percent() {
            return this._vat_percent;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value);
        }

        mapScope() {
            let result = this.scopes.map(val => {
                return this.available_scopes.find(scope => scope.id == val);
            })
            result.forEach(scope => {
                this.mapChapter(scope);
            })
            return result;
        }

        mapChapter(scope) {
            scope.chapters = this.available_chapters.filter(val => val.scope_id == scope.id && arrayInclude(this.chapters, val.id));
            scope.chapters.forEach(chapter => {
                this.mapJobGroup(chapter);
            })
        }

        mapJobGroup(chapter) {
            chapter.job_groups = this.available_groups.filter(val => val.chapter_id == chapter.id && arrayInclude(this.job_groups, val.id));
            chapter.job_groups.forEach(job_group => {
                this.mapJobCluster(job_group);
            })
        }

        mapJobCluster(job_group) {
            job_group.job_clusters = this.available_clusters.filter(val => val.group_id == job_group.id && arrayInclude(this.job_clusters, val.id));
        }

        get classify() {
            let scopes = this.mapScope();
            let result = [];
            for (let i = 0; i < scopes.length; i++) {
                let scope = scopes[i];
                if (!scope.chapters.length) {
                    result.push({scope_id: scope.id});
                    continue;
                }
                for (let j = 0; j < scope.chapters.length; j++) {
                    let chapter = scope.chapters[j];
                    if (!chapter.job_groups.length) {
                        result.push({scope_id: scope.id, chapter_id: chapter.id});
                        continue;
                    }
                    for (let k = 0; k < chapter.job_groups.length; k++) {
                        let job_group = chapter.job_groups[k];
                        if (!job_group.job_clusters.length) {
                            result.push({scope_id: scope.id, chapter_id: chapter.id, job_group_id: job_group.id});
                            continue;
                        }
                        for (let l = 0; l < job_group.job_clusters.length; l++) {
                            let job_cluster = job_group.job_clusters[l];
                            result.push({
                                scope_id: scope.id,
                                chapter_id: chapter.id,
                                job_group_id: job_group.id,
                                job_cluster_id: job_cluster.id
                            });
                        }
                    }
                }
            }
            return result;
        }

        get submit_data() {
            return {
                name: this.name,
                status: this.status,
                position: this.position,
                group_attributes: this.group_attributes,
                classify: this.classify,
                can_retail: this.can_retail,
                must_serial: this.must_serial,
                barcode_template_type: this.barcode_template_type,
                ingredient: this.ingredient,
                warning: this.warning,
                user_manual: this.user_manual,
                rate_liquidation: this.rate_liquidation,
                long_stock_days: this.long_stock_days,
                vat_percent: this.vat_percent,
            }
        }
    }
</script>
