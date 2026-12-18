<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['komti', 'Mahasiswa / Komti', 'Pengguna mahasiswa yang mengajukan peminjaman.'],
            ['dosen', 'Dosen Pengampu', 'Dosen pengampu mata kuliah.'],
            ['admin', 'Admin Ruangan', 'Pengelola data dan persetujuan ruangan.'],
        ] as [$code, $name, $description]) {
            Role::updateOrCreate(['code'=>$code], ['name'=>$name, 'description'=>$description]);
        }

        $users = [
            ['Budi Santoso','komti@kampus.ac.id','komti'],
            ['Dr. Hendra Wijaya','dosen@kampus.ac.id','dosen'],
            ['Rizky Pratama','admin@kampus.ac.id','admin'],
        ];
        foreach ($users as [$name,$email,$role]) {
            User::updateOrCreate(['email'=>$email], [
                'name'=>$name, 'password'=>'123', 'role'=>$role, 'is_active'=>true
            ]);
        }

        $rooms = [
            ['R.301','Ruang Kelas 301','Gedung A',40,['Proyektor','AC','Whiteboard']],
            ['R.302','Ruang Kelas 302','Gedung A',30,['Proyektor','AC']],
            ['LAB-1','Lab Pemrograman 1','Gedung B',35,['PC','Proyektor','AC']],
            ['AUD-1','Auditorium Mini','Gedung C',100,['Proyektor','AC','Sound System']],
            ['R.204','Ruang Diskusi 204','Gedung A',20,['AC','Whiteboard']],
        ];
        foreach ($rooms as [$code,$name,$building,$capacity,$facilities]) {
            Room::updateOrCreate(['code'=>$code], compact('name','building','capacity','facilities'));
        }

        $courses = [
            ['IF301','Pemrograman Berbasis Kerangka Kerja','Dr. Hendra Wijaya'],
            ['IF302','Basis Data Lanjut','Dr. Hendra Wijaya'],
            ['IF305','Rekayasa Perangkat Lunak','Ibu Rina Kartika, M.Kom'],
        ];
        foreach ($courses as [$code,$name,$lecturerName]) {
            $lecturer = User::where('role', 'dosen')->where('name', $lecturerName)->where('is_active', true)->first();
            $course = Course::updateOrCreate(['code'=>$code], ['name' => $name]);

            // Seed defaults only when the course has not already been assigned by an admin.
            if (!$course->lecturer_id && $lecturer) {
                $course->update(['lecturer_id' => $lecturer->id, 'lecturer_name' => $lecturer->name]);
            } elseif (!$course->lecturer_id && !$course->lecturer_name) {
                $course->update(['lecturer_name' => $lecturerName]);
            }
        }
    }
}
