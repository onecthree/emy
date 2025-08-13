<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserGenGenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'username' => 'asd',
            'email' => 'asd@asd.asd',
            'role' => 'admin',
            'status' => 'Aktif',
            'password' => bcrypt('asd'),
        ]);
        $user->assignRole('admin');

        /* {{ Jurusan */
        Jurusan::create([
            'nama' => 'IPS (Ilmu Pengetahuan Sosial)',
        ]);

        Jurusan::create([
            'nama' => 'IPA (Ilmu Pengetahuan Alam)',
        ]);        
        /* Jurusan }} */

        Kelas::create([
            'jurusan_id' => 1,
            'periodic_id' => 1,
            'nama' => 'A',
            'tingkat' => '10',
            'jenjang' => 'SMA',
        ]);
        
        Kelas::create([
            'jurusan_id' => 2,
            'periodic_id' => 1,
            'nama' => 'A',
            'tingkat' => '10',
            'jenjang' => 'SMA',
        ]);

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'super@belajar.com',
            'role' => 'admin',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ]);

        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'super@belajar.com',
            'role' => 'admin',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ]);

        $mataPelajaran = MataPelajaran::create([
            'nama' => 'Fisika',
            'deskripsi' => 'Ilmu alam yang mempelajari materi beserta gerak dan perilakunya dalam lingkup ruang dan waktu, bersamaan dengan konsep yang berkaitan seperti energi dan gaya.',
            'status' => 'Aktif',
            'guru_id' => $user->id,
        ]);

        $user = User::create([
            'name' => 'Putri Ariana',
            'username' => 'siswa1@asd.asd',
            'email' => 'siswa1@asd.asd',
            'email_verified_at' => new \DateTime('now'),
            'password' => bcrypt('asd'),
        ]);

        Siswa::create([
            'user_id' => $user->id,
            'periodic_id' => 1,
            'kelas_id' => 1,
            'nisn' => 123,
            'nama' => 'Putri Ariana',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => \Carbon\Carbon::now(),
            'alamat' => 'asd',
            'jenjang' => 'SMA',
        ]);
        
        $user = User::create([
            'name' => 'Arif Hasan',
            'username' => 'siswa2@asd.asd',
            'email' => 'siswa2@asd.asd',
            'email_verified_at' => new \DateTime('now'),
            'password' => bcrypt('asd'),
        ]);

        Siswa::create([
            'user_id' => $user->id,
            'periodic_id' => 1,
            'kelas_id' => 1,
            'nisn' => 123,
            'nama' => 'Arif Hasan',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => \Carbon\Carbon::now(),
            'alamat' => 'asd',
            'jenjang' => 'SMA',
        ]);

        $quiz = Quiz::create([
            'user_id' => $asd->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'title' => 'Kuis IPA Kelas XI - FISIKA I (Pilihan Ganda)',
            'type' => QuizType::MultipleChoice,
            'total_questions' => 5,
        ]);

        $qs = [
            'Besaran fisika yang diukur dengan alat ukur amperemeter adalah?',
            'Alat ukur yang digunakan untuk mengukur suhu dalam sistem internasional (SI) adalah?',
            'Alat ukur yang digunakan untuk mengukur tekanan udara adalah?',
            'Besaran fisika yang diukur dalam kilogram adalah?',
            'Satuan SI untuk mengukur kecepatan adalah?',
        ];
        $as = [
            [
                'Massa',
                'Panjang',
                'Arus listrik',
                'Suhu',
                'Tekanan',
            ],
            [
                'Termometer',
                'Barometer',
                'Hidrometer',
                'Tachometer',
                'Mikroskop',
            ],
            [
                'Voltmeter',
                'Amperemeter',
                'Barometer',
                'Termometer',
                'Mikroskop',
            ],
            [
                'Massa',
                'Panjang',
                'Arus listrik',
                'Suhu',
                'Tekanan',
            ],
            [
                'Meter per detik',
                'Kilogram per meter kubik',
                'Detik per meter',
                'Meter per kilogram',
                'Hertz per detik',  
            ],
        ];
        $kk = [2, 0, 2, 0, 0];
        for( $i = 0; $i < 5; $i += 1 ) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'no' => $i + 1,
                'question' => $qs[$i],
                'type' => QuizType::MultipleChoice,
                'multiple_choice_answer' => $as[$i],
                'multiple_choice_answered' => $kk[$i],
            ]);
        }

        /* -- essay -- */

        $quiz = Quiz::create([
            'user_id' => $asd->id,
            'mata_pelajaran_id' => $mataPelajaran->id,
            'title' => 'Kuis IPA Kelas XI - FISIKA I (Esai)',
            'type' => QuizType::Essay,
            'total_questions' => 5,
        ]);


        $qs = [
            'Besaran fisika yang diukur dengan alat ukur voltmeter adalah?',
            'Besaran fisika yang diukur dalam kelvin adalah?',
            'Satuan SI untuk mengukur frekuensi adalah?',
            'Berapa notasi ilmiah yang terbentuk dari 0,0000000012?',
            'Apa yang menjadi komponen utama struktur virus?',
        ];
        $as = [
            'Tegangan listrik',
            'Temperatur',
            'Hertz',
            '1,2 x 10e-9',
            'Asam nukleat dan protein',
        ];
        for( $i = 0; $i < 5; $i += 1 ) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'no' => $i + 1,
                'question' => $qs[$i],
                'type' => QuizType::Essay,
                'essay_answer' => $as[$i],
            ]);
        }
    }
}
