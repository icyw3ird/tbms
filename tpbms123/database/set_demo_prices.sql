-- Suggested demo prices in NPR per person. Only fills unconfirmed prices.
UPDATE travel_package
SET price = CASE package_name
    WHEN 'Poon Hill Sunrise Trek' THEN 30000
    WHEN 'Gosaikunda Lake Trek' THEN 36000
    WHEN 'Bhaktapur Heritage Walk' THEN 5000
    WHEN 'Ilam Tea Gardens Escape' THEN 28000
    WHEN 'Janakpur Temple Visit' THEN 16000
    WHEN 'Boudhanath Evening Walk' THEN 5000
    ELSE price
END
WHERE price = 0 AND package_name IN (
    'Poon Hill Sunrise Trek', 'Gosaikunda Lake Trek', 'Bhaktapur Heritage Walk',
    'Ilam Tea Gardens Escape', 'Janakpur Temple Visit', 'Boudhanath Evening Walk'
);
