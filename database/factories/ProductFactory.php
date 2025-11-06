<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     //private, public el alcance 
    private $nombreProductos=[
        //agrega una lista de productos mexicanos con su descripcion
        
     ]
    public function definition(): array
    {
        
        return [
            'name' => $this->faker->name,
            'price' => $this->faker->randomFloat(2, 1, 1000),
            'stock' => $this->faker->numberBetween(1, 100),
            'description' => $this->faker->text,
            'category' => $this->faker->word,
            'imageurl' => $this->faker->imageUrl(),        
        ];
    }

//Marzo ya tener el lugar 
//Abril CHECAR COMO FUNCIONA EL NeG A NIVEL BAJO
//{}[{)(){}]{[{[({}?|\){[{}{[_______{|\){[???[]{}{}[]???<><><><><>\\__+=?????????????[]][[{<.<><><>><<><><><>}]}}]}]}]}]}}] 
//3-4 ANJS 

//NADAMAS ELEGIR UNO ALMACEN, VENTAS.
////////////////////////////////////////
////////////////////////////////////////
//SACARLE INFO AL DUEÑO GG PARA CUBRIR PUNTOS, CUANTOS DISPOSITIVOS TIENE, CUANTO PERSONAL, TENER EL VISTO BEUNO
//NUNCA PROMETER COSAS QUE NO PODAMOS HACER 
//"DARLO COMO OPORTUNIDAD DE LOGRAR:DEJEME VER COMO FUNCIONA Y TESTEARLO"

//MAÑANA EDER NO VIENE "GENETICOS"
///GUARDAR EL LOCACION DEL LUGAR Y APUNTAR LAS COSAS DE LA PLATICA
//LEER CLEAN CODE
}
