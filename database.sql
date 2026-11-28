create DATABASE if not exists project_pweb_2026_k1;
use project_pweb_2026_k1;

create table if not exists categories(
    id int not null primary key AUTO_INCREMENT,
    name varchar(100) not null, description text null,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP              
);

create table if not exists users(
    id int not null primary key AUTO_INCREMENT,
    username varchar(50) not null UNIQUE,
    password varchar(255) not null,
    name varchar (255) not null,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

create table if not exists news(
    id int not null primary key AUTO_INCREMENT,
    title varchar(255) not null,
    content text not null,
    id_category int not null,
    id_user int not null,
    image varchar(255) null,
    slug varchar(255) not null UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN key (id_category) REFERENCES categories(id),
    FOREIGN key (id_user) REFERENCES users(id)
);

-- Data awal (user admin dipakai sebagai penulis berita, password: admin123)
insert ignore into users (id, username, password, name) values
(1, 'admin', '$2y$10$n6uyCUlS5BEhxWi4VEBufehaacYpUawXlljQnYqWZI80tbofMw3O6', 'Administrator');

insert ignore into categories (id, name, description) values
(1, 'Kriminal', 'Berita seputar kriminal'),
(2, 'Gaya Hidup', 'Berita seputar gaya hidup'),
(3, 'Politik', 'Berita seputar politik'),
(4, 'Olahraga', 'Berita seputar olahraga');

-- Berita contoh (gambar sudah ada di folder uploads)
insert ignore into news (id, title, content, id_category, id_user, image, slug, created_at) values
(1, 'Axioo Berkolaborasi dengan JKT48',
 'Axioo menghadirkan kolaborasi spesial bersama JKT48. Para member tampil dengan busana bernuansa pastel dalam materi promosi kolaborasi ini.',
 2, 1, 'img_jkt48_axioo.webp', 'axioo-berkolaborasi-dengan-jkt48', NOW() - INTERVAL 6 DAY),
(2, 'Jalan-Jalan ke Toko Buku',
 'Menghabiskan akhir pekan di toko buku sambil melihat deretan novel klasik dan novel terbaru di rak.',
 2, 1, 'img_toko_buku.jpg', 'jalan-jalan-ke-toko-buku', NOW() - INTERVAL 3 WEEK),
(3, 'Testing',
 'Lorem ipsum dolor sit amet. Berita ini sengaja tanpa gambar untuk mencoba tampilan no-image.',
 4, 1, NULL, 'testing', NOW() - INTERVAL 3 WEEK);
