<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            'Workshop','Thesis','Past Question','Seminar','Books',
        ];
        foreach ($datas as $data) {
            $slug = Str::slug($data, '-');
            Category::create(['name'=>$data,'slug'=>$slug]);
        }
    }
}
