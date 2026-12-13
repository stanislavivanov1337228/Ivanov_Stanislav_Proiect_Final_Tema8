USE meteoclima;

INSERT INTO users(name,email,password,role)
SELECT 'Administrator','admin@meteoclima.local',
       '$2y$12$I/M6rvyW.x2u0Olt0V333uHKMyj5ZBrBk/Vq9MrPSb1NS/bkdWkhS','admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@meteoclima.local');

INSERT INTO locations(name,country,latitude,longitude,timezone,created_by)
SELECT 'Chișinău','Moldova',47.0105,28.8638,'Europe/Chisinau',
       (SELECT id FROM users WHERE email='admin@meteoclima.local' LIMIT 1)
WHERE NOT EXISTS (SELECT 1 FROM locations WHERE name='Chișinău' AND country='Moldova');

INSERT INTO locations(name,country,latitude,longitude,timezone,created_by)
SELECT 'Cahul','Moldova',45.9043,28.1993,'Europe/Chisinau',
       (SELECT id FROM users WHERE email='admin@meteoclima.local' LIMIT 1)
WHERE NOT EXISTS (SELECT 1 FROM locations WHERE name='Cahul' AND country='Moldova');

INSERT INTO locations(name,country,latitude,longitude,timezone,created_by)
SELECT 'Bălți','Moldova',47.7617,27.9289,'Europe/Chisinau',
       (SELECT id FROM users WHERE email='admin@meteoclima.local' LIMIT 1)
WHERE NOT EXISTS (SELECT 1 FROM locations WHERE name='Bălți' AND country='Moldova');

INSERT INTO climate_normals(location_id,month,normal_year_from,normal_year_to,temp_avg,precipitation_avg,source_note)
SELECT l.id,1,1991,2020,-2.0,35,
       'Valori demonstrative; înlocuiți cu normele oficiale ale sursei climatologice'
FROM locations l
WHERE NOT EXISTS (
    SELECT 1 FROM climate_normals n
    WHERE n.location_id=l.id AND n.month=1 AND n.normal_year_from=1991 AND n.normal_year_to=2020
);

INSERT IGNORE INTO user_locations(user_id,location_id,is_favorite)
SELECT u.id,l.id,1
FROM users u CROSS JOIN locations l
WHERE u.email='admin@meteoclima.local';
