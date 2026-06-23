-- Bir evin ortalama puanını getiren fonksiyon
-- Parametre: ev ID'si
-- İlgili eve yapılmış tüm yorumların ortalama puanını döndürür.
DROP FUNCTION IF EXISTS `fn_get_average_rating`;

DELIMITER $$
CREATE FUNCTION `fn_get_average_rating`(
    `p_tiny_house_id` BIGINT UNSIGNED
)
RETURNS DECIMAL(3, 2)
READS SQL DATA
BEGIN
    DECLARE avg_rating DECIMAL(3, 2);

    SELECT AVG(rating) INTO avg_rating
    FROM reviews
    WHERE tiny_house_id = p_tiny_house_id;

    RETURN IFNULL(avg_rating, 0.00);
END$$
DELIMITER ;
