CREATE PROCEDURE `migrate_category_departments`()
BEGIN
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
END
