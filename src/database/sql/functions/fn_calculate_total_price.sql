-- Rezervasyonun toplam fiyatını hesaplayan fonksiyon
-- Parametreler: ev ID'si, giriş tarihi, çıkış tarihi
-- Gece sayısını evin gecelik fiyatıyla çarparak toplam tutarı döndürür.
DROP FUNCTION IF EXISTS `fn_calculate_total_price`;

DELIMITER $$
CREATE FUNCTION `fn_calculate_total_price`(
    `p_tiny_house_id` BIGINT UNSIGNED,
    `p_check_in` DATE,
    `p_check_out` DATE
)
RETURNS DECIMAL(10, 2)
DETERMINISTIC
BEGIN
    DECLARE night_price DECIMAL(10, 2);
    DECLARE number_of_nights INT;

    -- Evin gecelik fiyatını al
    SELECT price_per_night INTO night_price
    FROM tiny_houses
    WHERE id = p_tiny_house_id;

    -- Gece sayısını hesapla
    SET number_of_nights = DATEDIFF(p_check_out, p_check_in);

    -- Fiyat sıfırdan büyükse ve gece sayısı pozitifse hesapla
    IF night_price > 0 AND number_of_nights > 0 THEN
        RETURN night_price * number_of_nights;
    ELSE
        RETURN 0.00;
    END IF;
END$$
DELIMITER ;
