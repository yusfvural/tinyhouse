-- Müsait evleri getiren stored procedure
-- Parametreler: başlangıç tarihi, bitiş tarihi, konum
-- Belirtilen tarih aralığında 'confirmed' statüsünde bir rezervasyonu olmayan
-- ve konumu eşleşen evleri listeler.
DROP PROCEDURE IF EXISTS `sp_get_available_houses`;

DELIMITER $$
CREATE PROCEDURE `sp_get_available_houses`(
    IN `start_date` DATE,
    IN `end_date` DATE,
    IN `p_location` VARCHAR(255)
)
BEGIN
    SELECT
        th.*
    FROM
        `tiny_houses` th
    WHERE
        th.`is_active` = TRUE
        AND (p_location IS NULL OR th.`location` LIKE CONCAT('%', p_location, '%'))
        AND th.`id` NOT IN (
            SELECT
                r.`tiny_house_id`
            FROM
                `reservations` r
            WHERE
                r.`status` = 'confirmed' AND (
                    (`r`.`check_in` <= `start_date` AND `r`.`check_out` > `start_date`) OR
                    (`r`.`check_in` < `end_date` AND `r`.`check_out` >= `end_date`) OR
                    (`r`.`check_in` >= `start_date` AND `r`.`check_out` <= `end_date`)
                )
        );
END$$
DELIMITER ;
