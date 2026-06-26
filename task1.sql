-- Для каждого артикула вывести поставщика(ов) с максимальной ценой.
-- Артикулы и поставщики на выводе могут повторяться.
--
-- Ожидаемый результат:
-- article | dealer | price
-- --------|--------|-------
-- 0001    | B      | 3.99
-- 0002    | A      | 10.99
-- 0002    | D      | 10.99   <- оба поставщика с одинаковой макс. ценой
-- 0003    | C      | 1.69
-- 0004    | D      | 19.95
-- 0005    | E      | 21.05

SELECT   s1.article,
         s1.dealer,
         s1.price
FROM     shop s1
WHERE    s1.price = (
             SELECT MAX(s2.price)
             FROM   shop s2
             WHERE  s2.article = s1.article
         )
ORDER BY s1.article;