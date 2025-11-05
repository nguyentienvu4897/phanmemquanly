CREATE PROCEDURE `migrate_categories`()
BEGIN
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
END
