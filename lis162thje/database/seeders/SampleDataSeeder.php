<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Route;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Starting data: real UP Diliman buildings (from the official campus map), the
 * jeepney routes that run through campus with their stops, and walking distances
 * from each stop to the buildings it serves.
 *
 * Stops are where riders get on and off. Many are named after a nearby college or
 * dorm, but a stop is not a building: which buildings it serves comes only from the
 * walking distances (stop_distances).
 *
 * The buildings, routes and stop order are real. The walking distances and times are
 * estimates, not measurements. Coordinates are left empty until they are measured.
 *
 * Safe to run more than once: rows are matched by name and existing ones are left alone.
 *
 *   php artisan db:seed --class=SampleDataSeeder
 */
class SampleDataSeeder extends Seeder
{
    /**
     * Real UP Diliman buildings from the UP Diliman Campus Map (UPD Information Office,
     * as of Nov. 30, 2016; distributed as UPD-Map-2018.pdf): name, type, what's in it,
     * and the map's grid square, which the description ends with.
     */
    private const BUILDINGS = [
        ['Quezon Hall', 'Administration', 'Administration Building: Office of the Chancellor, Office of the Vice Chancellors, Human Resources Development Office', 'D4, D5'],
        ['Gonzalez Hall', 'Library', 'University Library, School of Library and Information Studies, Bulwagan ng Dangal', 'B4, B5'],
        ['Palma Hall', 'Academic', 'College of Social Sciences and Philosophy; Dean\'s Office of the College of Arts and Letters', 'C5, C6'],
        ['Lagmay Hall', 'Academic', 'Department of Psychology (Palma Hall Annex)', 'B5'],
        ['Bulwagang Rizal', 'Academic', 'College of Arts and Letters Faculty Center', 'C5, D5'],
        ['Benton Hall', 'Academic', 'Center for International Studies, Diliman Gender Office, Office of Anti-Sexual Harassment', 'B5'],
        ['Benitez Hall', 'Academic', 'College of Education', 'B5, B6'],
        ['Vidal Tan Hall', 'Academic', 'National Institute of Science and Mathematics Education Development', 'C6, D6'],
        ['Encarnacion Hall', 'Academic', 'School of Economics', 'A4'],
        ['Cesar E.A. Virata School of Business', 'Academic', 'Virata School of Business', 'A4, B4'],
        ['Malcolm Hall', 'Academic', 'College of Law', 'B3, B4'],
        ['Bocobo Hall', 'Academic', 'Law Center', 'B3'],
        ['Romulo Hall', 'Academic', 'Institute of Islamic Studies', 'B3'],
        ['Melchor Hall', 'Academic', 'College of Engineering; Departments of Geodetic, Industrial and Mechanical Engineering', 'C3, C4'],
        ['Juinio Hall', 'Academic', 'National Engineering Center', 'B3, B4, C3, C4'],
        ['UP Alumni Engineers Centennial Hall', 'Academic', 'Department of Computer Science, Engineering Library 2', 'C8'],
        ['Electrical and Electronics Engineering Institute', 'Academic', 'EEEI Building 1', 'C7'],
        ['College of Science Administration Building', 'Academic', 'College of Science', 'C7'],
        ['Institute of Biology', 'Academic', 'College of Science', 'C6, C7'],
        ['Institute of Chemistry', 'Academic', 'College of Science', 'A6, A7, B6, B7'],
        ['Institute of Mathematics', 'Academic', 'College of Science (Building 1)', 'B8'],
        ['National Institute of Physics', 'Academic', 'College of Science', 'A7, A8, B7, B8'],
        ['The Marine Science Institute', 'Academic', 'College of Science', 'C7'],
        ['National Institute of Molecular Biology and Biotechnology', 'Academic', 'College of Science', 'B6'],
        ['Miranda Hall', 'Academic', 'Natural Sciences Research Institute', 'C6'],
        ['Science Library', 'Library', 'College of Science Library', 'C7, C8'],
        ['Alonso Hall', 'Academic', 'College of Home Economics', 'A6, B6'],
        ['Juguilon Hall', 'Academic', 'College of Architecture', 'D6, D7'],
        ['Bartlett Hall', 'Academic', 'College of Fine Arts', 'F6'],
        ['Abelardo Hall', 'Academic', 'College of Music, Center for Ethnomusicology', 'D4'],
        ['Plaridel Hall', 'Academic', 'College of Mass Communication', 'E4'],
        ['Tandang Sora Hall', 'Academic', 'College of Social Work and Community Development', 'E3, E4'],
        ['Bonifacio Hall', 'Academic', 'School of Labor and Industrial Relations, Office of the Chief Security Officer', 'F3, F4'],
        ['School of Statistics', 'Academic', 'School of Statistics (new building)', 'D7'],
        ['National College of Public Administration and Governance', 'Academic', 'NCPAG', 'F4, G4'],
        ['Asian Center', 'Academic', 'GT-Toyota Asian Cultural Center', 'A3'],
        ['Asian Institute of Tourism', 'Academic', 'Asian Institute of Tourism', 'F1, F2'],
        ['Ylanan Hall', 'Sports', 'College of Human Kinetics, University Gymnasium', 'E2, E3, F2, F3'],
        ['Interactive Learning Center Diliman', 'Administration', 'Office of the Vice Chancellor for Academic Affairs, General Education Center, NSTP', 'C3'],
        ['Office of the University Registrar', 'Administration', 'Office of the University Registrar', 'D6, D7'],
        ['University Computer Center', 'Administration', 'University Computer Center, Utilities Management Team', 'C3'],
        ['Community Affairs Complex', 'Administration', 'Campus Maintenance Office, Housing Office, Office of Community Relations', 'F6, G6'],
        ['University Health Service', 'Health', 'University Health Service (infirmary)', 'B2, C2'],
        ['Vinzons Hall', 'Student Center', 'Office of Scholarships and Student Services, Office of Student Activities, Office of Counseling and Guidance, University Food Service', 'A5'],
        ['University Theater', 'Theater', 'Diliman Information Office, Office for Initiatives in Culture and the Arts', 'D3, D4'],
        ['Vargas Museum', 'Museum', 'Jorge B. Vargas Museum and Filipiniana Research Center', 'D5, D6'],
        ['Lim Museum', 'Museum', 'Lim Museum', 'D6'],
        ['Acacia Residence Hall', 'Dormitory', 'Residence hall; Office of Student Housing', 'C2'],
        ['Ilang-ilang Residence Hall', 'Dormitory', 'Residence hall', 'A2, B2'],
        ['Ipil Residence Hall', 'Dormitory', 'Residence hall', 'C3'],
        ['Kalayaan Residence Hall', 'Dormitory', 'Residence hall', 'C2, C3'],
        ['Kamia Residence Hall', 'Dormitory', 'Residence hall; Diliman Learning Resource Center', 'C6'],
        ['Molave Residence Hall', 'Dormitory', 'Residence hall', 'C3, D3'],
        ['Sampaguita Residence Hall', 'Dormitory', 'Residence hall', 'B6, C6'],
        ['Sanggumay Residence Hall', 'Dormitory', 'Residence hall', 'C2, D2'],
        ['Yakal Residence Hall', 'Dormitory', 'Residence hall', 'C3'],
        ['UP Centennial Residence Hall', 'Dormitory', 'Residence hall', 'E9'],
        ['International Center', 'Dormitory', 'Residence hall', 'B2, B3'],
        ['Shopping Center', 'Commercial', 'Shops, food stalls and services', 'C2'],
        ['UP Town Center', 'Commercial', 'Shopping mall', 'A6, A7, A8'],
        ['Fonacier Hall', 'Other', 'Alumni Center', 'D3'],
        ['Church of the Risen Lord', 'Religious', 'Church', 'B2'],
        ['Parish of the Holy Sacrifice', 'Religious', 'Catholic parish church', 'B2, C2'],
        ['University Hotel', 'Other', 'Hotel', 'B1'],
        ['Post Office', 'Other', 'Post office', 'C2'],
        ['Virata Hall', 'Academic', 'Institute of Small Scale Industries', 'F4'],
        ['National Institute of Geological Sciences', 'Academic', 'College of Science', 'C8, C9'],
        ['College of Arts and Letters Building', 'Academic', 'College of Arts and Letters', 'D6'],
        ['UP Integrated School', 'Academic', 'UP Integrated School, Grades 3 to 10', 'A5, B5'],
        ['UP Film Center', 'Theater', 'University Film Institute', 'D3, D4'],
        ['Ang Bahay ng Alumni', 'Other', 'UP Alumni Association', 'D3'],
    ];

    /**
     * The real jeepney routes through campus and their stops, in riding order.
     * Loop routes return to their first stop, which is not listed again.
     */
    private const ROUTES = [
        [
            'name' => 'Ikot',
            'type' => 'Jeepney',
            'description' => 'Counterclockwise loop around the campus, starting and ending at CHK.',
            'stops' => [
                'CHK',
                'SOLAIR',
                'ISSI',
                'Checkpoint',
                'College of Fine Arts',
                'Centennial Dorms',
                'Krus na Ligas',
                'NIGS / Engg Lib II / CS Lib',
                'EEEI',
                'MSI',
                'Palma Hall / CAL',
                'Sampaguita and Kamia Dorms',
                'UPIS',
                'PHAN',
                'College of Education',
                'Vinzons Hall',
                'CBA',
                'School of Economics',
                'College of Law',
                'Asian Center',
                'International Center',
                'Ilang-Ilang Dorm',
                'UHS',
                'SC',
                'Area 2',
                'Kalayaan Dorm',
                'Molave and Yakal Dorms',
                'Bahay ng Alumni',
                'Ylanan Waiting Shed',
                'CSWCD',
            ],
        ],
        [
            'name' => 'Toki',
            'type' => 'Jeepney',
            'description' => 'Loop around the campus in the opposite direction from Ikot, through the College of Science complex, starting and ending at CHK.',
            'stops' => [
                'CHK',
                'CSWCD',
                'College of Music',
                'CMC',
                'Quezon Hall',
                'Vargas Museum',
                'CAL',
                'FC',
                'Freshie Walk',
                'College of Engineering',
                'Molave and Yakal Dorms',
                'Kalayaan Dorm',
                'Area 2',
                'SC',
                'UHS',
                'Ilang-Ilang Dorm',
                'International Center',
                'Asian Center',
                'College of Law',
                'College of Engineering',
                'Freshie Walk',
                'AS',
                'PHAN',
                'College of Education',
                'UPIS',
                'CHE',
                'Institute of Biology / MBB',
                'Institute of Chemistry',
                'NIP',
                'C.P. Garcia',
                'Math',
                'NIGS / Engg Lib II / CS Lib',
                'EEEI',
                'MSI',
                'AS / CAL',
                'OUR',
                'Arki',
                'Fine Arts',
                'Checkpoint',
                'ISSI',
            ],
        ],
        [
            'name' => 'Katipunan',
            'type' => 'Jeepney',
            'description' => 'Jeepney from Katipunan Avenue that loops through the campus, starting and ending at GT-Toyota.',
            'stops' => [
                'GT-Toyota',
                'Asian Center',
                'International Center',
                'Ilang-Ilang Dorm',
                'UHS',
                'Dilimall (Shopping Center)',
                'Area 2',
                'Kalayaan Dorm',
                'Molave and Yakal Dorms',
                'Melchor Hall',
                'Film Center',
                'University Theatre',
                'College of Music',
                'Ylanan Waiting Shed',
                'CSWCD',
                'CHK',
                'SOLAIR',
                'ISSI',
                'Checkpoint',
                'OUR',
                'NISMED',
                'CAL',
                'Palma Hall',
                'Kamia and Sampaguita Dorms',
                'Lagmay Hall',
                'EDUK',
                'Vinzons Hall',
                'CBA',
                'School of Economics',
                'College of Law',
                'Asian Center',
            ],
        ],
        [
            'name' => 'SM North / MRT / Philcoa',
            'type' => 'Jeepney',
            'description' => 'Jeepney from SM North, the MRT and Philcoa that enters and leaves the campus by University Avenue.',
            'stops' => [
                'University Avenue',
                'Checkpoint',
                'CFA',
                'OUR',
                'NISMED',
                'CAL',
                'Palma Hall Pav 1',
                'Kamia and Sampaguita Dorms',
                'Lagmay Hall',
                'College of Education',
                'Vinzons Hall',
                'CBA',
                'School of Economics',
                'College of Law',
                'Asian Center',
                'International Center',
                'Ilang-Ilang Dorm',
                'UHS',
                'SC',
                'Area 2',
                'Kalayaan Dorm',
                'Molave and Yakal Dorms',
                'College of Engineering',
                'Film Center',
                'University Theatre',
                'College of Music',
                'CSWCD',
                'CHK',
                'SOLAIR',
                'ISSI',
                'Checkpoint',
                'University Avenue',
            ],
        ],
    ];

    /**
     * What each stop name stands for, and the buildings within walking distance of it
     * in meters. Distances are estimates (about 50 m to the building a stop is named
     * after, 150 m to its neighbors), not measurements: replace them as they are measured.
     */
    private const STOPS = [
        'CHK' => ['College of Human Kinetics', ['Ylanan Hall' => 50]],
        'SOLAIR' => ['School of Labor and Industrial Relations', ['Bonifacio Hall' => 50, 'National College of Public Administration and Governance' => 150]],
        'ISSI' => ['Institute of Small Scale Industries', ['Virata Hall' => 50]],
        'Checkpoint' => ['Campus checkpoint', []],
        'College of Fine Arts' => ['College of Fine Arts', ['Bartlett Hall' => 50, 'Community Affairs Complex' => 150]],
        'Fine Arts' => ['College of Fine Arts', ['Bartlett Hall' => 50]],
        'CFA' => ['College of Fine Arts', ['Bartlett Hall' => 50]],
        'Centennial Dorms' => ['UP Centennial Residence Hall', ['UP Centennial Residence Hall' => 50]],
        'Krus na Ligas' => ['Krus na Ligas gate', []],
        'NIGS / Engg Lib II / CS Lib' => ['National Institute of Geological Sciences, Engineering Library 2, College of Science Library', ['National Institute of Geological Sciences' => 50, 'UP Alumni Engineers Centennial Hall' => 50, 'Science Library' => 50]],
        'EEEI' => ['Electrical and Electronics Engineering Institute', ['Electrical and Electronics Engineering Institute' => 50, 'College of Science Administration Building' => 150]],
        'MSI' => ['The Marine Science Institute', ['The Marine Science Institute' => 50, 'Institute of Biology' => 150]],
        'Palma Hall / CAL' => ['Palma Hall and the College of Arts and Letters', ['Palma Hall' => 50, 'College of Arts and Letters Building' => 50]],
        'AS / CAL' => ['Palma Hall (AS) and the College of Arts and Letters', ['Palma Hall' => 50, 'College of Arts and Letters Building' => 50]],
        'Sampaguita and Kamia Dorms' => ['Sampaguita and Kamia Residence Halls', ['Sampaguita Residence Hall' => 50, 'Kamia Residence Hall' => 50]],
        'Kamia and Sampaguita Dorms' => ['Kamia and Sampaguita Residence Halls', ['Kamia Residence Hall' => 50, 'Sampaguita Residence Hall' => 50]],
        'UPIS' => ['UP Integrated School', ['UP Integrated School' => 50]],
        'PHAN' => ['Palma Hall Annex (Lagmay Hall)', ['Lagmay Hall' => 50, 'Benton Hall' => 150]],
        'Lagmay Hall' => ['Palma Hall Annex', ['Lagmay Hall' => 50, 'Benton Hall' => 150]],
        'College of Education' => ['College of Education', ['Benitez Hall' => 50]],
        'Vinzons Hall' => ['Vinzons Hall', ['Vinzons Hall' => 50]],
        'CBA' => ['Cesar E.A. Virata School of Business', ['Cesar E.A. Virata School of Business' => 50]],
        'School of Economics' => ['School of Economics', ['Encarnacion Hall' => 50]],
        'College of Law' => ['College of Law', ['Malcolm Hall' => 50, 'Bocobo Hall' => 150]],
        'Asian Center' => ['Asian Center', ['Asian Center' => 50]],
        'GT-Toyota' => ['GT-Toyota Asian Cultural Center', ['Asian Center' => 50]],
        'International Center' => ['International Center', ['International Center' => 50]],
        'Ilang-Ilang Dorm' => ['Ilang-ilang Residence Hall', ['Ilang-ilang Residence Hall' => 50]],
        'UHS' => ['University Health Service', ['University Health Service' => 50]],
        'SC' => ['Shopping Center', ['Shopping Center' => 50, 'Post Office' => 150]],
        'Dilimall (Shopping Center)' => ['Shopping Center', ['Shopping Center' => 50, 'Post Office' => 150]],
        'Area 2' => ['Area 2 Residential Community', []],
        'Kalayaan Dorm' => ['Kalayaan Residence Hall', ['Kalayaan Residence Hall' => 50, 'Acacia Residence Hall' => 150]],
        'Molave and Yakal Dorms' => ['Molave and Yakal Residence Halls', ['Molave Residence Hall' => 50, 'Yakal Residence Hall' => 50, 'Ipil Residence Hall' => 150]],
        'Bahay ng Alumni' => ['Ang Bahay ng Alumni', ['Ang Bahay ng Alumni' => 50, 'Fonacier Hall' => 150]],
        'Ylanan Waiting Shed' => ['Waiting shed at Ylanan Hall', ['Ylanan Hall' => 50]],
        'CSWCD' => ['College of Social Work and Community Development', ['Tandang Sora Hall' => 50]],
        'College of Music' => ['College of Music', ['Abelardo Hall' => 50]],
        'CMC' => ['College of Mass Communication', ['Plaridel Hall' => 50]],
        'Quezon Hall' => ['Quezon Hall', ['Quezon Hall' => 50]],
        'Vargas Museum' => ['Vargas Museum', ['Vargas Museum' => 50]],
        'CAL' => ['College of Arts and Letters', ['College of Arts and Letters Building' => 50]],
        'FC' => ['Faculty Center (Bulwagang Rizal)', ['Bulwagang Rizal' => 50]],
        'Freshie Walk' => ['Freshie Walk', []],
        'College of Engineering' => ['College of Engineering', ['Melchor Hall' => 50, 'Juinio Hall' => 150]],
        'Melchor Hall' => ['College of Engineering', ['Melchor Hall' => 50]],
        'AS' => ['Palma Hall (Arts and Sciences)', ['Palma Hall' => 50]],
        'CHE' => ['College of Home Economics', ['Alonso Hall' => 50]],
        'Institute of Biology / MBB' => ['Institute of Biology and the National Institute of Molecular Biology and Biotechnology', ['Institute of Biology' => 50, 'National Institute of Molecular Biology and Biotechnology' => 50]],
        'Institute of Chemistry' => ['Institute of Chemistry', ['Institute of Chemistry' => 50]],
        'NIP' => ['National Institute of Physics', ['National Institute of Physics' => 50]],
        'C.P. Garcia' => ['C.P. Garcia Avenue', []],
        'Math' => ['Institute of Mathematics', ['Institute of Mathematics' => 50]],
        'OUR' => ['Office of the University Registrar', ['Office of the University Registrar' => 50]],
        'NISMED' => ['National Institute of Science and Mathematics Education Development', ['Vidal Tan Hall' => 50]],
        'Arki' => ['College of Architecture', ['Juguilon Hall' => 50]],
        'Film Center' => ['UP Film Center', ['UP Film Center' => 50]],
        'University Theatre' => ['University Theater', ['University Theater' => 50]],
        'Palma Hall Pav 1' => ['Palma Hall Pavilion 1', ['Palma Hall' => 50]],
        'EDUK' => ['College of Education', ['Benitez Hall' => 50]],
        'University Avenue' => ['University Avenue', ['Quezon Hall' => 300]],
        'Palma Hall' => ['Palma Hall', ['Palma Hall' => 50]],
    ];

    /** Average walking pace used for the sample walking times. */
    private const METERS_PER_MINUTE = 80;

    public function run(): void
    {
        DB::transaction(function () {
            $buildings = [];
            foreach (self::BUILDINGS as [$name, $type, $contents, $grid]) {
                $buildings[$name] = Building::firstOrCreate(
                    ['building_name' => $name],
                    ['building_type' => $type, 'description' => self::describe($contents, $grid)],
                );
            }

            $owner = User::where('is_admin', true)->orderBy('id')->first();

            foreach (self::ROUTES as $data) {
                $route = Route::firstOrCreate(
                    ['route_name' => $data['name']],
                    ['route_type' => $data['type'], 'description' => $data['description'], 'user_id' => $owner?->id],
                );

                foreach ($data['stops'] as $order => $stopName) {
                    [$location, $distances] = self::STOPS[$stopName];

                    // Matched by position: a route can pass the same stop twice.
                    $stop = $route->stops()->firstOrCreate(
                        ['stop_order' => $order + 1],
                        ['stop_name' => $stopName, 'location_description' => $location],
                    );

                    foreach ($distances as $buildingName => $meters) {
                        $stop->stopDistances()->firstOrCreate(
                            ['building_id' => $buildings[$buildingName]->id],
                            [
                                'walking_distance_m' => $meters,
                                'walking_time_minutes' => max(1, (int) ceil($meters / self::METERS_PER_MINUTE)),
                            ],
                        );
                    }
                }
            }
        });
    }

    public static function describe(string $contents, string $grid): string
    {
        return rtrim($contents, '.').". Campus map grid: {$grid}.";
    }
}
