	INSERT INTO `tanphat_dev`.`groups`
(`id`,
`status`,
`name`,
`code`,
`icon`,
`sort_order`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(SELECT g.id, g.status, gt.name, g.code, g.icon, g.sort_order,
1, null, g.created_at, g.updated_at from `tanphat`.`groups` g inner join `tanphat`.`group_translations` gt
on g.id = gt.group_id and gt.locale = 'vi' );

INSERT INTO `tanphat_dev`.`brands`
(`id`,
`status`,
`name`,
`code`,
`icon`,
`position`,
`image`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(SELECT b.id, 1, bt.name, b.code, b.icon, b.position, b.image, 1, null, b.created_at, b.updated_at from `tanphat`.`brands` b
inner join `tanphat`.`brand_translations` bt on b.id = bt.brand_id and bt.locale = 'vi');

	INSERT INTO `tanphat_dev`.`manufactures`
(`id`,
`status`,
`name`,
`icon`,
`position`,
`image`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT m.id, 1, mt.name, m.icon, m.position, m.image, 1, null, m.created_at, m.updated_at from `tanphat`.`manufactures` m
    INNER JOIN `tanphat`.`manufacture_translations` mt on m.id = mt.manufacture_id and mt.locale = 'vi'
);

	INSERT INTO `tanphat_dev`.`origins`
(`id`,
`status`,
`name`,
`code`,
`icon`,
`position`,
`image`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT o.id, 1, ot.name, o.code, o.icon, o.position, o.image, 1, null, o.created_at, o.updated_at from `tanphat`.`origins` o
    INNER JOIN `tanphat`.`origin_translations` ot on o.id = ot.origin_id and ot.locale = 'vi'
);

INSERT INTO `tanphat_dev`.`categories`
(`id`,
`status`,
`name`,
`code`,
`parent_id`,
`image`,
`background`,
`icon`,
`position`,
`level`,
`sort_order`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT c.id, c.status, ct.name, c.code, c.parent_id, c.image, c.background, c.icon, c.position, c.level, c.sort_order, 1, null,
    c.created_at, c.updated_at from `tanphat`.`categories` c inner join `tanphat`.`categorie_translations` ct on c.id = ct.categorie_id and ct.locale = 'vi'
);

INSERT INTO `tanphat_dev`.`branchs`
(`id`,
`status`,
`name`,
`email`,
`telephone`,
`fax`,
`latlng`,
`position`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT b.id, 1, bt.name, b.email, b.telephone, b.fax, b.latlng, b.position, 1, null, b.created_at, b.updated_at FROM
    `tanphat`.`branches` b inner join `tanphat`.`branch_translations` bt on b.id = bt.branch_id and bt.locale = 'vi'
);

INSERT INTO `tanphat_dev`.`units`
(`id`,
`status`,
`name`,
`code`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT u.id, u.status, ut.name, u.code, 1, null, u.created_at, u.updated_at from `tanphat`.`units` u
    inner join `tanphat`.`unit_translations` ut on u.id = ut.unit_id and ut.locale = 'vi'
);

INSERT INTO `tanphat_dev`.`departments`
(`id`,
`status`,
`name`,
`code`,
`branch_id`,
`email`,
`fax`,
`hotline`,
`telephone`,
`fanpage`,
`skype`,
`zalo`,
`geolocation`,
`image`,
`background`,
`image_intro`,
`layout_background`,
`position`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT d.id, d.status, dt.name, d.code, d.branch, d.email, d.fax, d.hotline, d.telephone,
    d.fanpage, d.skype, d.zalo, d.geolocation, d.image, d.background, d.image_intro, d.layout_background,
    d.position, 1, null, d.created_at, d.updated_at from `tanphat`.`departments` d inner join
    `tanphat`.`department_translations` dt on d.id = dt.department_id and dt.locale = 'vi'
);

INSERT INTO `tanphat_dev`.`category_departments`
(`id`,
`category_id`,
`department_id`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT c.id, c.category_id, c.department_id, 1, null, now(), now() from `tanphat`.`category_departments` c inner join `tanphat`.`categories` c1
    on c.category_id = c1.id inner join `tanphat`.`departments` d on c.department_id = d.id
);

INSERT INTO `tanphat_dev`.`attributesets`
(`id`,
`status`,
`name`,
`position`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
  SELECT a.id, a.status, at.name, a.position, 1, null, a.created_at, a.updated_at from `tanphat`.`attributesets` a
  inner join `tanphat`.`attributeset_translations` at on a.id = at.attributeset_id and at.locale = 'vi'
);

INSERT INTO `tanphat_dev`.`attributes`
	(`id`,
	`status`,
	`name`,
	`attribute_code`,
	`attributeset_id`,
	`is_filter`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
	(
		SELECT a.id, 1, at.name, a.attribute_code,
			(case
				when a.attributeset_id = 0 then null
                else a.attributeset_id end
                ) attributeset_id,
            a.is_filter, 1, null,
			a.created_at, a.updated_at from `tanphat`.`attributes` a inner join `tanphat`.`attribute_translations` at
            on a.id = at.attribute_id and at.locale = 'vi'
	);
    
INSERT INTO `tanphat_dev`.`unitteches`
		(`id`,
		`name`,
		`note`,
		`created_by`,
		`updated_by`,
		`created_at`,
		`updated_at`)
        (
			SELECT u.id, u.name, u.note, 1, null, u.created_at, u.updated_at from `tanphat`.`unittechs` u
        );
        
INSERT INTO `tanphat_dev`.`attribute_groups`
	(`id`,
	`group_id`,
	`attribute_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT a.id, a.group_id, a.attribute_id, 1, null, now(), now()
        from `tanphat`.`attribute_groups` a inner join `tanphat`.`groups` g on a.group_id = g.id
        inner join `tanphat`.`attributes` at on a.attribute_id = at.id
    );
    
INSERT INTO `tanphat_dev`.`attribute_categories`
	(`id`,
	`category_id`,
	`attribute_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT a.id, a.categorie_id, a.attribute_id, 1, null, now(), now()
        from `tanphat`.`attribute_categories` a inner join `tanphat`.`attributes` at on a.attribute_id = at.id
        inner join `tanphat`.`categories` c on a.categorie_id = c.id
    );
    
INSERT INTO `tanphat_dev`.`products`
(`id`,
`status`,
`product_type`,
`model`,
`barcode`,
`serial_number`,
`code`,
`name`,
`guarantee`,
`guarantee_type`,
`sale_max_percent`,
`brand_id`,
`manufacture_id`,
`origin_id`,
`unit_id`,
`group_id`,
`cost_price`,
`avatar`,
`short_description`,
`product_attributes`,
`special_feature`,
`comment_temp`,
`norm`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT p.id, p.status, p.product_type, p.model, p.barcode, p.serial_number,
	p.code, pt.name, p.guarantee, p.guarantee_type, null, p.brand_id, p.manufacture_id,
	p.origin_id, p.unit_id, p.group_id, 0, null, pt.short_description, pt.description, pt.special_feature, null, null,
	1, null, p.created_at, p.updated_at from `tanphat`.`products` p
	inner join `tanphat`.`product_translations` pt
	on p.id = pt.product_id and pt.locale = 'vi'
	inner join `tanphat`.`origins` o on o.id = p.origin_id
);

INSERT INTO `tanphat_dev`.`product_features`
	(`id`,
	`status`,
	`product_id`,
	`description`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
	(
		SELECT f.id, 1, f.product_id, ft.name, 1, null, f.created_at, f.updated_at
        from `tanphat`.`features` f inner join `tanphat`.`feature_translations` ft
        on f.id = ft.feature_id and ft.locale = 'vi'
        inner join `tanphat_dev`.`products` p on f.product_id = p.id
        where ft.name is not null
    );
    
INSERT INTO `tanphat_dev`.`product_accessories`
	(`id`,
	`product_id`,
	`accessory_id`,
	`quantity`,
	`status`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT p.id, p.product_id, p.accessorie_id, p.qty, 1, 1, null, p.created_at, p.updated_at
        from `tanphat`.`accessories` p inner join `tanphat_dev`.`products` tp on tp.id = p.accessorie_id
        inner join `tanphat_dev`.`products` tp2 on tp2.id = p.product_id
    );
    
INSERT INTO `tanphat_dev`.`product_videos`
	(`id`,
	`name`,
	`status`,
	`url`,
	`position`,
	`product_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT pv.id, pvt.name, 1, pv.url, pv.position, pv.product_id, 1, null,
        pv.created_at, pv.updated_at from `tanphat`.`productvideos` pv
        inner join `tanphat`.`productvideo_translations` pvt on pv.id = pvt.productvideo_id and pvt.locale = 'vi'
        inner join `tanphat_dev`.`products` p on p.id = pv.product_id
    );
    

INSERT INTO `tanphat_dev`.`product_galleries`
	(`id`,
	`name`,
	`status`,
	`url`,
	`position`,
	`product_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		select pg.id, pgt.title, 1, pg.image, pg.position, pg.product_id,
        1, null, pg.created_at, pg.updated_at from `tanphat`.`productgalleries` pg
        inner join  `tanphat`.`productgallerie_translations` pgt on pg.id = pgt.productgallerie_id and pgt.locale = 'vi'
        inner join `tanphat_dev`.`products` p on p.id = pg.product_id
    );
    
INSERT INTO `tanphat_dev`.`product_documents`
	(`id`,
	`name`,
	`status`,
	`product_id`,
	`file_name`,
	`position`,
	`extend`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		select pd.id, pdt.name, 1, pd.product_id, pd.filename, pd.position, pd.extend,
        1, null, pd.created_at, pd.updated_at from `tanphat`.`downloads` pd
        inner join `tanphat`.`download_translations` pdt on pd.id = pdt.download_id and pdt.locale = 'vi'
        inner join `tanphat_dev`.`products` p on p.id = pd.product_id
    );
    
INSERT INTO `tanphat_dev`.`attribute_products`
	(`id`,
	`product_id`,
	`attribute_id`,
	`unittech_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (SELECT ap.id, ap.product_id, ap.attribute_id, ap.unittech_id, 1, null, now(), now() from
    `tanphat`.`attribute_products` ap);