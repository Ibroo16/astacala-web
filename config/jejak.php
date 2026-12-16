<?php

return [
    /*
    | Link unduh APK Android.
    | APK terlalu besar untuk GitHub, jadi pilih salah satu:
    |  1. Unggah file ke server: public/downloads/JejakDiAtasLangit.apk (otomatis terdeteksi), atau
    |  2. Isi JEJAK_APK_URL di .env dengan link lain (Google Drive, GitHub Release, dll).
    */
    'apk_url'  => env('JEJAK_APK_URL'),
    'apk_file' => 'downloads/JejakDiAtasLangit.apk',

    'guide_pdf' => 'downloads/Buku_Panduan_Jejak_di_Atas_Langit.pdf',
];
