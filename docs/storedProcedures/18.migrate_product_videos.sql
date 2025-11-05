CREATE PROCEDURE `migrate_product_videos`()
BEGIN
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
END
