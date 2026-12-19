create table if not exists products (
	id bigint generated always as identity primary key,
	name varchar(255) not null,
	price decimal not null,
	stock integer default 0,
	category varchar(30) not null
);

insert into products (name, price, stock, category) values
('Wireless Mouse', 150.99, 50, 'Electronics'),
('Mechanical Keyboard', 59.99, 0, 'Electronics'),
('USB-C Cable', 80.50, 0, 'Accessories'),
('Laptop Stand', 290.99, 25, 'Accessories'),
('Bluetooth Speaker', 390.99, 0, 'Electronics'),
('Water Bottle', 12.99, 75, 'Home'),
('Backpack', 450.00, 20, 'Bags'),
('Notebook', 4.99, 200, 'Stationery'),
('Desk Lamp', 24.99, 35, 'Home'),
('Wireless Headphones', 79.99, 15, 'Electronics');

drop table products;

select * 
from products;

select name, price 
from products;

-- get name/price , condition price > 100
select name, price 
from products 
where price > 100;


-- sale 80% for high price products
update products
set price = price * 0.8
where price > 100;


-- delete out of stock products
delete 
from products 
where stock = 0;

-- get 5 most expensive
select id, name, price 
from products
order by price desc
limit 5;

-- search by name
select id, name 
from products
where name ilike '%mouse%';

-- count by category
select 
	category, 
	count (*) as product_count
from products
group by category
order by category;

-- pagination 10 each page
prepare get_products_by_page(integer) as
select *
from products
order by id
limit 10
offset ($1 - 1) * 10;

execute get_products_by_page(1);

-- insert more products
insert into products (name, price, stock, category) values
('Gaming Mouse', 29.99, 45, 'Electronics'),
('USB Hub', 18.99, 60, 'Accessories'),
('Webcam HD', 34.99, 25, 'Electronics'),
('Wireless Charger', 21.99, 40, 'Accessories'),
('Power Bank', 32.50, 35, 'Electronics'),
('Laptop Sleeve', 19.99, 50, 'Bags'),
('Travel Backpack', 59.99, 20, 'Bags'),
('Ballpoint Pen Set', 6.99, 150, 'Stationery'),
('A4 Notebook', 7.50, 100, 'Stationery'),
('Desk Organizer', 14.99, 45, 'Home'),
('LED Desk Lamp', 27.99, 30, 'Home'),
('Coffee Mug', 9.99, 80, 'Home'),
('External SSD 1TB', 89.99, 15, 'Electronics'),
('HDMI Cable', 11.99, 70, 'Accessories'),
('Keyboard Wrist Rest', 16.99, 35, 'Accessories'),
('Monitor Stand', 39.99, 20, 'Home'),
('Sticky Notes Pack', 5.99, 120, 'Stationery'),
('Gel Pen Set', 8.99, 100, 'Stationery'),
('Laptop Backpack', 69.99, 18, 'Bags'),
('Bluetooth Earbuds', 49.99, 25, 'Electronics');

-- total number of products
select
count (*) as total_products
from products;

-- total value
select
sum (price * stock) as total_value
from products;

-- Products that are almost out of stock (stock < 10)
select id, name, stock
from products
where stock < 30;

-- Rank products by price
select id, name, price 
from products
order by price desc;
