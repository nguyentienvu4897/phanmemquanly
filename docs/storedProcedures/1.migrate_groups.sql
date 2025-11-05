CREATE PROCEDURE `migrate_groups`()
BEGIN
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
END
