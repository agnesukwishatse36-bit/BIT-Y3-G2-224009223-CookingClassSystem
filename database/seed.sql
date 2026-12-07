USE cooking_class_booking;
INSERT INTO chefs(full_name,specialty,bio) VALUES
('Chef Aline Mukamana','Rwandan Cuisine','Passionate about traditional Rwandan dishes and modern home cooking.'),
('Chef Eric Niyonzima','Pastry and Baking','Enjoys teaching practical baking skills, breads and desserts.'),
('Chef Diane Uwase','Healthy Cooking','Focuses on balanced meals, fresh ingredients and simple techniques.');
INSERT INTO classes(chef_id,title,class_date,price,capacity) VALUES
(1,'Traditional Rwandan Dishes',DATE_ADD(NOW(),INTERVAL 7 DAY),15000,16),
(2,'Introduction to Pastry',DATE_ADD(NOW(),INTERVAL 12 DAY),20000,12),
(3,'Healthy Everyday Meals',DATE_ADD(NOW(),INTERVAL 18 DAY),18000,14);
-- Create the administrator once through /index.php?r=admin.setup. No default password is stored here.
