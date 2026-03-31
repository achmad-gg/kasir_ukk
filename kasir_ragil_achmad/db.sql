CREATE TABLE users (
    id int primary key auto_increment,
    name varchar(100) not null,
    email varchar(100) not null unique,
    password varchar(255) not null,
);

CREATE TABLE categories (
    id int primary key auto_increment,
    name varchar(100) not null unique,
);

CREATE TABLE items (
    id int primary key auto_increment,
    category_id int,
    name varchar(100) not null,
    price int not null,
    stock int default = 0,
    foreign key (category_id) references categories(id)
);

CREATE TABLE transactions (
    id int primary key auto_increment,
    user_id int not null,
    date timestamp default current_timestamp(),
    total int not null,
    pay_total int not null,
    foreign key (user_id) references users(id)
);

CREATE TABLE transaction_details (
    id int primary key auto_increment,
    transaction_id int not null,
    item_id int not null,
    qty int not null,
    subtotal int not null,
    foreign key (transaction_id) references transactions(id),
    foreign key (item_id) references items(id)
);

ALTER TABLE users 
ADD role enum('admin', 'user') default 'user';

DELETE FROM transactions WHERE id = 2 CASCADE;