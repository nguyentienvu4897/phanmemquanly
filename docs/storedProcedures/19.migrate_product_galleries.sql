CREATE PROCEDURE `migrate_product_galleries`()
BEGIN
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
END
