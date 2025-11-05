CREATE PROCEDURE `migrate_product_features`()
BEGIN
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
END
