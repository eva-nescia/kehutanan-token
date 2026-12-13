# Product Requirements Document (PRD) — Hutan GUGUGAGA

| Field | Details |
| :--- | :--- |
| **Product overview** | Hutan GUGUGAGA — Consolidated Public Forestry Statistics Portal |
| **Target date** | February 2, 2026 |
| **Document status** | DRAFT |
| **Team members** | Exsel Octaviand Gosal<br>Andi Muhammad Rakha Zulkarnain |
| **Designs** | [Figma (UI Wireframe & Layout)](https://www.figma.com/design/TgYmiDUjVdB6k5aO7C6snW/Untitled?node-id=0-1&p=f&t=l1H11t3yWQ5OkfLO-0) |
| **Work tracker** | [Jira (`KE` Project)](https://student-team-siseve.atlassian.net/jira/software/projects/KE/boards/36/backlog) |

---

## Objective

* **Context:** User ingin mengetahui data-data terkait kehutanan yang ada di Indonesia melalui website Kementerian Kehutanan. Tetapi, statistik di website utama kehutanan tidak memiliki sitasi yang bisa diverifikasi langsung dari website utama dan user harus mencari di dua website database kehutanan sendiri untuk verifikasi info paling up to date. Data dari kedua dataset juga sering tidak sama dengan data yang dipaparkan di website utama kehutanan, atau statistik yang dipaparkan ada di satu dataset tetapi tidak ada di dataset yang setelahnya.
* **Goals:** User ingin adanya transparansi data yang dipaparkan pada website Kementerian Kehutanan tanpa adanya perbedaan data dengan sumber lain serta memberikan data perkembangan terbaru secara konsisten.

---

## Success Metrics

| Goal | Metric |
| :--- | :--- |
| User menginginkan data statistik dari dataset dengan website utama sama dan yang paling baru. | 100% data dari halaman utama cocok dengan data di dataset dan sudah merupakan data yang paling baru dari cutoff date. |
| User menginginkan data statistik di halaman utama dapat diverifikasi langsung tanpa harus mencari sumber datanya sendiri. | 100% data dari halaman utama memiliki link atau sitasi ke sumber dari datasetnya. |
| User menginginkan website publik untuk data statistik hanya 1 agar user tidak perlu verifikasi 2x apabila ada 2 website untuk menghindari perbedaan data. | 1 website publik sebagai dataset tanpa ada website duplikat. |

---

## Assumptions

* **User Assumptions:**
  * User ingin mencari dan mengetahui apakah data yang dilampirkan pada halaman utama valid atau tidak.
  * User ingin langsung mendapatkan data yang diinginkan tanpa perlu melakukan validasi data terlalu dalam, karena sumbernya hanya 1 yang sudah lengkap dan rinci.
  * User tidak ingin diarahkan ke halaman eksternal baru lagi dan hanya ingin apa yang ditampilkan pada halaman utama sudah tervalidasi dengan sumber yang jelas.
* **Technical Constraints:**
  * Data yang dicantumkan pada website sumber saat ini tidak memiliki kepastian terkait validitas dan sinkronisasinya.
* **Business Goals:**
  * Memberikan informasi terbaru dan relevan terkait perkembangan hutan di Indonesia untuk memperkuat kepercayaan publik dan transparansi data kehutanan.

---

## Milestones

[**Jira Roadmap (`KE`):**](https://docs.google.com/spreadsheets/d/1lNKPmaLUA2I7XZGbubh5dOHNkiBoG524/edit?gid=1430370009#gid=1430370009)

---

## Requirements

| Requirement | User Story | Importance | Jira Issue | Notes |
| :--- | :--- | :--- | :--- | :--- |
| Angka statistik pada halaman utama (`kehutanan.go.id`) harus sesuai dengan dataset rujukan dan mencantumkan periode/tanggal batas data (cutoff) yang jelas. | Sebagai user publik, peneliti, atau mahasiswa, saya ingin angka statistik di halaman utama sesuai dengan dataset rujukan dan menampilkan periode datanya, agar saya tidak membaca angka yang salah atau mengira data lama sebagai data terbaru. | HIGH | `KE-2` | **Must** — Mengacu pada ketidaksesuaian angka & periode data di Evidence Memo (misalnya Pengunjung Kawasan Konservasi, Produksi Kayu Bulat PBPH, dan Nilai Ekspor). |
| Setiap item statistik pada halaman utama harus memiliki tautan atau sitasi langsung ke sumber dataset resminya. | Sebagai user yang ingin memverifikasi data, saya ingin melihat sitasi atau tautan langsung ke dataset dari setiap statistik di halaman utama, agar saya bisa mengecek sumbernya tanpa harus mencari sendiri di situs lain. | MEDIUM | `KE-11` | **Must** — Mengacu pada temuan tidak adanya referensi/tautan sumber langsung di beranda `kehutanan.go.id`. |
| Menyatukan/menghilangkan portal dataset duplikat (`forestix.nebulasolution.net` vs `statistik.kehutanan.go.id`) serta menjaga konsistensi indikator statistik antar pembaruan dataset. | Sebagai user yang mengolah data kehutanan, saya ingin hanya ada satu sumber dataset publik yang konsisten dan tidak menghilangkan indikator yang sudah ada sebelumnya, agar saya tidak perlu memverifikasi dua situs yang datanya bertentangan. | MEDIUM | `KE-18` | **Should** — Mengacu pada perbedaan data/skema antar situs dan statistik yang muncul di satu dataset namun tidak ada di dataset berikutnya. |

---

## Out of Scope

Login attempts, vulnerability exploitation, load testing, scraping behind authentication, or disclosure of suspected security issues outside the class channel.

---

## Design

* [Figma (UI Wireframe & Prototype Layout)](https://www.figma.com/design/TgYmiDUjVdB6k5aO7C6snW/Untitled?node-id=0-1&p=f&t=l1H11t3yWQ5OkfLO-0)

---

## Open Questions

| Question | Answer | Date Answered |
| :--- | :--- | :--- |
| Dataset mana yang dianggap benar jika angka di kedua portal berbeda (misal Produksi Kayu Bulat PBPH)? | Mencari statistik tersebut di website Badan Pusat Statistik Indonesia (BPS), lalu membandingkan dengan kedua portal dataset untuk menentukan mana yang paling cocok. | 1 Januari, 2026 |
| Bagaimana menangani indikator statistik yang hilang atau berubah skema antar versi pembaruan dataset? | Menerapkan versi API/dataset berstandar (versioning) serta menyediakan dokumentasi pemetaan (changelog) indikator secara konsisten. | 1 Januari, 2026 |
| Apa mekanisme fallback jika tautan sitasi rujukan mengalami rujukan rusak (broken link) atau server down? | Menyediakan tautan ke arsip dataset permanen (DOI/persistent URL) serta salinan cadangan lokal di portal statistik resmi. | 15 Januari, 2026 |
| Bagaimana validasi otomatis dilakukan terhadap pembaruan data statistik real-time sebelum ditampilkan pada beranda? | Mengintegrasikan skrip validasi otomatis (data validation pipeline) yang mencocokkan nilai statistik dengan batas toleransi dan cutoff date sebelum dipublikasikan. | 20 Januari, 2026 |

---

## Reference Links

* https://www.kehutanan.go.id/
* https://www.bps.go.id/id/pressrelease?page=1
* https://forestix.nebulasolution.net/dataset?year_from=&year_to=&sort=latest&search=Jumlah+Produksi+Kayu+Bulat+PBPH
