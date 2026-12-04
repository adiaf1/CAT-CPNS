<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CatSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Option labels for each question.
     *
     * @var list<string>
     */
    protected const OPTION_LABELS = ['A', 'B', 'C', 'D', 'E'];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();
        $categories = $this->seedCategories();
        $this->seedQuestions($categories);
        $this->seedExampleExam($categories);
    }

    /**
     * Create one admin account and one peserta account.
     */
    protected function seedUsers(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin CPNS',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'active_session_id' => null,
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'peserta@example.com'],
            [
                'name' => 'Peserta CPNS',
                'password' => Hash::make('password'),
                'role' => 'peserta',
                'active_session_id' => null,
                'email_verified_at' => now(),
            ],
        );
    }

    /**
     * Create the three default SKD CPNS categories.
     *
     * @return array<string, Category>
     */
    protected function seedCategories(): array
    {
        $definitions = [
            ['code' => 'TWK', 'name' => 'Tes Wawasan Kebangsaan', 'passing_grade' => 65],
            ['code' => 'TIU', 'name' => 'Tes Intelegensi Umum', 'passing_grade' => 80],
            ['code' => 'TKP', 'name' => 'Tes Karakteristik Pribadi', 'passing_grade' => 166],
        ];

        $categories = [];

        foreach ($definitions as $definition) {
            $categories[$definition['code']] = Category::updateOrCreate(
                ['code' => $definition['code']],
                [
                    'name' => $definition['name'],
                    'passing_grade' => $definition['passing_grade'],
                ],
            );
        }

        return $categories;
    }

    /**
     * Seed at least five sample questions with five options (A-E) per category.
     *
     * @param  array<string, Category>  $categories
     */
    protected function seedQuestions(array $categories): void
    {
        foreach ($this->questionData() as $code => $questions) {
            $category = $categories[$code];

            foreach ($questions as $questionData) {
                $question = $category->questions()->create([
                    'question_text' => $questionData['question_text'],
                    'explanation' => $questionData['explanation'] ?? null,
                    'is_active' => true,
                ]);

                $question->options()->createMany(
                    $this->buildOptions($code, $questionData),
                );
            }
        }
    }

    /**
     * Build five options (A-E) for a question with the appropriate scoring.
     *
     * @param  array<string, mixed>  $questionData
     * @return list<array{option_label: string, option_text: string, score: int}>
     */
    protected function buildOptions(string $categoryCode, array $questionData): array
    {
        $options = [];

        foreach (self::OPTION_LABELS as $index => $label) {
            if ($categoryCode === 'TKP') {
                // TKP: every option is valid; scores are distributed 1-5.
                $score = $questionData['scores'][$index];
            } else {
                // TWK/TIU: correct option scores 5, all others 0.
                $score = $label === $questionData['correct'] ? 5 : 0;
            }

            $options[] = [
                'option_label' => $label,
                'option_text' => $questionData['options'][$index],
                'score' => $score,
            ];
        }

        return $options;
    }

    /**
     * Create one example exam together with its compositions.
     *
     * @param  array<string, Category>  $categories
     */
    protected function seedExampleExam(array $categories): void
    {
        $exam = Exam::create([
            'title' => 'Simulasi SKD CPNS',
            'description' => 'Paket ujian contoh SKD CPNS: TWK, TIU, dan TKP.',
            'duration_minutes' => 100,
            'session_pin' => 'CPNS2026',
            'start_time' => null,
            'end_time' => null,
            'is_active' => true,
        ]);

        foreach ($categories as $category) {
            $exam->examCompositions()->create([
                'category_id' => $category->id,
                'question_count' => 5,
            ]);
        }
    }

    /**
     * Sample questions with five options (A-E) per category.
     *
     * @return array<string, list<array<string, mixed>>>
     */
    protected function questionData(): array
    {
        return [
            'TWK' => [
                [
                    'question_text' => 'Dasar negara Republik Indonesia adalah ...',
                    'options' => ['Piagam Jakarta', 'Undang-Undang Dasar 1945', 'Pancasila', 'Manifesto 13 Maret', 'Proklamasi 17 Agustus 1945'],
                    'correct' => 'C',
                    'explanation' => 'Pancasila adalah dasar negara Republik Indonesia.',
                ],
                [
                    'question_text' => 'Jumlah sila pada Pancasila adalah ...',
                    'options' => ['3', '4', '5', '6', '7'],
                    'correct' => 'C',
                    'explanation' => 'Pancasila terdiri atas lima sila.',
                ],
                [
                    'question_text' => 'Lambang negara Republik Indonesia adalah ...',
                    'options' => ['Burung Garuda', 'Bintang Kartika', 'Padi dan Kapas', 'Bendera Merah Putih', 'Pohon Beringin'],
                    'correct' => 'A',
                    'explanation' => 'Lambang negara Indonesia adalah Garuda Pancasila.',
                ],
                [
                    'question_text' => 'Semboyan Bhinneka Tunggal Ika berarti ...',
                    'options' => ['Bersatu kita teguh', 'Berbeda-beda tetapi tetap satu', 'Satu nusa satu bangsa', 'Rukun dan sejahtera', 'Persatuan Indonesia'],
                    'correct' => 'B',
                    'explanation' => 'Bhinneka Tunggal Ika berarti berbeda-beda tetapi tetap satu.',
                ],
                [
                    'question_text' => 'Hari kemerdekaan Republik Indonesia diperingati setiap tanggal ...',
                    'options' => ['17 Agustus', '28 Oktober', '20 Mei', '1 Juni', '10 November'],
                    'correct' => 'A',
                    'explanation' => 'Proklamasi kemerdekaan Indonesia dibacakan pada 17 Agustus 1945.',
                ],
            ],
            'TIU' => [
                [
                    'question_text' => 'Lanjutkan deret bilangan: 2, 4, 8, 16, ...',
                    'options' => ['24', '32', '18', '20', '28'],
                    'correct' => 'B',
                    'explanation' => 'Setiap bilangan dikali dua: 16 x 2 = 32.',
                ],
                [
                    'question_text' => 'Burung : Terbang = Ikan : ...',
                    'options' => ['Makan', 'Berenang', 'Tidur', 'Berlari', 'Melompat'],
                    'correct' => 'B',
                    'explanation' => 'Burung terbang, ikan berenang.',
                ],
                [
                    'question_text' => 'Jika 5 mesin mencetak 5 kartu dalam 5 menit, berapa menit 100 mesin mencetak 100 kartu?',
                    'options' => ['20', '50', '100', '5', '10'],
                    'correct' => 'D',
                    'explanation' => 'Setiap mesin mencetak satu kartu dalam lima menit, sehingga 100 mesin mencetak 100 kartu dalam 5 menit.',
                ],
                [
                    'question_text' => 'Semua siswa yang rajin lulus ujian. Andi rajin belajar. Kesimpulan yang benar adalah ...',
                    'options' => ['Andi tidak lulus ujian', 'Andi lulus ujian', 'Andi malas belajar', 'Andi belajar malam hari', 'Tidak ada kesimpulan'],
                    'correct' => 'B',
                    'explanation' => 'Karena Andi rajin dan semua siswa yang rajin lulus, Andi lulus ujian.',
                ],
                [
                    'question_text' => 'Manakah pasangan yang tidak sepadan?',
                    'options' => ['Katak : Kodok', 'Kucing : Meong', 'Anjing : Guk', 'Ayam : Kukuruyuk', 'Sapi : Moo'],
                    'correct' => 'A',
                    'explanation' => 'Katak dan kodok merupakan nama yang sama; pilihan lainnya pasangan hewan dengan suaranya.',
                ],
            ],
            'TKP' => [
                [
                    'question_text' => 'Anda menemukan uang tunai di ruang tunggu kantor. Tindakan yang paling tepat adalah ...',
                    'options' => ['Menyimpan di tempat yang aman', 'Menyerahkan ke petugas dengan mencatat tempat ditemukan', 'Menyerahkan ke rekan kerja', 'Menyimpan untuk keperluan kantor', 'Diambil untuk pulang'],
                    'scores' => [1, 5, 4, 2, 3],
                ],
                [
                    'question_text' => 'Rekan kerja meminta bantuan menyelesaikan tugas yang jatuh tempo pada malam hari. Anda ...',
                    'options' => ['Menolak sama sekali', 'Meminta ganti rugi', 'Membantu sesuai kemampuan', 'Membantu dengan imbalan', 'Meminta atasan menghukum rekan tersebut'],
                    'scores' => [1, 2, 5, 4, 3],
                ],
                [
                    'question_text' => 'Atasan memberi tugas di luar jam kerja saat ada pekerjaan mendesak. Anda ...',
                    'options' => ['Menolak karena sudah pulang', 'Menerima dan berkomunikasi kembali ketersediaan', 'Menerima tetapi tidak kabar apa-apa', 'Mendelegasikan ke sembarang rekan', 'Mengabaikan'],
                    'scores' => [1, 5, 4, 3, 2],
                ],
                [
                    'question_text' => 'Menemukan kesalahan pada laporan yang sudah disetujui. Sikap yang tepat adalah ...',
                    'options' => ['Menutupinya', 'Mengabaikan', 'Menyampaikan kesalahan dan mengusulkan koreksi', 'Membuat laporan baru diam-diam', 'Menyalahkan rekan lain'],
                    'scores' => [1, 2, 5, 4, 3],
                ],
                [
                    'question_text' => 'Ketika beban kerja sangat padat, Anda biasanya ...',
                    'options' => ['Menyerah', 'Mengatur prioritas dan berkomunikasi', 'Menunda semua pekerjaan', 'Meminta orang lain mengerjakan semua', 'Bekerja ceroboh'],
                    'scores' => [1, 5, 4, 3, 2],
                ],
            ],
        ];
    }
}
