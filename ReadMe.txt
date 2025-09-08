Template Name 	: Arina
Modified		: July, 25 2017 by Erwan Setyo Budi (erwans818@gmail.com)
Version			: SLiMS 8 Akasia


Penggunaan :
1. Extract arina - Template OPAC SLiMS 8 Akasia.zip kedalam folder template
2. Aktifkan template pada menu admin/system/theme
3. Kostumisasi pada :
	Run Gradient Animation 	: Disable
	Run Animation 			: Disable
	Gradient color			: Purple
	Background mode 		: none
4. Selesai

Mengaktifkan Gugus Pencarian (Search Clustering) Pada SLiMS 8 Akasia

1.Pastikan Pengaturan pada file sysconfig.inc.php bagian search clustering seperti ini
// Search clustering
$sysconf['enable_search_clustering'] = true;

2.Pastikan Pengaturan pada file sysconfig.inc.php bagian biblio indexing seperti ini
 * BIBLIO INDEXING
 */
$sysconf['index']['type'] = 'index'; // value can be 'default', 'index' OR 'sphinx'

3. Pastikan Pengaturan pada file sysconfig.local.inc.php bagian biblio indexing seperti ini
 * BIBLIO INDEXING
// define any other sysconfig variables below
$sysconf['index']['type'] = 'index

4. Index ulang Bibliografi dengan cara :
	- masuk sebgai admin
	- Menujulah ke menu system, pilih biblio  (indeks biblio)
	- Klik Update Index (Perbaharui Index)
	- Selesai.
5. Refresh Opac.
6. Selesai