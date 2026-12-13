USE meteoclima;
INSERT INTO users(name,email,password,role) VALUES
('Administrator','admin@meteoclima.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','admin');
INSERT INTO locations(name,country,latitude,longitude,timezone,created_by) VALUES
('Chișinău','Moldova',47.0105,28.8638,'Europe/Chisinau',1),
('Cahul','Moldova',45.9043,28.1993,'Europe/Chisinau',1),
('Bălți','Moldova',47.7617,27.9289,'Europe/Chisinau',1);
INSERT INTO climate_normals(location_id,month,normal_year_from,normal_year_to,temp_avg,precipitation_avg,source_note)
SELECT id,1,1991,2020,-2.0,35,'Valori demonstrative; înlocuiți cu normele oficiale ale sursei climatologice'
FROM locations;
