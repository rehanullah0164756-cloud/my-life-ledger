<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Entry;
use App\Models\FinancialRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::create([
            'name'     => 'Ahmed Al-Rashidi',
            'email'    => 'demo@lifeledger.com',
            'password' => Hash::make('password'),
            'timezone' => 'Asia/Riyadh',
            'currency' => 'SAR',
            'email_verified_at' => now(),
        ]);

        // Create some contacts
        $contacts = [
            ['name' => 'Khalid Al-Otaibi',  'relationship' => 'brother',   'phone' => '+966501234567'],
            ['name' => 'Sara Al-Ghamdi',    'relationship' => 'friend',     'phone' => '+966507654321'],
            ['name' => 'Mohammed Store',    'relationship' => 'business',   'phone' => '+966509876543'],
            ['name' => 'Dr. Nora Hassan',   'relationship' => 'colleague',  'phone' => '+966512345678'],
            ['name' => 'Abdullah Masjid',   'relationship' => 'community',  'phone' => null],
        ];

        $contactModels = [];
        foreach ($contacts as $c) {
            $contactModels[] = Contact::create(array_merge($c, ['user_id' => $user->id]));
        }

        // Seed entries across different years
        $this->seedEntries($user, $contactModels);
    }

    private function seedEntries(User $user, array $contacts): void
    {
        $entries = [
            [
                'entry_date' => '2020-03-15',
                'type'       => 'loan_given',
                'title'      => 'Gave loan to Khalid for car repair',
                'body'       => 'Khalid called me asking for help with his car repair. He needed SAR 5,000. I transferred it to him from STC Pay. He promised to return it within 3 months.',
                'location'   => 'Riyadh',
                'mood'       => 'neutral',
                'tags'       => ['finance', 'family'],
                'financial'  => [
                    'amount'      => 5000,
                    'currency'    => 'SAR',
                    'direction'   => 'loan_given',
                    'person_name' => 'Khalid Al-Otaibi',
                    'purpose'     => 'Car repair - Toyota Camry engine',
                    'status'      => 'settled',
                    'amount_paid' => 5000,
                    'due_date'    => '2020-06-15',
                    'settled_at'  => '2020-06-01',
                    'settlement_notes' => 'Paid back in full via bank transfer.',
                    'contact_id'  => $contacts[0]->id,
                ],
            ],
            [
                'entry_date' => '2021-07-10',
                'type'       => 'sadaqah',
                'title'      => 'Sadaqah to orphan fund - Dhul Hijja',
                'body'       => 'Gave sadaqah during the blessed days of Dhul Hijja to the local orphan support fund. May Allah accept it.',
                'location'   => 'Riyadh Central Mosque',
                'mood'       => 'grateful',
                'tags'       => ['sadaqah', 'dhulhijja', 'ibadah'],
                'financial'  => [
                    'amount'      => 2000,
                    'currency'    => 'SAR',
                    'direction'   => 'sadaqah',
                    'person_name' => 'Orphan Support Fund - Riyadh',
                    'purpose'     => 'Sadaqah for orphans - Dhul Hijja 1442',
                    'status'      => 'settled',
                    'contact_id'  => $contacts[4]->id,
                ],
            ],
            [
                'entry_date' => '2022-11-23',
                'type'       => 'purchase',
                'title'      => 'Bought new laptop - Dell XPS 15',
                'body'       => 'Finally bought the Dell XPS 15 (2022 model) from Jarir Bookstore, Al-Olaya branch. Paid in cash. Came with 1-year warranty. Serial: DX15-7892-KSA.',
                'location'   => 'Jarir Bookstore, Al-Olaya, Riyadh',
                'mood'       => 'excited',
                'tags'       => ['purchase', 'tech', 'laptop'],
                'financial'  => [
                    'amount'      => 5800,
                    'currency'    => 'SAR',
                    'direction'   => 'sadaqah', // reusing for expense tracking
                    'person_name' => 'Jarir Bookstore',
                    'purpose'     => 'Dell XPS 15 laptop purchase',
                    'status'      => 'settled',
                ],
            ],
            [
                'entry_date' => '2023-04-05',
                'type'       => 'place',
                'title'      => 'Trip to AlUla with family',
                'body'       => 'Amazing 3-day trip to AlUla. Visited Hegra (Madain Saleh), Dadan, and Jabal Ikmah. Weather was perfect. Kids loved the rock formations. Stayed at Shaden Resort.',
                'location'   => 'AlUla, Madinah Region, Saudi Arabia',
                'mood'       => 'happy',
                'tags'       => ['travel', 'family', 'alula', 'heritage'],
            ],
            [
                'entry_date' => '2024-02-14',
                'type'       => 'conversation',
                'title'      => 'Meeting with Sara about business partnership',
                'body'       => 'Had coffee with Sara at Starbucks Panorama Mall. She proposed a 50/50 partnership for an online abaya store. I said I would think about it for 2 weeks. She will send a business plan.',
                'location'   => 'Starbucks, Panorama Mall, Riyadh',
                'mood'       => 'neutral',
                'tags'       => ['business', 'meeting', 'partnership'],
            ],
            [
                'entry_date' => now()->toDateString(),
                'type'       => 'activity',
                'title'      => 'Regular day - work and gym',
                'body'       => 'Went to the office. Had a productive morning. Gym session at 6pm - leg day. Came home, had dinner with family. Alhamdulillah for a good day.',
                'location'   => 'Riyadh',
                'mood'       => 'peaceful',
                'tags'       => ['daily', 'work', 'gym'],
            ],
        ];

        foreach ($entries as $data) {
            $financial = $data['financial'] ?? null;
            unset($data['financial']);

            $entry = Entry::create(array_merge($data, [
                'user_id'     => $user->id,
                'contact_ids' => [],
            ]));

            if ($financial) {
                FinancialRecord::create(array_merge($financial, [
                    'entry_id' => $entry->id,
                    'user_id'  => $user->id,
                ]));
            }
        }
    }
}
