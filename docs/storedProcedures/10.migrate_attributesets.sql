CREATE PROCEDURE `migrate_attributesets`()
BEGIN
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
END
