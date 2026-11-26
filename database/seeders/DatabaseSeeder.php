<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\File;
use App\Models\Peticione;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos de ejemplo para que la web no salga vacía.
     * Usuario para entrar: juan@example.com / password
     */
    public function run(): void
    {
        $juan = User::firstOrCreate(
            ['email' => 'juan@example.com'],
            ['name' => 'Juan', 'password' => Hash::make('password')]
        );
        $ana = User::firstOrCreate(
            ['email' => 'ana@example.com'],
            ['name' => 'Ana', 'password' => Hash::make('password')]
        );
        $test = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')]
        );

        $cats = [];
        foreach (['Medio ambiente', 'Educación', 'Sanidad', 'Animales', 'Transporte', 'Cultura'] as $nombre) {
            $cats[$nombre] = Categoria::firstOrCreate(['nombre' => $nombre]);
        }

        $datos = [
            ['Recuperar el tren directo Logroño–Madrid', 'Ministerio de Transportes', 'Transporte', 8634, 'aceptada', $ana,
                "Desde que se suprimió el tren directo, ir de Logroño a Madrid obliga a hacer transbordos y a perder horas. Estudiantes, trabajadores y familias necesitamos una conexión directa, rápida y a un precio razonable.\n\nPedimos que se recupere al menos un servicio diario de ida y vuelta sin transbordos."],
            ['Protejamos los sotos del Ebro', 'Confederación Hidrográfica del Ebro', 'Medio ambiente', 5210, 'aceptada', $test,
                "Los sotos del Ebro son refugio de aves, peces y mamíferos y frenan las crecidas del río. Cada año se pierden hectáreas por talas y vertidos.\n\nSolicitamos un plan de protección y vigilancia y que se restauren las zonas dañadas."],
            ['Más pediatras en los centros de salud rurales', 'Servicio Riojano de Salud', 'Sanidad', 3390, 'aceptada', $ana,
                "En muchos pueblos de La Rioja los niños no tienen pediatra fijo y las familias tienen que desplazarse a la ciudad para cualquier consulta.\n\nPedimos cubrir las plazas vacantes y garantizar consulta pediátrica semanal en todas las zonas básicas de salud."],
            ['Más carriles bici seguros en Logroño', 'Ayuntamiento de Logroño', 'Transporte', 2847, 'aceptada', $juan,
                "Cada vez más gente se mueve en bici o patinete, pero muchos carriles se cortan de golpe o comparten espacio con coches y peatones.\n\nQueremos una red continua y segura que conecte barrios, institutos y la universidad."],
            ['Que los comedores escolares usen producto local', 'Consejería de Educación de La Rioja', 'Educación', 1532, 'aceptada', $test,
                "La Rioja tiene huerta, fruta y productores de primera, pero los menús escolares llegan de empresas de fuera.\n\nProponemos que al menos la mitad de los alimentos de los comedores sea de cercanía y de temporada."],
            ['Un refugio digno para los animales abandonados', 'Ayuntamiento de Haro', 'Animales', 978, 'aceptada', $ana,
                "El refugio actual está saturado y no tiene espacio ni personal suficiente para atender a los animales.\n\nPedimos unas instalaciones nuevas y campañas de adopción y esterilización."],
            ['Ampliar el horario de la biblioteca en época de exámenes', 'Biblioteca de La Rioja', 'Educación', 412, 'aceptada', $juan,
                "En enero y en junio la biblioteca se llena y cierra demasiado pronto para quienes estudiamos y trabajamos.\n\nSolicitamos abrir hasta medianoche y los fines de semana durante los periodos de exámenes."],
            ['Wifi gratuito en todas las bibliotecas municipales', 'Ayuntamiento de Logroño', 'Cultura', 0, 'pendiente', $juan,
                "No todo el mundo tiene conexión en casa. Las bibliotecas deberían ofrecer wifi rápido y gratuito para estudiar, buscar trabajo o hacer trámites."],
        ];

        foreach ($datos as $i => [$titulo, $destinatario, $cat, $firmantes, $estado, $autor, $descripcion]) {
            if (Peticione::where('titulo', $titulo)->exists()) {
                continue;
            }
            $p = new Peticione([
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'destinatario' => $destinatario,
                'firmantes' => $firmantes,
                'estado' => $estado,
            ]);
            $p->user()->associate($autor);
            $p->categoria()->associate($cats[$cat]);
            // fechas escalonadas para que se note el orden por fecha de creación
            $p->created_at = now()->subDays(count($datos) - $i);
            $p->save();

            File::create([
                'name' => 'seed_'.($i + 1).'.jpg',
                'file_path' => 'seed_'.($i + 1).'.jpg',
                'peticione_id' => $p->id,
            ]);
        }

        // Algunas firmas de ejemplo
        $firmar = fn (User $u, string $titulo) => ($p = Peticione::where('titulo', $titulo)->first())
            && ! $p->firmas()->where('user_id', $u->id)->exists()
            && $p->firmas()->attach($u->id) === null;

        $firmar($juan, 'Recuperar el tren directo Logroño–Madrid');
        $firmar($juan, 'Protejamos los sotos del Ebro');
        $firmar($ana, 'Más carriles bici seguros en Logroño');
        $firmar($test, 'Más carriles bici seguros en Logroño');
    }
}
