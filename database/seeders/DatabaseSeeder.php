<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::factory(1000)->create();
        
        DB::table('products')->insert([
            [
                'name' => 'Pastel de Carne',
                'price' => 5.50,
                'photo' => url('storage/products/pastel-de-carne.jpg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Frango com Catupiry',
                'price' => 6.00,
                'photo' => url('storage/products/pastel-de-frango-com-catupiry.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Queijo',
                'price' => 4.50,
                'photo' => url('storage/products/pastel-de-queijo.png'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Pizza',
                'price' => 6.50,
                'photo' => url('storage/products/pastel-de-pizza.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Bacalhau',
                'price' => 8.00,
                'photo' => url('storage/products/pastel-de-bacalhau.jpg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Palmito',
                'price' => 5.50,
                'photo' => url('storage/products/pastel-palmito.jpg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Calabresa com Queijo',
                'price' => 7.50,
                'photo' => url('storage/products/pastel-de-calabresa-com-queijo.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel Vegano',
                'price' => 9.50,
                'photo' => url('storage/products/pastel-vegano.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel Carne Seca com Abobora',
                'price' => 9.50,
                'photo' => url('storage/products/pastel-carne-seca-com-abobora.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Doce de Leite',
                'price' => 5.00,
                'photo' => url('storage/products/pastel-doce-de-leite.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Banana com Canela',
                'price' => 5.50,
                'photo' => url('storage/products/pastel-doce-de-banana-com-canela.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Pastel de Romeu e Julieta',
                'price' => 6.50,
                'photo' => url('storage/products/pastel-doce-de-remeu-e-julieta.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Caldo de Cana',
                'price' => 4.50,
                'photo' => url('storage/products/caldo-de-cana.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Coca Cola Lata 350ml',
                'price' => 5.50,
                'photo' => url('storage/products/coca-cola-em-lata.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Guarana Antarctica Lata 350ml',
                'price' => 4.50,
                'photo' => url('storage/products/guarana-antartica-em-lata.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Água Mineral Minalba',
                'price' => 4.50,
                'photo' => url('storage/products/agua-mineral.jpeg'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
        
        PurchaseOrder::withoutEvents(function (): void {
            PurchaseOrder::factory(5000)->create();
        });
    }
}
