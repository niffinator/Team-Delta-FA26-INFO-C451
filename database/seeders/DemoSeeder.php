<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
            DB::transaction(function () {
            
            // Set the seed time for use later on
            $seedTime = now()->startOfSecond();

            // =============
            // Users
            // -------------
            $clerkId = DB::table('users')->insertGetId([
                'first_name' => 'Big',
                'last_name' => 'Bertha',
                'username' => 'big_bertha',
                'password' => Hash::make('12345'),
                'role' => 'Clerk',
            ]);

            DB::table('users')->insertGetId([
                'first_name' => 'Nick',
                'last_name' => 'Raines',
                'username' => 'niraines',
                'password' => Hash::make('54321'),
                'role' => 'Librarian',
                'created_at' => $seedTime,
                'updated_at' => $seedTime,
            ]);

            DB::table('users')->insert([
                'first_name' => 'Maggie',
                'last_name' => 'Simpson',
                'username' => 'simpsonian',
                'password' => Hash::make('246810'),
                'role' => 'Librarian',
            ]);
            
            // =============
            // Members
            // -------------
            $johnId = DB::table('members')->insertGetId([
                'first_name' => 'John',
                'last_name' => 'Books',
                'email' => 'john.books@fake.com',
                'phone' => '765-555-5555',
            ]);

            $melId = DB::table('members')->insertGetId([
                'first_name' => 'Mel',
                'last_name' => 'Brooks',
                'email' => 'mel@bigshothollywood.com',
                'phone' => '317-555-5555',
            ]);

            $pinkId = DB::table('members')->insertGetId([
                'first_name' => 'Pink',
                'last_name' => 'Floyd',
                'email' => 'band@UK.gov',
                'phone' => '54-3223-455',
            ]);

            // =============
            // Books    
            // -------------
            $hobbitId = DB::table('books')->insertGetId([
                'ISBN' => '9780547928227',
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'genre' => 'fantasy',
            ]);

            $wheelOfTimeId = DB::table('books')->insertGetId([
                'ISBN' => '9781250768681',
                'title' => 'Wheel of Time: The Eye of the World',
                'author' => 'Robert Jordan',
                'genre' => 'fantasy',
            ]);

            $neuromancerId = DB::table('books')->insertGetId([
                'ISBN' => '9780441007462',
                'title' => 'Neuromancer',
                'author' => 'William Gibson',
                'genre' => 'science-fiction',
            ]);


            // =============
            // Books provided by Google Gemini   
            // -------------


			$duneId = DB::table('books')->insertGetId([
				'ISBN' => '9780441172719',
				'title' => 'Dune',
				'author' => 'Frank Herbert',
				'genre' => 'science-fiction',
			]);
			
			$duneMessiahId = DB::table('books')->insertGetId([
				'ISBN' => '9780593098233',
				'title' => 'Dune Messiah',
				'author' => 'Frank Herbert',
				'genre' => 'science-fiction',
			]);
			
			$childrenOfDuneId = DB::table('books')->insertGetId([
				'ISBN' => '9780593098240',
				'title' => 'Children of Dune',
				'author' => 'Frank Herbert',
				'genre' => 'science-fiction',
			]);
			
			$foundationId = DB::table('books')->insertGetId([
				'ISBN' => '9780553293357',
				'title' => 'Foundation',
				'author' => 'Isaac Asimov',
				'genre' => 'science-fiction',
			]);
			
			$foundationAndEmpireId = DB::table('books')->insertGetId([
				'ISBN' => '9780553293371',
				'title' => 'Foundation and Empire',
				'author' => 'Isaac Asimov',
				'genre' => 'science-fiction',
			]);
			
			$secondFoundationId = DB::table('books')->insertGetId([
				'ISBN' => '9780553293364',
				'title' => 'Second Foundation',
				'author' => 'Isaac Asimov',
				'genre' => 'science-fiction',
			]);
			
			$iRobotId = DB::table('books')->insertGetId([
				'ISBN' => '9780553382563',
				'title' => 'I, Robot',
				'author' => 'Isaac Asimov',
				'genre' => 'science-fiction',
			]);
			
			$theCavesOfSteelId = DB::table('books')->insertGetId([
				'ISBN' => '9780553293401',
				'title' => 'The Caves of Steel',
				'author' => 'Isaac Asimov',
				'genre' => 'science-fiction',
			]);
			
			$snowCrashId = DB::table('books')->insertGetId([
				'ISBN' => '9780553380958',
				'title' => 'Snow Crash',
				'author' => 'Neal Stephenson',
				'genre' => 'science-fiction',
			]);
			
			$cryptonomiconId = DB::table('books')->insertGetId([
				'ISBN' => '9780060512804',
				'title' => 'Cryptonomicon',
				'author' => 'Neal Stephenson',
				'genre' => 'science-fiction',
			]);
			
			$theDiamondAgeId = DB::table('books')->insertGetId([
				'ISBN' => '9780553380965',
				'title' => 'The Diamond Age',
				'author' => 'Neal Stephenson',
				'genre' => 'science-fiction',
			]);
			
			$anathemId = DB::table('books')->insertGetId([
				'ISBN' => '9780061474101',
				'title' => 'Anathem',
				'author' => 'Neal Stephenson',
				'genre' => 'science-fiction',
			]);
			
			$sevenevesId = DB::table('books')->insertGetId([
				'ISBN' => '9780062334510',
				'title' => 'Seveneves',
				'author' => 'Neal Stephenson',
				'genre' => 'science-fiction',
			]);
			
			$countZeroId = DB::table('books')->insertGetId([
				'ISBN' => '9780441117734',
				'title' => 'Count Zero',
				'author' => 'William Gibson',
				'genre' => 'science-fiction',
			]);
			
			$monaLisaOverdriveId = DB::table('books')->insertGetId([
				'ISBN' => '9780553281743',
				'title' => 'Mona Lisa Overdrive',
				'author' => 'William Gibson',
				'genre' => 'science-fiction',
			]);
			
			$patternRecognitionId = DB::table('books')->insertGetId([
				'ISBN' => '9780425198681',
				'title' => 'Pattern Recognition',
				'author' => 'William Gibson',
				'genre' => 'science-fiction',
			]);
			
			$thePeripheralId = DB::table('books')->insertGetId([
				'ISBN' => '9780425276235',
				'title' => 'The Peripheral',
				'author' => 'William Gibson',
				'genre' => 'science-fiction',
			]);
			
			$theLeftHandOfDarknessId = DB::table('books')->insertGetId([
				'ISBN' => '9780441478125',
				'title' => 'The Left Hand of Darkness',
				'author' => 'Ursula K. Le Guin',
				'genre' => 'science-fiction',
			]);
			
			$theDispossessedId = DB::table('books')->insertGetId([
				'ISBN' => '9780061054884',
				'title' => 'The Dispossessed',
				'author' => 'Ursula K. Le Guin',
				'genre' => 'science-fiction',
			]);
			
			$theLatheOfHeavenId = DB::table('books')->insertGetId([
				'ISBN' => '9781416556961',
				'title' => 'The Lathe of Heaven',
				'author' => 'Ursula K. Le Guin',
				'genre' => 'science-fiction',
			]);
			
			$hyperionId = DB::table('books')->insertGetId([
				'ISBN' => '9780553283686',
				'title' => 'Hyperion',
				'author' => 'Dan Simmons',
				'genre' => 'science-fiction',
			]);
			
			$theFallOfHyperionId = DB::table('books')->insertGetId([
				'ISBN' => '9780553288209',
				'title' => 'The Fall of Hyperion',
				'author' => 'Dan Simmons',
				'genre' => 'science-fiction',
			]);
			
			$endersGameId = DB::table('books')->insertGetId([
				'ISBN' => '9780812550702',
				'title' => 'Ender\'s Game',
				'author' => 'Orson Scott Card',
				'genre' => 'science-fiction',
			]);
			
			$speakerForTheDeadId = DB::table('books')->insertGetId([
				'ISBN' => '9780812550757',
				'title' => 'Speaker for the Dead',
				'author' => 'Orson Scott Card',
				'genre' => 'science-fiction',
			]);
			
			$theThreeBodyProblemId = DB::table('books')->insertGetId([
				'ISBN' => '9780765382030',
				'title' => 'The Three-Body Problem',
				'author' => 'Cixin Liu',
				'genre' => 'science-fiction',
			]);
			
			$theDarkForestId = DB::table('books')->insertGetId([
				'ISBN' => '9780765386694',
				'title' => 'The Dark Forest',
				'author' => 'Cixin Liu',
				'genre' => 'science-fiction',
			]);
			
			$deathsEndId = DB::table('books')->insertGetId([
				'ISBN' => '9780765386632',
				'title' => 'Death\'s End',
				'author' => 'Cixin Liu',
				'genre' => 'science-fiction',
			]);
			
			$doAndroidsDreamOfElectricSheepId = DB::table('books')->insertGetId([
				'ISBN' => '9780345404473',
				'title' => 'Do Androids Dream of Electric Sheep?',
				'author' => 'Philip K. Dick',
				'genre' => 'science-fiction',
			]);
			
			$ubikId = DB::table('books')->insertGetId([
				'ISBN' => '9780547572291',
				'title' => 'Ubik',
				'author' => 'Philip K. Dick',
				'genre' => 'science-fiction',
			]);
			
			$theManInTheHighCastleId = DB::table('books')->insertGetId([
				'ISBN' => '9780547572482',
				'title' => 'The Man in the High Castle',
				'author' => 'Philip K. Dick',
				'genre' => 'science-fiction',
			]);
			
			$aScannerDarklyId = DB::table('books')->insertGetId([
				'ISBN' => '9780547572178',
				'title' => 'A Scanner Darkly',
				'author' => 'Philip K. Dick',
				'genre' => 'science-fiction',
			]);
			
			$theMartianId = DB::table('books')->insertGetId([
				'ISBN' => '9780553418026',
				'title' => 'The Martian',
				'author' => 'Andy Weir',
				'genre' => 'science-fiction',
			]);
			
			$projectHailMaryId = DB::table('books')->insertGetId([
				'ISBN' => '9780593135204',
				'title' => 'Project Hail Mary',
				'author' => 'Andy Weir',
				'genre' => 'science-fiction',
			]);
			
			$artemisId = DB::table('books')->insertGetId([
				'ISBN' => '9780553448146',
				'title' => 'Artemis',
				'author' => 'Andy Weir',
				'genre' => 'science-fiction',
			]);
			
			$childhoodsEndId = DB::table('books')->insertGetId([
				'ISBN' => '9780345347954',
				'title' => 'Childhood\'s End',
				'author' => 'Arthur C. Clarke',
				'genre' => 'science-fiction',
			]);
			
			$rendezvousWithRamaId = DB::table('books')->insertGetId([
				'ISBN' => '9780553287899',
				'title' => 'Rendezvous with Rama',
				'author' => 'Arthur C. Clarke',
				'genre' => 'science-fiction',
			]);
			
			$theForeverWarId = DB::table('books')->insertGetId([
				'ISBN' => '9780312536633',
				'title' => 'The Forever War',
				'author' => 'Joe Haldeman',
				'genre' => 'science-fiction',
			]);
			
			$ringworldId = DB::table('books')->insertGetId([
				'ISBN' => '9780345333926',
				'title' => 'Ringworld',
				'author' => 'Larry Niven',
				'genre' => 'science-fiction',
			]);
			
			$starshipTroopersId = DB::table('books')->insertGetId([
				'ISBN' => '9780441783588',
				'title' => 'Starship Troopers',
				'author' => 'Robert A. Heinlein',
				'genre' => 'science-fiction',
			]);
			
			$strangerInAStrangeLandId = DB::table('books')->insertGetId([
				'ISBN' => '9780441790340',
				'title' => 'Stranger in a Strange Land',
				'author' => 'Robert A. Heinlein',
				'genre' => 'science-fiction',
			]);
			
			$theMoonIsAHarshMistressId = DB::table('books')->insertGetId([
				'ISBN' => '9780312863555',
				'title' => 'The Moon Is a Harsh Mistress',
				'author' => 'Robert A. Heinlein',
				'genre' => 'science-fiction',
			]);
			
			$alteredCarbonId = DB::table('books')->insertGetId([
				'ISBN' => '9780345457684',
				'title' => 'Altered Carbon',
				'author' => 'Richard K. Morgan',
				'genre' => 'science-fiction',
			]);
			
			$leviathanWakesId = DB::table('books')->insertGetId([
				'ISBN' => '9780316129084',
				'title' => 'Leviathan Wakes',
				'author' => 'James S. A. Corey',
				'genre' => 'science-fiction',
			]);
			
			$calibansWarId = DB::table('books')->insertGetId([
				'ISBN' => '9780316129060',
				'title' => 'Caliban\'s War',
				'author' => 'James S. A. Corey',
				'genre' => 'science-fiction',
			]);
			
			$abaddonsGateId = DB::table('books')->insertGetId([
				'ISBN' => '9780316129077',
				'title' => 'Abaddon\'s Gate',
				'author' => 'James S. A. Corey',
				'genre' => 'science-fiction',
			]);
			
			$kindredId = DB::table('books')->insertGetId([
				'ISBN' => '9780807083697',
				'title' => 'Kindred',
				'author' => 'Octavia E. Butler',
				'genre' => 'science-fiction',
			]);
			
			$parableOfTheSowerId = DB::table('books')->insertGetId([
				'ISBN' => '9781538732182',
				'title' => 'Parable of the Sower',
				'author' => 'Octavia E. Butler',
				'genre' => 'science-fiction',
			]);
			
			$dawnId = DB::table('books')->insertGetId([
				'ISBN' => '9780446603775',
				'title' => 'Dawn',
				'author' => 'Octavia E. Butler',
				'genre' => 'science-fiction',
			]);
			
			$theHitchhikersGuideToTheGalaxyId = DB::table('books')->insertGetId([
				'ISBN' => '9780345391803',
				'title' => 'The Hitchhiker\'s Guide to the Galaxy',
				'author' => 'Douglas Adams',
				'genre' => 'science-fiction',
			]);
			
			$theRestaurantAtTheEndOfTheUniverseId = DB::table('books')->insertGetId([
				'ISBN' => '9780345391810',
				'title' => 'The Restaurant at the End of the Universe',
				'author' => 'Douglas Adams',
				'genre' => 'science-fiction',
			]);
			
			$oldMansWarId = DB::table('books')->insertGetId([
				'ISBN' => '9780765348272',
				'title' => 'Old Man\'s War',
				'author' => 'John Scalzi',
				'genre' => 'science-fiction',
			]);
			
			$redshirtsId = DB::table('books')->insertGetId([
				'ISBN' => '9780765334794',
				'title' => 'Redshirts',
				'author' => 'John Scalzi',
				'genre' => 'science-fiction',
			]);
			
			$childrenOfTimeId = DB::table('books')->insertGetId([
				'ISBN' => '9780316452502',
				'title' => 'Children of Time',
				'author' => 'Adrian Tchaikovsky',
				'genre' => 'science-fiction',
			]);
			
			$blindsightId = DB::table('books')->insertGetId([
				'ISBN' => '9780765319647',
				'title' => 'Blindsight',
				'author' => 'Peter Watts',
				'genre' => 'science-fiction',
			]);
			
			$aFireUponTheDeepId = DB::table('books')->insertGetId([
				'ISBN' => '9780812515282',
				'title' => 'A Fire Upon the Deep',
				'author' => 'Vernor Vinge',
				'genre' => 'science-fiction',
			]);
			
			$aDeepnessInTheSkyId = DB::table('books')->insertGetId([
				'ISBN' => '9780812536355',
				'title' => 'A Deepness in the Sky',
				'author' => 'Vernor Vinge',
				'genre' => 'science-fiction',
			]);
			
			$stationElevenId = DB::table('books')->insertGetId([
				'ISBN' => '9780804172448',
				'title' => 'Station Eleven',
				'author' => 'Emily St. John Mandel',
				'genre' => 'science-fiction',
			]);
			
			$seaOfTranquilityId = DB::table('books')->insertGetId([
				'ISBN' => '9780593321447',
				'title' => 'Sea of Tranquility',
				'author' => 'Emily St. John Mandel',
				'genre' => 'science-fiction',
			]);
			
			$darkMatterId = DB::table('books')->insertGetId([
				'ISBN' => '9781101904244',
				'title' => 'Dark Matter',
				'author' => 'Blake Crouch',
				'genre' => 'science-fiction',
			]);
			
			$recursionId = DB::table('books')->insertGetId([
				'ISBN' => '9781524759797',
				'title' => 'Recursion',
				'author' => 'Blake Crouch',
				'genre' => 'science-fiction',
			]);
			
			$allSystemsRedId = DB::table('books')->insertGetId([
				'ISBN' => '9780765397539',
				'title' => 'All Systems Red',
				'author' => 'Martha Wells',
				'genre' => 'science-fiction',
			]);
			
			$ancillaryJusticeId = DB::table('books')->insertGetId([
				'ISBN' => '9780316246620',
				'title' => 'Ancillary Justice',
				'author' => 'Ann Leckie',
				'genre' => 'science-fiction',
			]);
			
			$aMemoryCalledEmpireId = DB::table('books')->insertGetId([
				'ISBN' => '9781250186430',
				'title' => 'A Memory Called Empire',
				'author' => 'Arkady Martine',
				'genre' => 'science-fiction',
			]);
			
			$theFifthSeasonId = DB::table('books')->insertGetId([
				'ISBN' => '9780316229296',
				'title' => 'The Fifth Season',
				'author' => 'N. K. Jemisin',
				'genre' => 'fantasy',
			]);
			
			$theObeliskGateId = DB::table('books')->insertGetId([
				'ISBN' => '9780316229265',
				'title' => 'The Obelisk Gate',
				'author' => 'N. K. Jemisin',
				'genre' => 'fantasy',
			]);
			
			$theStoneSkyId = DB::table('books')->insertGetId([
				'ISBN' => '9780316229241',
				'title' => 'The Stone Sky',
				'author' => 'N. K. Jemisin',
				'genre' => 'fantasy',
			]);
			
			$theFellowshipOfTheRingId = DB::table('books')->insertGetId([
				'ISBN' => '9780547928210',
				'title' => 'The Fellowship of the Ring',
				'author' => 'J. R. R. Tolkien',
				'genre' => 'fantasy',
			]);
			
			$theTwoTowersId = DB::table('books')->insertGetId([
				'ISBN' => '9780547928203',
				'title' => 'The Two Towers',
				'author' => 'J. R. R. Tolkien',
				'genre' => 'fantasy',
			]);
			
			$theReturnOfTheKingId = DB::table('books')->insertGetId([
				'ISBN' => '9780547928197',
				'title' => 'The Return of the King',
				'author' => 'J. R. R. Tolkien',
				'genre' => 'fantasy',
			]);
			
			$theSilmarillionId = DB::table('books')->insertGetId([
				'ISBN' => '9780544338012',
				'title' => 'The Silmarillion',
				'author' => 'J. R. R. Tolkien',
				'genre' => 'fantasy',
			]);
			
			$aGameOfThronesId = DB::table('books')->insertGetId([
				'ISBN' => '9780553593716',
				'title' => 'A Game of Thrones',
				'author' => 'George R. R. Martin',
				'genre' => 'fantasy',
			]);
			
			$aClashOfKingsId = DB::table('books')->insertGetId([
				'ISBN' => '9780553579901',
				'title' => 'A Clash of Kings',
				'author' => 'George R. R. Martin',
				'genre' => 'fantasy',
			]);
			
			$aStormOfSwordsId = DB::table('books')->insertGetId([
				'ISBN' => '9780553573428',
				'title' => 'A Storm of Swords',
				'author' => 'George R. R. Martin',
				'genre' => 'fantasy',
			]);
			
			$aFeastForCrowsId = DB::table('books')->insertGetId([
				'ISBN' => '9780553582024',
				'title' => 'A Feast for Crows',
				'author' => 'George R. R. Martin',
				'genre' => 'fantasy',
			]);
			
			$aDanceWithDragonsId = DB::table('books')->insertGetId([
				'ISBN' => '9780553582017',
				'title' => 'A Dance with Dragons',
				'author' => 'George R. R. Martin',
				'genre' => 'fantasy',
			]);
			
			$theNameOfTheWindId = DB::table('books')->insertGetId([
				'ISBN' => '9780756404741',
				'title' => 'The Name of the Wind',
				'author' => 'Patrick Rothfuss',
				'genre' => 'fantasy',
			]);
			
			$theWiseMansFearId = DB::table('books')->insertGetId([
				'ISBN' => '9780756407919',
				'title' => 'The Wise Man\'s Fear',
				'author' => 'Patrick Rothfuss',
				'genre' => 'fantasy',
			]);
			
			$theWayOfKingsId = DB::table('books')->insertGetId([
				'ISBN' => '9780765326355',
				'title' => 'The Way of Kings',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$wordsOfRadianceId = DB::table('books')->insertGetId([
				'ISBN' => '9780765365286',
				'title' => 'Words of Radiance',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$oathbringerId = DB::table('books')->insertGetId([
				'ISBN' => '9780765365293',
				'title' => 'Oathbringer',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$rhythmOfWarId = DB::table('books')->insertGetId([
				'ISBN' => '9780765326386',
				'title' => 'Rhythm of War',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$mistbornTheFinalEmpireId = DB::table('books')->insertGetId([
				'ISBN' => '9780765350381',
				'title' => 'Mistborn: The Final Empire',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$theWellOfAscensionId = DB::table('books')->insertGetId([
				'ISBN' => '9780765356130',
				'title' => 'The Well of Ascension',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$theHeroOfAgesId = DB::table('books')->insertGetId([
				'ISBN' => '9780765356147',
				'title' => 'The Hero of Ages',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$warbreakerId = DB::table('books')->insertGetId([
				'ISBN' => '9780765360038',
				'title' => 'Warbreaker',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$elantrisId = DB::table('books')->insertGetId([
				'ISBN' => '9780765350374',
				'title' => 'Elantris',
				'author' => 'Brandon Sanderson',
				'genre' => 'fantasy',
			]);
			
			$americanGodsId = DB::table('books')->insertGetId([
				'ISBN' => '9780062572233',
				'title' => 'American Gods',
				'author' => 'Neil Gaiman',
				'genre' => 'fantasy',
			]);
			
			$neverwhereId = DB::table('books')->insertGetId([
				'ISBN' => '9780060557812',
				'title' => 'Neverwhere',
				'author' => 'Neil Gaiman',
				'genre' => 'fantasy',
			]);
			
			$stardustId = DB::table('books')->insertGetId([
				'ISBN' => '9780061689246',
				'title' => 'Stardust',
				'author' => 'Neil Gaiman',
				'genre' => 'fantasy',
			]);
			
			$theOceanAtTheEndOfTheLaneId = DB::table('books')->insertGetId([
				'ISBN' => '9780062255655',
				'title' => 'The Ocean at the End of the Lane',
				'author' => 'Neil Gaiman',
				'genre' => 'fantasy',
			]);
			
			$coralineId = DB::table('books')->insertGetId([
				'ISBN' => '9780380807345',
				'title' => 'Coraline',
				'author' => 'Neil Gaiman',
				'genre' => 'fantasy',
			]);
			
			$goodOmensId = DB::table('books')->insertGetId([
				'ISBN' => '9780060853983',
				'title' => 'Good Omens',
				'author' => 'Terry Pratchett',
				'genre' => 'fantasy',
			]);
			
			$theColourOfMagicId = DB::table('books')->insertGetId([
				'ISBN' => '9780062225672',
				'title' => 'The Colour of Magic',
				'author' => 'Terry Pratchett',
				'genre' => 'fantasy',
			]);
			
			$mortId = DB::table('books')->insertGetId([
				'ISBN' => '9780062225719',
				'title' => 'Mort',
				'author' => 'Terry Pratchett',
				'genre' => 'fantasy',
			]);
			
			$guardsGuardsId = DB::table('books')->insertGetId([
				'ISBN' => '9780062225757',
				'title' => 'Guards! Guards!',
				'author' => 'Terry Pratchett',
				'genre' => 'fantasy',
			]);
			
			$smallGodsId = DB::table('books')->insertGetId([
				'ISBN' => '9780062237378',
				'title' => 'Small Gods',
				'author' => 'Terry Pratchett',
				'genre' => 'fantasy',
			]);
			
			$goingPostalId = DB::table('books')->insertGetId([
				'ISBN' => '9780060502935',
				'title' => 'Going Postal',
				'author' => 'Terry Pratchett',
				'genre' => 'fantasy',
			]);
			
			$aWizardOfEarthseaId = DB::table('books')->insertGetId([
				'ISBN' => '9780547773742',
				'title' => 'A Wizard of Earthsea',
				'author' => 'Ursula K. Le Guin',
				'genre' => 'fantasy',
			]);
			
			$theTombsOfAtuanId = DB::table('books')->insertGetId([
				'ISBN' => '9780547773735',
				'title' => 'The Tombs of Atuan',
				'author' => 'Ursula K. Le Guin',
				'genre' => 'fantasy',
			]);
			
			$theFarthestShoreId = DB::table('books')->insertGetId([
				'ISBN' => '9780547773728',
				'title' => 'The Farthest Shore',
				'author' => 'Ursula K. Le Guin',
				'genre' => 'fantasy',
			]);
			
			$theLiesOfLockeLamoraId = DB::table('books')->insertGetId([
				'ISBN' => '9780553588941',
				'title' => 'The Lies of Locke Lamora',
				'author' => 'Scott Lynch',
				'genre' => 'fantasy',
			]);
			
			$redSeasUnderRedSkiesId = DB::table('books')->insertGetId([
				'ISBN' => '9780553588958',
				'title' => 'Red Seas Under Red Skies',
				'author' => 'Scott Lynch',
				'genre' => 'fantasy',
			]);
			
			$theBladeItselfId = DB::table('books')->insertGetId([
				'ISBN' => '9780316387316',
				'title' => 'The Blade Itself',
				'author' => 'Joe Abercrombie',
				'genre' => 'fantasy',
			]);
			
			$beforeTheyAreHangedId = DB::table('books')->insertGetId([
				'ISBN' => '9780316387354',
				'title' => 'Before They Are Hanged',
				'author' => 'Joe Abercrombie',
				'genre' => 'fantasy',
			]);
			
			$lastArgumentOfKingsId = DB::table('books')->insertGetId([
				'ISBN' => '9780316387408',
				'title' => 'Last Argument of Kings',
				'author' => 'Joe Abercrombie',
				'genre' => 'fantasy',
			]);
			
			$assassinsApprenticeId = DB::table('books')->insertGetId([
				'ISBN' => '9780553573398',
				'title' => 'Assassin\'s Apprentice',
				'author' => 'Robin Hobb',
				'genre' => 'fantasy',
			]);
			
			$royalAssassinId = DB::table('books')->insertGetId([
				'ISBN' => '9780553573411',
				'title' => 'Royal Assassin',
				'author' => 'Robin Hobb',
				'genre' => 'fantasy',
			]);
			
			$assassinsQuestId = DB::table('books')->insertGetId([
				'ISBN' => '9780553565690',
				'title' => 'Assassin\'s Quest',
				'author' => 'Robin Hobb',
				'genre' => 'fantasy',
			]);
			
			$jonathanStrangeAndMrNorrellId = DB::table('books')->insertGetId([
				'ISBN' => '9780765356154',
				'title' => 'Jonathan Strange & Mr Norrell',
				'author' => 'Susanna Clarke',
				'genre' => 'fantasy',
			]);
			
			$piranesiId = DB::table('books')->insertGetId([
				'ISBN' => '9781635575996',
				'title' => 'Piranesi',
				'author' => 'Susanna Clarke',
				'genre' => 'fantasy',
			]);
			
			$circeId = DB::table('books')->insertGetId([
				'ISBN' => '9780316556347',
				'title' => 'Circe',
				'author' => 'Madeline Miller',
				'genre' => 'fantasy',
			]);
			
			$theSongOfAchillesId = DB::table('books')->insertGetId([
				'ISBN' => '9780062060624',
				'title' => 'The Song of Achilles',
				'author' => 'Madeline Miller',
				'genre' => 'fantasy',
			]);
			
			$theNightCircusId = DB::table('books')->insertGetId([
				'ISBN' => '9780307744432',
				'title' => 'The Night Circus',
				'author' => 'Erin Morgenstern',
				'genre' => 'fantasy',
			]);
			
			$theStarlessSeaId = DB::table('books')->insertGetId([
				'ISBN' => '9781101971383',
				'title' => 'The Starless Sea',
				'author' => 'Erin Morgenstern',
				'genre' => 'fantasy',
			]);
			
			$thePrioryOfTheOrangeTreeId = DB::table('books')->insertGetId([
				'ISBN' => '9781635570298',
				'title' => 'The Priory of the Orange Tree',
				'author' => 'Samantha Shannon',
				'genre' => 'fantasy',
			]);
			
			$thePoppyWarId = DB::table('books')->insertGetId([
				'ISBN' => '9780062662583',
				'title' => 'The Poppy War',
				'author' => 'R. F. Kuang',
				'genre' => 'fantasy',
			]);
			
			$babelId = DB::table('books')->insertGetId([
				'ISBN' => '9780063021426',
				'title' => 'Babel',
				'author' => 'R. F. Kuang',
				'genre' => 'fantasy',
			]);
			
			$gardensOfTheMoonId = DB::table('books')->insertGetId([
				'ISBN' => '9780765348784',
				'title' => 'Gardens of the Moon',
				'author' => 'Steven Erikson',
				'genre' => 'fantasy',
			]);
			
			$deadhouseGatesId = DB::table('books')->insertGetId([
				'ISBN' => '9780765348791',
				'title' => 'Deadhouse Gates',
				'author' => 'Steven Erikson',
				'genre' => 'fantasy',
			]);
			
			$memoriesOfIceId = DB::table('books')->insertGetId([
				'ISBN' => '9780765348807',
				'title' => 'Memories of Ice',
				'author' => 'Steven Erikson',
				'genre' => 'fantasy',
			]);
			
			$theLastWishId = DB::table('books')->insertGetId([
				'ISBN' => '9780316029186',
				'title' => 'The Last Wish',
				'author' => 'Andrzej Sapkowski',
				'genre' => 'fantasy',
			]);
			
			$swordOfDestinyId = DB::table('books')->insertGetId([
				'ISBN' => '9780316389709',
				'title' => 'Sword of Destiny',
				'author' => 'Andrzej Sapkowski',
				'genre' => 'fantasy',
			]);
			
			$bloodOfElvesId = DB::table('books')->insertGetId([
				'ISBN' => '9780316029193',
				'title' => 'Blood of Elves',
				'author' => 'Andrzej Sapkowski',
				'genre' => 'fantasy',
			]);
			
			$theBearAndTheNightingaleId = DB::table('books')->insertGetId([
				'ISBN' => '9781101885956',
				'title' => 'The Bear and the Nightingale',
				'author' => 'Katherine Arden',
				'genre' => 'fantasy',
			]);
			
			$toKillAMockingbirdId = DB::table('books')->insertGetId([
				'ISBN' => '9780061120084',
				'title' => 'To Kill a Mockingbird',
				'author' => 'Harper Lee',
				'genre' => 'fiction',
			]);
			
			$goSetAWatchmanId = DB::table('books')->insertGetId([
				'ISBN' => '9780062409850',
				'title' => 'Go Set a Watchman',
				'author' => 'Harper Lee',
				'genre' => 'fiction',
			]);
			
			$animalFarmId = DB::table('books')->insertGetId([
				'ISBN' => '9780451526342',
				'title' => 'Animal Farm',
				'author' => 'George Orwell',
				'genre' => 'satire',
			]);
			
			$braveNewWorldId = DB::table('books')->insertGetId([
				'ISBN' => '9780060850524',
				'title' => 'Brave New World',
				'author' => 'Aldous Huxley',
				'genre' => 'dystopian',
			]);
			
			$theHandmaidsTaleId = DB::table('books')->insertGetId([
				'ISBN' => '9780385490818',
				'title' => 'The Handmaid\'s Tale',
				'author' => 'Margaret Atwood',
				'genre' => 'dystopian',
			]);
			
			$theTestamentsId = DB::table('books')->insertGetId([
				'ISBN' => '9780385543781',
				'title' => 'The Testaments',
				'author' => 'Margaret Atwood',
				'genre' => 'dystopian',
			]);
			
			$oryxAndCrakeId = DB::table('books')->insertGetId([
				'ISBN' => '9780385721677',
				'title' => 'Oryx and Crake',
				'author' => 'Margaret Atwood',
				'genre' => 'science-fiction',
			]);
			
			$theRoadId = DB::table('books')->insertGetId([
				'ISBN' => '9780307387899',
				'title' => 'The Road',
				'author' => 'Cormac McCarthy',
				'genre' => 'post-apocalyptic',
			]);
			
			$bloodMeridianId = DB::table('books')->insertGetId([
				'ISBN' => '9780679728757',
				'title' => 'Blood Meridian',
				'author' => 'Cormac McCarthy',
				'genre' => 'western',
			]);
			
			$noCountryForOldMenId = DB::table('books')->insertGetId([
				'ISBN' => '9780375706677',
				'title' => 'No Country for Old Men',
				'author' => 'Cormac McCarthy',
				'genre' => 'thriller',
			]);
			
			$allThePrettyHorsesId = DB::table('books')->insertGetId([
				'ISBN' => '9780679744399',
				'title' => 'All the Pretty Horses',
				'author' => 'Cormac McCarthy',
				'genre' => 'western',
			]);
			
			$theGreatGatsbyId = DB::table('books')->insertGetId([
				'ISBN' => '9780743273565',
				'title' => 'The Great Gatsby',
				'author' => 'F. Scott Fitzgerald',
				'genre' => 'classic',
			]);
			
			$tenderIsTheNightId = DB::table('books')->insertGetId([
				'ISBN' => '9780684801544',
				'title' => 'Tender Is the Night',
				'author' => 'F. Scott Fitzgerald',
				'genre' => 'classic',
			]);
			
			$theCatcherInTheRyeId = DB::table('books')->insertGetId([
				'ISBN' => '9780316769488',
				'title' => 'The Catcher in the Rye',
				'author' => 'J. D. Salinger',
				'genre' => 'classic',
			]);
			
			$frannyAndZooeyId = DB::table('books')->insertGetId([
				'ISBN' => '9780316769495',
				'title' => 'Franny and Zooey',
				'author' => 'J. D. Salinger',
				'genre' => 'fiction',
			]);
			
			$prideAndPrejudiceId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439518',
				'title' => 'Pride and Prejudice',
				'author' => 'Jane Austen',
				'genre' => 'romance',
			]);
			
			$senseAndSensibilityId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439662',
				'title' => 'Sense and Sensibility',
				'author' => 'Jane Austen',
				'genre' => 'romance',
			]);
			
			$emmaId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439587',
				'title' => 'Emma',
				'author' => 'Jane Austen',
				'genre' => 'romance',
			]);
			
			$persuasionId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439686',
				'title' => 'Persuasion',
				'author' => 'Jane Austen',
				'genre' => 'romance',
			]);
			
			$northangerAbbeyId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439792',
				'title' => 'Northanger Abbey',
				'author' => 'Jane Austen',
				'genre' => 'romance',
			]);
			
			$mansfieldParkId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439808',
				'title' => 'Mansfield Park',
				'author' => 'Jane Austen',
				'genre' => 'classic',
			]);
			
			$janeEyreId = DB::table('books')->insertGetId([
				'ISBN' => '9780141441146',
				'title' => 'Jane Eyre',
				'author' => 'Charlotte Bronte',
				'genre' => 'classic',
			]);
			
			$wutheringHeightsId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439556',
				'title' => 'Wuthering Heights',
				'author' => 'Emily Bronte',
				'genre' => 'classic',
			]);
			
			$frankensteinId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439471',
				'title' => 'Frankenstein',
				'author' => 'Mary Shelley',
				'genre' => 'horror',
			]);
			
			$draculaId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439846',
				'title' => 'Dracula',
				'author' => 'Bram Stoker',
				'genre' => 'horror',
			]);
			
			$thePictureOfDorianGrayId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439570',
				'title' => 'The Picture of Dorian Gray',
				'author' => 'Oscar Wilde',
				'genre' => 'classic',
			]);
			
			$theShiningId = DB::table('books')->insertGetId([
				'ISBN' => '9780307743657',
				'title' => 'The Shining',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$itId = DB::table('books')->insertGetId([
				'ISBN' => '9781501142970',
				'title' => 'It',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$theStandId = DB::table('books')->insertGetId([
				'ISBN' => '9780307743688',
				'title' => 'The Stand',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$petSemataryId = DB::table('books')->insertGetId([
				'ISBN' => '9781982115982',
				'title' => 'Pet Sematary',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$miseryId = DB::table('books')->insertGetId([
				'ISBN' => '9781501143106',
				'title' => 'Misery',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$carrieId = DB::table('books')->insertGetId([
				'ISBN' => '9780307743664',
				'title' => 'Carrie',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$salemsLotId = DB::table('books')->insertGetId([
				'ISBN' => '9780307743671',
				'title' => 'Salem\'s Lot',
				'author' => 'Stephen King',
				'genre' => 'horror',
			]);
			
			$theGreenMileId = DB::table('books')->insertGetId([
				'ISBN' => '9781501160462',
				'title' => 'The Green Mile',
				'author' => 'Stephen King',
				'genre' => 'fiction',
			]);
			
			$theHauntingOfHillHouseId = DB::table('books')->insertGetId([
				'ISBN' => '9780143039983',
				'title' => 'The Haunting of Hill House',
				'author' => 'Shirley Jackson',
				'genre' => 'horror',
			]);
			
			$weHaveAlwaysLivedInTheCastleId = DB::table('books')->insertGetId([
				'ISBN' => '9780143039976',
				'title' => 'We Have Always Lived in the Castle',
				'author' => 'Shirley Jackson',
				'genre' => 'horror',
			]);
			
			$houseOfLeavesId = DB::table('books')->insertGetId([
				'ISBN' => '9780375703768',
				'title' => 'House of Leaves',
				'author' => 'Mark Z. Danielewski',
				'genre' => 'horror',
			]);
			
			$mexicanGothicId = DB::table('books')->insertGetId([
				'ISBN' => '9780525620785',
				'title' => 'Mexican Gothic',
				'author' => 'Silvia Moreno-Garcia',
				'genre' => 'horror',
			]);
			
			$interviewWithTheVampireId = DB::table('books')->insertGetId([
				'ISBN' => '9780345337665',
				'title' => 'Interview with the Vampire',
				'author' => 'Anne Rice',
				'genre' => 'horror',
			]);
			
			$theExorcistId = DB::table('books')->insertGetId([
				'ISBN' => '9780062094360',
				'title' => 'The Exorcist',
				'author' => 'William Peter Blatty',
				'genre' => 'horror',
			]);
			
			$andThenThereWereNoneId = DB::table('books')->insertGetId([
				'ISBN' => '9780062073488',
				'title' => 'And Then There Were None',
				'author' => 'Agatha Christie',
				'genre' => 'mystery',
			]);
			
			$murderOnTheOrientExpressId = DB::table('books')->insertGetId([
				'ISBN' => '9780062693662',
				'title' => 'Murder on the Orient Express',
				'author' => 'Agatha Christie',
				'genre' => 'mystery',
			]);
			
			$theMurderOfRogerAckroydId = DB::table('books')->insertGetId([
				'ISBN' => '9780062073563',
				'title' => 'The Murder of Roger Ackroyd',
				'author' => 'Agatha Christie',
				'genre' => 'mystery',
			]);
			
			$deathOnTheNileId = DB::table('books')->insertGetId([
				'ISBN' => '9780062073556',
				'title' => 'Death on the Nile',
				'author' => 'Agatha Christie',
				'genre' => 'mystery',
			]);
			
			$crookedHouseId = DB::table('books')->insertGetId([
				'ISBN' => '9780062073501',
				'title' => 'Crooked House',
				'author' => 'Agatha Christie',
				'genre' => 'mystery',
			]);
			
			$theHoundOfTheBaskervillesId = DB::table('books')->insertGetId([
				'ISBN' => '9780140437867',
				'title' => 'The Hound of the Baskervilles',
				'author' => 'Arthur Conan Doyle',
				'genre' => 'mystery',
			]);
			
			$aStudyInScarletId = DB::table('books')->insertGetId([
				'ISBN' => '9780140439083',
				'title' => 'A Study in Scarlet',
				'author' => 'Arthur Conan Doyle',
				'genre' => 'mystery',
			]);
			
			$theSignOfTheFourId = DB::table('books')->insertGetId([
				'ISBN' => '9780140439076',
				'title' => 'The Sign of the Four',
				'author' => 'Arthur Conan Doyle',
				'genre' => 'mystery',
			]);
			
			$theBigSleepId = DB::table('books')->insertGetId([
				'ISBN' => '9780394758282',
				'title' => 'The Big Sleep',
				'author' => 'Raymond Chandler',
				'genre' => 'mystery',
			]);
			
			$theLongGoodbyeId = DB::table('books')->insertGetId([
				'ISBN' => '9780394757681',
				'title' => 'The Long Goodbye',
				'author' => 'Raymond Chandler',
				'genre' => 'mystery',
			]);
			
			$theMalteseFalconId = DB::table('books')->insertGetId([
				'ISBN' => '9780679722649',
				'title' => 'The Maltese Falcon',
				'author' => 'Dashiell Hammett',
				'genre' => 'mystery',
			]);
			
			$goneGirlId = DB::table('books')->insertGetId([
				'ISBN' => '9780307588371',
				'title' => 'Gone Girl',
				'author' => 'Gillian Flynn',
				'genre' => 'thriller',
			]);
			
			$sharpObjectsId = DB::table('books')->insertGetId([
				'ISBN' => '9780307341556',
				'title' => 'Sharp Objects',
				'author' => 'Gillian Flynn',
				'genre' => 'thriller',
			]);
			
			$darkPlacesId = DB::table('books')->insertGetId([
				'ISBN' => '9780307341570',
				'title' => 'Dark Places',
				'author' => 'Gillian Flynn',
				'genre' => 'thriller',
			]);
			
			$theGirlWithTheDragonTattooId = DB::table('books')->insertGetId([
				'ISBN' => '9780307949486',
				'title' => 'The Girl with the Dragon Tattoo',
				'author' => 'Stieg Larsson',
				'genre' => 'thriller',
			]);
			
			$theGirlWhoPlayedWithFireId = DB::table('books')->insertGetId([
				'ISBN' => '9780307949493',
				'title' => 'The Girl Who Played with Fire',
				'author' => 'Stieg Larsson',
				'genre' => 'thriller',
			]);
			
			$theSilenceOfTheLambsId = DB::table('books')->insertGetId([
				'ISBN' => '9780312924584',
				'title' => 'The Silence of the Lambs',
				'author' => 'Thomas Harris',
				'genre' => 'thriller',
			]);
			
			$redDragonId = DB::table('books')->insertGetId([
				'ISBN' => '9780425228227',
				'title' => 'Red Dragon',
				'author' => 'Thomas Harris',
				'genre' => 'thriller',
			]);
			
			$theDaVinciCodeId = DB::table('books')->insertGetId([
				'ISBN' => '9780307474278',
				'title' => 'The Da Vinci Code',
				'author' => 'Dan Brown',
				'genre' => 'thriller',
			]);
			
			$angelsAndDemonsId = DB::table('books')->insertGetId([
				'ISBN' => '9780743493468',
				'title' => 'Angels & Demons',
				'author' => 'Dan Brown',
				'genre' => 'thriller',
			]);
			
			$theSilentPatientId = DB::table('books')->insertGetId([
				'ISBN' => '9781250301697',
				'title' => 'The Silent Patient',
				'author' => 'Alex Michaelides',
				'genre' => 'thriller',
			]);
			
			$theGirlOnTheTrainId = DB::table('books')->insertGetId([
				'ISBN' => '9781594634024',
				'title' => 'The Girl on the Train',
				'author' => 'Paula Hawkins',
				'genre' => 'thriller',
			]);
			
			$inTheWoodsId = DB::table('books')->insertGetId([
				'ISBN' => '9780143113492',
				'title' => 'In the Woods',
				'author' => 'Tana French',
				'genre' => 'mystery',
			]);
			
			$theLikenessId = DB::table('books')->insertGetId([
				'ISBN' => '9780143115625',
				'title' => 'The Likeness',
				'author' => 'Tana French',
				'genre' => 'mystery',
			]);
			
			$theThursdayMurderClubId = DB::table('books')->insertGetId([
				'ISBN' => '9781984880987',
				'title' => 'The Thursday Murder Club',
				'author' => 'Richard Osman',
				'genre' => 'mystery',
			]);
			
			$theSecretHistoryId = DB::table('books')->insertGetId([
				'ISBN' => '9781400031702',
				'title' => 'The Secret History',
				'author' => 'Donna Tartt',
				'genre' => 'mystery',
			]);
			
			$theGoldfinchId = DB::table('books')->insertGetId([
				'ISBN' => '9780316055444',
				'title' => 'The Goldfinch',
				'author' => 'Donna Tartt',
				'genre' => 'fiction',
			]);
			
			$oneHundredYearsOfSolitudeId = DB::table('books')->insertGetId([
				'ISBN' => '9780060883287',
				'title' => 'One Hundred Years of Solitude',
				'author' => 'Gabriel Garcia Marquez',
				'genre' => 'magical-realism',
			]);
			
			$loveInTheTimeOfCholeraId = DB::table('books')->insertGetId([
				'ISBN' => '9780307389732',
				'title' => 'Love in the Time of Cholera',
				'author' => 'Gabriel Garcia Marquez',
				'genre' => 'romance',
			]);
			
			$chronicleOfADeathForetoldId = DB::table('books')->insertGetId([
				'ISBN' => '9781400034710',
				'title' => 'Chronicle of a Death Foretold',
				'author' => 'Gabriel Garcia Marquez',
				'genre' => 'fiction',
			]);
			
			$theShadowOfTheWindId = DB::table('books')->insertGetId([
				'ISBN' => '9780143034902',
				'title' => 'The Shadow of the Wind',
				'author' => 'Carlos Ruiz Zafon',
				'genre' => 'mystery',
			]);
			
			$kafkaOnTheShoreId = DB::table('books')->insertGetId([
				'ISBN' => '9781400079278',
				'title' => 'Kafka on the Shore',
				'author' => 'Haruki Murakami',
				'genre' => 'magical-realism',
			]);
			
			$norwegianWoodId = DB::table('books')->insertGetId([
				'ISBN' => '9780375704024',
				'title' => 'Norwegian Wood',
				'author' => 'Haruki Murakami',
				'genre' => 'fiction',
			]);
			
			$theWindUpBirdChronicleId = DB::table('books')->insertGetId([
				'ISBN' => '9780679775430',
				'title' => 'The Wind-Up Bird Chronicle',
				'author' => 'Haruki Murakami',
				'genre' => 'magical-realism',
			]);
			
			$hardBoiledWonderlandAndTheEndOfTheWorldId = DB::table('books')->insertGetId([
				'ISBN' => '9780679743460',
				'title' => 'Hard-Boiled Wonderland and the End of the World',
				'author' => 'Haruki Murakami',
				'genre' => 'science-fiction',
			]);
			
			$crimeAndPunishmentId = DB::table('books')->insertGetId([
				'ISBN' => '9780143107637',
				'title' => 'Crime and Punishment',
				'author' => 'Fyodor Dostoevsky',
				'genre' => 'classic',
			]);
			
			$theBrothersKaramazovId = DB::table('books')->insertGetId([
				'ISBN' => '9780374528379',
				'title' => 'The Brothers Karamazov',
				'author' => 'Fyodor Dostoevsky',
				'genre' => 'classic',
			]);
			
			$theIdiotId = DB::table('books')->insertGetId([
				'ISBN' => '9780375702242',
				'title' => 'The Idiot',
				'author' => 'Fyodor Dostoevsky',
				'genre' => 'classic',
			]);
			
			$notesFromUndergroundId = DB::table('books')->insertGetId([
				'ISBN' => '9780679734529',
				'title' => 'Notes from Underground',
				'author' => 'Fyodor Dostoevsky',
				'genre' => 'classic',
			]);
			
			$warAndPeaceId = DB::table('books')->insertGetId([
				'ISBN' => '9781400079988',
				'title' => 'War and Peace',
				'author' => 'Leo Tolstoy',
				'genre' => 'historical-fiction',
			]);
			
			$annaKareninaId = DB::table('books')->insertGetId([
				'ISBN' => '9780143035008',
				'title' => 'Anna Karenina',
				'author' => 'Leo Tolstoy',
				'genre' => 'classic',
			]);
			
			$theDeathOfIvanIlyichId = DB::table('books')->insertGetId([
				'ISBN' => '9780553210354',
				'title' => 'The Death of Ivan Ilyich',
				'author' => 'Leo Tolstoy',
				'genre' => 'classic',
			]);
			
			$theCountOfMonteCristoId = DB::table('books')->insertGetId([
				'ISBN' => '9780140449266',
				'title' => 'The Count of Monte Cristo',
				'author' => 'Alexandre Dumas',
				'genre' => 'adventure',
			]);
			
			$theThreeMusketeersId = DB::table('books')->insertGetId([
				'ISBN' => '9780140449273',
				'title' => 'The Three Musketeers',
				'author' => 'Alexandre Dumas',
				'genre' => 'adventure',
			]);
			
			$lesMiserablesId = DB::table('books')->insertGetId([
				'ISBN' => '9780451419439',
				'title' => 'Les Miserables',
				'author' => 'Victor Hugo',
				'genre' => 'historical-fiction',
			]);
			
			$theHunchbackOfNotreDameId = DB::table('books')->insertGetId([
				'ISBN' => '9780140443530',
				'title' => 'The Hunchback of Notre-Dame',
				'author' => 'Victor Hugo',
				'genre' => 'classic',
			]);
			
			$donQuixoteId = DB::table('books')->insertGetId([
				'ISBN' => '9780060934347',
				'title' => 'Don Quixote',
				'author' => 'Miguel de Cervantes',
				'genre' => 'classic',
			]);
			
			$mobyDickId = DB::table('books')->insertGetId([
				'ISBN' => '9780142437247',
				'title' => 'Moby-Dick',
				'author' => 'Herman Melville',
				'genre' => 'adventure',
			]);
			
			$theOdysseyId = DB::table('books')->insertGetId([
				'ISBN' => '9780140268867',
				'title' => 'The Odyssey',
				'author' => 'Homer',
				'genre' => 'classic',
			]);
			
			$theIliadId = DB::table('books')->insertGetId([
				'ISBN' => '9780140275360',
				'title' => 'The Iliad',
				'author' => 'Homer',
				'genre' => 'classic',
			]);
			
			$slaughterhouseFiveId = DB::table('books')->insertGetId([
				'ISBN' => '9780385333849',
				'title' => 'Slaughterhouse-Five',
				'author' => 'Kurt Vonnegut',
				'genre' => 'science-fiction',
			]);
			
			$catsCradleId = DB::table('books')->insertGetId([
				'ISBN' => '9780385333481',
				'title' => 'Cat\'s Cradle',
				'author' => 'Kurt Vonnegut',
				'genre' => 'satire',
			]);
			
			$breakfastOfChampionsId = DB::table('books')->insertGetId([
				'ISBN' => '9780385334204',
				'title' => 'Breakfast of Champions',
				'author' => 'Kurt Vonnegut',
				'genre' => 'satire',
			]);
			
			$theSirensOfTitanId = DB::table('books')->insertGetId([
				'ISBN' => '9780385333498',
				'title' => 'The Sirens of Titan',
				'author' => 'Kurt Vonnegut',
				'genre' => 'science-fiction',
			]);
			
			$theGrapesOfWrathId = DB::table('books')->insertGetId([
				'ISBN' => '9780143039433',
				'title' => 'The Grapes of Wrath',
				'author' => 'John Steinbeck',
				'genre' => 'historical-fiction',
			]);
			
			$eastOfEdenId = DB::table('books')->insertGetId([
				'ISBN' => '9780140186390',
				'title' => 'East of Eden',
				'author' => 'John Steinbeck',
				'genre' => 'classic',
			]);
			
			$ofMiceAndMenId = DB::table('books')->insertGetId([
				'ISBN' => '9780140177398',
				'title' => 'Of Mice and Men',
				'author' => 'John Steinbeck',
				'genre' => 'classic',
			]);
			
			$canneryRowId = DB::table('books')->insertGetId([
				'ISBN' => '9780140187373',
				'title' => 'Cannery Row',
				'author' => 'John Steinbeck',
				'genre' => 'fiction',
			]);
			
			$theAlchemistId = DB::table('books')->insertGetId([
				'ISBN' => '9780062315007',
				'title' => 'The Alchemist',
				'author' => 'Paulo Coelho',
				'genre' => 'fiction',
			]);
			
			$lifeOfPiId = DB::table('books')->insertGetId([
				'ISBN' => '9780156027328',
				'title' => 'Life of Pi',
				'author' => 'Yann Martel',
				'genre' => 'adventure',
			]);
			
			$theKiteRunnerId = DB::table('books')->insertGetId([
				'ISBN' => '9781594631931',
				'title' => 'The Kite Runner',
				'author' => 'Khaled Hosseini',
				'genre' => 'historical-fiction',
			]);
			
			$aThousandSplendidSunsId = DB::table('books')->insertGetId([
				'ISBN' => '9781594483851',
				'title' => 'A Thousand Splendid Suns',
				'author' => 'Khaled Hosseini',
				'genre' => 'historical-fiction',
			]);
			
			$theBookThiefId = DB::table('books')->insertGetId([
				'ISBN' => '9780375842207',
				'title' => 'The Book Thief',
				'author' => 'Markus Zusak',
				'genre' => 'historical-fiction',
			]);
			
			$allTheLightWeCannotSeeId = DB::table('books')->insertGetId([
				'ISBN' => '9781501173219',
				'title' => 'All the Light We Cannot See',
				'author' => 'Anthony Doerr',
				'genre' => 'historical-fiction',
			]);
			
			$cloudCuckooLandId = DB::table('books')->insertGetId([
				'ISBN' => '9781982168438',
				'title' => 'Cloud Cuckoo Land',
				'author' => 'Anthony Doerr',
				'genre' => 'historical-fiction',
			]);
			
			$theNightingaleId = DB::table('books')->insertGetId([
				'ISBN' => '9781250080400',
				'title' => 'The Nightingale',
				'author' => 'Kristin Hannah',
				'genre' => 'historical-fiction',
			]);
			
			$theFourWindsId = DB::table('books')->insertGetId([
				'ISBN' => '9781250178602',
				'title' => 'The Four Winds',
				'author' => 'Kristin Hannah',
				'genre' => 'historical-fiction',
			]);
			
			$thePillarsOfTheEarthId = DB::table('books')->insertGetId([
				'ISBN' => '9780451166890',
				'title' => 'The Pillars of the Earth',
				'author' => 'Ken Follett',
				'genre' => 'historical-fiction',
			]);
			
			$worldWithoutEndId = DB::table('books')->insertGetId([
				'ISBN' => '9780451228376',
				'title' => 'World Without End',
				'author' => 'Ken Follett',
				'genre' => 'historical-fiction',
			]);
			
			$wolfHallId = DB::table('books')->insertGetId([
				'ISBN' => '9780805080681',
				'title' => 'Wolf Hall',
				'author' => 'Hilary Mantel',
				'genre' => 'historical-fiction',
			]);
			
			$bringUpTheBodiesId = DB::table('books')->insertGetId([
				'ISBN' => '9781250024176',
				'title' => 'Bring Up the Bodies',
				'author' => 'Hilary Mantel',
				'genre' => 'historical-fiction',
			]);
			
			$pachinkoId = DB::table('books')->insertGetId([
				'ISBN' => '9781455563920',
				'title' => 'Pachinko',
				'author' => 'Min Jin Lee',
				'genre' => 'historical-fiction',
			]);
			
			$homegoingId = DB::table('books')->insertGetId([
				'ISBN' => '9781101971062',
				'title' => 'Homegoing',
				'author' => 'Yaa Gyasi',
				'genre' => 'historical-fiction',
			]);
			
			$belovedId = DB::table('books')->insertGetId([
				'ISBN' => '9781400033416',
				'title' => 'Beloved',
				'author' => 'Toni Morrison',
				'genre' => 'historical-fiction',
			]);
			
			$songOfSolomonId = DB::table('books')->insertGetId([
				'ISBN' => '9781400033423',
				'title' => 'Song of Solomon',
				'author' => 'Toni Morrison',
				'genre' => 'fiction',
			]);
			
			$theBluestEyeId = DB::table('books')->insertGetId([
				'ISBN' => '9780307278449',
				'title' => 'The Bluest Eye',
				'author' => 'Toni Morrison',
				'genre' => 'fiction',
			]);
			
			$invisibleManId = DB::table('books')->insertGetId([
				'ISBN' => '9780679732761',
				'title' => 'Invisible Man',
				'author' => 'Ralph Ellison',
				'genre' => 'classic',
			]);
			
			$theirEyesWereWatchingGodId = DB::table('books')->insertGetId([
				'ISBN' => '9780061120060',
				'title' => 'Their Eyes Were Watching God',
				'author' => 'Zora Neale Hurston',
				'genre' => 'classic',
			]);
			
			$theColorPurpleId = DB::table('books')->insertGetId([
				'ISBN' => '9780156028356',
				'title' => 'The Color Purple',
				'author' => 'Alice Walker',
				'genre' => 'classic',
			]);
			
			$nativeSonId = DB::table('books')->insertGetId([
				'ISBN' => '9780060929800',
				'title' => 'Native Son',
				'author' => 'Richard Wright',
				'genre' => 'classic',
			]);
			
			$theOldManAndTheSeaId = DB::table('books')->insertGetId([
				'ISBN' => '9780684801223',
				'title' => 'The Old Man and the Sea',
				'author' => 'Ernest Hemingway',
				'genre' => 'classic',
			]);
			
			$theSunAlsoRisesId = DB::table('books')->insertGetId([
				'ISBN' => '9780743297332',
				'title' => 'The Sun Also Rises',
				'author' => 'Ernest Hemingway',
				'genre' => 'classic',
			]);
			
			$aFarewellToArmsId = DB::table('books')->insertGetId([
				'ISBN' => '9780684801469',
				'title' => 'A Farewell to Arms',
				'author' => 'Ernest Hemingway',
				'genre' => 'classic',
			]);
			
			$forWhomTheBellTollsId = DB::table('books')->insertGetId([
				'ISBN' => '9780684803357',
				'title' => 'For Whom the Bell Tolls',
				'author' => 'Ernest Hemingway',
				'genre' => 'historical-fiction',
			]);
			
			$theStrangerId = DB::table('books')->insertGetId([
				'ISBN' => '9780679720201',
				'title' => 'The Stranger',
				'author' => 'Albert Camus',
				'genre' => 'philosophy',
			]);
			
			$thePlagueId = DB::table('books')->insertGetId([
				'ISBN' => '9780679720218',
				'title' => 'The Plague',
				'author' => 'Albert Camus',
				'genre' => 'philosophy',
			]);
			
			$theMythOfSisyphusId = DB::table('books')->insertGetId([
				'ISBN' => '9780679733737',
				'title' => 'The Myth of Sisyphus',
				'author' => 'Albert Camus',
				'genre' => 'philosophy',
			]);
			
			$theTrialId = DB::table('books')->insertGetId([
				'ISBN' => '9780805209990',
				'title' => 'The Trial',
				'author' => 'Franz Kafka',
				'genre' => 'classic',
			]);
			
			$theMetamorphosisId = DB::table('books')->insertGetId([
				'ISBN' => '9780553213690',
				'title' => 'The Metamorphosis',
				'author' => 'Franz Kafka',
				'genre' => 'classic',
			]);
			
			$theCastleId = DB::table('books')->insertGetId([
				'ISBN' => '9780805211061',
				'title' => 'The Castle',
				'author' => 'Franz Kafka',
				'genre' => 'classic',
			]);
			
			$lolitaId = DB::table('books')->insertGetId([
				'ISBN' => '9780679723165',
				'title' => 'Lolita',
				'author' => 'Vladimir Nabokov',
				'genre' => 'classic',
			]);
			
			$paleFireId = DB::table('books')->insertGetId([
				'ISBN' => '9780679723424',
				'title' => 'Pale Fire',
				'author' => 'Vladimir Nabokov',
				'genre' => 'fiction',
			]);
			
			$theMasterAndMargaritaId = DB::table('books')->insertGetId([
				'ISBN' => '9780679760801',
				'title' => 'The Master and Margarita',
				'author' => 'Mikhail Bulgakov',
				'genre' => 'magical-realism',
			]);
			
			$doctorZhivagoId = DB::table('books')->insertGetId([
				'ISBN' => '9780307390950',
				'title' => 'Doctor Zhivago',
				'author' => 'Boris Pasternak',
				'genre' => 'historical-fiction',
			]);
			
			$theUnbearableLightnessOfBeingId = DB::table('books')->insertGetId([
				'ISBN' => '9780061148521',
				'title' => 'The Unbearable Lightness of Being',
				'author' => 'Milan Kundera',
				'genre' => 'philosophy',
			]);
			
			$theNameOfTheRoseId = DB::table('books')->insertGetId([
				'ISBN' => '9780544176560',
				'title' => 'The Name of the Rose',
				'author' => 'Umberto Eco',
				'genre' => 'mystery',
			]);
			
			$foucaultsPendulumId = DB::table('books')->insertGetId([
				'ISBN' => '9780156032971',
				'title' => 'Foucault\'s Pendulum',
				'author' => 'Umberto Eco',
				'genre' => 'fiction',
			]);
			
			$ifOnAWintersNightATravelerId = DB::table('books')->insertGetId([
				'ISBN' => '9780156439619',
				'title' => 'If on a winter\'s night a traveler',
				'author' => 'Italo Calvino',
				'genre' => 'fiction',
			]);
			
			$invisibleCitiesId = DB::table('books')->insertGetId([
				'ISBN' => '9780156453806',
				'title' => 'Invisible Cities',
				'author' => 'Italo Calvino',
				'genre' => 'fantasy',
			]);
			
			$midnightsChildrenId = DB::table('books')->insertGetId([
				'ISBN' => '9780812976533',
				'title' => 'Midnight\'s Children',
				'author' => 'Salman Rushdie',
				'genre' => 'magical-realism',
			]);
			
			$theSatanicVersesId = DB::table('books')->insertGetId([
				'ISBN' => '9780812976717',
				'title' => 'The Satanic Verses',
				'author' => 'Salman Rushdie',
				'genre' => 'magical-realism',
			]);
			
			$theGodOfSmallThingsId = DB::table('books')->insertGetId([
				'ISBN' => '9780812979657',
				'title' => 'The God of Small Things',
				'author' => 'Arundhati Roy',
				'genre' => 'fiction',
			]);
			
			$aFineBalanceId = DB::table('books')->insertGetId([
				'ISBN' => '9781400030651',
				'title' => 'A Fine Balance',
				'author' => 'Rohinton Mistry',
				'genre' => 'historical-fiction',
			]);
			
			$whiteTeethId = DB::table('books')->insertGetId([
				'ISBN' => '9780375703867',
				'title' => 'White Teeth',
				'author' => 'Zadie Smith',
				'genre' => 'fiction',
			]);
			
			$onBeautyId = DB::table('books')->insertGetId([
				'ISBN' => '9780143037743',
				'title' => 'On Beauty',
				'author' => 'Zadie Smith',
				'genre' => 'fiction',
			]);
			
			$atonementId = DB::table('books')->insertGetId([
				'ISBN' => '9780385721790',
				'title' => 'Atonement',
				'author' => 'Ian McEwan',
				'genre' => 'historical-fiction',
			]);
			
			$neverLetMeGoId = DB::table('books')->insertGetId([
				'ISBN' => '9781400078776',
				'title' => 'Never Let Me Go',
				'author' => 'Kazuo Ishiguro',
				'genre' => 'science-fiction',
			]);
			
			$theRemainsOfTheDayId = DB::table('books')->insertGetId([
				'ISBN' => '9780679731726',
				'title' => 'The Remains of the Day',
				'author' => 'Kazuo Ishiguro',
				'genre' => 'historical-fiction',
			]);
			
			$klaraAndTheSunId = DB::table('books')->insertGetId([
				'ISBN' => '9780593318171',
				'title' => 'Klara and the Sun',
				'author' => 'Kazuo Ishiguro',
				'genre' => 'science-fiction',
			]);
			
			$cloudAtlasId = DB::table('books')->insertGetId([
				'ISBN' => '9780375507250',
				'title' => 'Cloud Atlas',
				'author' => 'David Mitchell',
				'genre' => 'science-fiction',
			]);
			
			$theBoneClocksId = DB::table('books')->insertGetId([
				'ISBN' => '9780812976823',
				'title' => 'The Bone Clocks',
				'author' => 'David Mitchell',
				'genre' => 'fantasy',
			]);
			
			$infiniteJestId = DB::table('books')->insertGetId([
				'ISBN' => '9780316066525',
				'title' => 'Infinite Jest',
				'author' => 'David Foster Wallace',
				'genre' => 'fiction',
			]);
			
			$whiteNoiseId = DB::table('books')->insertGetId([
				'ISBN' => '9780143105985',
				'title' => 'White Noise',
				'author' => 'Don DeLillo',
				'genre' => 'fiction',
			]);
			
			$underworldId = DB::table('books')->insertGetId([
				'ISBN' => '9780684848150',
				'title' => 'Underworld',
				'author' => 'Don DeLillo',
				'genre' => 'fiction',
			]);
			
			$gravitysRainbowId = DB::table('books')->insertGetId([
				'ISBN' => '9780143039945',
				'title' => 'Gravity\'s Rainbow',
				'author' => 'Thomas Pynchon',
				'genre' => 'fiction',
			]);
			
			$theCryingOfLot49Id = DB::table('books')->insertGetId([
				'ISBN' => '9780060913076',
				'title' => 'The Crying of Lot Forty-Nine',
				'author' => 'Thomas Pynchon',
				'genre' => 'fiction',
			]);
			
			$middlemarchId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439549',
				'title' => 'Middlemarch',
				'author' => 'George Eliot',
				'genre' => 'classic',
			]);
			
			$greatExpectationsId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439563',
				'title' => 'Great Expectations',
				'author' => 'Charles Dickens',
				'genre' => 'classic',
			]);
			
			$aTaleOfTwoCitiesId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439600',
				'title' => 'A Tale of Two Cities',
				'author' => 'Charles Dickens',
				'genre' => 'historical-fiction',
			]);
			
			$oliverTwistId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439747',
				'title' => 'Oliver Twist',
				'author' => 'Charles Dickens',
				'genre' => 'classic',
			]);
			
			$davidCopperfieldId = DB::table('books')->insertGetId([
				'ISBN' => '9780140439441',
				'title' => 'David Copperfield',
				'author' => 'Charles Dickens',
				'genre' => 'classic',
			]);
			
			$bleakHouseId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439723',
				'title' => 'Bleak House',
				'author' => 'Charles Dickens',
				'genre' => 'classic',
			]);
			
			$aChristmasCarolId = DB::table('books')->insertGetId([
				'ISBN' => '9780140439052',
				'title' => 'A Christmas Carol',
				'author' => 'Charles Dickens',
				'genre' => 'classic',
			]);
			
			$theAdventuresOfHuckleberryFinnId = DB::table('books')->insertGetId([
				'ISBN' => '9780142437179',
				'title' => 'The Adventures of Huckleberry Finn',
				'author' => 'Mark Twain',
				'genre' => 'classic',
			]);
			
			$theAdventuresOfTomSawyerId = DB::table('books')->insertGetId([
				'ISBN' => '9780143039563',
				'title' => 'The Adventures of Tom Sawyer',
				'author' => 'Mark Twain',
				'genre' => 'adventure',
			]);
			
			$treasureIslandId = DB::table('books')->insertGetId([
				'ISBN' => '9780140437683',
				'title' => 'Treasure Island',
				'author' => 'Robert Louis Stevenson',
				'genre' => 'adventure',
			]);
			
			$strangeCaseOfDrJekyllAndMrHydeId = DB::table('books')->insertGetId([
				'ISBN' => '9780141439730',
				'title' => 'Strange Case of Dr Jekyll and Mr Hyde',
				'author' => 'Robert Louis Stevenson',
				'genre' => 'horror',
			]);
			
			$heartOfDarknessId = DB::table('books')->insertGetId([
				'ISBN' => '9780141441672',
				'title' => 'Heart of Darkness',
				'author' => 'Joseph Conrad',
				'genre' => 'classic',
			]);
			
			$lordOfTheFliesId = DB::table('books')->insertGetId([
				'ISBN' => '9780399501487',
				'title' => 'Lord of the Flies',
				'author' => 'William Golding',
				'genre' => 'classic',
			]);
			
			$aClockworkOrangeId = DB::table('books')->insertGetId([
				'ISBN' => '9780393312836',
				'title' => 'A Clockwork Orange',
				'author' => 'Anthony Burgess',
				'genre' => 'dystopian',
			]);
			
			$oneFlewOverTheCuckoosNestId = DB::table('books')->insertGetId([
				'ISBN' => '9780451163967',
				'title' => 'One Flew Over the Cuckoo\'s Nest',
				'author' => 'Ken Kesey',
				'genre' => 'classic',
			]);
			
			$theBellJarId = DB::table('books')->insertGetId([
				'ISBN' => '9780060837020',
				'title' => 'The Bell Jar',
				'author' => 'Sylvia Plath',
				'genre' => 'classic',
			]);
			
			$onTheRoadId = DB::table('books')->insertGetId([
				'ISBN' => '9780140283297',
				'title' => 'On the Road',
				'author' => 'Jack Kerouac',
				'genre' => 'classic',
			]);
			
			$sapiensId = DB::table('books')->insertGetId([
				'ISBN' => '9780062316097',
				'title' => 'Sapiens',
				'author' => 'Yuval Noah Harari',
				'genre' => 'history',
			]);
			
			$homoDeusId = DB::table('books')->insertGetId([
				'ISBN' => '9780062464316',
				'title' => 'Homo Deus',
				'author' => 'Yuval Noah Harari',
				'genre' => 'non-fiction',
			]);
			
			$gunsGermsAndSteelId = DB::table('books')->insertGetId([
				'ISBN' => '9780393317558',
				'title' => 'Guns, Germs, and Steel',
				'author' => 'Jared Diamond',
				'genre' => 'history',
			]);
			
			$collapseId = DB::table('books')->insertGetId([
				'ISBN' => '9780143117001',
				'title' => 'Collapse',
				'author' => 'Jared Diamond',
				'genre' => 'history',
			]);
			
			$thinkingFastAndSlowId = DB::table('books')->insertGetId([
				'ISBN' => '9780374533557',
				'title' => 'Thinking, Fast and Slow',
				'author' => 'Daniel Kahneman',
				'genre' => 'psychology',
			]);
			
			$atomicHabitsId = DB::table('books')->insertGetId([
				'ISBN' => '9780735211292',
				'title' => 'Atomic Habits',
				'author' => 'James Clear',
				'genre' => 'self-help',
			]);
			
			$thePowerOfHabitId = DB::table('books')->insertGetId([
				'ISBN' => '9780812981605',
				'title' => 'The Power of Habit',
				'author' => 'Charles Duhigg',
				'genre' => 'psychology',
			]);
			
			$deepWorkId = DB::table('books')->insertGetId([
				'ISBN' => '9781455586691',
				'title' => 'Deep Work',
				'author' => 'Cal Newport',
				'genre' => 'self-help',
			]);
			
			$digitalMinimalismId = DB::table('books')->insertGetId([
				'ISBN' => '9780525536512',
				'title' => 'Digital Minimalism',
				'author' => 'Cal Newport',
				'genre' => 'self-help',
			]);
			
			$mansSearchForMeaningId = DB::table('books')->insertGetId([
				'ISBN' => '9780807014295',
				'title' => 'Man\'s Search for Meaning',
				'author' => 'Viktor E. Frankl',
				'genre' => 'psychology',
			]);
			
			$meditationsId = DB::table('books')->insertGetId([
				'ISBN' => '9780812968255',
				'title' => 'Meditations',
				'author' => 'Marcus Aurelius',
				'genre' => 'philosophy',
			]);
			
			$lettersFromAStoicId = DB::table('books')->insertGetId([
				'ISBN' => '9780140442106',
				'title' => 'Letters from a Stoic',
				'author' => 'Seneca',
				'genre' => 'philosophy',
			]);
			
			$theRepublicId = DB::table('books')->insertGetId([
				'ISBN' => '9780140455113',
				'title' => 'The Republic',
				'author' => 'Plato',
				'genre' => 'philosophy',
			]);
			
			$nicomacheanEthicsId = DB::table('books')->insertGetId([
				'ISBN' => '9780140449495',
				'title' => 'Nicomachean Ethics',
				'author' => 'Aristotle',
				'genre' => 'philosophy',
			]);
			
			$thePrinceId = DB::table('books')->insertGetId([
				'ISBN' => '9780140449150',
				'title' => 'The Prince',
				'author' => 'Niccolo Machiavelli',
				'genre' => 'philosophy',
			]);
			
			$theArtOfWarId = DB::table('books')->insertGetId([
				'ISBN' => '9781590302255',
				'title' => 'The Art of War',
				'author' => 'Sun Tzu',
				'genre' => 'philosophy',
			]);
			
			$aBriefHistoryOfTimeId = DB::table('books')->insertGetId([
				'ISBN' => '9780553380163',
				'title' => 'A Brief History of Time',
				'author' => 'Stephen Hawking',
				'genre' => 'science',
			]);
			
			$theGrandDesignId = DB::table('books')->insertGetId([
				'ISBN' => '9780553384666',
				'title' => 'The Grand Design',
				'author' => 'Stephen Hawking',
				'genre' => 'science',
			]);
			
			$cosmosId = DB::table('books')->insertGetId([
				'ISBN' => '9780345539434',
				'title' => 'Cosmos',
				'author' => 'Carl Sagan',
				'genre' => 'science',
			]);
			
			$theDemonHauntedWorldId = DB::table('books')->insertGetId([
				'ISBN' => '9780345409461',
				'title' => 'The Demon-Haunted World',
				'author' => 'Carl Sagan',
				'genre' => 'science',
			]);
			
			$paleBlueDotId = DB::table('books')->insertGetId([
				'ISBN' => '9780345376596',
				'title' => 'Pale Blue Dot',
				'author' => 'Carl Sagan',
				'genre' => 'science',
			]);
			
			$astrophysicsForPeopleInAHurryId = DB::table('books')->insertGetId([
				'ISBN' => '9780393609394',
				'title' => 'Astrophysics for People in a Hurry',
				'author' => 'Neil deGrasse Tyson',
				'genre' => 'science',
			]);
			
			$theSelfishGeneId = DB::table('books')->insertGetId([
				'ISBN' => '9780198788607',
				'title' => 'The Selfish Gene',
				'author' => 'Richard Dawkins',
				'genre' => 'science',
			]);
			
			$theBlindWatchmakerId = DB::table('books')->insertGetId([
				'ISBN' => '9780393351491',
				'title' => 'The Blind Watchmaker',
				'author' => 'Richard Dawkins',
				'genre' => 'science',
			]);
			
			$onTheOriginOfSpeciesId = DB::table('books')->insertGetId([
				'ISBN' => '9780451529060',
				'title' => 'On the Origin of Species',
				'author' => 'Charles Darwin',
				'genre' => 'science',
			]);
			
			$silentSpringId = DB::table('books')->insertGetId([
				'ISBN' => '9780618249060',
				'title' => 'Silent Spring',
				'author' => 'Rachel Carson',
				'genre' => 'science',
			]);
			
			$aShortHistoryOfNearlyEverythingId = DB::table('books')->insertGetId([
				'ISBN' => '9780767908184',
				'title' => 'A Short History of Nearly Everything',
				'author' => 'Bill Bryson',
				'genre' => 'science',
			]);
			
			$aWalkInTheWoodsId = DB::table('books')->insertGetId([
				'ISBN' => '9780307279460',
				'title' => 'A Walk in the Woods',
				'author' => 'Bill Bryson',
				'genre' => 'travel',
			]);
			
			$theImmortalLifeOfHenriettaLacksId = DB::table('books')->insertGetId([
				'ISBN' => '9781400052189',
				'title' => 'The Immortal Life of Henrietta Lacks',
				'author' => 'Rebecca Skloot',
				'genre' => 'biography',
			]);
			
			$educatedId = DB::table('books')->insertGetId([
				'ISBN' => '9780399590504',
				'title' => 'Educated',
				'author' => 'Tara Westover',
				'genre' => 'memoir',
			]);
			
			$becomingId = DB::table('books')->insertGetId([
				'ISBN' => '9781524763138',
				'title' => 'Becoming',
				'author' => 'Michelle Obama',
				'genre' => 'memoir',
			]);
			
			$bornACrimeId = DB::table('books')->insertGetId([
				'ISBN' => '9780399588198',
				'title' => 'Born a Crime',
				'author' => 'Trevor Noah',
				'genre' => 'memoir',
			]);
			
			$theGlassCastleId = DB::table('books')->insertGetId([
				'ISBN' => '9780743247542',
				'title' => 'The Glass Castle',
				'author' => 'Jeannette Walls',
				'genre' => 'memoir',
			]);
			
			$whenBreathBecomesAirId = DB::table('books')->insertGetId([
				'ISBN' => '9780812988406',
				'title' => 'When Breath Becomes Air',
				'author' => 'Paul Kalanithi',
				'genre' => 'memoir',
			]);
			
			$cryingInHMartId = DB::table('books')->insertGetId([
				'ISBN' => '9780525657743',
				'title' => 'Crying in H Mart',
				'author' => 'Michelle Zauner',
				'genre' => 'memoir',
			]);
			
			$intoThinAirId = DB::table('books')->insertGetId([
				'ISBN' => '9780385494786',
				'title' => 'Into Thin Air',
				'author' => 'Jon Krakauer',
				'genre' => 'non-fiction',
			]);
			
			$intoTheWildId = DB::table('books')->insertGetId([
				'ISBN' => '9780385486804',
				'title' => 'Into the Wild',
				'author' => 'Jon Krakauer',
				'genre' => 'biography',
			]);
			
			$inColdBloodId = DB::table('books')->insertGetId([
				'ISBN' => '9780679745587',
				'title' => 'In Cold Blood',
				'author' => 'Truman Capote',
				'genre' => 'true-crime',
			]);
			
			$theDevilInTheWhiteCityId = DB::table('books')->insertGetId([
				'ISBN' => '9780375725609',
				'title' => 'The Devil in the White City',
				'author' => 'Erik Larson',
				'genre' => 'history',
			]);
			
			$deadWakeId = DB::table('books')->insertGetId([
				'ISBN' => '9780307408877',
				'title' => 'Dead Wake',
				'author' => 'Erik Larson',
				'genre' => 'history',
			]);
			
			$theSplendidAndTheVileId = DB::table('books')->insertGetId([
				'ISBN' => '9780385348713',
				'title' => 'The Splendid and the Vile',
				'author' => 'Erik Larson',
				'genre' => 'history',
			]);
			
			$unbrokenId = DB::table('books')->insertGetId([
				'ISBN' => '9780812974492',
				'title' => 'Unbroken',
				'author' => 'Laura Hillenbrand',
				'genre' => 'biography',
			]);
			
			$seabiscuitId = DB::table('books')->insertGetId([
				'ISBN' => '9780449005613',
				'title' => 'Seabiscuit',
				'author' => 'Laura Hillenbrand',
				'genre' => 'history',
			]);
			
			$theBoysInTheBoatId = DB::table('books')->insertGetId([
				'ISBN' => '9780143125471',
				'title' => 'The Boys in the Boat',
				'author' => 'Daniel James Brown',
				'genre' => 'history',
			]);
			
			$steveJobsId = DB::table('books')->insertGetId([
				'ISBN' => '9781451648539',
				'title' => 'Steve Jobs',
				'author' => 'Walter Isaacson',
				'genre' => 'biography',
			]);
			
			$leonardoDaVinciId = DB::table('books')->insertGetId([
				'ISBN' => '9781501139154',
				'title' => 'Leonardo da Vinci',
				'author' => 'Walter Isaacson',
				'genre' => 'biography',
			]);
			
			$theCodeBreakerId = DB::table('books')->insertGetId([
				'ISBN' => '9781982115852',
				'title' => 'The Code Breaker',
				'author' => 'Walter Isaacson',
				'genre' => 'biography',
			]);
			
			$teamOfRivalsId = DB::table('books')->insertGetId([
				'ISBN' => '9780743270755',
				'title' => 'Team of Rivals',
				'author' => 'Doris Kearns Goodwin',
				'genre' => 'history',
			]);
			
			$alexanderHamiltonId = DB::table('books')->insertGetId([
				'ISBN' => '9780143034759',
				'title' => 'Alexander Hamilton',
				'author' => 'Ron Chernow',
				'genre' => 'biography',
			]);
			
			$grantId = DB::table('books')->insertGetId([
				'ISBN' => '9780143110637',
				'title' => 'Grant',
				'author' => 'Ron Chernow',
				'genre' => 'biography',
			]);
			
			$theWarmthOfOtherSunsId = DB::table('books')->insertGetId([
				'ISBN' => '9780679763888',
				'title' => 'The Warmth of Other Suns',
				'author' => 'Isabel Wilkerson',
				'genre' => 'history',
			]);
			
			$casteId = DB::table('books')->insertGetId([
				'ISBN' => '9780593230251',
				'title' => 'Caste',
				'author' => 'Isabel Wilkerson',
				'genre' => 'non-fiction',
			]);
			
			$sayNothingId = DB::table('books')->insertGetId([
				'ISBN' => '9780307279286',
				'title' => 'Say Nothing',
				'author' => 'Patrick Radden Keefe',
				'genre' => 'history',
			]);
			
			$empireOfPainId = DB::table('books')->insertGetId([
				'ISBN' => '9780385545686',
				'title' => 'Empire of Pain',
				'author' => 'Patrick Radden Keefe',
				'genre' => 'non-fiction',
			]);
			
			$badBloodId = DB::table('books')->insertGetId([
				'ISBN' => '9781524731656',
				'title' => 'Bad Blood',
				'author' => 'John Carreyrou',
				'genre' => 'non-fiction',
			]);
			
			$theBigShortId = DB::table('books')->insertGetId([
				'ISBN' => '9780393338829',
				'title' => 'The Big Short',
				'author' => 'Michael Lewis',
				'genre' => 'finance',
			]);
			
			$moneyballId = DB::table('books')->insertGetId([
				'ISBN' => '9780393324815',
				'title' => 'Moneyball',
				'author' => 'Michael Lewis',
				'genre' => 'non-fiction',
			]);
			
			$flashBoysId = DB::table('books')->insertGetId([
				'ISBN' => '9780393351590',
				'title' => 'Flash Boys',
				'author' => 'Michael Lewis',
				'genre' => 'finance',
			]);
			
			$outliersId = DB::table('books')->insertGetId([
				'ISBN' => '9780316017930',
				'title' => 'Outliers',
				'author' => 'Malcolm Gladwell',
				'genre' => 'psychology',
			]);
			
			$theTippingPointId = DB::table('books')->insertGetId([
				'ISBN' => '9780316346627',
				'title' => 'The Tipping Point',
				'author' => 'Malcolm Gladwell',
				'genre' => 'psychology',
			]);
			
			$blinkId = DB::table('books')->insertGetId([
				'ISBN' => '9780316010665',
				'title' => 'Blink',
				'author' => 'Malcolm Gladwell',
				'genre' => 'psychology',
			]);
			
			$talkingToStrangersId = DB::table('books')->insertGetId([
				'ISBN' => '9780316478526',
				'title' => 'Talking to Strangers',
				'author' => 'Malcolm Gladwell',
				'genre' => 'psychology',
			]);
			
			$quietId = DB::table('books')->insertGetId([
				'ISBN' => '9780307352156',
				'title' => 'Quiet',
				'author' => 'Susan Cain',
				'genre' => 'psychology',
			]);
			
			$gritId = DB::table('books')->insertGetId([
				'ISBN' => '9781501111112',
				'title' => 'Grit',
				'author' => 'Angela Duckworth',
				'genre' => 'psychology',
			]);
			
			$mindsetId = DB::table('books')->insertGetId([
				'ISBN' => '9780345472328',
				'title' => 'Mindset',
				'author' => 'Carol S. Dweck',
				'genre' => 'psychology',
			]);
			
			$theBodyKeepsTheScoreId = DB::table('books')->insertGetId([
				'ISBN' => '9780143127741',
				'title' => 'The Body Keeps the Score',
				'author' => 'Bessel van der Kolk',
				'genre' => 'psychology',
			]);
			
			$theHungerGamesId = DB::table('books')->insertGetId([
				'ISBN' => '9780439023528',
				'title' => 'The Hunger Games',
				'author' => 'Suzanne Collins',
				'genre' => 'young-adult',
			]);
			
			$catchingFireId = DB::table('books')->insertGetId([
				'ISBN' => '9780545586177',
				'title' => 'Catching Fire',
				'author' => 'Suzanne Collins',
				'genre' => 'young-adult',
			]);
			
			$mockingjayId = DB::table('books')->insertGetId([
				'ISBN' => '9780545663267',
				'title' => 'Mockingjay',
				'author' => 'Suzanne Collins',
				'genre' => 'young-adult',
			]);
			
			$theGoldenCompassId = DB::table('books')->insertGetId([
				'ISBN' => '9780440418320',
				'title' => 'The Golden Compass',
				'author' => 'Philip Pullman',
				'genre' => 'fantasy',
			]);
			
			$theSubtleKnifeId = DB::table('books')->insertGetId([
				'ISBN' => '9780440418337',
				'title' => 'The Subtle Knife',
				'author' => 'Philip Pullman',
				'genre' => 'fantasy',
			]);
			
			$theAmberSpyglassId = DB::table('books')->insertGetId([
				'ISBN' => '9780440418566',
				'title' => 'The Amber Spyglass',
				'author' => 'Philip Pullman',
				'genre' => 'fantasy',
			]);
			
			$theLightningThiefId = DB::table('books')->insertGetId([
				'ISBN' => '9780786838653',
				'title' => 'The Lightning Thief',
				'author' => 'Rick Riordan',
				'genre' => 'fantasy',
			]);
			
			$theSeaOfMonstersId = DB::table('books')->insertGetId([
				'ISBN' => '9781423103349',
				'title' => 'The Sea of Monsters',
				'author' => 'Rick Riordan',
				'genre' => 'fantasy',
			]);
			
			$sixOfCrowsId = DB::table('books')->insertGetId([
				'ISBN' => '9781250076960',
				'title' => 'Six of Crows',
				'author' => 'Leigh Bardugo',
				'genre' => 'fantasy',
			]);
			
			$crookedKingdomId = DB::table('books')->insertGetId([
				'ISBN' => '9781250076977',
				'title' => 'Crooked Kingdom',
				'author' => 'Leigh Bardugo',
				'genre' => 'fantasy',
			]);
			
			$shadowAndBoneId = DB::table('books')->insertGetId([
				'ISBN' => '9781250027436',
				'title' => 'Shadow and Bone',
				'author' => 'Leigh Bardugo',
				'genre' => 'fantasy',
			]);
			
			$normalPeopleId = DB::table('books')->insertGetId([
				'ISBN' => '9781984822185',
				'title' => 'Normal People',
				'author' => 'Sally Rooney',
				'genre' => 'fiction',
			]);
			
			$conversationsWithFriendsId = DB::table('books')->insertGetId([
				'ISBN' => '9780451499066',
				'title' => 'Conversations with Friends',
				'author' => 'Sally Rooney',
				'genre' => 'fiction',
			]);
			
			$beautifulWorldWhereAreYouId = DB::table('books')->insertGetId([
				'ISBN' => '9780374602604',
				'title' => 'Beautiful World, Where Are You',
				'author' => 'Sally Rooney',
				'genre' => 'fiction',
			]);
			
			$aLittleLifeId = DB::table('books')->insertGetId([
				'ISBN' => '9780804172707',
				'title' => 'A Little Life',
				'author' => 'Hanya Yanagihara',
				'genre' => 'fiction',
			]);
			
			$thePeopleInTheTreesId = DB::table('books')->insertGetId([
				'ISBN' => '9780385536776',
				'title' => 'The People in the Trees',
				'author' => 'Hanya Yanagihara',
				'genre' => 'fiction',
			]);
			
			$tomorrowAndTomorrowAndTomorrowId = DB::table('books')->insertGetId([
				'ISBN' => '9780593321201',
				'title' => 'Tomorrow, and Tomorrow, and Tomorrow',
				'author' => 'Gabrielle Zevin',
				'genre' => 'fiction',
			]);
			
			$theStoriedLifeOfAJFikryId = DB::table('books')->insertGetId([
				'ISBN' => '9781616203214',
				'title' => 'The Storied Life of A. J. Fikry',
				'author' => 'Gabrielle Zevin',
				'genre' => 'fiction',
			]);
			
			$theMidnightLibraryId = DB::table('books')->insertGetId([
				'ISBN' => '9780525559474',
				'title' => 'The Midnight Library',
				'author' => 'Matt Haig',
				'genre' => 'fantasy',
			]);
			
			$theInvisibleLifeOfAddieLaRueId = DB::table('books')->insertGetId([
				'ISBN' => '9780765387561',
				'title' => 'The Invisible Life of Addie LaRue',
				'author' => 'V. E. Schwab',
				'genre' => 'fantasy',
			]);
			
			$aDarkerShadeOfMagicId = DB::table('books')->insertGetId([
				'ISBN' => '9780765376459',
				'title' => 'A Darker Shade of Magic',
				'author' => 'V. E. Schwab',
				'genre' => 'fantasy',
			]);
			
			$viciousId = DB::table('books')->insertGetId([
				'ISBN' => '9780765335340',
				'title' => 'Vicious',
				'author' => 'V. E. Schwab',
				'genre' => 'science-fiction',
			]);
			
			$eleanorOliphantIsCompletelyFineId = DB::table('books')->insertGetId([
				'ISBN' => '9780735220690',
				'title' => 'Eleanor Oliphant Is Completely Fine',
				'author' => 'Gail Honeyman',
				'genre' => 'fiction',
			]);
			
			$aManCalledOveId = DB::table('books')->insertGetId([
				'ISBN' => '9781476738024',
				'title' => 'A Man Called Ove',
				'author' => 'Fredrik Backman',
				'genre' => 'fiction',
			]);
			
			$anxiousPeopleId = DB::table('books')->insertGetId([
				'ISBN' => '9781501160837',
				'title' => 'Anxious People',
				'author' => 'Fredrik Backman',
				'genre' => 'fiction',
			]);
			
			$beartownId = DB::table('books')->insertGetId([
				'ISBN' => '9781501160769',
				'title' => 'Beartown',
				'author' => 'Fredrik Backman',
				'genre' => 'fiction',
			]);
			
			$whereTheCrawdadsSingId = DB::table('books')->insertGetId([
				'ISBN' => '9780735219090',
				'title' => 'Where the Crawdads Sing',
				'author' => 'Delia Owens',
				'genre' => 'mystery',
			]);
			
			$littleFiresEverywhereId = DB::table('books')->insertGetId([
				'ISBN' => '9780735224292',
				'title' => 'Little Fires Everywhere',
				'author' => 'Celeste Ng',
				'genre' => 'fiction',
			]);
			
			$everythingINeverToldYouId = DB::table('books')->insertGetId([
				'ISBN' => '9780143127550',
				'title' => 'Everything I Never Told You',
				'author' => 'Celeste Ng',
				'genre' => 'fiction',
			]);
			
			$suchAFunAgeId = DB::table('books')->insertGetId([
				'ISBN' => '9780525541905',
				'title' => 'Such a Fun Age',
				'author' => 'Kiley Reid',
				'genre' => 'fiction',
			]);
			
			$theVanishingHalfId = DB::table('books')->insertGetId([
				'ISBN' => '9780525536291',
				'title' => 'The Vanishing Half',
				'author' => 'Brit Bennett',
				'genre' => 'historical-fiction',
			]);
			
			$theMothersId = DB::table('books')->insertGetId([
				'ISBN' => '9780399184512',
				'title' => 'The Mothers',
				'author' => 'Brit Bennett',
				'genre' => 'fiction',
			]);
			
			$thereThereId = DB::table('books')->insertGetId([
				'ISBN' => '9780525520375',
				'title' => 'There There',
				'author' => 'Tommy Orange',
				'genre' => 'fiction',
			]);
			
			$theOverstoryId = DB::table('books')->insertGetId([
				'ISBN' => '9780393356687',
				'title' => 'The Overstory',
				'author' => 'Richard Powers',
				'genre' => 'fiction',
			]);
			
			$bewildermentId = DB::table('books')->insertGetId([
				'ISBN' => '9780393881141',
				'title' => 'Bewilderment',
				'author' => 'Richard Powers',
				'genre' => 'fiction',
			]);
			
			$lincolnInTheBardoId = DB::table('books')->insertGetId([
				'ISBN' => '9780812985405',
				'title' => 'Lincoln in the Bardo',
				'author' => 'George Saunders',
				'genre' => 'historical-fiction',
			]);
			
			$tenthOfDecemberId = DB::table('books')->insertGetId([
				'ISBN' => '9780812984255',
				'title' => 'Tenth of December',
				'author' => 'George Saunders',
				'genre' => 'fiction',
			]);
			
			$theUndergroundRailroadId = DB::table('books')->insertGetId([
				'ISBN' => '9780385542364',
				'title' => 'The Underground Railroad',
				'author' => 'Colson Whitehead',
				'genre' => 'historical-fiction',
			]);
			
			$theNickelBoysId = DB::table('books')->insertGetId([
				'ISBN' => '9780385537070',
				'title' => 'The Nickel Boys',
				'author' => 'Colson Whitehead',
				'genre' => 'historical-fiction',
			]);
			
			$theSympathizerId = DB::table('books')->insertGetId([
				'ISBN' => '9780802124944',
				'title' => 'The Sympathizer',
				'author' => 'Viet Thanh Nguyen',
				'genre' => 'historical-fiction',
			]);
			
			$americanahId = DB::table('books')->insertGetId([
				'ISBN' => '9780307455925',
				'title' => 'Americanah',
				'author' => 'Chimamanda Ngozi Adichie',
				'genre' => 'fiction',
			]);
			
			$halfOfAYellowSunId = DB::table('books')->insertGetId([
				'ISBN' => '9781400095209',
				'title' => 'Half of a Yellow Sun',
				'author' => 'Chimamanda Ngozi Adichie',
				'genre' => 'historical-fiction',
			]);
			
			$purpleHibiscusId = DB::table('books')->insertGetId([
				'ISBN' => '9781616202415',
				'title' => 'Purple Hibiscus',
				'author' => 'Chimamanda Ngozi Adichie',
				'genre' => 'fiction',
			]);
			
			$myBrilliantFriendId = DB::table('books')->insertGetId([
				'ISBN' => '9781609450786',
				'title' => 'My Brilliant Friend',
				'author' => 'Elena Ferrante',
				'genre' => 'fiction',
			]);
			
			$theStoryOfANewNameId = DB::table('books')->insertGetId([
				'ISBN' => '9781609451349',
				'title' => 'The Story of a New Name',
				'author' => 'Elena Ferrante',
				'genre' => 'fiction',
			]);
			
			$thoseWhoLeaveAndThoseWhoStayId = DB::table('books')->insertGetId([
				'ISBN' => '9781609452339',
				'title' => 'Those Who Leave and Those Who Stay',
				'author' => 'Elena Ferrante',
				'genre' => 'fiction',
			]);
			
			$theStoryOfTheLostChildId = DB::table('books')->insertGetId([
				'ISBN' => '9781609452865',
				'title' => 'The Story of the Lost Child',
				'author' => 'Elena Ferrante',
				'genre' => 'fiction',
			]);
			
			$driveYourPlowOverTheBonesOfTheDeadId = DB::table('books')->insertGetId([
				'ISBN' => '9780525541332',
				'title' => 'Drive Your Plow Over the Bones of the Dead',
				'author' => 'Olga Tokarczuk',
				'genre' => 'mystery',
			]);
			
			$flightsId = DB::table('books')->insertGetId([
				'ISBN' => '9780525534204',
				'title' => 'Flights',
				'author' => 'Olga Tokarczuk',
				'genre' => 'fiction',
			]);
			
			$theVegetarianId = DB::table('books')->insertGetId([
				'ISBN' => '9781101906118',
				'title' => 'The Vegetarian',
				'author' => 'Han Kang',
				'genre' => 'fiction',
			]);
			
			$humanActsId = DB::table('books')->insertGetId([
				'ISBN' => '9781101906743',
				'title' => 'Human Acts',
				'author' => 'Han Kang',
				'genre' => 'historical-fiction',
			]);
			
			$beforeTheCoffeeGetsColdId = DB::table('books')->insertGetId([
				'ISBN' => '9781335430991',
				'title' => 'Before the Coffee Gets Cold',
				'author' => 'Toshikazu Kawaguchi',
				'genre' => 'fantasy',
			]);
			
			$convenienceStoreWomanId = DB::table('books')->insertGetId([
				'ISBN' => '9780802128256',
				'title' => 'Convenience Store Woman',
				'author' => 'Sayaka Murata',
				'genre' => 'fiction',
			]);
			
			$thehousekeeperAndTheProfessorId = DB::table('books')->insertGetId([
				'ISBN' => '9780312427801',
				'title' => 'The Housekeeper and the Professor',
				'author' => 'Yoko Ogawa',
				'genre' => 'fiction',
			]);
			
			$theMemoryPoliceId = DB::table('books')->insertGetId([
				'ISBN' => '9781101911815',
				'title' => 'The Memory Police',
				'author' => 'Yoko Ogawa',
				'genre' => 'science-fiction',
			]);
			
			$hamnetId = DB::table('books')->insertGetId([
				'ISBN' => '9780525657606',
				'title' => 'Hamnet',
				'author' => 'Maggie O\'Farrell',
				'genre' => 'historical-fiction',
			]);
			
			$theMarriagePortraitId = DB::table('books')->insertGetId([
				'ISBN' => '9780593320624',
				'title' => 'The Marriage Portrait',
				'author' => 'Maggie O\'Farrell',
				'genre' => 'historical-fiction',
			]);
			
			$demonCopperheadId = DB::table('books')->insertGetId([
				'ISBN' => '9780063251922',
				'title' => 'Demon Copperhead',
				'author' => 'Barbara Kingsolver',
				'genre' => 'fiction',
			]);
			
			$thePoisonwoodBibleId = DB::table('books')->insertGetId([
				'ISBN' => '9780060786502',
				'title' => 'The Poisonwood Bible',
				'author' => 'Barbara Kingsolver',
				'genre' => 'historical-fiction',
			]);
			
			$prodigalSummerId = DB::table('books')->insertGetId([
				'ISBN' => '9780060959036',
				'title' => 'Prodigal Summer',
				'author' => 'Barbara Kingsolver',
				'genre' => 'fiction',
			]);
			
			$lessonsInChemistryId = DB::table('books')->insertGetId([
				'ISBN' => '9780385547345',
				'title' => 'Lessons in Chemistry',
				'author' => 'Bonnie Garmus',
				'genre' => 'historical-fiction',
			]);
			
			$daisyJonesAndTheSixId = DB::table('books')->insertGetId([
				'ISBN' => '9781524798642',
				'title' => 'Daisy Jones & The Six',
				'author' => 'Taylor Jenkins Reid',
				'genre' => 'historical-fiction',
			]);
			
			$theSevenHusbandsOfEvelynHugoId = DB::table('books')->insertGetId([
				'ISBN' => '9781501161933',
				'title' => 'The Seven Husbands of Evelyn Hugo',
				'author' => 'Taylor Jenkins Reid',
				'genre' => 'historical-fiction',
			]);
			
			$malibuRisingId = DB::table('books')->insertGetId([
				'ISBN' => '9781524798673',
				'title' => 'Malibu Rising',
				'author' => 'Taylor Jenkins Reid',
				'genre' => 'historical-fiction',
			]);
			
			$carrieSotoIsBackId = DB::table('books')->insertGetId([
				'ISBN' => '9780593158685',
				'title' => 'Carrie Soto Is Back',
				'author' => 'Taylor Jenkins Reid',
				'genre' => 'historical-fiction',
			]);
			
			$beachReadId = DB::table('books')->insertGetId([
				'ISBN' => '9781984806734',
				'title' => 'Beach Read',
				'author' => 'Emily Henry',
				'genre' => 'romance',
			]);
			
			$peopleWeMeetOnVacationId = DB::table('books')->insertGetId([
				'ISBN' => '9781984806758',
				'title' => 'People We Meet on Vacation',
				'author' => 'Emily Henry',
				'genre' => 'romance',
			]);
			
			$bookLoversId = DB::table('books')->insertGetId([
				'ISBN' => '9780593334836',
				'title' => 'Book Lovers',
				'author' => 'Emily Henry',
				'genre' => 'romance',
			]);
			
			$happyPlaceId = DB::table('books')->insertGetId([
				'ISBN' => '9780593441275',
				'title' => 'Happy Place',
				'author' => 'Emily Henry',
				'genre' => 'romance',
			]);
			
			$theLoveHypothesisId = DB::table('books')->insertGetId([
				'ISBN' => '9780593336823',
				'title' => 'The Love Hypothesis',
				'author' => 'Ali Hazelwood',
				'genre' => 'romance',
			]);
			
			$redWhiteAndRoyalBlueId = DB::table('books')->insertGetId([
				'ISBN' => '9781250316776',
				'title' => 'Red, White & Royal Blue',
				'author' => 'Casey McQuiston',
				'genre' => 'romance',
			]);
			
			$oneLastStopId = DB::table('books')->insertGetId([
				'ISBN' => '9781250244499',
				'title' => 'One Last Stop',
				'author' => 'Casey McQuiston',
				'genre' => 'romance',
			]);
			
			$theSongOfTheLionessAlannaId = DB::table('books')->insertGetId([
				'ISBN' => '9780689878558',
				'title' => 'Alanna: The First Adventure',
				'author' => 'Tamora Pierce',
				'genre' => 'fantasy',
			]);
			
			$theHouseInTheCeruleanSeaId = DB::table('books')->insertGetId([
				'ISBN' => '9781250217288',
				'title' => 'The House in the Cerulean Sea',
				'author' => 'TJ Klune',
				'genre' => 'fantasy',
			]);
			
			$underTheWhisperingDoorId = DB::table('books')->insertGetId([
				'ISBN' => '9781250217349',
				'title' => 'Under the Whispering Door',
				'author' => 'TJ Klune',
				'genre' => 'fantasy',
			]);
			
			$legendsAndLattesId = DB::table('books')->insertGetId([
				'ISBN' => '9781250886088',
				'title' => 'Legends & Lattes',
				'author' => 'Travis Baldree',
				'genre' => 'fantasy',
			]);
			
			$bookshopsAndBonedustId = DB::table('books')->insertGetId([
				'ISBN' => '9781250886101',
				'title' => 'Bookshops & Bonedust',
				'author' => 'Travis Baldree',
				'genre' => 'fantasy',
			]);
			
			$gideonTheNinthId = DB::table('books')->insertGetId([
				'ISBN' => '9781250313195',
				'title' => 'Gideon the Ninth',
				'author' => 'Tamsyn Muir',
				'genre' => 'science-fiction',
			]);
			
			$harrowTheNinthId = DB::table('books')->insertGetId([
				'ISBN' => '9781250313218',
				'title' => 'Harrow the Ninth',
				'author' => 'Tamsyn Muir',
				'genre' => 'science-fiction',
			]);
			
			$nonaTheNinthId = DB::table('books')->insertGetId([
				'ISBN' => '9781250854117',
				'title' => 'Nona the Ninth',
				'author' => 'Tamsyn Muir',
				'genre' => 'science-fiction',
			]);
			
			$theGoblinEmperorId = DB::table('books')->insertGetId([
				'ISBN' => '9780765365682',
				'title' => 'The Goblin Emperor',
				'author' => 'Katherine Addison',
				'genre' => 'fantasy',
			]);
			
			$uprootedId = DB::table('books')->insertGetId([
				'ISBN' => '9780804179058',
				'title' => 'Uprooted',
				'author' => 'Naomi Novik',
				'genre' => 'fantasy',
			]);
			
			$spinningSilverId = DB::table('books')->insertGetId([
				'ISBN' => '9780399180996',
				'title' => 'Spinning Silver',
				'author' => 'Naomi Novik',
				'genre' => 'fantasy',
			]);
			
			$aDeadlyEducationId = DB::table('books')->insertGetId([
				'ISBN' => '9780593128480',
				'title' => 'A Deadly Education',
				'author' => 'Naomi Novik',
				'genre' => 'fantasy',
			]);
			
			$theCityAndTheCityId = DB::table('books')->insertGetId([
				'ISBN' => '9780345497529',
				'title' => 'The City & the City',
				'author' => 'China Mieville',
				'genre' => 'science-fiction',
			]);
			
			$perdidoStreetStationId = DB::table('books')->insertGetId([
				'ISBN' => '9780345459404',
				'title' => 'Perdido Street Station',
				'author' => 'China Mieville',
				'genre' => 'fantasy',
			]);
			
			$embassytownId = DB::table('books')->insertGetId([
				'ISBN' => '9780345524508',
				'title' => 'Embassytown',
				'author' => 'China Mieville',
				'genre' => 'science-fiction',
			]);
			
			$annihilationId = DB::table('books')->insertGetId([
				'ISBN' => '9780374104092',
				'title' => 'Annihilation',
				'author' => 'Jeff VanderMeer',
				'genre' => 'science-fiction',
			]);
			
			$authorityId = DB::table('books')->insertGetId([
				'ISBN' => '9780374104108',
				'title' => 'Authority',
				'author' => 'Jeff VanderMeer',
				'genre' => 'science-fiction',
			]);
			
			$acceptanceId = DB::table('books')->insertGetId([
				'ISBN' => '9780374104115',
				'title' => 'Acceptance',
				'author' => 'Jeff VanderMeer',
				'genre' => 'science-fiction',
			]);
			
			$borneId = DB::table('books')->insertGetId([
				'ISBN' => '9780374537654',
				'title' => 'Borne',
				'author' => 'Jeff VanderMeer',
				'genre' => 'science-fiction',
			]);
			
			$thePlayerOfGamesId = DB::table('books')->insertGetId([
				'ISBN' => '9780316005401',
				'title' => 'The Player of Games',
				'author' => 'Iain M. Banks',
				'genre' => 'science-fiction',
			]);
			
			$considerPhlebasId = DB::table('books')->insertGetId([
				'ISBN' => '9780316005388',
				'title' => 'Consider Phlebas',
				'author' => 'Iain M. Banks',
				'genre' => 'science-fiction',
			]);
			
			$useOfWeaponsId = DB::table('books')->insertGetId([
				'ISBN' => '9780316030571',
				'title' => 'Use of Weapons',
				'author' => 'Iain M. Banks',
				'genre' => 'science-fiction',
			]);
			
			$aCanticleForLeibowitzId = DB::table('books')->insertGetId([
				'ISBN' => '9780060892999',
				'title' => 'A Canticle for Leibowitz',
				'author' => 'Walter M. Miller Jr.',
				'genre' => 'science-fiction',
			]);
			
			$theStarsMyDestinationId = DB::table('books')->insertGetId([
				'ISBN' => '9780679767800',
				'title' => 'The Stars My Destination',
				'author' => 'Alfred Bester',
				'genre' => 'science-fiction',
			]);
			
			$theDemolishedManId = DB::table('books')->insertGetId([
				'ISBN' => '9780679767817',
				'title' => 'The Demolished Man',
				'author' => 'Alfred Bester',
				'genre' => 'science-fiction',
			]);
			
			$solarisId = DB::table('books')->insertGetId([
				'ISBN' => '9780156027601',
				'title' => 'Solaris',
				'author' => 'Stanislaw Lem',
				'genre' => 'science-fiction',
			]);
			
			$roadsidePicnicId = DB::table('books')->insertGetId([
				'ISBN' => '9781613743416',
				'title' => 'Roadside Picnic',
				'author' => 'Arkady Strugatsky',
				'genre' => 'science-fiction',
			]);
			
			$theBookOfTheNewSunShadowAndClawId = DB::table('books')->insertGetId([
				'ISBN' => '9780312890179',
				'title' => 'Shadow & Claw',
				'author' => 'Gene Wolfe',
				'genre' => 'science-fiction',
			]);
			
			$swordAndCitadelId = DB::table('books')->insertGetId([
				'ISBN' => '9780312890186',
				'title' => 'Sword & Citadel',
				'author' => 'Gene Wolfe',
				'genre' => 'science-fiction',
			]);
			
			$theSparrowId = DB::table('books')->insertGetId([
				'ISBN' => '9780449912553',
				'title' => 'The Sparrow',
				'author' => 'Mary Doria Russell',
				'genre' => 'science-fiction',
			]);
			
			$doomsdayBookId = DB::table('books')->insertGetId([
				'ISBN' => '9780553562736',
				'title' => 'Doomsday Book',
				'author' => 'Connie Willis',
				'genre' => 'science-fiction',
			]);
			
			$toSayNothingOfTheDogId = DB::table('books')->insertGetId([
				'ISBN' => '9780553575385',
				'title' => 'To Say Nothing of the Dog',
				'author' => 'Connie Willis',
				'genre' => 'science-fiction',
			]);
			
			$shardsOfHonorId = DB::table('books')->insertGetId([
				'ISBN' => '9780671720872',
				'title' => 'Shards of Honor',
				'author' => 'Lois McMaster Bujold',
				'genre' => 'science-fiction',
			]);
			
			$barrayarId = DB::table('books')->insertGetId([
				'ISBN' => '9780671720834',
				'title' => 'Barrayar',
				'author' => 'Lois McMaster Bujold',
				'genre' => 'science-fiction',
			]);
			
			$theCurseOfChalionId = DB::table('books')->insertGetId([
				'ISBN' => '9780380818600',
				'title' => 'The Curse of Chalion',
				'author' => 'Lois McMaster Bujold',
				'genre' => 'fantasy',
			]);
			
			$paladinOfSoulsId = DB::table('books')->insertGetId([
				'ISBN' => '9780060574628',
				'title' => 'Paladin of Souls',
				'author' => 'Lois McMaster Bujold',
				'genre' => 'fantasy',
			]);
			
			$thePrincessBrideId = DB::table('books')->insertGetId([
				'ISBN' => '9780156035217',
				'title' => 'The Princess Bride',
				'author' => 'William Goldman',
				'genre' => 'fantasy',
			]);
			
			$theNeverendingStoryId = DB::table('books')->insertGetId([
				'ISBN' => '9780140386332',
				'title' => 'The Neverending Story',
				'author' => 'Michael Ende',
				'genre' => 'fantasy',
			]);
			
			$theLastUnicornId = DB::table('books')->insertGetId([
				'ISBN' => '9780451450524',
				'title' => 'The Last Unicorn',
				'author' => 'Peter S. Beagle',
				'genre' => 'fantasy',
			]);
			
			$watershipDownId = DB::table('books')->insertGetId([
				'ISBN' => '9780743277709',
				'title' => 'Watership Down',
				'author' => 'Richard Adams',
				'genre' => 'fantasy',
			]);
			
			$redwallId = DB::table('books')->insertGetId([
				'ISBN' => '9780142302378',
				'title' => 'Redwall',
				'author' => 'Brian Jacques',
				'genre' => 'fantasy',
			]);
			
			$theOnceAndFutureKingId = DB::table('books')->insertGetId([
				'ISBN' => '9780441627400',
				'title' => 'The Once and Future King',
				'author' => 'T. H. White',
				'genre' => 'fantasy',
			]);
			
			$rebeccaId = DB::table('books')->insertGetId([
				'ISBN' => '9780380730407',
				'title' => 'Rebecca',
				'author' => 'Daphne du Maurier',
				'genre' => 'mystery',
			]);
			
			$myCousinRachelId = DB::table('books')->insertGetId([
				'ISBN' => '9780380730414',
				'title' => 'My Cousin Rachel',
				'author' => 'Daphne du Maurier',
				'genre' => 'mystery',
			]);
			
			$theTalentedMrRipleyId = DB::table('books')->insertGetId([
				'ISBN' => '9780393332148',
				'title' => 'The Talented Mr. Ripley',
				'author' => 'Patricia Highsmith',
				'genre' => 'thriller',
			]);
			
			$strangersOnATrainId = DB::table('books')->insertGetId([
				'ISBN' => '9780393321982',
				'title' => 'Strangers on a Train',
				'author' => 'Patricia Highsmith',
				'genre' => 'thriller',
			]);
			
			$theSpyWhoCameInFromTheColdId = DB::table('books')->insertGetId([
				'ISBN' => '9780143124757',
				'title' => 'The Spy Who Came in from the Cold',
				'author' => 'John le Carre',
				'genre' => 'thriller',
			]);
			
			$tinkerTailorSoldierSpyId = DB::table('books')->insertGetId([
				'ISBN' => '9780143119784',
				'title' => 'Tinker, Tailor, Soldier, Spy',
				'author' => 'John le Carre',
				'genre' => 'thriller',
			]);
			
			$theDayOfTheJackalId = DB::table('books')->insertGetId([
				'ISBN' => '9780451214263',
				'title' => 'The Day of the Jackal',
				'author' => 'Frederick Forsyth',
				'genre' => 'thriller',
			]);
			
			$theHuntForRedOctoberId = DB::table('books')->insertGetId([
				'ISBN' => '9780425240335',
				'title' => 'The Hunt for Red October',
				'author' => 'Tom Clancy',
				'genre' => 'thriller',
			]);
			
			$jurassicParkId = DB::table('books')->insertGetId([
				'ISBN' => '9780345538987',
				'title' => 'Jurassic Park',
				'author' => 'Michael Crichton',
				'genre' => 'science-fiction',
			]);
			
			$theAndromedaStrainId = DB::table('books')->insertGetId([
				'ISBN' => '9780345378484',
				'title' => 'The Andromeda Strain',
				'author' => 'Michael Crichton',
				'genre' => 'science-fiction',
			]);
			
			$sphereId = DB::table('books')->insertGetId([
				'ISBN' => '9780345353146',
				'title' => 'Sphere',
				'author' => 'Michael Crichton',
				'genre' => 'science-fiction',
			]);
			
			$timelineId = DB::table('books')->insertGetId([
				'ISBN' => '9780345417626',
				'title' => 'Timeline',
				'author' => 'Michael Crichton',
				'genre' => 'science-fiction',
			]);
			
			$worldWarZId = DB::table('books')->insertGetId([
				'ISBN' => '9780307346612',
				'title' => 'World War Z',
				'author' => 'Max Brooks',
				'genre' => 'horror',
			]);
			
			$theOnlyGoodIndiansId = DB::table('books')->insertGetId([
				'ISBN' => '9781982136451',
				'title' => 'The Only Good Indians',
				'author' => 'Stephen Graham Jones',
				'genre' => 'horror',
			]);
			
			$aHeadFullOfGhostsId = DB::table('books')->insertGetId([
				'ISBN' => '9780062363244',
				'title' => 'A Head Full of Ghosts',
				'author' => 'Paul Tremblay',
				'genre' => 'horror',
			]);
			
			$birdBoxId = DB::table('books')->insertGetId([
				'ISBN' => '9780062259653',
				'title' => 'Bird Box',
				'author' => 'Josh Malerman',
				'genre' => 'horror',
			]);
			
			$rosemarysBabyId = DB::table('books')->insertGetId([
				'ISBN' => '9781605981925',
				'title' => 'Rosemary\'s Baby',
				'author' => 'Ira Levin',
				'genre' => 'horror',
			]);
			
			$theStepfordWivesId = DB::table('books')->insertGetId([
				'ISBN' => '9780060080846',
				'title' => 'The Stepford Wives',
				'author' => 'Ira Levin',
				'genre' => 'thriller',
			]);
			
			$somethingWickedThisWayComesId = DB::table('books')->insertGetId([
				'ISBN' => '9781501167713',
				'title' => 'Something Wicked This Way Comes',
				'author' => 'Ray Bradbury',
				'genre' => 'fantasy',
			]);
			
			$theMartianChroniclesId = DB::table('books')->insertGetId([
				'ISBN' => '9781451678192',
				'title' => 'The Martian Chronicles',
				'author' => 'Ray Bradbury',
				'genre' => 'science-fiction',
			]);
			
			$theIllustratedManId = DB::table('books')->insertGetId([
				'ISBN' => '9781451678185',
				'title' => 'The Illustrated Man',
				'author' => 'Ray Bradbury',
				'genre' => 'science-fiction',
			]);
			
			$leavesOfGrassId = DB::table('books')->insertGetId([
				'ISBN' => '9780140421996',
				'title' => 'Leaves of Grass',
				'author' => 'Walt Whitman',
				'genre' => 'poetry',
			]);
			
			$theDivineComedyId = DB::table('books')->insertGetId([
				'ISBN' => '9780142437223',
				'title' => 'The Divine Comedy',
				'author' => 'Dante Alighieri',
				'genre' => 'poetry',
			]);
                

            // =============
            // Book Copies
            // -------------

            // Available copies of The Hobbit
            DB::table('book_copies')->insert([
                'book_id' => $hobbitId,
                'call_number' => 'F TOLKIEN',
                'status' => 'available',
            ]);

            DB::table('book_copies')->insert([
                'book_id' => $hobbitId,
                'call_number' => 'F TOLKIEN',
                'status' => 'available',
            ]);
            
            // Checked out copy of The Hobbit
            DB::table('book_copies')->insert([
                'book_id' => $hobbitId,
                'call_number' => 'F TOLKIEN',
                'status' => 'available',
            ]);            

            // Checked out copy of Wheel of Time
            $wheelOfTimeCopyId = DB::table('book_copies')->insertGetId([
                'book_id' => $wheelOfTimeId,
                'call_number' => 'F JORDAN',
                'status' => 'checked out',
            ]);

            // Available copy of Neuromancer
            DB::table('book_copies')->insert([
                'book_id' => $neuromancerId,
                'call_number' => 'SF GIBSON',
                'status' => 'available',
            ]);
            
            $existingCheckoutDate = $seedTime->copy()->subDays(7);

            // =============
            // Transactions
            // -------------
            DB::table('transactions')->insert([
                'user_id' => $clerkId,
                'member_id' => $melId,
                'copy_id' => $wheelOfTimeCopyId,
                'checkout_date' => $existingCheckoutDate,
                'due_date' => $existingCheckoutDate->copy()->addDays(14),
                'return_date' => null,
                'late_fee' => 0,
            ]);

            // =============
            // Holds
            // -------------
            DB::table('holds')->insert([
                [
                    'member_id' => $pinkId,
                    'book_id' => $neuromancerId,
                    'hold_date' => $seedTime->copy()->subDay(),
                    'status' => 'active',
                ],

                [
                    'member_id' => $johnId,
                    'book_id' => $hobbitId,
                    'hold_date' => $seedTime->copy()->subDays(2),
                    'status' => 'active',
                ],

                [
                    'member_id' => $johnId,
                    'book_id' => $wheelOfTimeId,
                    'hold_date' => $seedTime->copy()->subDays(10),
                    'status' => 'cancelled',
                ],
            ]);
        });
    }
}
