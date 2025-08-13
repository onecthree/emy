<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Siswa;
use App\Models\Periodic;
use App\Models\Quiz;
use App\Models\Question;
use App\Enums\QuizType;
use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {

    }

    public function __run(): void
    {
        // Periodic::create([
        //     'from_year' => 2025,
        //     'to_year' => 2026,
        // ]);

        // admin
        $userData = [
            'name' => 'Admin',
            'username' => 'asd',
            'email' => 'asd@asd.asd',
            'role' => 'admin',
            'status' => 'Aktif',
            'password' => bcrypt('asd'),
        ];

        $user = User::updateOrCreate(['email' => 'info@belajar.com'], $userData);
        $asd = $user;

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('admin');

        Jurusan::create([
            'nama' => 'IPS (Ilmu Pengetahuan Sosial)',
        ]);

        Jurusan::create([
            'nama' => 'IPA (Ilmu Pengetahuan Alam)',
        ]);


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

        // Super Admin
        $userData = [
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'super@belajar.com',
            'role' => 'Super Admin',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'super@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Super Admin');

        // Murid
        $userData = [
            'kelas_id' => 1,
            'name' => 'Murid',
            'username' => 'Murid',
            'email' => 'murid@belajar.com',
            'role' => 'Murid',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'murid@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Murid');

        // Guru
        $userData = [
            'name' => 'Guru',
            'username' => 'Guru',
            'email' => 'guru@belajar.com',
            'role' => 'guru',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'guru@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Guru');

        $mataPelajaran = MataPelajaran::create([
            'nama' => 'Fisika',
            'deskripsi' => 'Ilmu alam yang mempelajari materi beserta gerak dan perilakunya dalam lingkup ruang dan waktu, bersamaan dengan konsep yang berkaitan seperti energi dan gaya.',
            'status' => 'Aktif',
            'guru_id' => $user->id,
        ]);

        // Kepala Sekolah
        $userData = [
            'name' => 'Kepala Sekolah',
            'username' => 'kepsek',
            'email' => 'kepsek@belajar.com',
            'role' => 'Kepala Sekolah',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'kepsek@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Kepala Sekolah');

        // Staf
        $userData = [
            'name' => 'Staf',
            'username' => 'staf',
            'email' => 'staf@belajar.com',
            'role' => 'Staf',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'staf@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Staf');

        // Orang Tua
        $userData = [
            'name' => 'Orang Tua',
            'username' => 'orangtua',
            'email' => 'ortu@belajar.com',
            'role' => 'Orang Tua',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'ortu@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Orang Tua');

        // Guest
        $userData = [
            'name' => 'Guest',
            'username' => 'guest',
            'email' => 'guest@belajar.com',
            'role' => 'Guest',
            'status' => 'Aktif',
            'password' => bcrypt('Bismillah'),
        ];

        $user = User::updateOrCreate(['email' => 'guest@belajar.com'], $userData);

        if ($user->wasRecentlyCreated) {
            $this->command->info('Data User ' . $user->name . ' has been saved.');
        } else {
            // Jika data sudah ada dan diperbaharui
            $this->command->info('Data User ' . $user->name . ' has been updated.');
        }

        $user->assignRole('Guest');

        $_userId = User::create([
            'name' => 'Putri Ariana',
            'username' => 'siswa1@asd.asd',
            'email' => 'siswa1@asd.asd',
            'email_verified_at' => new \DateTime('now'),
            'password' => Hash::make('asd'),
        ]);

        Siswa::create([
            'user_id' => $_userId->id,
            'periodic_id' => 1,
            'kelas_id' => 1,
            'nisn' => 123,
            'nama' => 'Putri Ariana',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => \Carbon\Carbon::now(),
            'alamat' => 'asd',
            'jenjang' => 'SMA',
        ]);


        $_userId = User::create([
            'name' => 'Arif Hasan',
            'username' => 'siswa2@asd.asd',
            'email' => 'siswa2@asd.asd',
            'email_verified_at' => new \DateTime('now'),
            'password' => Hash::make('asd'),
        ]);

        Siswa::create([
            'user_id' => $_userId->id,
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
