<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user1  = User::create(['name' => 'Admin', 'email' => 'admin@tec76.com', 'password' => bcrypt('Venancio@Ruiz&72')])->assignRole('Admin');

        $user2  = User::create(['name' => 'Gilberto Cantú', 'email' => 'gilberto.cantu57@set.edu.mx', 'password' => bcrypt('CASJ571126KVA')])->assignRole('Directivo');
        $user3  = User::create(['name' => 'Zoraida Cantú', 'email' => 'zoraida.cantu@set.edu.mx', 'password' => bcrypt('CAVZ741106IS0')])->assignRole('Directivo');
        $user4  = User::create(['name' => 'Rquel Díaz', 'email' => 'raquel.diaz72@set.edu.mx', 'password' => bcrypt('saorikido')])->assignRole('Directivo');
        $user5  = User::create(['name' => 'Sandra Martinez', 'email' => 'sandraelizabeth.martinezgalvan@set.edu.mx', 'password' => bcrypt('MAGS7804079RA')])->assignRole('Directivo');
        $user6  = User::create(['name' => 'Francisco Mezquitic', 'email' => 'francisco.mezquitic@set.edu.mx', 'password' => bcrypt('MEHF791004199')])->assignRole('Directivo');
        $user7  = User::create(['name' => 'Veronica Hernandez', 'email' => 'veronicaangelina.hernandezguerra@set.edu.mx', 'password' => bcrypt('HEGV7202169X0')])->assignRole('Directivo');
        $user8  = User::create(['name' => 'Venancio Ruiz', 'email' => 'venancio.ruiz72@set.edu.mx', 'password' => bcrypt('RUAV721210K45')])->assignRole('Directivo');
        
        $user9  = User::create(['name' => 'Azarel Ramos', 'email' => 'azarel.ramos83@set.edu.mx', 'password' => bcrypt('RARA831228HJ6')])->assignRole('Administrativo');
        $user10 = User::create(['name' => 'Elizabeth Aguilar', 'email' => 'elizabeth.aguilar78@set.edu.mx', 'password' => bcrypt('AUPE781101D94')])->assignRole('Administrativo');
        $user11 = User::create(['name' => 'Elsie Sánchez', 'email' => 'elsieolybe.sanchez82@set.edu.mx', 'password' => bcrypt('SAGE820831ET8')])->assignRole('Administrativo');
        $user12 = User::create(['name' => 'Lorena Ledezma', 'email' => 'lorena.ledezma76@set.edu.mx', 'password' => bcrypt('LEQL761119I50')])->assignRole('Administrativo');
        $user13 = User::create(['name' => 'Mayra García', 'email' => 'mayra.garcia87@set.edu.mx', 'password' => bcrypt('GAVM870720N22')])->assignRole('Administrativo');
        $user14 = User::create(['name' => 'Valeria Barón', 'email' => 'valeria.baron83@set.edu.mx', 'password' => bcrypt('BAGV831121S26')])->assignRole('Administrativo');
        $user15 = User::create(['name' => 'Erika Estrada', 'email' => 'erikayadira.estrada75@set.edu.mx', 'password' => bcrypt('EAER750217740')])->assignRole('Administrativo');

        $user16 = User::create(['name' => 'Carlos Amaro', 'email' => 'juancarlos.amaro85@set.edu.mx', 'password' => bcrypt('AADJ850114FH2')])->assignRole('Prefecto');
        $user17 = User::create(['name' => 'Juana María García', 'email' => 'juanamaria.garcia85@set.edu.mx', 'password' => bcrypt('GACJ850624D65')])->assignRole('Prefecto');
        $user18 = User::create(['name' => 'Martina Diaz', 'email' => 'martina.diaz88@set.edu.mx', 'password' => bcrypt('DIRM880130LL2')])->assignRole('Prefecto');
        $user19 = User::create(['name' => 'Mauro Villar', 'email' => 'mauro.villar85@set.edu.mx', 'password' => bcrypt('VIFM850307U40')])->assignRole('Prefecto');
        $user20 = User::create(['name' => 'Nestor Perez', 'email' => 'nestorarturo.perez79@set.edu.mx', 'password' => bcrypt('PEON790522UV2')])->assignRole('Prefecto');
        $user21 = User::create(['name' => 'Valentín García', 'email' => 'josevalentin.garcia93@set.edu.mx', 'password' => bcrypt('GAVV9302143LA')])->assignRole('Prefecto');

        $user22 = User::create(['name' => 'Carolina Castilleja', 'email' => 'carolina.castilleja65@set.edu.mx', 'password' => bcrypt('CAPC650424328')])->assignRole('Medico');
        $user23 = User::create(['name' => 'Sonia Espinoza', 'email' => 'sonia_espinoza82@hotmail.com', 'password' => bcrypt('EIGS820802853')])->assignRole('Medico');
                
        $user24 = User::create(['name' => 'Abraham Cadenas', 'email' => 'abraham.cadenasfuentes@set.edu.mx', 'password' => bcrypt('CAFA810819QJ7')])->assignRole('Docente');
        $user25 = User::create(['name' => 'Adriana Ortíz', 'email' => 'adrianalizbeth.castilloortiz@set.edu.mx', 'password' => bcrypt('CAOA840913ENA')])->assignRole('Docente');
        $user26 = User::create(['name' => 'Alma Lilia Aceves', 'email' => 'almalilia.acevesayala@set.edu.mx', 'password' => bcrypt('AEAA671129I57')])->assignRole('Docente');
        $user27 = User::create(['name' => 'Alma Nora Salazar', 'email' => 'almanora.salazar88@set.edu.mx', 'password' => bcrypt('SASA8806241P8')])->assignRole('Docente');
        $user28 = User::create(['name' => 'Aminta Alonso', 'email' => 'amintafilomena.alonsomuniz@set.edu.mx', 'password' => bcrypt('AOMA720821MW0')])->assignRole('Docente');
        $user29 = User::create(['name' => 'Ana Laura Vázquez', 'email' => 'analaura.vazquez68@set.edu.mx', 'password' => bcrypt('VAAA680811FQ3')])->assignRole('Docente');
        $user30 = User::create(['name' => 'Ana Patricia Cruz', 'email' => 'anacruz@set.edu.mx', 'password' => bcrypt('CUTA800719EN9')])->assignRole('Docente');
        $user31 = User::create(['name' => 'Andrea Thanay Zúñiga', 'email' => 'andreathanay.zunigaromero@set.edu.mx', 'password' => bcrypt('ZURA911123QG0')])->assignRole('Docente');
        $user32 = User::create(['name' => 'Angeles Castilleja', 'email' => 'mariadelosangeles.castillejareta@set.edu.mx', 'password' => bcrypt('CARA851114DHA')])->assignRole('Docente');
        $user33 = User::create(['name' => 'Anita Aguilar', 'email' => 'anitayessenia.aguilarmartinez@set.edu.mx', 'password' => bcrypt('AUMA800508GJ3')])->assignRole('Docente');
        $user34 = User::create(['name' => 'Arael Tijerina', 'email' => 'arael.tijerinaortiz@set.edu.mx', 'password' => bcrypt('TIOA7907251D4')])->assignRole('Docente');
        $user35 = User::create(['name' => 'Arnaldo Guzmán', 'email' => 'arnaldo.guzmangonzalez@set.edu.mx', 'password' => bcrypt('GUGA920110G51')])->assignRole('Docente');
        $user36 = User::create(['name' => 'Benjamín Lerma', 'email' => 'benjaminantonio.lermarivera@set.edu.mx', 'password' => bcrypt('LERB910526256')])->assignRole('Docente');
        $user37 = User::create(['name' => 'Carlos Berumen', 'email' => 'luis.berumen@set.edu.mx', 'password' => bcrypt('BEEL771129CR1')])->assignRole('Docente');
        $user38 = User::create(['name' => 'Carlos Méndez', 'email' => 'carlos.mendez78@set.edu.mx', 'password' => bcrypt('MEBC781104T72')])->assignRole('Docente');
        $user39 = User::create(['name' => 'Carlos Yárritu', 'email' => 'carlosantonio.yarritu61@set.edu.mx', 'password' => bcrypt('YASC611025Q48')])->assignRole('Docente');
        $user40 = User::create(['name' => 'Celene Acuña', 'email' => 'celene.acuna75@set.edu.mx', 'password' => bcrypt('AULC750223EK6')])->assignRole('Docente');
        $user41 = User::create(['name' => 'Claudia Barrientos', 'email' => 'claudia.barrientosarroyo@set.edu.mx', 'password' => bcrypt('BAAC900813DD0')])->assignRole('Docente');
        $user42 = User::create(['name' => 'Cristal Galván', 'email' => 'cristal.galvan@set.edu.mx', 'password' => bcrypt('GAGC890311EV1')])->assignRole('Docente');
        $user43 = User::create(['name' => 'Cynthia Quezada', 'email' => 'cynthializbeth.quezada78@set.edu.mx', 'password' => bcrypt('QULC780808CW3')])->assignRole('Docente');
        $user44 = User::create(['name' => 'Daniel García', 'email' => 'daniel.garcia74@set.edu.mx', 'password' => bcrypt('GAID740318S84')])->assignRole('Docente');
        $user45 = User::create(['name' => 'Dinorah Díaz', 'email' => 'dinorah.diaz@set.edu.mx', 'password' => bcrypt('DIUD800412PM2')])->assignRole('Docente');
        $user46 = User::create(['name' => 'Edilberto Ballejo', 'email' => 'edilberto.ballejo94@set.edu.mx', 'password' => bcrypt('BASE940818JV4')])->assignRole('Docente');
        $user47 = User::create(['name' => 'Edna Mendiola', 'email' => 'edna.mendiola@set.edu.mx', 'password' => bcrypt('MEGE780617568')])->assignRole('Docente');
        $user48 = User::create(['name' => 'Elvira Díaz', 'email' => 'elvira.diaz@set.edu.mx', 'password' => bcrypt('DIUE760125D20')])->assignRole('Docente');
        $user49 = User::create(['name' => 'Fabián Vázquez', 'email' => 'fabian.vazquez@set.edu.mx', 'password' => bcrypt('VAOF770430356')])->assignRole('Docente');
        $user50 = User::create(['name' => 'Fanny Mezquitic', 'email' => 'fanny.mezquitichernandez@set.edu.mx', 'password' => bcrypt('MEHF760307BW9')])->assignRole('Docente');
        $user51 = User::create(['name' => 'Fermín Jaramillo', 'email' => 'luisfermin.jaramillocardona@set.edu.mx', 'password' => bcrypt('JACL731025LKA')])->assignRole('Docente');
        $user52 = User::create(['name' => 'Fernando Robles', 'email' => 'luisfernando.roblescaballero@set.edu.mx', 'password' => bcrypt('ROCL810921K15')])->assignRole('Docente');
        $user53 = User::create(['name' => 'Genaro Cruz', 'email' => 'genaro.cruz@set.edu.mx', 'password' => bcrypt('CULG741214L72')])->assignRole('Docente');
        $user54 = User::create(['name' => 'Georgina Cepeda', 'email' => 'georgina.cepeda@set.edu.mx', 'password' => bcrypt('CESG790423PX3')])->assignRole('Docente');
        $user55 = User::create(['name' => 'Geovany Castilleja', 'email' => 'geovany.castillejareta@set.edu.mx', 'password' => bcrypt('CARG840125FE0')])->assignRole('Docente');
        $user56 = User::create(['name' => 'Gladys Ibarra', 'email' => 'gladys.ibarra@set.edu.mx', 'password' => bcrypt('IAAG711211R4A')])->assignRole('Docente');
        $user57 = User::create(['name' => 'Héctor Zamora', 'email' => 'hector.zamoravillarreal@set.edu.mx', 'password' => bcrypt('ZAVH850818IC1')])->assignRole('Docente');
        $user58 = User::create(['name' => 'Iris Elizalde', 'email' => 'irisadriana.elizaldecortez@set.edu.mx', 'password' => bcrypt('EICI740404AZA')])->assignRole('Docente');
        $user59 = User::create(['name' => 'Israel García', 'email' => 'israel.garciasanchez@set.edu.mx', 'password' => bcrypt('GASI7603299G6')])->assignRole('Docente');
        $user60 = User::create(['name' => 'Jeanette Hernández', 'email' => 'jeanette.hernandez@set.edu.mx', 'password' => bcrypt('HETJ800425CZ1')])->assignRole('Docente');
        $user61 = User::create(['name' => 'Jesús Chagoya', 'email' => 'jesus.chagoya@set.edu.mx', 'password' => bcrypt('CARJ830619EI9')])->assignRole('Docente');
        $user62 = User::create(['name' => 'Omar Hernández', 'email' => 'jorge.hernandezlopez@set.edu.mx', 'password' => bcrypt('HELJ780928QU1')])->assignRole('Docente');
        $user63 = User::create(['name' => 'Juan Carlos Cantú', 'email' => 'juancarloscatarino.cantuherrera@set.edu.mx', 'password' => bcrypt('CAHJ661029B14')])->assignRole('Docente');
        $user64 = User::create(['name' => 'Juana María Garza', 'email' => 'juanamaria.garzavazquez@set.edu.mx', 'password' => bcrypt('GAVJ870525GU9')])->assignRole('Docente');
        $user65 = User::create(['name' => 'Karina Lugo', 'email' => 'karina.lugo@set.edu.mx', 'password' => bcrypt('LUOK771007ND6')])->assignRole('Docente');
        $user66 = User::create(['name' => 'Lizbeth Pérez', 'email' => 'lizbeth.perezsanchez98@set.edu.mx', 'password' => bcrypt('PESL9809224D8')])->assignRole('Docente');
        $user67 = User::create(['name' => 'Lorena López', 'email' => 'lorena.lopezsegura@set.edu.mx', 'password' => bcrypt('LOSL660510GU4')])->assignRole('Docente');
        $user68 = User::create(['name' => 'Luz Elena Sánchez', 'email' => 'luzelena.sanchezmorin@set.edu.mx', 'password' => bcrypt('SAML781124SX6')])->assignRole('Docente');
        $user69 = User::create(['name' => 'María Gloria González', 'email' => 'mariagloriaangelica.gonzalezmonsivais@set.edu.mx', 'password' => bcrypt('GOMG6901195SA')])->assignRole('Docente');
        $user70 = User::create(['name' => 'María Guevara', 'email' => 'maria.guevaracruz@set.edu.mx', 'password' => bcrypt('GUCJ720411B17')])->assignRole('Docente');
        $user71 = User::create(['name' => 'María Inés Gómez', 'email' => 'maria.gomezhernandez@set.edu.mx', 'password' => bcrypt('GOHI730409Q16')])->assignRole('Docente');
        $user72 = User::create(['name' => 'Martín Gallo', 'email' => 'martin.gallo@set.edu.mx', 'password' => bcrypt('GACM670810HZ2')])->assignRole('Docente');
        $user73 = User::create(['name' => 'Miryan de la Garza', 'email' => 'miryam.delagarza@set.edu.mx', 'password' => bcrypt('GARM850727UL5')])->assignRole('Docente');
        $user74 = User::create(['name' => 'Nelly Requena', 'email' => 'nely.requena@set.edu.mx', 'password' => bcrypt('REMN811106B1A')])->assignRole('Docente');
        $user75 = User::create(['name' => 'Nora Elia Cavazos', 'email' => 'nora.cavazos@set.edu.mx', 'password' => bcrypt('CAAN650823KQ8')])->assignRole('Docente');
        $user76 = User::create(['name' => 'Norma Isabel Salazar', 'email' => 'normaisabel.salazarluis@set.edu.mx', 'password' => bcrypt('SALN730713QM3')])->assignRole('Docente');
        $user77 = User::create(['name' => 'Olga Torres', 'email' => 'olga.torres@set.edu.mx', 'password' => bcrypt('TOSO770520UV9')])->assignRole('Docente');
        $user78 = User::create(['name' => 'Ozzie Guillén', 'email' => 'ozzieguadalupe.guillen86@set.edu.mx', 'password' => bcrypt('GUAO861230QY9')])->assignRole('Docente');
        $user79 = User::create(['name' => 'Perla Ahumada', 'email' => 'perla.ahumadahernandez@set.edu.mx', 'password' => bcrypt('AUHP7701147B6')])->assignRole('Docente');
        $user80 = User::create(['name' => 'Pilar Serrano', 'email' => 'ma.delpilar.serrano@set.edu.mx', 'password' => bcrypt('SECP6404029Q8')])->assignRole('Docente');
        $user81 = User::create(['name' => 'Raquel Alvarado', 'email' => 'raquel.alvarado@set.edu.mx', 'password' => bcrypt('AACR7601135YA')])->assignRole('Docente');
        $user82 = User::create(['name' => 'Rosalinda Atkinson', 'email' => 'rosalinda.atkinson@set.edu.mx', 'password' => bcrypt('AIGR7101169X9')])->assignRole('Docente');
        $user83 = User::create(['name' => 'Silvia Maldonado', 'email' => 'silvia.maldonado@set.edu.mx', 'password' => bcrypt('MALS750202NU7')])->assignRole('Docente');
        $user84 = User::create(['name' => 'Sonia Ponce', 'email' => 'sonia.ponce@set.edu.mx', 'password' => bcrypt('POTS680812AQ8')])->assignRole('Docente');
        $user85 = User::create(['name' => 'Xóchit Frausto', 'email' => 'xochitl.frausto74@set.edu.mx', 'password' => bcrypt('FAAX740319N88')])->assignRole('Docente');
        $user86 = User::create(['name' => 'Yessenia Martínez', 'email' => 'yessenia.martinez@set.edu.mx', 'password' => bcrypt('MACY790814KJ9')])->assignRole('Docente');
        $user87 = User::create(['name' => 'Yolanda Rangel', 'email' => 'yolanda.rangel@set.edu.mx', 'password' => bcrypt('RAGY7206185C9')])->assignRole('Docente');
    }
}
