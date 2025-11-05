CREATE PROCEDURE `migrate_brands`()
BEGIN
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
END
