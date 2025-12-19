USE iot_fire_detection;

create database iot_fire_detection;

CREATE TABLE users (
	user_id INT auto_increment primary key,
    full_name varchar(100) not null,
    phone_number varchar(15) not null,
    email varchar(100) unique,
    role enum('PropertyOwner','BFP') not null,
    password varchar(255) not null,
    created_at timestamp default current_timestamp
);

CREATE TABLE devices (
	device_id INT auto_increment primary key,
    user_id INT not null,
    device_name varchar(100),
    installation_address text not null,
    latitude decimal(10,7),
    longtitude decimal(10,7),
    status ENUM('Active','Inactive') default 'Active',
    registered_at timestamp default current_timestamp,
    foreign key(user_id) references users(user_id)
		on delete cascade
	);
    
    CREATE TABLE sensors (
		sensor_id INT auto_increment primary key,
        device_id INT not null,
        sensor_type ENUM('Smoke','Fire','Temperature')not null,
        threshold_value float not null,
        created_at timestamp default current_timestamp,
        foreign key(device_id) references devices(device_id)
			on delete cascade
	);
    
    CREATE TABLE sensor_readings (
		reading_id int auto_increment primary key,
        sensor_id int not null,
        value float not null,
        recorded_at timestamp default current_timestamp,
        foreign key(sensor_id) references sensors(sensor_id)
			on delete cascade
	);
    
    CREATE TABLE fire_alerts (
		alert_id int auto_increment primary key,
        device_id int not null,
        alert_type ENUM('Fire','Smoke','HighTemperature') not null,
        alert_status ENUM('New','Acknowledge','Resolved') default 'New',
        latitude decimal(10,7),
        longtitude decimal(10,7),
        created_at timestamp default current_timestamp,
        foreign key(device_id) references devices(device_id)
			on delete cascade
	);
    
    CREATE TABLE notifications (
		notification_id int auto_increment primary key,
        alert_id int not null,
        user_id int not null,
        notification_type ENUM('SMS','Internet') not null,
        sent_at timestamp default current_timestamp,
        delivery_status ENUM('Sent','Failed') default'Sent',
        foreign key(alert_id) references fire_alerts(alert_id)
			on delete cascade,
		foreign key(user_id) references users(user_id)
        on delete cascade
	);
    
    