<?php

/*
|--------------------------------------------------------------------------
| Konten portofolio Evi Fauziah (dua bahasa)
|--------------------------------------------------------------------------
| Teks dua bahasa ditulis ['en' => '...', 'id' => '...'].
| Teks yang sama di kedua bahasa cukup ditulis sebagai string biasa.
| Path gambar & video relatif terhadap folder public/.
*/

return [

    // true = tampilkan label ukuran poster (rasio + piksel yang disarankan) di tiap card proyek.
    // Ubah ke false kalau semua poster sudah selesai dibuat.
    'show_size' => false,

    'ui' => [
        'menu' => 'Menu',
        'hint' => ['en' => 'Click here', 'id' => 'Klik di sini'],
        'project' => ['en' => 'Projects & Certificates', 'id' => 'Proyek dan Sertifikat'],
        'about' => ['en' => 'About Me', 'id' => 'Tentang Saya'],
        'contact' => ['en' => 'Contact', 'id' => 'Kontak'],
        'theme' => ['en' => 'Theme', 'id' => 'Tema'],
        'language' => ['en' => 'Language', 'id' => 'Bahasa'],
        'worked_with' => ['en' => 'Learning and Growing With:', 'id' => 'Belajar dan Tumbuh Bersama:'],
        'all' => ['en' => 'All', 'id' => 'Semua'],
        'website' => 'Website',
        'uiux' => 'UI/UX',
        'excel' => 'Excel',
        'ml' => 'Machine Learning',
        'certificates' => ['en' => 'Certificates', 'id' => 'Sertifikat'],
        'tools' => ['en' => 'Tools', 'id' => 'Alat'],
        'back' => ['en' => 'Back', 'id' => 'Kembali'],
        'all_projects' => ['en' => 'All Projects', 'id' => 'Semua Proyek'],
        'download_cv' => ['en' => 'View CV', 'id' => 'Lihat CV'],
        'description' => ['en' => 'Description', 'id' => 'Deskripsi'],
        'problem' => ['en' => 'Problem', 'id' => 'Masalah'],
        'solution' => ['en' => 'Solution', 'id' => 'Solusi'],
        'result' => ['en' => 'Result', 'id' => 'Hasil'],
        'client_label' => ['en' => 'Client', 'id' => 'Tempat / Klien'],
        'tools_label' => ['en' => 'tools:', 'id' => 'tools:'],
        'links_label' => 'Links',
        'screens_label' => 'Gallery',
        'watch_demo' => ['en' => 'Watch the demo!', 'id' => 'Tonton demo-nya!'],
        'video_placeholder' => ['en' => 'Demo video — 16:9', 'id' => 'Video demo — 16:9'],
        'next_project' => ['en' => 'next project', 'id' => 'proyek berikutnya'],
    ],

    'profile' => [
        'name' => 'Evi Fauziah',
        'title' => 'Evi Fauziah — Portfolio',
        'intro' => [
            'en' => 'Hi, I’m Evi, an Informatics Engineering graduate. My interest in administration, data entry, and data analysis grew from my experience managing and processing data during college.',
            'id' => 'Hai, aku Evi, lulusan Teknik Informatika. Aku berminat di bidang administrasi, data entry, dan analisis data yang tumbuh dari pengalaman mengelola dan mengolah data semasa berkuliah.',
        ],
        'city' => 'Bandung',
        'country' => 'Indonesia',
        'cv' => 'assets/CV.pdf',
    ],

    // url null = otomatis memakai profile.cv
    'contacts' => [
        ['label' => 'LinkedIn',    'url' => 'https://www.linkedin.com/in/evi-fauziah', 'mono' => 'in'],
        ['label' => 'GitHub',      'url' => 'https://github.com/evi-fauziah',         'mono' => 'GH'],
        ['label' => 'Email',       'url' => 'mailto:evifauziah2022@gmail.com',         'mono' => '@'],
        ['label' => ['en' => 'View CV', 'id' => 'Lihat CV'], 'url' => null,            'mono' => 'CV'],
    ],

    // Marquee "Belajar Bersama" (logo = light mode, logo_dark = dark mode, url = link tujuan)
    'brands' => [
        [
            'name' => ['en' => 'Bangkit Academy Led by Google, GoTo, and Traveloka', 'id' => 'Bangkit Academy Led by Google, GoTo, dan Traveloka'],
            'logo' => 'assets/about/bangkit-academy.png',
            'logo_dark' => 'assets/about/bangkit-academy-white.png',
            'abbr' => 'B',
            'url' => 'https://id.wikipedia.org/wiki/Bangkit_Academy',
        ],
        [
            'name' => 'Keluarga Paduan Angklung (KEPANG)',
            'logo' => 'assets/about/kepang.png',
            'logo_dark' => 'assets/about/kepang-white.png',
            'abbr' => 'KP',
            'url' => 'https://www.instagram.com/kepang_utb/',
        ],
        [
            'name' => 'Universitas Teknologi Bandung (UTB)',
            'logo' => 'assets/about/utb.png',
            'logo_dark' => 'assets/about/utb-white.png',
            'abbr' => 'UTB',
            'url' => 'https://utb-univ.id/',
        ],
    ],

    // Gradasi kartu proyek. Index 0 dan 4 = gradasi terang (teks gelap).
    'gradients' => [
        'linear-gradient(160deg,#FBD6E6,#F7A6CB)',
        'linear-gradient(160deg,#2E2452,#160F22)',
        'linear-gradient(160deg,#B592FF,#6D3FD6)',
        'linear-gradient(160deg,#F7A6CB,#E8559A)',
        'linear-gradient(160deg,#E6DEFB,#B592FF)',
        'linear-gradient(160deg,#6D3FD6,#2A1450)',
    ],

    // Daftar Proyek
    // Ringkasan di halaman detail (rata tengah) membaca: logo/logo_dark + client, role, time, tools, links.
    // 'logo' dan 'logo_dark' boleh dihapus kalau project tidak punya logo.
    'projects' => [
        [
            'cat' => 'excel',
            'title' => ['en' => 'Tourist Arrivals Dashboard * Excel', 'id' => 'Dashboard Kunjungan Wisatawan * Excel'],
            'sub' => [
                'en' => 'Analysis of 2026 international tourist arrivals (January–October) from BPS data, using Excel formulas and summarized in a dashboard with monthly trends and regional share.',
                'id' => 'Analisis kunjungan wisatawan mancanegara 2026 (Januari–Oktober) dari data BPS menggunakan rumus Excel, dirangkum dalam dashboard berisi tren bulanan dan porsi per kawasan.',
            ],
            'place_label' => ['en' => 'Data Source', 'id' => 'Sumber Data'],
            'client' => 'Badan Pusat Statistik (BPS)',
            'time' => '2026',
            'year' => '2026',
            'role' => 'Data Analyst',
            'ratio' => '24/25',
            'grad' => 0,
            'tag' => 'Excel',
            'image' => 'assets/projects/thumb-projectexcel1.jpeg',
            'layout' => 'sheets',
            'goal' => [
                'en' => 'To practise Excel formulas on real data (BPS international tourist arrivals, January–October 2026) and summarise the results in a one-page dashboard.',
                'id' => 'Melatih penggunaan rumus Excel pada data nyata (kunjungan wisatawan mancanegara BPS, Januari–Oktober 2026) dan merangkum hasilnya dalam satu dashboard.',
            ],
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => ['Microsoft Office'],
            'links' => [
                [
                    'label' => ['en' => 'Download Excel', 'id' => 'Unduh Excel'],
                    'url' => 'assets/excel/Portofolio_Excel.xlsx',
                ],
            ],
            'screens' => [
                ['image' => 'assets/excel/master-data.png', 'caption' => 'Master Data'],
                ['image' => 'assets/excel/workspace.png', 'caption' => 'Workspace'],
                ['image' => 'assets/excel/dashboard.png', 'caption' => 'Dashboard'],
            ],
        ],
        [
            'cat' => 'ml',
            'title' => [
                'en' => 'Fruit & Vegetable Classification * Machine Learning',
                'id' => 'Klasifikasi Buah & Sayur * Machine Learning',
            ],
            'sub' => [
                'en' => 'A machine learning model that classifies fruit and vegetable images.',
                'id' => 'Model machine learning untuk mengklasifikasikan gambar buah dan sayur.',
            ],
            'ratio' => '24/25',
            'grad' => 2,
            'tag' => 'Machine Learning',
            'image' => 'assets/projects/thumb-klasifikasibuahsayur.jpeg',
            'layout' => 'sheets',
            'goal' => [
                'en' => 'To build a model that recognises the type of a fruit or vegetable and whether it is fresh or rotten from an image, using MobileNetV2 transfer learning. It covers 18 classes from 9 fruits and vegetables and reached 99% accuracy on 2,099 test images.',
                'id' => 'Membangun model yang mengenali jenis buah atau sayur beserta kondisinya (segar atau busuk) dari gambar, menggunakan transfer learning MobileNetV2. Model ini mencakup 18 kelas dari 9 jenis buah dan sayur, dengan akurasi 99% pada 2.099 gambar uji.',
            ],
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => ['Python', 'TensorFlow', 'Google Colab'],
            'links' => [
                [
                    'label' => ['en' => 'View on GitHub', 'id' => 'Lihat di GitHub'],
                    'url' => 'https://github.com/Evifa15/MachineLearning-IdentifikasiKesegaranBuahdanSayur',
                ],
            ],
            'screens' => [
                ['image' => 'assets/projects/ml/arsitektur.png', 'caption' => 'Arsitektur Model'],
                ['image' => 'assets/projects/ml/akurasi-loss.png', 'caption' => 'Akurasi & Loss'],
                ['image' => 'assets/projects/ml/confusion-matrix.png', 'caption' => 'Confusion Matrix'],
            ],
        ],
        [
            'cat' => 'sertifikat',
            'title' => ['en' => 'TOEFL Mock Test * Certificate', 'id' => 'Tes Simulasi TOEFL * Sertifikat'],
            'sub' => ['en' => 'A certificate for a mock TOEFL test taken on August 21, 2026.', 'id' => 'Sertifikat tes simulasi TOEFL yang diikuti pada 21 Agustus 2026.'],
            'layout' => 'certificate',
            'learned' => ['en' => 'Listening Comprehension, Structure and Written Expression, and Reading Comprehension and Vocabulary.', 'id' => 'Listening Comprehension, Structure and Written Expression, serta Reading Comprehension and Vocabulary.'],
            'score' => '504 (Listening 570, Structure 420, Reading 520)',
            'client' => 'Yayasan Bianglala Prima Edukasi',
            'time' => '2026',
            'ratio' => '24/25',
            'grad' => 3,
            'tag' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
            'image' => 'assets/projects/sertifikat/sertifikat-TOEFL.jpeg',
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => [],
            'links' => [],
            'screens' => [
                ['image' => 'assets/about/sertifikat-toefl-1.png', 'caption' => 'Certificate'],
            ],
        ],
        [
            'cat' => 'sertifikat',
            'title' => ['en' => 'Crash Course on Python * Certificate', 'id' => 'Crash Course on Python * Sertifikat'],
            'sub' => ['en' => 'Course certificate for Crash Course on Python, authorized by Google and offered through Coursera.', 'id' => 'Sertifikat kursus Crash Course on Python dari Google melalui Coursera.'],
            'layout' => 'certificate',
            'learned' => ['en' => 'Python basics: syntax, functions, loops, strings, lists, dictionaries, and an introduction to object-oriented programming.', 'id' => 'Dasar Python: sintaks, fungsi, perulangan, string, list, dictionary, dan pengenalan pemrograman berorientasi objek.'],
            'client' => 'Google · Coursera',
            'time' => 'Sep 2024',
            'ratio' => '24/25',
            'grad' => 4,
            'tag' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
            'image' => 'assets/projects/sertifikat/sertifikat-crashcoursepython.jpeg',
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => [],
            'links' => [],
            'screens' => [
                ['image' => 'assets/about/sertifikat-python-1.png', 'caption' => 'Certificate'],
            ],
        ],
        [
            'cat' => 'sertifikat',
            'title' => ['en' => 'Python and Operating System * Certificate', 'id' => 'Python dan Sistem Operasi * Sertifikat'],
            'sub' => ['en' => 'Course certificate for Using Python to Interact with the Operating System, authorized by Google and offered through Coursera.', 'id' => 'Sertifikat kursus Using Python to Interact with the Operating System dari Google melalui Coursera.'],
            'layout' => 'certificate',
            'learned' => ['en' => 'Working with files and processes, regular expressions, testing, and Bash scripting.', 'id' => 'Mengelola file dan proses, regular expression, pengujian program, dan skrip Bash.'],
            'client' => 'Google · Coursera',
            'time' => 'Sep 2024',
            'ratio' => '24/25',
            'grad' => 5,
            'tag' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
            'image' => 'assets/projects/sertifikat/sertifikat-pythonforos.jpeg',
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => [],
            'links' => [],
            'screens' => [
                ['image' => 'assets/about/sertifikat-python-2.png', 'caption' => 'Certificate'],
            ],
        ],
        [
            'cat' => 'sertifikat',
            'title' => ['en' => 'Bangkit Academy * Certificate', 'id' => 'Bangkit Academy * Sertifikat'],
            'sub' => ['en' => 'Certificate of completion for Bangkit Academy, a Google-led program, Machine Learning specialization (September 6 to December 31, 2024).', 'id' => 'Sertifikat kelulusan Bangkit Academy, program yang dipimpin Google, spesialisasi Machine Learning (6 September – 31 Desember 2024).'],
            'layout' => 'certificate',
            'learned' => ['en' => 'Python, machine learning, and TensorFlow, along with soft skills and English.', 'id' => 'Python, machine learning, dan TensorFlow, disertai soft skill dan bahasa Inggris.'],
            'client' => 'Google, GoTo, Traveloka',
            'time' => 'Jan 2025',
            'ratio' => '24/25',
            'grad' => 0,
            'tag' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
            'image' => 'assets/projects/sertifikat/sertifikat-bangkit.jpeg',
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => [],
            'links' => [],
            'screens' => [
                ['image' => 'assets/about/bangkit-certificate.jpg', 'caption' => 'Certificate'],
            ],
        ],
        [
            'cat' => 'sertifikat',
            'title' => ['en' => 'Microsoft Excel for Data Analytics * Certificate', 'id' => 'Microsoft Excel for Data Analytics * Sertifikat'],
            'sub' => ['en' => 'Certificate of participation for an AmanExcel online class held on December 29, 2026.', 'id' => 'Sertifikat keikutsertaan kelas online AmanExcel pada 29 Desember 2026.'],
            'layout' => 'certificate',
            'learned' => ['en' => 'Data analysis concepts, data preparation with Excel Tables, data cleaning, analytical formulas, and PivotTable reporting.', 'id' => 'Konsep analisis data, persiapan data dengan Excel Table, pembersihan data, rumus analisis, dan laporan ringkas dengan PivotTable.'],
            'client' => 'AmanExcel',
            'time' => 'Dec 2026',
            'ratio' => '24/25',
            'grad' => 1,
            'tag' => ['en' => 'Certificate', 'id' => 'Sertifikat'],
            'image' => 'assets/projects/sertifikat/sertifikat-amanexcel.jpeg',
            'figma_url' => null,
            'url' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => [],
            'links' => [],
            'screens' => [
                ['image' => 'assets/projects/sertifikat/sertifikat-amanexcel.jpeg', 'caption' => 'Certificate'],
            ],
        ],
        [
            'cat' => 'dummy',
            'title' => ['en' => 'Coming Soon', 'id' => 'Segera Hadir'],
            'sub' => ['en' => 'New project coming soon.', 'id' => 'Project baru segera hadir.'],
            'ratio' => '4/5',
            'grad' => 2,
            'tag' => ['en' => 'Coming Soon', 'id' => 'Segera Hadir'],
            'image' => null,
            'video' => null,
            'hide_video' => true,
            'tools' => [],
            'links' => [],
            'screens' => [],
        ],
    ],

    'tools' => [
        ['name' => 'Word', 'desc' => ['en' => 'Documents', 'id' => 'Dokumen'], 'image' => 'assets/projects/logo-word.png'],
        ['name' => 'PowerPoint', 'desc' => ['en' => 'Presentations', 'id' => 'Presentasi'], 'image' => 'assets/projects/logo-ppt.png'],
        ['name' => 'Excel', 'desc' => ['en' => 'Data and formulas', 'id' => 'Data dan rumus'], 'image' => 'assets/projects/logo-excel.png'],
        ['name' => 'Google Docs', 'desc' => ['en' => 'Collaborative documents', 'id' => 'Dokumen kolaboratif'], 'image' => 'assets/projects/logo-docs.png'],
        ['name' => 'Google Sheets', 'desc' => ['en' => 'Online spreadsheets', 'id' => 'Spreadsheet online'], 'image' => 'assets/projects/logo-sheets.png'],
        ['name' => 'Google Colab', 'desc' => ['en' => 'Python notebooks in the cloud', 'id' => 'Notebook Python di cloud'], 'image' => 'assets/projects/logo-colab.png'],
        ['name' => 'Python', 'desc' => ['en' => 'Data processing and machine learning', 'id' => 'Pengolahan data dan machine learning'], 'image' => 'assets/projects/logo-python.png'],
        ['name' => 'SQL', 'desc' => ['en' => 'Database queries', 'id' => 'Query basis data'], 'image' => 'assets/projects/logo-sql.png'],
    ],

    // Narasi halaman About Me. Boleh memakai <span class="i|k|h"> (i = miring, k = tebal, h = tulisan tangan pink).
    'story' => [
        [
            'en' => 'Hi, I’m <span class="i">Evi Fauziah</span>, a recent <span class="k">Informatics Engineering</span> graduate from <span class="k">Universitas Teknologi Bandung</span>.',
            'id' => 'Halo, saya <span class="i">Evi Fauziah</span>, lulusan baru <span class="k">Teknik Informatika</span> dari <span class="k">Universitas Teknologi Bandung</span>.',
        ],
        [
            'en' => 'I’m interested in <span class="k">administration, data entry, and data analysis</span>, which are relevant to my experience during college.',
            'id' => 'Saya tertarik pada bidang <span class="k">administrasi, data entry, dan analisis data</span> yang relevan dengan pengalaman saya semasa berkuliah.',
        ],
        [
            'en' => 'I graduated <span class="i">cum laude</span> with a <span class="k">3.87 GPA</span> and was honored as <span class="k">Best Graduate</span> of the <span class="k">Informatics Engineering program in the Faculty of Creative Industries</span>.',
            'id' => 'Saya lulus dengan predikat <span class="i">cum laude</span> (<span class="k">IPK 3,87</span>) dan dinobatkan sebagai <span class="k">wisudawan terbaik Program Studi Teknik Informatika, Fakultas Industri Kreatif</span>.',
        ],
        [
            'en' => 'During college, I joined <span class="k">Bangkit Academy</span>, a program led by <span class="k">Google, GoTo, and Traveloka</span>, focusing on Machine Learning. There I learned to <span class="k">prepare and process data</span> for model training and to evaluate the results.',
            'id' => 'Di sela perkuliahan, saya mengikuti <span class="k">Bangkit Academy</span>, program yang diinisiasi <span class="k">Google, GoTo, dan Traveloka</span>, dengan fokus Machine Learning. Di sana saya belajar <span class="k">menyiapkan dan mengolah data</span> untuk melatih model serta mengevaluasi hasilnya.',
        ],
        [
            'en' => 'Outside of class, I was active in <span class="k">Keluarga Paduan Angklung (KEPANG)</span>, a campus arts organization, where I worked as <span class="k">secretary</span> and later as <span class="k">president</span>.',
            'id' => 'Di luar akademik, saya aktif di <span class="k">Keluarga Paduan Angklung (KEPANG)</span>, organisasi kesenian kampus, sebagai <span class="k">staf sekretaris</span> hingga menjabat sebagai <span class="k">ketua umum</span>.',
        ],
        [
            'en' => 'I’m used to working with <span class="k">Microsoft Excel and Google Workspace</span>, and I’m also familiar with <span class="k">SQL</span>.',
            'id' => 'Saya terbiasa menggunakan <span class="k">Microsoft Excel dan Google Workspace</span>, serta familiar dengan <span class="k">SQL</span>.',
        ],
        [
            'en' => 'Right now, I’m open to opportunities as an <span class="k">administrator, data entry, or data analyst</span>. <span class="h">Still Learning, Always</span>',
            'id' => 'Saat ini saya terbuka untuk peluang di bidang <span class="k">administrasi, data entry, dan data analyst</span>. <span class="h">Masih belajar, selalu.</span>',
        ],
    ],

    // Halaman About Me. 'photos' = daftar path foto dokumentasi (boleh kosong).
    // Foto ditaruh di public/assets/about/ dan tampil dengan rasio aslinya.
    'sections' => [
        [
            'heading' => ['en' => 'Experience', 'id' => 'Pengalaman'],
            'entries' => [
                [
                    'time' => ['en' => 'Sep – Dec 2024', 'id' => 'Sep – Des 2024'],
                    'title' => 'Machine Learning · Bangkit Academy 2024 (MSIB)',
                    'desc' => [
                        'en' => 'Completed an intensive program led by Google, GoTo, and Traveloka, focusing on Machine Learning. Earned Full Graduate status with an average score of 85.30 (Grade A).',
                        'id' => 'Mengikuti pelatihan intensif yang diinisiasi Google, GoTo, dan Traveloka dengan fokus pada Machine Learning. Lulus penuh (Full Graduate) dengan nilai rata-rata 85,30 (Grade A).',
                    ],
                    'photos' => ['assets/about/bangkit-1.jpg', 'assets/about/bangkit-2.png'],
                ],
                [
                    'time' => '2024',
                    'title' => ['en' => 'President · KEPANG (Student Activity Unit)', 'id' => 'Ketua Umum · Unit Kegiatan Mahasiswa (KEPANG)'],
                    'desc' => [
                        'en' => 'Led all KEPANG activities for the 2024 period, including planning and overseeing work programs, running regular rehearsals, preparing performances on campus and for external invitations, mentoring members, and serving as the main contact for outside parties.',
                        'id' => 'Memimpin dan mengoordinasikan seluruh kegiatan UKM KEPANG periode 2024. Tanggung jawab mencakup menyusun dan mengawal program kerja, memimpin latihan rutin, menyiapkan pementasan di kampus maupun undangan eksternal, membina anggota, serta menjadi penghubung dengan pihak eksternal.',
                    ],
                    'photos' => ['assets/about/kepang-ketua-1.jpg', 'assets/about/kepang-2.jpg'],
                ],
                [
                    'time' => '2023',
                    'title' => ['en' => 'Secretary · KEPANG (Student Activity Unit)', 'id' => 'Sekretaris · Unit Kegiatan Mahasiswa (KEPANG)'],
                    'desc' => [
                        'en' => 'Managed KEPANG’s administration for the 2023 period, including writing event proposals and reports and handling internal and external correspondence.',
                        'id' => 'Mengelola administrasi organisasi UKM KEPANG periode 2023. Tanggung jawab mencakup menyusun proposal dan laporan kegiatan, serta mengelola surat-menyurat internal dan eksternal.',
                    ],
                    'photos' => ['assets/about/kepang-sekretaris-1.jpg', 'assets/about/kepang-sekretaris-2.jpg'],
                ],
            ],
        ],
        [
            'heading' => ['en' => 'Education', 'id' => 'Pendidikan'],
            'entries' => [
                [
                    'time' => '2022 – 2026',
                    'title' => 'Universitas Teknologi Bandung',
                    'desc' => [
                        'en' => 'Bachelor of Computer Science (S.Kom.) in Informatics Engineering, GPA 3.87/4.00, with a concentration in Creative Information Development (CID).',
                        'id' => 'Sarjana Komputer (S.Kom.), Teknik Informatika, IPK 3,87/4,00, Konsentrasi Creative Information Development (CID).',
                    ],
                    'photos' => ['assets/about/kampus-2.jpg'],
                ],
                [
                    'time' => '2019 – 2022',
                    'title' => 'SMAN 1 Ciawi, Tasikmalaya',
                    'desc' => [
                        'en' => 'Science major, with an average score of 91.17/100.',
                        'id' => 'Jurusan MIPA, nilai rata-rata 91,17 / 100.',
                    ],
                    'photos' => ['assets/about/SMA.jpg'],
                ],
            ],
        ],
        [
            'heading' => ['en' => 'Activity Certificates', 'id' => 'Sertifikat Kegiatan'],
            'entries' => [
                ['time' => '2023 – 2024', 'title' => ['en' => 'President · KEPANG UTB', 'id' => 'Ketua Umum · KEPANG UTB'], 'desc' => ['en' => 'Organization · Keluarga Paduan Angklung, Universitas Teknologi Bandung', 'id' => 'Organisasi · Keluarga Paduan Angklung, Universitas Teknologi Bandung'], 'photos' => ['assets/about/sertifikat-organisasi.jpg']],
                ['time' => ['en' => 'Oct 2023', 'id' => 'Okt 2023'], 'title' => ['en' => 'Admin · National Seminar IT Holic 5.0', 'id' => 'Admin · Seminar Nasional IT Holic 5.0'], 'desc' => ['en' => 'Volunteer as Admin · HIMATIF STT Bandung', 'id' => 'Volunteer sebagai Admin · HIMATIF STT Bandung'], 'photos' => ['assets/about/sertifikat-volunteer.jpg']],
            ],
        ],
        [
            'heading' => ['en' => 'Achievements', 'id' => 'Pencapaian'],
            'entries' => [
                [
                    'time' => '2026',
                    'title' => ['en' => 'Best Graduate, S1 Informatics Engineering', 'id' => 'Wisudawan Terbaik, S1 Teknik Informatika'],
                    'desc' => [
                        'en' => 'Assessed based on GPA, length of study, academic and organizational involvement, ethics, and final project.',
                        'id' => 'Dinilai berdasarkan IPK, masa studi, keaktifan akademik, keaktifan organisasi, etika, dan tugas akhir.',
                    ],
                    'photos' => ['assets/about/lulusan-terbaik-1.png', 'assets/about/utb-1.jpg', 'assets/about/Certificate-Wisudawan-Terbaik.jpg'],
                ],
                [
                    'time' => '2026',
                    'title' => ['en' => 'Cum Laude Graduate', 'id' => 'Lulusan Cum Laude'],
                    'desc' => [
                        'en' => 'Awarded for a GPA of 3.87/4.00.',
                        'id' => 'Dinilai berdasarkan IPK, dengan perolehan 3,87/4,00.',
                    ],
                    'photos' => ['assets/about/cumlaude-1.png'],
                ],
                [
                    'time' => '2025',
                    'title' => ['en' => 'Bangkit Academy Full Graduate (Grade A)', 'id' => 'Full Graduate Bangkit Academy (Grade A)'],
                    'desc' => [
                        'en' => 'Completed Bangkit 2024 Batch 2 focusing on Machine Learning as a Full Graduate, with an average score of 85.30 (Grade A).',
                        'id' => 'Menyelesaikan program Bangkit 2024 Batch 2 pada fokus Machine Learning sebagai Full Graduate dengan nilai rata-rata 85,30 (Grade A).',
                    ],
                    'photos' => ['assets/about/bangkit-certificate.jpg', 'assets/about/bangkit-transcript.jpg'],
                ],
            ],
        ],
    ],
];
