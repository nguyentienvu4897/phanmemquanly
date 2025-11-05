CREATE PROCEDURE `migrate_product_documents`()
BEGIN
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
END
