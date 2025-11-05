CREATE PROCEDURE `migrate_product_accessories`()
BEGIN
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
END
