-- ============================
-- Mega jeu de données : 50 users, 60 livres réels, 60 films réels
-- Coller dans la DB où les tables existent (Utilisateur, Genre, Auteur, Livre, LivreAuteur, LivreGenre, Film, Acteur, FilmActeur,
-- Realisateur, FilmRealisateur, FilmGenre, Emprunt, Evaluation, Favoris, ListeAVoir)
-- ============================

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------
-- Genres (réutilisables)
-- ------------------------
INSERT INTO Genre (id_genre, nom_genre) VALUES
(1,'Science-Fiction'),
(2,'Action'),
(3,'Drame'),
(4,'Fantastique'),
(5,'Romance'),
(6,'Policier'),
(7,'Horreur'),
(8,'Aventure'),
(9,'Historique'),
(10,'Biographie'),
(11,'Comédie'),
(12,'Thriller'),
(13,'Mystère'),
(14,'Animation'),
(15,'Documentaire'),
(16,'Poésie'),
(17,'Nouvelles'),
(18,'Philosophie'),
(19,'Conte'),
(20,'Jeunesse');

-- ------------------------
-- Utilisateurs (50)
-- ------------------------
INSERT INTO Utilisateur (id_utilisateur, nom, prenom, email, mot_de_passe, role, date_inscription) VALUES
(1,'Halim','Reda','reda@example.com','hash1','admin','2025-08-01 09:00:00'),
(2,'Nguyen','Thanh','thanh@example.com','hash2','bibliothecaire','2025-08-02 10:00:00'),
(3,'Dupont','Sami','sami@example.com','hash3','utilisateur','2025-08-03 11:00:00'),
(4,'Martin','Lina','lina@example.com','hash4','utilisateur','2025-08-04 12:00:00'),
(5,'Bernard','Lucas','lucas.b@example.com','hash5','utilisateur','2025-08-05 13:00:00'),
(6,'Petit','Camille','camille.p@example.com','hash6','utilisateur','2025-08-06 14:00:00'),
(7,'Roux','Anis','anis.r@example.com','hash7','utilisateur','2025-08-07 15:00:00'),
(8,'Moreau','Nora','nora.m@example.com','hash8','utilisateur','2025-08-08 16:00:00'),
(9,'Lefevre','Yanis','yanis.l@example.com','hash9','utilisateur','2025-08-09 17:00:00'),
(10,'Garcia','Sara','sara.g@example.com','hash10','utilisateur','2025-08-10 18:00:00'),
(11,'Khan','Omar','omar.k@example.com','hash11','utilisateur','2025-08-11 09:10:00'),
(12,'Lopez','Maya','maya.l@example.com','hash12','utilisateur','2025-08-12 09:20:00'),
(13,'Ng','Kevin','kevin.ng@example.com','hash13','utilisateur','2025-08-13 09:30:00'),
(14,'Ramos','Elena','elena.r@example.com','hash14','utilisateur','2025-08-14 09:40:00'),
(15,'Silva','Pedro','pedro.s@example.com','hash15','utilisateur','2025-08-15 09:50:00'),
(16,'Ivanov','Nina','nina.i@example.com','hash16','utilisateur','2025-08-16 10:00:00'),
(17,'Schmidt','Paul','paul.s@example.com','hash17','utilisateur','2025-08-17 10:10:00'),
(18,'Bianchi','Luca','luca.b@example.com','hash18','utilisateur','2025-08-18 10:20:00'),
(19,'Müller','Anna','anna.m@example.com','hash19','utilisateur','2025-08-19 10:30:00'),
(20,'Kim','Jin','jin.k@example.com','hash20','utilisateur','2025-08-20 10:40:00'),
(21,'Singh','Asha','asha.s@example.com','hash21','utilisateur','2025-08-21 10:50:00'),
(22,'Chen','Wei','wei.c@example.com','hash22','utilisateur','2025-08-22 11:00:00'),
(23,'O''Connor','Fiona','fiona.o@example.com','hash23','utilisateur','2025-08-23 11:10:00'),
(24,'N''Diaye','Aminata','aminata.nd@example.com','hash24','utilisateur','2025-08-24 11:20:00'),
(25,'Hassan','Youssef','youssef.h@example.com','hash25','utilisateur','2025-08-25 11:30:00'),
(26,'Sato','Haruki','haruki.s@example.com','hash26','utilisateur','2025-08-26 11:40:00'),
(27,'Petrov','Igor','igor.p@example.com','hash27','utilisateur','2025-08-27 11:50:00'),
(28,'Dubois','Claire','claire.d@example.com','hash28','utilisateur','2025-08-28 12:00:00'),
(29,'Rossi','Giulia','giulia.r@example.com','hash29','utilisateur','2025-08-29 12:10:00'),
(30,'Alvarez','Diego','diego.a@example.com','hash30','utilisateur','2025-08-30 12:20:00'),
(31,'Young','Olivia','olivia.y@example.com','hash31','utilisateur','2025-09-01 08:00:00'),
(32,'Park','Min','min.p@example.com','hash32','utilisateur','2025-09-02 08:10:00'),
(33,'Andersson','Erik','erik.a@example.com','hash33','utilisateur','2025-09-03 08:20:00'),
(34,'Gonzalez','Isabel','isabel.g@example.com','hash34','utilisateur','2025-09-04 08:30:00'),
(35,'Lopez','Mateo','mateo.l@example.com','hash35','utilisateur','2025-09-05 08:40:00'),
(36,'Vargas','Sofia','sofia.v@example.com','hash36','utilisateur','2025-09-06 08:50:00'),
(37,'Kovacs','Zoltan','zoltan.k@example.com','hash37','utilisateur','2025-09-07 09:00:00'),
(38,'Nguyen','Linh','linh.n@example.com','hash38','utilisateur','2025-09-08 09:10:00'),
(39,'Brown','Ethan','ethan.b@example.com','hash39','utilisateur','2025-09-09 09:20:00'),
(40,'White','Grace','grace.w@example.com','hash40','utilisateur','2025-09-10 09:30:00'),
(41,'Lo','Jian','jian.l@example.com','hash41','utilisateur','2025-09-11 09:40:00'),
(42,'Silva','Ana','ana.s@example.com','hash42','utilisateur','2025-09-12 09:50:00'),
(43,'Rahman','Zara','zara.r@example.com','hash43','utilisateur','2025-09-13 10:00:00'),
(44,'Fischer','Noah','noah.f@example.com','hash44','utilisateur','2025-09-14 10:10:00'),
(45,'Gomez','Laura','laura.g@example.com','hash45','utilisateur','2025-09-15 10:20:00'),
(46,'Diaz','Carlos','carlos.d@example.com','hash46','utilisateur','2025-09-16 10:30:00'),
(47,'Hansen','Ida','ida.h@example.com','hash47','utilisateur','2025-09-17 10:40:00'),
(48,'Lam','Tuan','tuan.l@example.com','hash48','utilisateur','2025-09-18 10:50:00'),
(49,'Martinez','Paula','paula.m@example.com','hash49','utilisateur','2025-09-19 11:00:00'),
(50,'Singh','Raj','raj.s@example.com','hash50','utilisateur','2025-09-20 11:10:00');


-- ------------------------
-- Auteurs (60+ distincts, réels)
-- ------------------------
INSERT INTO Auteur (id_auteur, nom, prenom) VALUES
(1,'Rowling','J.K.'),
(2,'Tolkien','J.R.R.'),
(3,'Camus','Albert'),
(4,'Hemingway','Ernest'),
(5,'Sapkowski','Andrzej'),
(6,'Morrison','Toni'),
(7,'Orwell','George'),
(8,'Austen','Jane'),
(9,'Dickens','Charles'),
(10,'Marquez','Gabriel Garcia'),
(11,'Atwood','Margaret'),
(12,'King','Stephen'),
(13,'Christie','Agatha'),
(14,'Fitzgerald','F. Scott'),
(15,'Dostoevsky','Fyodor'),
(16,'Tolstoy','Leo'),
(17,'Kafka','Franz'),
(18,'Proust','Marcel'),
(19,'Lewis','C.S.'),
(20,'Gaiman','Neil'),
(21,'Bradbury','Ray'),
(22,'Salinger','J.D.'),
(23,'Golding','William'),
(24,'Shelley','Mary'),
(25,'Woolf','Virginia'),
(26,'Nabokov','Vladimir'),
(27,'Ishiguro','Kazuo'),
(28,'Camilleri','Andrea'),
(29,'Eco','Umberto'),
(30,'Huxley','Aldous'),
(31,'Verne','Jules'),
(32,'Conrad','Joseph'),
(33,'Welsh','Irvine'),
(34,'Cervantes','Miguel de'),
(35,'Plath','Sylvia'),
(36,'Defoe','Daniel'),
(37,'Steinbeck','John'),
(38,'Eliot','T.S.'),
(39,'Plato','--'),
(40,'Sartre','Jean-Paul'),
(41,'Beckett','Samuel'),
(42,'Lewis','C.S. (2)'),
(43,'Rushdie','Salman'),
(44,'Follett','Ken'),
(45,'Zafon','Carlos Ruiz'),
(46,'Rowling','Robert (test)'),
(47,'Goldman','William'),
(48,'Scott','Ridley'),
(49,'Spielberg','Steven'),
(50,'Kubrick','Stanley'),
(51,'Naguib','Mahfouz'),
(52,'Murakami','Haruki'),
(53,'DeLillo','Don'),
(54,'Pelevin','Viktor'),
(55,'Camilleri2','Andrea2'),
(56,'Saramago','Jose'),
(57,'Homer','--'),
(58,'Auyoung','Test'),
(59,'Borges','Jorge Luis'),
(60,'Mann','Thomas');


-- ------------------------
-- Livres (60) -- titre minimal + éditeur + année + image placeholder
-- ------------------------
INSERT INTO Livre (id_livre, titre, editeur, annee_publication, prix, nb_pages, image_couverture, theme, pays, langue, sous_titre, disponible) VALUES
(1,'Harry Potter and the Philosopher''s Stone','Bloomsbury',1997,18.90,223,'https://img.example/covers/hp1.jpg','Magie','UK','Anglais',NULL,TRUE),
(2,'The Lord of the Rings','Allen & Unwin',1954,29.90,1178,'https://img.example/covers/lotr.jpg','Quête','UK','Anglais',NULL,TRUE),
(3,'L''étranger','Gallimard',1942,9.50,123,'https://img.example/covers/etranger.jpg','Existentialisme','France','Français',NULL,TRUE),
(4,'The Old Man and the Sea','Charles Scribner''s Sons',1952,12.00,127,'https://img.example/covers/oldmansea.jpg','Mer','USA','Anglais',NULL,TRUE),
(5,'The Last Wish','SuperNowa',1993,14.00,288,'https://img.example/covers/lastwish.jpg','Fantastique','Pologne','Polonais',NULL,TRUE),
(6,'Beloved','Knopf',1987,16.00,324,'https://img.example/covers/beloved.jpg','Histoire','USA','Anglais',NULL,TRUE),
(7,'1984','Secker & Warburg',1949,8.99,328,'https://img.example/covers/1984.jpg','Dystopie','UK','Anglais',NULL,TRUE),
(8,'Pride and Prejudice','T. Egerton',1813,7.50,279,'https://img.example/covers/pride.jpg','Romance','UK','Anglais',NULL,TRUE),
(9,'Great Expectations','Chapman & Hall',1861,10.00,505,'https://img.example/covers/greatexp.jpg','Drame','UK','Anglais',NULL,TRUE),
(10,'One Hundred Years of Solitude','Harper & Row',1967,13.00,417,'https://img.example/covers/solitude.jpg','Magie réaliste','Colombie','Espagnol',NULL,TRUE),
(11,'The Handmaid''s Tale','McClelland & Stewart',1985,11.50,311,'https://img.example/covers/handmaid.jpg','Dystopie','Canada','Anglais',NULL,TRUE),
(12,'The Shining','Doubleday',1977,9.99,659,'https://img.example/covers/shining.jpg','Horreur','USA','Anglais',NULL,TRUE),
(13,'Murder on the Orient Express','Collins',1934,8.00,256,'https://img.example/covers/orient.jpg','Policier','UK','Anglais',NULL,TRUE),
(14,'The Great Gatsby','Scribner',1925,10.00,180,'https://img.example/covers/gatsby.jpg','Drame','USA','Anglais',NULL,TRUE),
(15,'Crime and Punishment','The Russian Messenger',1866,12.50,671,'https://img.example/covers/crime.jpg','Philosophie','Russie','Russe',NULL,TRUE),
(16,'War and Peace','The Russian Messenger',1869,19.90,1225,'https://img.example/covers/warpeace.jpg','Historique','Russie','Russe',NULL,TRUE),
(17,'The Metamorphosis','Kurt Wolff',1915,6.00,201,'https://img.example/covers/metamorphosis.jpg','Fantastique','Autriche','Allemand',NULL,TRUE),
(18,'In Search of Lost Time','Grasset',1913,20.00,4215,'https://img.example/covers/proust.jpg','Mémoire','France','Français',NULL,TRUE),
(19,'The Lion, the Witch and the Wardrobe','Geoffrey Bles',1950,8.50,208,'https://img.example/covers/narnia.jpg','Conte','UK','Anglais',NULL,TRUE),
(20,'American Gods','William Morrow',2001,14.00,465,'https://img.example/covers/americangods.jpg','Fantastique','USA','Anglais',NULL,TRUE),
(21,'Fahrenheit 451','Ballantine Books',1953,9.00,158,'https://img.example/covers/f451.jpg','Science-Fiction','USA','Anglais',NULL,TRUE),
(22,'The Catcher in the Rye','Little, Brown and Company',1951,8.50,214,'https://img.example/covers/catcher.jpg','Adolescence','USA','Anglais',NULL,TRUE),
(23,'Lord of the Flies','Faber and Faber',1954,9.00,224,'https://img.example/covers/lotf.jpg','Allégorie','UK','Anglais',NULL,TRUE),
(24,'Frankenstein','Lackington',1818,6.50,280,'https://img.example/covers/frankenstein.jpg','Horreur','UK','Anglais',NULL,TRUE),
(25,'Mrs Dalloway','Hogarth Press',1925,9.50,194,'https://img.example/covers/mrsdalloway.jpg','Psychologie','UK','Anglais',NULL,TRUE),
(26,'Lolita','Olympia Press',1955,10.00,336,'https://img.example/covers/lolita.jpg','Controversé','France','Anglais',NULL,TRUE),
(27,'Never Let Me Go','Faber and Faber',2005,11.50,288,'https://img.example/covers/neverletmego.jpg','Science-Fiction','UK','Anglais',NULL,TRUE),
(28,'The Name of the Rose','Bompiani',1980,13.00,512,'https://img.example/covers/nameofrose.jpg','Mystère','Italie','Italien',NULL,TRUE),
(29,'Brave New World','Chatto & Windus',1932,9.00,311,'https://img.example/covers/bravenew.jpg','Dystopie','UK','Anglais',NULL,TRUE),
(30,'Journey to the Centre of the Earth','Pierre-Jules Hetzel',1864,7.00,183,'https://img.example/covers/verne.jpg','Aventure','France','Français',NULL,TRUE),
(31,'Heart of Darkness','Blackwood''s Magazine',1899,8.50,152,'https://img.example/covers/heartdark.jpg','Aventure','UK','Anglais',NULL,TRUE),
(32,'Trainspotting','Secker & Warburg',1993,9.50,288,'https://img.example/covers/trainspotting.jpg','Drame','UK','Anglais',NULL,TRUE),
(33,'Don Quixote','Francisco de Robles',1605,12.00,863,'https://img.example/covers/donquixote.jpg','Conte','Espagne','Espagnol',NULL,TRUE),
(34,'The Bell Jar','Reynal & Hitchcock',1963,9.00,288,'https://img.example/covers/belljar.jpg','Roman','USA','Anglais',NULL,TRUE),
(35,'Robinson Crusoe','W. Taylor',1719,7.00,320,'https://img.example/covers/robinson.jpg','Aventure','UK','Anglais',NULL,TRUE),
(36,'Of Mice and Men','Covici Friede',1937,6.00,107,'https://img.example/covers/miceandmen.jpg','Drame','USA','Anglais',NULL,TRUE),
(37,'The Divine Comedy','Johann N. Patz',1320,22.00,798,'https://img.example/covers/divinecomedy.jpg','Poésie','Italie','Italien',NULL,TRUE),
(38,'The Stranger (English)','Gallimard',1942,9.50,123,'https://img.example/covers/etranger_en.jpg','Drame','France','Anglais',NULL,TRUE),
(39,'The Grapes of Wrath','Viking Press',1939,10.00,464,'https://img.example/covers/grapes.jpg','Historique','USA','Anglais',NULL,TRUE),
(40,'The Road','Alfred A. Knopf',2006,12.00,287,'https://img.example/covers/theroad.jpg','Post-apocalyptique','USA','Anglais',NULL,TRUE),
(41,'Siddhartha','Harper & Row',1922,7.50,152,'https://img.example/covers/siddhartha.jpg','Philosophie','Allemagne','Allemand',NULL,TRUE),
(42,'Midnight\'s Children','Jonathan Cape',1981,13.00,536,'https://img.example/covers/midnights.jpg','Historique','Inde','Anglais',NULL,TRUE),
(43,'The Kite Runner','Riverhead Books',2003,11.00,371,'https://img.example/covers/kiterunner.jpg','Drame','Afghanistan','Anglais',NULL,TRUE),
(44,'A Clockwork Orange','Secker & Warburg',1962,9.50,192,'https://img.example/covers/clockwork.jpg','Dystopie','UK','Anglais',NULL,TRUE),
(45,'The Shadow of the Wind','Planeta',2001,12.00,480,'https://img.example/covers/shadowwind.jpg','Mystère','Espagne','Espagnol',NULL,TRUE),
(46,'Blindness','Alfaguara',1995,10.00,352,'https://img.example/covers/blindness.jpg','Apocalyptique','Portugal','Portugais',NULL,TRUE),
(47,'The Odyssey','Ancient',-800,15.00,541,'https://img.example/covers/odyssey.jpg','Épopée','Grèce','Grec',NULL,TRUE),
(48,'The Iliad','Ancient',-760,15.00,704,'https://img.example/covers/iliad.jpg','Épopée','Grèce','Grec',NULL,TRUE),
(49,'Norwegian Wood','Kodansha',1987,11.00,296,'https://img.example/covers/norwegianwood.jpg','Romance','Japon','Japonais',NULL,TRUE),
(50,'The Brief Wondrous Life of Oscar Wao','Riverhead Books',2007,12.50,339,'https://img.example/covers/oscarwao.jpg','Historique','USA','Anglais',NULL,TRUE),
(51,'White Teeth','Vintage',2000,11.00,448,'https://img.example/covers/whiteteeth.jpg','Comédie sociale','UK','Anglais',NULL,TRUE),
(52,'The Master and Margarita','YMCA Press',1967,13.50,384,'https://img.example/covers/mastermargarita.jpg','Fantastique','Russie','Russe',NULL,TRUE),
(53,'The Hand of Fatima','HarperCollins',1997,10.00,320,'https://img.example/covers/fatima.jpg','Historique','UK','Anglais',NULL,TRUE),
(54,'Bel Canto','HarperCollins',2001,11.00,318,'https://img.example/covers/belcanto.jpg','Drame','USA','Anglais',NULL,TRUE),
(55,'The Name of the Rose (EN)','Harcourt',1983,13.00,512,'https://img.example/covers/nameofrose_en.jpg','Mystère','Italie','Anglais',NULL,TRUE),
(56,'The Wind-Up Bird Chronicle','Shinchosha',1994,12.00,607,'https://img.example/covers/windup.jpg','Fantastique','Japon','Japonais',NULL,TRUE),
(57,'The Trial','Die Schmiede',1925,9.00,255,'https://img.example/covers/trial.jpg','Absurd','Autriche','Allemand',NULL,TRUE),
(58,'Love in the Time of Cholera','Alfaguara',1985,10.00,348,'https://img.example/covers/cholera.jpg','Romance','Colombie','Espagnol',NULL,TRUE),
(59,'The Poisonwood Bible','HarperCollins',1998,11.50,546,'https://img.example/covers/poisonwood.jpg','Historique','USA','Anglais',NULL,TRUE),
(60,'A Tale of Two Cities','Chapman & Hall',1859,9.00,489,'https://img.example/covers/tale2cities.jpg','Historique','UK','Anglais',NULL,TRUE);

-- ------------------------
-- LivreAuteur (quelques mappings, on couvre la 60 auteurs ci-dessus approximativement)
-- ------------------------
INSERT INTO LivreAuteur (id_livre, id_auteur) VALUES
(1,1),(2,2),(3,3),(4,4),(5,5),(6,6),(7,7),(8,8),(9,9),(10,10),
(11,11),(12,12),(13,13),(14,14),(15,15),(16,16),(17,17),(18,18),(19,19),(20,20),
(21,21),(22,22),(23,23),(24,24),(25,25),(26,26),(27,27),(28,29),(29,30),(30,31),
(31,32),(32,33),(33,34),(34,35),(35,36),(36,37),(37,38),(38,3),(39,39),(40,40),
(41,41),(42,43),(43,44),(44,30),(45,45),(46,56),(47,57),(48,57),(49,52),(50,50),
(51,43),(52,52),(53,44),(54,49),(55,29),(56,52),(57,17),(58,10),(59,56),(60,14);

-- ------------------------
-- LivreGenre (quelques mappings)
-- ------------------------
INSERT INTO LivreGenre (id_livre, id_genre) VALUES
(1,4),(1,8),(2,8),(2,4),(3,3),(4,8),(5,4),(6,3),(7,1),(8,5),
(9,3),(10,4),(11,1),(12,7),(13,6),(14,3),(15,18),(16,9),(17,4),(18,3),
(19,19),(20,4),(21,1),(22,3),(23,3),(24,7),(25,3),(26,3),(27,1),(28,13),
(29,1),(30,8),(31,8),(32,3),(33,19),(34,3),(35,8),(36,3),(37,16),(38,3),
(39,9),(40,1),(41,18),(42,9),(43,3),(44,1),(45,13),(46,15),(47,19),(48,19),
(49,5),(50,9),(51,11),(52,4),(53,9),(54,3),(55,13),(56,4),(57,13),(58,5),
(59,9),(60,9);

-- ------------------------
-- Films (60) -- minimal metadata; image/trailer placeholders
-- ------------------------
INSERT INTO Film (id_film, titre, synopsis, infos_techniques, annee_production, theme, pays, langue, sous_titre, couleur, image_affiche, bande_annonce, duree, age_requis, disponible) VALUES
(1,'Inception','','IMAX',2010,'Rêves','USA','Anglais','Français',1,'https://img.example/posters/inception.jpg','https://youtube.com/watch?v=YoHD9XEInc0',148,12,TRUE),
(2,'Titanic','','35mm',1997,'Romance','USA','Anglais','Français',1,'https://img.example/posters/titanic.jpg','https://youtube.com/watch?v=kVrqfY6kSXI',195,10,TRUE),
(3,'The Revenant','','ARRI',2015,'Survie','USA','Anglais','Français',1,'https://img.example/posters/revenant.jpg','https://youtube.com/watch?v=LoebZZ8K5N0',156,16,TRUE),
(4,'Get Out','','Digital',2017,'Horreur','USA','Anglais','Français',1,'https://img.example/posters/getout.jpg','https://youtube.com/watch?v=DzfpyUB60YY',104,16,TRUE),
(5,'The Hobbit','','IMAX',2012,'Aventure','NZ','Anglais','Français',1,'https://img.example/posters/hobbit.jpg','https://youtube.com/watch?v=JTSoD4BBCJc',169,7,TRUE),
(6,'Psycho','','35mm',1960,'Policier','USA','Anglais','Français',0,'https://img.example/posters/psycho.jpg','https://youtube.com/watch?v=T6b2bJjZrYc',109,16,TRUE),
(7,'Alien','','35mm',1979,'Horreur','USA','Anglais','Français',1,'https://img.example/posters/alien.jpg','https://youtube.com/watch?v=LjLamj-b0I8',117,18,TRUE),
(8,'Interstellar','','IMAX',2014,'Science-Fiction','USA','Anglais','Français',1,'https://img.example/posters/interstellar.jpg','https://youtube.com/watch?v=zSWdZVtXT7E',169,10,TRUE),
(9,'The Godfather','','35mm',1972,'Crime','USA','Anglais','Français',1,'https://img.example/posters/godfather.jpg','https://youtube.com/watch?v=sY1S34973zA',175,16,TRUE),
(10,'The Dark Knight','','IMAX',2008,'Action','USA','Anglais','Français',1,'https://img.example/posters/darkknight.jpg','https://youtube.com/watch?v=EXeTwQWrcwY',152,12,TRUE),
(11,'Schindler''s List','','35mm',1993,'Historique','USA','Anglais','Français',0,'https://img.example/posters/schindler.jpg','https://youtube.com/watch?v=gG22XNhtnoY',195,16,TRUE),
(12,'Casablanca','','35mm',1942,'Romance','USA','Anglais','Français',0,'https://img.example/posters/casablanca.jpg','https://youtube.com/watch?v=bkC8vS_2NwI',102,10,TRUE),
(13,'The Matrix','','IMAX',1999,'Science-Fiction','USA','Anglais','Français',1,'https://img.example/posters/matrix.jpg','https://youtube.com/watch?v=vKQi3bBA1y8',136,12,TRUE),
(14,'Fight Club','','35mm',1999,'Drame','USA','Anglais','Français',0,'https://img.example/posters/fightclub.jpg','https://youtube.com/watch?v=SUXWAEX2jlg',139,16,TRUE),
(15,'The Shawshank Redemption','','35mm',1994,'Drame','USA','Anglais','Français',1,'https://img.example/posters/shawshank.jpg','https://youtube.com/watch?v=6hB3S9bIaco',142,12,TRUE),
(16,'Back to the Future','','35mm',1985,'Aventure','USA','Anglais','Français',1,'https://img.example/posters/bttf.jpg','https://youtube.com/watch?v=qvsgGtivCgs',116,7,TRUE),
(17,'Blade Runner','','35mm',1982,'Science-Fiction','USA','Anglais','Français',1,'https://img.example/posters/bladerunner.jpg','https://youtube.com/watch?v=eogpIG53Cis',117,12,TRUE),
(18,'The Silence of the Lambs','','35mm',1991,'Thriller','USA','Anglais','Français',0,'https://img.example/posters/silence.jpg','https://youtube.com/watch?v=W6Mm8Sbe__o',118,16,TRUE),
(19,'Jaws','','35mm',1975,'Horreur','USA','Anglais','Français',1,'https://img.example/posters/jaws.jpg','https://youtube.com/watch?v=U1fu_sA7XhE',124,12,TRUE),
(20,'The Social Network','','Digital',2010,'Drame','USA','Anglais','Français',1,'https://img.example/posters/socialnetwork.jpg','https://youtube.com/watch?v=lB95KLmpLR4',120,12,TRUE),
(21,'Gladiator','','35mm',2000,'Historique','USA','Anglais','Français',1,'https://img.example/posters/gladiator.jpg','https://youtube.com/watch?v=owK1qxDselE',155,12,TRUE),
(22,'Saving Private Ryan','','35mm',1998,'Guerre','USA','Anglais','Français',1,'https://img.example/posters/savingryan.jpg','https://youtube.com/watch?v=iwSK9G6Xv6M',169,16,TRUE),
(23,'The Lion King','','35mm',1994,'Animation','USA','Anglais','Français',1,'https://img.example/posters/lionking.jpg','https://youtube.com/watch?v=4sj1MT05lAA',88,0,TRUE),
(24,'Toy Story','','35mm',1995,'Animation','USA','Anglais','Français',1,'https://img.example/posters/toystory.jpg','https://youtube.com/watch?v=KYz2wyBy3kc',81,0,TRUE),
(25,'Spirited Away','','35mm',2001,'Animation','Japon','Japonais','Français',1,'https://img.example/posters/spirited.jpg','https://youtube.com/watch?v=ByXuk9QqQkk',125,7,TRUE),
(26,'Parasite','','Digital',2019,'Thriller','Corée','Coréen','Français',1,'https://img.example/posters/parasite.jpg','https://youtube.com/watch?v=5xH0HfJHsaY',132,16,TRUE),
(27,'Oldboy','','Digital',2003,'Thriller','Corée','Coréen','Français',0,'https://img.example/posters/oldboy.jpg','https://youtube.com/watch?v/2HkjrJ6IK5E',120,16,TRUE),
(28,'Amélie','','Digital',2001,'Comédie','France','Français','Français',1,'https://img.example/posters/amelie.jpg','https://youtube.com/watch?v=sECzJY07oFI',122,7,TRUE),
(29,'La Haine','','35mm',1995,'Drame','France','Français','Français',0,'https://img.example/posters/lahaine.jpg','https://youtube.com/watch?v=K2m7v1Zk8Os',98,12,TRUE),
(30,'Cinema Paradiso','','35mm',1988,'Drame','Italie','Italien','Français',0,'https://img.example/posters/paradiso.jpg','https://youtube.com/watch?v=vnH9GvT4h4k',155,7,TRUE),
(31,'The Pianist','','35mm',2002,'Historique','Poland','Polonais','Français',0,'https://img.example/posters/pianist.jpg','https://youtube.com/watch?v=u5Q9w8Y4B_s',150,16,TRUE),
(32,'Léon: The Professional','','35mm',1994,'Action','France','Français','Français',1,'https://img.example/posters/leon.jpg','https://youtube.com/watch?v=DcsirofJrlM',110,16,TRUE),
(33,'The Departed','','35mm',2006,'Policier','USA','Anglais','Français',1,'https://img.example/posters/departed.jpg','https://youtube.com/watch?v=iojhqm0JTW4',151,16,TRUE),
(34,'The Big Lebowski','','35mm',1998,'Comédie','USA','Anglais','Français',1,'https://img.example/posters/lebowski.jpg','https://youtube.com/watch?v=cd-go0oBF4Y',117,12,TRUE),
(35,'No Country for Old Men','','35mm',2007,'Thriller','USA','Anglais','Français',1,'https://img.example/posters/nocountry.jpg','https://youtube.com/watch?v=38A__WT3-o0',122,16,TRUE),
(36,'Mad Max: Fury Road','','35mm',2015,'Action','Australia','Anglais','Français',1,'https://img.example/posters/madmax.jpg','https://youtube.com/watch?v=hEJnMQG9ev8',120,12,TRUE),
(37,'The Terminator','','35mm',1984,'Action','USA','Anglais','Français',1,'https://img.example/posters/terminator.jpg','https://youtube.com/watch?v=k64P4l2Wmeg',107,12,TRUE),
(38,'The Social Dilemma','','Digital',2020,'Documentaire','USA','Anglais','Français',1,'https://img.example/posters/dilemma.jpg','https://youtube.com/watch?v=uaaC57tcci0',94,0,TRUE),
(39,'Moonlight','','Digital',2016,'Drame','USA','Anglais','Français',1,'https://img.example/posters/moonlight.jpg','https://youtube.com/watch?v=9NJj12tJ9T8',111,12,TRUE),
(40,'La La Land','','Digital',2016,'Comédie musicale','USA','Anglais','Français',1,'https://img.example/posters/lalaland.jpg','https://youtube.com/watch?v=0pdqf4P9MB8',128,7,TRUE),
(41,'Whiplash','','Digital',2014,'Drame','USA','Anglais','Français',1,'https://img.example/posters/whiplash.jpg','https://youtube.com/watch?v=7d_jQycdQGo',107,12,TRUE),
(42,'The Grand Budapest Hotel','','Digital',2014,'Comédie','USA','Anglais','Français',1,'https://img.example/posters/grandbudapest.jpg','https://youtube.com/watch?v=1Fg5iWmQjwk',100,10,TRUE),
(43,'Spartacus','','35mm',1960,'Historique','USA','Anglais','Français',0,'https://img.example/posters/spartacus.jpg','https://youtube.com/watch?v=zr6bKR2vDhg',197,12,TRUE),
(44,'Ben-Hur','','35mm',1959,'Historique','USA','Anglais','Français',0,'https://img.example/posters/benhur.jpg','https://youtube.com/watch?v=Yy3q2qk0p9I',212,12,TRUE),
(45,'The Wizard of Oz','','35mm',1939,'Fantastique','USA','Anglais','Français',1,'https://img.example/posters/oz.jpg','https://youtube.com/watch?v=PSZxmZmBfnU',102,0,TRUE),
(46,'Singin'' in the Rain','','35mm',1952,'Comédie musicale','USA','Anglais','Français',1,'https://img.example/posters/singin.jpg','https://youtube.com/watch?v=4KPTXpQehio',103,0,TRUE),
(47,'The Breakfast Club','','35mm',1985,'Adolescence','USA','Anglais','Français',1,'https://img.example/posters/breakfastclub.jpg','https://youtube.com/watch?v=9gH4bBv6-k8',97,12,TRUE),
(48,'Metropolis','','35mm',1927,'Science-Fiction','Germany','Allemand','Français',0,'https://img.example/posters/metropolis.jpg','https://youtube.com/watch?v=6D9Qw7U5WgU',153,12,TRUE),
(49,'A Separation','','Digital',2011,'Drame','Iran','Persan','Français',0,'https://img.example/posters/aseparation.jpg','https://youtube.com/watch?v=6e_dR2l8m68',123,12,TRUE),
(50,'The Intouchables','','Digital',2011,'Comédie','France','Français','Français',1,'https://img.example/posters/intouchables.jpg','https://youtube.com/watch?v=34WIbmXkewU',112,10,TRUE),
(51,'Rashomon','','35mm',1950,'Drame','Japon','Japonais','Français',0,'https://img.example/posters/rashomon.jpg','https://youtube.com/watch?v=vr6wG4S2f0Y',88,12,TRUE),
(52,'Seven Samurai','','35mm',1954,'Aventure','Japon','Japonais','Français',0,'https://img.example/posters/sevensamurai.jpg','https://youtube.com/watch?v=7mw8c3vY0Vk',207,12,TRUE),
(53,'City of God','','35mm',2002,'Drame','Brazil','Portugais','Français',0,'https://img.example/posters/cityofgod.jpg','https://youtube.com/watch?v=ioUE_5wpg_E',130,16,TRUE),
(54,'Pan''s Labyrinth','','35mm',2006,'Fantastique','Espagne','Espagnol','Français',1,'https://img.example/posters/panslab.jpg','https://youtube.com/watch?v=Eof7k3LQ2kI',118,16,TRUE),
(55,'The Lives of Others','','35mm',2006,'Thriller','Germany','Allemand','Français',0,'https://img.example/posters/livesofothers.jpg','https://youtube.com/watch?v=Q2iK4oYK4k4',137,12,TRUE),
(56,'A Prophet','','35mm',2009,'Drame','France','Français','Français',0,'https://img.example/posters/aprophet.jpg','https://youtube.com/watch?v=0zQYt4KQf6U',155,16,TRUE),
(57,'The Wizard','','Digital',2019,'Documentaire','USA','Anglais','Français',1,'https://img.example/posters/wizarddoc.jpg','https://youtube.com/watch?v=docsample',90,0,TRUE),
(58,'The Handmaiden','','Digital',2016,'Thriller','Corée','Coréen','Français',0,'https://img.example/posters/handmaiden.jpg','https://youtube.com/watch?v=KAK5wB1f3Z8',144,16,TRUE),
(59,'Hotel Rwanda','','35mm',2004,'Historique','UK','Anglais','Français',0,'https://img.example/posters/hotelrwanda.jpg','https://youtube.com/watch?v=V3kx2xFGJcc',121,12,TRUE),
(60,'Mulholland Drive','','Digital',2001,'Mystère','USA','Anglais','Français',0,'https://img.example/posters/mulholland.jpg','https://youtube.com/watch?v=Y9U9oyaej_A',147,16,TRUE);

-- ------------------------
-- Acteurs (60 approx) -- many real names
-- ------------------------
INSERT INTO Acteur (id_acteur, nom, prenom) VALUES
(1,'DiCaprio','Leonardo'),
(2,'Winslet','Kate'),
(3,'Hardy','Tom'),
(4,'Phoenix','Joaquin'),
(5,'Hanks','Tom'),
(6,'De Niro','Robert'),
(7,'Pacino','Al'),
(8,'Brando','Marlon'),
(9,'Ford','Harrison'),
(10,'Jolie','Angelina'),
(11,'Pitt','Brad'),
(12,'Hopkins','Anthony'),
(13,'Clooney','George'),
(14,'Streep','Meryl'),
(15,'Damon','Matt'),
(16,'Neeson','Liam'),
(17,'Washington','Denzel'),
(18,'Ledger','Heath'),
(19,'Carell','Steve'),
(20,'DiCaprio','Leonardo2'),
(21,'Kurosawa','Taro'),
(22,'Tarantino','Quentin'),
(23,'Stallone','Sylvester'),
(24,'Cruise','Tom'),
(25,'Remarque','Test'),
(26,'Fassbender','Michael'),
(27,'Magneto','Test2'),
(28,'Bale','Christian'),
(29,'Hepburn','Audrey'),
(30,'Russell','Kurt'),
(31,'Mifune','Toshiro'),
(32,'Dafoe','Willem'),
(33,'Shim','Song'),
(34,'Lee','Bruce'),
(35,'Dong','Actor'),
(36,'Seo','Actor'),
(37,'Guillermo','Actor'),
(38,'Fiennes','Ralph'),
(39,'Sutherland','Kiefer'),
(40,'Lang','Fritz'),
(41,'Rene','Actor'),
(42,'Mirren','Helen'),
(43,'Isla','Fisher'),
(44,'Madsen','Michael'),
(45,'Gassot','Test3'),
(46,'Fiennes','Joseph'),
(47,'Gordon','Cillian'),
(48,'Del Toro','Benicio'),
(49,'Gosling','Ryan'),
(50,'Ellen','Actor'),
(51,'Song','Actor'),
(52,'Kim','Actor'),
(53,'Rami','Actor'),
(54,'Shannon','Aaron'),
(55,'Sutherland2','Donald'),
(56,'Desplat','Composer'),
(57,'McGregor','Ewan'),
(58,'Cumberbatch','Benedict'),
(59,'Hoffman','Dustin'),
(60,'GuillermoD','Actor');

-- ------------------------
-- FilmActeur (sample mappings)
-- ------------------------
INSERT INTO FilmActeur (id_film, id_acteur, role_nom) VALUES
(1,1,'Dom Cobb'),
(1,3,'Eames'),
(2,1,'Jack Dawson'),
(2,2,'Rose DeWitt'),
(3,1,'Hugh Glass'),
(4,4,'Chris Washington'),
(5,9,'Bilbo Baggins'),
(6,19,'Norman Bates'),
(7,7,'Ripley'),
(8,11,'Cooper'),
(9,6,'Vito Corleone'),
(10,28,'Bruce Wayne'),
(11,5,'Oskar Schindler'),
(12,29,'Ilsa Lund'),
(13,18,'Neo'),
(14,59,'Tyler Durden'),
(15,15,'Andy Dufresne'),
(16,16,'Marty McFly'),
(17,28,'Deckard'),
(18,12,'Hannibal Lecter'),
(19,31,'Brody'),
(20,13,'Mark Zuckerberg'),
(21,38,'Maximus'),
(22,39,'Captain Miller'),
(23,49,'Simba'),
(24,50,'Woody (voix)'),
(25,57,'Chihiro (voix)'),
(26,52,'Ki-taek'),
(27,52,'Oh Dae-su'),
(28,42,'Amélie'),
(29,33,'Saidou'),
(30,46,'Alfredo'), 
(31,32,'Wladyslaw Szpilman'),
(32,2,'Mathilda (lead)'),
(33,6,'Billy Costigan'),
(34,43,'The Dude'),
(35,11,'Anton Chigurh'),
(36,36,'Furiosa'),
(37,24,'Kyle Reese'),
(38,56,'Expert'),
(39,59,'Chiron'),
(40,49,'Sebastian'),
(41,54,'Andrew Neiman'),
(42,22,'M. Gustave'),
(43,21,'Spartacus'),
(44,44,'Messala'),
(45,45,'Dorothy'),
(46,46,'Don Lockwood'),
(47,47,'Bender'),
(48,31,'Rotwang'),
(49,51,'Nadia'),
(50,48,'Count Dracula (doc)'), 
(51,21,'Tajomaru'),
(52,31,'Kikuchiyo'),
(53,33,'Rocket'), 
(54,60,'Ofelia'), 
(55,40,'Gerd Wiesler'),
(56,43,'Malarna'), 
(57,37,'Docu Narrator'),
(58,52,'Sook-hee'),
(59,38,'Paul Rusesabagina'),
(60,1,'Betty Elms');

-- ------------------------
-- Réalisateurs (sample)
-- ------------------------
INSERT INTO Realisateur (id_realisateur, nom, prenom) VALUES
(1,'Nolan','Christopher'),
(2,'Cameron','James'),
(3,'Iñárritu','Alejandro'),
(4,'Peele','Jordan'),
(5,'Jackson','Peter'),
(6,'Hitchcock','Alfred'),
(7,'Scott','Ridley'),
(8,'Spielberg','Steven'),
(9,'Kubrick','Stanley'),
(10,'Wes','Anderson'),
(11,'Ku','Toshiro'),
(12,'Bong','Joon-ho'),
(13,'Park','Chan-wook'),
(14,'Jean','Luc'),
(15,'Fincher','David'),
(16,'Coen','Joel'),
(17,'Goria','Test'),
(18,'Gillian','Test2'),
(19,'Gonzalez','Test3'),
(20,'Tarantino','Quentin');

-- ------------------------
-- FilmRealisateur (mappings)
-- ------------------------
INSERT INTO FilmRealisateur (id_film, id_realisateur) VALUES
(1,1),(8,1),(2,2),(3,3),(4,4),(5,5),(6,6),(7,9),(9,8),(10,15),
(11,8),(12,6),(13,9),(14,15),(15,16),(16,17),(17,7),(18,15),(19,6),(20,15),
(21,5),(22,8),(23,5),(24,8),(25,12),(26,12),(27,13),(28,14),(29,14),(30,8),
(31,3),(32,18),(33,15),(34,16),(35,15),(36,17),(37,19),(38,20),(39,15),(40,20),
(41,15),(42,10),(43,5),(44,6),(45,6),(46,10),(47,16),(48,9),(49,11),(50,1),
(51,11),(52,11),(53,15),(54,13),(55,15),(56,14),(57,8),(58,13),(59,5),(60,1);

-- ------------------------
-- FilmGenre (mappings) partial
-- ------------------------
INSERT INTO FilmGenre (id_film, id_genre) VALUES
(1,1),(1,2),(2,5),(2,3),(3,3),(3,1),(4,7),(5,8),(6,6),(7,7),
(8,1),(9,6),(10,2),(11,9),(12,5),(13,1),(14,3),(15,3),(16,8),
(17,1),(18,12),(19,7),(20,3),(21,9),(22,9),(23,14),(24,14),(25,14),
(26,12),(27,12),(28,11),(29,3),(30,3),(31,9),(32,2),(33,6),(34,11),
(35,12),(36,2),(37,2),(38,15),(39,3),(40,11),(41,3),(42,11),(43,9),
(44,9),(45,4),(46,11),(47,11),(48,1),(49,1),(50,15),(51,3),(52,8),
(53,3),(54,4),(55,12),(56,3),(57,15),(58,12),(59,9),(60,13);

-- ------------------------
-- Emprunts (sample)
-- ------------------------
INSERT INTO Emprunt (id_emprunt, id_utilisateur, type_ressource, id_ressource, date_emprunt, date_retour_prevu, date_retour_effectif) VALUES
(1,3,'livre',1,'2025-09-01','2025-09-15',NULL),
(2,4,'film',2,'2025-09-05','2025-09-19','2025-09-18'),
(3,5,'film',1,'2025-09-20','2025-10-04',NULL),
(4,6,'livre',10,'2025-09-02','2025-09-16','2025-09-10'),
(5,7,'film',8,'2025-08-20','2025-09-03','2025-09-01');

-- ------------------------
-- Evaluations (sample)
-- ------------------------
INSERT INTO Evaluation (id_evaluation, id_utilisateur, type_ressource, id_ressource, note, critique, date_evaluation) VALUES
(1,3,'livre',1,5,'Classique, super lecture.','2025-09-10 12:00:00'),
(2,4,'film',1,5,'Incroyable visuel.','2025-09-12 18:30:00'),
(3,3,'film',2,4,'Très émouvant.','2025-08-01 10:00:00'),
(4,2,'livre',2,5,'Épique.','2025-09-01 09:00:00'),
(5,5,'film',8,5,'Voyage spatial ouf.','2025-09-15 20:00:00');

-- ------------------------
-- Favoris (sample)
-- ------------------------
INSERT INTO Favoris (id_utilisateur, type_ressource, id_ressource, date_ajout) VALUES
(3,'film',1,'2025-09-11 10:00:00'),
(3,'livre',1,'2025-09-11 10:01:00'),
(4,'film',8,'2025-09-15 12:00:00'),
(5,'livre',10,'2025-09-16 12:10:00'),
(6,'film',26,'2025-09-17 14:00:00');

-- ------------------------
-- ListeAVoir (watchlist) (sample)
-- ------------------------
INSERT INTO ListeAVoir (id_utilisateur, id_film, date_ajout) VALUES
(3,5,'2025-09-20 08:00:00'),
(4,1,'2025-09-22 09:10:00'),
(7,26,'2025-09-25 11:00:00'),
(8,54,'2025-09-26 17:00:00');

SET FOREIGN_KEY_CHECKS = 1;
