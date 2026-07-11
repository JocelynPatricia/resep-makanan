/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 8.0.30 : Database - db_resepmakanan
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_resepmakanan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_resepmakanan`;

/*Table structure for table `favorit` */

DROP TABLE IF EXISTS `favorit`;

CREATE TABLE `favorit` (
  `id_favorit` int NOT NULL AUTO_INCREMENT,
  `id_user` int DEFAULT NULL,
  `id_resep` int DEFAULT NULL,
  PRIMARY KEY (`id_favorit`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `favorit` */

insert  into `favorit`(`id_favorit`,`id_user`,`id_resep`) values 
(10,NULL,3),
(11,NULL,5),
(12,NULL,1),
(13,NULL,2);

/*Table structure for table `resep` */

DROP TABLE IF EXISTS `resep`;

CREATE TABLE `resep` (
  `id_resep` int NOT NULL AUTO_INCREMENT,
  `nama_resep` varchar(100) NOT NULL,
  `waktu` varchar(50) NOT NULL,
  `deskripsi` text,
  `bahan` text,
  `langkah` text,
  `gambar` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_resep`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `resep` */

insert  into `resep`(`id_resep`,`nama_resep`,`waktu`,`deskripsi`,`bahan`,`langkah`,`gambar`) values 
(1,'Nasi Goreng Spesial','30 Menit','Nasi goreng dengan cita rasa gurih dan cocok untuk menu sehari-hari.','2 piring nasi putih dingin\r\n2 butir telur\r\n100 gram daging ayam fillet, potong dadu\r\n5 butir bakso sapi, iris tipis\r\n2 buah sosis, iris tipis\r\n3 siung bawang putih, cincang halus\r\n2 siung bawang merah, iris tipis\r\n2 buah cabai merah, iris serong (opsional)\r\n2 batang daun bawang, iris halus\r\n2 sdm kecap manis\r\n1 sdm saus tiram\r\n1 sdt kecap asin\r\n1 sdt garam\r\n1/2 sdt merica bubuk\r\n1/2 sdt kaldu bubuk\r\n2 sdm minyak goreng\r\nBawang goreng secukupnya\r\nIrisan mentimun secukupnya\r\nIrisan tomat secukupnya\r\nKerupuk sebagai pelengkap','Panaskan minyak goreng di dalam wajan dengan api sedang.\r\n\r\nTumis bawang putih dan bawang merah hingga harum dan berwarna keemasan.\r\n\r\nMasukkan potongan ayam, masak hingga berubah warna dan matang.\r\n\r\nTambahkan irisan bakso dan sosis, lalu aduk hingga tercampur rata.\r\n\r\nMasukkan telur, kemudian orak-arik hingga matang.\r\n\r\nTambahkan cabai merah jika suka rasa pedas, lalu tumis sebentar.\r\n\r\nMasukkan nasi putih, aduk hingga semua bahan tercampur rata.\r\n\r\nTambahkan kecap manis, saus tiram, kecap asin, garam, merica bubuk, dan kaldu bubuk.\r\n\r\nAduk terus hingga bumbu meresap dan warna nasi merata.\r\n\r\nMasukkan irisan daun bawang, aduk sekitar 1 menit hingga harum.\r\n\r\nCicipi rasa, lalu tambahkan bumbu jika diperlukan.\r\n\r\nAngkat nasi goreng dan sajikan di atas piring.\r\n\r\nTaburi bawang goreng di atas nasi goreng.\r\n\r\nLengkapi dengan irisan mentimun, tomat, kerupuk, dan telur mata sapi agar lebih nikmat.','nasigoreng.jpg'),
(2,'Bakso','60 Menit','Bakso sapi dengan kuah gurih yang hangat.','20 butir bakso sapi\r\n200 gram mie kuning\r\n100 gram bihun, seduh air panas\r\n2 liter air\r\n5 siung bawang putih, haluskan\r\n3 siung bawang merah, haluskan\r\n2 batang daun bawang, iris tipis\r\n2 batang seledri, iris halus\r\n1 sdt garam\r\n1 sdt gula pasir\r\n1 sdt merica bubuk\r\n1 sdt kaldu sapi bubuk\r\n2 sdm minyak goreng\r\nBawang goreng secukupnya\r\nSaus sambal secukupnya\r\nSaus tomat secukupnya\r\nKecap manis secukupnya\r\nSambal cabai secukupnya','Didihkan 2 liter air di dalam panci.\r\n\r\nPanaskan minyak goreng, lalu tumis bawang putih dan bawang merah hingga harum.\r\n\r\nMasukkan bumbu tumis ke dalam air yang telah mendidih.\r\n\r\nTambahkan garam, gula pasir, merica bubuk, dan kaldu sapi bubuk, lalu aduk hingga rata.\r\n\r\nMasukkan bakso sapi ke dalam kuah dan rebus selama 8–10 menit hingga bakso panas sempurna.\r\n\r\nMasukkan irisan daun bawang dan seledri, kemudian aduk sebentar.\r\n\r\nSiapkan mangkuk saji, lalu tata mie kuning dan bihun yang telah diseduh.\r\n\r\nSusun bakso di atas mie, kemudian siram dengan kuah panas.\r\n\r\nTaburkan bawang goreng agar aroma semakin harum.\r\n\r\nTambahkan saus sambal, saus tomat, kecap manis, dan sambal sesuai selera.\r\n\r\nBakso kuah spesial siap disajikan selagi hangat.','bakso.jpg'),
(3,'Mie Ayam','45 Menit','Mie ayam dengan topping ayam manis gurih.','200 gram mie telur\r\n250 gram daging ayam fillet, potong dadu kecil\r\n3 siung bawang putih, cincang halus\r\n4 siung bawang merah, iris tipis\r\n2 batang daun bawang, iris halus\r\n2 batang sawi hijau\r\n1 sdm kecap manis\r\n1 sdm kecap asin\r\n1 sdm saus tiram\r\n1 sdt garam\r\n1/2 sdt merica bubuk\r\n1/2 sdt gula pasir\r\n1 sdt kaldu ayam bubuk\r\n2 sdm minyak goreng\r\n700 ml kaldu ayam\r\nBawang goreng secukupnya\r\nSeledri iris secukupnya','Didihkan air dalam panci, lalu rebus mie telur hingga matang. Angkat dan tiriskan.\r\n\r\nRebus sawi hijau selama sekitar 1 menit, kemudian tiriskan.\r\n\r\nPanaskan minyak goreng di wajan dengan api sedang.\r\n\r\nTumis bawang putih dan bawang merah hingga harum dan berwarna keemasan.\r\n\r\nMasukkan potongan ayam, lalu masak hingga berubah warna dan matang.\r\n\r\nTambahkan kecap manis, kecap asin, saus tiram, garam, gula pasir, merica bubuk, dan kaldu ayam bubuk.\r\n\r\nAduk hingga bumbu meresap ke dalam ayam, kemudian tambahkan sedikit kaldu agar ayam tetap lembut.\r\n\r\nMasukkan irisan daun bawang, aduk sebentar lalu matikan api.\r\n\r\nSiapkan mangkuk saji, lalu tata mie yang telah direbus.\r\n\r\nTambahkan sawi hijau di samping mie.\r\n\r\nBeri tumisan ayam di atas mie secara merata.\r\n\r\nSiram dengan kuah kaldu ayam panas secukupnya.\r\n\r\nTaburkan bawang goreng dan seledri iris sebagai pelengkap.\r\n\r\nMie ayam siap disajikan selagi hangat.','mieayam.jpg'),
(4,'Ayam Geprek','35 Menit','Ayam goreng tepung yang digeprek dengan sambal pedas.','2 potong ayam fillet atau paha ayam\r\n3 siung bawang putih, haluskan\r\n1 sdt ketumbar bubuk\r\n1/2 sdt merica bubuk\r\n1 sdt garam\r\n1 butir telur\r\n100 gram tepung terigu\r\n50 gram tepung maizena\r\nMinyak goreng secukupnya\r\n\r\nBahan Sambal:\r\n10 buah cabai rawit merah\r\n5 buah cabai merah keriting\r\n3 siung bawang putih\r\n1/2 sdt garam\r\n1/2 sdt gula pasir\r\n2 sdm minyak panas\r\n\r\nPelengkap:\r\nNasi putih hangat\r\nTimun\r\nDaun selada','.Cuci bersih ayam, kemudian lumuri dengan bawang putih halus, ketumbar, merica, dan garam.\r\n\r\nDiamkan ayam selama 20–30 menit agar bumbu meresap.\r\n\r\nKocok telur di dalam mangkuk.\r\n\r\nCampurkan tepung terigu dan tepung maizena dalam wadah terpisah.\r\n\r\nCelupkan ayam ke dalam telur, kemudian baluri dengan campuran tepung hingga seluruh permukaan tertutup rata.\r\n\r\nPanaskan minyak goreng dengan api sedang.\r\n\r\nGoreng ayam hingga berwarna kuning keemasan dan matang sempurna, lalu tiriskan.\r\n\r\nRebus cabai dan bawang putih selama sekitar 3 menit agar sambal tidak terlalu langu.\r\n\r\nUlek cabai, bawang putih, garam, dan gula hingga halus.\r\n\r\nSiram sambal dengan minyak panas, lalu aduk hingga rata.\r\n\r\nLetakkan ayam goreng di atas cobek yang berisi sambal, kemudian geprek hingga sambal menempel pada ayam.\r\n\r\nSajikan ayam geprek bersama nasi putih hangat, irisan timun, dan daun selada.\r\n\r\nAyam geprek siap dinikmati selagi hangat.','ayamgeprek.jpg'),
(5,'Rawon','120 Menit','Masakan khas Jawa Timur dengan kuah hitam dari kluwek.','500 gram daging sapi (sandung lamur atau sengkel), potong dadu\r\n2 liter air\r\n5 lembar daun jeruk\r\n2 lembar daun salam\r\n2 batang serai, memarkan\r\n3 cm lengkuas, memarkan\r\n2 sdm minyak goreng\r\n1 sdt garam\r\n1 sdt gula pasir\r\n1 sdt kaldu sapi bubuk\r\n2 batang daun bawang, iris halus\r\n\r\nBumbu Halus:\r\n6 buah kluwek, ambil isinya\r\n8 siung bawang merah\r\n5 siung bawang putih\r\n4 butir kemiri, sangrai\r\n1 sdt ketumbar\r\n1/2 sdt merica bubuk\r\n2 cm kunyit, bakar\r\n2 cm jahe','Rebus daging sapi dalam 2 liter air hingga setengah empuk, lalu sisihkan kaldu rebusannya.\r\n\r\nHaluskan semua bumbu halus menggunakan blender atau ulekan hingga benar-benar lembut.\r\n\r\nPanaskan minyak goreng, lalu tumis bumbu halus hingga harum.\r\n\r\nMasukkan daun salam, daun jeruk, serai, dan lengkuas. Tumis hingga bumbu matang dan mengeluarkan aroma harum.\r\n\r\nMasukkan tumisan bumbu ke dalam panci berisi kaldu dan daging sapi.\r\n\r\nTambahkan garam, gula pasir, dan kaldu sapi bubuk, lalu aduk hingga rata.\r\n\r\nMasak dengan api kecil selama 45–60 menit hingga daging benar-benar empuk dan bumbu meresap.\r\n\r\nMasukkan irisan daun bawang, kemudian masak sekitar 2 menit.\r\n\r\nCicipi kuah dan sesuaikan rasa jika diperlukan.\r\n\r\nAngkat rawon dan sajikan dalam mangkuk.\r\n\r\nSajikan bersama nasi putih hangat, tauge pendek, telur asin, sambal, kerupuk udang, dan taburan bawang goreng agar lebih nikmat.','rawon.jpg'),
(6,'Rendang Daging','180 Menit','Masakan khas Minangkabau dengan santan dan rempah.','500 gram daging sapi, potong kotak\r\n1 liter santan kental\r\n5 lembar daun jeruk\r\n2 lembar daun kunyit\r\n2 batang serai, memarkan\r\n2 lembar daun salam\r\n8 siung bawang merah\r\n5 siung bawang putih\r\n5 buah cabai merah besar\r\n10 buah cabai merah keriting\r\n4 butir kemiri\r\n2 cm jahe\r\n2 cm lengkuas\r\n2 cm kunyit\r\n1 sdt ketumbar bubuk\r\n1 sdt garam\r\n1 sdt gula pasir\r\n2 sdm minyak goreng','Haluskan bawang merah, bawang putih, cabai, kemiri, jahe, lengkuas, kunyit, dan ketumbar.\r\n\r\nPanaskan minyak goreng, lalu tumis bumbu halus hingga harum.\r\n\r\nMasukkan daun jeruk, daun kunyit, daun salam, dan serai, lalu aduk hingga layu.\r\n\r\nMasukkan potongan daging sapi, aduk hingga berubah warna.\r\n\r\nTuangkan santan sedikit demi sedikit sambil terus diaduk agar santan tidak pecah.\r\n\r\nTambahkan garam dan gula pasir, lalu aduk hingga rata.\r\n\r\nMasak dengan api kecil selama 2–3 jam hingga kuah mengental dan bumbu meresap.\r\n\r\nAduk sesekali agar rendang tidak gosong di bagian bawah.\r\n\r\nMasak hingga santan mengering dan warna rendang menjadi cokelat kehitaman.\r\n\r\nAngkat dan sajikan bersama nasi putih hangat.','rendang.jpg'),
(7,'Soto Ayam','60 Menit','Soto ayam kuah kuning yang gurih dan segar.','500 gram ayam\r\n2 liter air\r\n100 gram bihun\r\n2 batang serai, memarkan\r\n3 lembar daun jeruk\r\n2 lembar daun salam\r\n5 siung bawang merah\r\n3 siung bawang putih\r\n3 butir kemiri\r\n2 cm kunyit\r\n2 cm jahe\r\n1 sdt garam\r\n1 sdt merica bubuk\r\n1 sdt gula pasir\r\n2 batang daun bawang\r\n2 batang seledri\r\nBawang goreng secukupnya\r\nJeruk nipis secukupnya','Rebus ayam hingga matang, lalu angkat dan suwir-suwir dagingnya.\r\n\r\nSaring kaldu rebusan agar bersih.\r\n\r\nHaluskan bawang merah, bawang putih, kemiri, kunyit, dan jahe.\r\n\r\nTumis bumbu halus hingga harum.\r\n\r\nMasukkan serai, daun salam, dan daun jeruk.\r\n\r\nMasukkan tumisan bumbu ke dalam kaldu.\r\n\r\nTambahkan garam, gula, dan merica.\r\n\r\nMasak selama 15 menit agar bumbu meresap.\r\n\r\nSiapkan bihun, suwiran ayam, daun bawang, dan seledri di mangkuk.\r\n\r\nSiram dengan kuah panas.\r\n\r\nTaburi bawang goreng dan beri perasan jeruk nipis sebelum disajikan.','sotoayam.jpg'),
(8,'Ayam Bakar','60 Menit','Ayam bakar dengan bumbu kecap yang manis gurih.','1 ekor ayam, potong menjadi 4 bagian\r\n5 siung bawang merah\r\n4 siung bawang putih\r\n3 butir kemiri\r\n2 cm kunyit\r\n2 cm jahe\r\n2 batang serai\r\n2 lembar daun salam\r\n3 sdm kecap manis\r\n1 sdt garam\r\n1 sdt gula merah\r\n300 ml air\r\n2 sdm minyak goreng','Haluskan bawang merah, bawang putih, kemiri, kunyit, dan jahe.\r\n\r\nTumis bumbu halus hingga harum.\r\n\r\nMasukkan serai dan daun salam.\r\n\r\nMasukkan potongan ayam lalu aduk hingga tercampur rata.\r\n\r\nTambahkan kecap manis, garam, gula merah, dan air.\r\n\r\nMasak hingga ayam empuk dan bumbu meresap.\r\n\r\nAngkat ayam lalu bakar di atas bara api atau teflon.\r\n\r\nOlesi ayam dengan sisa bumbu selama proses pembakaran.\r\n\r\nBakar hingga kedua sisi berwarna kecokelatan.\r\n\r\nSajikan bersama sambal dan lalapan.','ayambakar.jpg'),
(9,'Gado-Gado','30 Menit','Aneka sayuran dengan saus kacang yang lezat.','100 gram kangkung\r\n100 gram tauge\r\n100 gram kol\r\n2 buah kentang rebus\r\n1 buah tahu goreng\r\n1 papan tempe goreng\r\n2 butir telur rebus\r\nTimun secukupnya\r\n\r\nBumbu Kacang:\r\n200 gram kacang tanah goreng\r\n3 siung bawang putih\r\n5 buah cabai merah\r\n2 sdm gula merah\r\n1 sdt garam\r\n2 sdm air asam jawa\r\n200 ml air matang\r\n\r\nKerupuk secukupnya','Rebus kangkung, tauge, dan kol hingga matang lalu tiriskan.\r\n\r\nRebus kentang dan telur hingga matang.\r\n\r\nPotong tahu, tempe, kentang, dan telur sesuai selera.\r\n\r\nHaluskan kacang tanah, bawang putih, cabai, gula merah, garam, dan air asam.\r\n\r\nTambahkan air sedikit demi sedikit hingga menjadi saus kacang yang kental.\r\n\r\nSusun sayuran, kentang, tahu, tempe, dan telur di atas piring.\r\n\r\nSiram dengan saus kacang secara merata.\r\n\r\nTambahkan kerupuk dan bawang goreng sebagai pelengkap.\r\n\r\nGado-gado siap disajikan.','gadogado.jpg'),
(10,'Opor Ayam','90 Menit','Ayam dengan kuah santan gurih khas Indonesia.','1 ekor ayam, potong menjadi 8 bagian\r\n800 ml santan\r\n2 batang serai, memarkan\r\n3 lembar daun salam\r\n4 lembar daun jeruk\r\n5 siung bawang merah\r\n4 siung bawang putih\r\n4 butir kemiri\r\n2 cm kunyit\r\n2 cm jahe\r\n2 cm lengkuas\r\n1 sdt ketumbar bubuk\r\n1 sdt garam\r\n1 sdt gula pasir\r\n2 sdm minyak goreng','Haluskan bawang merah, bawang putih, kemiri, kunyit, jahe, lengkuas, dan ketumbar.\r\n\r\nPanaskan minyak, lalu tumis bumbu hingga harum.\r\n\r\nMasukkan serai, daun salam, dan daun jeruk.\r\n\r\nMasukkan potongan ayam, aduk hingga berubah warna.\r\n\r\nTuangkan santan sambil terus diaduk perlahan agar tidak pecah.\r\n\r\nTambahkan garam dan gula pasir.\r\n\r\nMasak dengan api kecil selama 30–40 menit hingga ayam empuk dan bumbu meresap.\r\n\r\nAduk sesekali agar santan tidak pecah.\r\n\r\nKoreksi rasa sesuai selera.\r\n\r\nAngkat dan sajikan opor ayam bersama nasi hangat, ketupat, atau lontong.','oporayam.jpg');

/*Table structure for table `user` */

DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `user` */

insert  into `user`(`id_user`,`username`,`password`) values 
(1,'admin','12345'),
(4,'salik','12345'),
(5,'zidni','12345'),
(6,'ardan','12345'),
(7,'celyn','12345'),
(8,'kurniawan','12345');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
