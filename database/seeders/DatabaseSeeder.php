<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\Module;
use App\Models\Schedule;
use App\Models\Score;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name'     => 'Admin LMS',
            'email'    => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $pemateri = User::create([
            'name'     => 'Josef Pemateri',
            'email'    => 'pemateri@lms.com',
            'password' => Hash::make('password'),
            'role'     => 'pemateri',
        ]);

        $peserta = User::create([
            'name'     => 'Juliana Peserta',
            'email'    => 'peserta@lms.com',
            'password' => Hash::make('password'),
            'role'     => 'peserta',
        ]);

        // Modules
        $modulesData = [
            [
                'title'       => 'Pemrograman',
                'description' => 'Pemrograman Frontend Modern dengan React dan Angular',
            ],
            [
                'title'       => 'Creative Marketing',
                'description' => 'Storytelling dalam Pemasaran: Mengubah Data menjadi Cerita yang Menginspirasi',
            ],
            [
                'title'       => 'Management SDM',
                'description' => 'Pemasaran Viral: Bagaimana Menciptakan Konten yang Cepat Menyebar',
            ],
        ];

        foreach ($modulesData as $mod) {
            $module = Module::create(array_merge($mod, ['is_active' => true]));

            // Contents
            $content1 = Content::create([
                'module_id'    => $module->id,
                'created_by'   => $pemateri->id,
                'title'        => 'Pengantar ' . $mod['title'],
                'body'         => 'Konten materi pengantar untuk modul ' . $mod['title'],
                'type'         => 'materi',
                'order'        => 1,
                'is_published' => true,
            ]);

            $content2 = Content::create([
                'module_id'    => $module->id,
                'created_by'   => $pemateri->id,
                'title'        => 'Video Pembelajaran ' . $mod['title'],
                'body'         => 'Konten video untuk modul ' . $mod['title'],
                'type'         => 'video',
                'order'        => 2,
                'is_published' => true,
            ]);

            // Enrollment peserta
            Enrollment::create([
                'user_id'   => $peserta->id,
                'module_id' => $module->id,
                'status'    => 'active',
            ]);

            // Score peserta
            Score::create([
                'user_id'    => $peserta->id,
                'module_id'  => $module->id,
                'content_id' => $content1->id,
                'point'      => rand(100, 500),
            ]);

            // Schedule
            Schedule::create([
                'module_id'   => $module->id,
                'pemateri_id' => $pemateri->id,
                'title'       => 'Sesi ' . $mod['title'],
                'start_time'  => now()->addDays(rand(1, 14))->setTime(9, 0),
                'end_time'    => now()->addDays(rand(1, 14))->setTime(11, 0),
                'location'    => 'Zoom Meeting',
            ]);
        }
    }
}